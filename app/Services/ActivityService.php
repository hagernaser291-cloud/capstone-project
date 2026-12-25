<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\File;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivityService
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    // إنشاء نشاط جديد بواسطة قائد الفريق

    public function createActivity(
        Student $leader,
        Stage $stage,
        string $name,
        string $description,
        ?int $studentId = null
    ): Activity {
        return DB::transaction(function () use (
            $leader,
            $stage,
            $name,
            $description,
            $studentId
        ) {
            [$project, $stage] = $this->lockContext($stage);

            $this->ensureTeamLeader($leader, $project);

            $this->ensureValidText($name, $description);

            $this->ensureTeamMember($project, $studentId);

            $activity = $stage->activities()->create([
                'name' => trim($name),

                'description' => trim($description),

                'activity_date' => null,

                'status' => Activity::STATUS_NOT_STARTED,

                'student_id' => $studentId,

                'supervisor_id' => $project->supervisor_id,
            ]);

            $this->notifyAssignedStudent(
                $activity,
                'نشاط جديد مسند إليك',
                "تم إسناد النشاط «{$activity->name}» إليك ضمن مرحلة {$stage->name}."
            );

            return $activity;

        }, 3);
    }


    // تعديل النشاط وتوزيعه بواسطة قائد الفريق

    public function updateActivity(
        Student $leader,
        Activity $activity,
        string $name,
        string $description,
        ?int $studentId = null
    ): Activity {
        return DB::transaction(function () use (
            $leader,
            $activity,
            $name,
            $description,
            $studentId
        ) {
            [$project, $stage, $activity] =
                $this->lockActivity($activity);

            $this->ensureTeamLeader($leader, $project);

            if (!in_array($activity->status, [
                Activity::STATUS_NOT_STARTED,
                Activity::STATUS_IN_PROGRESS,
            ], true)) {
                $this->fail(
                    'لا يمكن تعديل النشاط في حالته الحالية.'
                );
            }

            $this->ensureValidText($name, $description);

            $this->ensureTeamMember($project, $studentId);

            if (
                $activity->status !== Activity::STATUS_NOT_STARTED
                && $activity->student_id !== $studentId
            ) {
                $this->fail(
                    'لا يمكن تغيير الطالب المسؤول بعد بدء النشاط.'
                );
            }

            $previousStudentId = $activity->student_id;

            $activity->update([
                'name' => trim($name),
                'description' => trim($description),
                'student_id' => $studentId,
            ]);

            if ($studentId !== null && (int) $previousStudentId !== $studentId) {
                $this->notifyAssignedStudent(
                    $activity,
                    'نشاط جديد مسند إليك',
                    "تم إسناد النشاط «{$activity->name}» إليك ضمن مرحلة {$stage->name}."
                );
            }

            return $activity->refresh();

        }, 3);
    }


    // بدء تنفيذ النشاط بواسطة الطالب المسؤول

    public function startActivity(
        Student $student,
        Activity $activity
    ): Activity {
        return DB::transaction(function () use (
            $student,
            $activity
        ) {
            [$project, $stage, $activity] =
                $this->lockActivity($activity);

            $this->ensureAssignedStudent(
                $student,
                $activity,
                $project
            );

            if (!in_array($activity->status, [
                Activity::STATUS_NOT_STARTED,
                Activity::STATUS_REVISION_REQUIRED,
            ], true)) {
                $this->fail(
                    'لا يمكن بدء النشاط في حالته الحالية.'
                );
            }

            $activity->update([
                'status' => Activity::STATUS_IN_PROGRESS,

                'activity_date' => $activity->activity_date
                    ?? now()->toDateString(),
            ]);

            return $activity->refresh();

        }, 3);
    }


    // إرسال النشاط للمراجعة

    public function submitForReview(
        Student $student,
        Activity $activity
    ): Activity {
        return DB::transaction(function () use (
            $student,
            $activity
        ) {
            [$project, $stage, $activity] =
                $this->lockActivity($activity);

            $this->ensureAssignedStudent(
                $student,
                $activity,
                $project
            );

            if (
                $activity->status
                !== Activity::STATUS_IN_PROGRESS
            ) {
                $this->fail(
                    'يجب أن يكون النشاط قيد التنفيذ قبل إرساله للمراجعة.'
                );
            }

            $activity->update([
                'status' => Activity::STATUS_PENDING_REVIEW,
            ]);

            $supervisorUser = $activity->supervisor()->firstOrFail()
                ->user()->firstOrFail();

            $this->notificationService->send(
                $supervisorUser,
                Notification::TYPE_ACTIVITY,
                'نشاط بانتظار المراجعة',
                "تم إرسال النشاط «{$activity->name}» من مشروع «{$project->title}» للمراجعة."
            );

            return $activity->refresh();

        }, 3);
    }


    // طلب تعديل النشاط بواسطة المشرف

    public function requestRevision(
        Supervisor $supervisor,
        Activity $activity
    ): Activity {
        return DB::transaction(function () use (
            $supervisor,
            $activity
        ) {
            [$project, $stage, $activity] =
                $this->lockActivity($activity);

            $this->ensureSupervisor(
                $supervisor,
                $project,
                $activity
            );

            if (
                $activity->status
                !== Activity::STATUS_PENDING_REVIEW
            ) {
                $this->fail(
                    'النشاط ليس بانتظار المراجعة.'
                );
            }

            $activity->update([
                'status' => Activity::STATUS_REVISION_REQUIRED,
            ]);

            $this->notifyAssignedStudent(
                $activity,
                'النشاط يحتاج إلى تعديل',
                "طلب المشرف تعديل النشاط «{$activity->name}» ضمن مرحلة {$stage->name}."
            );

            return $activity->refresh();

        }, 3);
    }


    // اعتماد النشاط بواسطة المشرف

    public function approveActivity(
        Supervisor $supervisor,
        Activity $activity
    ): Activity {
        return DB::transaction(function () use (
            $supervisor,
            $activity
        ) {
            [$project, $stage, $activity] =
                $this->lockActivity($activity);

            $this->ensureSupervisor(
                $supervisor,
                $project,
                $activity
            );

            if (
                $activity->status
                !== Activity::STATUS_PENDING_REVIEW
            ) {
                $this->fail(
                    'لا يمكن اعتماد نشاط ليس بانتظار المراجعة.'
                );
            }

            $files = $activity->files()
                ->lockForUpdate()
                ->get();

            $hasUnapprovedFiles = $files->contains(
                fn (File $file) =>
                    $file->review_status !== File::STATUS_APPROVED
            );

            if ($hasUnapprovedFiles) {
                $this->fail(
                    'يجب اعتماد الملفات المرتبطة بالنشاط أولاً.'
                );
            }

            $activity->update([
                'status' => Activity::STATUS_APPROVED,
            ]);

            $this->notifyAssignedStudent(
                $activity,
                'تم اعتماد النشاط',
                "اعتمد المشرف النشاط «{$activity->name}» ضمن مرحلة {$stage->name}."
            );

            return $activity->refresh();

        }, 3);
    }


    // إرسال إشعار إلى الطالب المسؤول عن النشاط
    private function notifyAssignedStudent(
        Activity $activity,
        string $title,
        string $message
    ): void {
        if ($activity->student_id === null) {
            return;
        }

        $user = $activity->student()->firstOrFail()
            ->user()->firstOrFail();

        $this->notificationService->send(
            $user,
            Notification::TYPE_ACTIVITY,
            $title,
            $message
        );
    }

    // قفل المشروع والمرحلة والتحقق من حالتهما

    private function lockContext(Stage $stage): array
    {
        $project = Project::query()
            ->lockForUpdate()
            ->findOrFail($stage->project_id);

        $stage = $project->stages()
            ->lockForUpdate()
            ->findOrFail($stage->id);

        if (
            $project->status !== Project::STATUS_IDEA_APPROVED
            || $project->supervisor_id === null
        ) {
            $this->fail(
                'يجب اعتماد المشروع وتعيين المشرف أولاً.'
            );
        }

        if (
            $stage->status !== Stage::STATUS_IN_PROGRESS
        ) {
            $this->fail(
                'لا يمكن تنفيذ العمليات إلا داخل المرحلة الحالية.'
            );
        }

        return [$project, $stage];
    }


    // قفل المشروع والمرحلة والنشاط

    private function lockActivity(Activity $activity): array
    {
        $stage = Stage::query()
            ->findOrFail($activity->stage_id);

        [$project, $stage] = $this->lockContext($stage);

        $activity = $stage->activities()
            ->lockForUpdate()
            ->findOrFail($activity->id);

        return [$project, $stage, $activity];
    }


    // التحقق من صلاحية قائد الفريق

    private function ensureTeamLeader(
        Student $student,
        Project $project
    ): void {
        $this->ensureActiveStudent($student);

        $team = $project->team;

        abort_unless(
            $team
            && $team->leader_id === $student->id
            && $team->members()
                ->where('students.id', $student->id)
                ->exists(),
            403,
            'هذه العملية متاحة لقائد الفريق فقط.'
        );
    }


    // التحقق من عضوية الطالب في الفريق

    private function ensureTeamMember(
        Project $project,
        ?int $studentId
    ): void {
        if ($studentId === null) {
            return;
        }

        $student = $project->team->members()
            ->where('students.id', $studentId)
            ->whereHas('user', function ($query) {
                $query->where('is_active', true)
                    ->where('role', 'student');
            })
            ->first();

        if (!$student) {
            $this->fail(
                'يجب إسناد النشاط إلى طالب نشط من أعضاء الفريق.'
            );
        }
    }


    // التحقق من الطالب المسؤول عن النشاط

    private function ensureAssignedStudent(
        Student $student,
        Activity $activity,
        Project $project
    ): void {
        $this->ensureActiveStudent($student);

        abort_unless(
            $activity->student_id === $student->id,
            403,
            'هذا النشاط غير مسند إليك.'
        );

        $this->ensureTeamMember(
            $project,
            $student->id
        );
    }


    // التحقق من نشاط حساب الطالب

    private function ensureActiveStudent(
        Student $student
    ): void {
        abort_unless(
            $student->user()
                ->where('role', 'student')
                ->where('is_active', true)
                ->exists(),
            403,
            'حساب الطالب غير نشط.'
        );
    }


    // التحقق من المشرف المسؤول

    private function ensureSupervisor(
        Supervisor $supervisor,
        Project $project,
        Activity $activity
    ): void {
        abort_unless(
            $supervisor->user()
                ->where('role', 'supervisor')
                ->where('is_active', true)
                ->exists(),
            403,
            'حساب المشرف غير نشط.'
        );

        abort_unless(
            $project->supervisor_id === $supervisor->id
            && $activity->supervisor_id === $supervisor->id,
            403,
            'هذا النشاط لا يتبع المشاريع التي تشرف عليها.'
        );
    }


    // التحقق من اسم النشاط ووصفه

    private function ensureValidText(
        string $name,
        string $description
    ): void {
        if (
            trim($name) === ''
            || mb_strlen(trim($name)) > 150
        ) {
            $this->fail(
                'يجب إدخال اسم نشاط لا يتجاوز 150 حرفاً.'
            );
        }

        if (trim($description) === '') {
            $this->fail(
                'يجب إدخال وصف النشاط.'
            );
        }
    }


    // معالجة أخطاء التحقق

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'activity' => $message,
        ]);
    }
}
