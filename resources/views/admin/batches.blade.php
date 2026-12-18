
@extends('layouts.dashboard')

@section('title', 'Capstone | إدارة الدفعات الطلابية')

@section('content')

<div class="batches-page" id="batches-page">

    {{-- عنوان الصفحة --}}
    <div class="batches-header">

        <div>
            <span class="batches-eyebrow">إدارة الهيكل الأكاديمي</span>

            <h1>الدفعات الطلابية</h1>

            <p>
                تنظيم دفعات الطلاب ومتابعة ارتباطها بالأقسام والأعوام الدراسية والمنسقين.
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
                أنشئي الدفعات الأكاديمية، وحددي القسم والعام الدراسي
                والمنسق المسؤول، وتابعي أعداد الطلاب ومواعيد التخرج.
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
                <strong id="batches-total">3</strong>
            </div>

            <div class="batch-stat-icon">
                <span>▤</span>
            </div>

        </div>


        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>الدفعات النشطة</span>
                <strong id="batches-active">2</strong>
            </div>

            <div class="batch-stat-icon green">
                <span>✓</span>
            </div>

        </div>


        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>إجمالي الطلاب</span>
                <strong id="batches-students">75</strong>
            </div>

            <div class="batch-stat-icon orange">
                <span>👥</span>
            </div>

        </div>


        <div class="batch-stat-card">

            <div class="batch-stat-info">
                <span>الدفعات المكتملة</span>
                <strong id="batches-completed">1</strong>
            </div>

            <div class="batch-stat-icon completed">
                <span>★</span>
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
                    id="open-batch-modal">

                <span>＋</span>
                إضافة دفعة جديدة

            </button>

        </div>


        {{-- البحث والتصفية --}}
        <div class="batches-filters">

            <div class="batches-search">

                <span>⌕</span>

                <input
                    type="search"
                    id="batch-search"
                    placeholder="ابحث باسم الدفعة أو القسم..."
                >

            </div>


            <select id="batch-department-filter">

                <option value="">جميع الأقسام</option>

                <option value="علوم الحاسوب">علوم الحاسوب</option>

                <option value="تقنية المعلومات">تقنية المعلومات</option>

                <option value="نظم المعلومات">نظم المعلومات</option>

            </select>


            <select id="batch-status-filter">

                <option value="">جميع الحالات</option>

                <option value="active">نشطة</option>

                <option value="completed">مكتملة</option>

                <option value="suspended">موقوفة</option>

            </select>

        </div>


        {{-- جدول الدفعات --}}
        <div class="batches-table-wrapper">

            <table class="batches-table">

                <thead>

                    <tr>
                        <th>الدفعة الطلابية</th>
                        <th>القسم الأكاديمي</th>
                        <th>عام الالتحاق</th>
                        <th>التخرج المتوقع</th>
                        <th>المنسق الأكاديمي</th>
                        <th>عدد الطلاب</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>

                </thead>


                <tbody id="batches-table-body">


                    {{-- الدفعة الأولى --}}
                    <tr
                        data-batch-id="1"
                        data-department="علوم الحاسوب"
                        data-status="active"
                        data-name="دفعة 2026"
                        data-start="2022 / 2023"
                        data-graduation="2026"
                        data-coordinator="د. أحمد محمد"
                        data-students="30"
                    >

                        <td>
                            <div class="batch-name-cell">
                                <strong>دفعة 2026</strong>
                                <small>BATCH-2026</small>
                            </div>
                        </td>

                        <td>علوم الحاسوب</td>

                        <td>2022 / 2023</td>

                        <td>2026</td>

                        <td>د. أحمد محمد</td>

                        <td>
                            <span class="batch-student-count">30 طالباً</span>
                        </td>

                        <td>
                            <span class="batch-status active">
                                نشطة
                            </span>
                        </td>

                        <td>
                            <div class="batch-actions">

                                <button type="button"
                                        class="batch-action view"
                                        data-action="view"
                                        title="عرض التفاصيل">
                                    ◉
                                </button>

                                <button type="button"
                                        class="batch-action edit"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        class="batch-action delete"
                                        data-action="delete"
                                        title="حذف">
                                    ×
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- الدفعة الثانية --}}
                    <tr
                        data-batch-id="2"
                        data-department="تقنية المعلومات"
                        data-status="active"
                        data-name="دفعة 2027"
                        data-start="2023 / 2024"
                        data-graduation="2027"
                        data-coordinator="د. خالد علي"
                        data-students="25"
                    >

                        <td>
                            <div class="batch-name-cell">
                                <strong>دفعة 2027</strong>
                                <small>BATCH-2027</small>
                            </div>
                        </td>

                        <td>تقنية المعلومات</td>

                        <td>2023 / 2024</td>

                        <td>2027</td>

                        <td>د. خالد علي</td>

                        <td>
                            <span class="batch-student-count">25 طالباً</span>
                        </td>

                        <td>
                            <span class="batch-status active">
                                نشطة
                            </span>
                        </td>

                        <td>
                            <div class="batch-actions">

                                <button type="button"
                                        class="batch-action view"
                                        data-action="view"
                                        title="عرض التفاصيل">
                                    ◉
                                </button>

                                <button type="button"
                                        class="batch-action edit"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        class="batch-action delete"
                                        data-action="delete"
                                        title="حذف">
                                    ×
                                </button>

                            </div>
                        </td>

                    </tr>


                    {{-- الدفعة الثالثة --}}
                    <tr
                        data-batch-id="3"
                        data-department="نظم المعلومات"
                        data-status="completed"
                        data-name="دفعة 2025"
                        data-start="2021 / 2022"
                        data-graduation="2025"
                        data-coordinator="د. محمد عبدالله"
                        data-students="20"
                    >

                        <td>
                            <div class="batch-name-cell">
                                <strong>دفعة 2025</strong>
                                <small>BATCH-2025</small>
                            </div>
                        </td>

                        <td>نظم المعلومات</td>

                        <td>2021 / 2022</td>

                        <td>2025</td>

                        <td>د. محمد عبدالله</td>

                        <td>
                            <span class="batch-student-count">20 طالباً</span>
                        </td>

                        <td>
                            <span class="batch-status completed">
                                مكتملة
                            </span>
                        </td>

                        <td>
                            <div class="batch-actions">

                                <button type="button"
                                        class="batch-action view"
                                        data-action="view"
                                        title="عرض التفاصيل">
                                    ◉
                                </button>

                                <button type="button"
                                        class="batch-action edit"
                                        data-action="edit"
                                        title="تعديل">
                                    ✎
                                </button>

                                <button type="button"
                                        class="batch-action delete"
                                        data-action="delete"
                                        title="حذف">
                                    ×
                                </button>

                            </div>
                        </td>

                    </tr>


                </tbody>

            </table>


            {{-- حالة عدم وجود نتائج --}}
            <div class="batches-empty" id="batches-empty" hidden>

                <span>⌕</span>

                <h3>لا توجد دفعات</h3>

                <p>
                    لم يتم العثور على دفعات مطابقة لعملية البحث.
                </p>

            </div>

        </div>


        <div class="batches-table-footer">

            <span id="batches-results">
                عرض 3 دفعات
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


            <form id="batch-form">

                <input type="hidden" id="batch-id">


                <div class="batch-form-grid">


                    <div class="batch-field">

                        <label for="batch-name">
                            اسم الدفعة
                        </label>

                        <input
                            type="text"
                            id="batch-name"
                            placeholder="مثال: دفعة 2028"
                            required
                        >

                    </div>


                    <div class="batch-field">

                        <label for="batch-code">
                            رمز الدفعة
                        </label>

                        <input
                            type="text"
                            id="batch-code"
                            placeholder="مثال: BATCH-2028"
                            required
                        >

                    </div>


                    <div class="batch-field">

                        <label for="batch-department">
                            القسم الأكاديمي
                        </label>

                        <select id="batch-department" required>

                            <option value="">اختر القسم</option>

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


                    <div class="batch-field">

                        <label for="batch-coordinator">
                            المنسق الأكاديمي
                        </label>

                        <select id="batch-coordinator" required>

                            <option value="">اختر المنسق</option>

                            <option value="د. أحمد محمد">
                                د. أحمد محمد
                            </option>

                            <option value="د. خالد علي">
                                د. خالد علي
                            </option>

                            <option value="د. محمد عبدالله">
                                د. محمد عبدالله
                            </option>

                        </select>

                    </div>


                    <div class="batch-field">

                        <label for="batch-start-year">
                            عام الالتحاق
                        </label>

                        <select id="batch-start-year" required>

                            <option value="">اختر عام الالتحاق</option>

                            <option value="2021 / 2022">2021 / 2022</option>

                            <option value="2022 / 2023">2022 / 2023</option>

                            <option value="2023 / 2024">2023 / 2024</option>

                            <option value="2024 / 2025">2024 / 2025</option>

                            <option value="2025 / 2026">2025 / 2026</option>

                            <option value="2026 / 2027">2026 / 2027</option>

                        </select>

                    </div>


                    <div class="batch-field">

                        <label for="batch-graduation">
                            سنة التخرج المتوقعة
                        </label>

                        <input
                            type="number"
                            id="batch-graduation"
                            min="2020"
                            max="2100"
                            placeholder="مثال: 2028"
                            required
                        >

                    </div>


                    <div class="batch-field">

                        <label for="batch-students">
                            عدد الطلاب
                        </label>

                        <input
                            type="number"
                            id="batch-students"
                            min="0"
                            placeholder="عدد الطلاب"
                            required
                        >

                    </div>


                    <div class="batch-field">

                        <label for="batch-status">
                            حالة الدفعة
                        </label>

                        <select id="batch-status" required>

                            <option value="active">نشطة</option>

                            <option value="completed">مكتملة</option>

                            <option value="suspended">موقوفة</option>

                        </select>

                    </div>


                    <div class="batch-field full-width">

                        <label for="batch-description">
                            وصف الدفعة
                        </label>

                        <textarea
                            id="batch-description"
                            rows="3"
                            placeholder="ملاحظات أو معلومات إضافية عن الدفعة..."
                        ></textarea>

                    </div>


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

                    <h2 id="batch-details-name">دفعة 2026</h2>
                </div>

                <button type="button"
                        class="batch-details-close"
                        data-close-batch-details>
                    ×
                </button>

            </div>


            <div class="batch-details-grid">

                <div>
                    <span>رمز الدفعة</span>
                    <strong id="detail-batch-code">BATCH-2026</strong>
                </div>

                <div>
                    <span>القسم الأكاديمي</span>
                    <strong id="detail-batch-department">علوم الحاسوب</strong>
                </div>

                <div>
                    <span>عام الالتحاق</span>
                    <strong id="detail-batch-start">2022 / 2023</strong>
                </div>

                <div>
                    <span>التخرج المتوقع</span>
                    <strong id="detail-batch-graduation">2026</strong>
                </div>

                <div>
                    <span>المنسق الأكاديمي</span>
                    <strong id="detail-batch-coordinator">د. أحمد محمد</strong>
                </div>

                <div>
                    <span>عدد الطلاب</span>
                    <strong id="detail-batch-students">30 طالباً</strong>
                </div>

                <div>
                    <span>حالة الدفعة</span>
                    <strong id="detail-batch-status">نشطة</strong>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
