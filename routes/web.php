<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\CoordinatorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Coordinator\StudentController;
use App\Http\Controllers\Student\TeamController;
use App\Http\Controllers\Student\SupervisionRequestController;
use App\Http\Controllers\Student\StageController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\NotificationController as StudentNotificationController;
/* ==========================================
   الصفحة الترحيبية
========================================== */

Route::view('/', 'welcome')
    ->name('capstone.home');


/* ==========================================
   حول المنصة
========================================== */

Route::view('/about', 'about')
    ->name('capstone.about');



/* ==========================================
   تسجيل الدخول والخروج الفعلي
========================================== */

Route::view('/ui/login', 'auth.portal', [
    'mode' => 'signin'
])->name('ui.login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('auth.login');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('auth.logout');
    
/* ==========================================
   إنشاء الحساب
========================================== */
// عرض واجهة إنشاء حساب الطالب
Route::view('/ui/register', 'auth.portal', [
    'mode' => 'signup',
])->name('ui.register');

// تنفيذ عملية تفعيل حساب الطالب
Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('auth.register');




/* ==========================================
   لوحة تحكم الطالب - Backend
========================================== */

Route::get('/student/dashboard',
    [StudentDashboardController::class, 'index']
)->middleware('role:student')
  ->name('student.dashboard');

/* ==========================================
   إدارة الفريق الأكاديمي - الطالب
========================================== */

Route::prefix('student')
    ->name('student.')
    ->middleware('role:student')
    ->group(function () {

        // عرض صفحة إدارة الفريق
        Route::get('/team',
            [TeamController::class, 'index']
        )->name('team');

        // عرض تفاصيل الفريق
        Route::get('/team-details',
            [TeamController::class, 'show']
        )->name('team-details');

        // إنشاء فريق جديد
        Route::post('/team',
            [TeamController::class, 'store']
        )->name('team.store');

        // تعديل بيانات الفريق
        Route::put('/team',
            [TeamController::class, 'update']
        )->name('team.update');

        // إرسال دعوة انضمام
        Route::post('/team/invitations',
            [TeamController::class, 'invite']
        )->name('team.invitations.store');

        // قبول دعوة الانضمام
        Route::patch('/team/invitations/{invitation}/accept',
            [TeamController::class, 'acceptInvitation']
        )->name('team.invitations.accept');

        // رفض دعوة الانضمام
        Route::patch('/team/invitations/{invitation}/reject',
            [TeamController::class, 'rejectInvitation']
        )->name('team.invitations.reject');
        // تحويل الرابط القديم إلى صفحة طلب الإشراف
        Route::get('/idea', function () {
            return redirect()->route('student.supervisors');
        })->name('idea');

                // عرض صفحة طلب الإشراف الموحدة
        Route::get('/supervisors',
            [SupervisionRequestController::class, 'index']
        )->name('supervisors');

        // إرسال فكرة المشروع وطلب الإشراف معاً
        Route::post('/supervisors/request',
            [SupervisionRequestController::class, 'store']
        )->name('supervisors.request');

    
    });



Route::get('/student/proposal', function () {
    return redirect()->route('student.stages');
})->middleware('role:student')->name('student.proposal');



/* ==========================================
   إدارة مراحل المشروع والأنشطة - الطالب
========================================== */

Route::prefix('student')
    ->name('student.')
    ->middleware('role:student')
    ->group(function () {

        // عرض مراحل المشروع والأنشطة
        Route::get('/stages',
            [StageController::class, 'index']
        )->name('stages');


        // إنشاء نشاط جديد
        Route::post('/stages/{stage}/activities',
            [StageController::class, 'storeActivity']
        )->name('stages.activities.store');


        // تعديل النشاط وتوزيعه
        Route::put('/activities/{activity}',
            [StageController::class, 'updateActivity']
        )->name('activities.update');


        // بدء تنفيذ النشاط
        Route::patch('/activities/{activity}/start',
            [StageController::class, 'startActivity']
        )->name('activities.start');


        // إرسال النشاط للمراجعة
        Route::patch('/activities/{activity}/submit',
            [StageController::class, 'submitActivity']
        )->name('activities.submit');

    });



/* صفحة الملفات المشتركة */

Route::view('/student/files', 'student.files', [
    'dashboardRole' => 'student',
])->middleware('role:student')->name('student.files');



// مسارات إشعارات الطالب

Route::prefix('student')
    ->name('student.')
    ->middleware('role:student')
    ->group(function () {

        // عرض الإشعارات
        Route::get('/notifications', [
            StudentNotificationController::class,
            'index'
        ])->name('notifications');

        // تحديد جميع الإشعارات كمقروءة
        Route::patch('/notifications/read-all', [
            StudentNotificationController::class,
            'markAllAsRead'
        ])->name('notifications.read-all');

        // حذف جميع الإشعارات
        Route::delete('/notifications/delete-all', [
            StudentNotificationController::class,
            'destroyAll'
        ])->name('notifications.delete-all');

        // تحديد إشعار كمقروء
        Route::patch('/notifications/{notification}/read', [
            StudentNotificationController::class,
            'markAsRead'
        ])->whereNumber('notification')
          ->name('notifications.read');

        // تحديد إشعار كغير مقروء
        Route::patch('/notifications/{notification}/unread', [
            StudentNotificationController::class,
            'markAsUnread'
        ])->whereNumber('notification')
          ->name('notifications.unread');

        // حذف إشعار محدد
        Route::delete('/notifications/{notification}', [
            StudentNotificationController::class,
            'destroy'
        ])->whereNumber('notification')
          ->name('notifications.destroy');

    });

/* صفحة الملف الشخصي */


/* ==========================================
   الملف الشخصي للطالب - Backend
========================================== */

Route::prefix('student')
    ->name('student.')
    ->middleware('role:student')
    ->group(function () {

        // عرض الملف الشخصي

        Route::get('/profile',
            [StudentProfileController::class, 'index']
        )->name('profile');


        // تحديث المعلومات الشخصية

        Route::patch('/profile',
            [StudentProfileController::class, 'update']
        )->name('profile.update');


        // تغيير كلمة المرور

        Route::put('/profile/password',
            [StudentProfileController::class, 'updatePassword']
        )->middleware('throttle:5,1')
          ->name('profile.password.update');

    });

/* ==========================================
   لوحة تحكم المشرف الأكاديمي
========================================== */
Route::view('/supervisor/dashboard', 'supervisor.dashboard', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')
  ->name('supervisor.dashboard');

/* صفحة طلبات الإشراف الأكاديمي */

Route::view('/supervisor/requests', 'supervisor.requests', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')->name('supervisor.requests');

/* ==========================================
   صفحة مشاريع المشرف الأكاديمي
========================================== */

Route::view('/supervisor/projects', 'supervisor.projects', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')->name('supervisor.projects');



/* ==========================================
   تفاصيل المشروع الأكاديمي - المشرف
========================================== */

Route::get('/supervisor/projects/{id}', function ($id) {

    // بيانات تجريبية لمرحلة Frontend

    $projects = [

        1 => [
            'id' => 1,
            'name' => 'منصة إدارة مشاريع التخرج',
            'team' => 'الفريق الأول',
            'stage' => 'التطوير',
            'progress' => 65,
            'description' => 'منصة رقمية متكاملة لإدارة دورة حياة مشاريع التخرج وتنظيم التواصل بين الطلاب والمشرفين والمنسق الأكاديمي.',
            'members' => [
                'الطالب السابع',
                'الطالب الثامن',
                'الطالب التاسع'
            ],
            'files' => [
                ['name' => 'وثيقة تحليل المتطلبات.pdf', 'stage' => 'التحليل', 'status' => 'تمت المراجعة'],
                ['name' => 'تصميم واجهات المنصة.pdf', 'stage' => 'التصميم', 'status' => 'تمت المراجعة'],
            ],
            'note' => 'يرجى استكمال الوظائف الأساسية للمنصة ومراجعة التكامل بين الواجهات.',
        ],

        2 => [
            'id' => 2,
            'name' => 'نظام إدارة العيادات',
            'team' => 'الفريق الثاني',
            'stage' => 'التصميم',
            'progress' => 40,
            'description' => 'نظام إلكتروني لإدارة العيادات وتنظيم المواعيد والسجلات الطبية.',
            'members' => [
                'الطالب الأول',
                'الطالب الثاني',
                'الطالب الثالث',
                'الطالب الرابع'
            ],
            'files' => [
                ['name' => 'تحليل النظام.pdf', 'stage' => 'التحليل', 'status' => 'تمت المراجعة'],
                ['name' => 'تصميم واجهات النظام.pdf', 'stage' => 'التصميم', 'status' => 'بانتظار المراجعة'],
            ],
            'note' => 'يرجى مراجعة تصميم واجهات النظام والتأكد من سهولة الاستخدام.',
        ],

        3 => [
            'id' => 3,
            'name' => 'منصة تعليم إلكتروني',
            'team' => 'الفريق الثالث',
            'stage' => 'التحليل',
            'progress' => 25,
            'description' => 'منصة تعليمية لتسهيل الوصول إلى المحتوى الأكاديمي وتنظيم العملية التعليمية.',
            'members' => [
                'الطالب الأول',
                'الطالب الثاني',
                'الطالب الثالث'
            ],
            'files' => [
                ['name' => 'وثيقة تحليل المتطلبات.pdf', 'stage' => 'التحليل', 'status' => 'بانتظار المراجعة'],
            ],
            'note' => 'يرجى تحديد المتطلبات الوظيفية وغير الوظيفية للمشروع.',
        ],

    ];

    abort_unless(isset($projects[$id]), 404);

    return view('supervisor.project-details', [
        'dashboardRole' => 'supervisor',
        'project' => $projects[$id],
    ]);

})->whereNumber('id')->middleware('role:supervisor')->name('supervisor.projects.show');

/* ==========================================
   صفحة مراجعة الملفات - المشرف الأكاديمي
========================================== */

Route::view('/supervisor/reviews', 'supervisor.reviews', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')->name('supervisor.reviews');

/* ==========================================
   الملاحظات والتوجيهات الأكاديمية
========================================== */

Route::view('/supervisor/notes', 'supervisor.notes', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')->name('supervisor.notes');

/* ==========================================
   إشعارات المشرف الأكاديمي
========================================== */

Route::view('/supervisor/notifications', 'supervisor.alerts', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')->name('supervisor.notifications');

/* ==========================================
   الملف الشخصي للمشرف الأكاديمي
========================================== */

Route::view('/supervisor/profile', 'supervisor.profile', [
    'dashboardRole' => 'supervisor',
])->middleware('role:supervisor')->name('supervisor.profile');

/* لوحة التحكم العامة */
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('role:admin')
    ->name('admin.dashboard');
// ==========================================
// Admin - Academic Years Management
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        // عرض الأعوام الدراسية
        Route::get('/academic-years',
            [AcademicYearController::class, 'index'])
            ->name('academic-years');

        // إضافة عام دراسي
        Route::post('/academic-years',
            [AcademicYearController::class, 'store'])
            ->name('academic-years.store');

        // تعديل عام دراسي
        Route::put('/academic-years/{academicYear}',
            [AcademicYearController::class, 'update'])
            ->name('academic-years.update');

        // تفعيل عام دراسي
        Route::patch('/academic-years/{academicYear}/activate',
            [AcademicYearController::class, 'activate'])
            ->name('academic-years.activate');

        // حذف عام دراسي
        Route::delete('/academic-years/{academicYear}',
            [AcademicYearController::class, 'destroy'])
            ->name('academic-years.destroy');

    });

/* ==========================================
   إدارة الأقسام الأكاديمية
========================================== */

Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        Route::get('/departments', [DepartmentController::class, 'index'])
            ->name('departments');

        Route::post('/departments', [DepartmentController::class, 'store'])
            ->name('departments.store');

        Route::put('/departments/{department}', [DepartmentController::class, 'update'])
            ->name('departments.update');

        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])
            ->name('departments.destroy');

    });
/* إدارة الدفعات الطلابية */

/*
|--------------------------------------------------------------------------
| Admin - Batches Management
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        Route::get('/batches', [BatchController::class, 'index'])
            ->name('batches');

        Route::post('/batches', [BatchController::class, 'store'])
            ->name('batches.store');

        Route::put('/batches/{batch}', [BatchController::class, 'update'])
            ->name('batches.update');

        Route::delete('/batches/{batch}', [BatchController::class, 'destroy'])
            ->name('batches.destroy');

    });

/* إدارة المنسقين الأكاديميين */

/*
|--------------------------------------------------------------------------
| Admin - Coordinators Management
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        Route::get('/coordinators',
            [CoordinatorController::class, 'index']
        )->name('coordinators');

        Route::post('/coordinators',
            [CoordinatorController::class, 'store']
        )->name('coordinators.store');

        Route::put('/coordinators/{coordinator}',
            [CoordinatorController::class, 'update']
        )->name('coordinators.update');

        Route::patch('/coordinators/{coordinator}/deactivate',
            [CoordinatorController::class, 'deactivate']
        )->name('coordinators.deactivate');

        Route::patch('/coordinators/{coordinator}/activate',
            [CoordinatorController::class, 'activate']
        )->name('coordinators.activate');

    });

/* ==========================================
   إدارة الطلاب - المنسق الأكاديمي
========================================== */
Route::prefix('coordinator')
    ->name('coordinator.')
    ->middleware('role:coordinator')
    ->group(function () {

        Route::get('/students',
            [StudentController::class, 'index']
        )->name('students');

        Route::post('/students',
            [StudentController::class, 'store']
        )->name('students.store');

        Route::patch('/students/{student}/activation-code',
            [StudentController::class, 'regenerateCode']
        )->middleware('throttle:5,1')
         ->name('students.regenerate-code');

    });