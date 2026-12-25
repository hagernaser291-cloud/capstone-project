<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Project;
use App\Models\Stage;
use App\Models\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StageService
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }


    // وصف المراحل الأساسية للمشروع

    private const STAGE_DESCRIPTIONS = [
        'المقترح' => 'إعداد مقترح المشروع وتحديد أهدافه ونطاقه ومتطلباته الأولية.',

        'التحليل' => 'تحليل المشكلة وجمع المتطلبات وتحديد احتياجات النظام.',

        'التصميم' => 'تصميم النظام وقاعدة البيانات والواجهات والمخططات اللازمة.',

        'البرمجة' => 'تنفيذ النظام وبرمجة الوظائف والمتطلبات المعتمدة.',

        'الاختبار' => 'اختبار النظام والتحقق من جودة الوظائف ومعالجة الأخطاء.',

        'التسليم النهائي' => 'إعداد النسخة النهائية والتوثيق وتسليم المشروع.',
    ];


    // إنشاء المراحل الست بعد اعتماد المشروع

    public function initializeStages(Project $project): Collection
    {
        return DB::transaction(function () use ($project) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $this->ensureApprovedProject($project);

            $existingStages = $project->stages()->get();

            if ($existingStages->isNotEmpty()) {

                $expectedNames = collect(Stage::STAGE_NAMES)
                    ->sort()
                    ->values()
                    ->all();

                $existingNames = $existingStages
                    ->pluck('name')
                    ->sort()
                    ->values()
                    ->all();

                if ($expectedNames !== $existingNames) {
                    $this->fail(
                        'مراحل المشروع الموجودة غير مكتملة أو غير مطابقة للمراحل المعتمدة.'
                    );
                }

                return $this->getOrderedStages($project);
            }

            foreach (Stage::STAGE_NAMES as $index => $name) {

                $project->stages()->create([
                    'name' => $name,

                    'description' => self::STAGE_DESCRIPTIONS[$name],

                    'start_date' => $index === 0
                        ? now()->toDateString()
                        : null,

                    'status' => $index === 0
                        ? Stage::STATUS_IN_PROGRESS
                        : Stage::STATUS_NOT_STARTED,
                ]);
            }

            // إشعار أعضاء الفريق ببدء المرحلة الأولى

            $this->notifyTeamMembers(
                $project,
                'بدء مرحلة المقترح',
                "تم إنشاء المراحل الست لمشروعكم «{$project->title}»، وأصبحت مرحلة المقترح قيد التنفيذ. يمكنكم متابعة الأنشطة من صفحة مراحل المشروع."
            );

            return $this->getOrderedStages($project);

        }, 3);
    }


    // الحصول على المراحل بالترتيب المعتمد

    public function getOrderedStages(Project $project): Collection
    {
        $order = array_flip(Stage::STAGE_NAMES);

        return $project->stages()
            ->withCount([
                'activities',

                'activities as approved_activities_count' =>
                    function ($query) {
                        $query->where(
                            'status',
                            Activity::STATUS_APPROVED
                        );
                    },
            ])
            ->get()
            ->sortBy(function (Stage $stage) use ($order) {
                return $order[$stage->name] ?? PHP_INT_MAX;
            })
            ->values();
    }


    // تحديد المرحلة الحالية

    public function getCurrentStage(Project $project): ?Stage
    {
        return $this->getOrderedStages($project)
            ->firstWhere(
                'status',
                Stage::STATUS_IN_PROGRESS
            );
    }


    // حساب نسبة إنجاز المشروع

    public function calculateProgress(Project $project): int
    {
        $stages = $this->getOrderedStages($project);

        if ($stages->isEmpty()) {
            return 0;
        }

        $completedStages = $stages
            ->where('status', Stage::STATUS_COMPLETED)
            ->count();

        return min(100, (int) round(
            ($completedStages / count(Stage::STAGE_NAMES)) * 100
        ));
    }


    // إكمال المرحلة وبدء المرحلة التالية

    public function completeStage(Stage $stage): Stage
    {
        return DB::transaction(function () use ($stage) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($stage->project_id);

            $this->ensureApprovedProject($project);

            $stage = $project->stages()
                ->lockForUpdate()
                ->findOrFail($stage->id);

            if ($stage->status !== Stage::STATUS_IN_PROGRESS) {
                $this->fail(
                    'لا يمكن إكمال مرحلة ليست قيد التنفيذ.'
                );
            }

            $stages = $this->getOrderedStages($project);

            if ($stages->pluck('name')->all() !== Stage::STAGE_NAMES) {
                $this->fail(
                    'مراحل المشروع غير مطابقة للتسلسل المعتمد.'
                );
            }

            $currentIndex = array_search(
                $stage->name,
                Stage::STAGE_NAMES,
                true
            );

            if ($currentIndex === false) {
                $this->fail('المرحلة غير معتمدة ضمن مراحل المشروع.');
            }

            foreach ($stages->take($currentIndex) as $previousStage) {

                if ($previousStage->status !== Stage::STATUS_COMPLETED) {
                    $this->fail(
                        'يجب إكمال المراحل السابقة أولاً.'
                    );
                }
            }

            $activities = $stage->activities()
                ->lockForUpdate()
                ->get();

            if ($activities->isEmpty()) {
                $this->fail(
                    'لا يمكن إكمال المرحلة قبل إضافة الأنشطة المطلوبة.'
                );
            }

            $hasUnapprovedActivities = $activities->contains(
                fn (Activity $activity) =>
                    $activity->status !== Activity::STATUS_APPROVED
            );

            if ($hasUnapprovedActivities) {
                $this->fail(
                    'يجب اعتماد جميع أنشطة المرحلة قبل إكمالها.'
                );
            }

            $nextStageName =
                Stage::STAGE_NAMES[$currentIndex + 1] ?? null;

            $nextStage = null;

            if ($nextStageName !== null) {

                $nextStage = $project->stages()
                    ->where('name', $nextStageName)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($nextStage->status !== Stage::STATUS_NOT_STARTED) {
                    $this->fail(
                        'حالة المرحلة التالية غير صحيحة.'
                    );
                }
            }

            $stage->update([
                'status' => Stage::STATUS_COMPLETED,
            ]);

            // إشعار أعضاء الفريق بإكمال المرحلة

            $this->notifyTeamMembers(
                $project,
                'تم إكمال المرحلة بنجاح',
                "تم إكمال مرحلة «{$stage->name}» في مشروعكم «{$project->title}» بعد اعتماد جميع الأنشطة المرتبطة بها."
            );

            if ($nextStage !== null) {

                $nextStage->update([
                    'status' => Stage::STATUS_IN_PROGRESS,
                    'start_date' => now()->toDateString(),
                ]);

                // إشعار أعضاء الفريق ببدء المرحلة التالية

                $this->notifyTeamMembers(
                    $project,
                    'بدء مرحلة جديدة',
                    "أصبحت مرحلة «{$nextStage->name}» في مشروعكم «{$project->title}» قيد التنفيذ. يمكنكم الآن إعداد الأنشطة وتوزيعها ومتابعة تنفيذها."
                );

            } else {

                // إشعار أعضاء الفريق باكتمال جميع المراحل

                $this->notifyTeamMembers(
                    $project,
                    'اكتملت جميع مراحل المشروع',
                    "تهانينا! تم إكمال المراحل الست لمشروعكم «{$project->title}»، ووصلت نسبة إنجاز المراحل إلى 100%."
                );
            }

            return $stage->refresh();

        }, 3);
    }


    // إرسال إشعار إلى أعضاء الفريق النشطين

    private function notifyTeamMembers(
        Project $project,
        string $title,
        string $message
    ): void {

        $team = $project->team()->firstOrFail();

        $members = $team->members()
            ->with('user')
            ->get();

        foreach ($members as $member) {

            $user = $member->user;

            if (
                !$user ||
                $user->role !== 'student' ||
                !$user->is_active
            ) {
                continue;
            }

            $this->notificationService->send(
                $user,
                Notification::TYPE_STAGE,
                $title,
                $message
            );
        }
    }


    // التحقق من اعتماد المشروع

    private function ensureApprovedProject(Project $project): void
    {
        if (
            $project->status !== Project::STATUS_IDEA_APPROVED
            || $project->supervisor_id === null
        ) {
            $this->fail(
                'يجب اعتماد المشروع وتعيين المشرف أولاً.'
            );
        }
    }


    // معالجة أخطاء التحقق

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'stage' => $message,
        ]);
    }
}
