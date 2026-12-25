<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentActivationCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentActivationService
{
    private const MAX_ATTEMPTS = 5;
    private const EXPIRATION_HOURS = 24;

    /**
     * إصدار رمز تفعيل جديد للطالب.
     */
    public function generateCode(Student $student): string
    {
        return DB::transaction(function () use ($student) {

            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $user = $student->user;

            if (
                !$user ||
                $user->role !== 'student' ||
                $user->is_active ||
                $student->activationCode()->whereNotNull('used_at')->exists()
            ) {
                throw ValidationException::withMessages([
                    'student' => 'لا يمكن إصدار رمز تفعيل لهذا الحساب.',
                ]);
            }

            $code = (string) random_int(100000, 999999);

            StudentActivationCode::updateOrCreate(
                [
                    'student_id' => $student->id,
                ],
                [
                    'code_hash' => Hash::make($code),
                    'expires_at' => now()->addHours(
                        self::EXPIRATION_HOURS
                    ),
                    'used_at' => null,
                    'attempts' => 0,
                ]
            );

            return $code;
        });
    }

    /**
     * التحقق من الرمز وتفعيل حساب الطالب.
     */
    public function activate(
        Student $student,
        string $code,
        string $password
    ): void {

        $activated = DB::transaction(function () use (
            $student,
            $code,
            $password
        ) {

            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($student->id);

            $user = $student->user;

            $activation = StudentActivationCode::query()
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->first();

            if (
                !$user ||
                $user->role !== 'student' ||
                $user->is_active ||
                !$activation ||
                $activation->used_at !== null ||
                $activation->expires_at->lte(now()) ||
                $activation->attempts >= self::MAX_ATTEMPTS
            ) {
                return false;
            }

            if (!Hash::check($code, $activation->code_hash)) {

                $activation->increment('attempts');

                return false;
            }

            $user->password = $password;
            $user->is_active = true;
            $user->save();

            $activation->used_at = now();
            $activation->save();

            return true;
        });

        if (!$activated) {
            throw ValidationException::withMessages([
                'activation_code' =>
                    'تعذر تفعيل الحساب. تحقق من البيانات أو راجع المنسق.',
            ]);
        }
    }
}