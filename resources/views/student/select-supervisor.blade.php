
@extends('layouts.dashboard')

@section('title', 'اختيار المشرف الأكاديمي | Capstone')

@section('content')

@php

    // بيانات تجريبية لتصميم الواجهة

    $supervisors = [
        [
            'id' => 1,
            'name' => 'المشرف الأكاديمي الأول',
            'specialty' => 'هندسة البرمجيات',
        ],
        [
            'id' => 2,
            'name' => 'المشرف الأكاديمي الثاني',
            'specialty' => 'الذكاء الاصطناعي',
        ],
        [
            'id' => 3,
            'name' => 'المشرف الأكاديمي الثالث',
            'specialty' => 'نظم المعلومات',
        ],
        [
            'id' => 4,
            'name' => 'المشرف الأكاديمي الرابع',
            'specialty' => 'علوم الحاسوب',
        ],
    ];

@endphp


<div class="supervisors-page">

    <!-- العودة إلى فكرة المشروع -->

    <a href="{{ route('student.idea') }}"
       class="supervisor-back-link">

        → العودة إلى فكرة المشروع

    </a>


    <!-- عنوان الصفحة -->

    <section class="supervisors-heading">

        <div>

            <span class="section-subtitle">
                الإشراف الأكاديمي
            </span>

            <h1>اختر مشرف مشروعك</h1>

            <p>
                اختر المشرف الأكاديمي المناسب لفكرة مشروعك،
                وأرسل إليه طلب الإشراف.
            </p>

        </div>

        <div class="supervisors-available">

            <span></span>

            {{ count($supervisors) }} مشرفين متاحين

        </div>

    </section>


    <!-- معلومات وإرشادات -->

    <section class="supervisor-info">

        <div class="supervisor-info-icon">ⓘ</div>

        <div>

            <h3>قبل اختيار المشرف</h3>

            <p>
                اختر المشرف الذي يتناسب تخصصه مع طبيعة
                مشروعك. يتضمن طلب الإشراف فكرة المشروع
                وبيانات الفريق، ويحق للمشرف قبول الطلب
                أو رفضه.
            </p>

        </div>

    </section>


    <!-- البحث عن المشرفين -->

    <section class="supervisors-search">

        <div>

            <h2>المشرفون الأكاديميون</h2>

            <p>قائمة المشرفين المتاحين للإشراف.</p>

        </div>

        <div class="supervisor-search-box">

            <svg width="19" height="19"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 aria-hidden="true">

                <circle cx="11" cy="11" r="7"/>

                <path d="m16 16 5 5"/>

            </svg>

            <input
                type="search"
                id="supervisor-search"
                aria-label="البحث عن مشرف"
                placeholder="ابحث بالاسم أو التخصص...">

        </div>

    </section>


    <!-- قائمة المشرفين -->

    <section class="supervisors-grid">

        @foreach ($supervisors as $supervisor)

            <article
                class="supervisor-card"
                data-supervisor-card
                data-search="{{ $supervisor['name'] }} {{ $supervisor['specialty'] }}">

                <div class="supervisor-card-top">

                    <div class="supervisor-avatar">

                        <svg width="30" height="30"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.5"
                             aria-hidden="true">

                            <circle cx="12" cy="8" r="4"/>

                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                        </svg>

                    </div>

                    <span class="supervisor-available-badge">

                        <span></span>

                        متاح للإشراف

                    </span>

                </div>


                <h3>{{ $supervisor['name'] }}</h3>

                <p class="supervisor-specialty">
                    {{ $supervisor['specialty'] }}
                </p>

                <div class="supervisor-card-divider"></div>

                <button
                    type="button"
                    class="supervisor-select-btn"
                    data-select-supervisor
                    data-id="{{ $supervisor['id'] }}"
                    data-name="{{ $supervisor['name'] }}"
                    data-specialty="{{ $supervisor['specialty'] }}"
                    aria-pressed="false">

                    اختيار المشرف

                    <span>←</span>

                </button>

            </article>

        @endforeach

    </section>


    <!-- عدم وجود نتائج البحث -->

    <div
        id="supervisor-no-results"
        class="supervisor-no-results"
        hidden>

        <h3>لا توجد نتائج مطابقة</h3>

        <p>جرّب البحث باسم آخر أو تخصص مختلف.</p>

    </div>


    <!-- تأكيد المشرف المختار -->

    <section
        class="supervisor-confirm-card"
        id="supervisor-confirm-card"
        hidden>

        <span class="section-subtitle">
            تأكيد الاختيار
        </span>

        <h2>إرسال طلب الإشراف</h2>

        <p>لقد اخترت المشرف الأكاديمي التالي:</p>

        <div class="selected-supervisor">

            <div class="supervisor-avatar">م</div>

            <div>

                <h3 id="selected-supervisor-name"></h3>

                <p id="selected-supervisor-specialty"></p>

            </div>

        </div>

        <p class="supervisor-confirm-note">

            سيتم إرفاق فكرة المشروع وبيانات الفريق
            مع طلب الإشراف عند تشغيل النظام الفعلي.

        </p>

        <div class="supervisor-confirm-actions">

            <button
                type="button"
                id="send-supervision-request"
                class="supervisor-select-btn">

                إرسال طلب الإشراف

            </button>

            <button
                type="button"
                id="cancel-supervisor-selection"
                class="supervisor-cancel-btn">

                إلغاء الاختيار

            </button>

        </div>

    </section>


    <!-- حالة طلب الإشراف -->

    <section class="supervision-status-card">

        <div class="section-heading">

            <div>

                <span class="section-subtitle">
                    متابعة الطلب
                </span>

                <h2>حالة طلب الإشراف</h2>

            </div>

            <span
                id="supervision-status"
                class="supervision-status-badge"
                data-state="idle">

                لم يُرسل بعد

            </span>

        </div>


        <div class="supervision-status-content"
             aria-live="polite">

            <h3 id="requested-supervisor-name">
                لا يوجد طلب إشراف
            </h3>

            <p id="supervision-status-message">
                اختر أحد المشرفين المتاحين وأرسل
                طلب الإشراف لمتابعة مشروعك.
            </p>

        </div>


        <!-- أدوات المعاينة المؤقتة -->

        <div id="supervision-demo-actions"
             class="supervision-demo-actions"
             hidden>

            <p>
                أدوات اختبار الواجهة فقط — لن تظهر
                للطالب في النظام الفعلي.
            </p>

            <button
                type="button"
                id="demo-accept-supervision"
                class="supervisor-demo-btn">

                محاكاة قبول الطلب

            </button>

            <button
                type="button"
                id="demo-reject-supervision"
                class="supervisor-demo-btn">

                محاكاة رفض الطلب

            </button>

        </div>

    </section>

</div>

@endsection
