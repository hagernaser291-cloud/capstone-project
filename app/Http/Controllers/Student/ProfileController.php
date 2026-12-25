<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    // عرض الملف الشخصي

    public function index()
    {
        $student = $this->currentStudent();

        $student->load([
            'user',
            'batch.department',
            'batch.academicYear',
        ]);

        return view('student.profile', [

            'dashboardRole' => 'student',

            'student' => $student,

            'user' => $student->user,

            'batch' => $student->batch,

            'department' => $student->batch->department,

            'academicYear' => $student->batch->academicYear,
        ]);
    }


    // تحديث المعلومات الشخصية

    public function update(Request $request)
    {
        $student = $this->currentStudent();

        $validated = $request->validate([

            'phone' => [
                'present',
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+() -]+$/',
            ],

        ], [

            'phone.present' =>
                'يرجى إرسال حقل رقم الهاتف.',

            'phone.string' =>
                'رقم الهاتف غير صالح.',

            'phone.max' =>
                'رقم الهاتف يجب ألا يتجاوز 20 حرفاً.',

            'phone.regex' =>
                'يرجى إدخال رقم هاتف صالح.',
        ]);


        // تحديث رقم الهاتف فقط

        $student->user->update([
            'phone' => $validated['phone'],
        ]);

        return redirect()
            ->route('student.profile')
            ->with(
                'success',
                'تم تحديث المعلومات الشخصية بنجاح.'
            );
    }


    // تغيير كلمة المرور

    public function updatePassword(Request $request)
    {
        $student = $this->currentStudent();

        $validated = $request->validate([

            'current_password' => [
                'bail',
                'required',
                'string',
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'confirmed',

                function ($attribute, $value, $fail) {

                    if (strlen($value) > 72) {
                        $fail(
                            'كلمة المرور يجب ألا تتجاوز 72 بايت.'
                        );
                    }

                },
            ],

        ], [

            'current_password.required' =>
                'يرجى إدخال كلمة المرور الحالية.',

            'password.required' =>
                'يرجى إدخال كلمة المرور الجديدة.',

            'password.min' =>
                'كلمة المرور يجب ألا تقل عن 8 أحرف.',

            'password.confirmed' =>
                'تأكيد كلمة المرور غير مطابق.',
        ]);


        DB::transaction(function () use (
            $student,
            $validated,
            $request
        ) {

            $user = $student->user()
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $user->is_active
                && $user->role === 'student',
                403
            );


            // التحقق من كلمة المرور الحالية

            if (!Hash::check(
                $validated['current_password'],
                $user->password
            )) {

                throw ValidationException::withMessages([

                    'current_password' =>
                        'كلمة المرور الحالية غير صحيحة.',

                ]);
            }


            // منع استخدام كلمة المرور نفسها

            if (Hash::check(
                $validated['password'],
                $user->password
            )) {

                throw ValidationException::withMessages([

                    'password' =>
                        'يجب أن تختلف كلمة المرور الجديدة عن الحالية.',

                ]);
            }


            // تحديث كلمة المرور

            $user->password = Hash::make(
                $validated['password']
            );

            // إبطال رموز تذكر تسجيل الدخول السابقة

            $user->setRememberToken(Str::random(60));

            $user->save();


            // حذف جلسات تسجيل الدخول الأخرى

            if (config('session.driver') === 'database') {

                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->where(
                        'id',
                        '!=',
                        $request->session()->getId()
                    )
                    ->delete();
            }

        }, 3);


        // تجديد الجلسة الحالية

        $request->session()->regenerate(true);

        $request->session()->regenerateToken();


        return redirect()
            ->route('student.profile')
            ->with(
                'success',
                'تم تغيير كلمة المرور بنجاح.'
            );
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
