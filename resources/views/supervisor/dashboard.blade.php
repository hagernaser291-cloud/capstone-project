
@extends('layouts.dashboard')

@section('title', 'لوحة تحكم المشرف | Capstone')

@section('content')

@php

    $projects = [
        [
            'name' => 'منصة إدارة مشاريع التخرج',
            'team' => 'الفريق الأول',
            'stage' => 'التطوير',
            'progress' => 65,
        ],
        [
            'name' => 'نظام إدارة العيادات',
            'team' => 'الفريق الثاني',
            'stage' => 'التصميم',
            'progress' => 40,
        ],
        [
            'name' => 'منصة تعليم إلكتروني',
            'team' => 'الفريق الثالث',
            'stage' => 'التحليل',
            'progress' => 25,
        ],
    ];

    $requests = [
        [
            'name' => 'نظام المكتبة الرقمية',
            'team' => 'الفريق الرابع',
            'date' => 'اليوم',
        ],
        [
            'name' => 'تطبيق الخدمات الجامعية',
            'team' => 'الفريق الخامس',
            'date' => 'أمس',
        ],
    ];

    $reviews = [
        [
            'name' => 'وثيقة تحليل المتطلبات',
            'project' => 'منصة تعليم إلكتروني',
        ],
        [
            'name' => 'تصميم واجهات النظام',
            'project' => 'نظام إدارة العيادات',
        ],
    ];

    $stats = [
        ['icon' => '01', 'value' => count($projects), 'label' => 'مشاريع تحت الإشراف'],
        ['icon' => '02', 'value' => count($requests), 'label' => 'طلبات إشراف جديدة'],
        ['icon' => '03', 'value' => count($reviews), 'label' => 'ملفات بانتظار المراجعة'],
        ['icon' => '04', 'value' => 0, 'label' => 'مشاريع مكتملة'],
    ];

@endphp

<div id="supervisor-dashboard-page">

    {{-- عنوان الصفحة --}}

    <section class="sv-heading">

        <div>
            <span class="sv-eyebrow">
                مساحة المشرف الأكاديمي
            </span>

            <h1>لوحة تحكم المشرف</h1>

            <p>
                تابع مشاريعك الأكاديمية، وأدر طلبات الإشراف
                والمراجعات من مكان واحد.
            </p>
        </div>

        <span class="sv-status">
            <i></i>
            المشرف الأكاديمي
        </span>

    </section>


    {{-- البطاقة الترحيبية --}}

    <section class="sv-hero">

        <div class="sv-hero-content">

            <span>رحلة الإشراف الأكاديمي</span>

            <h2>
                مرحباً بك في <b>Capstone</b>
            </h2>

            <p>
                وجّه طلابك، وتابع تقدم مشاريعهم،
                وساهم في تحقيق أهدافهم الأكاديمية.
            </p>

        </div>

        <a href="{{ route('supervisor.projects') }}" class="sv-primary-btn">
            متابعة المشاريع
            <span>←</span>
        </a>

    </section>


    {{-- الإحصائيات --}}

    <section class="sv-stats">

        @foreach ($stats as $stat)

            <article class="sv-stat-card">

                <div class="sv-stat-icon">
                    {{ $stat['icon'] }}
                </div>

                <div class="sv-stat-info">

                    <strong>{{ $stat['value'] }}</strong>

                    <span>{{ $stat['label'] }}</span>

                </div>

            </article>

        @endforeach

    </section>


    {{-- المشاريع وطلبات الإشراف --}}

    <div class="sv-main-grid">

        {{-- المشاريع الحالية --}}

        <section class="sv-panel" id="sv-projects">

            <div class="sv-panel-heading">

                <div>

                    <span class="sv-eyebrow">
                        متابعة المشاريع
                    </span>

                    <h2>المشاريع تحت إشرافك</h2>

                    <p>
                        نظرة عامة على تقدم الفرق الأكاديمية.
                    </p>

                </div>

                <span class="sv-count">
                    {{ count($projects) }} مشاريع
                </span>

            </div>


            <div class="sv-project-list">

                @foreach ($projects as $project)

                    <article class="sv-project-card">

                        <div class="sv-project-top">

                            <div>

                                <h3>{{ $project['name'] }}</h3>

                                <p>{{ $project['team'] }}</p>

                            </div>

                            <span class="sv-stage">
                                {{ $project['stage'] }}
                            </span>

                        </div>


                        <div class="sv-progress-info">

                            <span>نسبة الإنجاز</span>

                            <strong>
                                {{ $project['progress'] }}%
                            </strong>

                        </div>


                        <div class="sv-progress-track"
                             role="progressbar"
                             aria-label="نسبة إنجاز المشروع"
                             aria-valuenow="{{ $project['progress'] }}"
                             aria-valuemin="0"
                             aria-valuemax="100">

                            <div class="sv-progress-fill"
                                 style="width: {{ $project['progress'] }}%">
                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </section>


        {{-- طلبات الإشراف الجديدة --}}

        <section class="sv-panel">

            <div class="sv-panel-heading">

                <div>

                    <span class="sv-eyebrow">
                        الطلبات الواردة
                    </span>

                    <h2>طلبات الإشراف</h2>

                    <p>طلبات الفرق بانتظار مراجعتك.</p>

                </div>

                <span class="sv-count">
                    {{ count($requests) }} طلبات
                </span>

            </div>


            <div class="sv-request-list">

                @foreach ($requests as $request)

                    <article class="sv-request-card">

                        <div class="sv-request-icon">
                            ♧
                        </div>

                        <div class="sv-request-info">

                            <h3>{{ $request['name'] }}</h3>

                            <p>{{ $request['team'] }}</p>

                            <span class="sv-pending">
                                بانتظار المراجعة
                            </span>

                        </div>

                        <small>{{ $request['date'] }}</small>

                    </article>

                @endforeach

            </div>


            <div class="sv-note">

                <span>ⓘ</span>

                <p>
                    ستتمكن من مراجعة تفاصيل طلبات الإشراف
                    واتخاذ القرارات من صفحة الطلبات.
                </p>

            </div>

        </section>

    </div>


    {{-- الملفات التي تحتاج إلى مراجعة --}}

    <section class="sv-panel">

        <div class="sv-panel-heading">

            <div>

                <span class="sv-eyebrow">
                    المراجعة الأكاديمية
                </span>

                <h2>ملفات بانتظار المراجعة</h2>

                <p>
                    أحدث الملفات المقدمة من فرق المشاريع.
                </p>

            </div>

            <span class="sv-count">
                {{ count($reviews) }} ملفات
            </span>

        </div>


        <div class="sv-review-list">

            @foreach ($reviews as $review)

                <article class="sv-review-card">

                    <div class="sv-review-icon">
                        ▤
                    </div>

                    <div class="sv-review-info">

                        <h3>{{ $review['name'] }}</h3>

                        <p>{{ $review['project'] }}</p>

                    </div>

                    <span class="sv-pending">
                        بانتظار المراجعة
                    </span>

                </article>

            @endforeach

        </div>

    </section>

</div>

@endsection
