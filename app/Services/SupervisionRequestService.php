<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Supervisor;
use App\Models\SupervisionRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupervisionRequestService
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }


    // قبول طلب الإشراف

    public function acceptRequest(
        Supervisor $supervisor,
        SupervisionRequest $request
    ): Project {

        return DB::transaction(function () use (
            $supervisor,
            $request
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($request->project_id);

            $request = SupervisionRequest::query()
                ->lockForUpdate()
                ->findOrFail($request->id);

            $supervisor = Supervisor::query()
                ->lockForUpdate()
                ->findOrFail($supervisor->id);

            $this->ensureActiveSupervisor($supervisor);

            $this->ensureRequestOwner(
                $supervisor,
                $request
            );

            $this->ensurePendingRequest($request);

            $this->ensureProjectMatchesRequest(
                $project,
                $request
            );

            if (
                $project->status !==
                Project::STATUS_PENDING_SUPERVISION
            ) {
                $this->fail(
                    'project',
                    'حالة المشروع لا تسمح بقبول الطلب.'
                );
            }

            if ($project->supervisor_id !== null) {
                $this->fail(
                    'supervisor',
                    'تم تعيين مشرف لهذا المشروع بالفعل.'
                );
            }

            // التحقق من تطابق القسم الأكاديمي

            $team = $project->team()->firstOrFail();

            $leader = $team->leader()->firstOrFail();

            $batch = $leader->batch()->firstOrFail();

            if (
                (int) $supervisor->department_id !==
                (int) $batch->department_id
            ) {
                $this->fail(
                    'supervisor',
                    'المشرف لا ينتمي إلى قسم الفريق.'
                );
            }

            // التحقق من توفر المنسق الأكاديمي الحالي

            $coordinator = $project->coordinator()
                ->firstOrFail();

            $coordinatorUser = $coordinator->user()
                ->firstOrFail();

            if (
                $coordinatorUser->role !== 'coordinator' ||
                !$coordinatorUser->is_active ||
                (int) $coordinator->department_id !==
                (int) $batch->department_id
            ) {
                $this->fail(
                    'coordinator',
                    'المنسق المرتبط بالمشروع غير متاح حالياً.'
                );
            }

            // قبول طلب الإشراف

            $request->update([
                'status' => SupervisionRequest::STATUS_ACCEPTED,
                'response_date' => now(),
            ]);

            // ربط المشرف بالمشروع
            // وتحويل الفكرة للاعتماد الرسمي من المنسق

            $project->update([
                'supervisor_id' => $supervisor->id,
                'status' => Project::STATUS_PENDING_IDEA_APPROVAL,
            ]);

            // الحصول على بيانات المشرف

            $supervisorUser = $supervisor->user()
                ->firstOrFail();

            // إشعار جميع أعضاء الفريق بقبول الطلب

            $this->notifyTeamMembers(
                $project,
                'تم قبول طلب الإشراف',
                "وافق المشرف {$supervisorUser->name} على طلب الإشراف على مشروعكم «{$project->title}». المشروع الآن بانتظار الاعتماد الرسمي من المنسق الأكاديمي."
            );

            // إشعار المنسق بوجود مشروع ينتظر الاعتماد

            $this->notificationService->send(
                $coordinatorUser,
                Notification::TYPE_PROJECT,
                'مشروع بانتظار الاعتماد الرسمي',
                "وافق المشرف {$supervisorUser->name} على الإشراف على مشروع «{$project->title}» المقدم من فريق {$team->name}. المشروع بانتظار مراجعتك واعتماده رسمياً."
            );

            return $project;

        }, 3);
    }


    // رفض طلب الإشراف

    public function rejectRequest(
        Supervisor $supervisor,
        SupervisionRequest $request
    ): void {

        DB::transaction(function () use (
            $supervisor,
            $request
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($request->project_id);

            $request = SupervisionRequest::query()
                ->lockForUpdate()
                ->findOrFail($request->id);

            $supervisor = Supervisor::query()
                ->lockForUpdate()
                ->findOrFail($supervisor->id);

            $this->ensureActiveSupervisor($supervisor);

            $this->ensureRequestOwner(
                $supervisor,
                $request
            );

            $this->ensurePendingRequest($request);

            $this->ensureProjectMatchesRequest(
                $project,
                $request
            );

            if (
                $project->status !==
                Project::STATUS_PENDING_SUPERVISION ||
                $project->supervisor_id !== null
            ) {
                $this->fail(
                    'project',
                    'حالة المشروع لا تسمح برفض الطلب.'
                );
            }

            // تسجيل رفض الطلب وتاريخ الرد

            $request->update([
                'status' => SupervisionRequest::STATUS_REJECTED,
                'response_date' => now(),
            ]);

            // السماح للفريق باختيار مشرف وإعادة الإرسال

            $project->update([
                'status' => Project::STATUS_READY_FOR_SUPERVISION,
            ]);

            // الحصول على بيانات المشرف

            $supervisorUser = $supervisor->user()
                ->firstOrFail();

            // إشعار جميع أعضاء الفريق برفض الطلب

            $this->notifyTeamMembers(
                $project,
                'تم رفض طلب الإشراف',
                "رفض المشرف {$supervisorUser->name} طلب الإشراف على مشروعكم «{$project->title}». يمكن لقائد الفريق اختيار مشرف وإرسال طلب جديد."
            );

        }, 3);
    }


    // إرسال إشعار إلى جميع أعضاء الفريق النشطين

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
                Notification::TYPE_SUPERVISOR,
                $title,
                $message
            );
        }
    }


    // التحقق من نشاط حساب المشرف

    private function ensureActiveSupervisor(
        Supervisor $supervisor
    ): void {

        $user = $supervisor->user()->first();

        if (
            !$user ||
            $user->role !== 'supervisor' ||
            !$user->is_active
        ) {
            $this->fail(
                'supervisor',
                'حساب المشرف غير نشط.'
            );
        }
    }


    // التحقق من أن الطلب يخص المشرف الحالي

    private function ensureRequestOwner(
        Supervisor $supervisor,
        SupervisionRequest $request
    ): void {

        abort_unless(
            (int) $request->supervisor_id ===
            (int) $supervisor->id,
            403,
            'ليس لديك صلاحية التعامل مع هذا الطلب.'
        );
    }


    // التحقق من أن الطلب لا يزال معلقاً

    private function ensurePendingRequest(
        SupervisionRequest $request
    ): void {

        if (
            $request->status !==
            SupervisionRequest::STATUS_PENDING
        ) {
            $this->fail(
                'request',
                'تم الرد على طلب الإشراف مسبقاً.'
            );
        }
    }


    // التحقق من تطابق المشروع والفريق مع الطلب

    private function ensureProjectMatchesRequest(
        Project $project,
        SupervisionRequest $request
    ): void {

        if (
            (int) $request->project_id !== (int) $project->id ||
            (int) $request->team_id !== (int) $project->team_id
        ) {
            $this->fail(
                'request',
                'بيانات طلب الإشراف غير متطابقة مع المشروع.'
            );
        }
    }


    // إرجاع رسائل التحقق

    private function fail(
        string $field,
        string $message
    ): never {

        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
