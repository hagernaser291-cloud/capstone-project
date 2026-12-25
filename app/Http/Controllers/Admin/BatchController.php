<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Department;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class BatchController extends Controller
{
    /**
     * عرض الدفعات والإحصائيات
     */
    public function index()
    {
        $batches = Batch::with([
    'department.coordinator.user',
    'academicYear'
        ])
        ->withCount('students')
        ->latest('id')
        ->get();

        $departments = Department::orderBy('name')->get();

        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        $totalBatches = $batches->count();

        $activeYearBatches = $batches->filter(function ($batch) {
            return $batch->academicYear?->is_active;
        })->count();

        $inactiveYearBatches = $totalBatches - $activeYearBatches;

        return view('admin.batches', [
            'dashboardRole' => 'admin',
            'batches' => $batches,
            'departments' => $departments,
            'academicYears' => $academicYears,
            'totalBatches' => $totalBatches,
            'activeYearBatches' => $activeYearBatches,
            'inactiveYearBatches' => $inactiveYearBatches,
        ]);
    }


    /**
     * إضافة دفعة جديدة
     */
    public function store(Request $request)
    {
        $validated = $this->validateBatch($request);

        Batch::create($validated);

        return redirect()
            ->route('admin.batches')
            ->with('success', 'تم إضافة الدفعة بنجاح.');
    }


    /**
     * تعديل بيانات الدفعة
     */
    public function update(Request $request, Batch $batch)
    {
        $validated = $this->validateBatch($request, $batch);

        // منع تغيير القسم أو العام لدفعة مرتبطة بطلاب
        if (
            $batch->students()->exists() &&
            (
                (int) $validated['department_id'] !== (int) $batch->department_id ||
                (int) $validated['academic_year_id'] !== (int) $batch->academic_year_id
            )
        ) {
            return back()
                ->withInput()
                ->with('error', 'لا يمكن تغيير القسم أو العام الدراسي لدفعة مرتبطة بطلاب.');
        }

        $batch->update($validated);

        return redirect()
            ->route('admin.batches')
            ->with('success', 'تم تعديل بيانات الدفعة بنجاح.');
    }


    /**
     * حذف الدفعة
     */
    public function destroy(Batch $batch)
    {
        if ($batch->students()->exists()) {

            return redirect()
                ->route('admin.batches')
                ->with('error', 'لا يمكن حذف الدفعة لأنها مرتبطة بطلاب.');
        }

        try {

            $batch->delete();

        } catch (QueryException $exception) {

            if ((string) $exception->getCode() !== '23503') {
                throw $exception;
            }

            return redirect()
                ->route('admin.batches')
                ->with('error', 'لا يمكن حذف الدفعة لارتباطها بسجلات أخرى.');
        }

        return redirect()
            ->route('admin.batches')
            ->with('success', 'تم حذف الدفعة بنجاح.');
    }


    /**
     * التحقق من صحة بيانات الدفعة
     */
    private function validateBatch(
        Request $request,
        ?Batch $batch = null
    ): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $uniqueName = Rule::unique('batches', 'name')
            ->where(function ($query) use ($request) {

                return $query
                    ->where('department_id', $request->input('department_id'))
                    ->where('academic_year_id', $request->input('academic_year_id'));

            });

        if ($batch) {
            $uniqueName->ignore($batch->id);
        }

        return $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                $uniqueName,
            ],

            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],

            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,id',
            ],

        ], [

            'name.required' => 'يرجى إدخال اسم الدفعة.',
            'name.string' => 'اسم الدفعة غير صحيح.',
            'name.max' => 'اسم الدفعة طويل جداً.',
            'name.unique' => 'اسم الدفعة موجود مسبقاً في القسم والعام الدراسي المحددين.',

            'department_id.required' => 'يرجى اختيار القسم الأكاديمي.',
            'department_id.integer' => 'رقم القسم غير صحيح.',
            'department_id.exists' => 'القسم الأكاديمي المحدد غير موجود.',

            'academic_year_id.required' => 'يرجى اختيار العام الدراسي.',
            'academic_year_id.integer' => 'رقم العام الدراسي غير صحيح.',
            'academic_year_id.exists' => 'العام الدراسي المحدد غير موجود.',

        ]);
    }
}
