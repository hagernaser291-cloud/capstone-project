
@extends('layouts.dashboard')

@section('title', 'طلب الإشراف | Capstone')

@section('content')

@php

    $latestRequest = $supervisionRequests->first();

    $requestStatusLabels = [
        'pending' => 'بانتظار رد المشرف',
        'accepted' => 'تم قبول الطلب',
        'rejected' => 'تم رفض الطلب',
    ];

    $requestStatusMessages = [
        'pending' => 'تم إرسال طلب الإشراف. يرجى انتظار رد المشرف الأكاديمي.',
        'accepted' => 'وافق المشرف على طلب الإشراف وتم ربطه بالمشروع.',
        'rejected' => 'تم رفض طلب الإشراف. يمكن لقائد الفريق اختيار مشرف آخر إذا كانت حالة المشروع تسمح بذلك.',
    ];

    $requestState = $latestRequest?->status ?? 'idle';
    $projectStatusLabels = [
        'pending_idea_review' => 'جاهز لإرسال طلب الإشراف',
        'idea_revision_required' => 'يحتاج تعديل',
        'ready_for_supervision' => 'يمكن إعادة الإرسال',
        'pending_supervision' => 'بانتظار رد المشرف',
        'pending_idea_approval' => 'بانتظار اعتماد المنسق',
        'idea_approved' => 'معتمد رسمياً',
        'idea_rejected' => 'لم يعتمد المنسق الفكرة',
    ];

@endphp


