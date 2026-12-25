<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Student;
use App\Models\User;
use App\Services\StudentActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class StudentController extends Controller
{
    /**
     * عرض طلاب القسم الخاص بالمنسق.
     */
    public function index(Request $request)
    {
        $department = $this->getDepartment($request);

        $students = Student::with([
            'user',
            'batch.department',
            'batch.academicYear',
            'activationCode',
        ])
        ->whereHas('batch', function ($query) use ($department) {
            $query->where('department_id', $department->id);
        })
        ->latest('id')
        ->get();

        $batches = Batch::with('academicYear')
            ->where('department_id', $department->id)
            ->orderBy('name')
            ->get();

        $totalStudents = $students->count();

        $activeStudents = $students->filter(
            fn ($student) => $student->user->is_active
        )->count();

        $pendingStudents = $students->filter(
            fn ($student) =>
                !$student->user->is_active &&
                $student->activationCode &&
                $student->activationCode->used_at === null
        )->count();

        $inactiveStudents = $totalStudents
            - $activeStudents
            - $pendingStudents;

        return view('coordinator.students', [
            'dashboardRole' => 'coordinator',
            'department' => $department,
            'students' => $students,
            'batches' => $batches,
            'totalStudents' => $totalStudents,
            'activeStudents' => $activeStudents,
            'pendingStudents' => $pendingStudents,
            'inactiveStudents' => $inactiveStudents,
        ]);
    }

    /**
     * تسجيل بيانات طالب وإصدار رمز التفعيل.
     */
    public function store(
        Request $request,
        StudentActivationService $activationService
    ) {
        $department = $this->getDepartment($request);

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
            'student_number' => trim(
                (string) $request->input('student_number')
            ),
        ]);

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'student_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'student_number'),
            ],

            'batch_id' => [
                'bail',
                'required',
                'integer',
                Rule::exists('batches', 'id')
                    ->where('department_id', $department->id),
            ],

        ], [

            'name.required' =>
                'يرجى إدخال اسم الطالب.',

            'email.required' =>
                'يرجى إدخال البريد الجامعي.',

            'email.email' =>
                'يرجى إدخال بريد إلكتروني صحيح.',

            'email.unique' =>
                'البريد الإلكتروني مسجل مسبقاً.',

            'phone.required' =>
                'يرجى إدخال رقم الهاتف.',

            'phone.max' =>
                'رقم الهاتف طويل جداً.',

            'student_number.required' =>
                'يرجى إدخال الرقم الجامعي.',

            'student_number.unique' =>
                'الرقم الجامعي مسجل مسبقاً.',

            'batch_id.required' =>
                'يرجى اختيار الدفعة.',

            'batch_id.exists' =>
                'الدفعة المحددة غير متاحة ضمن قسمك.',

        ]);

        try {

            $result = DB::transaction(function () use (
                $validated,
                $department,
                $activationService
            ) {

                $batch = Batch::query()
                    ->where('department_id', $department->id)
                    ->lockForUpdate()
                    ->find($validated['batch_id']);

                if (!$batch) {
                    throw ValidationException::withMessages([
                        'batch_id' =>
                            'الدفعة المحددة لم تعد متاحة.',
                    ]);
                }

                // إنشاء حساب غير نشط.
                $user = new User();

                $user->name = $validated['name'];
                $user->email = $validated['email'];
                $user->phone = $validated['phone'];

                // كلمة مرور عشوائية غير معروفة للطالب.
                $user->password = Str::random(48);

                $user->role = 'student';
                $user->is_active = false;

                $user->save();

                // إنشاء السجل الأكاديمي.
                $student = Student::create([
                    'user_id' => $user->id,
                    'student_number' =>
                        $validated['student_number'],
                    'batch_id' => $batch->id,
                ]);

                // إصدار رمز التفعيل.
                $code = $activationService
                    ->generateCode($student);

                return [
                    'student' => $student,
                    'code' => $code,
                ];
            });

        } catch (QueryException $exception) {

            if ((string) $exception->getCode() === '23505') {

                throw ValidationException::withMessages([
                    'email' =>
                        'البريد أو الرقم الجامعي مسجل مسبقاً.',
                ]);
            }

            throw $exception;
        }

        return redirect()
            ->route('coordinator.students')
            ->with('success', 'تم تسجيل الطالب بنجاح.')
            ->with('activation_code', $result['code'])
            ->with('activation_student', $validated['name']);
    }

    /**
     * إعادة إصدار رمز التفعيل.
     */
    public function regenerateCode(
        Request $request,
        Student $student,
        StudentActivationService $activationService
    ) {
        $department = $this->getDepartment($request);

        abort_unless(
            $student->batch &&
            (int) $student->batch->department_id ===
            (int) $department->id,
            403,
            'ليس لديك صلاحية لإدارة هذا الطالب.'
        );

        $code = $activationService->generateCode($student);

        return redirect()
            ->route('coordinator.students')
            ->with('success', 'تم إصدار رمز تفعيل جديد.')
            ->with('activation_code', $code)
            ->with('activation_student', $student->user->name);
    }

    /**
     * تحديد القسم الخاص بالمنسق الحالي.
     */
    private function getDepartment(Request $request)
    {
        $coordinator = $request->user()?->coordinator;

        abort_unless(
            $coordinator && $coordinator->department,
            403,
            'لا يوجد قسم أكاديمي مرتبط بحساب المنسق.'
        );

        return $coordinator->department;
    }
}