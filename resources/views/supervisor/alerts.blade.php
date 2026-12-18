
@extends('layouts.dashboard')

@section('title', 'الإشعارات | Capstone')

@section('content')

@php

    $notifications = [
        [
            'id' => 1,
            'type' => 'request',
            'icon' => '♧',
            'title' => 'طلب إشراف جديد',
            'message' => 'أرسل الفريق الرابع طلب إشراف على مشروع نظام المكتبة الرقمية.',
            'date' => 'منذ 5 دقائق',
            'read' => false,
            'url' => route('supervisor.requests'),
            'action' => 'عرض طلبات الإشراف',
        ],
        [
            'id' => 2,
            'type' => 'file',
            'icon' => '▤',
            'title' => 'ملف جديد بانتظار المراجعة',
            'message' => 'رفع الفريق الثاني ملف تصميم واجهات نظام إدارة العيادات.',
            'date' => 'منذ ساعة',
            'read' => false,
            'url' => route('supervisor.reviews'),
            'action' => 'مراجعة الملفات',
        ],
        [
            'id' => 3,
            'type' => 'file',
            'icon' => '↑',
            'title' => 'تم رفع نسخة معدلة',
            'message' => 'رفع الفريق الأول إصداراً جديداً من وثيقة تحليل المتطلبات بعد إجراء التعديلات.',
            'date' => 'منذ ساعتين',
            'read' => false,
            'url' => route('supervisor.reviews'),
            'action' => 'عرض الملفات',
        ],
        [
            'id' => 4,
            'type' => 'stage',
            'icon' => '◷',
            'title' => 'تحديث تقدم المشروع',
            'message' => 'قام الفريق الثالث بتحديث تقدم العمل في مرحلة التحليل.',
            'date' => 'اليوم',
            'read' => false,
            'url' => route('supervisor.projects.show', ['id' => 3]),
            'action' => 'متابعة المشروع',
        ],
        [
            'id' => 5,
            'type' => 'decision',
            'icon' => '✓',
            'title' => 'تم اعتماد مقترح المشروع',
            'message' => 'اعتمد المنسق الأكاديمي مقترح مشروع منصة إدارة مشاريع التخرج.',
            'date' => 'أمس',
            'read' => true,
            'url' => route('supervisor.projects.show', ['id' => 1]) . '#pd-proposal',
            'action' => 'عرض المقترح',
        ],
        [
            'id' => 6,
            'type' => 'note',
            'icon' => '✎',
            'title' => 'تحديث المتابعة الأكاديمية',
            'message' => 'يوجد تحديث متعلق بملاحظات مشروع منصة تعليم إلكتروني.',
            'date' => 'منذ يومين',
            'read' => true,
            'url' => route('supervisor.notes'),
            'action' => 'عرض الملاحظات',
        ],
    ];

    $total = count($notifications);

    $unread = collect($notifications)
        ->where('read', false)
        ->count();

    $read = $total - $unread;

    $stats = [
        ['01', 'all', $total, 'إجمالي الإشعارات'],
        ['02', 'unread', $unread, 'إشعارات غير مقروءة'],
        ['03', 'read', $read, 'تمت قراءتها'],
    ];

@endphp


