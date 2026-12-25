
@extends('layouts.dashboard')

@section('title', 'الملف الشخصي | Capstone')

@section('content')

<div class="profile-page" id="student-profile-backend">

    {{-- عنوان الصفحة --}}

    <section class="profile-heading">

        <div>

            <span class="profile-eyebrow">
                إعدادات الحساب
            </span>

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


    {{-- رسائل نجاح العمليات --}}

    @if (session('success'))

        <section class="profile-section" role="status">

            <p style="color: #4B5A3C;">

                ✓ {{ session('success') }}

            </p>

        </section>

    @endif


    {{-- رسائل أخطاء التحقق --}}

    @if ($errors->any())

        <section class="profile-section" role="alert">

            <div style="color: #B42318;">

                <strong>يرجى مراجعة البيانات التالية:</strong>

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </section>

    @endif


    {{-- بطاقة الملف الشخصي الرئيسية --}}

    <section class="profile-overview">

        <div class="profile-overview-main">

            <div class="profile-avatar-wrapper">

                <div class="profile-avatar">

                    <span>
                        {{ mb_substr(trim($user->name), 0, 1) }}
                    </span>

                </div>

            </div>


            <div class="profile-overview-info">

                <span class="profile-welcome">

                    مرحباً بك في منصة Capstone

                </span>

                <h2>{{ $user->name }}</h2>

                <p>{{ $user->email }}</p>

                <div class="profile-tags">

                    <span>طالب</span>

                    <span>
                        {{ $user->is_active ? 'حساب نشط' : 'حساب غير نشط' }}
                    </span>

                </div>

            </div>

        </div>


        <div class="profile-overview-side">

            <span>الحساب الشخصي</span>

            <strong>Capstone</strong>

            <small>
                منصة إدارة دورة حياة مشاريع التخرج
            </small>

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


        <form method="POST"
              action="{{ route('student.profile.update') }}">

            @csrf

            @method('PATCH')


            <div class="profile-fields-grid">

                {{-- الاسم الكامل --}}

                <div class="profile-field">

                    <label for="profile-name">

                        الاسم الكامل

                    </label>

                    <input
                        type="text"
                        id="profile-name"
                        value="{{ $user->name }}"
                        readonly
                    >

                </div>


                {{-- البريد الإلكتروني --}}

                <div class="profile-field">

                    <label for="profile-email">

                        البريد الإلكتروني الجامعي

                    </label>

                    <input
                        type="email"
                        id="profile-email"
                        value="{{ $user->email }}"
                        readonly
                    >

                </div>


                {{-- رقم الهاتف --}}

                <div class="profile-field">

                    <label for="profile-phone">

                        رقم الهاتف

                    </label>

                    <input
                        type="tel"
                        id="profile-phone"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="أدخل رقم الهاتف"
                        maxlength="20"
                        autocomplete="tel"
                        dir="ltr"
                    >

                    @error('phone')

                        <small style="color: #B42318;">

                            {{ $message }}

                        </small>

                    @enderror

                </div>

            </div>


            <div class="profile-academic-note">

                <span>ⓘ</span>

                يمكنك تعديل رقم الهاتف فقط.
                لتصحيح الاسم أو البريد الإلكتروني الجامعي،
                يرجى التواصل مع المنسق الأكاديمي.

            </div>


            <div class="profile-form-actions">

                <button
                    type="reset"
                    class="profile-btn profile-btn-light">

                    إلغاء التعديلات

                </button>


                <button
                    type="submit"
                    class="profile-btn profile-btn-primary">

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

            {{-- الرقم الجامعي --}}

            <div class="profile-field">

                <label for="profile-student-number">

                    الرقم الجامعي

                </label>

                <input
                    type="text"
                    id="profile-student-number"
                    value="{{ $student->student_number }}"
                    readonly
                >

            </div>


            {{-- القسم الأكاديمي --}}

            <div class="profile-field">

                <label for="profile-department">

                    القسم الأكاديمي

                </label>

                <input
                    type="text"
                    id="profile-department"
                    value="{{ $department->name }}"
                    readonly
                >

            </div>


            {{-- الدفعة --}}

            <div class="profile-field">

                <label for="profile-batch">

                    الدفعة

                </label>

                <input
                    type="text"
                    id="profile-batch"
                    value="{{ $batch->name }}"
                    readonly
                >

            </div>


            {{-- العام الدراسي --}}

            <div class="profile-field">

                <label for="profile-academic-year">

                    العام الدراسي

                </label>

                <input
                    type="text"
                    id="profile-academic-year"
                    value="{{ $academicYear->name }}"
                    readonly
                >

            </div>

        </div>


        <div class="profile-academic-note">

            <span>ⓘ</span>

            البيانات الأكاديمية للعرض فقط،
            ويتم تحديثها من خلال المنسق الأكاديمي.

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


        <form
            method="POST"
            action="{{ route('student.profile.password.update') }}"
            data-confirm="هل أنت متأكد من تغيير كلمة المرور؟">

            @csrf

            @method('PUT')


            <div class="profile-fields-grid">

                {{-- كلمة المرور الحالية --}}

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
                        required
                    >

                    @error('current_password')

                        <small style="color: #B42318;">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- كلمة المرور الجديدة --}}

                <div class="profile-field">

                    <label for="profile-new-password">

                        كلمة المرور الجديدة

                    </label>

                    <input
                        type="password"
                        id="profile-new-password"
                        name="password"
                        placeholder="أدخل كلمة المرور الجديدة"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >

                    @error('password')

                        <small style="color: #B42318;">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- تأكيد كلمة المرور الجديدة --}}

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
                        minlength="8"
                        maxlength="72"
                        required
                    >

                </div>

            </div>


            <div class="profile-academic-note">

                <span>ⓘ</span>

                يجب ألا تقل كلمة المرور الجديدة عن 8 أحرف،
                وأن تختلف عن كلمة المرور الحالية.

            </div>


            <div class="profile-form-actions">

                <button
                    type="submit"
                    class="profile-btn profile-btn-primary">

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
