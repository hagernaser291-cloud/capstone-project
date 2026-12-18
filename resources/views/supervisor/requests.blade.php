
@extends('layouts.dashboard')

@section('title', 'طلبات الإشراف | Capstone')

@section('content')

@php

    $requests = [
        [
            'id' => 1,
            'project' => 'نظام المكتبة الرقمية',
            'team' => 'الفريق الرابع',
            'members' => ['الطالب الأول', 'الطالب الثاني', 'الطالب الثالث'],
            'specialization' => 'هندسة البرمجيات',
            'description' => 'تطوير نظام رقمي لإدارة المكتبة الجامعية وتسهيل الوصول إلى المصادر العلمية واستعارة الكتب.',
            'date' => 'اليوم',
            'status' => 'pending',
        ],
        [
            'id' => 2,
            'project' => 'تطبيق الخدمات الجامعية',
            'team' => 'الفريق الخامس',
            'members' => ['الطالب الرابع', 'الطالب الخامس', 'الطالب السادس'],
            'specialization' => 'تقنية المعلومات',
            'description' => 'تطوير تطبيق موحد يسهّل وصول الطلاب إلى الخدمات والإجراءات الجامعية.',
            'date' => 'أمس',
            'status' => 'pending',
        ],
        [
            'id' => 3,
            'project' => 'منصة إدارة مشاريع التخرج',
            'team' => 'الفريق الأول',
            'members' => ['الطالب السابع', 'الطالب الثامن', 'الطالب التاسع'],
            'specialization' => 'هندسة البرمجيات',
            'description' => 'منصة رقمية لإدارة دورة حياة مشاريع التخرج وتنظيم التواصل بين الأطراف الأكاديمية.',
            'date' => 'منذ 3 أيام',
            'status' => 'accepted',
        ],
        [
            'id' => 4,
            'project' => 'نظام إدارة المتاجر',
            'team' => 'الفريق السادس',
            'members' => ['الطالب العاشر', 'الطالب الحادي عشر'],
            'specialization' => 'تقنية المعلومات',
            'description' => 'نظام إلكتروني لإدارة المنتجات والمبيعات والمخزون.',
            'date' => 'منذ أسبوع',
            'status' => 'rejected',
        ],
    ];

    $statuses = [
        'pending' => 'بانتظار المراجعة',
        'accepted' => 'تم قبول الطلب',
        'rejected' => 'تم رفض الطلب',
    ];

@endphp

