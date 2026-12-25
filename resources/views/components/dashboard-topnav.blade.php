
@php

    $role = $role ?? 'student';

    $menus = [

        // قائمة المدير العام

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
                'label' => 'الدفعات',
                'url' => route('admin.batches'),
                'active' => request()->routeIs('admin.batches')
            ],

            [
                'label' => 'المنسقون',
                'url' => route('admin.coordinators'),
                'active' => request()->routeIs('admin.coordinators')
            ],

        ],


        // قائمة الطالب

        // قائمة الطالب

'student' => [

    [
        'label' => 'لوحة التحكم',
        'url' => route('student.dashboard'),
        'active' => request()->routeIs('student.dashboard')
    ],

    [
        'label' => 'فريقي',
        'url' => route('student.team'),
        'active' => request()->routeIs('student.team*')
    ],

    [
    'label' => 'طلب الإشراف',
    'url' => route('student.supervisors'),
    'active' => request()->routeIs('student.supervisors*')
],

   [
    'label' => 'مراحل المشروع',
    'url' => route('student.stages'),
    'active' => request()->routeIs('student.stages*')
],

    [
        'label' => 'الملفات',
        'url' => route('student.files'),
        'active' => request()->routeIs('student.files')
    ],

    [
        'label' => 'الإشعارات',
        'url' => route('student.notifications'),
        'active' => request()->routeIs('student.notifications')
    ],

    [
        'label' => 'الملف الشخصي',
        'url' => route('student.profile'),
        'active' => request()->routeIs('student.profile')
    ],

],


        // قائمة المشرف الأكاديمي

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


        // قائمة المنسق الأكاديمي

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

            [
                'label' => 'الفرق',
                'disabled' => true
            ],

            [
                'label' => 'المشاريع',
                'disabled' => true
            ],

            [
                'label' => 'المشرفون',
                'disabled' => true
            ],

            [
                'label' => 'المقترحات',
                'disabled' => true
            ],

            [
                'label' => 'التقارير',
                'disabled' => true
            ],

            [
                'label' => 'الإشعارات',
                'disabled' => true
            ],

        ],

    ];


    // أسماء الأدوار

    $roleNames = [

        'admin' => 'مدير النظام',

        'student' => 'الطالب',

        'supervisor' => 'المشرف الأكاديمي',

        'coordinator' => 'المنسق الأكاديمي',

    ];


    // تحديد القائمة المناسبة للدور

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

    <nav class="dashboard-nav"
         aria-label="القائمة الرئيسية">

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


        <!-- رمز المستخدم -->

        <div class="dashboard-user-avatar">

            {{ $role === 'student' ? 'ط' :
               ($role === 'supervisor' ? 'م' :
               ($role === 'coordinator' ? 'ن' : 'إ')) }}

        </div>



        <!-- اسم المستخدم ودوره -->

        <div class="dashboard-user-info">

            <strong>

                {{ auth()->user()?->name ?? 'مرحباً بك' }}

            </strong>

            <small>

                {{ $roleNames[$role] ?? 'مستخدم' }}

            </small>

        </div>



        <!-- العودة إلى الرئيسية -->

        <a href="{{ url('/') }}"
           class="dashboard-home-link">

            الرئيسية

        </a>



        <!-- تسجيل الخروج الحقيقي -->

        @auth

            <form method="POST"
                  action="{{ route('auth.logout') }}"
                  class="dashboard-logout-form">

                @csrf

                <button type="submit"
                        class="dashboard-logout-btn">

                    تسجيل الخروج

                </button>

            </form>

        @endauth


    </div>


</header>
