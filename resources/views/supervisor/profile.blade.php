
@extends('layouts.dashboard')

@section('title', 'الملف الشخصي | Capstone')

@section('content')

@php

    $supervisor = [
        'name' => 'د. أحمد محمد',
        'email' => 'supervisor@example.com',
        'department' => 'هندسة البرمجيات',
        'degree' => 'أستاذ مساعد',
        'specialization' => 'هندسة البرمجيات',
        'phone' => '',
        'bio' => 'مشرف أكاديمي متخصص في هندسة البرمجيات وتطوير الأنظمة.',
    ];

    $stats = [
        ['value' => 3, 'label' => 'مشاريع تحت الإشراف'],
        ['value' => 2, 'label' => 'طلبات إشراف جديدة'],
        ['value' => 0, 'label' => 'مشاريع مكتملة'],
    ];

@endphp

<div id="supervisor-profile-page">

    {{-- عنوان الصفحة --}}

    <section class="sf-heading">

        <div>

            <span class="sf-eyebrow">
                إدارة الحساب الأكاديمي
            </span>

            <h1>الملف الشخصي</h1>

            <p>
                إدارة معلوماتك الشخصية والأكاديمية
                وإعدادات حسابك في المنصة.
            </p>

        </div>

        <span class="sf-status">
            <i></i>
            المشرف الأكاديمي
        </span>

    </section>


    {{-- البطاقة الشخصية --}}

    <section class="sf-hero">

        <div class="sf-profile-top">

            <div class="sf-photo-area">

                <div class="sf-avatar" id="sf-avatar">

                    <span>م</span>

                </div>

                <label for="sf-photo" class="sf-photo-btn">

                    تغيير الصورة

                </label>

                <input
                    type="file"
                    id="sf-photo"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >

                <small>الحد الأقصى 3 MB</small>

            </div>


            <div class="sf-profile-info">

                <span class="sf-profile-role">
                    المشرف الأكاديمي
                </span>

                <h2 id="sf-display-name">
                    {{ $supervisor['name'] }}
                </h2>

                <p id="sf-display-department">
                    {{ $supervisor['department'] }}
                </p>

                <p id="sf-display-degree">
                    {{ $supervisor['degree'] }}
                </p>

                <span id="sf-display-email" dir="ltr">
                    {{ $supervisor['email'] }}
                </span>

            </div>

        </div>

        <p id="sf-photo-feedback"
           class="sf-photo-feedback"
           role="status"
           aria-live="polite"
           hidden></p>


        {{-- الإحصائيات --}}

        <div class="sf-hero-stats">

            @foreach ($stats as $stat)

                <div>

                    <strong>{{ $stat['value'] }}</strong>

                    <span>{{ $stat['label'] }}</span>

                </div>

            @endforeach

        </div>

    </section>


    {{-- المعلومات الشخصية والأكاديمية --}}

    <section class="sf-panel">

        <div class="sf-panel-heading">

            <div>

                <span class="sf-eyebrow">
                    معلومات الحساب
                </span>

                <h2>المعلومات الشخصية والأكاديمية</h2>

                <p>
                    استعرض بياناتك وحدّث معلومات حسابك.
                </p>

            </div>

            <div class="sf-section-icon">✎</div>

        </div>


        <form id="sf-info-form">

            <div class="sf-form-grid">

                <div class="sf-field">

                    <label for="sf-name">
                        الاسم الكامل <b>*</b>
                    </label>

                    <input
                        type="text"
                        id="sf-name"
                        value="{{ $supervisor['name'] }}"
                        maxlength="100"
                        required
                    >

                </div>


                <div class="sf-field">

                    <label for="sf-email">
                        البريد الإلكتروني الجامعي <b>*</b>
                    </label>

                    <input
                        type="email"
                        id="sf-email"
                        value="{{ $supervisor['email'] }}"
                        dir="ltr"
                        required
                    >

                </div>


                <div class="sf-field">

                    <label for="sf-department">
                        القسم الأكاديمي <b>*</b>
                    </label>

                    <input
                        type="text"
                        id="sf-department"
                        value="{{ $supervisor['department'] }}"
                        required
                    >

                </div>


                <div class="sf-field">

                    <label for="sf-degree">
                        الدرجة الأكاديمية <b>*</b>
                    </label>

                    <select id="sf-degree" required>

                        @foreach ([
                            'أستاذ',
                            'أستاذ مشارك',
                            'أستاذ مساعد',
                            'مدرس',
                            'محاضر',
                            'معيد'
                        ] as $degree)

                            <option
                                value="{{ $degree }}"
                                @selected($supervisor['degree'] === $degree)
                            >

                                {{ $degree }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <div class="sf-field">

                    <label for="sf-specialization">
                        التخصص الأكاديمي
                    </label>

                    <input
                        type="text"
                        id="sf-specialization"
                        value="{{ $supervisor['specialization'] }}"
                    >

                </div>


                <div class="sf-field">

                    <label for="sf-phone">
                        رقم الهاتف
                    </label>

                    <input
                        type="tel"
                        id="sf-phone"
                        value="{{ $supervisor['phone'] }}"
                        placeholder="أدخل رقم الهاتف"
                        maxlength="20"
                        dir="ltr"
                    >

                </div>


                <div class="sf-field sf-full">

                    <label for="sf-bio">
                        نبذة أكاديمية
                    </label>

                    <textarea
                        id="sf-bio"
                        rows="4"
                        maxlength="1000"
                        placeholder="اكتب نبذة مختصرة عن خبرتك وتخصصك..."
                    >{{ $supervisor['bio'] }}</textarea>

                </div>

            </div>


            <div class="sf-actions">

                <button type="submit" class="sf-btn sf-save">

                    حفظ التعديلات ✓

                </button>

                <button type="button"
                        id="sf-cancel"
                        class="sf-btn sf-cancel">

                    إلغاء التعديلات

                </button>

            </div>

            <p class="sf-feedback"
               id="sf-info-feedback"
               role="status"
               aria-live="polite"
               hidden></p>

        </form>

    </section>


    {{-- أمان الحساب --}}

    <section class="sf-panel">

        <div class="sf-panel-heading">

            <div>

                <span class="sf-eyebrow">
                    الخصوصية والحماية
                </span>

                <h2>أمان الحساب</h2>

                <p>
                    حافظ على أمان حسابك من خلال
                    استخدام كلمة مرور قوية.
                </p>

            </div>

            <div class="sf-section-icon">

                <svg width="25" height="25"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6">

                    <rect x="5" y="10"
                          width="14" height="11" rx="2"/>

                    <path d="M8 10V6a4 4 0 0 1 8 0v4"/>

                    <path d="M12 14v3"/>

                </svg>

            </div>

        </div>


        <form id="sf-password-form">

            <div class="sf-form-grid">

                <div class="sf-field sf-full">

                    <label for="sf-current-password">
                        كلمة المرور الحالية
                    </label>

                    <input
                        type="password"
                        id="sf-current-password"
                        autocomplete="current-password"
                        placeholder="أدخل كلمة المرور الحالية"
                        required
                    >

                </div>


                <div class="sf-field">

                    <label for="sf-new-password">
                        كلمة المرور الجديدة
                    </label>

                    <input
                        type="password"
                        id="sf-new-password"
                        autocomplete="new-password"
                        minlength="8"
                        placeholder="8 أحرف على الأقل"
                        required
                    >

                </div>


                <div class="sf-field">

                    <label for="sf-confirm-password">
                        تأكيد كلمة المرور
                    </label>

                    <input
                        type="password"
                        id="sf-confirm-password"
                        autocomplete="new-password"
                        required
                    >

                </div>

            </div>

            <label class="sf-show-password">

                <input type="checkbox"
                       id="sf-toggle-password">

                إظهار كلمات المرور

            </label>


            <button type="submit"
                    class="sf-btn sf-password-btn">

                تحديث كلمة المرور

            </button>


            <p class="sf-feedback"
               id="sf-password-feedback"
               role="status"
               aria-live="polite"
               hidden></p>

        </form>

    </section>


    {{-- معلومات إرشادية --}}

    <div class="sf-guidance">

        <span>ⓘ</span>

        <div>

            <h3>حساب أكاديمي آمن ومحدّث</h3>

            <p>
                احرص على تحديث معلوماتك الأكاديمية
                والمحافظة على خصوصية بيانات حسابك.
            </p>

        </div>

    </div>

</div>

@endsection
