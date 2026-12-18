
@extends('layouts.dashboard')

@section('title', 'الملف الشخصي | Capstone')

@section('content')

<div class="profile-page" id="student-profile-page">

    {{-- عنوان الصفحة --}}

    <section class="profile-heading">

        <div>
            <span class="profile-eyebrow">إعدادات الحساب</span>

            <h1>الملف الشخصي</h1>

            <p>
                أدِر معلوماتك الشخصية والأكاديمية،
                واحتفظ ببيانات حسابك محدثة.
            </p>
        </div>

        <span class="profile-status">
            <span></span>
            حساب الطالب
        </span>

    </section>


    {{-- بطاقة الملف الشخصي الرئيسية --}}

    <section class="profile-overview">

        <div class="profile-overview-main">

            <div class="profile-avatar-wrapper">

                <div class="profile-avatar" id="profile-avatar-preview">
                    <span>ط</span>
                </div>

                <label for="profile-photo-input"
                       class="profile-photo-edit"
                       title="تغيير الصورة">
                    ✎
                </label>

                <input
                    type="file"
                    id="profile-photo-input"
                    accept="image/*"
                    hidden
                >

            </div>

            <div class="profile-overview-info">

                <span class="profile-welcome">
                    مرحباً بك في منصة Capstone
                </span>

                <h2 id="profile-display-name">
                    اسم الطالب
                </h2>

                <p id="profile-display-email">
                    البريد الإلكتروني الجامعي
                </p>

                <div class="profile-tags">

                    <span>طالب</span>
                    <span>عضو في المنصة</span>

                </div>

            </div>

        </div>

        <div class="profile-overview-side">

            <span>الحساب الشخصي</span>

            <strong>Capstone</strong>

            <small>منصة إدارة دورة حياة مشاريع التخرج</small>

        </div>

    </section>


    {{-- المعلومات الشخصية --}}

    <section class="profile-section">

        <div class="profile-section-heading">

            <div class="profile-section-icon">
                ♙
            </div>

            <div>
                <h2>المعلومات الشخصية</h2>

                <p>
                    المعلومات الأساسية الخاصة بحسابك الشخصي.
                </p>
            </div>

        </div>


        <form id="profile-info-form" onsubmit="return false">

            <div class="profile-fields-grid">

                <div class="profile-field">

                    <label for="profile-name">
                        الاسم الكامل
                    </label>

                    <input
                        type="text"
                        id="profile-name"
                        name="name"
                        placeholder="أدخل اسمك الكامل"
                    >

                </div>


                <div class="profile-field">

                    <label for="profile-email">
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        id="profile-email"
                        name="email"
                        placeholder="example@university.edu"
                    >

                </div>


                <div class="profile-field">

                    <label for="profile-phone">
                        رقم الهاتف
                    </label>

                    <input
                        type="tel"
                        id="profile-phone"
                        name="phone"
                        placeholder="أدخل رقم الهاتف"
                    >

                </div>


                <div class="profile-field">

                    <label for="profile-gender">
                        الجنس
                    </label>

                    <select id="profile-gender" name="gender">

                        <option value="">اختر الجنس</option>

                        <option value="male">ذكر</option>

                        <option value="female">أنثى</option>

                    </select>

                </div>

            </div>


            <div class="profile-form-actions">

                <button
                    type="reset"
                    class="profile-btn profile-btn-light"
                    id="profile-cancel-btn"
                >
                    إلغاء التعديلات
                </button>

                <button
                    type="button"
                    class="profile-btn profile-btn-primary"
                    id="profile-save-btn"
                >
                    حفظ التعديلات
                    <span>✓</span>
                </button>

            </div>

        </form>

    </section>


    {{-- المعلومات الأكاديمية --}}

    <section class="profile-section">

        <div class="profile-section-heading">

            <div class="profile-section-icon academic">
                ▤
            </div>

            <div>
                <h2>المعلومات الأكاديمية</h2>

                <p>
                    البيانات الجامعية المرتبطة بدراستك ومشروع التخرج.
                </p>
            </div>

        </div>


        <div class="profile-fields-grid">

            <div class="profile-field">

                <label for="profile-student-number">
                    الرقم الجامعي
                </label>

                <input
                    type="text"
                    id="profile-student-number"
                    placeholder="الرقم الجامعي"
                    readonly
                >

            </div>


            <div class="profile-field">

                <label for="profile-college">
                    الكلية
                </label>

                <input
                    type="text"
                    id="profile-college"
                    placeholder="اسم الكلية"
                    readonly
                >

            </div>


            <div class="profile-field">

                <label for="profile-department">
                    القسم الأكاديمي
                </label>

                <input
                    type="text"
                    id="profile-department"
                    placeholder="اسم القسم"
                    readonly
                >

            </div>


            <div class="profile-field">

                <label for="profile-major">
                    التخصص
                </label>

                <input
                    type="text"
                    id="profile-major"
                    placeholder="التخصص الدراسي"
                    readonly
                >

            </div>

        </div>

        <div class="profile-academic-note">

            <span>ⓘ</span>

            البيانات الأكاديمية للعرض فقط، ويتم تحديثها
            من خلال بيانات التسجيل الجامعي.

        </div>

    </section>


    {{-- أمان الحساب وتغيير كلمة المرور --}}

    <section class="profile-section">

        <div class="profile-section-heading">

            <div class="profile-section-icon security">
                ◈
            </div>

            <div>
                <h2>أمان الحساب</h2>

                <p>
                    حافظ على أمان حسابك من خلال تحديث كلمة المرور.
                </p>
            </div>

        </div>


        <form id="profile-password-form" onsubmit="return false">

            <div class="profile-fields-grid">

                <div class="profile-field">

                    <label for="profile-current-password">
                        كلمة المرور الحالية
                    </label>

                    <input
                        type="password"
                        id="profile-current-password"
                        name="current_password"
                        placeholder="أدخل كلمة المرور الحالية"
                        autocomplete="current-password"
                    >

                </div>


                <div class="profile-field">

                    <label for="profile-new-password">
                        كلمة المرور الجديدة
                    </label>

                    <input
                        type="password"
                        id="profile-new-password"
                        name="new_password"
                        placeholder="أدخل كلمة المرور الجديدة"
                        autocomplete="new-password"
                    >

                </div>


                <div class="profile-field">

                    <label for="profile-confirm-password">
                        تأكيد كلمة المرور الجديدة
                    </label>

                    <input
                        type="password"
                        id="profile-confirm-password"
                        name="password_confirmation"
                        placeholder="أعد كتابة كلمة المرور"
                        autocomplete="new-password"
                    >

                </div>

            </div>


            <div class="profile-form-actions">

                <button
                    type="button"
                    class="profile-btn profile-btn-primary"
                    id="profile-password-save"
                >
                    تحديث كلمة المرور
                    <span>✓</span>
                </button>

            </div>

        </form>

    </section>


    {{-- ملاحظة أسفل الصفحة --}}

    <div class="profile-footer-note">

        <span>✦</span>

        <p>
            نحرص في Capstone على توفير تجربة أكاديمية منظمة
            وآمنة لإدارة حسابك ومعلوماتك.
        </p>

    </div>

</div>

@endsection
