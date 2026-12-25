
@extends('layouts.dashboard')

@section('title', 'إدارة الطلاب | Capstone')

@section('content')

<div class="coordinator-students-page"
     id="coordinator-students-page"
     data-backend="true">

    {{-- عنوان الصفحة --}}
    <div class="coordinator-page-heading">
        <div>
            <span class="coordinator-eyebrow">
                إدارة البيانات الأكاديمية
            </span>

            <h1>إدارة الطلاب</h1>

            <p>
                إدارة بيانات الطلاب الأكاديمية وتسجيلهم
                وتنظيم ارتباطهم بالدفعات الدراسية.
            </p>
        </div>

        <span class="coordinator-page-badge">
            <span></span>
            إدارة الطلاب
        </span>
    </div>

    {{-- رسائل النظام --}}
    @if(session('success'))
        <div role="status"
             style="padding:15px; margin-bottom:20px;
                    background:#eef5e8; color:#4B5A3C;
                    border-radius:10px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div role="alert"
             style="padding:15px; margin-bottom:20px;
                    background:#fff0f0; color:#a12626;
                    border-radius:10px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- عرض رمز التفعيل --}}
    @if(session('activation_code'))
        <section class="students-management-card"
                 style="margin-bottom:20px;">

            <div class="students-section-heading">
                <div>
                    <span class="students-section-eyebrow">
                        تفعيل حساب الطالب
                    </span>

                    <h2>رمز التفعيل</h2>

                    <p>
                        الطالب: {{ session('activation_student') }}
                    </p>
                </div>
            </div>

            <div style="padding:20px; text-align:center;
                        background:#f5f3ed; border-radius:12px;">

                <strong id="generated-activation-code"
                        dir="ltr"
                        style="font-size:32px;
                               letter-spacing:8px;
                               color:#4B5A3C;">
                    {{ session('activation_code') }}
                </strong>

                <p>صلاحية الرمز 24 ساعة، ويستخدم مرة واحدة.</p>

                <button type="button"
                        class="students-primary-btn"
                        id="copy-activation-code">
                    نسخ رمز التفعيل
                </button>

                <p style="margin-top:10px;">
                    سلّم الرمز للطالب المعني بطريقة آمنة.
                    لن يظهر الرمز نفسه مرة أخرى بعد مغادرة الصفحة.
                </p>

            </div>
        </section>
    @endif

    {{-- البطاقة الرئيسية --}}
    <section class="students-hero">

        <div class="students-hero-content">

            <span class="students-hero-eyebrow">
                قاعدة بيانات الطلاب
            </span>

            <h2>جميع بيانات الطلاب في مكان واحد</h2>

            <p>
                إدارة طلاب قسم {{ $department->name }}
                وإصدار رموز التفعيل الخاصة بحساباتهم.
            </p>

        </div>

        <div class="students-hero-icon">
            <span>🎓</span>
        </div>

    </section>

    {{-- الإحصائيات --}}
    <section class="students-stats-grid">

        <div class="students-stat-card">
            <div class="students-stat-icon">👥</div>
            <div>
                <span>إجمالي الطلاب</span>
                <strong id="students-total">
                    {{ $totalStudents }}
                </strong>
            </div>
        </div>

        <div class="students-stat-card">
            <div class="students-stat-icon">✓</div>
            <div>
                <span>الطلاب النشطون</span>
                <strong id="students-active">
                    {{ $activeStudents }}
                </strong>
            </div>
        </div>

        <div class="students-stat-card">
            <div class="students-stat-icon">◷</div>
            <div>
                <span>بانتظار التفعيل</span>
                <strong id="students-pending">
                    {{ $pendingStudents }}
                </strong>
            </div>
        </div>

        <div class="students-stat-card">
            <div class="students-stat-icon">Ⅱ</div>
            <div>
                <span>الحسابات الموقوفة</span>
                <strong id="students-inactive">
                    {{ $inactiveStudents }}
                </strong>
            </div>
        </div>

    </section>

    {{-- إدارة الطلاب --}}
    <section class="students-management-card">

        <div class="students-section-heading">

            <div>
                <span class="students-section-eyebrow">
                    إدارة السجلات الأكاديمية
                </span>

                <h2>قائمة الطلاب</h2>

                <p>
                    تسجيل الطلاب وإصدار رموز التفعيل
                    ومتابعة حالة الحسابات.
                </p>
            </div>

            <button type="button"
                    class="students-primary-btn"
                    id="open-student-modal"
                    @disabled($batches->isEmpty())>

                <span>＋</span>
                إضافة طالب جديد

            </button>

        </div>

        @if($batches->isEmpty())
            <p style="padding:12px; color:#a12626;">
                لا توجد دفعات مرتبطة بقسمك.
                يرجى مراجعة مدير النظام.
            </p>
        @endif

        {{-- الاستيراد والتصدير --}}
        <div class="students-import-export">

            <div class="students-import-info">

                <div class="students-import-icon">📁</div>

                <div>
                    <strong>إدارة بيانات الأكاديمية</strong>

                    <p>
                        استيراد وتصدير بيانات الطلاب
                        باستخدام Excel وCSV — قريباً.
                    </p>
                </div>

            </div>

            <div class="students-file-actions">

                <button type="button"
                        class="students-import-btn"
                        id="open-student-import"
                        disabled>
                    <span>↑</span>
                    استيراد ملف
                </button>

                <button type="button"
                        class="students-export-btn"
                        id="export-students-btn"
                        disabled>
                    <span>↓</span>
                    تصدير البيانات
                </button>

            </div>

        </div>

        {{-- البحث والتصفية --}}
        <div class="students-filters">

            <div class="students-search-box">

                <span>⌕</span>

                <input type="search"
                       id="student-search"
                       placeholder="ابحث بالاسم أو الرقم الجامعي أو البريد الإلكتروني...">

            </div>

            <select id="student-department-filter">
                <option value="{{ $department->id }}">
                    {{ $department->name }}
                </option>
            </select>

            <select id="student-batch-filter">

                <option value="">جميع الدفعات</option>

                @foreach($batches as $batch)
                    <option value="{{ $batch->id }}">
                        {{ $batch->name }}
                        — {{ $batch->academicYear->name }}
                    </option>
                @endforeach

            </select>

            <select id="student-status-filter">

                <option value="">جميع الحالات</option>

                <option value="active">نشط</option>

                <option value="pending">
                    بانتظار التفعيل
                </option>

                <option value="inactive">موقوف</option>

            </select>

        </div>

        <div class="students-results-info">
            <span id="students-results">
                عرض {{ $totalStudents }}
                من أصل {{ $totalStudents }} طلاب
            </span>
        </div>

        {{-- جدول الطلاب --}}
        <div class="students-table-wrapper">

            <table class="students-table">

                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الرقم الجامعي</th>
                        <th>البريد الإلكتروني</th>
                        <th>القسم الأكاديمي</th>
                        <th>الدفعة</th>
                        <th>العام الدراسي</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody id="students-table-body">

                    @foreach($students as $student)

                        @php
                            $status = $student->user->is_active
                                ? 'active'
                                : (
                                    $student->activationCode &&
                                    $student->activationCode->used_at === null
                                    ? 'pending'
                                    : 'inactive'
                                );
                        @endphp

                        <tr
                            data-student-id="{{ $student->id }}"
                            data-student-name="{{ $student->user->name }}"
                            data-student-number="{{ $student->student_number }}"
                            data-student-email="{{ $student->user->email }}"
                            data-student-department="{{ $student->batch->department_id }}"
                            data-student-batch="{{ $student->batch_id }}"
                            data-student-status="{{ $status }}"
                        >

                            <td>
                                <div class="students-name-cell">

                                    <div class="students-avatar">
                                        {{ mb_substr($student->user->name, 0, 1) }}
                                    </div>

                                    <strong>
                                        {{ $student->user->name }}
                                    </strong>

                                </div>
                            </td>

                            <td dir="ltr">
                                {{ $student->student_number }}
                            </td>

                            <td dir="ltr">
                                {{ $student->user->email }}
                            </td>

                            <td>
                                {{ $student->batch->department->name }}
                            </td>

                            <td>
                                {{ $student->batch->name }}
                            </td>

                            <td dir="ltr">
                                {{ $student->batch->academicYear->name }}
                            </td>

                            <td>

                                @if($status === 'active')

                                    <span class="student-status active">
                                        نشط
                                    </span>

                                @elseif($status === 'pending')

                                    <span class="student-status"
                                          style="background:#fff1df;
                                                 color:#a85e14;">
                                        بانتظار التفعيل
                                    </span>

                                @else

                                    <span class="student-status inactive">
                                        موقوف
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="students-actions">

                                    @if($status === 'pending')

                                        <form method="POST"
                                              action="{{ route('coordinator.students.regenerate-code', $student) }}"
                                              data-regenerate-code>

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    title="إعادة إصدار رمز التفعيل"
                                                    aria-label="إعادة إصدار رمز التفعيل">
                                                ↻
                                            </button>

                                        </form>

                                    @endif

                                    <button type="button"
                                            title="تعديل البيانات — لاحقاً"
                                            disabled>
                                        ✎
                                    </button>

                                    <button type="button"
                                            title="إدارة حالة الحساب — لاحقاً"
                                            disabled>
                                        Ⅱ
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- حالة عدم وجود نتائج --}}
        <div class="students-empty-state"
             id="students-empty"
             @if($students->isNotEmpty()) hidden @endif>

            <div>🔍</div>

            <h3>لا توجد نتائج</h3>

            <p>لا توجد سجلات طلاب مطابقة.</p>

        </div>

    </section>

    {{-- نافذة إضافة طالب --}}
    <div class="students-modal-overlay"
         id="student-modal"
         hidden>

        <div class="students-modal">

            <div class="students-modal-header">

                <div>

                    <span>بيانات الطالب</span>

                    <h2 id="student-modal-title">
                        إضافة طالب جديد
                    </h2>

                </div>

                <button type="button"
                        data-close-student-modal
                        aria-label="إغلاق">
                    ×
                </button>

            </div>

            <form id="student-form"
                  method="POST"
                  action="{{ route('coordinator.students.store') }}"
                  data-reopen="{{ $errors->any() && old('name') !== null ? 'true' : 'false' }}">

                @csrf

                <div class="students-form-grid">

                    <div class="students-form-group">

                        <label for="student-full-name">
                            الاسم الرباعي *
                        </label>

                        <input type="text"
                               id="student-full-name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="أدخل اسم الطالب الرباعي"
                               maxlength="255"
                               required>

                    </div>

                    <div class="students-form-group">

                        <label for="student-university-id">
                            الرقم الجامعي *
                        </label>

                        <input type="text"
                               id="student-university-id"
                               name="student_number"
                               value="{{ old('student_number') }}"
                               placeholder="مثال: 2026001"
                               maxlength="255"
                               required>

                    </div>

                    <div class="students-form-group">

                        <label for="student-email">
                            البريد الجامعي *
                        </label>

                        <input type="email"
                               id="student-email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="student@capstone.test"
                               maxlength="255"
                               required>

                    </div>

                    <div class="students-form-group">

                        <label for="student-phone">
                            رقم الهاتف *
                        </label>

                        <input type="tel"
                               id="student-phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="رقم الهاتف"
                               maxlength="20"
                               required>

                    </div>

                    <div class="students-form-group">

                        <label for="student-department">
                            القسم الأكاديمي
                        </label>

                        <input type="text"
                               id="student-department"
                               value="{{ $department->name }}"
                               readonly>

                    </div>

                    <div class="students-form-group">

                        <label for="student-batch">
                            الدفعة *
                        </label>

                        <select id="student-batch"
                                name="batch_id"
                                required>

                            <option value="">اختر الدفعة</option>

                            @foreach($batches as $batch)

                                <option
                                    value="{{ $batch->id }}"
                                    data-year="{{ $batch->academicYear->name }}"
                                    @selected(old('batch_id') == $batch->id)>

                                    {{ $batch->name }}
                                    — {{ $batch->academicYear->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="students-form-group">

                        <label for="student-academic-year">
                            العام الدراسي
                        </label>

                        <input type="text"
                               id="student-academic-year"
                               placeholder="حسب الدفعة المختارة"
                               readonly>

                    </div>

                    <div class="students-form-group">

                        <label for="student-status">
                            حالة الحساب
                        </label>

                        <input type="text"
                               id="student-status"
                               value="بانتظار التفعيل"
                               readonly>

                    </div>

                </div>

                <div class="students-modal-actions">

                    <button type="button"
                            class="students-cancel-btn"
                            data-close-student-modal>
                        إلغاء
                    </button>

                    <button type="submit"
                            class="students-save-btn"
                            @disabled($batches->isEmpty())>
                        حفظ وإصدار رمز التفعيل
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
