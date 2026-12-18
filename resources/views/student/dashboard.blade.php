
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
            مرحباً بك في
            <span>Capstone</span>
        </h1>

        <p>
            ابدأ رحلتك الأكاديمية معنا، ونظّم مشروع تخرجك
            من الفكرة الأولى وحتى الإنجاز النهائي.
        </p>

    </div>

    <a href="#start-journey" class="welcome-btn">
        اكتشف خطوات البداية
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
            <h3>لم يُنشأ بعد</h3>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>02</span>
        </div>

        <div>
            <p>فكرة المشروع</p>
            <h3>لم تُقدّم بعد</h3>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>03</span>
        </div>

        <div>
            <p>المشرف الأكاديمي</p>
            <h3>لم يُحدد بعد</h3>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="stat-icon">
            <span>04</span>
        </div>

        <div>
            <p>حالة المشروع</p>
            <h3>بانتظار البدء</h3>
        </div>

    </div>

</section>


<!-- =================================
     الأقسام الرئيسية
================================= -->

<section class="dashboard-sections">


    <!-- خطوات بداية المشروع -->

    <div class="dashboard-card journey-card" id="start-journey">

        <div class="section-heading">

            <div>
                <span class="section-subtitle">
                    رحلتك الأكاديمية
                </span>

                <h2>ابدأ رحلتك في إدارة مشروعك</h2>
            </div>

        </div>


        <div class="journey-steps">

            <div class="journey-step">

                <span class="step-number">01</span>

                <div>
                    <h3>تكوين الفريق</h3>

                    <p>
                        أنشئ فريقك أو انضم إلى فريق موجود.
                    </p>
                </div>

                <span class="step-status">الخطوة الأولى</span>

            </div>


            <div class="journey-step">

                <span class="step-number">02</span>

                <div>
                    <h3>تقديم فكرة المشروع</h3>

                    <p>
                        قدم فكرة مشروعك لمراجعتها وتوجيهها.
                    </p>
                </div>

            </div>


            <div class="journey-step">

                <span class="step-number">03</span>

                <div>
                    <h3>اختيار المشرف الأكاديمي</h3>

                    <p>
                        اختر المشرف المناسب وأرسل طلب الإشراف.
                    </p>
                </div>

            </div>


            <div class="journey-step">

                <span class="step-number">04</span>

                <div>
                    <h3>إعداد مقترح المشروع</h3>

                    <p>
                        جهّز مقترح مشروعك وابدأ إجراءات مراجعته.
                    </p>
                </div>

            </div>

        </div>

    </div>


    <!-- حالة الفريق والمشروع -->

    <div class="dashboard-side-sections">


        <div class="dashboard-card empty-card">

            <div class="section-heading">

                <h2>فريق العمل</h2>

            </div>

            <div class="empty-state">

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

                <span class="coming-soon">
                    واجهة إدارة الفريق قيد التصميم
                </span>

            </div>

        </div>


        <div class="dashboard-card empty-card">

            <div class="section-heading">

                <h2>مشروع التخرج</h2>

            </div>

            <div class="empty-state">

                <div class="empty-icon">✦</div>

                <h3>مساحة مشروعك</h3>

                <p>
                    ستظهر هنا بيانات مشروعك ومراحل تنفيذه
                    بعد إنشاء الفريق واعتماد الفكرة.
                </p>

            </div>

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

        <span class="notification-count">0</span>

    </div>


    <div class="notification-empty">

        <p>لا توجد إشعارات جديدة حالياً.</p>

        <span>
            ستظهر هنا التحديثات والقرارات والملاحظات المتعلقة بمشروعك.
        </span>

    </div>

</section>


@endsection
