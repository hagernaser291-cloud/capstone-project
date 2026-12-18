
@extends('layouts.dashboard')

@section('title', 'الملاحظات والتوجيهات | Capstone')

@section('content')

@php

    $projects = [
        'منصة إدارة مشاريع التخرج',
        'نظام إدارة العيادات',
        'منصة تعليم إلكتروني',
    ];

    $stages = [
        'المقترح',
        'التحليل',
        'التصميم',
        'التطوير',
        'الاختبار',
        'التسليم النهائي',
        'توجيه عام',
    ];

    $notes = [
        [
            'id' => 1,
            'project' => 'منصة إدارة مشاريع التخرج',
            'stage' => 'التطوير',
            'title' => 'استكمال الوظائف الأساسية',
            'message' => 'يرجى استكمال الوظائف الأساسية للمنصة ومراجعة التكامل بين الواجهات.',
            'date' => 'اليوم',
            'status' => 'open',
        ],
        [
            'id' => 2,
            'project' => 'نظام إدارة العيادات',
            'stage' => 'التصميم',
            'title' => 'تحسين تجربة المستخدم',
            'message' => 'يرجى مراجعة تصميم واجهات النظام والتأكد من سهولة الاستخدام والتنقل.',
            'date' => 'أمس',
            'status' => 'open',
        ],
        [
            'id' => 3,
            'project' => 'منصة تعليم إلكتروني',
            'stage' => 'التحليل',
            'title' => 'مراجعة تحليل المتطلبات',
            'message' => 'تمت مراجعة التعديلات المطلوبة على وثيقة تحليل المتطلبات.',
            'date' => 'منذ 3 أيام',
            'status' => 'closed',
        ],
    ];

@endphp

<div id="supervisor-notes-page"
     data-notes="{{ json_encode($notes, JSON_UNESCAPED_UNICODE) }}">

    {{-- عنوان الصفحة --}}

    <section class="sn-heading">

        <div>

            <span class="sn-eyebrow">
                المتابعة والإرشاد الأكاديمي
            </span>

            <h1>الملاحظات والتوجيهات</h1>

            <p>
                قدّم توجيهاتك الأكاديمية وتابع تطور أداء
                الفرق التي تشرف عليها.
            </p>

        </div>

        <span class="sn-status">
            <i></i>
            مساحة المتابعة
        </span>

    </section>


    {{-- البطاقة الرئيسية --}}

    <section class="sn-hero">

        <div class="sn-hero-content">

            <span>معاً نحو التميز الأكاديمي</span>

            <h2>بتوجيهاتك، تتطور مشاريعهم</h2>

            <p>
                تابع أداء الفرق وقدّم الملاحظات التي تساعدهم
                على تحسين جودة مشاريعهم الأكاديمية.
            </p>

        </div>

        <div class="sn-hero-number">

            <strong id="sn-hero-count">2</strong>

            <span>ملاحظات بانتظار المعالجة</span>

        </div>

    </section>


    {{-- بطاقات الإحصائيات --}}

    <section class="sn-stats">

        @foreach ([
            ['01', 'all', 'إجمالي الملاحظات'],
            ['02', 'open', 'بانتظار المعالجة'],
            ['03', 'closed', 'ملاحظات مغلقة'],
        ] as $stat)

            <article class="sn-stat-card">

                <div class="sn-stat-icon">
                    {{ $stat[0] }}
                </div>

                <div>

                    <strong data-sn-count="{{ $stat[1] }}">
                        {{ $stat[1] === 'all'
                            ? count($notes)
                            : collect($notes)->where('status', $stat[1])->count() }}
                    </strong>

                    <span>{{ $stat[2] }}</span>

                </div>

            </article>

        @endforeach

    </section>


    {{-- نموذج إضافة ملاحظة --}}

    <section class="sn-panel">

        <div class="sn-panel-heading">

            <div>

                <span class="sn-eyebrow">
                    توجيه أكاديمي جديد
                </span>

                <h2>إضافة ملاحظة أكاديمية</h2>

                <p>
                    حدد المشروع والمرحلة واكتب التوجيهات
                    التي ترغب في تقديمها للفريق.
                </p>

            </div>

            <div class="sn-section-icon">＋</div>

        </div>


        <form id="sn-note-form">

            <div class="sn-form-grid">

                <div class="sn-field">

                    <label for="sn-project">
                        المشروع <b>*</b>
                    </label>

                    <select id="sn-project" required>

                        <option value="">اختر المشروع</option>

                        @foreach ($projects as $project)

                            <option value="{{ $project }}">
                                {{ $project }}
                            </option>

                        @endforeach

                    </select>

                </div>


                <div class="sn-field">

                    <label for="sn-stage">
                        مرحلة المشروع <b>*</b>
                    </label>

                    <select id="sn-stage" required>

                        <option value="">اختر المرحلة</option>

                        @foreach ($stages as $stage)

                            <option value="{{ $stage }}">
                                {{ $stage }}
                            </option>

                        @endforeach

                    </select>

                </div>


                <div class="sn-field sn-full">

                    <label for="sn-title">
                        عنوان الملاحظة <b>*</b>
                    </label>

                    <input
                        type="text"
                        id="sn-title"
                        maxlength="150"
                        placeholder="اكتب عنواناً مختصراً للملاحظة..."
                        required
                    >

                </div>


                <div class="sn-field sn-full">

                    <label for="sn-message">
                        نص الملاحظة والتوجيهات <b>*</b>
                    </label>

                    <textarea
                        id="sn-message"
                        rows="5"
                        maxlength="2000"
                        placeholder="اكتب ملاحظاتك وتوجيهاتك الأكاديمية للفريق..."
                        required
                    ></textarea>

                </div>

            </div>


            <button type="submit" class="sn-submit">

                إرسال الملاحظة إلى الفريق

                <span>←</span>

            </button>


            <p id="sn-feedback"
               class="sn-feedback"
               role="status"
               aria-live="polite"
               hidden></p>

        </form>

    </section>


    {{-- سجل الملاحظات --}}

    <section class="sn-panel">

        <div class="sn-panel-heading">

            <div>

                <span class="sn-eyebrow">
                    سجل المتابعة
                </span>

                <h2>الملاحظات الأكاديمية</h2>

                <p>
                    استعرض الملاحظات السابقة وتابع حالتها.
                </p>

            </div>

            <span class="sn-count" id="sn-results-count">
                3 ملاحظات
            </span>

        </div>


        {{-- البحث والتصفية --}}

        <div class="sn-toolbar">

            <input
                type="search"
                id="sn-search"
                placeholder="ابحث باسم المشروع أو عنوان الملاحظة..."
                aria-label="البحث في الملاحظات"
            >

            <select id="sn-project-filter"
                    aria-label="تصفية حسب المشروع">

                <option value="all">جميع المشاريع</option>

                @foreach ($projects as $project)

                    <option value="{{ $project }}">
                        {{ $project }}
                    </option>

                @endforeach

            </select>

            <select id="sn-status-filter"
                    aria-label="تصفية حسب الحالة">

                <option value="all">جميع الحالات</option>
                <option value="open">بانتظار المعالجة</option>
                <option value="closed">مغلقة</option>

            </select>

        </div>


        <div id="sn-notes-list"
             class="sn-notes-list"></div>


        {{-- قالب بطاقة الملاحظة --}}

        <template id="sn-note-template">

            <article class="sn-note-card">

                <div class="sn-note-top">

                    <div class="sn-note-icon">✎</div>

                    <div class="sn-note-info">

                        <h3 data-field="title"></h3>

                        <p data-field="project"></p>

                    </div>

                    <span class="sn-note-state"
                          data-field="status"></span>

                </div>


                <div class="sn-note-meta">

                    <span data-field="stage"></span>

                    <span data-field="date"></span>

                </div>


                <p class="sn-note-message"
                   data-field="message"></p>


                <button type="button"
                        class="sn-close-note">

                    ✓ إغلاق الملاحظة

                </button>

            </article>

        </template>


        {{-- الحالة الفارغة --}}

        <div class="sn-empty" id="sn-empty" hidden>

            <span>▤</span>

            <h3>لا توجد ملاحظات مطابقة</h3>

            <p>جرّب تغيير البحث أو خيارات التصفية.</p>

        </div>

        <noscript>
            يرجى تفعيل JavaScript لعرض سجل الملاحظات.
        </noscript>

    </section>


    {{-- ملاحظة إرشادية --}}

    <div class="sn-guidance">

        <span>ⓘ</span>

        <div>

            <h3>توجيهات بنّاءة نحو مشاريع أفضل</h3>

            <p>
                احرص على أن تكون ملاحظاتك واضحة ومحددة،
                حتى يتمكن الفريق من فهم المطلوب وتطوير مشروعه.
            </p>

        </div>

    </div>

</div>

@endsection
