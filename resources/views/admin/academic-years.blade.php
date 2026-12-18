
@extends('layouts.dashboard')

@section('title', 'الأعوام الدراسية | Capstone')

@section('content')

@php

    // بيانات تجريبية للواجهة

    $years = [
        [
            'id' => 1,
            'name' => '2024 / 2025',
            'start' => '2024-09-01',
            'end' => '2025-06-30',
            'status' => 'inactive',
        ],
        [
            'id' => 2,
            'name' => '2025 / 2026',
            'start' => '2025-09-01',
            'end' => '2026-06-30',
            'status' => 'inactive',
        ],
        [
            'id' => 3,
            'name' => '2026 / 2027',
            'start' => '2026-09-01',
            'end' => '2027-06-30',
            'status' => 'active',
        ],
    ];

    $totalYears = count($years);

    $activeYears = collect($years)
        ->where('status', 'active')
        ->count();

    $inactiveYears = $totalYears - $activeYears;

@endphp


<div id="academic-years-page">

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

            <h2 id="ay-current-name">2026 / 2027</h2>

            <p>
                هذا هو العام الدراسي النشط في منصة Capstone.
            </p>

        </div>

        <div class="ay-current-icon">
            <span>📅</span>
        </div>

    </section>


    {{-- الإحصائيات --}}

    <section class="ay-stats">

        <article class="ay-stat-card">

            <div class="ay-stat-icon">01</div>

            <div>
                <strong id="ay-total">{{ $totalYears }}</strong>
                <span>إجمالي الأعوام الدراسية</span>
            </div>

        </article>


        <article class="ay-stat-card">

            <div class="ay-stat-icon active-icon">02</div>

            <div>
                <strong id="ay-active">{{ $activeYears }}</strong>
                <span>الأعوام النشطة</span>
            </div>

        </article>


        <article class="ay-stat-card">

            <div class="ay-stat-icon inactive-icon">03</div>

            <div>
                <strong id="ay-inactive">{{ $inactiveYears }}</strong>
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

                <option value="all">جميع الأعوام</option>

                <option value="active">الأعوام النشطة</option>

                <option value="inactive">الأعوام غير النشطة</option>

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

                    @foreach ($years as $year)

                        <tr
                            data-year-row
                            data-id="{{ $year['id'] }}"
                            data-name="{{ $year['name'] }}"
                            data-start="{{ $year['start'] }}"
                            data-end="{{ $year['end'] }}"
                            data-status="{{ $year['status'] }}"
                        >

                            <td>
                                <strong class="ay-year-name">
                                    {{ $year['name'] }}
                                </strong>
                            </td>

                            <td>{{ $year['start'] }}</td>

                            <td>{{ $year['end'] }}</td>

                            <td>

                                <span class="ay-badge {{ $year['status'] }}"
                                      data-status-label>

                                    {{ $year['status'] === 'active' ? 'نشط' : 'غير نشط' }}

                                </span>

                            </td>

                            <td>

                                <div class="ay-actions">

                                    <button type="button"
                                            class="ay-action edit"
                                            data-action="edit"
                                            title="تعديل">

                                        ✎

                                    </button>

                                    <button type="button"
                                            class="ay-action activate"
                                            data-action="activate"
                                            title="تفعيل العام"
                                            @if ($year['status'] === 'active') disabled @endif>

                                        ✓

                                    </button>

                                    <button type="button"
                                            class="ay-action delete"
                                            data-action="delete"
                                            title="حذف">

                                        ×

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        {{-- حالة عدم وجود نتائج --}}

        <div class="ay-empty" id="ay-empty" hidden>

            <span>📅</span>

            <h3>لا توجد أعوام دراسية</h3>

            <p>
                لم يتم العثور على أعوام مطابقة للبحث.
            </p>

        </div>


        <div class="ay-footer">

            <span id="ay-results">
                عرض {{ $totalYears }} أعوام دراسية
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


            <form id="ay-form">

                <input type="hidden" id="ay-edit-id">


                <div class="ay-form-group">

                    <label for="ay-name">
                        اسم العام الدراسي
                        <b>*</b>
                    </label>

                    <input
                        type="text"
                        id="ay-name"
                        placeholder="مثال: 2027 / 2028"
                        maxlength="30"
                        required
                    >

                </div>


                <div class="ay-form-grid">

                    <div class="ay-form-group">

                        <label for="ay-start">
                            تاريخ البداية
                            <b>*</b>
                        </label>

                        <input
                            type="date"
                            id="ay-start"
                            required
                        >

                    </div>


                    <div class="ay-form-group">

                        <label for="ay-end">
                            تاريخ النهاية
                            <b>*</b>
                        </label>

                        <input
                            type="date"
                            id="ay-end"
                            required
                        >

                    </div>

                </div>


                <div class="ay-info-note">

                    <span>ⓘ</span>

                    <p>
                        عند إضافة عام دراسي جديد، سيكون غير نشط
                        حتى تقوم بتفعيله من قائمة الأعوام.
                    </p>

                </div>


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
