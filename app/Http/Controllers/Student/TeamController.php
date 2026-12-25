<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Team;
use App\Models\TeamInvitation;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class TeamController extends Controller
{
    public function __construct(
        private TeamService $teamService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | عرض صفحة إدارة الفريق
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $student = $this->currentStudent($request);

        $team = $student->teams()->first();

        // إذا كان الطالب عضواً في فريق
        if ($team) {
            return redirect()->route('student.team-details');
        }

        // جلب الدعوات الواردة والمعلقة
        $invitations = $student->teamInvitations()
            ->where('status', TeamInvitation::STATUS_PENDING)
            ->with([
                'team.leader.user',
                'team.members',
            ])
            ->latest()
            ->get();

        return view('student.team', [
            'dashboardRole' => 'student',
            'student' => $student,
            'invitations' => $invitations,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | عرض تفاصيل الفريق
    |--------------------------------------------------------------------------
    */

    public function show(Request $request)
    {
        $student = $this->currentStudent($request);

        $team = $student->teams()
            ->with([
                'leader.user',
                'leader.batch.department',
                'members.user',
            ])
            ->first();

        // الطالب لا ينتمي إلى فريق
        if (!$team) {
            return redirect()->route('student.team');
        }

        $isLeader = (int) $team->leader_id
            === (int) $student->id;

        $members = $team->members;

        $maxMembers = TeamService::MAX_MEMBERS;

        $availableSlots = max(
            0,
            $maxMembers - $members->count()
        );

        // الدعوات المرسلة متاحة للقائد فقط
        $invitations = $isLeader
            ? $team->invitations()
                ->with('student.user')
                ->latest()
                ->get()
            : collect();

        return view('student.team-details', [
            'dashboardRole' => 'student',
            'student' => $student,
            'team' => $team,
            'members' => $members,
            'isLeader' => $isLeader,
            'maxMembers' => $maxMembers,
            'availableSlots' => $availableSlots,
            'invitations' => $invitations,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | إنشاء فريق جديد
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $student = $this->currentStudent($request);

        $validated = $request->validate([
            'team_name' => [
                'required',
                'string',
                'max:100',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], $this->teamMessages());

        $logoPath = null;

        try {
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')
                    ->store('team-logos', 'public');

                if (!$logoPath) {
                    throw ValidationException::withMessages([
                        'logo' => 'تعذر حفظ شعار الفريق.',
                    ]);
                }
            }

            $this->teamService->createTeam(
                $student,
                $validated['team_name'],
                $logoPath
            );

        } catch (Throwable $exception) {

            // حذف الصورة الجديدة إذا فشل إنشاء الفريق
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('student.team-details')
            ->with('success', 'تم إنشاء الفريق بنجاح.');
    }

    /*
    |--------------------------------------------------------------------------
    | تعديل بيانات الفريق
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $student = $this->currentStudent($request);

        $team = $this->currentTeam($student);

        $this->ensureLeader($student, $team);

        $validated = $request->validate([
            'team_name' => [
                'required',
                'string',
                'max:100',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], $this->teamMessages());

        $newLogoPath = null;

        try {
            if ($request->hasFile('logo')) {
                $newLogoPath = $request->file('logo')
                    ->store('team-logos', 'public');

                if (!$newLogoPath) {
                    throw ValidationException::withMessages([
                        'logo' => 'تعذر حفظ شعار الفريق.',
                    ]);
                }
            }

            $this->teamService->updateTeam(
                $student,
                $team,
                $validated['team_name'],
                $newLogoPath
            );

        } catch (Throwable $exception) {

            // حذف الصورة الجديدة عند فشل التعديل
            if ($newLogoPath) {
                Storage::disk('public')
                    ->delete($newLogoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('student.team-details')
            ->with('success', 'تم تحديث بيانات الفريق بنجاح.');
    }

    /*
    |--------------------------------------------------------------------------
    | إرسال دعوة لطالب
    |--------------------------------------------------------------------------
    */

    public function invite(Request $request)
    {
        $leader = $this->currentStudent($request);

        $team = $this->currentTeam($leader);

        $this->ensureLeader($leader, $team);

        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'student_number.required' =>
                'يرجى إدخال الرقم الجامعي.',

            'student_number.string' =>
                'الرقم الجامعي غير صالح.',

            'student_number.max' =>
                'الرقم الجامعي طويل جداً.',
        ]);

        $targetStudent = Student::query()
            ->where(
                'student_number',
                trim($validated['student_number'])
            )
            ->where('batch_id', $leader->batch_id)
            ->whereHas('user', function ($query) {
                $query->where('role', 'student')
                    ->where('is_active', true);
            })
            ->first();

        if (!$targetStudent) {
            throw ValidationException::withMessages([
                'student_number' =>
                    'لم يتم العثور على طالب نشط من دفعتك بهذا الرقم الجامعي.',
            ]);
        }

        $this->teamService->inviteStudent(
            $leader,
            $team,
            $targetStudent
        );

        return redirect()
            ->route('student.team-details')
            ->with('success', 'تم إرسال دعوة الانضمام بنجاح.');
    }

    /*
    |--------------------------------------------------------------------------
    | قبول دعوة الانضمام
    |--------------------------------------------------------------------------
    */

    public function acceptInvitation(
        Request $request,
        TeamInvitation $invitation
    ) {
        $student = $this->currentStudent($request);

        $this->teamService->acceptInvitation(
            $student,
            $invitation
        );

        return redirect()
            ->route('student.team-details')
            ->with('success', 'تم الانضمام إلى الفريق بنجاح.');
    }

    /*
    |--------------------------------------------------------------------------
    | رفض دعوة الانضمام
    |--------------------------------------------------------------------------
    */

    public function rejectInvitation(
        Request $request,
        TeamInvitation $invitation
    ) {
        $student = $this->currentStudent($request);

        $this->teamService->rejectInvitation(
            $student,
            $invitation
        );

        return redirect()
            ->route('student.team')
            ->with('success', 'تم رفض دعوة الانضمام.');
    }

    /*
    |--------------------------------------------------------------------------
    | جلب الطالب الحالي
    |--------------------------------------------------------------------------
    */

    private function currentStudent(
        Request $request
    ): Student {
        $user = $request->user();

        abort_unless(
            $user
                && $user->role === 'student'
                && $user->is_active,
            403,
            'ليس لديك صلاحية للوصول إلى هذه الصفحة.'
        );

        $student = $user->student()->first();

        abort_unless(
            $student,
            403,
            'لا يوجد سجل أكاديمي مرتبط بهذا الحساب.'
        );

        return $student;
    }

    /*
    |--------------------------------------------------------------------------
    | جلب فريق الطالب الحالي
    |--------------------------------------------------------------------------
    */

    private function currentTeam(
        Student $student
    ): Team {
        $team = $student->teams()->first();

        abort_unless(
            $team,
            404,
            'لا تنتمي إلى أي فريق حالياً.'
        );

        return $team;
    }

    /*
    |--------------------------------------------------------------------------
    | التحقق من صلاحية قائد الفريق
    |--------------------------------------------------------------------------
    */

    private function ensureLeader(
        Student $student,
        Team $team
    ): void {
        abort_unless(
            (int) $team->leader_id === (int) $student->id,
            403,
            'هذه العملية متاحة لقائد الفريق فقط.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | رسائل التحقق من البيانات
    |--------------------------------------------------------------------------
    */

    private function teamMessages(): array
    {
        return [
            'team_name.required' =>
                'يرجى إدخال اسم الفريق.',

            'team_name.string' =>
                'اسم الفريق غير صالح.',

            'team_name.max' =>
                'يجب ألا يتجاوز اسم الفريق 100 حرف.',

            'logo.image' =>
                'يجب أن يكون شعار الفريق صورة.',

            'logo.mimes' =>
                'الصيغ المسموحة هي JPG وPNG وWEBP.',

            'logo.max' =>
                'يجب ألا يتجاوز حجم الشعار 2 ميجابايت.',
        ];
    }
}