
@extends('layouts.dashboard')

@section('title', 'مراحل المشروع | Capstone')

@section('content')

@php
    $pageLabels = [
        'no_team' => 'لم يتم إنشاء فريق',
        'no_project' => 'لم يتم تقديم المشروع',
        'pending_supervision' => 'بانتظار موافقة المشرف',
        'pending_approval' => 'بانتظار اعتماد المنسق',
        'rejected' => 'المشروع مرفوض',
        'not_approved' => 'المشروع غير معتمد',
        'stages_not_initialized' => 'بانتظار تهيئة المراحل',
        'in_progress' => 'المشروع قيد التنفيذ',
        'completed' => 'اكتملت مراحل المشروع',
    ];

    $activityLabels = [
        'not_started' => 'لم يبدأ',
        'in_progress' => 'قيد التنفيذ',
        'pending_review' => 'بانتظار المراجعة',
        'revision_required' => 'تعديلات مطلوبة',
        'approved' => 'معتمد',
    ];

    $eligibleMembers = $members->filter(
        fn ($member) => $member->user?->is_active
            && $member->user?->role === 'student'
    );
@endphp

<div class="stages-page" id="student-stages-backend">

    {{-- عنوان الصفحة --}}

    <section class="idea-heading">

        <div>
            <span class="section-subtitle">
                رحلة تنفيذ المشروع
            </span>

            <h1>مراحل مشروع التخرج</h1>

            <p>
                تابع تقدم مشروعك ونظم مهام فريقك
                خطوة بخطوة حتى الإنجاز النهائي.
            </p>
        </div>

        <span class="proposal-status">
            {{ $pageLabels[$pageState] ?? 'غير محدد' }}
        </span>

    </section>


    {{-- رسائل النظام --}}

    @if (session('success'))

        <section class="stage-guidance-card" role="status">
            <div>
                <h3>تمت العملية بنجاح</h3>
                <p>{{ session('success') }}</p>
            </div>
        </section>

    @endif

    @if ($errors->any())

        <section class="stage-guidance-card" role="alert">
            <div>
                <h3>تعذر تنفيذ العملية</h3>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

    @endif


    {{-- الحالات التي تسبق اعتماد المشروع --}}

    @if (!$isApproved || $stages->isEmpty())

        <section class="stage-guidance-card">

            <span class="stage-guidance-icon">ⓘ</span>

            <div>

                <h3>{{ $pageLabels[$pageState] }}</h3>

                @switch($pageState)

                    @case('no_team')

                        <p>
                            يجب إنشاء فريق أو الانضمام إلى فريق
                            قبل البدء بتنفيذ المشروع.
                        </p>

                        <a href="{{ route('student.team') }}">
                            الانتقال إلى إدارة الفريق
                        </a>

                        @break

                    @case('no_project')

                        <p>
                            يجب تقديم فكرة المشروع وإرسال طلب
                            الإشراف الأكاديمي أولاً.
                        </p>

                        <a href="{{ route('student.supervisors') }}">
                            الانتقال إلى طلب الإشراف
                        </a>

                        @break

                    @case('pending_supervision')

                        <p>
                            سيتم إتاحة المراحل بعد موافقة المشرف
                            واعتماد المشروع من المنسق الأكاديمي.
                        </p>

                        @break

                    @case('pending_approval')

                        <p>
                            تمت الموافقة على طلب الإشراف.
                            يرجى انتظار اعتماد المنسق للمشروع.
                        </p>

                        @break

                    @case('rejected')

                        <p>
                            يرجى الرجوع إلى المنسق الأكاديمي
                            لمعرفة الإجراءات التالية.
                        </p>

                        @break

                    @case('stages_not_initialized')

                        <p>
                            تم اعتماد المشروع، ولكن لم تتم
                            تهيئة مراحل التنفيذ بعد.
                        </p>

                        @break

                    @default

                        <p>
                            يجب استكمال إجراءات الإشراف
                            واعتماد المشروع أولاً.
                        </p>

                        <a href="{{ route('student.supervisors') }}">
                            متابعة طلب الإشراف
                        </a>

                @endswitch

            </div>

        </section>

    @else

        {{-- ملخص المشروع ونسبة الإنجاز --}}

        <section class="stages-overview-card">

            <div class="stages-overview-content">

                <span>رحلة إنجاز مشروعك</span>

                <h2>{{ $project->title }}</h2>

                <p>
                    المشرف الأكاديمي:
                    {{ $project->supervisor?->user?->name ?? 'غير محدد' }}
                </p>

                <p>
                    الفريق: {{ $team->name }}
                </p>

            </div>

            <div class="stages-overview-progress">

                <strong>{{ $progress }}%</strong>

                <span>نسبة الإنجاز الكلية</span>

                <div class="stages-overview-track">

                    <span style="width: {{ $progress }}%">
                    </span>

                </div>

            </div>

        </section>


        {{-- إحصائيات المراحل --}}

        <section class="stage-summary-grid">

            <article class="stage-summary-card">

                <span class="stage-summary-icon">✓</span>

                <div>
                    <strong>{{ $completedStages }}</strong>
                    <span>مراحل مكتملة</span>
                </div>

            </article>

            <article class="stage-summary-card">

                <span class="stage-summary-icon">◷</span>

                <div>
                    <strong>{{ $activeStages }}</strong>
                    <span>مراحل قيد التنفيذ</span>
                </div>

            </article>

            <article class="stage-summary-card">

                <span class="stage-summary-icon">○</span>

                <div>
                    <strong>{{ $upcomingStages }}</strong>
                    <span>مراحل لم تبدأ</span>
                </div>

            </article>

        </section>


        {{-- المرحلة الحالية --}}

        <section class="stage-next-card">

            <div class="stage-next-icon">↗</div>

            <div>

                <span>خطوتك القادمة</span>

                @if ($currentStage)

                    <h3>{{ $currentStage->name }}</h3>

                    <p>
                        استكمل الأنشطة المطلوبة واعتمادها
                        قبل الانتقال إلى المرحلة التالية.
                    </p>

                @elseif ($pageState === 'completed')

                    <h3>اكتملت جميع مراحل المشروع</h3>

                    <p>
                        تم إكمال جميع مراحل التنفيذ المعتمدة.
                    </p>

                @else

                    <h3>لا توجد مرحلة نشطة حالياً</h3>

                    <p>يرجى مراجعة المشرف الأكاديمي.</p>

                @endif

            </div>

        </section>


        {{-- قائمة المراحل --}}

        <section class="stages-list-section">

            <div class="section-heading">

                <div>

                    <span class="section-subtitle">
                        خطة العمل الأكاديمية
                    </span>

                    <h2>مراحل تنفيذ المشروع</h2>

                </div>

                <span class="members-count">
                    {{ $stages->count() }} مراحل
                </span>

            </div>

            <div class="stages-grid">

                @foreach ($stages as $stage)

                    @php
                        $doneCount =
                            $stage->approved_activities_count;

                        $totalTasks =
                            $stage->activities_count;

                        $percentage =
                            $stage->status === 'completed'
                                ? 100
                                : ($totalTasks > 0
                                    ? (int) round(
                                        ($doneCount / $totalTasks) * 100
                                    )
                                    : 0);

                        $state = match ($stage->status) {
                            'completed' => 'completed',
                            'in_progress' => 'active',
                            default => 'upcoming',
                        };

                        $stageStatus = match ($stage->status) {
                            'completed' => 'مكتملة',
                            'in_progress' => 'قيد التنفيذ',
                            default => 'لم تبدأ',
                        };

                        $canManage = $isLeader
                            && $stage->status === 'in_progress';
                    @endphp

                    <article class="stage-card"
                             data-state="{{ $state }}">

                        <div class="stage-card-header">

                            <div class="stage-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <span class="stage-status"
                                  data-state="{{ $state }}">

                                {{ $stageStatus }}

                            </span>

                        </div>


                        <div class="stage-card-information">

                            <h3>{{ $stage->name }}</h3>

                            <p>{{ $stage->description }}</p>

                        </div>


                        <div class="stage-progress-information">

                            <span>تقدم أنشطة المرحلة</span>

                            <strong>{{ $percentage }}%</strong>

                        </div>

                        <div class="stage-progress-track">

                            <span style="width: {{ $percentage }}%">
                            </span>

                        </div>


                        <div class="stage-goal">

                            <strong>تاريخ البدء</strong>

                            <p>
                                {{ $stage->start_date?->format('Y/m/d') ?? 'لم تبدأ بعد' }}
                            </p>

                        </div>


                        <div class="stage-tasks-heading">

                            <h4>أنشطة المرحلة</h4>

                            <span>
                                {{ $doneCount }}/{{ $totalTasks }}
                            </span>

                        </div>


                        {{-- الأنشطة الفعلية --}}

                        <div class="stage-task-list">

                            @forelse ($stage->activities as $activity)

                                @php
                                    $isAssigned =
                                        $activity->student_id === $student->id;

                                    $isActiveStage =
                                        $stage->status === 'in_progress';

                                    $canEdit = $canManage
                                        && in_array(
                                            $activity->status,
                                            ['not_started', 'in_progress'],
                                            true
                                        );
                                @endphp

                                <div class="stage-goal">

                                    <strong>
                                        {{ $activity->name }}
                                    </strong>

                                    <p>
                                        {{ $activity->description }}
                                    </p>

                                    <p>
                                        المسؤول:
                                        {{ $activity->student?->user?->name ?? 'غير مسند' }}
                                    </p>

                                    <p>
                                        الحالة:
                                        {{ $activityLabels[$activity->status] ?? $activity->status }}
                                    </p>

                                    <p>
                                        الملفات:
                                        {{ $activity->files_count }}
                                    </p>


                                    {{-- تعديل النشاط --}}

                                    @if ($canEdit)

                                        <details>

                                            <summary>
                                                تعديل النشاط
                                            </summary>

                                            <form
                                                method="POST"
                                                action="{{ route('student.activities.update', $activity) }}">

                                                @csrf
                                                @method('PUT')

                                                <div class="form-group">

                                                    <label for="activity-name-{{ $activity->id }}">
                                                        اسم النشاط
                                                    </label>

                                                    <input
                                                        id="activity-name-{{ $activity->id }}"
                                                        type="text"
                                                        name="name"
                                                        value="{{ $activity->name }}"
                                                        maxlength="150"
                                                        required>

                                                </div>

                                                <div class="form-group">

                                                    <label for="activity-description-{{ $activity->id }}">
                                                        وصف النشاط
                                                    </label>

                                                    <textarea
                                                        id="activity-description-{{ $activity->id }}"
                                                        name="description"
                                                        maxlength="3000"
                                                        required>{{ $activity->description }}</textarea>

                                                </div>

                                                @if ($activity->status === 'not_started')

                                                    <div class="form-group">

                                                        <label for="activity-student-{{ $activity->id }}">
                                                            الطالب المسؤول
                                                        </label>

                                                        <select
                                                            id="activity-student-{{ $activity->id }}"
                                                            name="student_id">

                                                            <option value="">
                                                                غير مسند
                                                            </option>

                                                            @foreach ($eligibleMembers as $member)

                                                                <option
                                                                    value="{{ $member->id }}"
                                                                    @selected($activity->student_id === $member->id)>

                                                                    {{ $member->user->name }}

                                                                </option>

                                                            @endforeach

                                                        </select>

                                                    </div>

                                                @else

                                                    <input
                                                        type="hidden"
                                                        name="student_id"
                                                        value="{{ $activity->student_id }}">

                                                @endif

                                                <button type="submit">
                                                    حفظ التعديلات
                                                </button>

                                            </form>

                                        </details>

                                    @endif


                                    {{-- بدء تنفيذ النشاط --}}

                                    @if (
                                        $isAssigned
                                        && $isActiveStage
                                        && in_array(
                                            $activity->status,
                                            ['not_started', 'revision_required'],
                                            true
                                        )
                                    )

                                        <form
                                            method="POST"
                                            action="{{ route('student.activities.start', $activity) }}">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit">

                                                {{ $activity->status === 'revision_required'
                                                    ? 'بدء تنفيذ التعديلات'
                                                    : 'بدء النشاط' }}

                                            </button>

                                        </form>

                                    @endif


                                    {{-- إرسال النشاط للمراجعة --}}

                                    @if (
                                        $isAssigned
                                        && $isActiveStage
                                        && $activity->status === 'in_progress'
                                    )

                                        <form
                                            method="POST"
                                            action="{{ route('student.activities.submit', $activity) }}"
                                            data-confirm="هل أنت متأكد من إرسال النشاط للمشرف للمراجعة؟">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit">
                                                إرسال للمراجعة
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            @empty

                                <p>
                                    لا توجد أنشطة مسجلة لهذه المرحلة.
                                </p>

                            @endforelse

                        </div>


                        {{-- إنشاء نشاط بواسطة قائد الفريق --}}

                        @if ($canManage)

                            <div class="stage-goal">

                                <details>

                                    <summary>
                                        + إضافة نشاط جديد
                                    </summary>

                                    <form
                                        method="POST"
                                        action="{{ route('student.stages.activities.store', $stage) }}">

                                        @csrf

                                        <div class="form-group">

                                            <label for="new-name-{{ $stage->id }}">
                                                اسم النشاط
                                            </label>

                                            <input
                                                id="new-name-{{ $stage->id }}"
                                                type="text"
                                                name="name"
                                                maxlength="150"
                                                required>

                                        </div>

                                        <div class="form-group">

                                            <label for="new-description-{{ $stage->id }}">
                                                وصف النشاط
                                            </label>

                                            <textarea
                                                id="new-description-{{ $stage->id }}"
                                                name="description"
                                                maxlength="3000"
                                                required></textarea>

                                        </div>

                                        <div class="form-group">

                                            <label for="new-student-{{ $stage->id }}">
                                                الطالب المسؤول
                                            </label>

                                            <select
                                                id="new-student-{{ $stage->id }}"
                                                name="student_id">

                                                <option value="">
                                                    غير مسند
                                                </option>

                                                @foreach ($eligibleMembers as $member)

                                                    <option value="{{ $member->id }}">

                                                        {{ $member->user->name }}

                                                    </option>

                                                @endforeach

                                            </select>

                                        </div>

                                        <button type="submit">
                                            إنشاء النشاط
                                        </button>

                                    </form>

                                </details>

                            </div>

                        @endif


                        <div class="stage-card-footer">

                            <span>حالة المرحلة</span>

                            <span>{{ $stageStatus }}</span>

                        </div>

                    </article>

                @endforeach

            </div>

        </section>


        {{-- التوجيهات --}}

        <section class="stage-guidance-card">

            <span class="stage-guidance-icon">ⓘ</span>

            <div>

                <h3>تذكير لفريق المشروع</h3>

                <p>
                    يتولى قائد الفريق إنشاء الأنشطة وتوزيعها،
                    ويتولى الطلاب تنفيذ الأنشطة المسندة إليهم،
                    بينما يتولى المشرف مراجعتها واعتمادها.
                    ولا يتم الانتقال إلى المرحلة التالية
                    إلا بعد إكمال المرحلة الحالية رسمياً.
                </p>

            </div>

        </section>

    @endif

</div>

@endsection
