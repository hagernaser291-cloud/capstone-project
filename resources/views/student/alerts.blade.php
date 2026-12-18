
@extends('layouts.dashboard')

@section('title', 'الإشعارات | Capstone')

@section('content')

@php

    $notifications = [

        [
            'id' => 1,
            'type' => 'idea',
            'icon' => '✦',
            'category' => 'فكرة المشروع',
            'date' => 'اليوم، 10:30 ص',
            'datetime' => now()->subHours(2)->toIso8601String(),
            'title' => 'تم استلام فكرة مشروعك بنجاح',
            'message' => 'تم استلام فكرة مشروع التخرج الخاصة بك، وهي الآن في انتظار المراجعة والتوجيه الأولي من المنسق الأكاديمي.',
            'read' => false,
        ],

        [
            'id' => 2,
            'type' => 'supervisor',
            'icon' => '♙',
            'category' => 'الإشراف الأكاديمي',
            'date' => 'أمس، 04:15 م',
            'datetime' => now()->subDay()->toIso8601String(),
            'title' => 'تم إرسال طلب الإشراف الأكاديمي',
            'message' => 'تم إرسال طلب اختيار المشرف الأكاديمي بنجاح. يمكنك متابعة حالة الطلب من صفحة اختيار المشرف.',
            'read' => false,
        ],

        [
            'id' => 3,
            'type' => 'proposal',
            'icon' => '▤',
            'category' => 'مقترح المشروع',
            'date' => 'منذ يومين',
            'datetime' => now()->subDays(2)->toIso8601String(),
            'title' => 'مقترح المشروع بانتظار المراجعة',
            'message' => 'تم تسجيل النسخة الحالية من مقترح مشروعك، وهي الآن في مرحلة مراجعة المشرف الأكاديمي.',
            'read' => false,
        ],

        [
            'id' => 4,
            'type' => 'stage',
            'icon' => '✓',
            'category' => 'مراحل المشروع',
            'date' => 'منذ 3 أيام',
            'datetime' => now()->subDays(3)->toIso8601String(),
            'title' => 'تذكير بمتابعة مهام مرحلة التحليل',
            'message' => 'احرص على استكمال المهام المطلوبة في مرحلة تحليل المتطلبات، وتحديث نسبة الإنجاز بصورة مستمرة.',
            'read' => false,
        ],

        [
            'id' => 5,
            'type' => 'team',
            'icon' => '♧',
            'category' => 'فريق المشروع',
            'date' => 'منذ 4 أيام',
            'datetime' => now()->subDays(4)->toIso8601String(),
            'title' => 'تم تحديث معلومات فريق المشروع',
            'message' => 'تم تحديث مساحة فريق المشروع. يمكنك متابعة الملفات المشتركة والتواصل مع أعضاء الفريق.',
            'read' => true,
        ],

        [
            'id' => 6,
            'type' => 'proposal',
            'icon' => '▤',
            'category' => 'مقترح المشروع',
            'date' => 'منذ أسبوع',
            'datetime' => now()->subWeek()->toIso8601String(),
            'title' => 'تم تحديث حالة مقترح المشروع',
            'message' => 'تم تحديث بيانات متابعة المقترح. يمكنك مراجعة سجل الإصدارات ومتابعة آخر المستجدات.',
            'read' => true,
        ],

    ];

    $totalCount = count($notifications);

    $unreadCount = collect($notifications)
        ->where('read', false)
        ->count();

    $readCount = $totalCount - $unreadCount;

@endphp


