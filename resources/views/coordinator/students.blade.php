
@extends('layouts.dashboard')

@section('title', 'إدارة الطلاب | Capstone')

@section('content')

<div class="coordinator-students-page" id="coordinator-students-page">

    {{-- عنوان الصفحة --}}
    <div class="coordinator-page-heading">

        <div>
            <span class="coordinator-eyebrow">إدارة البيانات الأكاديمية</span>

            <h1>إدارة الطلاب</h1>

            <p>
                إدارة بيانات الطلاب الأكاديمية وتسجيلهم وتنظيم ارتباطهم
                بالأقسام والدفعات الدراسية.
            </p>
        </div>

        <span class="coordinator-page-badge">
            <span></span>
            إدارة الطلاب
        </span>

    </div>


    {{-- بطاقة تعريفية رئيسية --}}
    <section class="students-hero">

        <div class="students-hero-content">

            <span class="students-hero-eyebrow">
                قاعدة بيانات الطلاب
            </span>

            <h2>جميع بيانات الطلاب في مكان واحد</h2>

            <p>
                أضف الطلاب يدوياً أو استورد بيانات الأكاديمية دفعة واحدة،
                وتابع تسجيلهم وتوزيعهم على الأقسام والدفعات.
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
                <strong id="students-total">4</strong>
            </div>

        </div>


        <div class="students-stat-card">

            <div class="students-stat-icon">✓</div>

            <div>
                <span>الطلاب النشطون</span>
                <strong id="students-active">3</strong>
            </div>

        </div>


        <div class="students-stat-card">

            <div class="students-stat-icon">Ⅱ</div>

            <div>
                <span>الحسابات الموقوفة</span>
                <strong id="students-inactive">1</strong>
            </div>

        </div>


        <div class="students-stat-card">

            <div class="students-stat-icon">▦</div>

            <div>
                <span>الأقسام المرتبطة</span>
                <strong id="students-departments">2</strong>
            </div>

        </div>

    </section>


    {{-- إدارة وإضافة الطلاب --}}
    <section class="students-management-card">

        <div class="students-section-heading">

            <div>
                <span class="students-section-eyebrow">
                    إدارة السجلات الأكاديمية
                </span>

                <h2>قائمة الطلاب</h2>

                <p>
                    يمكنك إضافة الطلاب وتعديل بياناتهم واستيراد سجلات الأكاديمية.
                </p>
            </div>

            <button type="button"
                    class="students-primary-btn"
                    id="open-student-modal">

                <span>＋</span>
                إضافة طالب جديد

            </button>

        </div>


        {{-- أدوات الاستيراد والتصدير --}}
        <div class="students-import-export">

            <div class="students-import-info">

                <div class="students-import-icon">📁</div>

                <div>
                    <strong>إدارة بيانات الأكاديمية</strong>

                    <p>
                        استيراد أو تصدير بيانات الطلاب باستخدام ملفات Excel وCSV.
                    </p>
                </div>

            </div>


            <div class="students-file-actions">

                <button type="button"
                        class="students-import-btn"
                        id="open-student-import">

                    <span>↑</span>
                    استيراد ملف

                </button>


                <button type="button"
                        class="students-export-btn"
                        id="export-students-btn">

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

                <option value="">جميع الأقسام</option>

                <option value="علوم الحاسوب">علوم الحاسوب</option>

                <option value="تقنية المعلومات">تقنية المعلومات</option>

            </select>


            <select id="student-batch-filter">

                <option value="">جميع الدفعات</option>

                <option value="دفعة 2025">دفعة 2025</option>

                <option value="دفعة 2026">دفعة 2026</option>

                <option value="دفعة 2027">دفعة 2027</option>

            </select>


            <select id="student-status-filter">

                <option value="">جميع الحالات</option>

                <option value="active">نشط</option>

                <option value="inactive">موقوف</option>

            </select>

        </div>


        <div class="students-results-info">

            <span id="students-results">
                عرض 4 من أصل 4 طلاب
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


                    {{-- الطالب الأول --}}
                    <tr
                        data-student-id="1"
                        data-student-name="أحمد محمد علي"
                        data-student-number="2026001"
                        data-student-email="ahmed@example.com"
                        data-student-phone="777123456"
                        data-student-department="علوم الحاسوب"
                        data-student-batch="دفعة 2026"
                        data-student-year="2026 / 2027"
                        data-student-status="active"
                    >

                        <td>
                            <div class="students-name-cell">

                                <div class="students-avatar">أ</div>

                                <strong>أحمد محمد علي</strong>

                            </div>
                        </td>

                        <td>2026001</td>

                        <td>ahmed@example.com</td>

                        <td>علوم الحاسوب</td>

                        <td>دفعة 2026</td>

                        <td>2026 / 2027</td>

                        <td>
                            <span class="student-status active">
                                نشط
                            </span>
                        </td>

                        <td>
                            <div class="students-actions">

                                <button type="button"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        data-action="toggle"
                                        title="إيقاف الحساب">
                                    Ⅱ
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- الطالب الثاني --}}
                    <tr
                        data-student-id="2"
                        data-student-name="سارة علي أحمد"
                        data-student-number="2026002"
                        data-student-email="sara@example.com"
                        data-student-phone="777654321"
                        data-student-department="تقنية المعلومات"
                        data-student-batch="دفعة 2026"
                        data-student-year="2026 / 2027"
                        data-student-status="active"
                    >

                        <td>
                            <div class="students-name-cell">

                                <div class="students-avatar">س</div>

                                <strong>سارة علي أحمد</strong>

                            </div>
                        </td>

                        <td>2026002</td>

                        <td>sara@example.com</td>

                        <td>تقنية المعلومات</td>

                        <td>دفعة 2026</td>

                        <td>2026 / 2027</td>

                        <td>
                            <span class="student-status active">
                                نشط
                            </span>
                        </td>

                        <td>
                            <div class="students-actions">

                                <button type="button"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        data-action="toggle"
                                        title="إيقاف الحساب">
                                    Ⅱ
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- الطالب الثالث --}}
                    <tr
                        data-student-id="3"
                        data-student-name="محمد خالد حسن"
                        data-student-number="2025003"
                        data-student-email="mohammed@example.com"
                        data-student-phone="777987654"
                        data-student-department="علوم الحاسوب"
                        data-student-batch="دفعة 2025"
                        data-student-year="2025 / 2026"
                        data-student-status="inactive"
                    >

                        <td>
                            <div class="students-name-cell">

                                <div class="students-avatar">م</div>

                                <strong>محمد خالد حسن</strong>

                            </div>
                        </td>

                        <td>2025003</td>

                        <td>mohammed@example.com</td>

                        <td>علوم الحاسوب</td>

                        <td>دفعة 2025</td>

                        <td>2025 / 2026</td>

                        <td>
                            <span class="student-status inactive">
                                موقوف
                            </span>
                        </td>

                        <td>
                            <div class="students-actions">

                                <button type="button"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        data-action="toggle"
                                        title="تفعيل الحساب">
                                    ▶
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- الطالب الرابع --}}
                    <tr
                        data-student-id="4"
                        data-student-name="هدى عبدالله صالح"
                        data-student-number="2027004"
                        data-student-email="huda@example.com"
                        data-student-phone="777456789"
                        data-student-department="تقنية المعلومات"
                        data-student-batch="دفعة 2027"
                        data-student-year="2026 / 2027"
                        data-student-status="active"
                    >

                        <td>
                            <div class="students-name-cell">

                                <div class="students-avatar">هـ</div>

                                <strong>هدى عبدالله صالح</strong>

                            </div>
                        </td>

                        <td>2027004</td>

                        <td>huda@example.com</td>

                        <td>تقنية المعلومات</td>

                        <td>دفعة 2027</td>

                        <td>2026 / 2027</td>

                        <td>
                            <span class="student-status active">
                                نشط
                            </span>
                        </td>

                        <td>
                            <div class="students-actions">

                                <button type="button"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        data-action="toggle"
                                        title="إيقاف الحساب">
                                    Ⅱ
                                </button>

                            </div>
                        </td>

                    </tr>


                </tbody>

            </table>

        </div>


        {{-- حالة عدم وجود نتائج --}}
        <div class="students-empty-state" id="students-empty" hidden>

            <div>🔍</div>

            <h3>لا توجد نتائج</h3>

            <p>لم نعثر على طلاب يطابقون معايير البحث.</p>

        </div>


    </section>


    {{-- =====================================
         نافذة إضافة وتعديل طالب
    ====================================== --}}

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


            <form id="student-form">

                <input type="hidden" id="student-id">


                <div class="students-form-grid">


                    <div class="students-form-group">

                        <label for="student-full-name">
                            الاسم الرباعي *
                        </label>

                        <input type="text"
                               id="student-full-name"
                               placeholder="أدخل اسم الطالب الرباعي"
                               required>

                    </div>


                    <div class="students-form-group">

                        <label for="student-university-id">
                            الرقم الجامعي *
                        </label>

                        <input type="text"
                               id="student-university-id"
                               placeholder="مثال: 2026001"
                               required>

                    </div>


                    <div class="students-form-group">

                        <label for="student-email">
                            البريد الإلكتروني *
                        </label>

                        <input type="email"
                               id="student-email"
                               placeholder="student@example.com"
                               required>

                    </div>


                    <div class="students-form-group">

                        <label for="student-phone">
                            رقم الهاتف *
                        </label>

                        <input type="tel"
                               id="student-phone"
                               placeholder="رقم الهاتف"
                               required>

                    </div>


                    <div class="students-form-group">

                        <label for="student-department">
                            القسم الأكاديمي *
                        </label>

                        <select id="student-department" required>

                            <option value="">اختر القسم</option>

                            <option value="علوم الحاسوب">
                                علوم الحاسوب
                            </option>

                            <option value="تقنية المعلومات">
                                تقنية المعلومات
                            </option>

                        </select>

                    </div>


                    <div class="students-form-group">

                        <label for="student-batch">
                            الدفعة *
                        </label>

                        <select id="student-batch" required>

                            <option value="">اختر الدفعة</option>

                            <option value="دفعة 2025">
                                دفعة 2025
                            </option>

                            <option value="دفعة 2026">
                                دفعة 2026
                            </option>

                            <option value="دفعة 2027">
                                دفعة 2027
                            </option>

                        </select>

                    </div>


                    <div class="students-form-group">

                        <label for="student-academic-year">
                            العام الدراسي *
                        </label>

                        <select id="student-academic-year" required>

                            <option value="">اختر العام الدراسي</option>

                            <option value="2025 / 2026">
                                2025 / 2026
                            </option>

                            <option value="2026 / 2027">
                                2026 / 2027
                            </option>

                            <option value="2027 / 2028">
                                2027 / 2028
                            </option>

                        </select>

                    </div>


                    <div class="students-form-group">

                        <label for="student-status">
                            حالة الحساب
                        </label>

                        <select id="student-status">

                            <option value="active">نشط</option>

                            <option value="inactive">موقوف</option>

                        </select>

                    </div>


                </div>


                <div class="students-modal-actions">

                    <button type="button"
                            class="students-cancel-btn"
                            data-close-student-modal>
                        إلغاء
                    </button>

                    <button type="submit"
                            class="students-save-btn">
                        حفظ بيانات الطالب
                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================
         نافذة استيراد ملف الطلاب
    ====================================== --}}

    <div class="students-modal-overlay"
         id="student-import-modal"
         hidden>

        <div class="students-modal students-import-modal">

            <div class="students-modal-header">

                <div>
                    <span>استيراد البيانات الأكاديمية</span>

                    <h2>استيراد بيانات الطلاب</h2>
                </div>

                <button type="button"
                        data-close-student-import
                        aria-label="إغلاق">
                    ×
                </button>

            </div>


            <form id="student-import-form">

                <div class="students-import-guide">

                    <div class="students-import-guide-icon">
                        📊
                    </div>

                    <h3>أضف بيانات الأكاديمية بسهولة</h3>

                    <p>
                        قم برفع ملف يحتوي على بيانات الطلاب لاستيرادها
                        إلى المنصة دفعة واحدة.
                    </p>

                    <button type="button"
                            id="download-students-template"
                            class="students-template-btn">

                        ↓ تحميل نموذج Excel

                    </button>

                </div>


                <div class="students-upload-area">

                    <input type="file"
                           id="student-import-file"
                           accept=".xlsx,.xls,.csv"
                           hidden>

                    <label for="student-import-file"
                           class="students-upload-label">

                        <span class="students-upload-icon">
                            ↑
                        </span>

                        <strong>اختر ملف الطلاب</strong>

                        <small>
                            Excel أو CSV
                        </small>

                        <span id="student-selected-file">
                            لم يتم اختيار ملف بعد
                        </span>

                    </label>

                </div>


                <div class="students-import-notice">

                    <strong>ملاحظة مهمة</strong>

                    <p>
                        يجب أن يحتوي الملف على الاسم الرباعي،
                        الرقم الجامعي، البريد الإلكتروني، رقم الهاتف،
                        القسم، الدفعة، والعام الدراسي.
                    </p>

                </div>


                <div id="student-import-summary"
                     class="students-import-summary"
                     hidden>
                </div>


                <div class="students-modal-actions">

                    <button type="button"
                            class="students-cancel-btn"
                            data-close-student-import>
                        إلغاء
                    </button>

                    <button type="submit"
                            class="students-save-btn"
                            id="confirm-student-import">
                        استيراد بيانات الطلاب
                    </button>

                </div>

            </form>

        </div>

    </div>


</div>

@endsection
