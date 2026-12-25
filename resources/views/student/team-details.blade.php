@extends('layouts.dashboard')

@section('title', 'تفاصيل الفريق | Capstone')

@section('content')

@php

    $invitationStatuses = [
        'pending' => 'قيد الانتظار',
        'accepted' => 'مقبولة',
        'rejected' => 'مرفوضة',
    ];

    $teamStatus = $availableSlots === 0
        ? 'مكتمل العدد'
        : 'متاح لاستقبال أعضاء';

@endphp


<div class="team-details-page" id="student-team-details-backend">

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

            {{ $teamStatus }}

        </div>

    </section>


    <!-- رسائل النجاح -->

    @if (session('success'))

        <div class="team-instruction" role="status">

            <span>✓</span>

            {{ session('success') }}

        </div>

    @endif


    <!-- رسائل الأخطاء -->

    @if ($errors->any())

        <div class="team-instruction" role="alert">

            <div>

                <strong>يرجى مراجعة البيانات التالية:</strong>

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif


    <!-- بطاقة معلومات الفريق -->

    <section class="team-overview-card">

        <div class="team-overview-top">

            <div class="team-overview-icon">

                @if ($team->logo)

                    <img
                        src="{{ asset('storage/' . $team->logo) }}"
                        alt="شعار {{ $team->name }}"
                        style="
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                            border-radius: inherit;
                        ">

                @else

                    <span>♧</span>

                @endif

            </div>

            <span class="team-overview-label">
                معلومات الفريق
            </span>

        </div>


        <h2>{{ $team->name }}</h2>


        <p class="team-overview-description">

            {{ $team->leader->batch->department->name }}

            —

            {{ $team->leader->batch->name }}

        </p>


        <div class="team-overview-footer">

            <div class="team-overview-info">

                <span>عدد أعضاء الفريق</span>

                <strong>
                    {{ $members->count() }} من {{ $maxMembers }}
                </strong>

            </div>


            <div class="team-overview-info">

                <span>المقاعد المتاحة</span>

                <strong>{{ $availableSlots }}</strong>

            </div>


            <div class="team-overview-info">

                <span>تاريخ إنشاء الفريق</span>

                <strong>
                    {{ $team->created_at->format('Y/m/d') }}
                </strong>

            </div>

        </div>

    </section>


    <!-- تعديل بيانات الفريق - القائد فقط -->

    @if ($isLeader)

        <section class="team-management-card">

            <div class="team-management-icon">
                ✎
            </div>

            <div class="team-management-content">

                <h2>تعديل بيانات الفريق</h2>

                <p>
                    يمكنك تحديث اسم الفريق وشعاره.
                </p>

                <button
                    type="button"
                    class="team-action-btn"
                    id="open-team-edit-panel">

                    تعديل بيانات الفريق

                    <span>←</span>

                </button>

            </div>

        </section>


        <!-- نموذج التعديل -->

        <section
            class="team-form-panel"
            id="team-edit-panel"
            @if (!$errors->has('team_name') && !$errors->has('logo'))
                hidden
            @endif
        >

            <div class="team-form-heading">

                <div>

                    <span class="section-subtitle">
                        إدارة الفريق
                    </span>

                    <h2>تحديث بيانات الفريق</h2>

                </div>

                <button
                    type="button"
                    class="team-close-btn"
                    id="close-team-edit-panel"
                    aria-label="إغلاق">

                    ×

                </button>

            </div>


            <form
                id="update-team-form"
                action="{{ route('student.team.update') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                @method('PUT')


                <div class="team-form-group">

                    <label for="edit-team-name">
                        اسم الفريق
                    </label>

                    <input
                        type="text"
                        id="edit-team-name"
                        name="team_name"
                        value="{{ old('team_name', $team->name) }}"
                        maxlength="100"
                        required>

                    @error('team_name')

                        <p class="team-feedback">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                <div class="team-form-group">

                    <label for="edit-team-logo">

                        شعار الفريق الجديد

                        <span>(اختياري)</span>

                    </label>

                    <input
                        type="file"
                        id="edit-team-logo"
                        name="logo"
                        accept="image/jpeg,image/png,image/webp">

                    <small>
                        اترك الحقل فارغاً للاحتفاظ بالشعار الحالي.
                        الحجم الأقصى 2 ميجابايت.
                    </small>

                    @error('logo')

                        <p class="team-feedback">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                <div class="team-form-actions">

                    <button
                        type="submit"
                        class="team-submit-btn">

                        حفظ التعديلات

                    </button>

                    <button
                        type="button"
                        class="team-cancel-btn"
                        id="cancel-team-edit">

                        إلغاء

                    </button>

                </div>

            </form>

        </section>

    @endif


    <!-- إرسال دعوة انضمام - القائد فقط -->

    @if ($isLeader)

        <section class="team-invitation-card">

            <div class="invitation-text">

                <span class="section-subtitle">
                    إدارة الدعوات
                </span>

                <h2>دعوة طالب للانضمام</h2>

                <p>
                    أدخل الرقم الجامعي للطالب الذي ترغب
                    في دعوته للانضمام إلى فريقك.
                </p>

            </div>


            @if ($availableSlots > 0)

                <form
                    id="invite-student-form"
                    action="{{ route('student.team.invitations.store') }}"
                    method="POST">

                    @csrf


                    <div class="team-form-group">

                        <label for="invite-student-number">
                            الرقم الجامعي
                        </label>

                        <input
                            type="text"
                            id="invite-student-number"
                            name="student_number"
                            value="{{ old('student_number') }}"
                            placeholder="أدخل الرقم الجامعي للطالب"
                            maxlength="255"
                            required>

                        @error('student_number')

                            <p class="team-feedback">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    <div class="team-instruction">

                        <span>ⓘ</span>

                        يجب أن يكون الطالب من الدفعة نفسها،
                        وألا ينتمي إلى فريق آخر.

                    </div>


                    <div class="team-form-actions">

                        <button
                            type="submit"
                            class="team-submit-btn">

                            إرسال الدعوة

                        </button>

                    </div>

                </form>

            @else

                <div class="team-instruction">

                    <span>ⓘ</span>

                    وصل الفريق إلى الحد الأقصى للأعضاء.

                </div>

            @endif

        </section>

    @endif


    <!-- أعضاء الفريق -->

    <section class="team-members-section">

        <div class="team-members-heading">

            <div>

                <span class="section-subtitle">
                    فريق العمل
                </span>

                <h2>أعضاء الفريق</h2>

                <p>
                    تعرف على زملائك المشاركين في الفريق.
                </p>

            </div>

            <span class="members-count">

                {{ $members->count() }} من {{ $maxMembers }}

            </span>

        </div>


        <div class="team-members-grid">

            @foreach ($members->sortByDesc(
                fn ($member) => (int) $member->id === (int) $team->leader_id
            ) as $member)

                @php

                    $memberIsLeader =
                        (int) $member->id === (int) $team->leader_id;

                    $memberName = $member->user->name;

                @endphp


                <article class="team-member-card">

                    <div class="member-avatar
                        {{ $memberIsLeader ? 'member-avatar-leader' : '' }}">

                        {{ mb_substr($memberName, 0, 1) }}

                    </div>


                    <div class="member-information">

                        <h3>{{ $memberName }}</h3>

                        <span class="member-role">

                            {{ $member->student_number }}

                        </span>

                        @if ((int) $member->id === (int) $student->id)

                            <small>أنت</small>

                        @endif

                    </div>


                    @if ($memberIsLeader)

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


    <!-- الدعوات المرسلة - القائد فقط -->

    @if ($isLeader)

        <section class="team-members-section">

            <div class="team-members-heading">

                <div>

                    <span class="section-subtitle">
                        متابعة الدعوات
                    </span>

                    <h2>الدعوات المرسلة</h2>

                    <p>
                        تابع حالة دعوات الانضمام التي أرسلتها.
                    </p>

                </div>

                <span class="members-count">

                    {{ $invitations->count() }} دعوة

                </span>

            </div>


            <div class="team-members-grid">

                @forelse ($invitations as $invitation)

                    <article class="team-member-card">

                        <div class="member-avatar">

                            {{ mb_substr(
                                $invitation->student->user->name,
                                0,
                                1
                            ) }}

                        </div>


                        <div class="member-information">

                            <h3>
                                {{ $invitation->student->user->name }}
                            </h3>

                            <span class="member-role">

                                {{ $invitation->student->student_number }}

                            </span>

                            <small>

                                تاريخ الإرسال:

                                {{ $invitation->created_at->format('Y/m/d') }}

                            </small>

                            @if ($invitation->responded_at)

                                <small>

                                    تاريخ الرد:

                                    {{ $invitation->responded_at->format('Y/m/d') }}

                                </small>

                            @endif

                        </div>


                        <span
                            class="member-badge"
                            data-invitation-status="{{ $invitation->status }}">

                            {{ $invitationStatuses[$invitation->status]
                                ?? $invitation->status }}

                        </span>

                    </article>

                @empty

                    <div class="team-instruction">

                        <span>ⓘ</span>

                        لم يتم إرسال أي دعوات حتى الآن.

                    </div>

                @endforelse

            </div>

        </section>

    @endif


    <!-- إدارة العضوية -->

    <section class="team-management-card">

        <div class="team-management-icon">
            ✦
        </div>

        <div class="team-management-content">

            <h2>إدارة عضوية الفريق</h2>

            <p>
                يمكنك متابعة شؤون عضوية الفريق
                وفق الإجراءات الأكاديمية المعتمدة.
            </p>

            <span class="management-note">

                ستتاح إجراءات تغيير العضوية بعد استكمال
                قواعد إدارة الفريق والمشروع.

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