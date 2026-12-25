<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Team;
use App\Models\Project;
use App\Models\Coordinator;
use App\Models\Supervisor;
use App\Models\SupervisionRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectService
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    public function submitIdeaWithSupervision(
        Student $student,
        string $title,
        string $description,
        Supervisor $supervisor
    ): Project {
        return DB::transaction(function () use (
            $student,
            $title,
            $description,
            $supervisor
        ) {
            // التحقق من الطالب
            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $user = $student->user()->first();

            if (
                !$user ||
                $user->role !== 'student' ||
                !$user->is_active
            ) {
                throw ValidationException::withMessages([
                    'student' => 'حساب الطالب غير نشط.',
                ]);
            }

            // التحقق من وجود الفريق
            $team = $student->teams()->first();

            if (!$team) {
                throw ValidationException::withMessages([
                    'team' => 'يجب الانضمام إلى فريق أولاً.',
                ]);
            }

            $team = Team::query()
                ->lockForUpdate()
                ->findOrFail($team->id);

            // قائد الفريق فقط يستطيع إرسال الطلب
            abort_unless(
                (int) $team->leader_id === (int) $student->id,
                403,
                'قائد الفريق فقط يستطيع إرسال طلب الإشراف.'
            );

            $batch = $student->batch()->firstOrFail();

            // التحقق من المشرف
            $supervisor = Supervisor::query()
                ->lockForUpdate()
                ->findOrFail($supervisor->id);

            $supervisorUser = $supervisor->user()->first();

            if (
                !$supervisorUser ||
                $supervisorUser->role !== 'supervisor' ||
                !$supervisorUser->is_active
            ) {
                throw ValidationException::withMessages([
                    'supervisor_id' => 'المشرف المحدد غير متاح.',
                ]);
            }

            // المشرف يجب أن ينتمي إلى نفس القسم
            if (
                (int) $supervisor->department_id !==
                (int) $batch->department_id
            ) {
                throw ValidationException::withMessages([
                    'supervisor_id' => 'يجب اختيار مشرف من قسمك الأكاديمي.',
                ]);
            }

            // تحديد المنسق الأكاديمي
            $coordinator = Coordinator::query()
                ->where('department_id', $batch->department_id)
                ->whereHas('user', function ($query) {
                    $query->where('role', 'coordinator')
                          ->where('is_active', true);
                })
                ->first();

            if (!$coordinator) {
                throw ValidationException::withMessages([
                    'coordinator' => 'لا يوجد منسق نشط لهذا القسم.',
                ]);
            }

            // البحث عن مشروع سابق للفريق
            $project = $team->project()
                ->lockForUpdate()
                ->first();

            if ($project) {

                $allowedStatuses = [
                    Project::STATUS_PENDING_IDEA_REVIEW,
                    Project::STATUS_IDEA_REVISION_REQUIRED,
                    Project::STATUS_READY_FOR_SUPERVISION,
                ];

                if (
                    $project->supervisor_id !== null ||
                    !in_array(
                        $project->status,
                        $allowedStatuses,
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'project' => 'لا يمكن إرسال طلب إشراف جديد في الحالة الحالية.',
                    ]);
                }

                // منع وجود طلب معلق أو مقبول
                $hasActiveRequest = $project
                    ->supervisionRequests()
                    ->whereIn('status', [
                        SupervisionRequest::STATUS_PENDING,
                        SupervisionRequest::STATUS_ACCEPTED,
                    ])
                    ->exists();

                if ($hasActiveRequest) {
                    throw ValidationException::withMessages([
                        'project' => 'يوجد طلب إشراف معلق أو مقبول بالفعل.',
                    ]);
                }

                // تحديث المشروع الموجود
                $project->update([
                    'title' => $title,
                    'description' => $description,
                    'coordinator_id' => $coordinator->id,
                    'status' => Project::STATUS_PENDING_SUPERVISION,
                ]);

            } else {

                // إنشاء المشروع لأول مرة
                $project = Project::create([
                    'title' => $title,
                    'description' => $description,
                    'status' => Project::STATUS_PENDING_SUPERVISION,
                    'team_id' => $team->id,
                    'supervisor_id' => null,
                    'coordinator_id' => $coordinator->id,
                ]);
            }

            // إنشاء طلب الإشراف
            SupervisionRequest::create([
                'team_id' => $team->id,
                'supervisor_id' => $supervisor->id,
                'project_id' => $project->id,
                'request_date' => now(),
                'status' => SupervisionRequest::STATUS_PENDING,
                'response_date' => null,
            ]);

            // إرسال إشعار إلى المشرف المختار
            $this->notificationService->send(
                $supervisorUser,
                Notification::TYPE_SUPERVISOR,
                'طلب إشراف أكاديمي جديد',
                "أرسل فريق {$team->name} بقيادة {$user->name} طلب إشراف على مشروع بعنوان «{$project->title}». يمكنك مراجعة فكرة المشروع والرد على الطلب من صفحة طلبات الإشراف."
            );

            return $project;

        }, 3);
    }
}
