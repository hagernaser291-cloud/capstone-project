
@extends('layouts.dashboard')

@section('title', 'مقترح المشروع | Capstone')

@section('content')

<div class="proposal-page" id="proposal-page">

    <!-- مقدمة الصفحة -->

    <section class="idea-heading">

        <div>
            <span class="section-subtitle">
                إدارة مقترح المشروع
            </span>

            <h1>مقترح مشروع التخرج</h1>

            <p>
                قدّم مقترح مشروعك الأكاديمي وتابع
                إجراءات مراجعته واعتماده.
            </p>
        </div>

        <div class="proposal-status" id="proposal-status"
             data-state="draft" role="status">

            لم يُقدّم بعد

        </div>

    </section>


    <!-- نموذج رفع المقترح ومسار الاعتماد -->

    <div class="idea-layout">

        <section class="idea-form-card">

            <div class="idea-card-heading">

                <span class="section-subtitle">
                    وثيقة المشروع
                </span>

                <h2>رفع ملف المقترح</h2>

                <p>
                    أرفق وثيقة مقترح المشروع لمراجعتها
                    من المشرف الأكاديمي.
                </p>

            </div>


            <form id="proposal-form" method="POST">

                @csrf

                <!-- اختيار الملف -->

                <div class="proposal-upload">

                    <svg width="45" height="45"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         aria-hidden="true">

                        <path d="M12 16V3"/>
                        <path d="m7 8 5-5 5 5"/>
                        <path d="M4 16v4h16v-4"/>

                    </svg>

                    <h3>أرفق ملف مقترح المشروع</h3>

                    <p>
                        الصيغ المسموحة: PDF، DOC، DOCX
                    </p>

                    <small>الحد الأقصى للملف: 10 ميجابايت</small>

                    <input
                        type="file"
                        id="proposal-file"
                        name="proposal_file"
                        accept=".pdf,.doc,.docx"
                        class="proposal-file-input"
                        aria-label="اختيار ملف المقترح"
                        required>

                </div>


                <!-- معلومات الملف المختار -->

                <div id="proposal-file-preview"
                     class="proposal-file-preview"
                     hidden>

                    <div class="proposal-file-icon">
                        DOC
                    </div>

                    <div class="proposal-file-information">

                        <strong id="proposal-file-name"></strong>

                        <small id="proposal-file-size"></small>

                    </div>

                    <button
                        type="button"
                        id="remove-proposal-file"
                        class="proposal-remove-file"
                        aria-label="إزالة الملف المختار">

                        ×

                    </button>

                </div>


                <!-- ملاحظات الفريق -->

                <div class="idea-form-group">

                    <label for="proposal-note">
                        ملاحظة مرفقة بالمقترح (اختياري)
                    </label>

                    <textarea
                        id="proposal-note"
                        name="note"
                        rows="3"
                        maxlength="1000"
                        placeholder="أضف ملاحظة حول المقترح أو التعديلات التي أجريتموها..."></textarea>

                </div>


                <div class="idea-form-note">

                    <span>ⓘ</span>

                    <p>
                        يراجع المشرف الأكاديمي المقترح أولاً،
                        ثم تُرسل النسخة الرسمية إلى المنسق
                        بعد موافقة المشرف.
                    </p>

                </div>


                <div class="idea-form-actions">

                    <button
                        type="submit"
                        id="submit-proposal"
                        class="idea-submit-btn">

                        إرسال المقترح للمشرف

                        <span>←</span>

                    </button>

                    <button
                        type="reset"
                        class="idea-reset-btn">

                        مسح البيانات

                    </button>

                </div>


                <p id="proposal-feedback"
                   class="idea-feedback"
                   role="status"
                   hidden>
                </p>

            </form>

        </section>


        <!-- مسار اعتماد المقترح -->

        <aside class="idea-workflow-card">

            <div class="idea-card-heading">

                <span class="section-subtitle">
                    رحلة المقترح
                </span>

                <h2>مسار اعتماد المقترح</h2>

                <p>
                    تابع حالة المقترح في كل مرحلة.
                </p>

            </div>


            <div class="idea-workflow">

                @php

                    $proposalSteps = [
                        [
                            'title' => 'رفع المقترح',
                            'description' => 'إعداد الوثيقة وإرسالها للمشرف.',
                        ],
                        [
                            'title' => 'مراجعة المشرف',
                            'description' => 'مراجعة الملف وتقديم الملاحظات.',
                        ],
                        [
                            'title' => 'موافقة المشرف',
                            'description' => 'الموافقة على النسخة المراجعة.',
                        ],
                        [
                            'title' => 'مراجعة المنسق',
                            'description' => 'مراجعة النسخة الرسمية للمقترح.',
                        ],
                        [
                            'title' => 'الاعتماد النهائي',
                            'description' => 'اعتماد المقترح للانتقال إلى التنفيذ.',
                        ],
                    ];

                @endphp

                @foreach ($proposalSteps as $step)

                    <div class="idea-step {{ $loop->first ? 'is-current' : '' }}"
                         data-proposal-step>

                        <span class="idea-step-number">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div>

                            <h3>{{ $step['title'] }}</h3>

                            <p>{{ $step['description'] }}</p>

                        </div>

                    </div>

                @endforeach

            </div>

        </aside>

    </div>


    <!-- الملاحظات الأكاديمية -->

    <section class="dashboard-card proposal-review-card">

        <div class="section-heading">

            <div>

                <span class="section-subtitle">
                    المراجعة الأكاديمية
                </span>

                <h2>الملاحظات والقرارات</h2>

            </div>

        </div>


        <div class="proposal-review-content">

            <div class="proposal-review-box">

                <h3>ملاحظات المشرف الأكاديمي</h3>

                <p id="proposal-supervisor-note">
                    لا توجد ملاحظات من المشرف حالياً.
                </p>

            </div>


            <div class="proposal-review-box">

                <h3>ملاحظات المنسق الأكاديمي</h3>

                <p id="proposal-coordinator-note">
                    لم يُرسل المقترح إلى المنسق بعد.
                </p>

            </div>

        </div>


        <!-- إرسال النسخة الرسمية للمنسق -->

        <div id="proposal-coordinator-action"
             class="proposal-next-action"
             hidden>

            <div>

                <h3>المقترح جاهز للمراجعة الرسمية</h3>

                <p>
                    بعد موافقة المشرف، يستطيع قائد الفريق
                    إرسال النسخة الرسمية إلى المنسق.
                </p>

            </div>

            <button
                type="button"
                id="send-proposal-coordinator"
                class="idea-submit-btn">

                إرسال المقترح للمنسق

            </button>

        </div>

    </section>


    <!-- سجل إصدارات المقترح -->

    <section class="dashboard-card proposal-versions">

        <div class="section-heading">

            <div>

                <span class="section-subtitle">
                    أرشيف المقترح
                </span>

                <h2>سجل إصدارات المقترح</h2>

            </div>

            <span id="proposal-version-count"
                  class="members-count">

                0 إصدارات

            </span>

        </div>

        <p id="proposal-empty-versions"
           class="proposal-empty-versions">

            لم يتم رفع أي إصدار من المقترح بعد.

        </p>


        <div id="proposal-versions-table"
             class="proposal-table-wrapper"
             hidden>

            <table class="proposal-table">

                <thead>

                    <tr>
                        <th>الإصدار</th>
                        <th>اسم الملف</th>
                        <th>تاريخ الإرسال</th>
                        <th>الملاحظة</th>
                        <th>الحالة</th>
                    </tr>

                </thead>

                <tbody id="proposal-versions-body"></tbody>

            </table>

        </div>

    </section>


    <!-- أدوات اختبار الواجهة فقط -->

    <section id="proposal-demo"
             class="proposal-demo-card"
             hidden>

        <h3>أدوات اختبار الواجهة</h3>

        <p>
            هذه الأزرار لمحاكاة قرارات المشرف والمنسق
            أثناء تصميم Frontend فقط، ولن تظهر للطالب
            في النظام الحقيقي.
        </p>


        <!-- محاكاة قرارات المشرف -->

        <div id="proposal-supervisor-demo"
             class="proposal-demo-actions"
             hidden>

            <button type="button"
                    data-proposal-action="supervisor-approve">

                محاكاة موافقة المشرف

            </button>

            <button type="button"
                    data-proposal-action="supervisor-revise">

                محاكاة طلب تعديل من المشرف

            </button>

        </div>


        <!-- محاكاة قرارات المنسق -->

        <div id="proposal-coordinator-demo"
             class="proposal-demo-actions"
             hidden>

            <button type="button"
                    data-proposal-action="coordinator-approve">

                محاكاة اعتماد المنسق

            </button>

            <button type="button"
                    data-proposal-action="coordinator-revise">

                محاكاة طلب تعديل من المنسق

            </button>

            <button type="button"
                    data-proposal-action="coordinator-reject">

                محاكاة رفض المقترح

            </button>

        </div>

    </section>


    <!-- حالة الاعتماد النهائي -->

    <section id="proposal-approved-card"
             class="idea-review-card"
             hidden>

        <div class="idea-review-icon">✓</div>

        <div>

            <h2>تم اعتماد مقترح المشروع — تجريبي</h2>

            <p>
                الخطوة التالية هي الانتقال إلى مراحل
                تنفيذ مشروع التخرج.
            </p>

        </div>

    </section>

</div>

@endsection
