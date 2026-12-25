
@extends('layouts.dashboard')

@section('title', 'Capstone | إدارة المنسقين')

@section('content')

<div class="coordinators-page" id="admin-coordinators-backend">

    {{-- عنوان الصفحة --}}
    <div class="coordinators-header">
        <div>
            <span class="coordinators-eyebrow">
                إدارة الكادر الأكاديمي
            </span>

            <h1>المنسقون الأكاديميون</h1>

            <p>
                إدارة بيانات المنسقين وربطهم بالأقسام الأكاديمية
                ومتابعة الدفعات التابعة لهم.
            </p>
        </div>

        <div class="coordinators-header-badge">
            <span></span>
            إدارة المنسقين
        </div>
    </div>


    {{-- البطاقة التعريفية --}}
    <section class="coordinators-hero">

        <div class="coordinators-hero-content">

            <span>إدارة الكادر الأكاديمي</span>

            <h2>تنظيم وإدارة المنسقين في منصة Capstone</h2>

            <p>
                أضيفي المنسقين الأكاديميين، وحددي الأقسام
                المسؤولين عنها، وتابعي الدفعات المرتبطة بكل منسق.
            </p>

        </div>

        <div class="coordinators-hero-icon">
            👨‍🏫
        </div>

    </section>


    {{-- الإحصائيات --}}
    <section class="coordinators-stats">

        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>إجمالي المنسقين</span>

                <strong id="coordinators-total">
                    {{ $totalCoordinators }}
                </strong>
            </div>

            <div class="coordinator-stat-icon">
                <span>👥</span>
            </div>

        </div>


        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>المنسقون النشطون</span>

                <strong id="coordinators-active">
                    {{ $activeCoordinators }}
                </strong>
            </div>

            <div class="coordinator-stat-icon green">
                <span>✓</span>
            </div>

        </div>


        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>الحسابات الموقوفة</span>

                <strong id="coordinators-inactive">
                    {{ $inactiveCoordinators }}
                </strong>
            </div>

            <div class="coordinator-stat-icon orange">
                <span>Ⅱ</span>
            </div>

        </div>


        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>الأقسام المرتبطة</span>

                <strong id="coordinators-departments">
                    {{ $departments->count() - $availableDepartments }}
                </strong>
            </div>

            <div class="coordinator-stat-icon departments">
                <span>▤</span>
            </div>

        </div>

    </section>


    {{-- قائمة المنسقين --}}
    <section class="coordinators-panel">

        <div class="coordinators-panel-header">

            <div>

                <span class="coordinators-section-label">
                    الكادر الأكاديمي
                </span>

                <h2>قائمة المنسقين</h2>

                <p>
                    عرض وإدارة بيانات المنسقين والأقسام المسؤولين عنها.
                </p>

            </div>

            <button type="button"
                    class="coordinators-add-button"
                    id="open-coordinator-modal"
                    @disabled($availableDepartments === 0)>

                <span>＋</span>
                إضافة منسق جديد

            </button>

        </div>


        {{-- رسائل النجاح --}}
        @if(session('success'))

            <div role="status"
                 style="background:#e4ebe0;color:#4B5A3C;
                        padding:16px;border-radius:12px;
                        margin-bottom:16px;">

                {{ session('success') }}

            </div>

        @endif


        {{-- رسائل الخطأ --}}
        @if(session('error'))

            <div role="alert"
                 style="background:#f9e4e4;color:#a83232;
                        padding:16px;border-radius:12px;
                        margin-bottom:16px;">

                {{ session('error') }}

            </div>

        @endif


        @if($errors->any())

            <div role="alert"
                 style="background:#f9e4e4;color:#a83232;
                        padding:16px;border-radius:12px;
                        margin-bottom:16px;">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif


        {{-- تنبيه عدم توفر أقسام --}}
        @if($availableDepartments === 0)

            <div style="background:#f8ecd9;color:#98652e;
                        padding:14px;border-radius:12px;
                        margin-bottom:16px;">

                لا توجد أقسام أكاديمية متاحة لتعيين منسق جديد.

            </div>

        @endif


        {{-- البحث والتصفية --}}
        <div class="coordinators-filters">

            <div class="coordinators-search">

                <span>⌕</span>

                <input
                    type="search"
                    id="coordinator-search"
                    placeholder="ابحث باسم المنسق أو رقمه أو بريده..."
                >

            </div>


            <select id="coordinator-department-filter">

                <option value="">جميع الأقسام</option>

                @foreach($departments as $department)

                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>

                @endforeach

                <option value="unassigned">دون قسم</option>

            </select>


            <select id="coordinator-status-filter">

                <option value="">جميع الحالات</option>

                <option value="active">نشط</option>

                <option value="inactive">موقوف</option>

            </select>

        </div>


        {{-- جدول المنسقين --}}
        <div class="coordinators-table-wrapper">

            <table class="coordinators-table">

                <thead>

                    <tr>

                        <th>المنسق الأكاديمي</th>
                        <th>رقم المنسق</th>
                        <th>القسم الأكاديمي</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الهاتف</th>
                        <th>الدفعات التابعة</th>
                        <th>حالة الحساب</th>
                        <th>الإجراءات</th>

                    </tr>

                </thead>


                <tbody id="coordinators-table-body">

                    @foreach($coordinators as $coordinator)

                        @php

                            $user = $coordinator->user;

                            $isActive = $user->is_active;

                            $batches = $coordinator->department
                                ?->batches ?? collect();

                        @endphp

                        <tr
                            data-coordinator-id="{{ $coordinator->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-phone="{{ $user->phone ?? '' }}"
                            data-department-id="{{ $coordinator->department_id ?? '' }}"
                            data-department="{{ $coordinator->department?->name ?? 'دون قسم' }}"
                            data-status="{{ $isActive ? 'active' : 'inactive' }}"
                            data-batches="{{ $batches->pluck('name')->toJson() }}"
                            data-update-url="{{ route('admin.coordinators.update', $coordinator) }}"
                            data-activate-url="{{ route('admin.coordinators.activate', $coordinator) }}"
                        >

                            <td>

                                <div class="coordinator-name-cell">

                                    <div class="coordinator-avatar">

                                        {{ mb_substr($user->name, 0, 1) }}

                                    </div>

                                    <div>

                                        <strong>{{ $user->name }}</strong>

                                        <small>منسق أكاديمي</small>

                                    </div>

                                </div>

                            </td>


                            <td>#{{ $coordinator->id }}</td>


                            <td>

                                {{ $coordinator->department?->name ?? 'دون قسم' }}

                            </td>


                            <td dir="ltr">
                                {{ $user->email }}
                            </td>


                            <td dir="ltr">
                                {{ $user->phone ?? '—' }}
                            </td>


                            <td>

                                <span class="coordinator-batches-count">

                                    {{ $batches->count() }} دفعة

                                </span>

                            </td>


                            <td>

                                <span class="coordinator-status {{ $isActive ? 'active' : 'inactive' }}">

                                    {{ $isActive ? 'نشط' : 'موقوف' }}

                                </span>

                            </td>


                            <td>

                                <div class="coordinator-actions">

                                    {{-- عرض التفاصيل --}}
                                    <button type="button"
                                            class="coordinator-action view"
                                            data-action="view"
                                            title="عرض التفاصيل">

                                        ◉

                                    </button>


                                    {{-- تعديل البيانات --}}
                                    <button type="button"
                                            class="coordinator-action edit"
                                            data-action="edit"
                                            title="تعديل البيانات">

                                        ✎

                                    </button>


                                    @if($isActive)

                                        {{-- تعطيل الحساب --}}
                                        <form method="POST"
                                              action="{{ route('admin.coordinators.deactivate', $coordinator) }}"
                                              data-deactivate-coordinator
                                              style="margin:0;">

                                            @csrf

                                            @method('PATCH')

                                            <button type="submit"
                                                    class="coordinator-action toggle"
                                                    title="تعطيل الحساب وتحرير القسم">

                                                Ⅱ

                                            </button>

                                        </form>

                                    @else

                                        {{-- إعادة التفعيل --}}
                                        <button type="button"
                                                class="coordinator-action toggle"
                                                data-action="activate"
                                                title="إعادة تفعيل الحساب"
                                                @disabled($availableDepartments === 0)>

                                            ▶

                                        </button>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


            {{-- حالة عدم وجود نتائج --}}
            <div class="coordinators-empty"
                 id="coordinators-empty"
                 @if($coordinators->isNotEmpty()) hidden @endif>

                <span>⌕</span>

                <h3>لا يوجد منسقون</h3>

                <p>
                    لا توجد سجلات منسقين مطابقة للعرض الحالي.
                </p>

            </div>

        </div>


        <div class="coordinators-table-footer">

            <span id="coordinators-results">

                عرض {{ $totalCoordinators }} منسقين

            </span>

        </div>

    </section>


    {{-- نافذة إضافة وتعديل منسق --}}
    <div class="coordinator-modal"
         id="coordinator-modal"
         hidden>

        <div class="coordinator-modal-overlay"
             data-close-coordinator-modal></div>


        <div class="coordinator-modal-content">

            <div class="coordinator-modal-header">

                <div>

                    <span class="coordinators-section-label">
                        بيانات الكادر الأكاديمي
                    </span>

                    <h2 id="coordinator-modal-title">
                        إضافة منسق جديد
                    </h2>

                </div>


                <button type="button"
                        class="coordinator-modal-close"
                        data-close-coordinator-modal>

                    ×

                </button>

            </div>


            <form id="coordinator-form"
                  method="POST"
                  action="{{ route('admin.coordinators.store') }}"
                  data-store-url="{{ route('admin.coordinators.store') }}"
                  data-has-errors="{{ $errors->any() ? '1' : '0' }}"
                  data-old-operation="{{ old('operation', '') }}"
                  data-old-id="{{ old('coordinator_id', '') }}"
                  data-old-name="{{ old('name', '') }}"
                  data-old-email="{{ old('email', '') }}"
                  data-old-phone="{{ old('phone', '') }}"
                  data-old-department="{{ old('department_id', '') }}">

                @csrf


                <input type="hidden"
                       name="_method"
                       id="coordinator-form-method"
                       value="PUT"
                       disabled>


                <input type="hidden"
                       name="coordinator_id"
                       id="coordinator-id"
                       value="{{ old('coordinator_id') }}">


                <input type="hidden"
                       name="operation"
                       id="coordinator-operation"
                       value="create">


                <div class="coordinator-form-grid">

                    {{-- الاسم الكامل --}}
                    <div class="coordinator-field">

                        <label for="coordinator-name">
                            الاسم الكامل *
                        </label>

                        <input type="text"
                               name="name"
                               id="coordinator-name"
                               value="{{ old('name') }}"
                               placeholder="أدخل اسم المنسق"
                               maxlength="255"
                               required>

                        @error('name')

                            <small style="color:#b83232;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- البريد الإلكتروني --}}
                    <div class="coordinator-field">

                        <label for="coordinator-email">
                            البريد الإلكتروني *
                        </label>

                        <input type="email"
                               name="email"
                               id="coordinator-email"
                               value="{{ old('email') }}"
                               placeholder="example@capstone.edu"
                               maxlength="255"
                               required>

                        @error('email')

                            <small style="color:#b83232;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- رقم الهاتف --}}
                    <div class="coordinator-field">

                        <label for="coordinator-phone">
                            رقم الهاتف
                        </label>

                        <input type="tel"
                               name="phone"
                               id="coordinator-phone"
                               value="{{ old('phone') }}"
                               placeholder="رقم الهاتف"
                               maxlength="20">

                        @error('phone')

                            <small style="color:#b83232;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- القسم الأكاديمي --}}
                    <div class="coordinator-field">

                        <label for="coordinator-department">
                            القسم الأكاديمي
                        </label>

                        <select name="department_id"
                                id="coordinator-department"
                                required>

                            <option value="">
                                اختر القسم الأكاديمي
                            </option>

                            @foreach($departments as $department)

                                <option
                                    value="{{ $department->id }}"
                                    data-assigned-to="{{ $department->coordinator?->id ?? '' }}"
                                    @selected(old('department_id') == $department->id)
                                    @disabled($department->coordinator !== null)
                                >

                                    {{ $department->name }}

                                    @if($department->coordinator)

                                        — مرتبط بمنسق

                                    @endif

                                </option>

                            @endforeach

                        </select>

                        @error('department_id')

                            <small style="color:#b83232;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- كلمة المرور --}}
                    <div class="coordinator-field">

                        <label for="coordinator-password">
                            كلمة المرور
                        </label>

                        <input type="password"
                               name="password"
                               id="coordinator-password"
                               placeholder="8 أحرف على الأقل"
                               autocomplete="new-password"
                               minlength="8"
                               maxlength="72"
                               required>

                        @error('password')

                            <small style="color:#b83232;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    {{-- تأكيد كلمة المرور --}}
                    <div class="coordinator-field">

                        <label for="coordinator-password-confirmation">
                            تأكيد كلمة المرور
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               id="coordinator-password-confirmation"
                               placeholder="أعد إدخال كلمة المرور"
                               autocomplete="new-password"
                               minlength="8"
                               maxlength="72"
                               required>

                    </div>


                    {{-- ملاحظة توضيحية --}}
                    <div class="coordinator-field full-width">

                        <p id="coordinator-form-hint"
                           style="background:#f8ecd9;
                                  color:#98652e;
                                  padding:14px;
                                  border-radius:10px;">

                            يتم إنشاء الحساب بدور منسق أكاديمي
                            وتفعيله تلقائياً عند الحفظ.

                        </p>

                    </div>

                </div>


                <div class="coordinator-modal-actions">

                    <button type="submit"
                            class="coordinator-save-button"
                            id="coordinator-save-button">

                        حفظ بيانات المنسق

                    </button>


                    <button type="button"
                            class="coordinator-cancel-button"
                            data-close-coordinator-modal>

                        إلغاء

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- نافذة عرض تفاصيل المنسق --}}
    <div class="coordinator-details-modal"
         id="coordinator-details-modal"
         hidden>

        <div class="coordinator-details-overlay"
             data-close-coordinator-details></div>


        <div class="coordinator-details-content">

            <div class="coordinator-details-header">

                <div>

                    <span class="coordinators-section-label">
                        الملف الأكاديمي
                    </span>

                    <h2 id="detail-coordinator-name">—</h2>

                </div>


                <button type="button"
                        class="coordinator-details-close"
                        data-close-coordinator-details>

                    ×

                </button>

            </div>


            <div class="coordinator-details-grid">

                <div>

                    <span>رقم المنسق</span>

                    <strong id="detail-coordinator-number">—</strong>

                </div>


                <div>

                    <span>القسم الأكاديمي</span>

                    <strong id="detail-coordinator-department">—</strong>

                </div>


                <div>

                    <span>البريد الإلكتروني</span>

                    <strong id="detail-coordinator-email"
                            dir="ltr">—</strong>

                </div>


                <div>

                    <span>رقم الهاتف</span>

                    <strong id="detail-coordinator-phone"
                            dir="ltr">—</strong>

                </div>


                <div>

                    <span>حالة الحساب</span>

                    <strong id="detail-coordinator-status">—</strong>

                </div>

            </div>


            {{-- الدفعات التابعة --}}
            <div class="coordinator-assigned-batches">

                <h3>الدفعات المرتبطة بالمنسق</h3>

                <div id="detail-coordinator-batches"></div>

            </div>

        </div>

    </div>


    {{-- نافذة إعادة تفعيل المنسق --}}
    <div class="coordinator-modal"
         id="coordinator-activate-modal"
         hidden>

        <div class="coordinator-modal-overlay"
             data-close-coordinator-activate></div>


        <div class="coordinator-modal-content">

            <div class="coordinator-modal-header">

                <div>

                    <span class="coordinators-section-label">
                        إدارة الحسابات
                    </span>

                    <h2>إعادة تفعيل حساب المنسق</h2>

                </div>


                <button type="button"
                        class="coordinator-modal-close"
                        data-close-coordinator-activate>

                    ×

                </button>

            </div>


            <form method="POST"
                  id="coordinator-activate-form">

                @csrf

                @method('PATCH')


                <input type="hidden"
                       name="operation"
                       value="activate">


                <input type="hidden"
                       name="coordinator_id"
                       id="activate-coordinator-id">


                <div class="coordinator-form-grid">

                    <div class="coordinator-field full-width">

                        <label>اسم المنسق</label>

                        <strong id="activate-coordinator-name">—</strong>

                    </div>


                    <div class="coordinator-field full-width">

                        <label for="activate-coordinator-department">

                            اختر القسم الأكاديمي المتاح *

                        </label>


                        <select name="department_id"
                                id="activate-coordinator-department"
                                required>

                            <option value="">
                                اختر القسم الأكاديمي
                            </option>

                            @foreach($departments as $department)

                                @if(!$department->coordinator)

                                    <option value="{{ $department->id }}"
                                        @selected(old('department_id') == $department->id)>

                                        {{ $department->name }}

                                    </option>

                                @endif

                            @endforeach

                        </select>

                        @error('department_id')

                            <small style="color:#b83232;">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    <div class="coordinator-field full-width">

                        <p style="background:#f8ecd9;
                                  color:#98652e;
                                  padding:14px;
                                  border-radius:10px;">

                            سيتم إعادة تفعيل الحساب وربطه بالقسم
                            المحدد مع الاحتفاظ ببيانات الحساب السابقة.

                        </p>

                    </div>

                </div>


                <div class="coordinator-modal-actions">

                    <button type="submit"
                            class="coordinator-save-button"
                            @disabled($availableDepartments === 0)>

                        تفعيل الحساب

                    </button>


                    <button type="button"
                            class="coordinator-cancel-button"
                            data-close-coordinator-activate>

                        إلغاء

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
