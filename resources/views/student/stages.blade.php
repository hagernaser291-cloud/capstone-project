
@extends('layouts.dashboard')

@section('title', 'مراحل المشروع | Capstone')

@section('content')

<div class="stages-page" id="stages-page">

    <!-- عنوان الصفحة -->

    <section class="idea-heading">

        <div>
            <span class="section-subtitle">رحلة تنفيذ المشروع</span>

            <h1>مراحل مشروع التخرج</h1>

            <p>
                تابع تقدم مشروعك ونظم مهام فريقك
                خطوة بخطوة حتى الإنجاز النهائي.
            </p>
        </div>

        <span class="proposal-status" id="stages-overall-status">
            المشروع قيد التنفيذ
        </span>

    </section>


    @php

        $stages = [

            [
                'number' => '01',
                'title' => 'تحليل المتطلبات',
                'description' => 'فهم المشكلة وتحديد أهداف المشروع ومتطلباته.',
                'goal' => 'تحديد نطاق المشروع والمتطلبات الوظيفية وغير الوظيفية.',
                'tasks' => [
                    'تحديد مشكلة المشروع وأهدافه',
                    'جمع وتحليل متطلبات النظام',
                    'إعداد وثيقة المتطلبات',
                ],
                'done' => [true, true, true],
            ],

            [
                'number' => '02',
                'title' => 'التصميم',
                'description' => 'تصميم بنية النظام وقاعدة البيانات والواجهات.',
                'goal' => 'إعداد التصور الكامل للنظام قبل البدء بالبرمجة.',
                'tasks' => [
                    'تصميم قاعدة البيانات',
                    'إعداد مخططات النظام',
                    'تصميم واجهات المستخدم',
                ],
                'done' => [true, false, false],
            ],

            [
                'number' => '03',
                'title' => 'البرمجة والتطوير',
                'description' => 'تحويل التصميم إلى نظام عملي متكامل.',
                'goal' => 'تنفيذ وظائف النظام وربط الواجهات بقاعدة البيانات.',
                'tasks' => [
                    'تطوير الواجهات الأمامية',
                    'برمجة وظائف النظام الخلفية',
                    'ربط النظام بقاعدة البيانات',
                ],
                'done' => [false, false, false],
            ],

            [
                'number' => '04',
                'title' => 'الاختبار',
                'description' => 'التحقق من جودة النظام ومعالجة الأخطاء.',
                'goal' => 'التأكد من أن النظام يعمل وفق المتطلبات المحددة.',
                'tasks' => [
                    'اختبار وظائف النظام',
                    'اكتشاف الأخطاء ومعالجتها',
                    'اختبار تجربة المستخدم',
                ],
                'done' => [false, false, false],
            ],

            [
                'number' => '05',
                'title' => 'التسليم النهائي',
                'description' => 'تجهيز المشروع وتوثيقه استعداداً للمناقشة.',
                'goal' => 'إتمام المشروع وتجهيز جميع متطلبات التسليم.',
                'tasks' => [
                    'إعداد التوثيق النهائي',
                    'تجهيز العرض التقديمي',
                    'تسليم النسخة النهائية للمشروع',
                ],
                'done' => [false, false, false],
            ],

        ];

    @endphp


    <!-- ملخص الإنجاز -->

    <section class="stages-overview-card">

        <div class="stages-overview-content">

            <span>رحلة إنجاز مشروعك</span>

            <h2>
                كل خطوة تقربك من الإنجاز
            </h2>

            <p>
                تابع مراحل مشروعك وتأكد من إنجاز
                المهام المطلوبة مع فريقك.
            </p>

        </div>

        <div class="stages-overview-progress">

            <strong id="stages-progress-value">27%</strong>

            <span>نسبة الإنجاز الكلية</span>

            <div class="stages-overview-track">

                <span id="stages-overall-bar"
                      style="width: 27%">
                </span>

            </div>

        </div>

    </section>


    <!-- إحصائيات المشروع -->

    <section class="stage-summary-grid">

        <article class="stage-summary-card">

            <span class="stage-summary-icon">✓</span>

            <div>
                <strong id="completed-stages">1</strong>
                <span>مراحل مكتملة</span>
            </div>

        </article>


        <article class="stage-summary-card">

            <span class="stage-summary-icon">◷</span>

            <div>
                <strong id="active-stages">1</strong>
                <span>مراحل قيد التنفيذ</span>
            </div>

        </article>


        <article class="stage-summary-card">

            <span class="stage-summary-icon">○</span>

            <div>
                <strong id="upcoming-stages">3</strong>
                <span>مراحل لم تبدأ</span>
            </div>

        </article>

    </section>


    <!-- المرحلة القادمة -->

    <section class="stage-next-card">

        <div class="stage-next-icon">↗</div>

        <div>

            <span>خطوتك القادمة</span>

            <h3 id="next-stage-title">
                استكمال مرحلة التصميم
            </h3>

            <p id="next-stage-description">
                أكمل المهام المتبقية للانتقال إلى مرحلة البرمجة والتطوير.
            </p>

        </div>

    </section>


    <!-- جميع المراحل -->

    <section class="stages-list-section">

        <div class="section-heading">

            <div>

                <span class="section-subtitle">
                    خطة العمل الأكاديمية
                </span>

                <h2>مراحل تنفيذ المشروع</h2>

            </div>

            <span class="members-count">
                05 مراحل
            </span>

        </div>


        <div class="stages-grid">

            @foreach ($stages as $stage)

                @php

                    $doneCount = count(
                        array_filter($stage['done'])
                    );

                    $totalTasks = count($stage['tasks']);

                    $percentage = (int) round(
                        ($doneCount / $totalTasks) * 100
                    );

                    $stageStatus = $percentage === 100
                        ? 'مكتملة'
                        : ($percentage > 0
                            ? 'قيد التنفيذ'
                            : 'لم تبدأ');

                    $state = $percentage === 100
                        ? 'completed'
                        : ($percentage > 0
                            ? 'active'
                            : 'upcoming');

                @endphp


                <article class="stage-card"
                         data-stage-card
                         data-state="{{ $state }}">

                    <!-- رأس البطاقة -->

                    <div class="stage-card-header">

                        <div class="stage-number">
                            {{ $stage['number'] }}
                        </div>

                        <span class="stage-status"
                              data-stage-status
                              data-state="{{ $state }}">

                            {{ $stageStatus }}

                        </span>

                    </div>


                    <!-- معلومات المرحلة -->

                    <div class="stage-card-information">

                        <h3>{{ $stage['title'] }}</h3>

                        <p>{{ $stage['description'] }}</p>

                    </div>


                    <!-- نسبة الإنجاز -->

                    <div class="stage-progress-information">

                        <span>تقدم المرحلة</span>

                        <strong data-stage-percentage>
                            {{ $percentage }}%
                        </strong>

                    </div>


                    <div class="stage-progress-track">

                        <span data-stage-progress-bar
                              style="width: {{ $percentage }}%">
                        </span>

                    </div>


                    <!-- هدف المرحلة -->

                    <div class="stage-goal">

                        <strong>هدف المرحلة</strong>

                        <p>{{ $stage['goal'] }}</p>

                    </div>


                    <!-- المهام -->

                    <div class="stage-tasks-heading">

                        <h4>المهام المطلوبة</h4>

                        <span data-stage-task-count>
                            {{ $doneCount }}/{{ $totalTasks }}
                        </span>

                    </div>


                    <div class="stage-task-list">

                        @foreach ($stage['tasks'] as $taskIndex => $task)

                            <label class="stage-task">

                                <input
                                    type="checkbox"
                                    data-stage-task
                                    @checked($stage['done'][$taskIndex])>

                                <span>{{ $task }}</span>

                            </label>

                        @endforeach

                    </div>


                    <div class="stage-card-footer">

                        <span>إنجاز مهام المرحلة</span>

                        <span data-stage-footer-status>
                            {{ $stageStatus }}
                        </span>

                    </div>

                </article>

            @endforeach

        </div>

    </section>


    <!-- ملاحظة ختامية -->

    <section class="stage-guidance-card">

        <span class="stage-guidance-icon">ⓘ</span>

        <div>

            <h3>تذكير لفريق المشروع</h3>

            <p>
                احرصوا على مراجعة المهام وتحديث تقدم العمل
                باستمرار، والتأكد من إنجاز متطلبات كل مرحلة
                قبل الانتقال إلى المرحلة التالية.
            </p>

        </div>

    </section>


</div>

@endsection
