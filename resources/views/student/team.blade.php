
@extends('layouts.dashboard')

@section('title', 'فريقي | Capstone')

@section('content')

<div class="team-page">

    <!-- مقدمة الصفحة -->
    <section class="team-page-heading">

        <div>
            <span class="section-subtitle">إدارة الفريق</span>

            <h1>فريقك يبدأ من هنا</h1>

            <p>
                كوّن فريقك الأكاديمي أو انضم إلى فريق موجود،
                وابدأ رحلتك في العمل على مشروع التخرج.
            </p>
        </div>

        <div class="team-status-badge">
            <span></span>
            لم تنضم إلى فريق بعد
        </div>

    </section>


    <!-- خيارات إدارة الفريق -->
    <section class="team-choice-grid">

        <!-- إنشاء فريق -->
        <article class="team-choice-card">

            <div class="team-choice-top">
                <span class="team-choice-number">01</span>

                <div class="team-choice-icon">
                    <span>+</span>
                </div>
            </div>

            <h2>إنشاء فريق جديد</h2>

            <p>
                هل لديك مجموعة من الزملاء وترغبون في العمل معاً؟
                أنشئ فريقاً جديداً وابدأ بتنظيم مشروع تخرجكم.
            </p>

            <button
                type="button"
                class="team-action-btn"
                data-team-panel="create">

                إنشاء فريق جديد

                <span>←</span>

            </button>

        </article>


        <!-- الانضمام إلى فريق -->
        <article class="team-choice-card">

            <div class="team-choice-top">
                <span class="team-choice-number">02</span>

                <div class="team-choice-icon team-choice-icon--olive">
                    <span>↗</span>
                </div>
            </div>

            <h2>الانضمام إلى فريق</h2>

            <p>
                هل لديك دعوة للانضمام إلى فريق موجود؟
                أدخل رمز الدعوة للانتقال إلى فريقك.
            </p>

            <button
                type="button"
                class="team-action-btn team-action-btn--olive"
                data-team-panel="join">

                الانضمام إلى فريق

                <span>←</span>

            </button>

        </article>

    </section>


    <!-- نموذج إنشاء الفريق -->
    <section
        class="team-form-panel"
        id="team-create-panel"
        hidden>

        <div class="team-form-heading">

            <div>
                <span class="section-subtitle">
                    فريق جديد
                </span>

                <h2>إنشاء فريقك الأكاديمي</h2>

                <p>
                    أدخل المعلومات الأساسية لفريقك للبدء.
                </p>
            </div>

            <button
                type="button"
                class="team-close-btn"
                data-close-panel
                aria-label="إغلاق">

                ×

            </button>

        </div>


        <form id="create-team-form">

            <div class="team-form-group">

                <label for="team-name">
                    اسم الفريق
                </label>

                <input
                    type="text"
                    id="team-name"
                    name="team_name"
                    placeholder="أدخل اسم الفريق"
                    maxlength="100"
                    required>

            </div>


            <div class="team-form-group">

                <label for="team-description">
                    نبذة عن الفريق
                    <span>(اختياري)</span>
                </label>

                <textarea
                    id="team-description"
                    name="team_description"
                    rows="3"
                    placeholder="اكتب نبذة مختصرة عن فريقك..."></textarea>

            </div>


            <div class="team-form-actions">

                <button type="submit" class="team-submit-btn">
                    إنشاء الفريق
                </button>

                <button
                    type="button"
                    class="team-cancel-btn"
                    data-close-panel>

                    إلغاء

                </button>

            </div>

            <p
                id="team-create-feedback"
                class="team-feedback"
                aria-live="polite"
                hidden>
            </p>

        </form>

    </section>


    <!-- نموذج الانضمام إلى فريق -->
    <section
        class="team-form-panel"
        id="team-join-panel"
        hidden>

        <div class="team-form-heading">

            <div>
                <span class="section-subtitle">
                    الانضمام إلى فريق
                </span>

                <h2>أدخل رمز دعوة الفريق</h2>

                <p>
                    أدخل الرمز الذي حصلت عليه من قائد الفريق.
                </p>
            </div>

            <button
                type="button"
                class="team-close-btn"
                data-close-panel
                aria-label="إغلاق">

                ×

            </button>

        </div>


        <form id="join-team-form">

            <div class="team-form-group">

                <label for="invitation-code">
                    رمز الدعوة
                </label>

                <input
                    type="text"
                    id="invitation-code"
                    name="invitation_code"
                    placeholder="أدخل رمز الدعوة"
                    maxlength="50"
                    required>

            </div>


            <div class="team-instruction">

                <span>ⓘ</span>

                تأكد من الحصول على رمز الدعوة الصحيح
                من قائد الفريق قبل إرسال الطلب.

            </div>


            <div class="team-form-actions">

                <button type="submit" class="team-submit-btn">
                    إرسال طلب الانضمام
                </button>

                <button
                    type="button"
                    class="team-cancel-btn"
                    data-close-panel>

                    إلغاء

                </button>

            </div>

            <p
                id="team-join-feedback"
                class="team-feedback"
                aria-live="polite"
                hidden>
            </p>

        </form>

    </section>


    <!-- ملاحظة إرشادية -->
    <section class="team-help-card">

        <div class="team-help-icon">✦</div>

        <div>
            <h3>ابدأ رحلتك مع فريقك</h3>

            <p>
                بعد تكوين الفريق أو الانضمام إليه،
                ستتمكن من متابعة بيانات أعضائه وتنظيم العمل
                المشترك وإدارة مشروع التخرج.
            </p>
        </div>

    </section>

</div>

@endsection
