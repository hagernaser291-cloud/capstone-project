<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\Batch;
use App\Models\Coordinator;

class DashboardController extends Controller
{
    public function index()
    {
        // الحصول على العام الدراسي النشط
        $currentAcademicYear = AcademicYear::where(
            'is_active', true
        )->first();

        // حساب الإحصائيات الفعلية
        $totalAcademicYears = AcademicYear::count();

        $totalDepartments = Department::count();

        $totalBatches = Batch::count();

        $totalCoordinators = Coordinator::count();

        // إرسال البيانات إلى واجهة لوحة التحكم
        return view('admin.dashboard', [
            'dashboardRole' => 'admin',
            'currentAcademicYear' => $currentAcademicYear,
            'totalAcademicYears' => $totalAcademicYears,
            'totalDepartments' => $totalDepartments,
            'totalBatches' => $totalBatches,
            'totalCoordinators' => $totalCoordinators,
        ]);
    }
}