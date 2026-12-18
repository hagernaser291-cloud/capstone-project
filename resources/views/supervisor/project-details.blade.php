
@extends('layouts.dashboard')

@section('title', 'تفاصيل المشروع | Capstone')

@section('content')

@php

    $stages = [
        'التحليل',
        'التصميم',
        'التطوير',
        'الاختبار',
        'التسليم النهائي'
    ];

    $currentStage = array_search($project['stage'], $stages);

@endphp

<div id="supervisor-project-details">


    {{-- عنوان الصفحة --}}

    <section class="pd-heading">

        <div>

            <span class="pd-eyebrow">
                إدارة المشاريع الأكاديمية
            </span>

            <h1>تفاصيل المشروع</h1>

            <p>
                تابع جميع المعلومات والمراحل والملفات
                المتعلقة بالمشروع الأكاديمي.
            </p>

        </div>

        <a href="{{ route('supervisor.projects') }}"
           class="pd-back">

            العودة إلى مشاريعي
            <span>←</span>

        </a>

    </section>


    {{-- بطاقة المشروع الرئيسية --}}

    <section class="pd-hero">

        <div class="pd-hero-content">

            <span>{{ $project['team'] }}</span>

            <h2>{{ $project['name'] }}</h2>

            <p>{{ $project['description'] }}</p>

        </div>

        <div class="pd-hero-stats">

            <div>

                <strong>{{ count($project['members']) }}</strong>

                <span>أعضاء الفريق</span>

            </div>

            <div>

                <strong>{{ $project['stage'] }}</strong>

                <span>المرحلة الحالية</span>

            </div>

            <div>

                <strong>{{ $project['progress'] }}%</strong>

                <span>نسبة الإنجاز</span>

            </div>

        </div>

        <div class="pd-progress-track"
             role="progressbar"
             aria-label="نسبة إنجاز المشروع"
             aria-valuenow="{{ $project['progress'] }}"
             aria-valuemin="0"
             aria-valuemax="100">

            <div class="pd-progress-fill"
                 style="width: {{ $project['progress'] }}%">
            </div>

        </div>

    </section>


    {{-- التنقل داخل تفاصيل المشروع --}}

    <nav class="pd-navigation"
         aria-label="أقسام المشروع">

        <a href="#pd-info">معلومات المشروع</a>

        <a href="#pd-team">أعضاء الفريق</a>

        <a href="#pd-stages">مراحل التنفيذ</a>

        <a href="#pd-proposal">المقترح</a>

        <a href="#pd-files">الملفات</a>

        <a href="#pd-notes">الملاحظات</a>

    </nav>


    {{-- معلومات المشروع وأعضاء الفريق --}}

    <div class="pd-grid">

        <section class="pd-panel" id="pd-info">

            <span class="pd-eyebrow">
                البيانات الأساسية
            </span>

            <h2>معلومات المشروع</h2>

            <p class="pd-description">
                البيانات العامة للمشروع الأكاديمي.
            </p>

            <div class="pd-info-list">

                <div>
                    <span>عنوان المشروع</span>
                    <strong>{{ $project['name'] }}</strong>
                </div>

                <div>
                    <span>اسم الفريق</span>
                    <strong>{{ $project['team'] }}</strong>
                </div>

                <div>
                    <span>حالة المشروع</span>
                    <strong>قيد التنفيذ</strong>
                </div>

                <div>
                    <span>المرحلة الحالية</span>
                    <strong>{{ $project['stage'] }}</strong>
                </div>

            </div>

            <div class="pd-project-description">

                <h3>نبذة عن المشروع</h3>

                <p>{{ $project['description'] }}</p>

            </div>

        </section>


        {{-- أعضاء الفريق --}}

        <section class="pd-panel" id="pd-team">

            <span class="pd-eyebrow">الفريق الأكاديمي</span>

            <h2>أعضاء الفريق</h2>

            <p class="pd-description">
                الطلاب المشاركون في تنفيذ المشروع.
            </p>

            <div class="pd-members">

                @foreach ($project['members'] as $member)

                    <article class="pd-member">

                        <div class="pd-member-avatar">ط</div>

                        <div class="pd-member-info">

                            <h3>{{ $member }}</h3>

                            <span>
                                {{ $loop->first
                                    ? 'قائد الفريق'
                                    : 'عضو الفريق' }}
                            </span>

                        </div>

                        @if ($loop->first)

                            <span class="pd-leader">
                                القائد
                            </span>

                        @endif

                    </article>

                @endforeach

            </div>

        </section>

    </div>


    {{-- مراحل تنفيذ المشروع --}}

    <section class="pd-panel" id="pd-stages">

        <span class="pd-eyebrow">
            رحلة تنفيذ المشروع
        </span>

        <h2>مراحل تنفيذ المشروع</h2>

        <p class="pd-description">
            تابع حالة كل مرحلة من مراحل العمل الأكاديمي.
        </p>


        <div class="pd-stage-list">

            @foreach ($stages as $index => $stage)

                @php

                    $state = $index < $currentStage
                        ? 'completed'
                        : ($index === $currentStage
                            ? 'active'
                            : 'pending');

                    $stateLabel = [
                        'completed' => 'مكتملة',
                        'active' => 'قيد التنفيذ',
                        'pending' => 'لم تبدأ',
                    ];

                @endphp

                <article class="pd-stage {{ $state }}">

                    <div class="pd-stage-number">

                        {{ $state === 'completed'
                            ? '✓'
                            : sprintf('%02d', $index + 1) }}

                    </div>

                    <div class="pd-stage-info">

                        <h3>{{ $stage }}</h3>

                        <p>
                            {{ $state === 'completed'
                                ? 'تم استكمال هذه المرحلة.'
                                : ($state === 'active'
                                    ? 'يعمل الفريق على هذه المرحلة حالياً.'
                                    : 'لم يبدأ العمل على هذه المرحلة بعد.') }}
                        </p>

                    </div>

                    <span class="pd-stage-status">
                        {{ $stateLabel[$state] }}
                    </span>

                </article>

            @endforeach

        </div>

    </section>


    {{-- مقترح المشروع --}}

    <section class="pd-panel" id="pd-proposal">

        <span class="pd-eyebrow">
            الوثائق الأكاديمية
        </span>

        <h2>مقترح المشروع</h2>

        <p class="pd-description">
            معلومات وثيقة المقترح وحالة اعتمادها.
        </p>

        <div class="pd-proposal-card">

            <div class="pd-file-icon">▤</div>

            <div class="pd-file-info">

                <h3>وثيقة مقترح مشروع التخرج</h3>

                <p>النسخة المعتمدة للمشروع</p>

            </div>

            <span class="pd-approved">
                ✓ معتمد
            </span>

        </div>

    </section>


    {{-- ملفات المشروع --}}

    <section class="pd-panel" id="pd-files">

        <span class="pd-eyebrow">
            مكتبة المشروع الرقمية
        </span>

        <h2>ملفات المشروع</h2>

        <p class="pd-description">
            الملفات المقدمة من الفريق وحالات مراجعتها.
        </p>

        <div class="pd-file-list">

            @foreach ($project['files'] as $file)

                <article class="pd-file-card">

                    <div class="pd-file-icon">▤</div>

                    <div class="pd-file-info">

                        <h3>{{ $file['name'] }}</h3>

                        <p>مرحلة {{ $file['stage'] }}</p>

                    </div>

                    <span class="{{ $file['status'] === 'تمت المراجعة'
                        ? 'pd-approved'
                        : 'pd-pending' }}">

                        {{ $file['status'] }}

                    </span>

                </article>

            @endforeach

        </div>

    </section>


    {{-- الملاحظات والتوجيهات --}}

    <section class="pd-panel" id="pd-notes">

        <span class="pd-eyebrow">
            المتابعة الأكاديمية
        </span>

        <h2>الملاحظات والتوجيهات</h2>

        <p class="pd-description">
            استعرض التوجيهات الأكاديمية المتعلقة بالمشروع.
        </p>

        <article class="pd-note">

            <div class="pd-note-top">

                <div class="pd-member-avatar">م</div>

                <div>

                    <h3>المشرف الأكاديمي</h3>

                    <span>
                        مرحلة {{ $project['stage'] }}
                    </span>

                </div>

            </div>

            <p>{{ $project['note'] }}</p>

        </article>

    </section>


    {{-- ملاحظة إرشادية --}}

    <div class="pd-guidance">

        <span>ⓘ</span>

        <p>
            تابع تقدم المشروع بشكل دوري، وراجع الملفات
            ومخرجات المراحل لضمان جودة العمل الأكاديمي.
        </p>

    </div>

</div>

@endsection
