
@extends('layouts.dashboard')

@section('title', 'لوحة تحكم الطالب | Capstone')

@section('content')

<!-- =================================
     الترحيب بالطالب
================================= -->

<section class="dashboard-welcome">

    <div class="welcome-text">

        <span class="welcome-label">
            مساحة الطالب
        </span>

        <h1>
            مرحباً بك،
            <span>{{ $student->user->name }}</span>
        </h1>

        <p>
            تابع رحلتك الأكاديمية ونظّم مشروع تخرجك
            من الفكرة الأولى وحتى الإنجاز النهائي.
        </p>

    </div>

    <a href="#start-journey" class="welcome-btn">
        تابع رحلتك الأكاديمية
        <span>←</span>
    </a>

</section>


<!-- =================================
     بطاقات ملخص حالة الطالب
================================= -->

<section class="dashboard-stats">

    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>01</span>
        </div>

        <div>
            <p>حالة الفريق</p>

            <h3>
                {{ $team ? 'تم تكوين الفريق' : 'لم يُنشأ بعد' }}
            </h3>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>02</span>
        </div>

        <div>
            <p>فكرة المشروع</p>

            <h3>
                {{ $project ? 'تم تسجيل الفكرة' : 'لم تُقدّم بعد' }}
            </h3>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>03</span>
        </div>

        <div>
            <p>المشرف الأكاديمي</p>

            <h3>
                {{ $supervisor?->user?->name ?? 'لم يُحدد بعد' }}
            </h3>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>04</span>
        </div>

        <div>
            <p>حالة المشروع</p>

            <h3>{{ $projectStatus }}</h3>
        </div>

    </div>

</section>


<!-- =================================
     الأقسام الرئيسية
================================= -->

