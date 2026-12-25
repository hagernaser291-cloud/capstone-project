@extends('layouts.dashboard')

@section('title', 'فريقي | Capstone')

@section('content')

<div class="team-page" id="student-team-backend">

    <!-- مقدمة الصفحة -->
    <section class="team-page-heading">

        <div>
            <span class="section-subtitle">إدارة الفريق</span>

            <h1>فريقك يبدأ من هنا</h1>

            <p>
                كوّن فريقك الأكاديمي أو انضم إلى فريق موجود،
                وابدأ رحلتك في العمل على مشروع التخرج.
            </p>
        </div>

        <div class="team-status-badge">
            <span></span>
            لم تنضم إلى فريق بعد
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


    <!-- خيارات إدارة الفريق -->
    <section class="team-choice-grid">

        <!-- إنشاء فريق -->
        <article class="team-choice-card">

            <div class="team-choice-top">

                <span class="team-choice-number">01</span>

                <div class="team-choice-icon">
                    <span>+</span>
                </div>

            </div>

            <h2>إنشاء فريق جديد</h2>

            <p>
                هل لديك مجموعة من الزملاء وترغبون في العمل معاً؟
                أنشئ فريقاً جديداً وابدأ بتنظيم مشروع تخرجكم.
            </p>

            <button
                type="button"
                class="team-action-btn"
                data-team-panel="create">

                إنشاء فريق جديد

                <span>←</span>

            </button>

        </article>


        <!-- الانضمام إلى فريق -->
        <article class="team-choice-card">

            <div class="team-choice-top">

                <span class="team-choice-number">02</span>

                <div class="team-choice-icon team-choice-icon--olive">
                    <span>↗</span>
                </div>

            </div>

            <h2>الانضمام إلى فريق</h2>

            <p>
                اطلع على دعوات الانضمام الواردة من قادة الفرق،
                واختر الفريق الذي ترغب في الانضمام إليه.
            </p>

            <button
                type="button"
                class="team-action-btn team-action-btn--olive"
                data-team-panel="join">

                الدعوات الواردة ({{ $invitations->count() }})

                <span>←</span>

            </button>

        </article>

    </section>


    <!-- نموذج إنشاء الفريق -->
    <section
        class="team-form-panel"
        id="team-create-panel"
        @if (!$errors->has('team_name') && !$errors->has('logo'))
            hidden
        @endif
    >

        <div class="team-form-heading">

            <div>

                <span class="section-subtitle">
                    فريق جديد
                </span>

                <h2>إنشاء فريقك الأكاديمي</h2>

                <p>
                    أدخل المعلومات الأساسية لفريقك للبدء.
                </p>

            </div>

            <button
                type="button"
                class="team-close-btn"
                data-close-panel
                aria-label="إغلاق">

                ×

            </button>

        </div>


        <form
            id="create-team-form"
            action="{{ route('student.team.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf


            <!-- اسم الفريق -->
            <div class="team-form-group">

                <label for="team-name">
                    اسم الفريق
                </label>

                <input
                    type="text"
                    id="team-name"
                    name="team_name"
                    value="{{ old('team_name') }}"
                    placeholder="أدخل اسم الفريق"
                    maxlength="100"
                    required>

                @error('team_name')

                    <p class="team-feedback">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- شعار الفريق -->
            <div class="team-form-group">

                <label for="team-logo">

                    شعار الفريق

                    <span>(اختياري)</span>

                </label>

                <input
                    type="file"
                    id="team-logo"
                    name="logo"
                    accept="image/jpeg,image/png,image/webp">

                <small>
                    الصيغ المسموحة: JPG وPNG وWEBP.
                    الحجم الأقصى: 2 ميجابايت.
                </small>

                @error('logo')

                    <p class="team-feedback">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <div class="team-instruction">

                <span>ⓘ</span>

                ستصبح قائد الفريق تلقائياً عند إنشائه،
                ويمكنك دعوة زملائك من الدفعة نفسها.

            </div>


            <div class="team-form-actions">

                <button
                    type="submit"
                    class="team-submit-btn">

                    إنشاء الفريق

                </button>

                <button
                    type="button"
                    class="team-cancel-btn"
                    data-close-panel>

                    إلغاء

                </button>

            </div>

        </form>

    </section>


    <!-- الدعوات الواردة -->
    <section
        class="team-form-panel"
        id="team-join-panel"
        @if ($invitations->isEmpty())
            hidden
        @endif
    >

        <div class="team-form-heading">

            <div>

                <span class="section-subtitle">
                    الانضمام إلى فريق
                </span>

                <h2>دعوات الانضمام الواردة</h2>

                <p>
                    يمكنك قبول الدعوة أو رفضها حسب رغبتك.
                </p>

            </div>

            <button
                type="button"
                class="team-close-btn"
                data-close-panel
                aria-label="إغلاق">

                ×

            </button>

        </div>


        @forelse ($invitations as $invitation)

            <article class="team-choice-card">

                <div class="team-choice-top">

                    <span class="team-status-badge">
                        دعوة معلقة
                    </span>

                </div>

                <h2>{{ $invitation->team->name }}</h2>

                <p>
                    قائد الفريق:
                    {{ $invitation->team->leader->user->name }}
                </p>

                <p>
                    عدد الأعضاء:
                    {{ $invitation->team->members->count() }}
                    من
                    {{ \App\Services\TeamService::MAX_MEMBERS }}
                </p>

                <p>
                    تاريخ الدعوة:
                    {{ $invitation->created_at->format('Y/m/d') }}
                </p>


                <div class="team-form-actions">

                    <!-- قبول الدعوة -->
                    <form
                        action="{{ route(
                            'student.team.invitations.accept',
                            $invitation
                        ) }}"
                        method="POST"
                        data-confirm="هل تريد الانضمام إلى هذا الفريق؟">

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="team-submit-btn">

                            قبول الدعوة

                        </button>

                    </form>


                    <!-- رفض الدعوة -->
                    <form
                        action="{{ route(
                            'student.team.invitations.reject',
                            $invitation
                        ) }}"
                        method="POST"
                        data-confirm="هل تريد رفض دعوة الانضمام؟">

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="team-cancel-btn">

                            رفض الدعوة

                        </button>

                    </form>

                </div>

            </article>

        @empty

            <div class="team-instruction">

                <span>ⓘ</span>

                لا توجد دعوات انضمام معلقة حالياً.

            </div>

        @endforelse

    </section>


    <!-- ملاحظة إرشادية -->
    <section class="team-help-card">

        <div class="team-help-icon">✦</div>

        <div>

            <h3>ابدأ رحلتك مع فريقك</h3>

            <p>
                بعد تكوين الفريق أو الانضمام إليه،
                ستتمكن من متابعة بيانات أعضائه وتنظيم العمل
                المشترك وإدارة مشروع التخرج.
            </p>

        </div>

    </section>

</div>

@endsection