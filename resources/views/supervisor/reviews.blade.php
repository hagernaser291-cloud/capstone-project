
@extends('layouts.dashboard')

@section('title', 'مراجعة الملفات | Capstone')

@section('content')

@php

    $files = [
        [
            'id' => 1,
            'name' => 'وثيقة تحليل المتطلبات.pdf',
            'project' => 'منصة تعليم إلكتروني',
            'team' => 'الفريق الثالث',
            'stage' => 'التحليل',
            'version' => 'V1.0',
            'size' => '2.4 MB',
            'date' => 'اليوم',
            'status' => 'pending',
            'note' => '',
        ],
        [
            'id' => 2,
            'name' => 'تصميم واجهات النظام.pdf',
            'project' => 'نظام إدارة العيادات',
            'team' => 'الفريق الثاني',
            'stage' => 'التصميم',
            'version' => 'V1.0',
            'size' => '4.2 MB',
            'date' => 'أمس',
            'status' => 'pending',
            'note' => '',
        ],
        [
            'id' => 3,
            'name' => 'وثيقة تحليل المتطلبات.pdf',
            'project' => 'منصة إدارة مشاريع التخرج',
            'team' => 'الفريق الأول',
            'stage' => 'التحليل',
            'version' => 'V2.0',
            'size' => '1.8 MB',
            'date' => 'منذ 3 أيام',
            'status' => 'approved',
            'note' => 'تمت مراجعة الوثيقة وقبولها.',
        ],
        [
            'id' => 4,
            'name' => 'تصميم واجهات المنصة.pdf',
            'project' => 'منصة إدارة مشاريع التخرج',
            'team' => 'الفريق الأول',
            'stage' => 'التصميم',
            'version' => 'V2.0',
            'size' => '3.5 MB',
            'date' => 'منذ 4 أيام',
            'status' => 'approved',
            'note' => 'التصميم مناسب لمتطلبات المشروع.',
        ],
        [
            'id' => 5,
            'name' => 'تحليل النظام.pdf',
            'project' => 'نظام إدارة العيادات',
            'team' => 'الفريق الثاني',
            'stage' => 'التحليل',
            'version' => 'V1.0',
            'size' => '2.1 MB',
            'date' => 'منذ أسبوع',
            'status' => 'revision',
            'note' => 'يرجى توضيح المتطلبات الوظيفية وإعادة رفع الملف.',
        ],
    ];

    $statuses = [
        'pending' => 'بانتظار المراجعة',
        'approved' => 'تمت المراجعة',
        'revision' => 'تحتاج تعديلات',
    ];

    $stats = [
        [
            'icon' => '01',
            'key' => 'all',
            'value' => count($files),
            'label' => 'إجمالي الملفات',
        ],
        [
            'icon' => '02',
            'key' => 'pending',
            'value' => collect($files)->where('status', 'pending')->count(),
            'label' => 'بانتظار المراجعة',
        ],
        [
            'icon' => '03',
            'key' => 'approved',
            'value' => collect($files)->where('status', 'approved')->count(),
            'label' => 'تمت المراجعة',
        ],
        [
            'icon' => '04',
            'key' => 'revision',
            'value' => collect($files)->where('status', 'revision')->count(),
            'label' => 'تحتاج تعديلات',
        ],
    ];

@endphp


