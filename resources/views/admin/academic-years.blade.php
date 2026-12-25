
@extends('layouts.dashboard')

@section('title', 'الأعوام الدراسية | Capstone')

@section('content')

<div id="academic-years-page"
     data-backend="true">

    {{-- عنوان الصفحة --}}

    <section class="ay-heading">

        <div>

            <span class="ay-eyebrow">
                الإدارة الأكاديمية
            </span>

            <h1>الأعوام الدراسية</h1>

            <p>
                إدارة الأعوام الدراسية وتحديد العام المعتمد
                لتنظيم مشاريع التخرج.
            </p>

        </div>

        <span class="ay-status-indicator">
            <i></i>
            إدارة الأعوام
        </span>

    </section>


    {{-- بطاقة العام الدراسي النشط --}}

    <section class="ay-current-year">

        <div class="ay-current-content">

            <span>العام الدراسي المعتمد حالياً</span>

            <h2 id="ay-current-name">

                {{ $currentAcademicYear?->name ?? 'لا يوجد عام دراسي نشط' }}

            </h2>

            <p>

                @if ($currentAcademicYear)

                    هذا هو العام الدراسي النشط في منصة Capstone.

                @else

                    يرجى إضافة عام دراسي وتفعيله من قائمة الأعوام.

                @endif

            </p>

        </div>

        <div class="ay-current-icon">
            <span>📅</span>
        </div>

    </section>


    {{-- الإحصائيات الحقيقية --}}

    <section class="ay-stats">

        <article class="ay-stat-card">

            <div class="ay-stat-icon">01</div>

            <div>

                <strong id="ay-total">
                    {{ $totalAcademicYears }}
                </strong>

                <span>إجمالي الأعوام الدراسية</span>

            </div>

        </article>


        <article class="ay-stat-card">

            <div class="ay-stat-icon active-icon">02</div>

            <div>

                <strong id="ay-active">
                    {{ $activeAcademicYears }}
                </strong>

                <span>الأعوام النشطة</span>

            </div>

        </article>


        <article class="ay-stat-card">

            <div class="ay-stat-icon inactive-icon">03</div>

            <div>

                <strong id="ay-inactive">
                    {{ $inactiveAcademicYears }}
                </strong>

                <span>الأعوام غير النشطة</span>

            </div>

        </article>

    </section>


    {{-- جدول الأعوام الدراسية --}}

    <section class="ay-panel">

        <div class="ay-panel-heading">

            <div>

                <span class="ay-eyebrow">
                    إدارة السجلات الأكاديمية
                </span>

                <h2>قائمة الأعوام الدراسية</h2>

                <p>
                    يمكنك إضافة الأعوام الدراسية وتعديلها
                    وتحديد العام النشط.
                </p>

            </div>

            <button type="button"
                    class="ay-add-button"
                    id="ay-add-button">

                <span>＋</span>
                إضافة عام دراسي

            </button>

        </div>


        {{-- رسائل النجاح --}}

        @if (session('success'))

            <div class="ay-feedback success"
                 role="status"
                 style="display: block; color: #4B5A3C;">

                {{ session('success') }}

            </div>

        @endif


        {{-- رسائل الأخطاء --}}

        @if (session('error'))

            <div class="ay-feedback error"
                 role="alert"
                 style="display: block; color: #B91C1C;">

                {{ session('error') }}

            </div>

        @endif


        {{-- أخطاء التحقق من البيانات --}}

        @if ($errors->any())

            <div class="ay-feedback error"
                 role="alert"
                 style="display: block; color: #B91C1C;">

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- البحث والتصفية --}}

        <div class="ay-toolbar">

            <div class="ay-search">

                <span>⌕</span>

                <input
                    type="search"
                    id="ay-search"
                    placeholder="ابحث عن عام دراسي..."
                    aria-label="البحث عن عام دراسي"
                >

            </div>


            <select id="ay-filter"
                    aria-label="تصفية الأعوام">

                <option value="all">
                    جميع الأعوام
                </option>

                <option value="active">
                    الأعوام النشطة
                </option>

                <option value="inactive">
                    الأعوام غير النشطة
                </option>

            </select>

        </div>


        {{-- الجدول --}}

        <div class="ay-table-wrapper">

            <table class="ay-table">

                <thead>

                    <tr>

                        <th>العام الدراسي</th>

                        <th>تاريخ البداية</th>

                        <th>تاريخ النهاية</th>

                        <th>الحالة</th>

                        <th>الإجراءات</th>

                    </tr>

                </thead>


                <tbody id="ay-table-body">

                    @foreach ($academicYears as $year)

                        @php

                            $status = $year->is_active
                                ? 'active'
                                : 'inactive';

                        @endphp


                        <tr
                            data-year-row
                            data-id="{{ $year->id }}"
                            data-name="{{ $year->name }}"
                            data-start="{{ $year->start_date->format('Y-m-d') }}"
                            data-end="{{ $year->end_date->format('Y-m-d') }}"
                            data-status="{{ $status }}"
                            data-update-url="{{ route('admin.academic-years.update', $year) }}"
                        >

                            {{-- اسم العام --}}

                            <td>

                                <strong class="ay-year-name">

                                    {{ $year->name }}

                                </strong>

                            </td>


                            {{-- تاريخ البداية --}}

                            <td>

                                {{ $year->start_date->format('Y-m-d') }}

                            </td>


                            {{-- تاريخ النهاية --}}

                            <td>

                                {{ $year->end_date->format('Y-m-d') }}

                            </td>


                            {{-- الحالة --}}

                            <td>

                                <span class="ay-badge {{ $status }}"
                                      data-status-label>

                                    {{ $year->is_active ? 'نشط' : 'غير نشط' }}

                                </span>

                            </td>


                            {{-- الإجراءات --}}

                            <td>

                                <div class="ay-actions">


                                    {{-- تعديل العام الدراسي --}}

                                    <button type="button"
                                            class="ay-action edit"
                                            data-action="edit"
                                            title="تعديل"
                                            aria-label="تعديل العام الدراسي">

                                        ✎

                                    </button>


                                    {{-- تفعيل العام الدراسي --}}

                                    <form method="POST"
                                          action="{{ route('admin.academic-years.activate', $year) }}"
                                          class="ay-action-form"
                                          data-activate-year
                                          style="margin: 0; display: inline-flex;">

                                        @csrf

                                        @method('PATCH')

                                        <button type="submit"
                                                class="ay-action activate"
                                                title="تفعيل العام"
                                                aria-label="تفعيل العام الدراسي"
                                                @disabled($year->is_active)>

                                            ✓

                                        </button>

                                    </form>


                                    {{-- حذف العام الدراسي --}}

                                    <form method="POST"
                                          action="{{ route('admin.academic-years.destroy', $year) }}"
                                          class="ay-action-form"
                                          data-delete-year
                                          style="margin: 0; display: inline-flex;">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"
                                                class="ay-action delete"
                                                title="{{ $year->is_active ? 'لا يمكن حذف العام النشط' : ($year->batches_count > 0 ? 'العام مرتبط بدفعات' : 'حذف') }}"
                                                aria-label="حذف العام الدراسي"
                                                @disabled($year->is_active || $year->batches_count > 0)>

                                            ×

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        {{-- حالة عدم وجود نتائج --}}

        <div class="ay-empty"
             id="ay-empty"
             @if ($academicYears->isNotEmpty()) hidden @endif>

            <span>📅</span>

            <h3>لا توجد أعوام دراسية</h3>

            <p>

                @if ($academicYears->isEmpty())

                    لم تتم إضافة أي أعوام دراسية حتى الآن.

                @else

                    لم يتم العثور على أعوام مطابقة للبحث.

                @endif

            </p>

        </div>


        {{-- معلومات الجدول --}}

        <div class="ay-footer">

            <span id="ay-results">

                عرض {{ $totalAcademicYears }} أعوام دراسية

            </span>

            <span>

                يمكن تفعيل عام دراسي واحد فقط.

            </span>

        </div>


        <p class="ay-feedback"
           id="ay-feedback"
           role="status"
           aria-live="polite"
           hidden></p>

    </section>


    {{-- نافذة إضافة وتعديل عام دراسي --}}

    <div class="ay-modal"
         id="ay-modal"
         hidden>

        <div class="ay-modal-backdrop"
             data-ay-close></div>


        <div class="ay-modal-content"
             role="dialog"
             aria-modal="true"
             aria-labelledby="ay-modal-title">

            <div class="ay-modal-header">

                <div>

                    <span class="ay-eyebrow">
                        بيانات العام الدراسي
                    </span>

                    <h2 id="ay-modal-title">

                        إضافة عام دراسي جديد

                    </h2>

                </div>


                <button type="button"
                        class="ay-close"
                        id="ay-close"
                        aria-label="إغلاق">

                    ×

                </button>

            </div>


            {{-- نموذج الإضافة والتعديل --}}

            <form id="ay-form"
                  method="POST"
                  action="{{ route('admin.academic-years.store') }}"
                  data-store-url="{{ route('admin.academic-years.store') }}"
                  data-has-errors="{{ $errors->any() ? '1' : '0' }}">

                @csrf


                {{-- تحديد نوع العملية --}}

                <input type="hidden"
                       name="_method"
                       id="ay-method"
                       value="PUT"
                       disabled>


                {{-- رقم العام عند التعديل --}}

                <input type="hidden"
                       name="academic_year_id"
                       id="ay-edit-id"
                       value="{{ old('academic_year_id') }}">


                {{-- حالة العام الدراسي --}}

                <input type="hidden"
                       name="is_active"
                       id="ay-is-active"
                       value="{{ old('is_active', 0) }}">


                {{-- اسم العام الدراسي --}}

                <div class="ay-form-group">

                    <label for="ay-name">

                        اسم العام الدراسي
                        <b>*</b>

                    </label>

                    <input
                        type="text"
                        name="name"
                        id="ay-name"
                        value="{{ old('name') }}"
                        placeholder="مثال: 2027 / 2028"
                        maxlength="255"
                        required
                    >

                    @error('name')

                        <small style="color: #B91C1C;">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- التواريخ --}}

                <div class="ay-form-grid">


                    <div class="ay-form-group">

                        <label for="ay-start">

                            تاريخ البداية
                            <b>*</b>

                        </label>

                        <input
                            type="date"
                            name="start_date"
                            id="ay-start"
                            value="{{ old('start_date') }}"
                            required
                        >

                        @error('start_date')

                            <small style="color: #B91C1C;">

                                {{ $message }}

                            </small>

                        @enderror

                    </div>


                    <div class="ay-form-group">

                        <label for="ay-end">

                            تاريخ النهاية
                            <b>*</b>

                        </label>

                        <input
                            type="date"
                            name="end_date"
                            id="ay-end"
                            value="{{ old('end_date') }}"
                            required
                        >

                        @error('end_date')

                            <small style="color: #B91C1C;">

                                {{ $message }}

                            </small>

                        @enderror

                    </div>

                </div>


                {{-- ملاحظة التفعيل --}}

                <div class="ay-info-note">

                    <span>ⓘ</span>

                    <p id="ay-info-text">

                        عند إضافة عام دراسي جديد، سيكون غير نشط
                        حتى تقوم بتفعيله من قائمة الأعوام.

                    </p>

                </div>


                {{-- أزرار النموذج --}}

                <div class="ay-modal-actions">

                    <button type="submit"
                            class="ay-save-button"
                            id="ay-save-button">

                        حفظ البيانات

                    </button>


                    <button type="button"
                            class="ay-cancel-button"
                            id="ay-cancel">

                        إلغاء

                    </button>

                </div>


                <p class="ay-form-feedback"
                   id="ay-form-feedback"
                   role="alert"
                   hidden></p>

            </form>

        </div>

    </div>

</div>

@endsection
