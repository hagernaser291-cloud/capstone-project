<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Team;
use App\Models\TeamInvitation;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeamService
{
    public const MAX_MEMBERS = 6;

    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    /**
     * إنشاء فريق جديد.
     */
    public function createTeam(
        Student $student,
        string $name,
        ?string $logo = null
    ): Team {

        return DB::transaction(function () use (
            $student,
            $name,
            $logo
        ) {

            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $this->ensureActiveStudent($student);

            $this->ensureWithoutTeam($student);

            $team = Team::create([
                'name' => $name,
                'logo' => $logo,
                'leader_id' => $student->id,
            ]);

            // تسجيل القائد كأول عضو في الفريق.
            $team->members()->attach($student->id);

            return $team;

        }, 3);
    }

    /**
     * تعديل بيانات الفريق.
     */
    public function updateTeam(
        Student $student,
        Team $team,
        string $name,
        ?string $logo = null
    ): Team {

        return DB::transaction(function () use (
            $student,
            $team,
            $name,
            $logo
        ) {

            $team = Team::query()
                ->lockForUpdate()
                ->findOrFail($team->id);

            $this->ensureActiveStudent($student);

            $this->ensureLeader($student, $team);

            $team->name = $name;

            if ($logo !== null) {
                $team->logo = $logo;
            }

            $team->save();

            return $team;

        }, 3);
    }

    /**
     * إرسال دعوة انضمام إلى طالب.
     */
    public function inviteStudent(
        Student $leader,
        Team $team,
        Student $student
    ): TeamInvitation {

        return DB::transaction(function () use (
            $leader,
            $team,
            $student
        ) {

            $team = Team::query()
                ->lockForUpdate()
                ->findOrFail($team->id);

            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $this->ensureActiveStudent($leader);

            $this->ensureLeader($leader, $team);

            $this->ensureActiveStudent($student);

            $this->ensureWithoutTeam($student);

            $this->ensureSameBatch($team, $student);

            $this->ensureAvailableSpace($team);

            if (
                $team->invitations()
                    ->where('student_id', $student->id)
                    ->where(
                        'status',
                        TeamInvitation::STATUS_PENDING
                    )
                    ->exists()
            ) {
                $this->fail(
                    'invitation',
                    'توجد دعوة معلقة لهذا الطالب بالفعل.'
                );
            }

            $invitation = $team->invitations()->create([
                'student_id' => $student->id,
                'status' => TeamInvitation::STATUS_PENDING,
                'responded_at' => null,
            ]);

            // إرسال إشعار إلى الطالب المدعو.
            $studentUser = $student->user()->firstOrFail();

            $leaderUser = $leader->user()->firstOrFail();

            $this->notificationService->send(
                $studentUser,
                Notification::TYPE_TEAM,
                'دعوة جديدة للانضمام إلى فريق',
                "أرسل إليك {$leaderUser->name} دعوة للانضمام إلى فريق {$team->name}. يمكنك قبول الدعوة أو رفضها من صفحة فريقي."
            );

            return $invitation;

        }, 3);
    }

    /**
     * قبول دعوة الانضمام.
     */
    public function acceptInvitation(
        Student $student,
        TeamInvitation $invitation
    ): Team {

        return DB::transaction(function () use (
            $student,
            $invitation
        ) {

            $team = Team::query()
                ->lockForUpdate()
                ->findOrFail($invitation->team_id);

            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $invitation = TeamInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            $this->ensureActiveStudent($student);

            $this->ensureInvitationOwner(
                $student,
                $invitation
            );

            $this->ensurePendingInvitation($invitation);

            $this->ensureWithoutTeam($student);

            $this->ensureSameBatch($team, $student);

            $this->ensureAvailableSpace($team);

            // إضافة الطالب إلى أعضاء الفريق.
            $team->members()->attach($student->id);

            // تحديث حالة الدعوة.
            $invitation->update([
                'status' => TeamInvitation::STATUS_ACCEPTED,
                'responded_at' => now(),
            ]);

            // إرسال إشعار إلى قائد الفريق.
            $leader = $team->leader()->firstOrFail();

            $leaderUser = $leader->user()->firstOrFail();

            $studentUser = $student->user()->firstOrFail();

            $this->notificationService->send(
                $leaderUser,
                Notification::TYPE_TEAM,
                'تم قبول دعوة الانضمام',
                "وافق الطالب {$studentUser->name} على دعوة الانضمام إلى فريق {$team->name}، وأصبح عضواً في الفريق."
            );

            return $team;

        }, 3);
    }

    /**
     * رفض دعوة الانضمام.
     */
    public function rejectInvitation(
        Student $student,
        TeamInvitation $invitation
    ): void {

        DB::transaction(function () use (
            $student,
            $invitation
        ) {

            $invitation = TeamInvitation::query()
                ->lockForUpdate()
                ->findOrFail($invitation->id);

            $this->ensureActiveStudent($student);

            $this->ensureInvitationOwner(
                $student,
                $invitation
            );

            $this->ensurePendingInvitation($invitation);

            $invitation->update([
                'status' => TeamInvitation::STATUS_REJECTED,
                'responded_at' => now(),
            ]);

            // إرسال إشعار إلى قائد الفريق.
            $team = $invitation->team()->firstOrFail();

            $leader = $team->leader()->firstOrFail();

            $leaderUser = $leader->user()->firstOrFail();

            $studentUser = $student->user()->firstOrFail();

            $this->notificationService->send(
                $leaderUser,
                Notification::TYPE_TEAM,
                'تم رفض دعوة الانضمام',
                "رفض الطالب {$studentUser->name} دعوة الانضمام إلى فريق {$team->name}. يمكنك دعوة طالب آخر."
            );

        }, 3);
    }

    /**
     * التحقق من نشاط حساب الطالب.
     */
    private function ensureActiveStudent(
        Student $student
    ): void {

        $user = $student->user()->first();

        if (
            !$user ||
            $user->role !== 'student' ||
            !$user->is_active
        ) {
            $this->fail(
                'student',
                'حساب الطالب غير نشط.'
            );
        }
    }

    /**
     * التحقق من عدم انتماء الطالب إلى فريق.
     */
    private function ensureWithoutTeam(
        Student $student
    ): void {

        if (
            $student->teams()->exists() ||
            $student->ledTeam()->exists()
        ) {
            $this->fail(
                'team',
                'الطالب ينتمي إلى فريق بالفعل.'
            );
        }
    }

    /**
     * التحقق من صلاحية قائد الفريق.
     */
    private function ensureLeader(
        Student $student,
        Team $team
    ): void {

        if ((int) $team->leader_id !== (int) $student->id) {
            abort(
                403,
                'هذه العملية متاحة لقائد الفريق فقط.'
            );
        }
    }

    /**
     * التحقق من تطابق الدفعة.
     */
    private function ensureSameBatch(
        Team $team,
        Student $student
    ): void {

        $leader = $team->leader()->firstOrFail();

        if (
            (int) $leader->batch_id !==
            (int) $student->batch_id
        ) {
            $this->fail(
                'student',
                'يجب أن يكون الطالب من الدفعة نفسها.'
            );
        }
    }

    /**
     * التحقق من توفر مكان في الفريق.
     */
    private function ensureAvailableSpace(
        Team $team
    ): void {

        if ($team->members()->count() >= self::MAX_MEMBERS) {
            $this->fail(
                'team',
                'وصل الفريق إلى الحد الأقصى وهو 6 أعضاء.'
            );
        }
    }

    /**
     * التحقق من ملكية الدعوة.
     */
    private function ensureInvitationOwner(
        Student $student,
        TeamInvitation $invitation
    ): void {

        if (
            (int) $invitation->student_id !==
            (int) $student->id
        ) {
            abort(
                403,
                'ليس لديك صلاحية التعامل مع هذه الدعوة.'
            );
        }
    }

    /**
     * التحقق من أن الدعوة لا تزال معلقة.
     */
    private function ensurePendingInvitation(
        TeamInvitation $invitation
    ): void {

        if (
            $invitation->status !==
            TeamInvitation::STATUS_PENDING
        ) {
            $this->fail(
                'invitation',
                'تم الرد على هذه الدعوة مسبقاً.'
            );
        }
    }

    /**
     * إرجاع رسالة خطأ واضحة.
     */
    private function fail(
        string $field,
        string $message
    ): never {

        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
