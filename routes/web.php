
<?php

use Illuminate\Support\Facades\Route;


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
   تسجيل الدخول
========================================== */

Route::view('/ui/login', 'auth.portal', [
    'mode' => 'signin'
])->name('ui.login');


/* ==========================================
   إنشاء الحساب
========================================== */

Route::view('/ui/register', 'auth.portal', [
    'mode' => 'signup'
])->name('ui.register');

Route::view('/student/dashboard', 'student.dashboard', [
    'dashboardRole' => 'student',
])->name('student.dashboard');

Route::view('/student/team', 'student.team', [
    'dashboardRole' => 'student',
])->name('student.team');

Route::view('/student/team-details', 'student.team-details', [
    'dashboardRole' => 'student',
])->name('student.team-details');

Route::view('/student/idea', 'student.project-idea', [
    'dashboardRole' => 'student',
])->name('student.idea');

Route::view('/student/supervisors', 'student.select-supervisor', [
    'dashboardRole' => 'student',
])->name('student.supervisors');

Route::view('/student/proposal', 'student.proposal', [
    'dashboardRole' => 'student',
])->name('student.proposal');


Route::view('/student/stages', 'student.stages', [
    'dashboardRole' => 'student',
])->name('student.stages');


/* صفحة الملفات المشتركة */

Route::view('/student/files', 'student.files', [
    'dashboardRole' => 'student',
])->name('student.files');


Route::view('/student/notifications', 'student.alerts', [
    'dashboardRole' => 'student',
])->name('student.notifications');

/* صفحة الملف الشخصي */

Route::view('/student/profile', 'student.profile', [
    'dashboardRole' => 'student',
])->name('student.profile');


/* ==========================================
   لوحة تحكم المشرف الأكاديمي
========================================== */

Route::view('/supervisor/dashboard', 'supervisor.dashboard', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.dashboard');

/* صفحة طلبات الإشراف الأكاديمي */

Route::view('/supervisor/requests', 'supervisor.requests', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.requests');

/* ==========================================
   صفحة مشاريع المشرف الأكاديمي
========================================== */

Route::view('/supervisor/projects', 'supervisor.projects', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.projects');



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

})->whereNumber('id')->name('supervisor.projects.show');

/* ==========================================
   صفحة مراجعة الملفات - المشرف الأكاديمي
========================================== */

Route::view('/supervisor/reviews', 'supervisor.reviews', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.reviews');

/* ==========================================
   الملاحظات والتوجيهات الأكاديمية
========================================== */

Route::view('/supervisor/notes', 'supervisor.notes', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.notes');

/* ==========================================
   إشعارات المشرف الأكاديمي
========================================== */

Route::view('/supervisor/notifications', 'supervisor.alerts', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.notifications');

/* ==========================================
   الملف الشخصي للمشرف الأكاديمي
========================================== */

Route::view('/supervisor/profile', 'supervisor.profile', [
    'dashboardRole' => 'supervisor',
])->name('supervisor.profile');

/* لوحة التحكم العامة */

Route::view('/admin/dashboard', 'admin.dashboard', [
    'dashboardRole' => 'admin',
])->name('admin.dashboard');

/* ==========================================
   إدارة الأعوام الدراسية
========================================== */

Route::view('/admin/academic-years', 'admin.academic-years', [
    'dashboardRole' => 'admin',
])->name('admin.academic-years');

/* ==========================================
   إدارة الأقسام الأكاديمية
========================================== */

Route::view('/admin/departments', 'admin.departments', [
    'dashboardRole' => 'admin',
])->name('admin.departments');

/* إدارة الدفعات الطلابية */

Route::view('/admin/batches', 'admin.batches', [
    'dashboardRole' => 'admin',
])->name('admin.batches');

/* إدارة المنسقين الأكاديميين */

Route::view('/admin/coordinators', 'admin.coordinators', [
    'dashboardRole' => 'admin',
])->name('admin.coordinators');

/* ==========================================
   إدارة الطلاب - المنسق الأكاديمي
========================================== */

Route::view('/coordinator/students', 'coordinator.students', [
    'dashboardRole' => 'coordinator',
])->name('coordinator.students');