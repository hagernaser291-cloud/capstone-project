
@php

    $role = $role ?? 'student';

    $menus = [

        'admin' => [

    [
        'label' => 'لوحة التحكم',
        'url' => '/admin/dashboard',
        'active' => request()->routeIs('admin.dashboard')
    ],

    [
    'label' => 'الأعوام الدراسية',
    'url' => route('admin.academic-years'),
    'active' => request()->routeIs('admin.academic-years')
],

    [
    'label' => 'الأقسام الأكاديمية',
    'url' => route('admin.departments'),
    'active' => request()->routeIs('admin.departments')
],

    [
    'label' => 'الدفع',
    'url' => route('admin.batches'),
    'active' => request()->routeIs('admin.batches')
],

    [
    'label' => 'المنسقون',
    'url' => route('admin.coordinators'),
    'active' => request()->routeIs('admin.coordinators')
],

],
        'student' => [

            [
                'label' => 'لوحة التحكم',
                'url' => '/student/dashboard',
                'active' => request()->is('student/dashboard')
            ],

            [
                'label' => 'فريقي',
                'url' => '/student/team',
                'active' => request()->is('student/team*')
            ],

           ['label' => 'فكرة المشروع', 'url' => '/student/idea', 'active' => request()->routeIs('student.idea', 'student.supervisors')],

            ['label' => 'المقترح', 'url' => '/student/proposal', 'active' => request()->routeIs('student.proposal')],

            
            ['label' => 'مراحل المشروع', 'url' => '/student/stages', 'active' => request()->routeIs('student.stages')],


            
            ['label' => 'الملفات', 'url' => '/student/files', 'active' => request()->routeIs('student.files')],


            ['label' => 'الإشعارات', 'url' => route('student.notifications'), 'active' => request()->routeIs('student.notifications')],
            [
    'label' => 'الملف الشخصي',
    'url' => route('student.profile'),
    'active' => request()->routeIs('student.profile')
],

        ],


        'supervisor' => [

            [
                'label' => 'لوحة التحكم',
                'url' => '/supervisor/dashboard',
                'active' => request()->is('supervisor/dashboard')
            ],

            [
                'label' => 'طلبات الإشراف',
                'url' => route('supervisor.requests'),
                'active' => request()->routeIs('supervisor.requests')
            ],

            [
               'label' => 'مشاريعي',
               'url' => route('supervisor.projects'),
               'active' => request()->routeIs('supervisor.projects*')
            ],

            [
                'label' => 'مراجعة الملفات',
                'url' => route('supervisor.reviews'),
                'active' => request()->routeIs('supervisor.reviews')
            ],

           [
                'label' => 'الملاحظات',
                'url' => route('supervisor.notes'),
                'active' => request()->routeIs('supervisor.notes')
            ],

            [
                'label' => 'الإشعارات',
                'url' => route('supervisor.notifications'),
                'active' => request()->routeIs('supervisor.notifications')
            ],
            [
                'label' => 'الملف الشخصي',
                'url' => route('supervisor.profile'),
                'active' => request()->routeIs('supervisor.profile')
            ],

        ],


        'coordinator' => [

            [
                'label' => 'لوحة التحكم',
                'url' => '/coordinator/dashboard',
                'active' => request()->is('coordinator/dashboard')
            ],
             [
        'label' => 'إدارة الطلاب',
        'url' => '/coordinator/students',
        'active' => request()->is('coordinator/students*')
    ],


            ['label' => 'الفرق', 'disabled' => true],

            ['label' => 'المشاريع', 'disabled' => true],

            ['label' => 'المشرفون', 'disabled' => true],

            ['label' => 'المقترحات', 'disabled' => true],

            ['label' => 'التقارير', 'disabled' => true],

            ['label' => 'الإشعارات', 'disabled' => true],

        ],

    ];


    $roleNames = [
        'admin' => 'مدير النظام',

        'student' => 'الطالب',

        'supervisor' => 'المشرف الأكاديمي',

        'coordinator' => 'المنسق الأكاديمي',

    ];


    $currentMenus = $menus[$role] ?? $menus['student'];

@endphp


<header class="dashboard-header">


    <!-- شعار المنصة -->

    <a href="{{ url('/') }}" class="dashboard-brand">

        <span class="dashboard-logo">
            <span>Ca</span>pstone
        </span>

        <small>منصة إدارة مشاريع التخرج</small>

    </a>



    <!-- القائمة الأفقية -->

    <nav class="dashboard-nav" aria-label="القائمة الرئيسية">

        @foreach ($currentMenus as $item)

            @if (!empty($item['disabled']))

                <span class="dashboard-nav-link is-disabled"
                      aria-disabled="true">

                    {{ $item['label'] }}

                </span>

            @else

                <a href="{{ $item['url'] }}"
                   class="dashboard-nav-link {{ !empty($item['active']) ? 'is-active' : '' }}">

                    {{ $item['label'] }}

                </a>

            @endif

        @endforeach

    </nav>



    <!-- بيانات المستخدم -->

    <div class="dashboard-user">

        <div class="dashboard-user-avatar">

            {{ $role === 'student' ? 'ط' :
   ($role === 'supervisor' ? 'م' :
   ($role === 'coordinator' ? 'ن' : 'إ')) }}

        </div>


        <div class="dashboard-user-info">

            <strong>مرحباً بك</strong>

            <small>
                {{ $roleNames[$role] ?? 'مستخدم' }}
            </small>

        </div>


        <a href="{{ url('/') }}" class="dashboard-home-link">
            الرئيسية
        </a>

    </div>


</header>