<section class="dashboard-sections">


    <!-- الرحلة الأكاديمية -->

    <div class="dashboard-card journey-card"
         id="start-journey">

        <div class="section-heading">

            <div>

                <span class="section-subtitle">
                    رحلتك الأكاديمية
                </span>

                <h2>خطوات إدارة مشروعك</h2>

            </div>

        </div>


        @php

            $journeySteps = [

                [
                    'title' => 'تكوين الفريق',

                    'description' =>
                        'أنشئ فريقك أو انضم إلى فريق موجود.',

                    'route' => 'student.team',
                ],

                [
                    'title' => 'تقديم فكرة المشروع وطلب الإشراف',

                    'description' =>
                        'قدم فكرة المشروع واختر المشرف الأكاديمي المناسب.',

                    'route' => 'student.supervisors',
                ],

                [
                    'title' => 'موافقة المشرف واعتماد المنسق',

                    'description' =>
                        'تابع موافقة المشرف والاعتماد الرسمي للمشروع.',

                    'route' => 'student.supervisors',
                ],

                [
                    'title' => 'تنفيذ مراحل المشروع',

                    'description' =>
                        'نفذ الأنشطة وتابع مراحل المشروع حتى التسليم النهائي.',

                    'route' => 'student.stages',
                ],

            ];

        @endphp


        <div class="journey-steps">

            @foreach ($journeySteps as $index => $step)

                @php

                    $stepNumber = $index + 1;

                    $isCompleted = $currentStep > $stepNumber;

                    $isCurrent = $currentStep === $stepNumber;

                @endphp

                <div class="journey-step">

                    <span class="step-number">

                        @if ($isCompleted)

                            ✓

                        @else

                            {{ str_pad($stepNumber, 2, '0', STR_PAD_LEFT) }}

                        @endif

                    </span>


                    <div>

                        <h3>

                            @if ($isCompleted || $isCurrent)

                                <a href="{{ route($step['route']) }}"
                                   style="color: inherit; text-decoration: none;">

                                    {{ $step['title'] }}

                                </a>

                            @else

                                {{ $step['title'] }}

                            @endif

                        </h3>

                        <p>{{ $step['description'] }}</p>

                    </div>


                    <span class="step-status">

                        @if ($isCompleted)

                            مكتملة

                        @elseif (
                            $isCurrent
                            && $project?->status ===
                                \App\Models\Project::STATUS_IDEA_REJECTED
                        )

                            مرفوض

                        @elseif ($isCurrent)

                            الخطوة الحالية

                        @else

                            لم تبدأ

                        @endif

                    </span>

                </div>

            @endforeach

        </div>

    </div>


    <!-- حالة الفريق والمشروع -->

    <div class="dashboard-side-sections">


        <!-- بطاقة الفريق -->

        <div class="dashboard-card empty-card">

            <div class="section-heading">

                <h2>فريق العمل</h2>

            </div>


            <div class="empty-state">

                @if ($team)

                    <div class="empty-icon">

                        @if ($team->logo)

                            <img
                                src="{{ asset('storage/' . $team->logo) }}"
                                alt="شعار الفريق"
                                style="width: 100%;
                                       height: 100%;
                                       object-fit: cover;
                                       border-radius: 50%;">

                        @else

                            ✓

                        @endif

                    </div>

                    <h3>{{ $team->name }}</h3>

                    <p>
                        عدد أعضاء الفريق: {{ $membersCount }}
                    </p>

                    <p>
                        قائد الفريق:
                        {{ $team->leader?->user?->name ?? 'غير محدد' }}
                    </p>

                    <span class="step-status">

                        {{ $isLeader ? 'قائد الفريق' : 'عضو الفريق' }}

                    </span>

                    <a href="{{ route('student.team-details') }}"
                       class="team-action-btn"
                       style="margin-top: 15px;">

                        تفاصيل الفريق

                        <span>←</span>

                    </a>

                @else

                    <div class="empty-icon">+</div>

                    <h3>لم تنضم إلى فريق بعد</h3>

                    <p>
                        ابدأ بتكوين فريقك أو انضم إلى فريق
                        لتتمكن من العمل على مشروع التخرج.
                    </p>

                    <a href="{{ route('student.team') }}"
                       class="team-action-btn"
                       style="margin-top: 15px;">

                        إدارة الفريق

                        <span>←</span>

                    </a>

                @endif

            </div>

        </div>


        <!-- بطاقة المشروع -->

        <div class="dashboard-card empty-card">

            <div class="section-heading">

                <h2>مشروع التخرج</h2>

            </div>

            <div class="empty-state">

                <div class="empty-icon">✦</div>

                @if ($project)

                    <h3>{{ $project->title }}</h3>

                    <p>{{ $projectStatus }}</p>

                    <p>
                        المشرف الأكاديمي:
                        {{ $supervisor?->user?->name ?? 'لم يُحدد بعد' }}
                    </p>

                    @if ($isApproved)

                        <p>
                            المرحلة الحالية:
                            {{ $currentStage?->name
                                ?? ($progress === 100
                                    ? 'اكتملت جميع المراحل'
                                    : 'بانتظار تهيئة المراحل') }}
                        </p>

                        <a href="{{ route('student.stages') }}"
                           class="team-action-btn"
                           style="margin-top: 15px;">

                            متابعة مراحل المشروع

                            <span>←</span>

                        </a>

                    @else

                        <a href="{{ route('student.supervisors') }}"
                           class="team-action-btn"
                           style="margin-top: 15px;">

                            متابعة طلب الإشراف

                            <span>←</span>

                        </a>

                    @endif

                @else

                    <h3>مساحة مشروعك</h3>

                    <p>
                        ستظهر هنا بيانات مشروعك بعد تقديم
                        الفكرة وطلب الإشراف الأكاديمي.
                    </p>

                    @if ($team)

                        <a href="{{ route('student.supervisors') }}"
                           class="team-action-btn"
                           style="margin-top: 15px;">

                            {{ $isLeader
                                ? 'تقديم فكرة المشروع'
                                : 'متابعة طلب الإشراف' }}

                            <span>←</span>

                        </a>

                    @endif

                @endif

            </div>

        </div>

    </div>

</section>


<!-- =================================
     نسبة إنجاز المشروع
================================= -->

<section class="dashboard-card"
         style="margin-top: 24px;">

    <div class="section-heading">

        <div>

            <span class="section-subtitle">
                متابعة الأداء
            </span>

            <h2>نسبة إنجاز المشروع</h2>

        </div>

        <strong style="font-size: 28px; color: #4B5A3C;">

            {{ $progress }}%

        </strong>

    </div>


    <div style="height: 12px;
                background: #E3D8C5;
                border-radius: 20px;
                overflow: hidden;
                margin: 20px 0;">

        <div style="height: 100%;
                    width: {{ $progress }}%;
                    background: #4B5A3C;
                    border-radius: 20px;">

        </div>

    </div>


    <p>

        المراحل المكتملة:

        {{ $completedStages }} من {{ $totalStages }}

    </p>

    @if (!$isApproved)

        <p>
            يبدأ احتساب الإنجاز بعد اعتماد المشروع.
        </p>

    @endif

</section>


<!-- =================================
     إحصائيات الأنشطة
================================= -->

<section class="dashboard-stats"
         style="margin-top: 24px;">

    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>01</span>
        </div>

        <div>

            <p>إجمالي أنشطة المشروع</p>

            <h3>{{ $totalActivities }}</h3>

        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>02</span>
        </div>

        <div>

            <p>الأنشطة المعتمدة</p>

            <h3>{{ $approvedActivities }}</h3>

        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>03</span>
        </div>

        <div>

            <p>الأنشطة المسندة إليّ</p>

            <h3>{{ $myActivities }}</h3>

        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>04</span>
        </div>

        <div>

            <p>أنشطتي غير المعتمدة</p>

            <h3>{{ $myPendingActivities }}</h3>

        </div>

    </div>

</section>



<!-- =================================
     الإشعارات
================================= -->

<section class="dashboard-card notifications-card">

    <div class="section-heading">

        <div>

            <span class="section-subtitle">
                آخر التحديثات
            </span>

            <h2>الإشعارات</h2>

        </div>

        <span class="step-status"
              style="color: #4B5A3C;">

            {{ $unreadNotificationsCount }} غير مقروءة

        </span>

    </div>


    @forelse ($latestNotifications as $notification)

        @php

            $notificationIcon = match ($notification->type) {

                'team' => '♧',

                'supervisor' => '♙',

                'project' => '✦',

                'stage' => '✓',

                'activity' => '▤',

                'file' => '▤',

                default => '●',

            };

        @endphp

        <div style="
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid #E3D8C5;
        ">

            {{-- أيقونة الإشعار --}}

            <div style="
                width: 44px;
                height: 44px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #E3D8C5;
                color: #4B5A3C;
                border-radius: 12px;
                font-size: 22px;
            ">

                {{ $notificationIcon }}

            </div>


            {{-- عنوان الإشعار وتاريخه --}}

            <div style="flex: 1; min-width: 0;">

                <h3 style="
                    font-size: 14px;
                    overflow-wrap: anywhere;
                    font-weight: {{ $notification->is_read ? '500' : '700' }};
                    color: #4B5A3C;
                    margin: 0 0 5px;
                ">

                    {{ $notification->title }}

                </h3>

                <time
                    datetime="{{ $notification->created_at->toIso8601String() }}"
                    style="font-size: 12px; color: #777;"
                >

                    {{ $notification->created_at->format('Y/m/d - H:i') }}

                </time>

            </div>


            {{-- علامة الإشعار غير المقروء --}}

            @if (!$notification->is_read)

                <span
                    title="إشعار غير مقروء"
                    aria-label="إشعار غير مقروء"
                    style="
                        width: 9px;
                        height: 9px;
                        background: #FF8F3A;
                        border-radius: 50%;
                        flex-shrink: 0;
                    "
                ></span>

            @endif

        </div>

    @empty

        <div class="notification-empty">

            <p>لا توجد إشعارات حالياً.</p>

            <span>
                ستظهر هنا القرارات والتحديثات والملاحظات
                المتعلقة بمشروعك.
            </span>

        </div>

    @endforelse


    {{-- الانتقال إلى صفحة الإشعارات --}}

    <div style="
        display: flex;
        justify-content: center;
        margin-top: 20px;
    ">

        <a href="{{ route('student.notifications') }}"
           class="team-action-btn">

            عرض جميع الإشعارات

            <span>←</span>

        </a>

    </div>

</section>

@endsection


