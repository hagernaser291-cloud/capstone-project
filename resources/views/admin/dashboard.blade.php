@extends('layouts.dashboard')

@section('title', 'Capstone | لوحة التحكم العامة')

@section('content')

@php

    $sections = [

        [
            'title' => 'الأعوام الدراسية',
            'count' => $totalAcademicYears,
            'icon' => '📅',
            'description' => 'إضافة الأعوام الدراسية وتحديد العام الدراسي النشط.',
            'route' => 'admin.academic-years',
            'button' => 'إدارة الأعوام الدراسية'
        ],

        [
            'title' => 'الأقسام الأكاديمية',
            'count' => $totalDepartments,
            'icon' => '🏛',
            'description' => 'إضافة الأقسام الأكاديمية وتنظيم بياناتها.',
            'route' => 'admin.departments',
            'button' => 'إدارة الأقسام'
        ],

        [
            'title' => 'الدفعات',
            'count' => $totalBatches,
            'icon' => '🎓',
            'description' => 'إضافة الدفعات وربطها بالأقسام والأعوام الدراسية.',
            'route' => 'admin.batches',
            'button' => 'إدارة الدفعات'
        ],

        [
            'title' => 'المنسقون الأكاديميون',
            'count' => $totalCoordinators,
            'icon' => '👥',
            'description' => 'إضافة المنسقين الأكاديميين وتحديد الأقسام المسؤولين عنها.',
            'route' => 'admin.coordinators',
            'button' => 'إدارة المنسقين'
        ],

    ];

@endphp

<section id="admin-dashboard-page">

    <!-- عنوان الصفحة -->

    <div class="admin-page-heading">

        <h1>لوحة التحكم العامة</h1>

        <p>مرحباً بك في لوحة إدارة منصة Capstone.</p>

    </div>


    <!-- العام الدراسي الحالي -->

    <div class="admin-welcome">

        <div>

            <span>العام الدراسي الحالي</span>

            @if ($currentAcademicYear)

                <h2 dir="ltr">
                    {{ $currentAcademicYear->name }}
                </h2>

                <p>إدارة وتنظيم البيانات الأكاديمية للمنصة.</p>

            @else

                <h2>لا يوجد عام دراسي نشط</h2>

                <p>يرجى تفعيل أحد الأعوام الدراسية من صفحة إدارة الأعوام.</p>

            @endif

        </div>

        <span class="admin-year-status">

            @if ($currentAcademicYear)

                العام الدراسي النشط

            @else

                لم يتم تحديد عام نشط

            @endif

        </span>

    </div>


    <!-- بطاقات الإدارة -->

    <div class="admin-section-heading">

        <h2>الإدارة الأكاديمية</h2>

        <p>إدارة البيانات الأساسية للمنصة</p>

    </div>


    <div class="admin-cards-grid">

        @foreach ($sections as $section)

            <article class="admin-management-card">

                <div class="admin-card-top">

                    <div class="admin-card-icon">
                        {{ $section['icon'] }}
                    </div>

                    <span class="admin-card-count">
                        {{ $section['count'] }}
                    </span>

                </div>

                <h3>{{ $section['title'] }}</h3>

                <p>{{ $section['description'] }}</p>

                @if (Route::has($section['route']))

                    <a href="{{ route($section['route']) }}"
                       class="admin-card-button">

                        {{ $section['button'] }}

                    </a>

                @else

                    <button type="button"
                            class="admin-card-button"
                            disabled>

                        {{ $section['button'] }}

                    </button>

                @endif

            </article>

        @endforeach

    </div>

</section>

@endsection