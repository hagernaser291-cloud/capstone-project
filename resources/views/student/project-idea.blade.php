
@extends('layouts.dashboard')

@section('title', 'فكرة المشروع | Capstone')

@section('content')

<div class="idea-page">

    <!-- مقدمة الصفحة -->

    <section class="idea-heading">

        <div>

            <span class="section-subtitle">
                إدارة فكرة المشروع
            </span>

            <h1>من هنا تبدأ فكرتك</h1>

            <p>
                قدّم فكرة مشروع تخرجك للحصول على التوجيه
                الأولي من المنسق الأكاديمي.
            </p>

        </div>

        <div class="idea-status-badge">

            <span></span>

            <strong id="idea-status">
                لم تُقدّم بعد
            </strong>

        </div>

    </section>


    <!-- محتوى الصفحة -->

    <div class="idea-layout">


        <!-- نموذج تقديم الفكرة -->

        <section class="idea-form-card">

            <div class="idea-card-heading">

                <span class="section-subtitle">
                    الخطوة الأولى
                </span>

                <h2>بيانات فكرة المشروع</h2>

                <p>
                    وضّح فكرتك بصورة مختصرة ومفهومة
                    لتسهيل مراجعتها.
                </p>

            </div>


            <form id="project-idea-form" method="POST">

                @csrf

                <!-- عنوان المشروع -->

                <div class="idea-form-group">

                    <label for="idea-title">
                        عنوان المشروع المقترح
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="idea-title"
                        name="title"
                        placeholder="أدخل عنوان مشروع التخرج"
                        maxlength="200"
                        required>

                </div>


                <!-- مشكلة المشروع -->

                <div class="idea-form-group">

                    <label for="idea-problem">
                        المشكلة التي يعالجها المشروع
                        <span>*</span>
                    </label>

                    <textarea
                        id="idea-problem"
                        name="problem"
                        rows="5"
                        placeholder="وضّح المشكلة التي يسعى مشروعك إلى معالجتها..."
                        required></textarea>

                </div>


                <!-- وصف الفكرة والحل -->

                <div class="idea-form-group">

                    <label for="idea-solution">
                        الفكرة والحل المقترح
                        <span>*</span>
                    </label>

                    <textarea
                        id="idea-solution"
                        name="solution"
                        rows="5"
                        placeholder="اشرح فكرة مشروعك وكيف ستساهم في حل المشكلة..."
                        required></textarea>

                </div>


                <!-- تنبيه قبل الإرسال -->

                <div class="idea-form-note">

                    <span>ⓘ</span>

                    <p>
                        سيتم توجيه فكرة المشروع إلى المنسق
                        الأكاديمي للمراجعة الأولية قبل
                        الانتقال إلى اختيار المشرف.
                    </p>

                </div>


                <!-- أزرار النموذج -->

                <div class="idea-form-actions">

                    <button
                        type="submit"
                        class="idea-submit-btn">

                        إرسال الفكرة للمنسق

                        <span>←</span>

                    </button>

                    <button
                        type="reset"
                        class="idea-reset-btn">

                        مسح البيانات

                    </button>

                </div>


                <p
                    id="idea-feedback"
                    class="idea-feedback"
                    role="status"
                    hidden>
                </p>

            </form>

        </section>


        <!-- مسار اعتماد الفكرة -->

        <aside class="idea-workflow-card">

            <div class="idea-card-heading">

                <span class="section-subtitle">
                    رحلة الفكرة
                </span>

                <h2>مسار اعتماد الفكرة</h2>

                <p>
                    تعرف على الإجراءات التي تمر بها
                    فكرة مشروعك قبل اعتمادها.
                </p>

            </div>


            <div class="idea-workflow">


                <div class="idea-step is-current">

                    <span class="idea-step-number">01</span>

                    <div>
                        <h3>تقديم فكرة المشروع</h3>

                        <p>
                            إرسال الفكرة إلى المنسق الأكاديمي.
                        </p>
                    </div>

                </div>


                <div class="idea-step">

                    <span class="idea-step-number">02</span>

                    <div>
                        <h3>التوجيه الأولي</h3>

                        <p>
                            مراجعة الفكرة واستقبال توجيهات المنسق.
                        </p>
                    </div>

                </div>


                <div class="idea-step">

                    <span class="idea-step-number">03</span>

                    <div>
                        <h3>اختيار المشرف</h3>

                        <p>
                            اختيار المشرف الأكاديمي المناسب.
                        </p>
                    </div>

                </div>


                <div class="idea-step">

                    <span class="idea-step-number">04</span>

                    <div>
                        <h3>موافقة المشرف</h3>

                        <p>
                            قبول الفكرة والموافقة على الإشراف.
                        </p>
                    </div>

                </div>


                <div class="idea-step">

                    <span class="idea-step-number">05</span>

                    <div>
                        <h3>اعتماد الفكرة رسمياً</h3>

                        <p>
                            اتخاذ القرار بشأن الفكرة من المنسق.
                        </p>
                    </div>

                </div>


            </div>

        </aside>

    </div>


    <!-- قسم توجيهات المنسق -->

    <section class="idea-review-card">

        <div class="idea-review-icon">✦</div>

        <div>

            <h2>توجيهات المنسق الأكاديمي</h2>

            <p id="idea-review-message">
                لا توجد توجيهات حالياً. ستظهر هنا
                ملاحظات المنسق بعد مراجعة فكرة المشروع.
            </p>

<!-- الانتقال إلى اختيار المشرف -->

<section class="idea-next-card">

    <div>

        <span class="section-subtitle">
            المرحلة التالية
        </span>

        <h2>اختيار المشرف الأكاديمي</h2>

        <p>
            بعد استكمال التوجيه الأولي من المنسق،
            يمكنك اختيار المشرف المناسب لمشروعك.
        </p>

    </div>

    <a href="{{ route('student.supervisors') }}"
       class="idea-next-btn">

        معاينة اختيار المشرف

        <span>←</span>

    </a>

</section>


        </div>
        

    </section>

</div>

@endsection
