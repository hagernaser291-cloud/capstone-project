<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Stage;
use App\Models\Student;
use App\Services\StageService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private StageService $stageService
    ) {
    }


    // عرض لوحة تحكم الطالب

    public function index()
    {
        $student = $this->currentStudent();

        $student->load([
            'user',
            'batch.department',
            'batch.academicYear',
        ]);


        // بيانات الفريق والمشروع

        $team = $student->teams()
            ->with([
                'leader.user',
                'members.user',
                'project.supervisor.user',
                'project.coordinator.user',
            ])
            ->first();

        $project = $team?->project;

        $supervisor = $project?->supervisor;

        $isLeader = $team !== null
            && $team->leader_id === $student->id;

        $membersCount = $team
            ? $team->members->count()
            : 0;


        // التحقق من اعتماد المشروع

        $isApproved = $project !== null
            && $project->status === Project::STATUS_IDEA_APPROVED
            && $project->supervisor_id !== null;


        // القيم الافتراضية

        $progress = 0;

        $stages = collect();

        $currentStage = null;

        $completedStages = 0;

        $totalActivities = 0;

        $approvedActivities = 0;

        $myActivities = 0;

        $myPendingActivities = 0;


        // بيانات مراحل المشروع والأنشطة

        if ($isApproved) {

            $stages = $this->stageService
                ->getOrderedStages($project);

            $progress = $this->stageService
                ->calculateProgress($project);

            $currentStage = $stages->firstWhere(
                'status',
                Stage::STATUS_IN_PROGRESS
            );

            $completedStages = $stages
                ->where('status', Stage::STATUS_COMPLETED)
                ->count();

            $totalActivities = (int) $stages
                ->sum('activities_count');

            $approvedActivities = (int) $stages
                ->sum('approved_activities_count');


            // الأنشطة المسندة إلى الطالب الحالي

            $studentActivities = Activity::query()
                ->where('student_id', $student->id)
                ->whereIn('stage_id', $stages->pluck('id'));

            $myActivities = (clone $studentActivities)
                ->count();

            $myPendingActivities = (clone $studentActivities)
                ->where('status', '!=', Activity::STATUS_APPROVED)
                ->count();
        }


        // حالة المشروع

        $projectStatus = match ($project?->status) {

            Project::STATUS_PENDING_IDEA_REVIEW =>
                'بانتظار مراجعة الفكرة',

            Project::STATUS_IDEA_REVISION_REQUIRED =>
                'تعديلات مطلوبة',

            Project::STATUS_READY_FOR_SUPERVISION =>
                'بانتظار اختيار المشرف',

            Project::STATUS_PENDING_SUPERVISION =>
                'بانتظار موافقة المشرف',

            Project::STATUS_PENDING_IDEA_APPROVAL =>
                'بانتظار اعتماد المنسق',

            Project::STATUS_IDEA_APPROVED =>
                $progress === 100
                    ? 'اكتملت مراحل المشروع'
                    : 'المشروع معتمد',

            Project::STATUS_IDEA_REJECTED =>
                'المشروع مرفوض',

            null =>
                'بانتظار البدء',

            default =>
                'حالة غير محددة',
        };


        // تحديد الخطوة الحالية في الرحلة الأكاديمية

        $currentStep = match (true) {

            $team === null => 1,

            $project === null => 2,

            in_array($project->status, [
                Project::STATUS_PENDING_IDEA_REVIEW,
                Project::STATUS_IDEA_REVISION_REQUIRED,
                Project::STATUS_READY_FOR_SUPERVISION,
            ], true) => 2,

            !$isApproved => 3,

            $progress === 100 => 5,

            default => 4,
        };

        // الإشعارات الخاصة بالطالب الحالي

$latestNotifications = $student->user
    ->capstoneNotifications()
    ->orderByDesc('created_at')
    ->orderByDesc('id')
    ->limit(5)
    ->get();

$unreadNotificationsCount = $student->user
    ->capstoneNotifications()
    ->where('is_read', false)
    ->count();
        // عرض لوحة التحكم

        return view('student.dashboard', [

            'dashboardRole' => 'student',

            'student' => $student,

            'team' => $team,

            'project' => $project,

            'supervisor' => $supervisor,

            'isLeader' => $isLeader,

            'isApproved' => $isApproved,

            'membersCount' => $membersCount,

            'projectStatus' => $projectStatus,

            'currentStep' => $currentStep,

            'progress' => $progress,

            'currentStage' => $currentStage,

            'completedStages' => $completedStages,

            'totalStages' => count(Stage::STAGE_NAMES),

            'totalActivities' => $totalActivities,

            'approvedActivities' => $approvedActivities,

            'myActivities' => $myActivities,

            'myPendingActivities' => $myPendingActivities,

            'latestNotifications' => $latestNotifications,

            'unreadNotificationsCount' => $unreadNotificationsCount,
        ]);
    }


    // تحديد الطالب المسجل دخوله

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
