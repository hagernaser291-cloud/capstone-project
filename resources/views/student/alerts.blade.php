
@extends('layouts.dashboard')

@section('title', 'الإشعارات | Capstone')

@section('content')

@php

    $notificationTypes = [

        'team' => [
            'icon' => '♧',
            'category' => 'فريق المشروع',
            'class' => 'team',
        ],

        'supervisor' => [
            'icon' => '♙',
            'category' => 'الإشراف الأكاديمي',
            'class' => 'supervisor',
        ],

        'project' => [
            'icon' => '✦',
            'category' => 'المشروع',
            'class' => 'idea',
        ],

        'stage' => [
            'icon' => '✓',
            'category' => 'مراحل المشروع',
            'class' => 'stage',
        ],

        'activity' => [
            'icon' => '▤',
            'category' => 'أنشطة المشروع',
            'class' => 'proposal',
        ],

        'file' => [
            'icon' => '▤',
            'category' => 'ملفات المشروع',
            'class' => 'proposal',
        ],

    ];

@endphp


<div id="notifications-page" data-backend="true">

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


    {{-- رسائل العمليات --}}

    @if (session('success'))

        <div role="status"
             style="padding:14px; margin-bottom:16px; background:#edf4e8; color:#4B5A3C; border-radius:10px;">

            {{ session('success') }}

        </div>

    @endif


    @if ($errors->any())

        <div role="alert"
             style="padding:14px; margin-bottom:16px; background:#fce8e8; color:#a12626; border-radius:10px;">

            @foreach ($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    {{-- البطاقة الرئيسية --}}

    <section class="notify-hero">

        <div class="notify-hero-content">

            <span>مساحتك لمتابعة كل جديد</span>

            <h2>
                كل جديد في مشروعك، في مكان واحد
            </h2>

            <p>
                تصلك هنا التنبيهات المتعلقة بفريق المشروع،
                والإشراف الأكاديمي، واعتماد المشروع،
                ومراحل التنفيذ والأنشطة.
            </p>

        </div>

        <div class="notify-hero-number">

            <strong id="notify-hero-unread">
                {{ $unreadNotifications }}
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
                    {{ $totalNotifications }}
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
                    {{ $unreadNotifications }}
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
                    {{ $readNotifications }}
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

            <form
                method="POST"
                action="{{ route('student.notifications.read-all') }}"
            >

                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    id="notify-mark-all-read"
                    @disabled($unreadNotifications === 0)
                >
                    ✓ تحديد الكل كمقروء
                </button>

            </form>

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
                    data-filter="project"
                    aria-pressed="false"
                >
                    المشروع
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
                    data-filter="stage"
                    aria-pressed="false"
                >
                    المراحل
                </button>

                <button
                    type="button"
                    data-filter="activity"
                    aria-pressed="false"
                >
                    الأنشطة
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

                @php

                    $typeInfo = $notificationTypes[$notification->type] ?? [
                        'icon' => '●',
                        'category' => 'إشعار عام',
                        'class' => 'stage',
                    ];

                @endphp

                <article
                    class="notify-card {{ $notification->is_read ? '' : 'is-unread' }}"
                    data-notify-card
                    data-id="{{ $notification->id }}"
                    data-type="{{ $notification->type }}"
                    data-read="{{ $notification->is_read ? 'true' : 'false' }}"
                >

                    {{-- أيقونة الإشعار --}}

                    <div class="notify-icon {{ $typeInfo['class'] }}">

                        {{ $typeInfo['icon'] }}

                    </div>


                    {{-- محتوى الإشعار --}}

                    <div class="notify-content">

                        <div class="notify-meta">

                            <span class="notify-category">

                                {{ $typeInfo['category'] }}

                            </span>

                            <time datetime="{{ $notification->created_at->toIso8601String() }}">

                                {{ $notification->created_at->format('Y/m/d - H:i') }}

                            </time>

                        </div>


                        <h3>
                            {{ $notification->title }}
                        </h3>


                        <p>
                            {{ $notification->message }}
                        </p>

                    </div>


                    {{-- الإجراءات --}}

                    <div class="notify-actions">

                        {{-- تغيير حالة القراءة --}}

                        <form
                            method="POST"
                            action="{{ $notification->is_read
                                ? route('student.notifications.unread', $notification->id)
                                : route('student.notifications.read', $notification->id) }}"
                        >

                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                title="{{ $notification->is_read ? 'تحديد كغير مقروء' : 'تحديد كمقروء' }}"
                                aria-label="{{ $notification->is_read ? 'تحديد كغير مقروء' : 'تحديد كمقروء' }}"
                            >

                                {{ $notification->is_read ? '↶' : '✓' }}

                            </button>

                        </form>


                        {{-- حذف الإشعار --}}

                        <form
                            method="POST"
                            action="{{ route('student.notifications.destroy', $notification->id) }}"
                            data-confirm="هل تريد حذف هذا الإشعار؟"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                title="حذف الإشعار"
                                aria-label="حذف الإشعار"
                            >

                                ×

                            </button>

                        </form>

                    </div>

                </article>

            @endforeach

        </div>


        {{-- الحالة الفارغة --}}

        <div
            class="notify-empty"
            id="notify-empty"
            @if ($notifications->isNotEmpty()) hidden @endif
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

                يتم عرض {{ $totalNotifications }} إشعار

            </span>

            <form
                method="POST"
                action="{{ route('student.notifications.delete-all') }}"
                data-confirm="هل أنت متأكد من حذف جميع الإشعارات؟ لا يمكن التراجع عن هذه العملية."
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    id="notify-clear-all"
                    @disabled($totalNotifications === 0)
                >
                    حذف جميع الإشعارات
                </button>

            </form>

        </div>

    </section>

</div>

@endsection
