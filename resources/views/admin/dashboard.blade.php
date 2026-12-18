@extends('layouts.dashboard')

@section('title', 'Capstone | لوحة التحكم العامة')

@section('content')

@php

    $sections = [

        [
            'title' => 'الأعوام الدراسية',
            'count' => 3,
            'icon' => '📅',
            'description' => 'إضافة الأعوام الدراسية وتحديد العام الدراسي النشط.',
            'route' => 'admin.academic-years',
            'button' => 'إدارة الأعوام الدراسية'
        ],

        [
            'title' => 'الأقسام الأكاديمية',
            'count' => 4,
            'icon' => '🏛',
            'description' => 'إضافة الأقسام الأكاديمية وتنظيم بياناتها.',
            'route' => 'admin.departments',
            'button' => 'إدارة الأقسام'
        ],

        [
            'title' => 'الدفعات',
            'count' => 8,
            'icon' => '🎓',
            'description' => 'إضافة الدفعات وربطها بالأقسام والأعوام الدراسية.',
            'route' => 'admin.batches',
            'button' => 'إدارة الدفعات'
        ],

        [
            'title' => 'المنسقون الأكاديميون',
            'count' => 4,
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

            <h2 dir="ltr">2026 - 2027</h2>

            <p>إدارة وتنظيم البيانات الأكاديمية للمنصة.</p>

        </div>

        <span class="admin-year-status">
            العام الدراسي النشط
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