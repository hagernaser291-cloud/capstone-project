<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class DepartmentController extends Controller
{
    // عرض الأقسام والإحصائيات
    public function index()
    {
        $departments = Department::with('coordinator.user')
            ->orderBy('id', 'desc')
            ->get();

        $totalDepartments = $departments->count();

        $assignedDepartments = $departments
            ->filter(fn ($department) => $department->coordinator !== null)
            ->count();

        $unassignedDepartments =
            $totalDepartments - $assignedDepartments;

        return view('admin.departments', [
            'dashboardRole' => 'admin',
            'departments' => $departments,
            'totalDepartments' => $totalDepartments,
            'assignedDepartments' => $assignedDepartments,
            'unassignedDepartments' => $unassignedDepartments,
        ]);
    }

    // إضافة قسم جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'required|string',
        ], [
            'name.required' => 'يرجى إدخال اسم القسم.',
            'name.unique' => 'اسم القسم موجود مسبقاً.',
            'name.max' => 'اسم القسم طويل جداً.',
            'description.required' => 'يرجى إدخال وصف القسم.',
        ]);

        Department::create($validated);

        return redirect()
            ->route('admin.departments')
            ->with('success', 'تم إضافة القسم بنجاح.');
    }

    // تعديل بيانات القسم
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments', 'name')
                    ->ignore($department->id),
            ],
            'description' => 'required|string',
        ], [
            'name.required' => 'يرجى إدخال اسم القسم.',
            'name.unique' => 'اسم القسم موجود مسبقاً.',
            'name.max' => 'اسم القسم طويل جداً.',
            'description.required' => 'يرجى إدخال وصف القسم.',
        ]);

        $department->update($validated);

        return redirect()
            ->route('admin.departments')
            ->with('success', 'تم تعديل القسم بنجاح.');
    }

    // حذف القسم
    public function destroy(Department $department)
    {
        if (
            $department->batches()->exists() ||
            $department->coordinator()->exists() ||
            $department->supervisors()->exists()
        ) {
            return redirect()
                ->route('admin.departments')
                ->with(
                    'error',
                    'لا يمكن حذف القسم لارتباطه ببيانات أكاديمية أخرى.'
                );
        }

        try {
            $department->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23503') {
                throw $exception;
            }

            return redirect()
                ->route('admin.departments')
                ->with(
                    'error',
                    'لا يمكن حذف القسم لوجود بيانات مرتبطة به.'
                );
        }

        return redirect()
            ->route('admin.departments')
            ->with('success', 'تم حذف القسم بنجاح.');
    }
}