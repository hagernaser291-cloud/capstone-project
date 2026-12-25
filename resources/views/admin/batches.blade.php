
@extends('layouts.dashboard')

@section('title', 'Capstone | إدارة الدفعات الطلابية')

@section('content')

<div class="batches-page" id="admin-batches-backend">

    {{-- عنوان الصفحة --}}
    <div class="batches-header">

        <div>
            <span class="batches-eyebrow">
                إدارة الهيكل الأكاديمي
            </span>

            <h1>الدفعات الطلابية</h1>

            <p>
                تنظيم دفعات الطلاب ومتابعة ارتباطها بالأقسام والأعوام الدراسية.
            </p>
        </div>

        <div class="batches-header-badge">
            <span></span>
            إدارة الدفعات
        </div>

    </div>


    {{-- البطاقة التعريفية --}}
    <section class="batches-hero">

        <div class="batches-hero-content">

            <span>تنظيم الدفعات الأكاديمية</span>

            <h2>كل دفعة طلابية في مكان واحد</h2>

            <p>
                أنشئي الدفعات الأكاديمية، وحددي القسم والعام الدراسي،
                وتابعي أعداد الطلاب والمنسقين المسؤولين عن الأقسام.
            </p>

        </div>

        <div class="batches-hero-icon">
            🎓
        </div>

    </section>


    {{-- الإحصائيات --}}
    <section class="batches-stats">

        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>إجمالي الدفعات</span>

                <strong id="batches-total">
                    {{ $totalBatches }}
                </strong>
            </div>

            <div class="batch-stat-icon">
                <span>▤</span>
            </div>

        </div>


        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>دفعات العام النشط</span>

                <strong id="batches-active">
                    {{ $activeYearBatches }}
                </strong>
            </div>

            <div class="batch-stat-icon green">
                <span>✓</span>
            </div>

        </div>


        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>إجمالي الطلاب</span>

                <strong id="batches-students">
                    {{ $batches->sum('students_count') }}
                </strong>
            </div>

            <div class="batch-stat-icon orange">
                <span>👥</span>
            </div>

        </div>


        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>دفعات الأعوام غير النشطة</span>

                <strong id="batches-completed">
                    {{ $inactiveYearBatches }}
                </strong>
            </div>

            <div class="batch-stat-icon completed">
                <span>▤</span>
            </div>

        </div>

    </section>


    {{-- قائمة الدفعات --}}
    <section class="batches-panel">

        <div class="batches-panel-header">

            <div>

                <span class="batches-section-label">
                    الهيكل الأكاديمي
                </span>

                <h2>قائمة الدفعات</h2>

                <p>
                    إدارة الدفعات الطلابية ومتابعة بياناتها الأكاديمية.
                </p>

            </div>

            <button type="button"
                    class="batches-add-button"
                    id="open-batch-modal"
                    @disabled($departments->isEmpty() || $academicYears->isEmpty())>

                <span>＋</span>
                إضافة دفعة جديدة

            </button>

        </div>


        {{-- رسائل النجاح --}}
        @if(session('success'))

            <div role="status"
                 style="background:#e5ebdf;color:#4B5A3C;padding:16px;border-radius:12px;margin-bottom:16px;">

                {{ session('success') }}

            </div>

        @endif


        {{-- رسائل الخطأ --}}
        @if(session('error'))

            <div role="alert"
                 style="background:#fce8e6;color:#b42318;padding:16px;border-radius:12px;margin-bottom:16px;">

                {{ session('error') }}

            </div>

        @endif


        @if($departments->isEmpty() || $academicYears->isEmpty())

            <div style="background:#faead8;color:#97551c;padding:16px;border-radius:12px;margin-bottom:16px;">

                يجب إضافة قسم أكاديمي وعام دراسي أولاً قبل إنشاء الدفعات.

            </div>

        @endif


        {{-- البحث والتصفية --}}
        <div class="batches-filters">

            <div class="batches-search">

                <span>⌕</span>

                <input type="search"
                       id="batch-search"
                       placeholder="ابحث باسم الدفعة أو القسم...">

            </div>


            <select id="batch-department-filter">

                <option value="">جميع الأقسام</option>

                @foreach($departments as $department)

                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>

                @endforeach

            </select>


            <select id="batch-status-filter">

                <option value="">جميع الأعوام</option>

                <option value="active">
                    العام النشط
                </option>

                <option value="inactive">
                    الأعوام غير النشطة
                </option>

            </select>

        </div>


        {{-- جدول الدفعات --}}
        <div class="batches-table-wrapper">

            <table class="batches-table">

                <thead>

                    <tr>

                        <th>الدفعة الطلابية</th>
                        <th>القسم الأكاديمي</th>
                        <th>العام الدراسي</th>
                        <th>المنسق الأكاديمي</th>
                        <th>عدد الطلاب</th>
                        <th>حالة العام الدراسي</th>
                        <th>الإجراءات</th>

                    </tr>

                </thead>


                <tbody id="batches-table-body">

                    @foreach($batches as $batch)

                        @php

                            $isActive = $batch->academicYear?->is_active;

                            $coordinatorName =
                                $batch->department?->coordinator?->user?->name
                                ?? 'غير معين';

                        @endphp

                        <tr
                            data-batch-id="{{ $batch->id }}"
                            data-name="{{ $batch->name }}"
                            data-department="{{ $batch->department?->name }}"
                            data-department-id="{{ $batch->department_id }}"
                            data-academic-year-id="{{ $batch->academic_year_id }}"
                            data-academic-year="{{ $batch->academicYear?->name }}"
                            data-coordinator="{{ $coordinatorName }}"
                            data-students="{{ $batch->students_count }}"
                            data-status="{{ $isActive ? 'active' : 'inactive' }}"
                            data-update-url="{{ route('admin.batches.update', $batch) }}"
                        >

                            <td>

                                <div class="batch-name-cell">

                                    <strong>
                                        {{ $batch->name }}
                                    </strong>

                                    <small>
                                        #{{ $batch->id }}
                                    </small>

                                </div>

                            </td>


                            <td>
                                {{ $batch->department?->name ?? 'غير محدد' }}
                            </td>


                            <td>
                                {{ $batch->academicYear?->name ?? 'غير محدد' }}
                            </td>


                            <td>
                                {{ $coordinatorName }}
                            </td>


                            <td>

                                <span class="batch-student-count">

                                    {{ $batch->students_count }} طالباً

                                </span>

                            </td>


                            <td>

                                <span class="batch-status {{ $isActive ? 'active' : 'suspended' }}">

                                    {{ $isActive ? 'نشط' : 'غير نشط' }}

                                </span>

                            </td>


                            <td>

                                <div class="batch-actions">

                                    <button type="button"
                                            class="batch-action view"
                                            data-action="view"
                                            title="عرض التفاصيل"
                                            aria-label="عرض التفاصيل">

                                        ◉

                                    </button>


                                    <button type="button"
                                            class="batch-action edit"
                                            data-action="edit"
                                            title="تعديل"
                                            aria-label="تعديل الدفعة">

                                        ✎

                                    </button>


                                    <form method="POST"
                                          action="{{ route('admin.batches.destroy', $batch) }}"
                                          data-delete-batch
                                          style="display:inline-flex;margin:0;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="batch-action delete"
                                                title="{{ $batch->students_count > 0 ? 'لا يمكن حذف دفعة مرتبطة بطلاب' : 'حذف' }}"
                                                aria-label="حذف الدفعة"
                                                @disabled($batch->students_count > 0)>

                                            ×

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


            {{-- حالة عدم وجود نتائج --}}
            <div class="batches-empty"
                 id="batches-empty"
                 @if($batches->isNotEmpty()) hidden @endif>

                <span>⌕</span>

                <h3>لا توجد دفعات</h3>

                <p>
                    لا توجد دفعات مسجلة أو مطابقة لعملية البحث.
                </p>

            </div>

        </div>


        <div class="batches-table-footer">

            <span id="batches-results">

                عرض {{ $batches->count() }} من {{ $totalBatches }} دفعات

            </span>

        </div>

    </section>


    {{-- نافذة إضافة وتعديل الدفعة --}}
    <div class="batch-modal"
         id="batch-modal"
         hidden>

        <div class="batch-modal-overlay"
             data-close-batch-modal></div>


        <div class="batch-modal-content">

            <div class="batch-modal-header">

                <div>

                    <span class="batches-section-label">
                        بيانات الدفعة الأكاديمية
                    </span>

                    <h2 id="batch-modal-title">
                        إضافة دفعة جديدة
                    </h2>

                </div>

                <button type="button"
                        class="batch-modal-close"
                        data-close-batch-modal>

                    ×

                </button>

            </div>


            <form id="batch-form"
                  method="POST"
                  action="{{ route('admin.batches.store') }}"
                  data-store-url="{{ route('admin.batches.store') }}"
                  data-has-errors="{{ $errors->any() ? '1' : '0' }}"
                  data-old-id="{{ old('batch_id') }}"
                  data-old-name="{{ old('name') }}"
                  data-old-department="{{ old('department_id') }}"
                  data-old-academic-year="{{ old('academic_year_id') }}">

                @csrf

                <input type="hidden"
                       name="_method"
                       id="batch-form-method"
                       value="PUT"
                       disabled>

                <input type="hidden"
                       name="batch_id"
                       id="batch-id"
                       value="{{ old('batch_id') }}">


                <div class="batch-form-grid">

                    {{-- اسم الدفعة --}}
                    <div class="batch-field full-width">

                        <label for="batch-name">
                            اسم الدفعة *
                        </label>

                        <input type="text"
                               name="name"
                               id="batch-name"
                               value="{{ old('name') }}"
                               placeholder="مثال: دفعة 2027"
                               maxlength="255"
                               required>

                        @error('name')

                            <small style="color:#b42318;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- القسم الأكاديمي --}}
                    <div class="batch-field">

                        <label for="batch-department">
                            القسم الأكاديمي *
                        </label>

                        <select name="department_id"
                                id="batch-department"
                                required>

                            <option value="">
                                اختر القسم
                            </option>

                            @foreach($departments as $department)

                                <option value="{{ $department->id }}"
                                    @selected(old('department_id') == $department->id)>

                                    {{ $department->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('department_id')

                            <small style="color:#b42318;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- العام الدراسي --}}
                    <div class="batch-field">

                        <label for="batch-academic-year">
                            العام الدراسي *
                        </label>

                        <select name="academic_year_id"
                                id="batch-academic-year"
                                required>

                            <option value="">
                                اختر العام الدراسي
                            </option>

                            @foreach($academicYears as $academicYear)

                                <option value="{{ $academicYear->id }}"
                                    @selected(old('academic_year_id') == $academicYear->id)>

                                    {{ $academicYear->name }}

                                    {{ $academicYear->is_active ? ' - نشط' : '' }}

                                </option>

                            @endforeach

                        </select>

                        @error('academic_year_id')

                            <small style="color:#b42318;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>

                </div>


                <div style="background:#faead8;color:#97551c;padding:14px;border-radius:12px;margin-top:20px;">

                    يتم احتساب عدد الطلاب تلقائياً،
                    وتحديد المنسق الأكاديمي من خلال القسم المرتبط بالدفعة.

                </div>


                <div class="batch-modal-actions">

                    <button type="submit"
                            class="batch-save-button"
                            id="batch-save-button">

                        حفظ الدفعة

                    </button>


                    <button type="button"
                            class="batch-cancel-button"
                            data-close-batch-modal>

                        إلغاء

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- نافذة عرض تفاصيل الدفعة --}}
    <div class="batch-details-modal"
         id="batch-details-modal"
         hidden>

        <div class="batch-details-overlay"
             data-close-batch-details></div>


        <div class="batch-details-content">

            <div class="batch-details-header">

                <div>

                    <span class="batches-section-label">
                        تفاصيل الدفعة
                    </span>

                    <h2 id="batch-details-name"></h2>

                </div>


                <button type="button"
                        class="batch-details-close"
                        data-close-batch-details>

                    ×

                </button>

            </div>


            <div class="batch-details-grid">

                <div>
                    <span>رقم الدفعة</span>
                    <strong id="detail-batch-id"></strong>
                </div>

                <div>
                    <span>القسم الأكاديمي</span>
                    <strong id="detail-batch-department"></strong>
                </div>

                <div>
                    <span>العام الدراسي</span>
                    <strong id="detail-batch-academic-year"></strong>
                </div>

                <div>
                    <span>المنسق الأكاديمي</span>
                    <strong id="detail-batch-coordinator"></strong>
                </div>

                <div>
                    <span>عدد الطلاب</span>
                    <strong id="detail-batch-students"></strong>
                </div>

                <div>
                    <span>حالة العام الدراسي</span>
                    <strong id="detail-batch-status"></strong>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
