<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Project;
use App\Models\Supervisor;
use App\Models\SupervisionRequest;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class SupervisionRequestController extends Controller
{
    public function __construct(
        private ProjectService $projectService
    ) {}

    // عرض صفحة طلب الإشراف

    public function index(Request $request)
    {
        $student = $this->currentStudent($request);

        $team = $student->teams()
            ->with([
                'project.supervisor.user',
                'project.coordinator.user',
            ])
            ->first();

        $project = $team?->project;

        // التحقق من قائد الفريق

        $isLeader = $team &&
            (int) $team->leader_id === (int) $student->id;

        // الحالات التي تسمح بإرسال طلب الإشراف

        $allowedStatuses = [
            Project::STATUS_PENDING_IDEA_REVIEW,
            Project::STATUS_IDEA_REVISION_REQUIRED,
            Project::STATUS_READY_FOR_SUPERVISION,
        ];

        // سجل طلبات الإشراف

        $supervisionRequests = $project
            ? $project->supervisionRequests()
                ->with('supervisor.user')
                ->orderByDesc('request_date')
                ->orderByDesc('id')
                ->get()
            : collect();

        // التحقق من عدم وجود طلب معلق أو مقبول

        $hasActiveRequest = $supervisionRequests
            ->contains(function ($item) {
                return in_array($item->status, [
                    SupervisionRequest::STATUS_PENDING,
                    SupervisionRequest::STATUS_ACCEPTED,
                ], true);
            });

        // السماح بالإرسال لأول مرة أو بعد الرفض

        $canSendRequest = $isLeader &&
            !$hasActiveRequest &&
            (
                !$project ||
                (
                    $project->supervisor_id === null &&
                    in_array(
                        $project->status,
                        $allowedStatuses,
                        true
                    )
                )
            );

        $batch = $student->batch()->firstOrFail();

        // جلب المشرفين النشطين من القسم نفسه

        $supervisors = collect();

        if ($canSendRequest) {

            $supervisors = Supervisor::query()
                ->where('department_id', $batch->department_id)
                ->whereHas('user', function ($query) {
                    $query->where('role', 'supervisor')
                          ->where('is_active', true);
                })
                ->with([
                    'user',
                    'department',
                ])
                ->withCount('projects')
                ->orderBy('id')
                ->get();
        }

        // استرجاع بيانات الفكرة السابقة عند إعادة الإرسال

        $previousProblem = '';
        $previousSolution = '';

        if ($project) {

            $description = $project->description;

            $problemHeading =
                "المشكلة التي يعالجها المشروع:\n";

            $solutionHeading =
                "\n\nالفكرة والحل المقترح:\n";

            if (str_starts_with(
                $description,
                $problemHeading
            )) {

                $description = substr(
                    $description,
                    strlen($problemHeading)
                );

                $parts = explode(
                    $solutionHeading,
                    $description,
                    2
                );

                $previousProblem = trim($parts[0] ?? '');
                $previousSolution = trim($parts[1] ?? '');

            } else {

                $previousProblem = $description;
            }
        }

        return view('student.select-supervisor', [
            'dashboardRole' => 'student',
            'student' => $student,
            'team' => $team,
            'project' => $project,
            'isLeader' => $isLeader,
            'canSendRequest' => $canSendRequest,
            'supervisors' => $supervisors,
            'supervisionRequests' => $supervisionRequests,
            'previousProblem' => $previousProblem,
            'previousSolution' => $previousSolution,
        ]);
    }


    // إرسال فكرة المشروع وطلب الإشراف

    public function store(Request $request)
    {
        $student = $this->currentStudent($request);

        $validated = $request->validate([

            'title' => [
                'bail',
                'required',
                'string',
                'max:200',
            ],

            'problem' => [
                'bail',
                'required',
                'string',
                'max:2500',
            ],

            'solution' => [
                'bail',
                'required',
                'string',
                'max:2500',
            ],

            'supervisor_id' => [
                'bail',
                'required',
                'integer',
                'exists:supervisors,id',
            ],

        ], [

            'title.required' =>
                'يرجى إدخال عنوان المشروع.',

            'title.string' =>
                'عنوان المشروع غير صالح.',

            'title.max' =>
                'يجب ألا يتجاوز عنوان المشروع 200 حرف.',

            'problem.required' =>
                'يرجى توضيح المشكلة التي يعالجها المشروع.',

            'problem.string' =>
                'وصف المشكلة غير صالح.',

            'problem.max' =>
                'يجب ألا يتجاوز وصف المشكلة 2500 حرف.',

            'solution.required' =>
                'يرجى توضيح الفكرة والحل المقترح.',

            'solution.string' =>
                'وصف الحل المقترح غير صالح.',

            'solution.max' =>
                'يجب ألا يتجاوز وصف الحل 2500 حرف.',

            'supervisor_id.required' =>
                'يرجى اختيار المشرف الأكاديمي.',

            'supervisor_id.integer' =>
                'رقم المشرف غير صالح.',

            'supervisor_id.exists' =>
                'المشرف المحدد غير موجود.',
        ]);

        // دمج المشكلة والحل في وصف المشروع

        $description =
            "المشكلة التي يعالجها المشروع:\n"
            . trim($validated['problem'])
            . "\n\n"
            . "الفكرة والحل المقترح:\n"
            . trim($validated['solution']);

        // جلب المشرف المحدد

        $supervisor = Supervisor::query()
            ->findOrFail($validated['supervisor_id']);

        // حفظ الفكرة وإرسال طلب الإشراف معاً

        $this->projectService->submitIdeaWithSupervision(
            $student,
            trim($validated['title']),
            $description,
            $supervisor
        );

        return redirect()
            ->route('student.supervisors')
            ->with(
                'success',
                'تم إرسال فكرة المشروع وطلب الإشراف بنجاح.'
            );
    }


    // التحقق من حساب الطالب الحالي

    private function currentStudent(
        Request $request
    ): Student {

        $user = $request->user();

        abort_unless(
            $user &&
            $user->role === 'student' &&
            $user->is_active,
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
}
