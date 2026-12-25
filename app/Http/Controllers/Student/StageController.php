<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Stage;
use App\Models\Student;
use App\Services\ActivityService;
use App\Services\StageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StageController extends Controller
{
    public function __construct(
        private StageService $stageService,
        private ActivityService $activityService
    ) {
    }


    // عرض مراحل المشروع والأنشطة

    public function index()
    {
        $student = $this->currentStudent();

        $team = $student->teams()
            ->with([
                'project.supervisor.user',
                'project.coordinator.user',
                'members.user',
            ])
            ->first();

        $project = $team?->project;

        $isLeader = $team !== null
            && $team->leader_id === $student->id;

        $isApproved = $project !== null
            && $project->status === Project::STATUS_IDEA_APPROVED
            && $project->supervisor_id !== null;

        $stages = collect();

        $members = $team
            ? $team->members
            : collect();

        $currentStage = null;

        $progress = 0;

        $completedStages = 0;

        $activeStages = 0;

        $upcomingStages = 0;


        // تحميل المراحل بعد اعتماد المشروع

        if ($isApproved) {

            $stages = $this->stageService
                ->getOrderedStages($project);

            foreach ($stages as $stage) {

                $stage->load([
                    'activities' => function ($query) {

                        $query->with([
                            'student.user',
                            'supervisor.user',
                        ])
                        ->withCount('files')
                        ->orderBy('id');
                    },
                ]);
            }

            $currentStage = $stages->firstWhere(
                'status',
                Stage::STATUS_IN_PROGRESS
            );

            $progress = $this->stageService
                ->calculateProgress($project);

            $completedStages = $stages
                ->where('status', Stage::STATUS_COMPLETED)
                ->count();

            $activeStages = $stages
                ->where('status', Stage::STATUS_IN_PROGRESS)
                ->count();

            $upcomingStages = $stages
                ->where('status', Stage::STATUS_NOT_STARTED)
                ->count();
        }


        // تحديد حالة الصفحة

        $pageState = match (true) {

            $team === null =>
                'no_team',

            $project === null =>
                'no_project',

            $project->status === Project::STATUS_PENDING_SUPERVISION =>
                'pending_supervision',

            $project->status === Project::STATUS_PENDING_IDEA_APPROVAL =>
                'pending_approval',

            $project->status === Project::STATUS_IDEA_REJECTED =>
                'rejected',

            !$isApproved =>
                'not_approved',

            $stages->isEmpty() =>
                'stages_not_initialized',

            $completedStages === count(Stage::STAGE_NAMES) =>
                'completed',

            default =>
                'in_progress',
        };


        return view('student.stages', [

            'dashboardRole' => 'student',

            'student' => $student,

            'team' => $team,

            'project' => $project,

            'isLeader' => $isLeader,

            'isApproved' => $isApproved,

            'members' => $members,

            'stages' => $stages,

            'currentStage' => $currentStage,

            'progress' => $progress,

            'completedStages' => $completedStages,

            'activeStages' => $activeStages,

            'upcomingStages' => $upcomingStages,

            'pageState' => $pageState,
        ]);
    }


    // إنشاء نشاط جديد بواسطة قائد الفريق

    public function storeActivity(
        Request $request,
        Stage $stage
    ) {
        $student = $this->currentStudent();

        $validated = $this->validateActivity($request);

        $this->activityService->createActivity(

            $student,

            $stage,

            $validated['name'],

            $validated['description'],

            isset($validated['student_id'])
                ? (int) $validated['student_id']
                : null
        );

        return redirect()
            ->route('student.stages')
            ->with('success', 'تم إنشاء النشاط بنجاح.');
    }


    // تعديل النشاط وإسناده إلى أحد أعضاء الفريق

    public function updateActivity(
        Request $request,
        Activity $activity
    ) {
        $student = $this->currentStudent();

        $validated = $this->validateActivity($request);

        $this->activityService->updateActivity(

            $student,

            $activity,

            $validated['name'],

            $validated['description'],

            isset($validated['student_id'])
                ? (int) $validated['student_id']
                : null
        );

        return redirect()
            ->route('student.stages')
            ->with('success', 'تم تحديث بيانات النشاط بنجاح.');
    }


    // بدء تنفيذ النشاط

    public function startActivity(Activity $activity)
    {
        $student = $this->currentStudent();

        $this->activityService->startActivity(
            $student,
            $activity
        );

        return redirect()
            ->route('student.stages')
            ->with('success', 'تم بدء تنفيذ النشاط بنجاح.');
    }


    // إرسال النشاط للمشرف للمراجعة

    public function submitActivity(Activity $activity)
    {
        $student = $this->currentStudent();

        $this->activityService->submitForReview(
            $student,
            $activity
        );

        return redirect()
            ->route('student.stages')
            ->with('success', 'تم إرسال النشاط إلى المشرف للمراجعة.');
    }


    // التحقق من بيانات النشاط

    private function validateActivity(Request $request): array
    {
        return $request->validate([

            'name' => [
                'bail',
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'bail',
                'required',
                'string',
                'max:3000',
            ],

            'student_id' => [
                'bail',
                'nullable',
                'integer',
                'exists:students,id',
            ],

        ], [

            'name.required' =>
                'يرجى إدخال اسم النشاط.',

            'name.string' =>
                'اسم النشاط غير صالح.',

            'name.max' =>
                'اسم النشاط يجب ألا يتجاوز 150 حرفاً.',

            'description.required' =>
                'يرجى إدخال وصف النشاط.',

            'description.string' =>
                'وصف النشاط غير صالح.',

            'description.max' =>
                'وصف النشاط يجب ألا يتجاوز 3000 حرف.',

            'student_id.integer' =>
                'الطالب المحدد غير صالح.',

            'student_id.exists' =>
                'الطالب المحدد غير موجود.',
        ]);
    }


    // الحصول على الطالب المسجل دخوله

    private function currentStudent(): Student
    {
        $user = Auth::user();

        abort_unless(
            $user
            && $user->role === 'student'
            && $user->is_active,
            403
        );

        $student = $user->student;

        abort_unless(
            $student !== null,
            403,
            'لا يوجد ملف أكاديمي مرتبط بهذا الحساب.'
        );

        return $student;
    }
}
