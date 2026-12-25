<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    /**
     * عرض الأعوام الدراسية والإحصائيات.
     */
    public function index()
    {
        $academicYears = AcademicYear::withCount('batches')
            ->orderByDesc('start_date')
            ->get();

        $totalAcademicYears = $academicYears->count();

        $activeAcademicYears = $academicYears
            ->where('is_active', true)
            ->count();

        $inactiveAcademicYears = $academicYears
            ->where('is_active', false)
            ->count();

        $currentAcademicYear = $academicYears
            ->firstWhere('is_active', true);

        return view('admin.academic-years', [

            'academicYears' => $academicYears,

            'totalAcademicYears' => $totalAcademicYears,

            'activeAcademicYears' => $activeAcademicYears,

            'inactiveAcademicYears' => $inactiveAcademicYears,

            'currentAcademicYear' => $currentAcademicYear,

            'dashboardRole' => 'admin',

        ]);
    }


    /**
     * إضافة عام دراسي جديد.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                'unique:academic_years,name',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

        ], $this->validationMessages());

        $validated['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($validated) {

            DB::statement(
                'LOCK TABLE academic_years IN SHARE ROW EXCLUSIVE MODE'
            );

            if ($validated['is_active']) {

                AcademicYear::where('is_active', true)
                    ->update(['is_active' => false]);

            }

            AcademicYear::create($validated);

        });

        return redirect()
            ->route('admin.academic-years')
            ->with('success', 'تم إضافة العام الدراسي بنجاح.');
    }


    /**
     * تعديل بيانات العام الدراسي.
     */
    public function update(
        Request $request,
        AcademicYear $academicYear
    ) {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('academic_years', 'name')
                    ->ignore($academicYear->id),
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

        ], $this->validationMessages());

        $validated['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use (
            $validated,
            $academicYear
        ) {

            DB::statement(
                'LOCK TABLE academic_years IN SHARE ROW EXCLUSIVE MODE'
            );

            if ($validated['is_active']) {

                AcademicYear::where('is_active', true)
                    ->where('id', '!=', $academicYear->id)
                    ->update(['is_active' => false]);

            }

            $academicYear->update($validated);

        });

        return redirect()
            ->route('admin.academic-years')
            ->with('success', 'تم تعديل العام الدراسي بنجاح.');
    }


    /**
     * تفعيل عام دراسي.
     */
    public function activate(AcademicYear $academicYear)
    {
        DB::transaction(function () use ($academicYear) {

            DB::statement(
                'LOCK TABLE academic_years IN SHARE ROW EXCLUSIVE MODE'
            );

            $year = AcademicYear::findOrFail($academicYear->id);

            AcademicYear::where('is_active', true)
                ->where('id', '!=', $year->id)
                ->update(['is_active' => false]);

            $year->update([
                'is_active' => true,
            ]);

        });

        return redirect()
            ->route('admin.academic-years')
            ->with('success', 'تم تفعيل العام الدراسي بنجاح.');
    }


    /**
     * حذف العام الدراسي.
     */
    public function destroy(AcademicYear $academicYear)
    {
        try {

            $error = DB::transaction(function () use ($academicYear) {

                DB::statement(
                    'LOCK TABLE academic_years IN SHARE ROW EXCLUSIVE MODE'
                );

                $year = AcademicYear::findOrFail($academicYear->id);

                if ($year->is_active) {
                    return 'لا يمكن حذف العام الدراسي النشط.';
                }

                if ($year->batches()->exists()) {
                    return 'لا يمكن حذف العام الدراسي لارتباطه بدفعات أكاديمية.';
                }

                $year->delete();

                return null;

            });

            if ($error !== null) {
                return back()->with('error', $error);
            }

            return redirect()
                ->route('admin.academic-years')
                ->with('success', 'تم حذف العام الدراسي بنجاح.');

        } catch (QueryException $exception) {

            if ((string) $exception->getCode() === '23503') {
                return back()->with(
                    'error',
                    'لا يمكن حذف العام الدراسي لوجود بيانات مرتبطة به.'
                );
            }

            throw $exception;

        }
    }


    /**
     * رسائل التحقق من صحة البيانات.
     */
    private function validationMessages(): array
    {
        return [

            'name.required' =>
                'يرجى إدخال اسم العام الدراسي.',

            'name.string' =>
                'يجب أن يكون اسم العام الدراسي نصاً.',

            'name.max' =>
                'اسم العام الدراسي طويل جداً.',

            'name.unique' =>
                'اسم العام الدراسي موجود مسبقاً.',

            'start_date.required' =>
                'يرجى تحديد تاريخ بداية العام الدراسي.',

            'start_date.date' =>
                'تاريخ البداية غير صحيح.',

            'end_date.required' =>
                'يرجى تحديد تاريخ نهاية العام الدراسي.',

            'end_date.date' =>
                'تاريخ النهاية غير صحيح.',

            'end_date.after' =>
                'يجب أن يكون تاريخ النهاية بعد تاريخ البداية.',

            'is_active.boolean' =>
                'حالة العام الدراسي غير صحيحة.',

        ];
    }
}