<div id="supervisor-reviews-page">

    {{-- عنوان الصفحة --}}

    <section class="rv-heading">

        <div>

            <span class="rv-eyebrow">
                المراجعة الأكاديمية
            </span>

            <h1>مراجعة الملفات</h1>

            <p>
                راجع الملفات المقدمة من الفرق الأكاديمية،
                وتابع مخرجات مراحل تنفيذ المشاريع.
            </p>

        </div>

        <span class="rv-status">
            <i></i>
            مساحة المراجعة
        </span>

    </section>


    {{-- البطاقة الرئيسية --}}

    <section class="rv-hero">

        <div class="rv-hero-content">

            <span>جودة العمل الأكاديمي</span>

            <h2>مراجعتك اليوم، إنجازهم غداً</h2>

            <p>
                ساهم في تطوير مشاريع طلابك من خلال مراجعة
                الملفات وتقديم الملاحظات والتوجيهات الأكاديمية.
            </p>

        </div>

        <div class="rv-hero-number">

            <strong id="rv-hero-pending">
                {{ collect($files)->where('status', 'pending')->count() }}
            </strong>

            <span>ملفات بانتظار المراجعة</span>

        </div>

    </section>


    {{-- بطاقات الإحصائيات --}}

    <section class="rv-stats">

        @foreach ($stats as $stat)

            <article class="rv-stat-card">

                <div class="rv-stat-icon">
                    {{ $stat['icon'] }}
                </div>

                <div class="rv-stat-info">

                    <strong data-rv-count="{{ $stat['key'] }}">
                        {{ $stat['value'] }}
                    </strong>

                    <span>{{ $stat['label'] }}</span>

                </div>

            </article>

        @endforeach

    </section>


    {{-- صندوق الملفات --}}

    <section class="rv-panel">

        <div class="rv-panel-heading">

            <div>

                <span class="rv-eyebrow">
                    مكتبة المشاريع الأكاديمية
                </span>

                <h2>ملفات المشاريع المقدمة</h2>

                <p>
                    استعرض الملفات المقدمة من الفرق وراجع حالتها.
                </p>

            </div>

            <span class="rv-count" id="rv-results-count"
                  aria-live="polite">
                {{ count($files) }} ملفات
            </span>

        </div>


        {{-- البحث والتصفية --}}

        <div class="rv-toolbar">

            <input
                type="search"
                id="rv-search"
                placeholder="ابحث باسم الملف أو المشروع..."
                aria-label="البحث في الملفات"
            >

            <select id="rv-project-filter"
                    aria-label="التصفية حسب المشروع">

                <option value="all">جميع المشاريع</option>

                @foreach (collect($files)->pluck('project')->unique() as $project)

                    <option value="{{ $project }}">
                        {{ $project }}
                    </option>

                @endforeach

            </select>


            <select id="rv-stage-filter"
                    aria-label="التصفية حسب المرحلة">

                <option value="all">جميع المراحل</option>
                <option value="التحليل">التحليل</option>
                <option value="التصميم">التصميم</option>
                <option value="التطوير">التطوير</option>
                <option value="الاختبار">الاختبار</option>
                <option value="التسليم النهائي">التسليم النهائي</option>

            </select>


            <select id="rv-status-filter"
                    aria-label="التصفية حسب الحالة">

                <option value="all">جميع الحالات</option>
                <option value="pending">بانتظار المراجعة</option>
                <option value="approved">تمت المراجعة</option>
                <option value="revision">تحتاج تعديلات</option>

            </select>

        </div>


        {{-- بطاقات الملفات --}}

        <div class="rv-files-grid">

            @foreach ($files as $file)

                <article
                    class="rv-file-card"
                    data-rv-card
                    data-status="{{ $file['status'] }}"
                    data-stage="{{ $file['stage'] }}"
                    data-project="{{ $file['project'] }}"
                    data-search="{{ $file['name'] }} {{ $file['project'] }} {{ $file['team'] }}"
                >

                    <div class="rv-card-top">

                        @php
    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    $filePath = 'demo-files/review-'
        . $file['id'] . '.' . $extension;

    $fileUrl = asset($filePath);

    $fileExists = is_file(public_path($filePath));

    $previewable = in_array($extension, [
        'pdf', 'png', 'jpg', 'jpeg',
        'webp', 'gif', 'txt'
    ]);
@endphp

<div class="rv-file-icon rv-type-{{ $extension }}">

    <svg width="24" height="28"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.6">

        <path d="M14 2H6a2 2 0 0 0-2 2v16
                 a2 2 0 0 0 2 2h12
                 a2 2 0 0 0 2-2V8z"/>

        <path d="M14 2v6h6"/>

        <path d="M8 13h8M8 17h8"/>

    </svg>

    <small>{{ strtoupper($extension) }}</small>