<div id="notifications-page">

    {{-- عنوان الصفحة --}}

    <section class="notify-heading">

        <div>

            <span class="notify-eyebrow">
                مركز التنبيهات والمتابعة
            </span>

            <h1>الإشعارات</h1>

            <p>
                تابع آخر المستجدات والتحديثات المتعلقة بمشروعك
                وكن على اطلاع دائم بجميع الأحداث المهمة.
            </p>

        </div>

        <div class="notify-status">
            <span></span>
            تحديثات المشروع
        </div>

    </section>


    {{-- البطاقة الرئيسية --}}

    <section class="notify-hero">

        <div class="notify-hero-content">

            <span>مساحتك لمتابعة كل جديد</span>

            <h2>
                كل جديد في مشروعك، في مكان واحد
            </h2>

            <p>
                تصلك هنا التنبيهات المتعلقة بفكرة المشروع،
                والإشراف الأكاديمي، والمقترح، ومراحل التنفيذ،
                وجميع التحديثات المهمة.
            </p>

        </div>

        <div class="notify-hero-number">

            <strong id="notify-hero-unread">
                {{ $unreadCount }}
            </strong>

            <span>
                إشعار غير مقروء
            </span>

        </div>

    </section>


    {{-- الإحصائيات --}}

    <section class="notify-stats">

        <article class="notify-stat-card">

            <div class="notify-stat-icon olive">
                ▤
            </div>

            <div>

                <strong id="notify-total-count">
                    {{ $totalCount }}
                </strong>

                <span>
                    إجمالي الإشعارات
                </span>

            </div>

        </article>


        <article class="notify-stat-card">

            <div class="notify-stat-icon orange">
                ●
            </div>

            <div>

                <strong id="notify-unread-count">
                    {{ $unreadCount }}
                </strong>

                <span>
                    إشعارات غير مقروءة
                </span>

            </div>

        </article>


        <article class="notify-stat-card">

            <div class="notify-stat-icon">
                ✓
            </div>

            <div>

                <strong id="notify-read-count">
                    {{ $readCount }}
                </strong>

                <span>
                    إشعارات مقروءة
                </span>

            </div>

        </article>

    </section>


    {{-- صندوق الإشعارات --}}

    <section class="notify-panel">

        <div class="notify-panel-heading">

            <h2>
                صندوق الإشعارات
            </h2>

            <button
                type="button"
                id="notify-mark-all-read"
            >
                ✓ تحديد الكل كمقروء
            </button>

        </div>


        {{-- البحث والتصفية --}}

        <div class="notify-toolbar">

            <div class="notify-search">

                <span>⌕</span>

                <input
                    type="search"
                    id="notify-search"
                    placeholder="ابحث في الإشعارات..."
                    aria-label="البحث في الإشعارات"
                >

            </div>


            <div class="notify-filters">

                <button
                    type="button"
                    class="active"
                    data-filter="all"
                    aria-pressed="true"
                >
                    الكل
                </button>

                <button
                    type="button"
                    data-filter="unread"
                    aria-pressed="false"
                >
                    غير مقروء
                </button>

                <button
                    type="button"
                    data-filter="idea"
                    aria-pressed="false"
                >
                    الفكرة
                </button>

                <button
                    type="button"
                    data-filter="supervisor"
                    aria-pressed="false"
                >
                    المشرف
                </button>

                <button
                    type="button"
                    data-filter="proposal"
                    aria-pressed="false"
                >
                    المقترح
                </button>

                <button
                    type="button"
                    data-filter="stage"
                    aria-pressed="false"
                >
                    المراحل
                </button>

                <button
                    type="button"
                    data-filter="team"
                    aria-pressed="false"
                >
                    الفريق
                </button>

            </div>

        </div>


        {{-- قائمة الإشعارات --}}

        <div class="notify-list" id="notify-list">

            @foreach ($notifications as $notification)

                <article
                    class="notify-card {{ $notification['read'] ? '' : 'is-unread' }}"
                    data-notify-card
                    data-id="{{ $notification['id'] }}"
                    data-type="{{ $notification['type'] }}"
                    data-read="{{ $notification['read'] ? 'true' : 'false' }}"
                >

                    {{-- أيقونة الإشعار --}}

                    <div class="notify-icon {{ $notification['type'] }}">

                        {{ $notification['icon'] }}

                    </div>


                    {{-- محتوى الإشعار --}}

                    <div class="notify-content">

                        <div class="notify-meta">

                            <span class="notify-category">

                                {{ $notification['category'] }}

                            </span>

                            <time datetime="{{ $notification['datetime'] }}">

                                {{ $notification['date'] }}

                            </time>

                        </div>


                        <h3>
                            {{ $notification['title'] }}
                        </h3>


                        <p>
                            {{ $notification['message'] }}
                        </p>

                    </div>


                    {{-- الإجراءات --}}

                    <div class="notify-actions">

                        <button
                            type="button"
                            data-action="toggle-read"
                            title="{{ $notification['read'] ? 'تحديد كغير مقروء' : 'تحديد كمقروء' }}"
                            aria-label="{{ $notification['read'] ? 'تحديد كغير مقروء' : 'تحديد كمقروء' }}"
                        >

                            {{ $notification['read'] ? '↶' : '✓' }}

                        </button>


                        <button
                            type="button"
                            data-action="delete"
                            title="حذف الإشعار"
                            aria-label="حذف الإشعار"
                        >

                            ×

                        </button>

                    </div>

                </article>

            @endforeach

        </div>


        {{-- الحالة الفارغة --}}

        <div
            class="notify-empty"
            id="notify-empty"
            hidden
        >

            <span>▤</span>

            <h3 id="notify-empty-title">
                لا توجد إشعارات
            </h3>

            <p id="notify-empty-description">
                ستظهر هنا الإشعارات والتحديثات الجديدة المتعلقة بمشروعك.
            </p>

        </div>


        {{-- أسفل الصندوق --}}

        <div class="notify-footer">

            <span id="notify-footer-count" aria-live="polite">
                يتم عرض جميع الإشعارات
            </span>

            <button
                type="button"
                id="notify-clear-all"
            >
                حذف جميع الإشعارات
            </button>

        </div>

    </section>


</div>

@endsection
