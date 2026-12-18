
@extends('layouts.app')

@section('title', 'الدخول إلى المنصة | Capstone')

@section('content')

@php
    $mode = $mode ?? 'signin';
@endphp

<main class="auth-page">

    <a href="{{ route('capstone.home') }}"
       class="back-home">

        → العودة إلى الرئيسية

    </a>

    <div class="portal" id="portal"
         data-mode="{{ $mode }}">

        <!-- نموذج تسجيل الدخول -->

        <section class="form-panel signin-panel"
                 @if($mode === 'signup') inert @endif>

            <div class="form-content">

                <div class="auth-logo">
                    <span>Ca</span>pstone
                </div>

                <h1>مرحباً بعودتك!</h1>

                <p class="form-subtitle">
                    سجّل الدخول لمتابعة مشاريع التخرج.
                </p>

                <form method="POST" data-demo-form>

                    @csrf

                    <label for="login-role">
                        نوع الحساب
                    </label>

                    <select id="login-role"
                            name="role" required>

                        <option value="" selected disabled>
                            اختر نوع الحساب
                        </option>

                        <option value="student">
                            طالب
                        </option>

                        <option value="supervisor">
                            مشرف أكاديمي
                        </option>

                        <option value="coordinator">
                            منسق أكاديمي
                        </option>

                    </select>

                    <label for="login-email">
                        البريد الإلكتروني
                    </label>

                    <input type="email"
                           id="login-email"
                           name="email"
                           placeholder="أدخل بريدك الإلكتروني"
                           autocomplete="email"
                           required>

                    <!-- يظهر عند اختيار طالب -->

                    <div class="form-field"
                         id="student-field" hidden>

                        <label for="login-student-id">
                            رقم القيد الجامعي
                        </label>

                        <input type="text"
                               id="login-student-id"
                               name="student_id"
                               placeholder="أدخل رقم القيد الجامعي"
                               disabled>

                    </div>

                    <label for="login-password">
                        كلمة المرور
                    </label>

                    <input type="password"
                           id="login-password"
                           name="password"
                           placeholder="أدخل كلمة المرور"
                           autocomplete="current-password"
                           required>

                    <button type="submit" class="main-btn">
                        تسجيل الدخول
                    </button>

                    <p class="form-footer">

                        طالب جديد؟

                        <button type="button"
                                class="text-link"
                                data-switch="signup">

                            إنشاء حساب طالب

                        </button>

                    </p>

                    <p class="form-message" role="status"></p>

                </form>

            </div>

        </section>


        <!-- نموذج إنشاء حساب الطالب -->

        <section class="form-panel signup-panel"
                 @if($mode === 'signin') inert @endif>

            <div class="form-content">

                <div class="auth-logo">
                    <span>Ca</span>pstone
                </div>

                <h1>إنشاء حساب طالب</h1>

                <p class="form-subtitle">
                    أنشئ حسابك وابدأ رحلتك في إدارة مشروع تخرجك.
                </p>

                <form method="POST" data-demo-form>

                    @csrf

                    <label for="register-name">
                        الاسم الكامل
                    </label>

                    <input type="text"
                           id="register-name"
                           name="name"
                           placeholder="أدخل اسمك الكامل"
                           autocomplete="name"
                           required>

                    <label for="register-department">
                        القسم الأكاديمي
                    </label>

                    <input type="text"
                           id="register-department"
                           name="department"
                           placeholder="أدخل القسم الأكاديمي"
                           required>

                    <label for="register-email">
                        البريد الإلكتروني الجامعي
                    </label>

                    <input type="email"
                           id="register-email"
                           name="email"
                           placeholder="أدخل بريدك الجامعي"
                           autocomplete="email"
                           required>

                    <label for="register-student-id">
                        رقم القيد الجامعي
                    </label>

                    <input type="text"
                           id="register-student-id"
                           name="student_id"
                           placeholder="أدخل رقم القيد الجامعي"
                           required>

                    <label for="register-password">
                        كلمة المرور
                    </label>

                    <input type="password"
                           id="register-password"
                           name="password"
                           placeholder="ثمانية أحرف على الأقل"
                           autocomplete="new-password"
                           minlength="8"
                           required>

                    <label for="confirm-password">
                        تأكيد كلمة المرور
                    </label>

                    <input type="password"
                           id="confirm-password"
                           name="password_confirmation"
                           placeholder="أعد إدخال كلمة المرور"
                           autocomplete="new-password"
                           minlength="8"
                           required>

                    <button type="submit" class="main-btn">
                        إنشاء الحساب
                    </button>

                    <p class="form-footer">

                        لديك حساب بالفعل؟

                        <button type="button"
                                class="text-link"
                                data-switch="signin">

                            تسجيل الدخول

                        </button>

                    </p>

                    <p class="form-message" role="status"></p>

                </form>

            </div>

        </section>


        <!-- المساحة الزيتية المتحركة -->

        <aside class="curtain">

            <!-- محتوى الستارة عند تسجيل الدخول -->

            <div class="curtain-content curtain-signin"
                 @if($mode === 'signup') inert @endif>

                <span class="curtain-small">
                    Capstone
                </span>

                <h2>مرحباً بك في منصتنا</h2>

                <p>
                    بيئة أكاديمية موحدة لإدارة مشاريع التخرج،
                    تجمع الطالب والمشرف والمنسق في رحلة واحدة
                    من الفكرة وحتى الإنجاز.
                </p>

                <button type="button"
                        class="curtain-btn"
                        data-switch="signup">

                    إنشاء حساب طالب

                </button>

            </div>


            <!-- محتوى الستارة عند إنشاء الحساب -->

            <div class="curtain-content curtain-signup"
                 @if($mode === 'signin') inert @endif>

                <span class="curtain-small">
                    Capstone
                </span>

                <h2>ابدأ رحلتك الأكاديمية</h2>

                <p>
                    أنشئ حسابك كطالب واستفد من خدمات المنصة
                    لمتابعة مشروع تخرجك وتنظيم مراحله.
                </p>

                <button type="button"
                        class="curtain-btn"
                        data-switch="signin">

                    العودة لتسجيل الدخول

                </button>

            </div>

        </aside>

    </div>

</main>

@endsection