<div id="supervisor-requests-page">

    {{-- عنوان الصفحة --}}

    <section class="sr-heading">

        <div>
            <span class="sr-eyebrow">
                إدارة الإشراف الأكاديمي
            </span>

            <h1>طلبات الإشراف</h1>

            <p>
                راجع طلبات الفرق الأكاديمية، واطلع على أفكار المشاريع
                قبل اتخاذ قرار الإشراف.
            </p>
        </div>

        <span class="sr-status">
            <i></i>
            الطلبات الواردة
        </span>

    </section>


    {{-- البطاقة الرئيسية --}}

    <section class="sr-hero">

        <div class="sr-hero-content">

            <span>بداية رحلة أكاديمية جديدة</span>

            <h2>اختر المشاريع التي ستشرف عليها</h2>

            <p>
                تعرف على أفكار المشاريع وبيانات الفرق،
                واختر المشاريع التي تتناسب مع تخصصك الأكاديمي.
            </p>

        </div>

        <div class="sr-hero-number">

            <strong id="sr-hero-pending">
                {{ collect($requests)->where('status', 'pending')->count() }}
            </strong>

            <span>طلبات بانتظار المراجعة</span>

        </div>

    </section>


    {{-- بطاقات الإحصائيات --}}

    <section class="sr-stats">

        <article class="sr-stat-card">

            <div class="sr-stat-icon">01</div>

            <div>
                <strong data-sr-count="all">
                    {{ count($requests) }}
                </strong>

                <span>إجمالي الطلبات</span>
            </div>

        </article>


        <article class="sr-stat-card">

            <div class="sr-stat-icon">02</div>

            <div>
                <strong data-sr-count="pending">
                    {{ collect($requests)->where('status', 'pending')->count() }}
                </strong>

                <span>طلبات قيد المراجعة</span>
            </div>

        </article>


        <article class="sr-stat-card">

            <div class="sr-stat-icon">03</div>

            <div>
                <strong data-sr-count="accepted">
                    {{ collect($requests)->where('status', 'accepted')->count() }}
                </strong>

                <span>الطلبات المقبولة</span>
            </div>

        </article>


        <article class="sr-stat-card">

            <div class="sr-stat-icon">04</div>

            <div>
                <strong data-sr-count="rejected">
                    {{ collect($requests)->where('status', 'rejected')->count() }}
                </strong>

                <span>الطلبات المرفوضة</span>
            </div>

        </article>

    </section>


    {{-- قائمة الطلبات --}}

    <section class="sr-panel">

        <div class="sr-panel-heading">

            <div>
                <span class="sr-eyebrow">متابعة الطلبات</span>

                <h2>طلبات الإشراف الواردة</h2>

                <p>استعرض طلبات الفرق وراجع تفاصيلها.</p>
            </div>

            <span class="sr-count" id="sr-results-count">
                {{ count($requests) }} طلبات
            </span>

        </div>


        {{-- البحث والتصفية --}}

        <div class="sr-toolbar">

            <input
                type="search"
                id="sr-search"
                placeholder="ابحث باسم المشروع أو الفريق..."
                aria-label="البحث في طلبات الإشراف"
            >

            <select id="sr-filter" aria-label="تصفية الطلبات">

                <option value="all">جميع الطلبات</option>

                <option value="pending">بانتظار المراجعة</option>

                <option value="accepted">الطلبات المقبولة</option>

                <option value="rejected">الطلبات المرفوضة</option>

            </select>

        </div>


        <div class="sr-requests-grid">

            @foreach ($requests as $request)

                <article
                    class="sr-request-card"
                    data-sr-card
                    data-status="{{ $request['status'] }}"
                    data-search="{{ $request['project'] }} {{ $request['team'] }} {{ $request['specialization'] }}"
                >

                    <div class="sr-card-top">

                        <div class="sr-request-icon">♧</div>

                        <span class="sr-state">
                            {{ $statuses[$request['status']] }}
                        </span>

                    </div>


                    <h3>{{ $request['project'] }}</h3>

                    <p class="sr-team-name">
                        {{ $request['team'] }}
                    </p>


                    <div class="sr-request-meta">

                        <div>
                            <span>عدد الأعضاء</span>
                            <strong>
                                {{ count($request['members']) }} أعضاء
                            </strong>
                        </div>

                        <div>
                            <span>التخصص</span>
                            <strong>
                                {{ $request['specialization'] }}
                            </strong>
                        </div>

                        <div>
                            <span>تاريخ الطلب</span>
                            <strong>{{ $request['date'] }}</strong>
                        </div>

                    </div>


                    {{-- تفاصيل الطلب --}}

                    <details class="sr-details">

                        <summary>عرض تفاصيل الطلب</summary>

                        <div class="sr-details-content">

                            <h4>فكرة المشروع</h4>

                            <p>{{ $request['description'] }}</p>

                            <h4>أعضاء الفريق</h4>

                            <ul>
                                @foreach ($request['members'] as $member)
                                    <li>{{ $member }}</li>
                                @endforeach
                            </ul>

                        </div>

                    </details>


                    {{-- إجراءات المشرف --}}

                    <div class="sr-actions"
                         @if ($request['status'] !== 'pending') hidden @endif>

                        <button type="button"
                                class="sr-btn sr-accept"
                                data-sr-action="accept">

                            ✓ قبول الطلب

                        </button>

                        <button type="button"
                                class="sr-btn sr-reject"
                                data-sr-action="reject">

                            رفض الطلب

                        </button>

                    </div>


                    {{-- سبب الرفض --}}

                    <div class="sr-reject-box" hidden>

                        <label for="sr-reason-{{ $request['id'] }}">
                            سبب رفض الطلب
                        </label>

                        <textarea
                            id="sr-reason-{{ $request['id'] }}"
                            rows="3"
                            maxlength="500"
                            placeholder="اكتب سبب رفض طلب الإشراف..."
                        ></textarea>

                        <div class="sr-actions">

                            <button type="button"
                                    class="sr-btn sr-reject"
                                    data-sr-action="confirm-reject">

                                تأكيد الرفض

                            </button>

                            <button type="button"
                                    class="sr-btn sr-cancel"
                                    data-sr-action="cancel">

                                إلغاء

                            </button>

                        </div>

                    </div>

                    <p class="sr-feedback"
                       role="status"
                       aria-live="polite"
                       hidden></p>

                </article>

            @endforeach

        </div>


        {{-- الحالة الفارغة --}}

        <div class="sr-empty" id="sr-empty" hidden>

            <span>▤</span>

            <h3>لا توجد طلبات مطابقة</h3>

            <p>جرّب تغيير البحث أو حالة الطلب.</p>

        </div>

    </section>


    {{-- ملاحظة إرشادية --}}

    <div class="sr-guidance">

        <span>ⓘ</span>

        <p>
            احرص على مراجعة فكرة المشروع وبيانات الفريق
            قبل قبول طلب الإشراف الأكاديمي.
        </p>

    </div>

</div>

@endsection
