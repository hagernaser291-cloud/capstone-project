
@extends('layouts.dashboard')

@section('title', 'الملفات المشتركة | Capstone')

@section('content')

<div class="shared-files-page" id="shared-files-page">

    <!-- عنوان الصفحة -->

    <section class="files-heading">

        <div>
            <span class="files-eyebrow">مركز ملفات المشروع</span>

            <h1>الملفات المشتركة</h1>

            <p>
                جميع ملفات مشروعك في مكان واحد،
                منظمة وسهلة الوصول والمشاركة مع فريقك.
            </p>
        </div>

        <span class="files-status">
            مساحة ملفات الفريق
        </span>

    </section>


    <!-- ملخص الملفات -->

    <section class="files-overview">

        <div class="files-overview-content">

            <span>مكتبة مشروعك الرقمية</span>

            <h2>كل ملفات مشروعك، منظمة في مكان واحد</h2>

            <p>
                ارفع ملفاتك، صنفها حسب مراحل المشروع،
                واحتفظ بجميع إصداراتها.
            </p>

        </div>

        <div class="files-overview-stats">

            <div>
                <strong id="files-total-count">0</strong>
                <span>ملف</span>
            </div>

            <div>
                <strong id="files-total-versions">0</strong>
                <span>إصدار</span>
            </div>

            <div>
                <strong id="files-storage-used">0 MB</strong>
                <span>حجم الملفات</span>
            </div>

        </div>

    </section>


    <!-- إحصائيات التصنيفات -->

    <section class="files-stats-grid">

        <article class="files-stat-card">

            <div class="files-stat-icon">01</div>

            <div>
                <strong id="files-category-analysis">0</strong>
                <span>ملفات التحليل</span>
            </div>

        </article>


        <article class="files-stat-card">

            <div class="files-stat-icon">02</div>

            <div>
                <strong id="files-category-design">0</strong>
                <span>ملفات التصميم</span>
            </div>

        </article>


        <article class="files-stat-card">

            <div class="files-stat-icon">03</div>

            <div>
                <strong id="files-category-development">0</strong>
                <span>ملفات التطوير</span>
            </div>

        </article>


        <article class="files-stat-card">

            <div class="files-stat-icon">04</div>

            <div>
                <strong id="files-category-testing">0</strong>
                <span>ملفات الاختبار والتسليم</span>
            </div>

        </article>

    </section>


    <!-- رفع الملفات -->

    <section class="files-upload-section">

        <div class="files-section-heading">

            <div>
                <span class="files-eyebrow">إضافة مستند جديد</span>
                <h2>رفع ملفات المشروع</h2>
                <p>أضف الملفات التي يحتاج إليها فريقك.</p>
            </div>

            <span class="files-upload-symbol">↑</span>

        </div>


        <form id="shared-file-form" enctype="multipart/form-data">

            <div class="files-dropzone" id="files-dropzone">

                <input
                    type="file"
                    id="shared-file-input"
                    accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.png,.jpg,.jpeg"
                    hidden
                >

                <div class="files-upload-icon">↑</div>

                <h3>اسحب الملف وأفلته هنا</h3>

                <p>
                    أو اختر ملفاً من جهازك لرفعه
                </p>

                <button
                    type="button"
                    class="files-browse-btn"
                    id="files-browse-btn"
                >
                    اختيار ملف
                </button>

                <span>
                    PDF, DOC, DOCX, PPT, XLS, ZIP والصور
                </span>

                <span>
                    الحد الأقصى لحجم الملف: 20 ميجابايت
                </span>

            </div>


            <!-- معاينة الملف المختار -->

            <div class="files-selected-preview" id="files-selected-preview" hidden>

                <div>
                    <strong id="files-selected-name"></strong>
                    <span id="files-selected-size"></span>
                </div>

                <button
                    type="button"
                    id="files-remove-selected"
                >
                    إزالة الملف
                </button>

            </div>


            <!-- تصنيف الملف -->

            <div class="files-form-grid">

                <div class="files-form-group">

                    <label for="shared-file-category">
                        تصنيف الملف
                    </label>

                    <select id="shared-file-category" required>

                        <option value="">اختر مرحلة المشروع</option>

                        <option value="analysis">تحليل المتطلبات</option>

                        <option value="design">التصميم</option>

                        <option value="development">البرمجة والتطوير</option>

                        <option value="testing">الاختبار</option>

                        <option value="delivery">التسليم النهائي</option>

                        <option value="general">ملفات عامة</option>

                    </select>

                </div>


                <div class="files-form-group">

                    <label for="shared-file-note">
                        وصف الملف (اختياري)
                    </label>

                    <input
                        type="text"
                        id="shared-file-note"
                        placeholder="اكتب وصفاً مختصراً للملف..."
                    >

                </div>

            </div>


            <button type="submit" class="files-upload-submit">

                <span>↑</span>
                رفع الملف إلى مكتبة المشروع

            </button>

        </form>

        <div class="files-feedback" id="files-feedback" hidden></div>

    </section>


    <!-- قائمة الملفات -->

    <section class="files-library-section">

        <div class="files-section-heading">

            <div>
                <span class="files-eyebrow">مكتبة الفريق</span>
                <h2>ملفات المشروع</h2>
                <p>استعرض الملفات وابحث عنها حسب الاسم أو المرحلة.</p>
            </div>

            <span class="files-library-count" id="files-library-count">
                0 ملفات
            </span>

        </div>


        <!-- البحث والتصفية -->

        <div class="files-filter-bar">

            <div class="files-search-box">

                <span>⌕</span>

                <input
                    type="search"
                    id="files-search"
                    placeholder="ابحث عن اسم الملف..."
                >

            </div>


            <select id="files-filter-category">

                <option value="all">جميع المراحل</option>

                <option value="analysis">تحليل المتطلبات</option>

                <option value="design">التصميم</option>

                <option value="development">البرمجة والتطوير</option>

                <option value="testing">الاختبار</option>

                <option value="delivery">التسليم النهائي</option>

                <option value="general">ملفات عامة</option>

            </select>

        </div>


        <!-- جدول الملفات -->

        <div class="files-table-wrapper" id="files-table-wrapper">

            <table class="files-table">

                <thead>

                    <tr>

                        <th>اسم الملف</th>

                        <th>التصنيف</th>

                        <th>الحجم</th>

                        <th>تاريخ الرفع</th>

                        <th>الإصدار</th>

                        <th>الإجراءات</th>

                    </tr>

                </thead>

                <tbody id="files-table-body">
                </tbody>

            </table>

        </div>


        <!-- الحالة الفارغة -->

        <div class="files-empty-state" id="files-empty-state">

            <div class="files-empty-icon">▤</div>

            <h3>لا توجد ملفات حتى الآن</h3>

            <p>
                ابدأ بإضافة ملفات مشروعك لتظهر هنا
                وتكون متاحة للرجوع إليها.
            </p>

        </div>


        <!-- لا توجد نتائج بحث -->

        <div class="files-no-results" id="files-no-results" hidden>

            <h3>لم يتم العثور على ملفات</h3>

            <p>جرب البحث باسم آخر أو تغيير تصنيف الملفات.</p>

        </div>

    </section>


    <!-- سجل الإصدارات -->

    <section class="files-versions-section" id="files-versions-section" hidden>

        <div class="files-section-heading">

            <div>
                <span class="files-eyebrow">متابعة التعديلات</span>
                <h2>سجل إصدارات الملف</h2>
                <p id="files-versions-title"></p>
            </div>

            <button
                type="button"
                class="files-close-versions"
                id="files-close-versions"
            >
                إغلاق ×
            </button>

        </div>


        <div class="files-versions-list" id="files-versions-list">
        </div>

    </section>


    <!-- إرشادات -->

    <section class="files-guidance">

        <span>ⓘ</span>

        <div>

            <h3>تنظيم ملفات المشروع</h3>

            <p>
                احرص على اختيار التصنيف المناسب لكل ملف،
                واستخدم إصدارات واضحة عند تحديث المستندات،
                حتى يتمكن أعضاء الفريق من الوصول إلى النسخة المطلوبة بسهولة.
            </p>

        </div>

    </section>


</div>

@endsection
