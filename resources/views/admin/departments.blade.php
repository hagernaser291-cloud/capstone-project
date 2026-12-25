
@extends('layouts.dashboard')

@section('title', 'Capstone | الأقسام الأكاديمية')

@section('content')

<div class="admin-departments-page" id="admin-departments-backend">

    {{-- عنوان الصفحة --}}
    <div class="admin-page-heading">
        <div>
            <span class="admin-page-eyebrow">
                إدارة الهيكل الأكاديمي
            </span>

            <h1>الأقسام الأكاديمية</h1>

            <p>
                إدارة الأقسام وتنظيم ارتباطها بالمنسقين والمشاريع الأكاديمية.
            </p>
        </div>

        <span class="admin-page-badge">
            <span></span>
            إدارة الأقسام
        </span>
    </div>

    {{-- رسائل النجاح والخطأ --}}
    @if(session('success'))
        <div role="status"
             style="background:#EAF0E4;color:#4B5A3C;padding:15px;border-radius:10px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div role="alert"
             style="background:#F8E5E1;color:#A33F32;padding:15px;border-radius:10px;margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div role="alert"
             style="background:#F8E5E1;color:#A33F32;padding:15px;border-radius:10px;margin-bottom:20px;">

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>
    @endif

    {{-- البطاقة الرئيسية --}}
    <section class="admin-departments-hero">

        <div class="admin-departments-hero-content">
            <span>التنظيم الأكاديمي</span>

            <h2>كل الأقسام الأكاديمية في مكان واحد</h2>

            <p>
                أضيفي الأقسام ونظمي بياناتها وارتباطها
                بالمنسقين لتسهيل إدارة مشاريع التخرج.
            </p>
        </div>

        <div class="admin-departments-hero-icon">
            🏛️
        </div>

    </section>

    {{-- الإحصائيات الحقيقية --}}
    <div class="admin-departments-stats">

        <div class="admin-department-stat">

            <span class="admin-stat-number"
                  id="departments-total">
                {{ $totalDepartments }}
            </span>

            <span class="admin-stat-label">
                إجمالي الأقسام
            </span>

            <span class="admin-stat-icon">🏢</span>

        </div>

        <div class="admin-department-stat">

            <span class="admin-stat-number"
                  id="departments-assigned">
                {{ $assignedDepartments }}
            </span>

            <span class="admin-stat-label">
                الأقسام المرتبطة بمنسق
            </span>

            <span class="admin-stat-icon">✓</span>

        </div>

        <div class="admin-department-stat">

            <span class="admin-stat-number"
                  id="departments-unassigned">
                {{ $unassignedDepartments }}
            </span>

            <span class="admin-stat-label">
                الأقسام غير المرتبطة بمنسق
            </span>

            <span class="admin-stat-icon">○</span>

        </div>

    </div>

    {{-- قائمة الأقسام --}}
    <section class="admin-departments-panel">

        <div class="admin-departments-panel-heading">

            <div>
                <span>الهيكل الأكاديمي</span>

                <h2>قائمة الأقسام</h2>

                <p>
                    يمكنك إضافة الأقسام وتعديل بياناتها وإدارتها.
                </p>
            </div>

            <button type="button"
                    class="admin-department-add-btn"
                    id="open-department-modal">

                <span>＋</span>
                إضافة قسم أكاديمي

            </button>

        </div>

        {{-- البحث والتصفية --}}
        <div class="admin-departments-filters">

            <div class="admin-department-search">

                <span>⌕</span>

                <input type="search"
                       id="department-search"
                       placeholder="ابحث عن اسم القسم أو رقمه...">

            </div>

            <select id="department-coordinator-filter">

                <option value="all">
                    جميع الأقسام
                </option>

                <option value="assigned">
                    الأقسام المرتبطة بمنسق
                </option>

                <option value="unassigned">
                    الأقسام غير المرتبطة بمنسق
                </option>

            </select>

        </div>

        {{-- جدول الأقسام --}}
        <div class="admin-departments-table-wrapper">

            <table class="admin-departments-table">

                <thead>
                    <tr>
                        <th>القسم الأكاديمي</th>
                        <th>رقم القسم</th>
                        <th>منسق القسم</th>
                        <th>وصف القسم</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody id="departments-table-body">

                    @foreach($departments as $department)

                        <tr data-department-id="{{ $department->id }}"
                            data-name="{{ $department->name }}"
                            data-coordinator="{{ $department->coordinator ? 'assigned' : 'unassigned' }}">

                            <td>
                                <strong>
                                    {{ $department->name }}
                                </strong>

                                <small>قسم أكاديمي</small>
                            </td>

                            <td>
                                <span class="department-code">
                                    {{ $department->id }}
                                </span>
                            </td>

                            <td>

                                @if($department->coordinator)

                                    {{ $department->coordinator->user->name ?? 'غير محدد' }}

                                @else

                                    <span class="department-status inactive">
                                        لم يتم التعيين
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $department->description }}
                            </td>

                            <td>

                                <div class="department-actions">

                                    {{-- تعديل القسم --}}
                                    <button type="button"
                                            data-edit-department="{{ $department->id }}"
                                            data-name="{{ $department->name }}"
                                            data-description="{{ $department->description }}"
                                            data-url="{{ route('admin.departments.update', $department) }}"
                                            title="تعديل">
                                        ✎
                                    </button>

                                    {{-- حذف القسم --}}
                                    <form method="POST"
                                          action="{{ route('admin.departments.destroy', $department) }}"
                                          data-delete-department-form>

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="حذف">
                                            ⌫
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

            {{-- الحالة الفارغة --}}
            <div class="admin-departments-empty"
                 id="departments-empty"
                 @if($departments->isNotEmpty()) hidden @endif>

                <span>⌕</span>

                <h3>لا توجد أقسام</h3>

                <p>
                    لا توجد أقسام مسجلة أو مطابقة لعملية البحث.
                </p>

            </div>

        </div>

    </section>

    {{-- نافذة إضافة وتعديل القسم --}}
    <div class="admin-department-modal"
         id="department-modal"
         hidden>

        <div class="admin-department-modal-overlay"
             data-close-department-modal>
        </div>

        <div class="admin-department-modal-content">

            <div class="admin-department-modal-heading">

                <div>
                    <span>بيانات القسم</span>

                    <h2 id="department-modal-title">
                        إضافة قسم جديد
                    </h2>
                </div>

                <button type="button"
                        data-close-department-modal
                        aria-label="إغلاق">
                    ×
                </button>

            </div>

            <form id="department-form"
                  method="POST"
                  action="{{ route('admin.departments.store') }}"
                  data-store-url="{{ route('admin.departments.store') }}">

                @csrf

                <input type="hidden"
                       id="department-method"
                       name="_method"
                       value="PUT"
                       disabled>

                <input type="hidden"
                       id="department-id"
                       name="department_id"
                       value="{{ old('department_id') }}">

                <div class="admin-department-form-grid">

                    {{-- اسم القسم --}}
                    <div class="admin-department-field full-width">

                        <label for="department-name">
                            اسم القسم
                        </label>

                        <input type="text"
                               id="department-name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="مثال: علوم الحاسوب"
                               maxlength="255"
                               required>

                    </div>

                    {{-- وصف القسم --}}
                    <div class="admin-department-field full-width">

                        <label for="department-description">
                            وصف القسم
                        </label>

                        <textarea id="department-description"
                                  name="description"
                                  rows="3"
                                  placeholder="نبذة مختصرة عن القسم الأكاديمي..."
                                  required>{{ old('description') }}</textarea>

                    </div>

                </div>

                <div class="admin-department-modal-actions">

                    <button type="button"
                            class="admin-department-cancel"
                            data-close-department-modal>
                        إلغاء
                    </button>

                    <button type="submit"
                            class="admin-department-save">
                        حفظ القسم
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection