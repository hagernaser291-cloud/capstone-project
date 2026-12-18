
@extends('layouts.dashboard')

@section('title', 'مشاريعي | Capstone')

@section('content')

@php

    $projects = [
        [
            'id' => 1,
            'name' => 'منصة إدارة مشاريع التخرج',
            'team' => 'الفريق الأول',
            'members' => 3,
            'stage' => 'التطوير',
            'progress' => 65,
            'status' => 'active',
            'description' => 'منصة رقمية متكاملة لإدارة دورة حياة مشاريع التخرج وتنظيم التواصل بين الطلاب والمشرفين والمنسق الأكاديمي.',
        ],
        [
            'id' => 2,
            'name' => 'نظام إدارة العيادات',
            'team' => 'الفريق الثاني',
            'members' => 4,
            'stage' => 'التصميم',
            'progress' => 40,
            'status' => 'active',
            'description' => 'نظام إلكتروني لإدارة العيادات وتنظيم المواعيد والسجلات الطبية والخدمات المقدمة.',
        ],
        [
            'id' => 3,
            'name' => 'منصة تعليم إلكتروني',
            'team' => 'الفريق الثالث',
            'members' => 3,
            'stage' => 'التحليل',
            'progress' => 25,
            'status' => 'active',
            'description' => 'منصة تعليمية تهدف إلى تسهيل الوصول إلى المحتوى الأكاديمي وتنظيم العملية التعليمية.',
        ],
    ];

    $total = count($projects);

    $active = collect($projects)
        ->where('status', 'active')
        ->count();

    $completed = collect($projects)
        ->where('status', 'completed')
        ->count();

    $average = $total
        ? round(collect($projects)->avg('progress'))
        : 0;

    $stats = [
        ['icon' => '01', 'value' => $total, 'label' => 'إجمالي المشاريع'],
        ['icon' => '02', 'value' => $active, 'label' => 'مشاريع قيد التنفيذ'],
        ['icon' => '03', 'value' => $completed, 'label' => 'مشاريع مكتملة'],
        ['icon' => '04', 'value' => $average . '%', 'label' => 'متوسط الإنجاز'],
    ];

@endphp

