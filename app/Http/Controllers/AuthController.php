<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Services\StudentActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * تسجيل الدخول لجميع المستخدمين.
     */
    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        $validator = validator($request->all(), [
            'email' => 'required|email|max:255',
            'password' => 'required|string',
            'role' => 'required|in:admin,coordinator,supervisor,student',
        ], [
            'email.required' =>
                'يرجى إدخال البريد الإلكتروني.',

            'email.email' =>
                'يرجى إدخال بريد إلكتروني صحيح.',

            'password.required' =>
                'يرجى إدخال كلمة المرور.',

            'role.required' =>
                'يرجى اختيار نوع الحساب.',

            'role.in' =>
                'نوع الحساب غير صحيح.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('ui.login')
                ->withErrors($validator, 'login')
                ->withInput($request->only('email', 'role'));
        }

        $validated = $validator->validated();

        $user = User::where(
            'email',
            $validated['email']
        )->first();

        // التحقق من بيانات الحساب.
        if (
            !$user ||
            $user->role !== $validated['role'] ||
            !Hash::check(
                $validated['password'],
                $user->password
            )
        ) {
            return redirect()
                ->route('ui.login')
                ->withErrors([
                    'email' =>
                        'بيانات تسجيل الدخول غير صحيحة.',
                ], 'login')
                ->withInput(
                    $request->only('email', 'role')
                );
        }

        // التحقق من حالة الحساب.
        if (!$user->is_active) {
            return redirect()
                ->route('ui.login')
                ->withErrors([
                    'email' => 'هذا الحساب غير نشط.',
                ], 'login')
                ->withInput(
                    $request->only('email', 'role')
                );
        }

        // التأكد من وجود السجل الأكاديمي للطالب.
        if (
            $user->role === 'student' &&
            !$user->student
        ) {
            return redirect()
                ->route('ui.login')
                ->withErrors([
                    'email' =>
                        'لا يوجد سجل أكاديمي مرتبط بهذا الحساب.',
                ], 'login')
                ->withInput(
                    $request->only('email', 'role')
                );
        }

        // إنشاء جلسة تسجيل الدخول.
        Auth::login($user);

        $request->session()->regenerate();

        return match ($user->role) {

            'admin' => redirect()
                ->route('admin.dashboard'),

            'coordinator' => redirect()
                ->route('coordinator.students'),

            'supervisor' => redirect()
                ->route('supervisor.dashboard'),

            'student' => redirect()
                ->route('student.dashboard'),

        };
    }

    /**
     * تفعيل حساب الطالب المسجل مسبقاً.
     */
    public function register(
        Request $request,
        StudentActivationService $activationService
    ) {
        $request->merge([
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),

            'student_id' => trim(
                (string) $request->input('student_id')
            ),
        ]);

        $validator = validator($request->all(), [

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'student_id' => [
                'required',
                'string',
                'max:255',
            ],

            'activation_code' => [
                'required',
                'string',
                'regex:/^[0-9]{6}$/',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',

                function ($attribute, $value, $fail) {

                    if (strlen($value) > 72) {
                        $fail('كلمة المرور طويلة جداً.');
                    }

                },
            ],

        ], [

            'email.required' =>
                'يرجى إدخال البريد الجامعي.',

            'email.email' =>
                'يرجى إدخال بريد إلكتروني صحيح.',

            'student_id.required' =>
                'يرجى إدخال الرقم الجامعي.',

            'activation_code.required' =>
                'يرجى إدخال رمز التفعيل.',

            'activation_code.regex' =>
                'يجب أن يتكون رمز التفعيل من ستة أرقام.',

            'password.required' =>
                'يرجى إدخال كلمة المرور.',

            'password.min' =>
                'يجب ألا تقل كلمة المرور عن ثمانية أحرف.',

            'password.confirmed' =>
                'كلمتا المرور غير متطابقتين.',

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('ui.register')
                ->withErrors($validator, 'register')
                ->withInput(
                    $request->only('email', 'student_id')
                );
        }

        $validated = $validator->validated();

        // البحث عن الطالب باستخدام بياناته الأكاديمية.
        $student = Student::query()
            ->where(
                'student_number',
                $validated['student_id']
            )
            ->whereHas('user', function ($query) use ($validated) {

                $query->where(
                    'email',
                    $validated['email']
                )->where('role', 'student');

            })
            ->first();

        // منع تفعيل حساب غير مطابق.
        if (!$student) {
            return redirect()
                ->route('ui.register')
                ->withErrors([
                    'activation_code' =>
                        'تعذر تفعيل الحساب. تحقق من البيانات أو راجع المنسق.',
                ], 'register')
                ->withInput(
                    $request->only('email', 'student_id')
                );
        }

        try {

            $activationService->activate(
                $student,
                $validated['activation_code'],
                $validated['password']
            );

        } catch (ValidationException $exception) {

            return redirect()
                ->route('ui.register')
                ->withErrors(
                    $exception->errors(),
                    'register'
                )
                ->withInput(
                    $request->only('email', 'student_id')
                );

        }

        // نجاح التفعيل والتوجيه إلى تسجيل الدخول.
        return redirect()
            ->route('ui.login')
            ->with(
                'success',
                'تم تفعيل حسابك بنجاح. يمكنك الآن تسجيل الدخول.'
            )
            ->withInput([
                'email' => $validated['email'],
                'role' => 'student',
            ]);
    }

    /**
     * تسجيل الخروج.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('ui.login');
    }
}