<div id="supervisor-alerts-page">

    {{-- عنوان الصفحة --}}

    <section class="sa-heading">

        <div>

            <span class="sa-eyebrow">
                مركز التنبيهات والمتابعة
            </span>

            <h1>الإشعارات</h1>

            <p>
                تابع آخر المستجدات والتحديثات المتعلقة
                بالمشاريع والفرق التي تشرف عليها.
            </p>

        </div>

        <span class="sa-status">
            <i></i>
            تحديثات المشاريع
        </span>

    </section>


    {{-- البطاقة الرئيسية --}}

    <section class="sa-hero">

        <div class="sa-hero-content">

            <span>مساحتك لمتابعة كل جديد</span>

            <h2>كل مستجدات مشاريعك، في مكان واحد</h2>

            <p>
                تصلك هنا التنبيهات المتعلقة بطلبات الإشراف،
                والملفات والمقترحات ومراحل التنفيذ
                وجميع التحديثات الأكاديمية المهمة.
            </p>

        </div>

        <div class="sa-hero-number">

            <strong id="sa-hero-unread">
                {{ $unread }}
            </strong>

            <span>إشعارات غير مقروءة</span>

        </div>

    </section>


    {{-- بطاقات الإحصائيات --}}

    <section class="sa-stats">

        @foreach ($stats as $stat)

            <article class="sa-stat-card">

                <div class="sa-stat-icon">
                    {{ $stat[0] }}
                </div>

                <div class="sa-stat-info">

                    <strong data-sa-count="{{ $stat[1] }}">
                        {{ $stat[2] }}
                    </strong>

                    <span>{{ $stat[3] }}</span>

                </div>

            </article>

        @endforeach

    </section>


    {{-- صندوق الإشعارات --}}

    <section class="sa-panel">

        <div class="sa-panel-heading">

            <div>

                <span class="sa-eyebrow">
                    آخر المستجدات
                </span>

                <h2>صندوق الإشعارات</h2>

                <p>
                    استعرض إشعاراتك وانتقل إلى الصفحات
                    المرتبطة بها مباشرة.
                </p>

            </div>

            <button type="button"
                    id="sa-read-all"
                    class="sa-read-all">

                ✓ تحديد الكل كمقروء

            </button>

        </div>


        {{-- البحث والتصفية --}}

        <div class="sa-toolbar">

            <input
                type="search"
                id="sa-search"
                placeholder="ابحث في الإشعارات..."
                aria-label="البحث في الإشعارات"
            >

            <select id="sa-type-filter"
                    aria-label="نوع الإشعار">

                <option value="all">جميع الأنواع</option>
                <option value="request">طلبات الإشراف</option>
                <option value="file">الملفات والمراجعات</option>
                <option value="stage">مراحل المشاريع</option>
                <option value="decision">القرارات الأكاديمية</option>
                <option value="note">الملاحظات والتوجيهات</option>

            </select>

        </div>


        {{-- تصفية حسب حالة القراءة --}}

        <div class="sa-filter-row">

            <div class="sa-tabs">

                <button type="button"
                        class="sa-tab is-active"
                        data-sa-filter="all"
                        aria-pressed="true">
                    الكل
                </button>

                <button type="button"
                        class="sa-tab"
                        data-sa-filter="unread"
                        aria-pressed="false">
                    غير مقروءة
                </button>

                <button type="button"
                        class="sa-tab"
                        data-sa-filter="read"
                        aria-pressed="false">
                    تمت قراءتها
                </button>

            </div>

            <span class="sa-results-count"
                  id="sa-results-count"
                  aria-live="polite">

                {{ $total }} إشعارات

            </span>

        </div>


        {{-- قائمة الإشعارات --}}

        <div class="sa-notifications-list">

            @foreach ($notifications as $notification)

                <article
                    class="sa-notification"
                    data-sa-card
                    data-id="{{ $notification['id'] }}"
                    data-type="{{ $notification['type'] }}"
                    data-read="{{ $notification['read'] ? 'true' : 'false' }}"
                    data-search="{{ $notification['title'] }} {{ $notification['message'] }}"
                >

                    <div class="sa-notification-icon">

                        {{ $notification['icon'] }}

                    </div>


                    <div class="sa-notification-content">

                        <div class="sa-notification-title">

                            <h3>{{ $notification['title'] }}</h3>

                            <span class="sa-new-label"
                                  @if ($notification['read']) hidden @endif>

                                جديد

                            </span>

                        </div>

                        <p>{{ $notification['message'] }}</p>

                        <span class="sa-date">

                            ◷ {{ $notification['date'] }}

                        </span>


                        <div class="sa-notification-actions">

                            <a href="{{ $notification['url'] }}"
                               class="sa-action-link"
                               data-sa-action="open">

                                {{ $notification['action'] }}

                                <span>←</span>

                            </a>

                            <button type="button"
                                    class="sa-mark-read"
                                    data-sa-action="read"
                                    @if ($notification['read']) hidden @endif>

                                تحديد كمقروء

                            </button>

                        </div>

                    </div>


                    <div class="sa-notification-side">

                        <span class="sa-unread-dot"
                              @if ($notification['read']) hidden @endif>
                        </span>

                        <button type="button"
                                class="sa-delete"
                                data-sa-action="delete"
                                title="حذف الإشعار"
                                aria-label="حذف الإشعار">

                            <svg width="18" height="18"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.6"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M3 6h18"/>
                                <path d="M8 6V4h8v2"/>
                                <path d="M5 6l1 14h12l1-14"/>
                                <path d="M10 10v6M14 10v6"/>

                            </svg>

                        </button>

                    </div>

                </article>

            @endforeach

        </div>


        {{-- الحالة الفارغة --}}

        <div class="sa-empty" id="sa-empty" hidden>

            <span>♧</span>

            <h3>لا توجد إشعارات</h3>

            <p>
                لا توجد إشعارات مطابقة لخيارات البحث والتصفية.
            </p>

            <button type="button" id="sa-reset">

                إعادة ضبط التصفية

            </button>

        </div>

        <p id="sa-feedback"
           class="sa-feedback"
           role="status"
           aria-live="polite"
           hidden></p>

    </section>

</div>

@endsection