<div id="supervisor-projects-page">

    {{-- عنوان الصفحة --}}

    <section class="sp-heading">

        <div>

            <span class="sp-eyebrow">
                إدارة المشاريع الأكاديمية
            </span>

            <h1>مشاريعي</h1>

            <p>
                تابع المشاريع التي تشرف عليها، واطلع على تقدم الفرق
                ومراحل تنفيذ مشاريع التخرج.
            </p>

        </div>

        <span class="sp-status">
            <i></i>
            مساحة المشاريع
        </span>

    </section>


    {{-- البطاقة الرئيسية --}}

    <section class="sp-hero">

        <div class="sp-hero-content">

            <span>رحلة الإنجاز الأكاديمي</span>

            <h2>كل مشاريعك، في مساحة واحدة</h2>

            <p>
                تابع مراحل التنفيذ، وراقب تقدم الفرق الأكاديمية،
                ووجّه طلابك نحو تحقيق أهداف مشاريعهم.
            </p>

        </div>

        <div class="sp-hero-progress">

            <strong>{{ $average }}%</strong>

            <span>متوسط إنجاز المشاريع</span>

            <div class="sp-progress-track"
                 role="progressbar"
                 aria-label="متوسط إنجاز المشاريع"
                 aria-valuenow="{{ $average }}"
                 aria-valuemin="0"
                 aria-valuemax="100">

                <div class="sp-progress-fill"
                     style="width: {{ $average }}%">
                </div>

            </div>

        </div>

    </section>


    {{-- بطاقات الإحصائيات --}}

    <section class="sp-stats">

        @foreach ($stats as $stat)

            <article class="sp-stat-card">

                <div class="sp-stat-icon">
                    {{ $stat['icon'] }}
                </div>

                <div>

                    <strong>{{ $stat['value'] }}</strong>

                    <span>{{ $stat['label'] }}</span>

                </div>

            </article>

        @endforeach

    </section>


    {{-- قائمة المشاريع --}}

    <section class="sp-panel">

        <div class="sp-panel-heading">

            <div>

                <span class="sp-eyebrow">
                    متابعة الفرق الأكاديمية
                </span>

                <h2>المشاريع تحت إشرافي</h2>

                <p>
                    استعرض مشاريعك وتابع تقدم كل فريق.
                </p>

            </div>

            <span class="sp-count" id="sp-results-count">
                {{ $total }} مشاريع
            </span>

        </div>


        {{-- البحث والتصفية --}}

        <div class="sp-toolbar">

            <div class="sp-search">

                <span>⌕</span>

                <input
                    type="search"
                    id="sp-search"
                    placeholder="ابحث باسم المشروع أو الفريق..."
                    aria-label="البحث عن مشروع"
                >

            </div>

            <select id="sp-status-filter"
                    aria-label="تصفية حسب الحالة">

                <option value="all">جميع الحالات</option>

                <option value="active">قيد التنفيذ</option>

                <option value="completed">مكتملة</option>

            </select>

            <select id="sp-stage-filter"
                    aria-label="تصفية حسب المرحلة">

                <option value="all">جميع المراحل</option>

                <option value="التحليل">التحليل</option>

                <option value="التصميم">التصميم</option>

                <option value="التطوير">التطوير</option>

                <option value="الاختبار">الاختبار</option>

                <option value="التسليم النهائي">
                    التسليم النهائي
                </option>

            </select>

        </div>


        {{-- بطاقات المشاريع --}}

        <div class="sp-projects-grid">

            @foreach ($projects as $project)

                <article
                    class="sp-project-card"
                    data-sp-card
                    data-status="{{ $project['status'] }}"
                    data-stage="{{ $project['stage'] }}"
                    data-search="{{ $project['name'] }} {{ $project['team'] }}"
                >

                    <div class="sp-card-top">

                        <div class="sp-project-icon">▤</div>

                        <span class="sp-project-state">

                            <i></i>

                            {{ $project['status'] === 'active'
                                ? 'قيد التنفيذ'
                                : 'مكتمل' }}

                        </span>

                    </div>


                    <h3>{{ $project['name'] }}</h3>

                    <p class="sp-team">
                        {{ $project['team'] }}
                    </p>


                    <div class="sp-project-meta">

                        <div>
                            <span>عدد أعضاء الفريق</span>
                            <strong>
                                {{ $project['members'] }} أعضاء
                            </strong>
                        </div>

                        <div>
                            <span>المرحلة الحالية</span>
                            <strong>
                                {{ $project['stage'] }}
                            </strong>
                        </div>

                    </div>


                    {{-- نسبة الإنجاز --}}

                    <div class="sp-progress-info">

                        <span>نسبة الإنجاز</span>

                        <strong>{{ $project['progress'] }}%</strong>

                    </div>

                    <div class="sp-progress-track"
                         role="progressbar"
                         aria-label="نسبة إنجاز المشروع"
                         aria-valuenow="{{ $project['progress'] }}"
                         aria-valuemin="0"
                         aria-valuemax="100">

                        <div class="sp-progress-fill"
                             style="width: {{ $project['progress'] }}%">
                        </div>

                    </div>


                    {{-- معاينة تفاصيل المشروع --}}

                   
                   <a href="{{ route('supervisor.projects.show', ['id' => $project['id']]) }}"
                      class="sp-details-link">

                          عرض تفاصيل المشروع

                      <span>←</span>

                   </a>


                </article>

            @endforeach

        </div>


        {{-- الحالة الفارغة --}}

        <div class="sp-empty" id="sp-empty" hidden>

            <span>▤</span>

            <h3>لا توجد مشاريع مطابقة</h3>

            <p>
                جرّب تغيير عبارة البحث أو خيارات التصفية.
            </p>

            <button type="button" id="sp-reset">
                إعادة ضبط البحث
            </button>

        </div>

    </section>


    {{-- ملاحظة إرشادية --}}

    <div class="sp-guidance">

        <span>ⓘ</span>

        <div>

            <h3>متابعة مستمرة نحو الإنجاز</h3>

            <p>
                تابع تقدم الفرق بصورة دورية، وراجع مخرجات كل مرحلة،
                وقدّم التوجيهات اللازمة لضمان جودة مشاريع التخرج.
            </p>

        </div>

    </div>

</div>

@endsection
