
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

                {{-- رسالة نجاح تفعيل الحساب --}}

                @if(session('success'))

                    <div role="status"
                         style="color:#4B5A3C;
                                background:#EEF5E8;
                                padding:12px;
                                border-radius:8px;
                                margin-bottom:12px;
                                font-size:13px;">

                        {{ session('success') }}

                    </div>

                @endif

                <form method="POST"
                      action="{{ route('auth.login') }}">

                    @csrf

                    <label for="login-role">
                        نوع الحساب
                    </label>

                    <select id="login-role"
                            name="role"
                            required>

                        <option value="" disabled
                            @selected(!old('role'))>
                            اختر نوع الحساب
                        </option>

                        <option value="student"
                            @selected(old('role') === 'student')>
                            طالب
                        </option>

                        <option value="supervisor"
                            @selected(old('role') === 'supervisor')>
                            مشرف أكاديمي
                        </option>

                        <option value="coordinator"
                            @selected(old('role') === 'coordinator')>
                            منسق أكاديمي
                        </option>

                        <option value="admin"
                            @selected(old('role') === 'admin')>
                            المدير العام
                        </option>

                    </select>

                    <label for="login-email">
                        البريد الإلكتروني
                    </label>

                    <input type="email"
                           id="login-email"
                           name="email"
                           value="{{ $mode === 'signin' ? old('email') : '' }}"
                           placeholder="أدخل بريدك الإلكتروني"
                           autocomplete="email"
                           maxlength="255"
                           required>

                    <label for="login-password">
                        كلمة المرور
                    </label>

                    <input type="password"
                           id="login-password"
                           name="password"
                           placeholder="أدخل كلمة المرور"
                           autocomplete="current-password"
                           required>

                    <button type="submit"
                            class="main-btn">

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

                    {{-- أخطاء تسجيل الدخول --}}

                    @if($errors->login->any() || $errors->getBag('default')->any())

                        <div role="alert"
                             style="color:#B42318;
                                    background:#FDECEC;
                                    padding:12px;
                                    border-radius:8px;
                                    margin-top:12px;
                                    font-size:13px;">

                            @foreach($errors->login->all() as $error)

                                <p>{{ $error }}</p>

                            @endforeach

                            @foreach($errors->getBag('default')->all() as $error)

                                <p>{{ $error }}</p>

                            @endforeach

                        </div>

                    @endif

                    <p class="form-message"
                       role="status"></p>

                </form>

            </div>

        </section>


        <!-- نموذج تفعيل حساب الطالب -->

        <section class="form-panel signup-panel"
                 @if($mode === 'signin') inert @endif>

            <div class="form-content">

                <div class="auth-logo">
                    <span>Ca</span>pstone
                </div>

                <h1>إنشاء حساب طالب</h1>

                <p class="form-subtitle">
                    فعّل حسابك باستخدام بياناتك الجامعية
                    ورمز التفعيل المستلم من المنسق الأكاديمي.
                </p>

                <form method="POST"
                      action="{{ route('auth.register') }}">

                    @csrf

                    <label for="register-email">
                        البريد الإلكتروني الجامعي
                    </label>

                    <input type="email"
                           id="register-email"
                           name="email"
                           value="{{ $mode === 'signup' ? old('email') : '' }}"
                           placeholder="أدخل بريدك الجامعي"
                           autocomplete="email"
                           maxlength="255"
                           required>

                    <label for="register-student-id">
                        رقم القيد الجامعي
                    </label>

                    <input type="text"
                           id="register-student-id"
                           name="student_id"
                           value="{{ $mode === 'signup' ? old('student_id') : '' }}"
                           placeholder="أدخل رقم القيد الجامعي"
                           maxlength="255"
                           required>

                    <label for="register-activation-code">
                        رمز التفعيل
                    </label>

                    <input type="text"
                           id="register-activation-code"
                           name="activation_code"
                           placeholder="أدخل رمز التفعيل المكون من 6 أرقام"
                           inputmode="numeric"
                           autocomplete="one-time-code"
                           pattern="[0-9]{6}"
                           minlength="6"
                           maxlength="6"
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

                    <button type="submit"
                            class="main-btn">

                        تفعيل الحساب

                    </button>

                    <p class="form-footer">

                        لديك حساب بالفعل؟

                        <button type="button"
                                class="text-link"
                                data-switch="signin">

                            تسجيل الدخول

                        </button>

                    </p>

                    {{-- أخطاء تفعيل الحساب --}}

                    @if($errors->register->any())

                        <div role="alert"
                             style="color:#B42318;
                                    background:#FDECEC;
                                    padding:12px;
                                    border-radius:8px;
                                    margin-top:12px;
                                    font-size:13px;">

                            @foreach($errors->register->all() as $error)

                                <p>{{ $error }}</p>

                            @endforeach

                        </div>

                    @endif

                    <p class="form-message"
                       role="status"></p>

                </form>

            </div>

        </section>


        <!-- المساحة الزيتية المتحركة -->

        <aside class="curtain">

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


            <div class="curtain-content curtain-signup"
                 @if($mode === 'signin') inert @endif>

                <span class="curtain-small">
                    Capstone
                </span>

                <h2>ابدأ رحلتك الأكاديمية</h2>

                <p>
                    فعّل حسابك واستفد من خدمات المنصة
                    لمتابعة مشروع تخرجك وتنظيم مراحله
                    والتواصل مع فريقك الأكاديمي.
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
