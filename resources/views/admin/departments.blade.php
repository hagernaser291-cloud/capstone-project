
@extends('layouts.dashboard')

@section('title', 'Capstone | الأقسام الأكاديمية')

@section('content')

<div class="admin-departments-page" id="admin-departments-page">

    {{-- عنوان الصفحة --}}
    <div class="admin-page-heading">
        <div>
            <span class="admin-page-eyebrow">إدارة الهيكل الأكاديمي</span>
            <h1>الأقسام الأكاديمية</h1>
            <p>إدارة الأقسام وتنظيم ارتباطها بالمنسقين والمشاريع الأكاديمية.</p>
        </div>

        <span class="admin-page-badge">
            <span></span>
            إدارة الأقسام
        </span>
    </div>

    {{-- البطاقة الرئيسية --}}
    <section class="admin-departments-hero">
        <div class="admin-departments-hero-content">
            <span>التنظيم الأكاديمي</span>
            <h2>كل الأقسام الأكاديمية في مكان واحد</h2>
            <p>
                أضيفي الأقسام ونظمي بياناتها ورؤساءها،
                لتسهيل إدارة مشاريع التخرج وتوزيع المنسقين.
            </p>
        </div>

        <div class="admin-departments-hero-icon">
            🏛️
        </div>
    </section>

    {{-- الإحصائيات --}}
    <div class="admin-departments-stats">

        <div class="admin-department-stat">
            <span class="admin-stat-number" id="departments-total">3</span>
            <span class="admin-stat-label">إجمالي الأقسام</span>
            <span class="admin-stat-icon">🏢</span>
        </div>

        <div class="admin-department-stat">
            <span class="admin-stat-number" id="departments-active">3</span>
            <span class="admin-stat-label">الأقسام النشطة</span>
            <span class="admin-stat-icon">✓</span>
        </div>

        <div class="admin-department-stat">
            <span class="admin-stat-number" id="departments-inactive">0</span>
            <span class="admin-stat-label">الأقسام غير النشطة</span>
            <span class="admin-stat-icon">○</span>
        </div>

    </div>

    {{-- قائمة الأقسام --}}
    <section class="admin-departments-panel">

        <div class="admin-departments-panel-heading">

            <div>
                <span>الهيكل الأكاديمي</span>
                <h2>قائمة الأقسام</h2>
                <p>يمكنك إضافة الأقسام وتعديل بياناتها وإدارة حالتها.</p>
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
                       placeholder="ابحث عن اسم القسم أو رمزه...">
            </div>

            <select id="department-status-filter">
                <option value="all">جميع الأقسام</option>
                <option value="active">الأقسام النشطة</option>
                <option value="inactive">الأقسام غير النشطة</option>
            </select>

        </div>

        {{-- جدول الأقسام --}}
        <div class="admin-departments-table-wrapper">

            <table class="admin-departments-table">

                <thead>
                    <tr>
                        <th>القسم الأكاديمي</th>
                        <th>رمز القسم</th>
                        <th>رئيس القسم</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody id="departments-table-body">

                    <tr data-department-id="1">
                        <td>
                            <strong>علوم الحاسوب</strong>
                            <small>قسم أكاديمي</small>
                        </td>
                        <td><span class="department-code">CS</span></td>
                        <td>د. أحمد محمد</td>
                        <td>
                            <span class="department-status active">نشط</span>
                        </td>
                        <td>
                            <div class="department-actions">
                                <button type="button"
                                        data-edit-department="1"
                                        title="تعديل">✎</button>
                                <button type="button"
                                        data-delete-department="1"
                                        title="حذف">⌫</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-department-id="2">
                        <td>
                            <strong>تقنية المعلومات</strong>
                            <small>قسم أكاديمي</small>
                        </td>
                        <td><span class="department-code">IT</span></td>
                        <td>د. خالد علي</td>
                        <td>
                            <span class="department-status active">نشط</span>
                        </td>
                        <td>
                            <div class="department-actions">
                                <button type="button"
                                        data-edit-department="2"
                                        title="تعديل">✎</button>
                                <button type="button"
                                        data-delete-department="2"
                                        title="حذف">⌫</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-department-id="3">
                        <td>
                            <strong>نظم المعلومات</strong>
                            <small>قسم أكاديمي</small>
                        </td>
                        <td><span class="department-code">IS</span></td>
                        <td>د. محمد عبدالله</td>
                        <td>
                            <span class="department-status active">نشط</span>
                        </td>
                        <td>
                            <div class="department-actions">
                                <button type="button"
                                        data-edit-department="3"
                                        title="تعديل">✎</button>
                                <button type="button"
                                        data-delete-department="3"
                                        title="حذف">⌫</button>
                            </div>
                        </td>
                    </tr>

                </tbody>

            </table>

            <div class="admin-departments-empty" id="departments-empty" hidden>
                <span>⌕</span>
                <h3>لا توجد أقسام</h3>
                <p>لم يتم العثور على أقسام مطابقة لعملية البحث.</p>
            </div>

        </div>

    </section>

    {{-- نافذة إضافة وتعديل القسم --}}
    <div class="admin-department-modal"
         id="department-modal"
         hidden>

        <div class="admin-department-modal-overlay"
             data-close-department-modal></div>

        <div class="admin-department-modal-content">

            <div class="admin-department-modal-heading">
                <div>
                    <span>بيانات القسم</span>
                    <h2 id="department-modal-title">إضافة قسم جديد</h2>
                </div>

                <button type="button"
                        data-close-department-modal
                        aria-label="إغلاق">×</button>
            </div>

            <form id="department-form">

                <input type="hidden" id="department-id">

                <div class="admin-department-form-grid">

                    <div class="admin-department-field">
                        <label for="department-name">اسم القسم</label>
                        <input type="text"
                               id="department-name"
                               placeholder="مثال: علوم الحاسوب"
                               required>
                    </div>

                    <div class="admin-department-field">
                        <label for="department-code">رمز القسم</label>
                        <input type="text"
                               id="department-code"
                               placeholder="مثال: CS"
                               required>
                    </div>

                    <div class="admin-department-field">
                        <label for="department-head">رئيس القسم</label>
                        <input type="text"
                               id="department-head"
                               placeholder="اسم رئيس القسم">
                    </div>

                    <div class="admin-department-field">
                        <label for="department-status">حالة القسم</label>
                        <select id="department-status">
                            <option value="active">نشط</option>
                            <option value="inactive">غير نشط</option>
                        </select>
                    </div>

                    <div class="admin-department-field full-width">
                        <label for="department-description">وصف القسم</label>
                        <textarea id="department-description"
                                  rows="3"
                                  placeholder="نبذة مختصرة عن القسم الأكاديمي..."></textarea>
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