</div>

                        <span class="rv-file-state">
                            {{ $statuses[$file['status']] }}
                        </span>

                    </div>


                    <h3>{{ $file['name'] }}</h3>

                    <p class="rv-project-name">
                        {{ $file['project'] }}
                    </p>


                    {{-- معلومات الملف --}}

                    <div class="rv-file-meta">

                        <div>
                            <span>مرحلة المشروع</span>
                            <strong>{{ $file['stage'] }}</strong>
                        </div>

                        <div>
                            <span>الإصدار</span>
                            <strong>{{ $file['version'] }}</strong>
                        </div>

                        <div>
                            <span>حجم الملف</span>
                            <strong dir="ltr">{{ $file['size'] }}</strong>
                        </div>

                        <div>
                            <span>تاريخ الرفع</span>
                            <strong>{{ $file['date'] }}</strong>
                        </div>

                    </div>


                    {{-- تفاصيل الملف --}}
<div class="rv-file-tools">

    @if ($fileExists)

        @if ($previewable)

            <a href="{{ $fileUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="rv-open-file">

                <span>◉</span>

                فتح الملف

            </a>

        @else

            <a href="{{ $fileUrl }}"
               download="{{ $file['name'] }}"
               class="rv-open-file">

                فتح باستخدام البرنامج المناسب

            </a>

        @endif

        <a href="{{ $fileUrl }}"
           download="{{ $file['name'] }}"
           class="rv-download-file">

            <span>↓</span>

            تنزيل الملف

        </a>

    @else

        <p class="rv-unavailable">
            الملف التجريبي غير متوفر للفتح حالياً.
        </p>

    @endif

</div>


                    {{-- أزرار المراجعة --}}

                    <div class="rv-actions rv-main-actions"
                         @if ($file['status'] !== 'pending') hidden @endif>

                        <button
                            type="button"
                            class="rv-btn rv-approve"
                            data-rv-action="approve"
                        >
                            ✓ قبول الملف
                        </button>

                        <button
                            type="button"
                            class="rv-btn rv-revision"
                            data-rv-action="revision"
                        >
                            طلب تعديلات
                        </button>

                    </div>


                    {{-- نموذج إضافة ملاحظة --}}

                    <form class="rv-review-form" hidden>

                        <h4 class="rv-form-title">
                            ملاحظات المراجعة
                        </h4>

                        <label for="rv-note-{{ $file['id'] }}">
                            ملاحظة المشرف
                        </label>

                        <textarea
                            id="rv-note-{{ $file['id'] }}"
                            rows="4"
                            maxlength="1000"
                            placeholder="اكتب ملاحظاتك وتوجيهاتك للفريق..."
                        ></textarea>

                        <div class="rv-actions">

                            <button type="submit"
                                    class="rv-btn rv-approve">
                                تأكيد المراجعة
                            </button>

                            <button
                                type="button"
                                class="rv-btn rv-cancel"
                                data-rv-action="cancel"
                            >
                                إلغاء
                            </button>

                        </div>

                    </form>


                    {{-- الملاحظات المسجلة --}}

                    <div class="rv-saved-note"
                         @if (!$file['note']) hidden @endif>

                        <strong>ملاحظة المشرف</strong>

                        <p>{{ $file['note'] }}</p>

                    </div>


                    <p class="rv-feedback"
                       role="status"
                       aria-live="polite"
                       hidden></p>

                </article>

            @endforeach

        </div>


        {{-- الحالة الفارغة --}}

        <div class="rv-empty" id="rv-empty" hidden>

            <span>▤</span>

            <h3>لا توجد ملفات مطابقة</h3>

            <p>
                جرّب تغيير البحث أو خيارات التصفية.
            </p>

            <button type="button" id="rv-reset">
                إعادة ضبط البحث
            </button>

        </div>

    </section>


    {{-- الملاحظة الإرشادية --}}

    <div class="rv-guidance">

        <span>ⓘ</span>

        <div>

            <h3>مراجعة بنّاءة نحو عمل أفضل</h3>

            <p>
                احرص على تقديم ملاحظات واضحة ومحددة
                تساعد الفريق على تطوير مخرجات المشروع.
            </p>

        </div>

    </div>

</div>

@endsection
