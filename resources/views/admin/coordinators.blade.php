
@extends('layouts.dashboard')

@section('title', 'Capstone | إدارة المنسقين')

@section('content')

<div class="coordinators-page" id="coordinators-page">

    {{-- عنوان الصفحة --}}
    <div class="coordinators-header">

        <div>
            <span class="coordinators-eyebrow">إدارة الكادر الأكاديمي</span>

            <h1>المنسقون الأكاديميون</h1>

            <p>
                إدارة بيانات المنسقين وربطهم بالأقسام الأكاديمية ومتابعة الدفعات التابعة لهم.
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
                أضيفي المنسقين الأكاديميين، وحددي الأقسام المسؤولين عنها،
                وتابعي الدفعات والمشاريع المرتبطة بكل منسق.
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
                <strong id="coordinators-total">3</strong>
            </div>

            <div class="coordinator-stat-icon">
                <span>👥</span>
            </div>

        </div>


        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>المنسقون النشطون</span>
                <strong id="coordinators-active">2</strong>
            </div>

            <div class="coordinator-stat-icon green">
                <span>✓</span>
            </div>

        </div>


        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>الحسابات الموقوفة</span>
                <strong id="coordinators-inactive">1</strong>
            </div>

            <div class="coordinator-stat-icon orange">
                <span>Ⅱ</span>
            </div>

        </div>


        <div class="coordinator-stat-card">

            <div class="coordinator-stat-info">
                <span>الأقسام المرتبطة</span>
                <strong id="coordinators-departments">3</strong>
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
                    id="open-coordinator-modal">

                <span>＋</span>
                إضافة منسق جديد

            </button>

        </div>


        {{-- البحث والتصفية --}}
        <div class="coordinators-filters">

            <div class="coordinators-search">

                <span>⌕</span>

                <input
                    type="search"
                    id="coordinator-search"
                    placeholder="ابحث باسم المنسق أو الرقم الوظيفي..."
                >

            </div>


            <select id="coordinator-department-filter">

                <option value="">جميع الأقسام</option>

                <option value="علوم الحاسوب">علوم الحاسوب</option>

                <option value="تقنية المعلومات">تقنية المعلومات</option>

                <option value="نظم المعلومات">نظم المعلومات</option>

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
                        <th>الرقم الوظيفي</th>
                        <th>القسم الأكاديمي</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الهاتف</th>
                        <th>الدفعات التابعة</th>
                        <th>حالة الحساب</th>
                        <th>الإجراءات</th>
                    </tr>

                </thead>


                <tbody id="coordinators-table-body">


                    {{-- المنسق الأول --}}
                    <tr
                        data-coordinator-id="1"
                        data-name="د. أحمد محمد"
                        data-employee-number="EMP-001"
                        data-department="علوم الحاسوب"
                        data-email="ahmed@capstone.test"
                        data-phone="777000001"
                        data-batches="دفعة 2026"
                        data-status="active"
                        data-notes=""
                    >

                        <td>
                            <div class="coordinator-name-cell">

                                <div class="coordinator-avatar">
                                    أ
                                </div>

                                <div>
                                    <strong>د. أحمد محمد</strong>
                                    <small>منسق أكاديمي</small>
                                </div>

                            </div>
                        </td>

                        <td>EMP-001</td>

                        <td>علوم الحاسوب</td>

                        <td>ahmed@capstone.test</td>

                        <td>777000001</td>

                        <td>
                            <span class="coordinator-batches-count">
                                1 دفعة
                            </span>
                        </td>

                        <td>
                            <span class="coordinator-status active">
                                نشط
                            </span>
                        </td>

                        <td>
                            <div class="coordinator-actions">

                                <button type="button"
                                        class="coordinator-action view"
                                        data-action="view"
                                        title="عرض التفاصيل">
                                    ◉
                                </button>

                                <button type="button"
                                        class="coordinator-action edit"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        class="coordinator-action toggle"
                                        data-action="toggle"
                                        title="إيقاف الحساب">
                                    Ⅱ
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- المنسق الثاني --}}
                    <tr
                        data-coordinator-id="2"
                        data-name="د. خالد علي"
                        data-employee-number="EMP-002"
                        data-department="تقنية المعلومات"
                        data-email="khaled@capstone.test"
                        data-phone="777000002"
                        data-batches="دفعة 2027"
                        data-status="active"
                        data-notes=""
                    >

                        <td>
                            <div class="coordinator-name-cell">

                                <div class="coordinator-avatar">
                                    خ
                                </div>

                                <div>
                                    <strong>د. خالد علي</strong>
                                    <small>منسق أكاديمي</small>
                                </div>

                            </div>
                        </td>

                        <td>EMP-002</td>

                        <td>تقنية المعلومات</td>

                        <td>khaled@capstone.test</td>

                        <td>777000002</td>

                        <td>
                            <span class="coordinator-batches-count">
                                1 دفعة
                            </span>
                        </td>

                        <td>
                            <span class="coordinator-status active">
                                نشط
                            </span>
                        </td>

                        <td>
                            <div class="coordinator-actions">

                                <button type="button"
                                        class="coordinator-action view"
                                        data-action="view"
                                        title="عرض التفاصيل">
                                    ◉
                                </button>

                                <button type="button"
                                        class="coordinator-action edit"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        class="coordinator-action toggle"
                                        data-action="toggle"
                                        title="إيقاف الحساب">
                                    Ⅱ
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- المنسق الثالث --}}
                    <tr
                        data-coordinator-id="3"
                        data-name="د. محمد عبدالله"
                        data-employee-number="EMP-003"
                        data-department="نظم المعلومات"
                        data-email="mohammed@capstone.test"
                        data-phone="777000003"
                        data-batches="دفعة 2025"
                        data-status="inactive"
                        data-notes=""
                    >

                        <td>
                            <div class="coordinator-name-cell">

                                <div class="coordinator-avatar">
                                    م
                                </div>

                                <div>
                                    <strong>د. محمد عبدالله</strong>
                                    <small>منسق أكاديمي</small>
                                </div>

                            </div>
                        </td>

                        <td>EMP-003</td>

                        <td>نظم المعلومات</td>

                        <td>mohammed@capstone.test</td>

                        <td>777000003</td>

                        <td>
                            <span class="coordinator-batches-count">
                                1 دفعة
                            </span>
                        </td>

                        <td>
                            <span class="coordinator-status inactive">
                                موقوف
                            </span>
                        </td>

                        <td>
                            <div class="coordinator-actions">

                                <button type="button"
                                        class="coordinator-action view"
                                        data-action="view"
                                        title="عرض التفاصيل">
                                    ◉
                                </button>

                                <button type="button"
                                        class="coordinator-action edit"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        class="coordinator-action toggle"
                                        data-action="toggle"
                                        title="تفعيل الحساب">
                                    ▶
                                </button>

                            </div>
                        </td>

                    </tr>


                </tbody>

            </table>


            {{-- حالة عدم وجود نتائج --}}
            <div class="coordinators-empty"
                 id="coordinators-empty"
                 hidden>

                <span>⌕</span>

                <h3>لا يوجد منسقون</h3>

                <p>
                    لم يتم العثور على منسقين مطابقين لعملية البحث.
                </p>

            </div>

        </div>


        <div class="coordinators-table-footer">

            <span id="coordinators-results">
                عرض 3 منسقين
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


            <form id="coordinator-form">

                <input type="hidden" id="coordinator-id">


                <div class="coordinator-form-grid">


                    <div class="coordinator-field">

                        <label for="coordinator-name">
                            الاسم الكامل
                        </label>

                        <input
                            type="text"
                            id="coordinator-name"
                            placeholder="أدخل اسم المنسق"
                            required
                        >

                    </div>


                    <div class="coordinator-field">

                        <label for="coordinator-employee-number">
                            الرقم الوظيفي
                        </label>

                        <input
                            type="text"
                            id="coordinator-employee-number"
                            placeholder="مثال: EMP-004"
                            required
                        >

                    </div>


                    <div class="coordinator-field">

                        <label for="coordinator-email">
                            البريد الإلكتروني
                        </label>

                        <input
                            type="email"
                            id="coordinator-email"
                            placeholder="example@capstone.edu"
                            required
                        >

                    </div>


                    <div class="coordinator-field">

                        <label for="coordinator-phone">
                            رقم الهاتف
                        </label>

                        <input
                            type="tel"
                            id="coordinator-phone"
                            placeholder="رقم الهاتف"
                            required
                        >

                    </div>


                    <div class="coordinator-field">

                        <label for="coordinator-department">
                            القسم الأكاديمي
                        </label>

                        <select id="coordinator-department" required>

                            <option value="">اختر القسم الأكاديمي</option>

                            <option value="علوم الحاسوب">
                                علوم الحاسوب
                            </option>

                            <option value="تقنية المعلومات">
                                تقنية المعلومات
                            </option>

                            <option value="نظم المعلومات">
                                نظم المعلومات
                            </option>

                        </select>

                    </div>


                    <div class="coordinator-field">

                        <label for="coordinator-status">
                            حالة الحساب
                        </label>

                        <select id="coordinator-status" required>

                            <option value="active">نشط</option>

                            <option value="inactive">موقوف</option>

                        </select>

                    </div>


                    <div class="coordinator-field full-width">

                        <label for="coordinator-notes">
                            ملاحظات إضافية
                        </label>

                        <textarea
                            id="coordinator-notes"
                            rows="3"
                            placeholder="أضيفي أي ملاحظات متعلقة بالمنسق..."
                        ></textarea>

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

                    <h2 id="detail-coordinator-name">
                        د. أحمد محمد
                    </h2>

                </div>

                <button type="button"
                        class="coordinator-details-close"
                        data-close-coordinator-details>
                    ×
                </button>

            </div>


            <div class="coordinator-details-grid">

                <div>
                    <span>الرقم الوظيفي</span>
                    <strong id="detail-coordinator-number">EMP-001</strong>
                </div>

                <div>
                    <span>القسم الأكاديمي</span>
                    <strong id="detail-coordinator-department">علوم الحاسوب</strong>
                </div>

                <div>
                    <span>البريد الإلكتروني</span>
                    <strong id="detail-coordinator-email">ahmed@capstone.test</strong>
                </div>

                <div>
                    <span>رقم الهاتف</span>
                    <strong id="detail-coordinator-phone">777000001</strong>
                </div>

                <div>
                    <span>حالة الحساب</span>
                    <strong id="detail-coordinator-status">نشط</strong>
                </div>

            </div>


            {{-- الدفعات التابعة للمنسق --}}
            <div class="coordinator-assigned-batches">

                <h3>الدفعات المرتبطة بالمنسق</h3>

                <div id="detail-coordinator-batches">
                    <span class="coordinator-batch-tag">
                        دفعة 2026
                    </span>
                </div>

            </div>


            {{-- الملاحظات --}}
            <div class="coordinator-details-notes">

                <h3>ملاحظات</h3>

                <p id="detail-coordinator-notes">
                    لا توجد ملاحظات إضافية.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
