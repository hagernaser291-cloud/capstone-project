
@extends('layouts.dashboard')

@section('title', 'تفاصيل الفريق | Capstone')

@section('content')

@php

    // بيانات تجريبية لتصميم الواجهة فقط

    $team = [
        'name' => 'فريق مشروع التخرج',
        'code' => 'CAP-DEMO-2026',
        'status' => 'قيد العمل',
        'description' => 'فريق أكاديمي للعمل على مشروع التخرج.',
    ];

    $members = [
        [
            'name' => 'اسم الطالب الأول',
            'initial' => 'ط',
            'role' => 'قائد الفريق',
            'leader' => true,
        ],
        [
            'name' => 'اسم الطالب الثاني',
            'initial' => 'ط',
            'role' => 'عضو',
            'leader' => false,
        ],
        [
            'name' => 'اسم الطالب الثالث',
            'initial' => 'ط',
            'role' => 'عضو',
            'leader' => false,
        ],
    ];

@endphp


<div class="team-details-page">

    <!-- عنوان الصفحة -->

    <section class="team-details-heading">

        <div>
            <span class="section-subtitle">إدارة الفريق</span>

            <h1>فريقي الأكاديمي</h1>

            <p>
                هنا يمكنك الاطلاع على تفاصيل فريقك
                ومتابعة أعضائه وإدارة شؤون العضوية.
            </p>
        </div>

        <div class="team-details-status">
            <span></span>
            {{ $team['status'] }}
        </div>

    </section>


    <!-- بطاقة معلومات الفريق -->

    <section class="team-overview-card">

        <div class="team-overview-top">

            <div class="team-overview-icon">
                <span>♧</span>
            </div>

            <span class="team-overview-label">
                معلومات الفريق
            </span>

        </div>


        <h2>{{ $team['name'] }}</h2>

        <p class="team-overview-description">
            {{ $team['description'] }}
        </p>


        <div class="team-overview-footer">

            <div class="team-overview-info">

                <span>عدد أعضاء الفريق</span>

                <strong>{{ count($members) }} أعضاء</strong>

            </div>

            <div class="team-overview-info">

                <span>حالة الفريق</span>

                <strong>{{ $team['status'] }}</strong>

            </div>

        </div>

    </section>


    <!-- رمز الدعوة -->

    <section class="team-invitation-card">

        <div class="invitation-text">

            <span class="section-subtitle">
                مشاركة الفريق
            </span>

            <h2>رمز دعوة الفريق</h2>

            <p>
                شارك هذا الرمز مع زملائك حتى يتمكنوا
                من تقديم طلب الانضمام إلى فريقك.
            </p>

        </div>


        <div class="invitation-code-box">

            <span id="team-invitation-code">
                {{ $team['code'] }}
            </span>

            <button
                type="button"
                id="copy-team-code"
                class="copy-code-btn">

                <span>نسخ الرمز</span>

                <span>▣</span>

            </button>

        </div>
<p
    id="team-create-feedback"
    class="team-feedback"
    aria-live="polite"
    hidden>
</p>

<a href="{{ route('student.team-details') }}"
   id="team-preview-link"
   class="team-preview-link"
   hidden>

    معاينة صفحة الفريق بعد الإنشاء ←

</a>
    </section>


    <!-- عنوان أعضاء الفريق -->

    <section class="team-members-section">

        <div class="team-members-heading">

            <div>
                <span class="section-subtitle">
                    فريق العمل
                </span>

                <h2>أعضاء الفريق</h2>

                <p>
                    تعرف على زملائك المشاركين في المشروع.
                </p>
            </div>

            <span class="members-count">
                {{ count($members) }} أعضاء
            </span>

        </div>


        <!-- قائمة الأعضاء -->

        <div class="team-members-grid">

            @foreach ($members as $member)

                <article class="team-member-card">

                    <div class="member-avatar
                        {{ $member['leader'] ? 'member-avatar-leader' : '' }}">

                        {{ $member['initial'] }}

                    </div>


                    <div class="member-information">

                        <h3>{{ $member['name'] }}</h3>

                        <span class="member-role">
                            {{ $member['role'] }}
                        </span>

                    </div>


                    @if ($member['leader'])

                        <span class="leader-badge">
                            قائد الفريق
                        </span>

                    @else

                        <span class="member-badge">
                            عضو
                        </span>

                    @endif

                </article>

            @endforeach

        </div>

    </section>


    <!-- إدارة العضوية -->

    <section class="team-management-card">

        <div class="team-management-icon">
            ✦
        </div>

        <div class="team-management-content">

            <h2>إدارة عضوية الفريق</h2>

            <p>
                يمكنك متابعة شؤون عضوية الفريق
                وطلبات التغيير وفق الإجراءات الأكاديمية المعتمدة.
            </p>

            <span class="management-note">
                ستظهر إجراءات إدارة العضوية حسب صلاحياتك
                وحالة طلبات الفريق.
            </span>

        </div>

    </section>


    <!-- تنبيه أسفل الصفحة -->

    <div class="team-details-note">

        <span>ⓘ</span>

        يتم عرض معلومات الفريق وأعضائه هنا
        لتسهيل متابعة العمل والتعاون بين أعضائه.

    </div>

</div>

@endsection