<div class="supervisors-page"
     id="student-supervision-unified">

    <section class="supervisors-heading">
        <div>
            <span class="section-subtitle">الإشراف الأكاديمي</span>
            <h1>طلب الإشراف الأكاديمي</h1>
            <p>أرسل فكرة مشروعك إلى المشرف، ثم تابع الاعتماد الرسمي من المنسق.</p>
        </div>
        @if($canSendRequest)
            <div class="supervisors-available"><span></span>{{ $supervisors->count() }} مشرفين متاحين</div>
        @endif
    </section>
    <!-- رسائل النجاح -->

    @if(session('success'))

        <section class="supervisor-info" role="status">

            <div class="supervisor-info-icon">✓</div>

            <div>

                <h3>تمت العملية بنجاح</h3>

                <p>{{ session('success') }}</p>

            </div>

        </section>

    @endif


    <!-- رسائل الأخطاء -->

    @if($errors->any())

        <section class="supervisor-info" role="alert">

            <div class="supervisor-info-icon">!</div>

            <div>

                <h3>تعذر تنفيذ العملية</h3>

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        </section>

    @endif



    @if(!$team)
        <section class="supervisor-info">
            <div class="supervisor-info-icon">ⓘ</div>
            <div><h3>لا يوجد فريق</h3><p>يجب الانضمام إلى فريق أولاً.</p>
            <a class="supervisor-back-link" href="{{ route('student.team') }}">إدارة الفريق</a></div>
        </section>
    @else
        @if($project)
            <section class="idea-form-card">
                <div class="idea-card-heading"><h2>فكرة المشروع الحالية</h2></div>
                <div class="idea-form-group"><label>عنوان المشروع</label><input value="{{ $project->title }}" readonly></div>
                <div class="idea-form-group"><label>وصف المشروع</label><textarea rows="6" readonly>{{ $project->description }}</textarea></div>
                <p>الفريق: {{ $team->name }}</p>
                <p>المنسق: {{ $project->coordinator?->user?->name ?? 'غير محدد' }}</p>
                <p>المشرف: {{ $project->supervisor?->user?->name ?? 'لم يعين بعد' }}</p>
                <p>حالة المشروع: {{ $projectStatusLabels[$project->status] ?? 'قيد المتابعة' }}</p>
                @if($project->status === 'idea_approved')
                    <a class="idea-submit-btn" href="{{ route('student.stages') }}">الانتقال إلى مراحل المشروع</a>
                @endif
            </section>
        @endif
        @if(!$isLeader)
            <section class="supervisor-info"><div class="supervisor-info-icon">ⓘ</div><div><h3>متابعة طلب الإشراف</h3><p>إرسال الطلب من صلاحيات قائد الفريق فقط.</p></div></section>
        @elseif($canSendRequest)
            <details class="idea-form-card" @if($errors->any()) open @endif>
                <summary class="idea-submit-btn" style="cursor:pointer">{{ $project ? 'إرسال طلب إشراف' : 'طلب إشراف جديد' }}</summary>
                <form id="unified-supervision-form" action="{{ route('student.supervisors.request') }}" method="POST" style="margin-top:20px">
                    @csrf
                    <div class="idea-card-heading"><h2>بيانات فكرة المشروع</h2></div>
                    <!-- عنوان المشروع -->

                    <div class="idea-form-group">

                        <label for="idea-title">

                            عنوان المشروع المقترح

                            <span>*</span>

                        </label>

                        <input
                            type="text"
                            id="idea-title"
                            name="title"
                            value="{{ old('title', $project?->title) }}"
                            placeholder="أدخل عنوان مشروع التخرج"
                            maxlength="200"
                            required>

                        @error('title')

                            <small style="color: #b91c1c;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    <!-- مشكلة المشروع -->

                    <div class="idea-form-group">

                        <label for="idea-problem">

                            المشكلة التي يعالجها المشروع

                            <span>*</span>

                        </label>

                        <textarea
                            id="idea-problem"
                            name="problem"
                            rows="5"
                            maxlength="2500"
                            placeholder="وضّح المشكلة التي يسعى مشروعك إلى معالجتها..."
                            required>{{ old('problem', $previousProblem) }}</textarea>

                        @error('problem')

                            <small style="color: #b91c1c;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    <!-- الفكرة والحل المقترح -->

                    <div class="idea-form-group">

                        <label for="idea-solution">

                            الفكرة والحل المقترح

                            <span>*</span>

                        </label>

                        <textarea
                            id="idea-solution"
                            name="solution"
                            rows="5"
                            maxlength="2500"
                            placeholder="اشرح فكرة مشروعك وكيف ستساهم في حل المشكلة..."
                            required>{{ old('solution', $previousSolution) }}</textarea>

                        @error('solution')

                            <small style="color: #b91c1c;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>



                    <div class="idea-form-group">
                        <label for="unified-supervisor">اختيار المشرف الأكاديمي <span>*</span></label>
                        <select id="unified-supervisor" name="supervisor_id" required style="width:100%;padding:12px;border:1px solid #E3D8C5;border-radius:8px;font:inherit">
                            <option value="">اختر مشرفاً من قسمك</option>
                            @foreach($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}" @selected((string) old('supervisor_id') === (string) $supervisor->id)>{{ $supervisor->user->name }} — {{ $supervisor->specialization }}</option>
                            @endforeach
                        </select>
                        @error('supervisor_id') <small style="color:#b91c1c">{{ $message }}</small> @enderror
                    </div>
                    <section class="supervisors-grid">
                        @foreach($supervisors as $supervisor)
                            <article class="supervisor-card">
                                <h3>{{ $supervisor->user->name }}</h3>
                                <p class="supervisor-specialty">{{ $supervisor->specialization }}</p>
                                <span class="supervisor-available-badge">متاح للإشراف</span>
                            </article>
                        @endforeach
                    </section>
                    @if($supervisors->isEmpty())
                        <p role="status">لا يوجد مشرفون نشطون في قسمك حالياً.</p>
                    @endif
                    <div class="idea-form-note"><span>ⓘ</span><p>سيقرأ المشرف الفكرة وبيانات الفريق. بعد موافقته تنتقل الفكرة للمنسق للاعتماد الرسمي.</p></div>
                    <div class="idea-form-actions"><button type="submit" class="idea-submit-btn" @disabled($supervisors->isEmpty())>إرسال طلب الإشراف</button></div>
                </form>
            </details>
        @else
            <section class="supervisor-info"><div class="supervisor-info-icon">ⓘ</div><div><h3>متابعة المشروع</h3><p>لا يمكن إرسال طلب جديد في الحالة الحالية.</p></div></section>
        @endif
    @endif
    <!-- حالة طلب الإشراف -->

    <section class="supervision-status-card">

        <div class="section-heading">

            <div>

                <span class="section-subtitle">
                    متابعة الطلب
                </span>

                <h2>حالة طلب الإشراف</h2>

            </div>

            <span
                class="supervision-status-badge"
                data-state="{{ $requestState }}">

                {{ $requestStatusLabels[$requestState] ?? 'لم يُرسل بعد' }}

            </span>

        </div>


        <div class="supervision-status-content"
             aria-live="polite">

            <h3>

                {{ $latestRequest?->supervisor?->user?->name ?? 'لا يوجد طلب إشراف' }}

            </h3>

            <p>

                {{ $requestStatusMessages[$requestState] ?? 'يمكن متابعة حالة طلب الإشراف هنا بعد إرساله.' }}

            </p>

            @if($latestRequest)

                <p>

                    تاريخ الطلب:

                    {{ $latestRequest->request_date?->format('Y/m/d') }}

                </p>

                @if($latestRequest->response_date)

                    <p>

                        تاريخ الرد:

                        {{ $latestRequest->response_date->format('Y/m/d') }}

                    </p>

                @endif

            @endif

        </div>

    </section>


    <!-- سجل طلبات الإشراف -->

    @if($supervisionRequests->isNotEmpty())

        <section class="supervision-status-card">

            <div class="section-heading">

                <div>

                    <span class="section-subtitle">
                        سجل الطلبات
                    </span>

                    <h2>طلبات الإشراف السابقة</h2>

                </div>

            </div>


            @foreach($supervisionRequests as $supervisionRequest)

                <div class="supervision-status-content"
                     style="padding: 15px 0; border-bottom: 1px solid #E3D8C5;">

                    <h3>

                        {{ $supervisionRequest->supervisor?->user?->name ?? 'غير محدد' }}

                    </h3>

                    <p>

                        تاريخ الطلب:

                        {{ $supervisionRequest->request_date?->format('Y/m/d') }}

                    </p>

                    @if($supervisionRequest->response_date)

                        <p>

                            تاريخ الرد:

                            {{ $supervisionRequest->response_date->format('Y/m/d') }}

                        </p>

                    @endif

                    <span
                        class="supervision-status-badge"
                        data-state="{{ $supervisionRequest->status }}">

                        {{ $requestStatusLabels[$supervisionRequest->status] ?? $supervisionRequest->status }}

                    </span>

                </div>

            @endforeach

        </section>

    @endif

</div>
@endsection
