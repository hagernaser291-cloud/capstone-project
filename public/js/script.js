
/* ==========================================
   01. التبديل بين تسجيل الدخول وإنشاء الحساب
========================================== */

function initAuthPortal() {

    const portal = document.getElementById('portal');

    // التأكد من وجود صفحة تسجيل الدخول
    if (!portal) return;

    const switchButtons =
        portal.querySelectorAll('[data-switch]');

    const signinPanel =
        portal.querySelector('.signin-panel');

    const signupPanel =
        portal.querySelector('.signup-panel');

    const curtainSignin =
        portal.querySelector('.curtain-signin');

    const curtainSignup =
        portal.querySelector('.curtain-signup');


    function switchMode(mode) {

        if (!['signin', 'signup'].includes(mode)) {
            return;
        }

        portal.dataset.mode = mode;

        const isSignin = mode === 'signin';

        // منع التفاعل مع النموذج المخفي
        signinPanel.inert = !isSignin;

        signupPanel.inert = isSignin;

        curtainSignin.inert = !isSignin;

        curtainSignup.inert = isSignin;
    }


    switchButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const nextMode = button.dataset.switch;

            switchMode(nextMode);

            const activePanel =
                nextMode === 'signin'
                    ? signinPanel
                    : signupPanel;

            activePanel.querySelector('input')
                ?.focus({ preventScroll: true });

        });

    });

    // تهيئة النموذج عند فتح الصفحة
    switchMode(portal.dataset.mode);

}


/* ==========================================
   02. إظهار رقم القيد عند اختيار طالب
========================================== */

function initAccountRole() {

    const role =
        document.getElementById('login-role');

    const studentField =
        document.getElementById('student-field');

    const studentInput =
        document.getElementById('login-student-id');

    if (!role || !studentField || !studentInput) {
        return;
    }

    function updateStudentField() {

        const isStudent = role.value === 'student';

        studentField.hidden = !isStudent;

        studentInput.required = isStudent;

        studentInput.disabled = !isStudent;

    }

    role.addEventListener('change', updateStudentField);

    updateStudentField();

}


/* ==========================================
   03. التحقق من تطابق كلمة المرور
========================================== */

function initPasswordValidation() {

    const password =
        document.getElementById('register-password');

    const confirmPassword =
        document.getElementById('confirm-password');

    if (!password || !confirmPassword) return;

    function checkPassword() {

        if (
            confirmPassword.value &&
            password.value !== confirmPassword.value
        ) {

            confirmPassword.setCustomValidity(
                'كلمتا المرور غير متطابقتين.'
            );

        } else {

            confirmPassword.setCustomValidity('');

        }

    }

    password.addEventListener('input', checkPassword);

    confirmPassword.addEventListener('input', checkPassword);

}


/* ==========================================
   04. النماذج التجريبية Frontend
========================================== */

function initDemoForms() {

    const forms =
        document.querySelectorAll('[data-demo-form]');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            // منع إرسال النموذج قبل ربط Backend
            event.preventDefault();

            if (!form.reportValidity()) return;

            const message =
                form.querySelector('.form-message');

            if (message) {

                message.textContent =
                    'هذه واجهة تجريبية، لم يتم ربط النظام بقاعدة البيانات بعد.';

            }

        });

    });

}


/* ==========================================
   05. وظائف لوحة التحكم - لاحقاً
========================================== */


/* ==========================================
   06. وظائف واجهات الطالب - لاحقاً
========================================== */


/* ==========================================
   07. وظائف واجهات المشرف - لاحقاً
========================================== */


/* ==========================================
   08. وظائف واجهات المنسق - لاحقاً
========================================== */


/* ==========================================
   09. تشغيل وظائف المشروع
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    initAuthPortal();

    initAccountRole();

    initPasswordValidation();

    initDemoForms();

});

/* ==========================================
   صفحة إدارة الفريق Team Page
========================================== */

(() => {

    const teamPage = document.querySelector('.team-page');

    // التأكد من أننا داخل صفحة الفريق
    if (!teamPage) return;


    const panels = teamPage.querySelectorAll('.team-form-panel');


    // فتح نموذج الإنشاء أو الانضمام
    teamPage.querySelectorAll('[data-team-panel]').forEach(button => {

        button.addEventListener('click', () => {

            const selected = button.dataset.teamPanel;

            panels.forEach(panel => {

                panel.hidden = panel.id !== `team-${selected}-panel`;

            });

            const target = document.getElementById(`team-${selected}-panel`);

            if (target) {

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

            }

        });

    });


    // إغلاق النماذج
    teamPage.querySelectorAll('[data-close-panel]').forEach(button => {

        button.addEventListener('click', () => {

            panels.forEach(panel => {
                panel.hidden = true;
            });

        });

    });


    // تجربة نموذج إنشاء الفريق
    const createForm = document.getElementById('create-team-form');

    if (createForm) {

        createForm.addEventListener('submit', event => {

            event.preventDefault();

            const feedback = document.getElementById('team-create-feedback');

            feedback.textContent =
                'تم استلام بيانات الفريق في الواجهة التجريبية. سيتم تفعيل إنشاء الفريق فعلياً عند ربط قاعدة البيانات.';

            feedback.hidden = false;

        });

    }


    // تجربة نموذج الانضمام إلى فريق
    const joinForm = document.getElementById('join-team-form');

    if (joinForm) {

        joinForm.addEventListener('submit', event => {

            event.preventDefault();

            const feedback = document.getElementById('team-join-feedback');

            feedback.textContent =
                'تم استلام رمز الدعوة في الواجهة التجريبية. سيتم التحقق من الرمز وإرسال طلب الانضمام عند ربط قاعدة البيانات.';

            feedback.hidden = false;

        });

    }

})();

/* ==========================================
   نسخ رمز دعوة الفريق
========================================== */

(() => {

    const copyButton = document.getElementById('copy-team-code');

    if (!copyButton) return;

    copyButton.addEventListener('click', async () => {

        const code = document
            .getElementById('team-invitation-code')
            .textContent.trim();

        const feedback = document.getElementById('copy-code-feedback');

        try {

            await navigator.clipboard.writeText(code);

            feedback.textContent = 'تم نسخ رمز الدعوة بنجاح.';

        } catch (error) {

            feedback.textContent =
                'تعذر النسخ التلقائي. يمكنك تحديد الرمز ونسخه يدوياً.';

        }

        feedback.hidden = false;
        const previewLink = document.getElementById('team-preview-link');

                  if (previewLink) {
                     previewLink.hidden = false;
                  }

    });

})();

/* ==========================================
   صفحة تقديم فكرة المشروع
========================================== */

(() => {

    const ideaForm =
        document.getElementById('project-idea-form');

    // التأكد من وجود صفحة فكرة المشروع

    if (!ideaForm) return;


    const feedback =
        document.getElementById('idea-feedback');

    const status =
        document.getElementById('idea-status');

    const reviewMessage =
        document.getElementById('idea-review-message');

    const steps =
        document.querySelectorAll('.idea-step');


    // تجربة إرسال فكرة المشروع

    ideaForm.addEventListener('submit', event => {

        event.preventDefault();


        const fields = ideaForm.querySelectorAll(
            'input[type="text"], textarea'
        );

        const isEmpty = Array.from(fields).some(
            field => !field.value.trim()
        );


        // التحقق من تعبئة البيانات

        if (isEmpty) {

            feedback.textContent =
                'يرجى تعبئة جميع الحقول المطلوبة.';

            feedback.hidden = false;

            return;
        }


        // محاكاة حالة إرسال الفكرة

        status.textContent =
            'بانتظار المراجعة (تجريبي)';


        feedback.textContent =
            'تمت محاكاة إرسال الفكرة بنجاح. لم يتم إرسالها إلى المنسق فعلياً.';


        feedback.hidden = false;


        reviewMessage.textContent =
            'معاينة تجريبية لحالة انتظار التوجيه الأولي من المنسق الأكاديمي.';


        // الانتقال البصري إلى المرحلة الثانية

        steps.forEach(step => {

            step.classList.remove('is-current');

        });

        if (steps[1]) {

            steps[1].classList.add('is-current');

        }

    });


    // إعادة ضبط النموذج التجريبي

    ideaForm.addEventListener('reset', () => {

        feedback.hidden = true;

        feedback.textContent = '';

        status.textContent = 'لم تُقدّم بعد';

        reviewMessage.textContent =
            'لا توجد توجيهات حالياً. ستظهر هنا ملاحظات المنسق بعد مراجعة فكرة المشروع.';


        steps.forEach(step => {

            step.classList.remove('is-current');

        });

        if (steps[0]) {

            steps[0].classList.add('is-current');

        }

    });

})();

/* ==========================================
   صفحة اختيار المشرف الأكاديمي
========================================== */

(() => {

    const page = document.querySelector('.supervisors-page');

    // التأكد من وجود الصفحة
    if (!page) return;


    const search =
        document.getElementById('supervisor-search');

    const cards =
        page.querySelectorAll('[data-supervisor-card]');

    const selectButtons =
        page.querySelectorAll('[data-select-supervisor]');

    const noResults =
        document.getElementById('supervisor-no-results');

    const confirmCard =
        document.getElementById('supervisor-confirm-card');

    const selectedName =
        document.getElementById('selected-supervisor-name');

    const selectedSpecialty =
        document.getElementById('selected-supervisor-specialty');

    const sendButton =
        document.getElementById('send-supervision-request');

    const cancelButton =
        document.getElementById('cancel-supervisor-selection');

    const statusBadge =
        document.getElementById('supervision-status');

    const requestedName =
        document.getElementById('requested-supervisor-name');

    const statusMessage =
        document.getElementById('supervision-status-message');

    const demoActions =
        document.getElementById('supervision-demo-actions');


    let selectedSupervisor = null;

    let requestState = 'idle';

    const rejectedIds = new Set();


    /* ======================================
       البحث عن مشرف
    ====================================== */

    search.addEventListener('input', () => {

        const query =
            search.value.trim().toLowerCase();

        let visibleCount = 0;

        cards.forEach(card => {

            const content =
                card.dataset.search.toLowerCase();

            const matches = content.includes(query);

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }

        });

        noResults.hidden = visibleCount !== 0;

    });


    /* ======================================
       تحديث أزرار الاختيار
    ====================================== */

    function updateButtons() {

        selectButtons.forEach(button => {

            const locked =
                requestState === 'pending' ||
                requestState === 'accepted';

            button.disabled =
                locked || rejectedIds.has(button.dataset.id);

        });

    }


    /* ======================================
       اختيار المشرف
    ====================================== */

    selectButtons.forEach(button => {

        button.addEventListener('click', () => {

            if (button.disabled) return;

            selectedSupervisor = {
                id: button.dataset.id,
                name: button.dataset.name,
                specialty: button.dataset.specialty
            };


            cards.forEach(card => {

                card.classList.remove('is-selected');

            });


            selectButtons.forEach(item => {

                item.setAttribute('aria-pressed', 'false');

            });


            button.closest('.supervisor-card')
                .classList.add('is-selected');

            button.setAttribute('aria-pressed', 'true');


            selectedName.textContent =
                selectedSupervisor.name;

            selectedSpecialty.textContent =
                selectedSupervisor.specialty;


            confirmCard.hidden = false;


            confirmCard.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        });

    });


    /* ======================================
       إلغاء اختيار المشرف
    ====================================== */

    cancelButton.addEventListener('click', () => {

        selectedSupervisor = null;

        confirmCard.hidden = true;

        cards.forEach(card => {

            card.classList.remove('is-selected');

        });

        selectButtons.forEach(button => {

            button.setAttribute('aria-pressed', 'false');

        });

    });


    /* ======================================
       محاكاة إرسال طلب الإشراف
    ====================================== */

    sendButton.addEventListener('click', () => {

        if (!selectedSupervisor) return;

        if (
            requestState === 'pending' ||
            requestState === 'accepted'
        ) return;


        requestState = 'pending';


        statusBadge.dataset.state = 'pending';

        statusBadge.textContent = 'بانتظار الرد';


        requestedName.textContent =
            selectedSupervisor.name;


        statusMessage.textContent =
            'تمت محاكاة إرسال الطلب. في النظام الفعلي سيكون الطلب بانتظار قرار المشرف الأكاديمي.';


        confirmCard.hidden = true;

        demoActions.hidden = false;


        updateButtons();


        document.querySelector('.supervision-status-card')
            .scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

    });


    /* ======================================
       محاكاة قبول طلب الإشراف
    ====================================== */

    document.getElementById('demo-accept-supervision')
        .addEventListener('click', () => {

            if (requestState !== 'pending') return;


            requestState = 'accepted';


            statusBadge.dataset.state = 'accepted';

            statusBadge.textContent = 'مقبول — تجريبي';


            statusMessage.textContent =
                'تمت محاكاة قبول الفكرة والإشراف. الخطوة التالية هي الاعتماد الرسمي لفكرة المشروع من المنسق الأكاديمي.';


            demoActions.hidden = true;


            updateButtons();

        });


    /* ======================================
       محاكاة رفض طلب الإشراف
    ====================================== */

    document.getElementById('demo-reject-supervision')
        .addEventListener('click', () => {

            if (requestState !== 'pending') return;


            requestState = 'rejected';


            statusBadge.dataset.state = 'rejected';

            statusBadge.textContent = 'مرفوض — تجريبي';


            statusMessage.textContent =
                'تمت محاكاة رفض الطلب. يمكنك الآن اختيار مشرف أكاديمي آخر وإرسال طلب جديد.';


            if (selectedSupervisor) {

                rejectedIds.add(selectedSupervisor.id);

            }


            selectedSupervisor = null;

            demoActions.hidden = true;


            cards.forEach(card => {

                card.classList.remove('is-selected');

            });


            selectButtons.forEach(button => {

                button.setAttribute('aria-pressed', 'false');

            });


            updateButtons();

        });

})();

/* ==========================================
   صفحة مقترح مشروع التخرج
========================================== */

(() => {

    const page = document.getElementById('proposal-page');

    if (!page) return;


    const form = document.getElementById('proposal-form');

    const fileInput = document.getElementById('proposal-file');

    const noteInput = document.getElementById('proposal-note');

    const filePreview =
        document.getElementById('proposal-file-preview');

    const fileName =
        document.getElementById('proposal-file-name');

    const fileSize =
        document.getElementById('proposal-file-size');

    const status =
        document.getElementById('proposal-status');

    const feedback =
        document.getElementById('proposal-feedback');

    const steps =
        page.querySelectorAll('[data-proposal-step]');

    const supervisorNote =
        document.getElementById('proposal-supervisor-note');

    const coordinatorNote =
        document.getElementById('proposal-coordinator-note');

    const coordinatorAction =
        document.getElementById('proposal-coordinator-action');

    const supervisorDemo =
        document.getElementById('proposal-supervisor-demo');

    const coordinatorDemo =
        document.getElementById('proposal-coordinator-demo');

    const demoCard =
        document.getElementById('proposal-demo');

    const approvedCard =
        document.getElementById('proposal-approved-card');


    let selectedFile = null;

    let proposalState = 'draft';

    let revisionSource = '';

    const versions = [];


    /* ======================================
       رسائل الواجهة
    ====================================== */

    function showFeedback(message) {

        feedback.textContent = message;

        feedback.hidden = false;

    }


    /* ======================================
       اختيار ملف المقترح
    ====================================== */

    fileInput.addEventListener('change', () => {

        const file = fileInput.files[0];

        selectedFile = null;

        filePreview.hidden = true;

        feedback.hidden = true;

        fileInput.setCustomValidity('');


        if (!file) return;


        const extension =
            file.name.split('.').pop().toLowerCase();

        const allowedTypes = ['pdf', 'doc', 'docx'];


        if (!allowedTypes.includes(extension)) {

            fileInput.value = '';

            showFeedback(
                'يرجى اختيار ملف بصيغة PDF أو DOC أو DOCX.'
            );

            return;

        }


        if (file.size > 10 * 1024 * 1024) {

            fileInput.value = '';

            showFeedback(
                'حجم الملف أكبر من الحد المسموح وهو 10 ميجابايت.'
            );

            return;

        }


        selectedFile = file;

        fileName.textContent = file.name;

        fileSize.textContent =
            (file.size / 1024 / 1024).toFixed(2) + ' MB';

        filePreview.hidden = false;

    });


    /* ======================================
       إزالة الملف المختار
    ====================================== */

    document.getElementById('remove-proposal-file')
        .addEventListener('click', () => {

            fileInput.value = '';

            selectedFile = null;

            filePreview.hidden = true;

            feedback.hidden = true;

        });


    /* ======================================
       مسح بيانات النموذج
    ====================================== */

    form.addEventListener('reset', () => {

        selectedFile = null;

        fileInput.setCustomValidity('');

        filePreview.hidden = true;

        feedback.hidden = true;

    });


    /* ======================================
       تحديث مسار الاعتماد
    ====================================== */

    function updateSteps(currentStep, completed = false) {

        steps.forEach((step, index) => {

            step.classList.toggle(
                'is-current',
                index === currentStep && !completed
            );

            step.classList.toggle(
                'is-completed',
                index < currentStep || completed
            );

        });

    }


    /* ======================================
       عرض سجل الإصدارات
    ====================================== */

    function renderVersions() {

        const body =
            document.getElementById('proposal-versions-body');

        body.replaceChildren();


        versions.forEach(version => {

            const row = document.createElement('tr');

            const values = [
                'V' + version.number,
                version.name,
                version.date,
                version.note || 'لا توجد ملاحظة',
                version.status
            ];


            values.forEach(value => {

                const cell = document.createElement('td');

                cell.textContent = value;

                row.appendChild(cell);

            });

            body.appendChild(row);

        });


        document.getElementById('proposal-version-count')
            .textContent = versions.length + ' إصدارات';


        document.getElementById('proposal-empty-versions')
            .hidden = versions.length > 0;


        document.getElementById('proposal-versions-table')
            .hidden = versions.length === 0;

    }


    /* ======================================
       تحديث حالة المقترح
    ====================================== */

    function setProposalState(state, label, step) {

        proposalState = state;

        status.dataset.state = state;

        status.textContent = label;


        updateSteps(step, state === 'approved');


        const latestVersion =
            versions[versions.length - 1];

        if (latestVersion) {

            latestVersion.status = label;

        }


        const editable =
            state === 'draft' ||
            state === 'revision';


        form.querySelectorAll('input, textarea, button')
            .forEach(element => {

                element.disabled = !editable;

            });


        coordinatorAction.hidden =
            state !== 'supervisor-approved';


        supervisorDemo.hidden =
            state !== 'supervisor-pending';


        coordinatorDemo.hidden =
            state !== 'coordinator-pending';


        demoCard.hidden =
            supervisorDemo.hidden &&
            coordinatorDemo.hidden;


        approvedCard.hidden =
            state !== 'approved';


        document.getElementById('submit-proposal')
            .textContent = state === 'revision'
                ? 'إرسال النسخة المعدلة للمشرف'
                : 'إرسال المقترح للمشرف';


        renderVersions();

    }


    /* ======================================
       إرسال المقترح إلى المشرف
    ====================================== */

    form.addEventListener('submit', event => {

        event.preventDefault();


        if (
            proposalState !== 'draft' &&
            proposalState !== 'revision'
        ) return;


        if (!selectedFile) {

            showFeedback('يرجى اختيار ملف المقترح أولاً.');

            return;

        }


        // الاحتفاظ بالإصدار السابق في سجل المعاينة

        versions.push({

            number: versions.length + 1,

            name: selectedFile.name,

            date: new Date().toLocaleDateString('ar'),

            note: noteInput.value.trim(),

            status: 'قيد مراجعة المشرف'

        });


        const revisedBy = revisionSource;

        revisionSource = '';


        form.reset();

        filePreview.hidden = true;

        selectedFile = null;


        setProposalState(
            'supervisor-pending',
            'قيد مراجعة المشرف — تجريبي',
            1
        );


        supervisorNote.textContent =
            'بانتظار مراجعة المشرف للإصدار الحالي.';


        coordinatorNote.textContent =
            revisedBy === 'coordinator'
                ? 'تم إعداد نسخة معدلة، وستراجع من المشرف قبل إعادة إرسالها.'
                : 'بانتظار موافقة المشرف.';


        showFeedback(
            'تمت إضافة الإصدار إلى سجل المعاينة. لم يتم رفع الملف إلى الخادم فعلياً.'
        );

    });


    /* ======================================
       محاكاة قرارات المشرف والمنسق
    ====================================== */

    page.querySelectorAll('[data-proposal-action]')
        .forEach(button => {

            button.addEventListener('click', () => {

                const action =
                    button.dataset.proposalAction;


                // موافقة المشرف

                if (
                    action === 'supervisor-approve' &&
                    proposalState === 'supervisor-pending'
                ) {

                    supervisorNote.textContent =
                        'ملاحظة تجريبية: تمت مراجعة المقترح والموافقة عليه.';


                    setProposalState(
                        'supervisor-approved',
                        'موافقة المشرف — تجريبي',
                        2
                    );

                    showFeedback(
                        'يمكن الآن معاينة إرسال النسخة الرسمية إلى المنسق.'
                    );

                }


                // طلب تعديل من المشرف

                else if (
                    action === 'supervisor-revise' &&
                    proposalState === 'supervisor-pending'
                ) {

                    supervisorNote.textContent =
                        'ملاحظة تجريبية: يرجى توضيح أهداف المشروع وتحديث منهجية التنفيذ.';


                    revisionSource = 'supervisor';


                    setProposalState(
                        'revision',
                        'تعديلات مطلوبة من المشرف',
                        0
                    );

                    showFeedback(
                        'يمكنك اختيار ملف جديد وإرسال الإصدار المعدل.'
                    );

                }


                // اعتماد المنسق

                else if (
                    action === 'coordinator-approve' &&
                    proposalState === 'coordinator-pending'
                ) {

                    coordinatorNote.textContent =
                        'قرار تجريبي: تمت الموافقة على المقترح واعتماده.';


                    setProposalState(
                        'approved',
                        'معتمد نهائياً — تجريبي',
                        4
                    );

                    showFeedback(
                        'اكتملت محاكاة اعتماد مقترح المشروع.'
                    );

                }


                // طلب تعديل من المنسق

                else if (
                    action === 'coordinator-revise' &&
                    proposalState === 'coordinator-pending'
                ) {

                    coordinatorNote.textContent =
                        'ملاحظة تجريبية: يرجى استكمال نطاق المشروع والجدول الزمني.';


                    revisionSource = 'coordinator';


                    setProposalState(
                        'revision',
                        'تعديلات مطلوبة من المنسق',
                        0
                    );

                    showFeedback(
                        'ارفع النسخة المعدلة لإعادة مراجعتها.'
                    );

                }


                // رفض المقترح

                else if (
                    action === 'coordinator-reject' &&
                    proposalState === 'coordinator-pending'
                ) {

                    coordinatorNote.textContent =
                        'قرار تجريبي: تم رفض المقترح. يرجى الرجوع إلى المنسق لمعرفة الإجراءات التالية.';


                    setProposalState(
                        'rejected',
                        'مرفوض — تجريبي',
                        3
                    );

                    showFeedback(
                        'انتهت محاكاة المراجعة بحالة الرفض.'
                    );

                }

            });

        });


    /* ======================================
       إرسال النسخة الرسمية إلى المنسق
    ====================================== */

    document.getElementById('send-proposal-coordinator')
        .addEventListener('click', () => {

            if (proposalState !== 'supervisor-approved') {
                return;
            }


            coordinatorNote.textContent =
                'بانتظار مراجعة المنسق للنسخة الرسمية.';


            setProposalState(
                'coordinator-pending',
                'قيد مراجعة المنسق — تجريبي',
                3
            );

            showFeedback(
                'تمت محاكاة إرسال المقترح إلى المنسق الأكاديمي.'
            );

        });

})();

/* ==========================================
   التفاعل مع مراحل مشروع التخرج
========================================== */

(() => {

    const page = document.getElementById('stages-page');

    if (!page) return;


    const cards = [...page.querySelectorAll('[data-stage-card]')];


    function updateStages() {

        let completedStages = 0;
        let activeStages = 0;
        let upcomingStages = 0;

        let completedTasks = 0;
        let totalTasks = 0;


        cards.forEach(card => {

            const tasks =
                [...card.querySelectorAll('[data-stage-task]')];

            const done = tasks.filter(task => task.checked).length;

            const total = tasks.length;

            const percentage = total
                ? Math.round((done / total) * 100)
                : 0;


            completedTasks += done;
            totalTasks += total;


            let state;
            let label;


            if (percentage === 100) {

                state = 'completed';
                label = 'مكتملة';
                completedStages++;

            } else if (percentage > 0) {

                state = 'active';
                label = 'قيد التنفيذ';
                activeStages++;

            } else {

                state = 'upcoming';
                label = 'لم تبدأ';
                upcomingStages++;

            }


            card.dataset.state = state;


            const status = card.querySelector('[data-stage-status]');

            status.dataset.state = state;
            status.textContent = label;


            card.querySelector(
                '[data-stage-percentage]'
            ).textContent = percentage + '%';


            card.querySelector(
                '[data-stage-progress-bar]'
            ).style.width = percentage + '%';


            card.querySelector(
                '[data-stage-task-count]'
            ).textContent = done + '/' + total;


            card.querySelector(
                '[data-stage-footer-status]'
            ).textContent = label;

        });


        /* النسبة الكلية */

        const overall = totalTasks
            ? Math.round((completedTasks / totalTasks) * 100)
            : 0;


        document.getElementById(
            'stages-progress-value'
        ).textContent = overall + '%';


        document.getElementById(
            'stages-overall-bar'
        ).style.width = overall + '%';


        document.getElementById(
            'completed-stages'
        ).textContent = completedStages;


        document.getElementById(
            'active-stages'
        ).textContent = activeStages;


        document.getElementById(
            'upcoming-stages'
        ).textContent = upcomingStages;


        /* حالة المشروع */

        const overallStatus =
            document.getElementById('stages-overall-status');


        overallStatus.textContent =
            overall === 100
                ? 'اكتمل المشروع'
                : 'المشروع قيد التنفيذ';


        /* تحديد الخطوة القادمة */

        const nextCard = cards.find(card => {

            return card.dataset.state !== 'completed';

        });


        const nextTitle =
            document.getElementById('next-stage-title');


        const nextDescription =
            document.getElementById('next-stage-description');


        if (nextCard) {

            const title =
                nextCard.querySelector('h3').textContent;

            const percentage = parseInt(
                nextCard.querySelector(
                    '[data-stage-percentage]'
                ).textContent
            );


            nextTitle.textContent = title;


            nextDescription.textContent = percentage > 0
                ? 'استكمل المهام المتبقية في هذه المرحلة.'
                : 'ابدأ بتنفيذ المهام المطلوبة لهذه المرحلة.';

        } else {

            nextTitle.textContent = 'اكتملت جميع مراحل المشروع';

            nextDescription.textContent =
                'تهانينا! تم إنجاز جميع المهام المسجلة في خطة المشروع.';

        }

    }


    /* تحديث الإنجاز عند تحديد المهام */

    cards.forEach(card => {

        card.querySelectorAll('[data-stage-task]')
            .forEach(task => {

                task.addEventListener('change', updateStages);

            });

    });


    /* حساب النسب عند فتح الصفحة */

    updateStages();


})();

/* ==========================================
   38. التفاعلات الخاصة بالملفات المشتركة
========================================== */

(() => {

    const page = document.getElementById('shared-files-page');

    if (!page) return;


    /* العناصر */

    const form = document.getElementById('shared-file-form');

    const fileInput = document.getElementById('shared-file-input');

    const browseButton = document.getElementById('files-browse-btn');

    const dropzone = document.getElementById('files-dropzone');

    const preview = document.getElementById('files-selected-preview');

    const feedback = document.getElementById('files-feedback');

    const tableBody = document.getElementById('files-table-body');

    const searchInput = document.getElementById('files-search');

    const filterSelect = document.getElementById('files-filter-category');

    const versionsSection = document.getElementById('files-versions-section');

    const versionsList = document.getElementById('files-versions-list');


    /* البيانات المؤقتة */

    let files = [];

    let selectedFile = null;

    let nextId = 1;


    const categories = {

        analysis: 'تحليل المتطلبات',

        design: 'التصميم',

        development: 'البرمجة والتطوير',

        testing: 'الاختبار',

        delivery: 'التسليم النهائي',

        general: 'ملفات عامة'

    };


    const allowedExtensions = [

        'pdf', 'doc', 'docx',

        'ppt', 'pptx',

        'xls', 'xlsx',

        'zip', 'png', 'jpg', 'jpeg'

    ];


    const MAX_SIZE = 20 * 1024 * 1024;


    /* ======================================
       الرسائل
    ====================================== */

    function showMessage(message, error = false) {

        feedback.textContent = message;

        feedback.style.background = error
            ? '#F8E5E1'
            : '#EAF0E4';

        feedback.style.color = error
            ? '#A33F32'
            : '#4B5A3C';

        feedback.hidden = false;

    }


    /* ======================================
       تحويل حجم الملف
    ====================================== */

    function formatSize(bytes) {

        if (bytes >= 1024 * 1024) {

            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';

        }

        return (bytes / 1024).toFixed(1) + ' KB';

    }


    /* ======================================
       تاريخ الملف
    ====================================== */

    function formatDate(date) {

        return new Date(date).toLocaleDateString('ar');

    }


    /* ======================================
       اختيار الملف والتحقق منه
    ====================================== */

    function handleFile(file) {

        if (!file) return;


        const extension = file.name.split('.').pop().toLowerCase();


        if (!allowedExtensions.includes(extension)) {

            selectedFile = null;

            preview.hidden = true;

            fileInput.value = '';

            showMessage(
                'صيغة الملف غير مدعومة. يرجى اختيار ملف بصيغة مسموحة.',
                true
            );

            return;

        }


        if (file.size > MAX_SIZE) {

            selectedFile = null;

            preview.hidden = true;

            fileInput.value = '';

            showMessage(
                'حجم الملف أكبر من الحد المسموح وهو 20 ميجابايت.',
                true
            );

            return;

        }


        selectedFile = file;


        document.getElementById(
            'files-selected-name'
        ).textContent = file.name;


        document.getElementById(
            'files-selected-size'
        ).textContent = formatSize(file.size);


        preview.hidden = false;

        feedback.hidden = true;

    }


    fileInput.addEventListener('change', () => {

        handleFile(fileInput.files[0]);

    });


    browseButton.addEventListener('click', () => {

        fileInput.click();

    });


    /* إزالة الملف المختار */

    document.getElementById('files-remove-selected')
        .addEventListener('click', () => {

            selectedFile = null;

            fileInput.value = '';

            preview.hidden = true;

            feedback.hidden = true;

        });


    /* ======================================
       السحب والإفلات
    ====================================== */

    ['dragenter', 'dragover'].forEach(eventName => {

        dropzone.addEventListener(eventName, event => {

            event.preventDefault();

            dropzone.classList.add('dragging');

        });

    });


    ['dragleave', 'drop'].forEach(eventName => {

        dropzone.addEventListener(eventName, event => {

            event.preventDefault();

            dropzone.classList.remove('dragging');

        });

    });


    dropzone.addEventListener('drop', event => {

        const file = event.dataTransfer.files[0];

        handleFile(file);

    });


    /* ======================================
       إضافة الملف وإدارة الإصدارات
    ====================================== */

    form.addEventListener('submit', event => {

        event.preventDefault();


        if (!selectedFile) {

            showMessage('يرجى اختيار ملف أولاً.', true);

            return;

        }


        const category = document.getElementById(
            'shared-file-category'
        ).value;


        if (!category) {

            showMessage('يرجى اختيار تصنيف الملف.', true);

            return;

        }


        const note = document.getElementById(
            'shared-file-note'
        ).value.trim();


        const now = new Date();


        const existingFile = files.find(item =>

            item.name.toLowerCase() ===
                selectedFile.name.toLowerCase()

            && item.category === category

        );


        const version = {

            file: selectedFile,

            size: selectedFile.size,

            date: now,

            note: note

        };


        if (existingFile) {

            existingFile.versions.push(version);

            existingFile.updatedAt = now;

            existingFile.note = note;

        } else {

            files.push({

                id: nextId++,

                name: selectedFile.name,

                category: category,

                note: note,

                updatedAt: now,

                versions: [version]

            });

        }


        const uploadedName = selectedFile.name;

        selectedFile = null;

        fileInput.value = '';

        preview.hidden = true;

        document.getElementById('shared-file-note').value = '';


        renderFiles();

        showMessage(
            'تمت إضافة الملف إلى مكتبة المشروع بنجاح: ' + uploadedName
        );

    });


    /* ======================================
       إنشاء عناصر الجدول
    ====================================== */

    function createCell(text, className = '') {

        const cell = document.createElement('td');

        cell.textContent = text;

        if (className) {

            cell.className = className;

        }

        return cell;

    }


    function createActionButton(icon, action, id, label, extraClass = '') {

        const button = document.createElement('button');

        button.type = 'button';

        button.className = 'files-action-btn ' + extraClass;

        button.textContent = icon;

        button.dataset.action = action;

        button.dataset.id = id;

        button.title = label;

        button.setAttribute('aria-label', label);

        return button;

    }


    /* ======================================
       عرض الملفات
    ====================================== */

    function renderFiles() {

        tableBody.replaceChildren();


        const search = searchInput.value.trim().toLowerCase();

        const category = filterSelect.value;


        const filteredFiles = files.filter(item => {

            const matchesName =
                item.name.toLowerCase().includes(search);

            const matchesCategory =
                category === 'all' || item.category === category;

            return matchesName && matchesCategory;

        });


        filteredFiles.forEach(item => {

            const latest =
                item.versions[item.versions.length - 1];


            const row = document.createElement('tr');


            /* اسم الملف */

            const nameCell = document.createElement('td');

            const nameWrapper = document.createElement('div');

            nameWrapper.className = 'files-file-name';


            const icon = document.createElement('span');

            icon.className = 'files-file-icon';

            icon.textContent =
                item.name.split('.').pop().toUpperCase().slice(0, 4);


            const name = document.createElement('span');

            name.textContent = item.name;

            nameWrapper.append(icon, name);

            nameCell.appendChild(nameWrapper);


            /* بقية البيانات */

            const categoryCell = document.createElement('td');

            const categoryBadge = document.createElement('span');

            categoryBadge.className = 'files-category-badge';

            categoryBadge.textContent = categories[item.category];

            categoryCell.appendChild(categoryBadge);


            const sizeCell = createCell(formatSize(latest.size));

            const dateCell = createCell(
                formatDate(item.updatedAt)
            );

            const versionCell = createCell(
                'V' + item.versions.length
            );


            /* الأزرار */

            const actionsCell = document.createElement('td');

            const actions = document.createElement('div');

            actions.className = 'files-action-buttons';


            actions.append(

                createActionButton(
                    '↓',
                    'download',
                    item.id,
                    'تحميل الملف'
                ),

                createActionButton(
                    '↻',
                    'versions',
                    item.id,
                    'عرض الإصدارات'
                ),

                createActionButton(
                    '×',
                    'delete',
                    item.id,
                    'حذف الملف',
                    'delete'
                )

            );


            actionsCell.appendChild(actions);


            row.append(

                nameCell,

                categoryCell,

                sizeCell,

                dateCell,

                versionCell,

                actionsCell

            );


            tableBody.appendChild(row);

        });


        /* إظهار الحالة المناسبة */

        document.getElementById(
            'files-table-wrapper'
        ).hidden = filteredFiles.length === 0;


        document.getElementById(
            'files-empty-state'
        ).hidden = files.length > 0;


        document.getElementById(
            'files-no-results'
        ).hidden = files.length === 0 || filteredFiles.length > 0;


        document.getElementById(
            'files-library-count'
        ).textContent = files.length + ' ملفات';


        updateStatistics();

    }


    /* ======================================
       تحديث الإحصائيات
    ====================================== */

    function updateStatistics() {

        let totalVersions = 0;

        let totalSize = 0;


        files.forEach(item => {

            totalVersions += item.versions.length;


            item.versions.forEach(version => {

                totalSize += version.size;

            });

        });


        document.getElementById(
            'files-total-count'
        ).textContent = files.length;


        document.getElementById(
            'files-total-versions'
        ).textContent = totalVersions;


        document.getElementById(
            'files-storage-used'
        ).textContent = formatSize(totalSize);


        const categoryIds = {

            analysis: 'files-category-analysis',

            design: 'files-category-design',

            development: 'files-category-development',

            testing: 'files-category-testing',

            delivery: 'files-category-testing'

        };


        Object.entries(categoryIds).forEach(([category, elementId]) => {

            const count = files.filter(item =>

                category === 'testing' || category === 'delivery'
                    ? item.category === 'testing' ||
                      item.category === 'delivery'
                    : item.category === category

            ).length;


            document.getElementById(elementId).textContent = count;

        });

    }


    /* ======================================
       تنزيل الملف
    ====================================== */

    function downloadFile(file) {

        if (!file) return;


        const url = URL.createObjectURL(file);

        const link = document.createElement('a');

        link.href = url;

        link.download = file.name;

        document.body.appendChild(link);

        link.click();

        link.remove();

        setTimeout(() => {

            URL.revokeObjectURL(url);

        }, 1000);

    }


    /* ======================================
       إجراءات الملفات
    ====================================== */

    tableBody.addEventListener('click', event => {

        const button = event.target.closest(
            'button[data-action]'
        );


        if (!button) return;


        const id = Number(button.dataset.id);

        const item = files.find(file => file.id === id);

        if (!item) return;


        const action = button.dataset.action;


        if (action === 'download') {

            const latest =
                item.versions[item.versions.length - 1];

            downloadFile(latest.file);

        }


        if (action === 'versions') {

            showVersions(item);

        }


        if (action === 'delete') {

            const confirmed = confirm(
                'هل أنت متأكد من حذف الملف وجميع إصداراته؟'
            );


            if (!confirmed) return;


            files = files.filter(file => file.id !== id);


            if (versionsSection.dataset.fileId === String(id)) {

                versionsSection.hidden = true;

            }


            renderFiles();

            showMessage('تم حذف الملف من المعاينة بنجاح.');

        }

    });


    /* ======================================
       عرض سجل الإصدارات
    ====================================== */

    function showVersions(item) {

        versionsSection.hidden = false;

        versionsSection.dataset.fileId = item.id;


        document.getElementById(
            'files-versions-title'
        ).textContent = item.name;


        versionsList.replaceChildren();


        item.versions.forEach((version, index) => {

            const row = document.createElement('div');

            row.className = 'files-version-item';


            const information = document.createElement('div');

            const title = document.createElement('strong');

            title.textContent = 'الإصدار V' + (index + 1);


            const details = document.createElement('span');

            details.textContent =
                formatDate(version.date) +
                ' — ' +
                formatSize(version.size);


            const note = document.createElement('span');

            note.textContent = version.note || 'لا توجد ملاحظة';


            information.append(title, details, note);


            const downloadButton = document.createElement('button');

            downloadButton.type = 'button';

            downloadButton.className = 'files-version-download';

            downloadButton.textContent = 'تحميل الإصدار';


            downloadButton.addEventListener('click', () => {

                downloadFile(version.file);

            });


            row.append(information, downloadButton);

            versionsList.appendChild(row);

        });


        versionsSection.scrollIntoView({

            behavior: 'smooth',

            block: 'start'

        });

    }


    /* إغلاق سجل الإصدارات */

    document.getElementById('files-close-versions')
        .addEventListener('click', () => {

            versionsSection.hidden = true;

        });


    /* ======================================
       البحث والتصفية
    ====================================== */

    searchInput.addEventListener('input', renderFiles);

    filterSelect.addEventListener('change', renderFiles);


    /* العرض الأولي */

    renderFiles();

})();

/* ==========================================
   صفحة الإشعارات Notifications Page
========================================== */

(() => {

    const page = document.getElementById('notifications-page');

    if (!page) return;


    /* العناصر */

    const list = page.querySelector('#notify-list');

    const searchInput = page.querySelector('#notify-search');

    const emptyState = page.querySelector('#notify-empty');

    const emptyTitle = page.querySelector('#notify-empty-title');

    const emptyDescription = page.querySelector('#notify-empty-description');

    const filterButtons = page.querySelectorAll('[data-filter]');

    const markAllButton = page.querySelector('#notify-mark-all-read');

    const clearAllButton = page.querySelector('#notify-clear-all');

    const footerCount = page.querySelector('#notify-footer-count');


    if (
        !list ||
        !searchInput ||
        !emptyState ||
        !markAllButton ||
        !clearAllButton
    ) return;


    let activeFilter = 'all';


    /* الحصول على الإشعارات */

    function getNotifications() {

        return [
            ...list.querySelectorAll('[data-notify-card]')
        ];

    }


    /* التحقق من حالة القراءة */

    function isUnread(card) {

        return card.dataset.read === 'false';

    }


    /* ======================================
       تحديث الإحصائيات
    ====================================== */

    function updateStatistics() {

        const notifications = getNotifications();

        const total = notifications.length;

        const unread = notifications.filter(isUnread).length;

        const read = total - unread;


        page.querySelector('#notify-total-count').textContent = total;

        page.querySelector('#notify-unread-count').textContent = unread;

        page.querySelector('#notify-read-count').textContent = read;

        page.querySelector('#notify-hero-unread').textContent = unread;


        markAllButton.disabled = unread === 0;

        clearAllButton.disabled = total === 0;

    }


    /* ======================================
       البحث والتصفية
    ====================================== */

    function renderNotifications() {

        const notifications = getNotifications();

        const query = searchInput.value.trim().toLowerCase();

        let visibleCount = 0;


        notifications.forEach(card => {

            const content = card.textContent.toLowerCase();

            const type = card.dataset.type;

            const unread = isUnread(card);


            const matchesSearch = content.includes(query);


            const matchesFilter =

                activeFilter === 'all' ||

                (activeFilter === 'unread' && unread) ||

                activeFilter === type;


            const visible = matchesSearch && matchesFilter;


            card.hidden = !visible;


            if (visible) {

                visibleCount++;

            }

        });


        /* الحالة الفارغة */

        emptyState.hidden = visibleCount > 0;


        if (notifications.length === 0) {

            emptyTitle.textContent = 'لا توجد إشعارات حالياً';

            emptyDescription.textContent =
                'ستظهر هنا جميع التحديثات والإشعارات الجديدة المتعلقة بمشروعك.';

        } else if (visibleCount === 0) {

            emptyTitle.textContent = 'لم يتم العثور على إشعارات';

            emptyDescription.textContent =
                'جرب تغيير عبارة البحث أو اختيار تصنيف آخر.';

        }


        /* عدد النتائج */

        if (footerCount) {

            footerCount.textContent =

                visibleCount === notifications.length

                    ? `يتم عرض جميع الإشعارات (${notifications.length})`

                    : `يتم عرض ${visibleCount} من أصل ${notifications.length} إشعار`;

        }


        updateStatistics();

    }


    /* ======================================
       البحث
    ====================================== */

    searchInput.addEventListener('input', renderNotifications);


    /* ======================================
       أزرار التصفية
    ====================================== */

    filterButtons.forEach(button => {

        button.addEventListener('click', () => {

            activeFilter = button.dataset.filter;


            filterButtons.forEach(item => {

                const active = item === button;

                item.classList.toggle('active', active);

                item.setAttribute('aria-pressed', String(active));

            });


            renderNotifications();

        });

    });


    /* ======================================
       قراءة الإشعار وحذفه
    ====================================== */

    list.addEventListener('click', event => {

        const button = event.target.closest('button[data-action]');

        if (!button) return;


        const card = button.closest('[data-notify-card]');

        if (!card) return;


        const action = button.dataset.action;


        /* تحديد كمقروء أو غير مقروء */

        if (action === 'toggle-read') {

            const unread = isUnread(card);

            card.dataset.read = unread ? 'true' : 'false';

            card.classList.toggle('is-unread', !unread);


            button.textContent = unread ? '↶' : '✓';

            button.title = unread
                ? 'تحديد كغير مقروء'
                : 'تحديد كمقروء';

            button.setAttribute(
                'aria-label',
                button.title
            );


            renderNotifications();

        }


        /* حذف إشعار */

        if (action === 'delete') {

            card.remove();

            renderNotifications();

        }

    });


    /* ======================================
       تحديد جميع الإشعارات كمقروءة
    ====================================== */

    markAllButton.addEventListener('click', () => {

        getNotifications().forEach(card => {

            card.dataset.read = 'true';

            card.classList.remove('is-unread');


            const button = card.querySelector(
                '[data-action="toggle-read"]'
            );


            if (button) {

                button.textContent = '↶';

                button.title = 'تحديد كغير مقروء';

                button.setAttribute(
                    'aria-label',
                    'تحديد كغير مقروء'
                );

            }

        });


        renderNotifications();

    });


    /* ======================================
       حذف جميع الإشعارات
    ====================================== */

    clearAllButton.addEventListener('click', () => {

        const notifications = getNotifications();

        if (notifications.length === 0) return;


        const confirmed = confirm(
            'هل أنت متأكد من حذف جميع الإشعارات؟'
        );


        if (!confirmed) return;


        list.replaceChildren();

        renderNotifications();

    });


    /* ======================================
       التهيئة الأولية
    ====================================== */

    renderNotifications();

})();

// ==========================================
// CAPSTONE - STUDENT PROFILE
// وظائف صفحة الملف الشخصي
// ==========================================

(() => {

    const page = document.getElementById('student-profile-page');

    // تشغيل الكود داخل صفحة الملف الشخصي فقط
    if (!page) return;


    // العناصر الرئيسية
    const infoForm = page.querySelector('#profile-info-form');
    const passwordForm = page.querySelector('#profile-password-form');

    const nameInput = page.querySelector('#profile-name');
    const emailInput = page.querySelector('#profile-email');

    const displayName = page.querySelector('#profile-display-name');
    const displayEmail = page.querySelector('#profile-display-email');

    const photoInput = page.querySelector('#profile-photo-input');
    const avatar = page.querySelector('#profile-avatar-preview');

    const saveButton = page.querySelector('#profile-save-btn');
    const cancelButton = page.querySelector('#profile-cancel-btn');

    const passwordButton = page.querySelector('#profile-password-save');


    // البيانات الأصلية للمعاينة
    const originalName = displayName?.textContent.trim() || 'اسم الطالب';
    const originalEmail = displayEmail?.textContent.trim() || 'البريد الإلكتروني الجامعي';
    const originalAvatar = avatar?.innerHTML || '<span>ط</span>';


    // إظهار رسائل التنبيه
    function showProfileMessage(form, message, type = 'success') {

        if (!form) return;

        let feedback = form.querySelector('.profile-js-feedback');

        if (!feedback) {

            feedback = document.createElement('p');

            feedback.className = 'profile-js-feedback';

            feedback.setAttribute('role', 'status');
            feedback.setAttribute('aria-live', 'polite');

            form.appendChild(feedback);

        }

        feedback.textContent = message;
        feedback.dataset.type = type;

    }


    // ==========================================
    // 1. معاينة الصورة الشخصية
    // ==========================================

    if (photoInput && avatar) {

        photoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            // التأكد من نوع الملف
            if (!file.type.startsWith('image/')) {

                this.value = '';

                showProfileMessage(
                    infoForm,
                    'الرجاء اختيار صورة صالحة.',
                    'error'
                );

                return;

            }

            // الحد الأقصى 3 ميجابايت
            if (file.size > 3 * 1024 * 1024) {

                this.value = '';

                showProfileMessage(
                    infoForm,
                    'حجم الصورة كبير. اختاري صورة لا تتجاوز 3 ميجابايت.',
                    'error'
                );

                return;

            }

            const reader = new FileReader();

            reader.onload = function (event) {

                const image = document.createElement('img');

                image.src = event.target.result;
                image.alt = 'الصورة الشخصية';

                avatar.replaceChildren(image);

                showProfileMessage(
                    infoForm,
                    'تم عرض الصورة الشخصية بنجاح. الحفظ الدائم يحتاج إلى ربط الخادم.',
                    'success'
                );

            };

            reader.onerror = function () {

                showProfileMessage(
                    infoForm,
                    'تعذر قراءة الصورة، حاولي اختيار صورة أخرى.',
                    'error'
                );

            };

            reader.readAsDataURL(file);

        });

    }


    // ==========================================
    // 2. حفظ تعديلات المعلومات الشخصية للمعاينة
    // ==========================================

    if (saveButton && infoForm) {

        if (nameInput) nameInput.required = true;
        if (emailInput) emailInput.required = true;

        saveButton.addEventListener('click', function () {

            if (!infoForm.reportValidity()) return;

            const name = nameInput.value.trim();
            const email = emailInput.value.trim();

            if (!name || !email) return;

            // تحديث بيانات البطاقة الرئيسية
            displayName.textContent = name;
            displayEmail.textContent = email;

            showProfileMessage(
                infoForm,
                'تم تحديث البيانات في معاينة الصفحة بنجاح. لم يتم حفظها في قاعدة البيانات بعد.',
                'success'
            );

        });

    }


    // ==========================================
    // 3. إلغاء التعديلات
    // ==========================================

    if (cancelButton) {

        cancelButton.addEventListener('click', function () {

            setTimeout(function () {

                // إعادة البيانات الأصلية
                if (displayName) {
                    displayName.textContent = originalName;
                }

                if (displayEmail) {
                    displayEmail.textContent = originalEmail;
                }

                if (avatar) {
                    avatar.innerHTML = originalAvatar;
                }

                if (photoInput) {
                    photoInput.value = '';
                }

                // إزالة رسالة التنبيه
                const feedback = infoForm?.querySelector('.profile-js-feedback');

                if (feedback) feedback.remove();

            }, 0);

        });

    }


    // ==========================================
    // 4. التحقق من تغيير كلمة المرور
    // ==========================================

    if (passwordButton && passwordForm) {

        const currentPassword = page.querySelector('#profile-current-password');
        const newPassword = page.querySelector('#profile-new-password');
        const confirmPassword = page.querySelector('#profile-confirm-password');

        passwordButton.addEventListener('click', function () {

            const current = currentPassword.value;
            const next = newPassword.value;
            const confirm = confirmPassword.value;

            if (!current || !next || !confirm) {

                showProfileMessage(
                    passwordForm,
                    'يرجى تعبئة جميع حقول كلمة المرور.',
                    'error'
                );

                return;

            }

            if (next.length < 8) {

                showProfileMessage(
                    passwordForm,
                    'كلمة المرور الجديدة يجب ألا تقل عن 8 أحرف.',
                    'error'
                );

                return;

            }

            if (next !== confirm) {

                showProfileMessage(
                    passwordForm,
                    'كلمتا المرور الجديدتان غير متطابقتين.',
                    'error'
                );

                return;

            }

            showProfileMessage(
                passwordForm,
                'تم التحقق من البيانات بنجاح. تغيير كلمة المرور فعلياً يحتاج إلى ربط النظام بالخادم.',
                'success'
            );

            passwordForm.reset();

        });

    }

})();


/* ==========================================
   SUPERVISION REQUESTS
   وظائف طلبات الإشراف الأكاديمي
========================================== */

(() => {

    const page = document.getElementById('supervisor-requests-page');

    if (!page) return;

    const cards = [...page.querySelectorAll('[data-sr-card]')];

    const search = page.querySelector('#sr-search');
    const filter = page.querySelector('#sr-filter');
    const empty = page.querySelector('#sr-empty');
    const resultsCount = page.querySelector('#sr-results-count');


    // تحديث الإحصائيات

    function updateStatistics() {

        const counts = {
            all: cards.length,
            pending: 0,
            accepted: 0,
            rejected: 0
        };

        cards.forEach(card => {
            counts[card.dataset.status]++;
        });

        Object.entries(counts).forEach(([status, count]) => {

            const element = page.querySelector(
                `[data-sr-count="${status}"]`
            );

            if (element) element.textContent = count;

        });

        page.querySelector('#sr-hero-pending').textContent =
            counts.pending;

    }


    // البحث والتصفية

    function renderRequests() {

        const query = search.value.trim().toLowerCase();
        const status = filter.value;

        let visible = 0;

        cards.forEach(card => {

            const matchesSearch =
                card.dataset.search.toLowerCase().includes(query);

            const matchesStatus =
                status === 'all' ||
                card.dataset.status === status;

            card.hidden = !(matchesSearch && matchesStatus);

            if (!card.hidden) visible++;

        });

        resultsCount.textContent = `${visible} طلبات`;

        empty.hidden = visible !== 0;

        updateStatistics();

    }


    search.addEventListener('input', renderRequests);
    filter.addEventListener('change', renderRequests);


    // إظهار الرسائل

    function showFeedback(card, message, type = 'success') {

        const feedback = card.querySelector('.sr-feedback');

        feedback.textContent = message;
        feedback.dataset.type = type;
        feedback.hidden = false;

    }


    // تحديث حالة الطلب

    function changeStatus(card, status) {

        card.dataset.status = status;

        const badge = card.querySelector('.sr-state');

        badge.textContent = status === 'accepted'
            ? 'تم قبول الطلب'
            : 'تم رفض الطلب';

        card.querySelector('.sr-actions').hidden = true;

        card.querySelector('.sr-reject-box').hidden = true;

        renderRequests();

    }


    // إجراءات الطلبات

    page.addEventListener('click', event => {

        const button = event.target.closest('[data-sr-action]');

        if (!button) return;

        const card = button.closest('[data-sr-card]');

        if (!card || card.dataset.status !== 'pending') return;

        const action = button.dataset.srAction;

        const rejectBox = card.querySelector('.sr-reject-box');

        const reason = rejectBox.querySelector('textarea');

        const actions = card.querySelector('.sr-actions');


        // قبول الطلب

        if (action === 'accept') {

            const confirmed = window.confirm(
                'هل تريد قبول طلب الإشراف على هذا المشروع؟'
            );

            if (!confirmed) return;

            changeStatus(card, 'accepted');

            showFeedback(
                card,
                'تم قبول الطلب في الواجهة التجريبية.'
            );

        }


        // فتح نموذج الرفض

        if (action === 'reject') {

            rejectBox.hidden = false;

            actions.hidden = true;

            reason.focus();

        }


        // تأكيد رفض الطلب

        if (action === 'confirm-reject') {

            const rejectionReason = reason.value.trim();

            if (!rejectionReason) {

                showFeedback(
                    card,
                    'يرجى كتابة سبب رفض الطلب.',
                    'error'
                );

                reason.focus();

                return;

            }

            changeStatus(card, 'rejected');

            showFeedback(
                card,
                'تم رفض الطلب تجريبياً. سبب الرفض: ' +
                rejectionReason
            );

        }


        // إلغاء عملية الرفض

        if (action === 'cancel') {

            rejectBox.hidden = true;

            actions.hidden = false;

            reason.value = '';

            card.querySelector('.sr-feedback').hidden = true;

            actions.querySelector('[data-sr-action="reject"]').focus();

        }

    });


    // تشغيل الصفحة

    renderRequests();

})();

/* ==========================================
   CAPSTONE - SUPERVISOR PROJECTS
   وظائف صفحة مشاريع المشرف
========================================== */

(() => {

    const page = document.getElementById(
        'supervisor-projects-page'
    );

    // تشغيل الكود داخل صفحة المشاريع فقط

    if (!page) return;


    const cards = [
        ...page.querySelectorAll('[data-sp-card]')
    ];

    const search = page.querySelector('#sp-search');

    const statusFilter = page.querySelector(
        '#sp-status-filter'
    );

    const stageFilter = page.querySelector(
        '#sp-stage-filter'
    );

    const resultsCount = page.querySelector(
        '#sp-results-count'
    );

    const empty = page.querySelector('#sp-empty');

    const resetButton = page.querySelector('#sp-reset');


    if (
        !search ||
        !statusFilter ||
        !stageFilter ||
        !resultsCount ||
        !empty ||
        !resetButton
    ) return;


    // ==========================================
    // البحث والتصفية
    // ==========================================

    function renderProjects() {

        const query = search.value
            .trim()
            .toLowerCase();

        const status = statusFilter.value;

        const stage = stageFilter.value;

        let visibleCount = 0;


        cards.forEach(card => {

            const matchesSearch = card.dataset.search
                .toLowerCase()
                .includes(query);


            const matchesStatus =
                status === 'all' ||
                card.dataset.status === status;


            const matchesStage =
                stage === 'all' ||
                card.dataset.stage === stage;


            const visible =
                matchesSearch &&
                matchesStatus &&
                matchesStage;


            card.hidden = !visible;


            if (visible) {

                visibleCount++;

            }

        });


        // تحديث عدد النتائج

        resultsCount.textContent =
            `${visibleCount} / ${cards.length}`;


        // إظهار الحالة الفارغة

        empty.hidden = visibleCount !== 0;

    }


    // ==========================================
    // البحث المباشر
    // ==========================================

    search.addEventListener(
        'input',
        renderProjects
    );


    // ==========================================
    // التصفية حسب حالة المشروع
    // ==========================================

    statusFilter.addEventListener(
        'change',
        renderProjects
    );


    // ==========================================
    // التصفية حسب مرحلة المشروع
    // ==========================================

    stageFilter.addEventListener(
        'change',
        renderProjects
    );


    // ==========================================
    // إعادة ضبط البحث والتصفية
    // ==========================================

    resetButton.addEventListener('click', () => {

        search.value = '';

        statusFilter.value = 'all';

        stageFilter.value = 'all';

        renderProjects();

        search.focus();

    });


    // ==========================================
    // تشغيل الصفحة
    // ==========================================

    renderProjects();

})();

/* ==========================================
   CAPSTONE - SUPERVISOR FILE REVIEWS
   وظائف مراجعة الملفات الأكاديمية
========================================== */

(() => {

    const page = document.getElementById(
        'supervisor-reviews-page'
    );

    if (!page) return;


    const cards = [
        ...page.querySelectorAll('[data-rv-card]')
    ];

    const search = page.querySelector('#rv-search');

    const projectFilter = page.querySelector(
        '#rv-project-filter'
    );

    const stageFilter = page.querySelector(
        '#rv-stage-filter'
    );

    const statusFilter = page.querySelector(
        '#rv-status-filter'
    );

    const resultsCount = page.querySelector(
        '#rv-results-count'
    );

    const empty = page.querySelector('#rv-empty');

    const resetButton = page.querySelector('#rv-reset');


    // ==========================================
    // 1. تحديث الإحصائيات
    // ==========================================

    function updateStatistics() {

        const counts = {
            all: cards.length,
            pending: 0,
            approved: 0,
            revision: 0
        };

        cards.forEach(card => {

            counts[card.dataset.status]++;

        });

        Object.entries(counts).forEach(([key, count]) => {

            const element = page.querySelector(
                `[data-rv-count="${key}"]`
            );

            if (element) {
                element.textContent = count;
            }

        });

        page.querySelector(
            '#rv-hero-pending'
        ).textContent = counts.pending;

    }


    // ==========================================
    // 2. البحث والتصفية
    // ==========================================

    function renderFiles() {

        const query = search.value.trim().toLowerCase();

        const project = projectFilter.value;
        const stage = stageFilter.value;
        const status = statusFilter.value;

        let visibleCount = 0;

        cards.forEach(card => {

            const matchesSearch =
                card.dataset.search
                    .toLowerCase()
                    .includes(query);

            const matchesProject =
                project === 'all' ||
                card.dataset.project === project;

            const matchesStage =
                stage === 'all' ||
                card.dataset.stage === stage;

            const matchesStatus =
                status === 'all' ||
                card.dataset.status === status;

            const visible =
                matchesSearch &&
                matchesProject &&
                matchesStage &&
                matchesStatus;

            card.hidden = !visible;

            if (visible) visibleCount++;

        });

        resultsCount.textContent =
            `${visibleCount} من ${cards.length} ملفات`;

        empty.hidden = visibleCount !== 0;

        updateStatistics();

    }


    search.addEventListener('input', renderFiles);

    [
        projectFilter,
        stageFilter,
        statusFilter
    ].forEach(filter => {

        filter.addEventListener(
            'change',
            renderFiles
        );

    });


    // ==========================================
    // 3. إعادة ضبط البحث
    // ==========================================

    resetButton.addEventListener('click', () => {

        search.value = '';

        projectFilter.value = 'all';
        stageFilter.value = 'all';
        statusFilter.value = 'all';

        renderFiles();

        search.focus();

    });


    // ==========================================
    // 4. إظهار رسائل التفاعل
    // ==========================================

    function showFeedback(card, message, type = 'success') {

        const feedback = card.querySelector(
            '.rv-feedback'
        );

        feedback.textContent = message;
        feedback.dataset.type = type;
        feedback.hidden = false;

    }


    // ==========================================
    // 5. فتح نموذج المراجعة
    // ==========================================

    page.addEventListener('click', event => {

        const button = event.target.closest(
            '[data-rv-action]'
        );

        if (!button) return;

        const card = button.closest(
            '[data-rv-card]'
        );

        if (!card || card.dataset.status !== 'pending') {
            return;
        }

        const action = button.dataset.rvAction;

        const form = card.querySelector(
            '.rv-review-form'
        );

        const actions = card.querySelector(
            '.rv-main-actions'
        );

        const textarea = form.querySelector('textarea');

        const title = form.querySelector(
            '.rv-form-title'
        );


        // قبول الملف أو طلب تعديلات

        if (
            action === 'approve' ||
            action === 'revision'
        ) {

            form.dataset.decision = action;

            form.hidden = false;
            actions.hidden = true;

            card.querySelector('.rv-feedback').hidden = true;

            textarea.required = action === 'revision';

            title.textContent = action === 'approve'
                ? 'قبول الملف وإضافة ملاحظة اختيارية'
                : 'تحديد التعديلات المطلوبة';

            textarea.placeholder = action === 'approve'
                ? 'أضف ملاحظة اختيارية للفريق...'
                : 'وضح التعديلات المطلوبة من الفريق...';

            textarea.focus();

        }


        // إلغاء المراجعة

        if (action === 'cancel') {

            form.hidden = true;
            actions.hidden = false;

            form.reset();

            delete form.dataset.decision;

            textarea.required = false;

            card.querySelector(
                '.rv-feedback'
            ).hidden = true;

            actions.querySelector(
                '[data-rv-action="approve"]'
            ).focus();

        }

    });


    // ==========================================
    // 6. تأكيد المراجعة
    // ==========================================

    page.addEventListener('submit', event => {

        const form = event.target.closest(
            '.rv-review-form'
        );

        if (!form) return;

        event.preventDefault();

        const card = form.closest('[data-rv-card]');

        if (!card || card.dataset.status !== 'pending') {
            return;
        }

        const textarea = form.querySelector('textarea');

        const note = textarea.value.trim();

        const decision = form.dataset.decision;


        if (!['approve', 'revision'].includes(decision)) {
            return;
        }


        // الملاحظة إلزامية عند طلب التعديلات

        if (decision === 'revision' && !note) {

            showFeedback(
                card,
                'يرجى كتابة التعديلات المطلوبة من الفريق.',
                'error'
            );

            textarea.focus();

            return;

        }


        // تحديد حالة الملف الجديدة

        const newStatus = decision === 'approve'
            ? 'approved'
            : 'revision';


        card.dataset.status = newStatus;


        // تحديث شارة الحالة

        card.querySelector('.rv-file-state').textContent =
            newStatus === 'approved'
                ? 'تمت المراجعة'
                : 'تحتاج تعديلات';


        // عرض الملاحظة المسجلة

        const savedNote = card.querySelector(
            '.rv-saved-note'
        );

        savedNote.querySelector('p').textContent =
            note || 'تمت مراجعة الملف وقبوله.';

        savedNote.hidden = false;


        // إخفاء نموذج المراجعة

        form.hidden = true;

        card.querySelector(
            '.rv-main-actions'
        ).hidden = true;

        form.reset();


        // رسالة نتيجة المراجعة

        showFeedback(
            card,
            newStatus === 'approved'
                ? 'تم قبول الملف في الواجهة التجريبية.'
                : 'تم تسجيل طلب التعديلات في الواجهة التجريبية.'
        );


        // تحديث القائمة والإحصائيات

        renderFiles();

    });


    // ==========================================
    // 7. تشغيل الصفحة
    // ==========================================

    renderFiles();

})();

/* ==========================================
   CAPSTONE - SUPERVISOR NOTES
   وظائف الملاحظات والتوجيهات الأكاديمية
========================================== */

(() => {

    const page = document.getElementById(
        'supervisor-notes-page'
    );

    if (!page) return;


    // عناصر الصفحة

    const form = page.querySelector('#sn-note-form');

    const project = page.querySelector('#sn-project');

    const stage = page.querySelector('#sn-stage');

    const title = page.querySelector('#sn-title');

    const message = page.querySelector('#sn-message');

    const feedback = page.querySelector('#sn-feedback');

    const list = page.querySelector('#sn-notes-list');

    const template = page.querySelector('#sn-note-template');

    const search = page.querySelector('#sn-search');

    const projectFilter = page.querySelector('#sn-project-filter');

    const statusFilter = page.querySelector('#sn-status-filter');

    const empty = page.querySelector('#sn-empty');

    const resultsCount = page.querySelector('#sn-results-count');


    // البيانات التجريبية

    let notes = JSON.parse(page.dataset.notes || '[]');


    // ==========================================
    // 1. تحديث الإحصائيات
    // ==========================================

    function updateStatistics() {

        const counts = {

            all: notes.length,

            open: notes.filter(
                note => note.status === 'open'
            ).length,

            closed: notes.filter(
                note => note.status === 'closed'
            ).length

        };

        Object.entries(counts).forEach(([key, count]) => {

            const element = page.querySelector(
                `[data-sn-count="${key}"]`
            );

            if (element) {
                element.textContent = count;
            }

        });

        page.querySelector(
            '#sn-hero-count'
        ).textContent = counts.open;

    }


    // ==========================================
    // 2. عرض الملاحظات والبحث والتصفية
    // ==========================================

    function renderNotes() {

        const query = search.value.trim().toLowerCase();

        const selectedProject = projectFilter.value;

        const selectedStatus = statusFilter.value;


        const filtered = notes.filter(note => {

            const text = [
                note.title,
                note.project,
                note.message,
                note.stage
            ].join(' ').toLowerCase();

            return text.includes(query) &&

                (
                    selectedProject === 'all' ||
                    note.project === selectedProject
                ) &&

                (
                    selectedStatus === 'all' ||
                    note.status === selectedStatus
                );

        });


        list.replaceChildren();


        filtered.forEach(note => {

            const card = template.content
                .firstElementChild.cloneNode(true);

            card.dataset.status = note.status;


            // تعبئة بيانات الملاحظة

            const fields = {

                title: note.title,

                project: note.project,

                stage: `المرحلة: ${note.stage}`,

                date: note.date,

                message: note.message,

                status: note.status === 'open'
                    ? 'بانتظار المعالجة'
                    : 'مغلقة'

            };


            Object.entries(fields).forEach(([key, value]) => {

                card.querySelector(
                    `[data-field="${key}"]`
                ).textContent = value;

            });


            // زر إغلاق الملاحظة

            const closeButton = card.querySelector(
                '.sn-close-note'
            );

            closeButton.hidden = note.status === 'closed';


            closeButton.addEventListener('click', () => {

                const confirmed = window.confirm(
                    'هل تريد إغلاق هذه الملاحظة بعد انتهاء متابعتها؟'
                );

                if (!confirmed) return;

                note.status = 'closed';

                renderNotes();

            });


            list.appendChild(card);

        });


        resultsCount.textContent =
            `${filtered.length} / ${notes.length}`;

        empty.hidden = filtered.length !== 0;

        updateStatistics();

    }


    // ==========================================
    // 3. إضافة ملاحظة جديدة
    // ==========================================

    form.addEventListener('submit', event => {

        event.preventDefault();

        if (!form.reportValidity()) return;


        if (!title.value.trim() || !message.value.trim()) {

            feedback.textContent =
                'يرجى كتابة عنوان الملاحظة ونصها.';

            feedback.dataset.type = 'error';

            feedback.hidden = false;

            return;

        }


        const newNote = {

            id: Date.now(),

            project: project.value,

            stage: stage.value,

            title: title.value.trim(),

            message: message.value.trim(),

            date: new Date().toLocaleDateString('ar-YE'),

            status: 'open'

        };


        // إضافة الملاحظة إلى بداية القائمة

        notes.unshift(newNote);


        // تفريغ الحقول

        form.reset();


        // إعادة ضبط التصفية لإظهار الملاحظة الجديدة

        search.value = '';

        projectFilter.value = 'all';

        statusFilter.value = 'all';


        // رسالة نجاح تجريبية

        feedback.textContent =
            'تمت إضافة الملاحظة في الواجهة التجريبية. إرسالها فعلياً للفريق يتطلب ربط النظام بالخادم.';

        feedback.dataset.type = 'success';

        feedback.hidden = false;


        renderNotes();

    });


    // ==========================================
    // 4. أحداث البحث والتصفية
    // ==========================================

    search.addEventListener('input', renderNotes);

    projectFilter.addEventListener('change', renderNotes);

    statusFilter.addEventListener('change', renderNotes);


    // تشغيل الصفحة

    renderNotes();

})();

/* ==========================================
   CAPSTONE - SUPERVISOR NOTIFICATIONS
   وظائف إشعارات المشرف الأكاديمي
========================================== */

(() => {

    const page = document.getElementById(
        'supervisor-alerts-page'
    );

    if (!page) return;


    const search = page.querySelector('#sa-search');

    const typeFilter = page.querySelector('#sa-type-filter');

    const tabs = [...page.querySelectorAll('[data-sa-filter]')];

    const readAll = page.querySelector('#sa-read-all');

    const resultsCount = page.querySelector('#sa-results-count');

    const empty = page.querySelector('#sa-empty');

    const feedback = page.querySelector('#sa-feedback');

    const resetButton = page.querySelector('#sa-reset');


    let selectedFilter = 'all';

    let cards = [...page.querySelectorAll('[data-sa-card]')];


    // ==========================================
    // 1. حفظ الحالة التجريبية أثناء الجلسة
    // ==========================================

    const storageKey = 'capstone-supervisor-alerts-demo-v1';

    let savedState = {
        read: [],
        deleted: []
    };


    try {

        const stored = JSON.parse(
            sessionStorage.getItem(storageKey) || '{}'
        );

        savedState.read = Array.isArray(stored.read)
            ? stored.read
            : [];

        savedState.deleted = Array.isArray(stored.deleted)
            ? stored.deleted
            : [];

    } catch (error) {

        savedState = {
            read: [],
            deleted: []
        };

    }


    function saveState() {

        try {

            sessionStorage.setItem(
                storageKey,
                JSON.stringify(savedState)
            );

        } catch (error) {

            // تستمر الوظائف دون حفظ الحالة
            // إذا لم تتوفر مساحة التخزين.

        }

    }


    // ==========================================
    // 2. عرض حالة قراءة الإشعار
    // ==========================================

    function markAsRead(card) {

        card.dataset.read = 'true';

        card.querySelector('.sa-new-label').hidden = true;

        card.querySelector('.sa-unread-dot').hidden = true;

        card.querySelector('.sa-mark-read').hidden = true;


        if (!savedState.read.includes(card.dataset.id)) {

            savedState.read.push(card.dataset.id);

        }

    }


    // استعادة الحالة المحفوظة

    cards.forEach(card => {

        if (savedState.deleted.includes(card.dataset.id)) {

            card.remove();

        } else if (savedState.read.includes(card.dataset.id)) {

            markAsRead(card);

        }

    });


    cards = cards.filter(card => card.isConnected);


    // ==========================================
    // 3. تحديث الإحصائيات
    // ==========================================

    function updateStatistics() {

        const total = cards.length;

        const unread = cards.filter(
            card => card.dataset.read === 'false'
        ).length;

        const read = total - unread;


        const counts = {
            all: total,
            unread: unread,
            read: read
        };


        Object.entries(counts).forEach(([key, value]) => {

            const element = page.querySelector(
                `[data-sa-count="${key}"]`
            );

            if (element) {
                element.textContent = value;
            }

        });


        page.querySelector('#sa-hero-unread').textContent =
            unread;


        readAll.disabled = unread === 0;

    }


    // ==========================================
    // 4. البحث والتصفية
    // ==========================================

    function renderNotifications() {

        const query = search.value.trim().toLowerCase();

        const selectedType = typeFilter.value;

        let visibleCount = 0;


        cards.forEach(card => {

            const matchesSearch =
                card.dataset.search
                    .toLowerCase()
                    .includes(query);


            const matchesType =
                selectedType === 'all' ||
                card.dataset.type === selectedType;


            const matchesRead =
                selectedFilter === 'all' ||

                (
                    selectedFilter === 'read' &&
                    card.dataset.read === 'true'
                ) ||

                (
                    selectedFilter === 'unread' &&
                    card.dataset.read === 'false'
                );


            const visible =
                matchesSearch &&
                matchesType &&
                matchesRead;


            card.hidden = !visible;

            if (visible) visibleCount++;

        });


        resultsCount.textContent =
            `${visibleCount} من ${cards.length} إشعارات`;


        empty.hidden = visibleCount !== 0;


        updateStatistics();

    }


    // ==========================================
    // 5. رسائل التفاعل
    // ==========================================

    function showFeedback(message) {

        feedback.textContent = message;

        feedback.hidden = false;

    }


    // ==========================================
    // 6. أزرار التصفية
    // ==========================================

    function selectTab(value) {

        selectedFilter = value;

        tabs.forEach(tab => {

            const active = tab.dataset.saFilter === value;

            tab.classList.toggle('is-active', active);

            tab.setAttribute(
                'aria-pressed',
                String(active)
            );

        });

        renderNotifications();

    }


    tabs.forEach(tab => {

        tab.addEventListener('click', () => {

            selectTab(tab.dataset.saFilter);

        });

    });


    search.addEventListener(
        'input',
        renderNotifications
    );

    typeFilter.addEventListener(
        'change',
        renderNotifications
    );


    // ==========================================
    // 7. تحديد الكل كمقروء
    // ==========================================

    readAll.addEventListener('click', () => {

        cards.forEach(markAsRead);

        saveState();

        renderNotifications();

        showFeedback(
            'تم تحديد جميع الإشعارات كمقروءة.'
        );

    });


    // ==========================================
    // 8. إجراءات الإشعارات
    // ==========================================

    page.addEventListener('click', event => {

        const button = event.target.closest('[data-sa-action]');

        if (!button) return;


        const card = button.closest('[data-sa-card]');

        if (!card) return;


        const action = button.dataset.saAction;


        // فتح الصفحة المرتبطة بالإشعار

        if (action === 'open') {

            markAsRead(card);

            saveState();

            renderNotifications();

            // الرابط ينتقل إلى الصفحة تلقائياً.

        }


        // تحديد إشعار كمقروء

        if (action === 'read') {

            markAsRead(card);

            saveState();

            renderNotifications();

            showFeedback(
                'تم تحديد الإشعار كمقروء.'
            );

        }


        // حذف الإشعار

        if (action === 'delete') {

            const confirmed = window.confirm(
                'هل تريد حذف هذا الإشعار؟'
            );

            if (!confirmed) return;


            if (!savedState.deleted.includes(card.dataset.id)) {

                savedState.deleted.push(card.dataset.id);

            }


            cards = cards.filter(item => item !== card);

            card.remove();

            saveState();

            renderNotifications();

            showFeedback(
                'تم حذف الإشعار.'
            );

        }

    });


    // ==========================================
    // 9. إعادة ضبط البحث والتصفية
    // ==========================================

    resetButton.addEventListener('click', () => {

        search.value = '';

        typeFilter.value = 'all';

        feedback.hidden = true;

        selectTab('all');

        search.focus();

    });


    // ==========================================
    // 10. تشغيل الصفحة
    // ==========================================

    renderNotifications();


    // تحديث العرض عند العودة للصفحة من سجل المتصفح

    window.addEventListener('pageshow', event => {

        if (event.persisted) {
            window.location.reload();
        }

    });

})();

/* ==========================================
   CAPSTONE - SUPERVISOR PROFILE
   وظائف الملف الشخصي للمشرف الأكاديمي
========================================== */

(() => {

    const page = document.getElementById(
        'supervisor-profile-page'
    );

    // تشغيل الكود داخل صفحة المشرف فقط

    if (!page) return;


    const infoForm = page.querySelector('#sf-info-form');

    const passwordForm = page.querySelector('#sf-password-form');

    const photoInput = page.querySelector('#sf-photo');

    const avatar = page.querySelector('#sf-avatar');

    const photoFeedback = page.querySelector('#sf-photo-feedback');

    const cancelButton = page.querySelector('#sf-cancel');

    const infoFeedback = page.querySelector('#sf-info-feedback');

    const passwordFeedback = page.querySelector('#sf-password-feedback');


    const fields = [
        'sf-name',
        'sf-email',
        'sf-department',
        'sf-degree',
        'sf-specialization',
        'sf-phone',
        'sf-bio'
    ].map(id => page.querySelector('#' + id));


    let savedValues = fields.map(field => field.value);

    let savedPhoto = null;

    let previewPhoto = null;


    // ==========================================
    // 1. رسائل التفاعل
    // ==========================================

    function showFeedback(element, message, type = 'success') {

        element.textContent = message;

        element.dataset.type = type;

        element.hidden = false;

    }


    // ==========================================
    // 2. عرض الصورة الشخصية
    // ==========================================

    function renderPhoto(url) {

        avatar.replaceChildren();

        if (url) {

            const image = document.createElement('img');

            image.src = url;
            image.alt = 'الصورة الشخصية للمشرف';

            avatar.appendChild(image);

        } else {

            const placeholder = document.createElement('span');

            placeholder.textContent = 'م';

            avatar.appendChild(placeholder);

        }

    }


    // إتاحة اختيار الصورة بلوحة المفاتيح

    const photoLabel = page.querySelector('.sf-photo-btn');

    photoLabel.tabIndex = 0;

    photoLabel.setAttribute('role', 'button');

    photoLabel.addEventListener('keydown', event => {

        if (event.key === 'Enter' || event.key === ' ') {

            event.preventDefault();

            photoInput.click();

        }

    });


    photoInput.addEventListener('change', () => {

        const file = photoInput.files[0];

        if (!file) return;


        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];


        if (!allowedTypes.includes(file.type)) {

            photoInput.value = '';

            showFeedback(
                photoFeedback,
                'يرجى اختيار صورة بصيغة JPG أو PNG أو WEBP.',
                'error'
            );

            return;

        }


        if (file.size > 3 * 1024 * 1024) {

            photoInput.value = '';

            showFeedback(
                photoFeedback,
                'حجم الصورة يجب ألا يتجاوز 3 ميجابايت.',
                'error'
            );

            return;

        }


        if (previewPhoto && previewPhoto !== savedPhoto) {

            URL.revokeObjectURL(previewPhoto);

        }


        previewPhoto = URL.createObjectURL(file);

        renderPhoto(previewPhoto);


        showFeedback(
            photoFeedback,
            'تمت معاينة الصورة. اضغط على حفظ التعديلات لتأكيدها تجريبياً.'
        );

    });


    // ==========================================
    // 3. تحديث البيانات في البطاقة الشخصية
    // ==========================================

    function updateProfileCard() {

        page.querySelector('#sf-display-name').textContent =
            page.querySelector('#sf-name').value.trim();

        page.querySelector('#sf-display-email').textContent =
            page.querySelector('#sf-email').value.trim();

        page.querySelector('#sf-display-department').textContent =
            page.querySelector('#sf-department').value.trim();

        page.querySelector('#sf-display-degree').textContent =
            page.querySelector('#sf-degree').value;

    }


    // ==========================================
    // 4. حفظ التعديلات
    // ==========================================

    infoForm.addEventListener('submit', event => {

        event.preventDefault();

        if (!infoForm.reportValidity()) return;


        const requiredFields = fields.filter(field => field.required);

        if (requiredFields.some(field => !field.value.trim())) {

            showFeedback(
                infoFeedback,
                'يرجى تعبئة جميع الحقول المطلوبة.',
                'error'
            );

            return;

        }


        // تحديث البيانات المعروضة

        updateProfileCard();


        // حفظ آخر بيانات معتمدة للمعاينة

        savedValues = fields.map(field => field.value);


        if (savedPhoto && savedPhoto !== previewPhoto) {

            URL.revokeObjectURL(savedPhoto);

        }

        savedPhoto = previewPhoto;

        photoFeedback.hidden = true;


        showFeedback(
            infoFeedback,
            'تم تحديث معلومات الملف الشخصي في الواجهة التجريبية بنجاح.'
        );

    });


    // ==========================================
    // 5. إلغاء التعديلات
    // ==========================================

    cancelButton.addEventListener('click', () => {

        fields.forEach((field, index) => {

            field.value = savedValues[index];

        });


        if (previewPhoto && previewPhoto !== savedPhoto) {

            URL.revokeObjectURL(previewPhoto);

        }

        previewPhoto = savedPhoto;

        renderPhoto(savedPhoto);

        photoInput.value = '';

        photoFeedback.hidden = true;

        updateProfileCard();


        showFeedback(
            infoFeedback,
            'تم إلغاء التعديلات غير المحفوظة.'
        );

    });


    // ==========================================
    // 6. إظهار وإخفاء كلمات المرور
    // ==========================================

    const togglePassword = page.querySelector(
        '#sf-toggle-password'
    );

    const passwordInputs = [
        page.querySelector('#sf-current-password'),
        page.querySelector('#sf-new-password'),
        page.querySelector('#sf-confirm-password')
    ];


    togglePassword.addEventListener('change', () => {

        passwordInputs.forEach(input => {

            input.type = togglePassword.checked
                ? 'text'
                : 'password';

        });

    });


    // ==========================================
    // 7. التحقق من تغيير كلمة المرور
    // ==========================================

    passwordForm.addEventListener('submit', event => {

        event.preventDefault();

        if (!passwordForm.reportValidity()) return;


        const currentPassword = passwordInputs[0].value;

        const newPassword = passwordInputs[1].value;

        const confirmPassword = passwordInputs[2].value;


        if (!currentPassword || !newPassword || !confirmPassword) {

            showFeedback(
                passwordFeedback,
                'يرجى تعبئة جميع حقول كلمة المرور.',
                'error'
            );

            return;

        }


        if (newPassword.length < 8) {

            showFeedback(
                passwordFeedback,
                'كلمة المرور الجديدة يجب ألا تقل عن 8 أحرف.',
                'error'
            );

            return;

        }


        if (newPassword === currentPassword) {

            showFeedback(
                passwordFeedback,
                'يجب أن تختلف كلمة المرور الجديدة عن الحالية.',
                'error'
            );

            return;

        }


        if (newPassword !== confirmPassword) {

            showFeedback(
                passwordFeedback,
                'كلمتا المرور الجديدتان غير متطابقتين.',
                'error'
            );

            return;

        }


        showFeedback(
            passwordFeedback,
            'تم التحقق من الحقول تجريبياً. تغيير كلمة المرور فعلياً يتطلب الربط بالخادم.'
        );


        passwordForm.reset();

        passwordInputs.forEach(input => {

            input.type = 'password';

        });

    });

})();

/* =====================================================
   CAPSTONE - ACADEMIC YEARS
   وظائف إدارة الأعوام الدراسية
===================================================== */

(() => {

    const page = document.getElementById('academic-years-page');

    if (!page) return;


    // العناصر الرئيسية

    const tableBody = page.querySelector('#ay-table-body');
    const modal = page.querySelector('#ay-modal');
    const form = page.querySelector('#ay-form');

    const addButton = page.querySelector('#ay-add-button');
    const closeButton = page.querySelector('#ay-close');
    const cancelButton = page.querySelector('#ay-cancel');

    const searchInput = page.querySelector('#ay-search');
    const filterInput = page.querySelector('#ay-filter');

    const emptyState = page.querySelector('#ay-empty');
    const feedback = page.querySelector('#ay-feedback');
    const formFeedback = page.querySelector('#ay-form-feedback');


    // حقول النموذج

    const editId = page.querySelector('#ay-edit-id');
    const nameInput = page.querySelector('#ay-name');
    const startInput = page.querySelector('#ay-start');
    const endInput = page.querySelector('#ay-end');


    // ==========================================
    // 1. قراءة البيانات التجريبية
    // ==========================================

    function readInitialYears() {

        return [...tableBody.querySelectorAll('[data-year-row]')]
            .map(row => ({
                id: row.dataset.id,
                name: row.dataset.name,
                start: row.dataset.start,
                end: row.dataset.end,
                status: row.dataset.status
            }));

    }


    const storageKey = 'capstone-academic-years-demo-v1';

    function loadYears() {

        try {

            const stored = sessionStorage.getItem(storageKey);

            if (stored) {

                const parsed = JSON.parse(stored);

                if (
                    Array.isArray(parsed) &&
                    parsed.every(item =>
                        item &&
                        ['id', 'name', 'start', 'end', 'status']
                            .every(key => typeof item[key] === 'string') &&
                        ['active', 'inactive'].includes(item.status)
                    )
                ) {

                    return parsed;

                }

            }

        } catch (error) {

            // الرجوع إلى البيانات الأولية عند تعذر القراءة.

        }

        return readInitialYears();

    }


    let years = loadYears();


    function saveYears() {

        try {

            sessionStorage.setItem(
                storageKey,
                JSON.stringify(years)
            );

        } catch (error) {

            showFeedback(
                'تعذر حفظ التغييرات في جلسة المتصفح.',
                'error'
            );

        }

    }


    // ==========================================
    // 2. تنسيق التاريخ
    // ==========================================

    function formatDate(value) {

        if (!value) return '—';

        const date = new Date(value + 'T00:00:00');

        if (Number.isNaN(date.getTime())) return value;

        return new Intl.DateTimeFormat('ar', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        }).format(date);

    }


    // ==========================================
    // 3. إنشاء عناصر الجدول
    // ==========================================

    function createCell(text, className = '') {

        const td = document.createElement('td');

        td.textContent = text;

        if (className) {
            td.className = className;
        }

        return td;

    }


    function createAction(action, label, symbol, className, disabled = false) {

        const button = document.createElement('button');

        button.type = 'button';
        button.className = `ay-action ${className}`;

        button.dataset.action = action;
        button.title = label;
        button.setAttribute('aria-label', label);

        button.textContent = symbol;
        button.disabled = disabled;

        return button;

    }


    function createRow(year) {

        const row = document.createElement('tr');

        row.dataset.yearRow = '';
        row.dataset.id = year.id;
        row.dataset.name = year.name;
        row.dataset.start = year.start;
        row.dataset.end = year.end;
        row.dataset.status = year.status;


        // اسم العام

        const nameCell = createCell('');

        const name = document.createElement('strong');

        name.className = 'ay-year-name';
        name.textContent = year.name;

        nameCell.appendChild(name);

        row.appendChild(nameCell);


        // التواريخ

        row.appendChild(createCell(formatDate(year.start)));

        row.appendChild(createCell(formatDate(year.end)));


        // الحالة

        const statusCell = createCell('');

        const badge = document.createElement('span');

        badge.className = `ay-badge ${year.status}`;
        badge.dataset.statusLabel = '';

        badge.textContent =
            year.status === 'active' ? 'نشط' : 'غير نشط';

        statusCell.appendChild(badge);

        row.appendChild(statusCell);


        // الإجراءات

        const actionsCell = createCell('');

        const actions = document.createElement('div');

        actions.className = 'ay-actions';

        actions.appendChild(
            createAction('edit', 'تعديل', '✎', 'edit')
        );

        actions.appendChild(
            createAction(
                'activate',
                'تفعيل العام',
                '✓',
                'activate',
                year.status === 'active'
            )
        );

        actions.appendChild(
            createAction('delete', 'حذف', '×', 'delete')
        );

        actionsCell.appendChild(actions);

        row.appendChild(actionsCell);

        return row;

    }


    // ==========================================
    // 4. تحديث الإحصائيات
    // ==========================================

    function updateStatistics() {

        const total = years.length;

        const active = years.filter(
            year => year.status === 'active'
        ).length;

        const inactive = total - active;


        page.querySelector('#ay-total').textContent = total;

        page.querySelector('#ay-active').textContent = active;

        page.querySelector('#ay-inactive').textContent = inactive;


        const currentYear = years.find(
            year => year.status === 'active'
        );

        page.querySelector('#ay-current-name').textContent =
            currentYear ? currentYear.name : 'لا يوجد عام نشط';

    }


    // ==========================================
    // 5. البحث والتصفية وعرض الجدول
    // ==========================================

    function renderYears() {

        tableBody.replaceChildren();

        const query = searchInput.value.trim().toLowerCase();

        const filter = filterInput.value;


        const filtered = years.filter(year => {

            const matchesSearch = [
                year.name,
                year.start,
                year.end
            ].some(value => value.toLowerCase().includes(query));


            const matchesStatus =
                filter === 'all' || year.status === filter;


            return matchesSearch && matchesStatus;

        });


        filtered.forEach(year => {

            tableBody.appendChild(createRow(year));

        });


        emptyState.hidden = filtered.length !== 0;

        page.querySelector('#ay-results').textContent =
            `عرض ${filtered.length} من ${years.length} أعوام دراسية`;


        updateStatistics();

    }


    searchInput.addEventListener('input', renderYears);

    filterInput.addEventListener('change', renderYears);


    // ==========================================
    // 6. فتح وإغلاق النافذة
    // ==========================================

    function openModal(year = null) {

        form.reset();

        editId.value = '';

        formFeedback.hidden = true;


        if (year) {

            page.querySelector('#ay-modal-title').textContent =
                'تعديل العام الدراسي';

            page.querySelector('#ay-save-button').textContent =
                'حفظ التعديلات';

            editId.value = year.id;

            nameInput.value = year.name;
            startInput.value = year.start;
            endInput.value = year.end;

        } else {

            page.querySelector('#ay-modal-title').textContent =
                'إضافة عام دراسي جديد';

            page.querySelector('#ay-save-button').textContent =
                'حفظ البيانات';

        }


        modal.hidden = false;

        nameInput.focus();

    }


    function closeModal() {

        modal.hidden = true;

        form.reset();

        formFeedback.hidden = true;

    }


    addButton.addEventListener('click', () => {

        openModal();

    });


    closeButton.addEventListener('click', closeModal);

    cancelButton.addEventListener('click', closeModal);


    modal.addEventListener('click', event => {

        if (event.target.matches('[data-ay-close]')) {

            closeModal();

        }

    });


    window.addEventListener('keydown', event => {

        if (event.key === 'Escape' && !modal.hidden) {

            closeModal();

        }

    });


    // ==========================================
    // 7. رسائل التفاعل
    // ==========================================

    function showFeedback(message, type = 'success') {

        feedback.textContent = message;

        feedback.style.background =
            type === 'error' ? '#F8E7E3' : '#E4ECDD';

        feedback.style.color =
            type === 'error' ? '#A65342' : '#4B5A3C';

        feedback.hidden = false;

    }


    function showFormError(message) {

        formFeedback.textContent = message;

        formFeedback.hidden = false;

    }


    // ==========================================
    // 8. إضافة وتعديل عام دراسي
    // ==========================================

    form.addEventListener('submit', event => {

        event.preventDefault();

        if (!form.reportValidity()) return;


        const id = editId.value;

        const name = nameInput.value.trim();

        const start = startInput.value;

        const end = endInput.value;


        if (!name || !start || !end) {

            showFormError('يرجى تعبئة جميع الحقول المطلوبة.');

            return;

        }


        if (start >= end) {

            showFormError(
                'تاريخ النهاية يجب أن يكون بعد تاريخ البداية.'
            );

            return;

        }


        const duplicate = years.some(year =>

            year.name.toLowerCase() === name.toLowerCase() &&
            year.id !== id

        );


        if (duplicate) {

            showFormError(
                'هذا العام الدراسي موجود بالفعل.'
            );

            return;

        }


        if (id) {

            // تعديل عام موجود

            const index = years.findIndex(
                year => year.id === id
            );

            if (index === -1) return;


            years[index] = {
                ...years[index],
                name,
                start,
                end
            };


            showFeedback('تم تعديل بيانات العام الدراسي بنجاح.');

        } else {

            // إضافة عام جديد غير نشط

            years.push({

                id: String(Date.now()),

                name,
                start,
                end,

                status: 'inactive'

            });


            showFeedback('تمت إضافة العام الدراسي بنجاح.');

        }


        saveYears();

        renderYears();

        closeModal();

    });


    // ==========================================
    // 9. تعديل وتفعيل وحذف الأعوام
    // ==========================================

    tableBody.addEventListener('click', event => {

        const button = event.target.closest('[data-action]');

        if (!button) return;


        const row = button.closest('[data-year-row]');

        if (!row) return;


        const id = row.dataset.id;

        const year = years.find(
            item => item.id === id
        );

        if (!year) return;


        const action = button.dataset.action;


        // تعديل العام

        if (action === 'edit') {

            openModal(year);

        }


        // تفعيل العام

        if (action === 'activate') {

            if (year.status === 'active') return;


            const confirmed = window.confirm(
                `هل تريد تفعيل العام الدراسي ${year.name}؟\n` +
                'سيصبح العام الحالي غير نشط.'
            );

            if (!confirmed) return;


            years = years.map(item => ({

                ...item,

                status: item.id === id
                    ? 'active'
                    : 'inactive'

            }));


            saveYears();

            renderYears();

            showFeedback(
                `تم تفعيل العام الدراسي ${year.name} بنجاح.`
            );

        }


        // حذف العام

        if (action === 'delete') {

            if (year.status === 'active') {

                showFeedback(
                    'لا يمكن حذف العام الدراسي النشط. أوقفي تفعيله أولاً.',
                    'error'
                );

                return;

            }


            const confirmed = window.confirm(
                `هل أنت متأكدة من حذف العام الدراسي ${year.name}؟`
            );

            if (!confirmed) return;


            years = years.filter(
                item => item.id !== id
            );


            saveYears();

            renderYears();

            showFeedback('تم حذف العام الدراسي بنجاح.');

        }

    });


    // ==========================================
    // 10. تشغيل الصفحة
    // ==========================================

    renderYears();

})();

/* ==========================================
   ADMIN - ACADEMIC DEPARTMENTS
   Departments Management
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById('admin-departments-page');

    if (!page) return;

    const tableBody = document.getElementById('departments-table-body');
    const modal = document.getElementById('department-modal');
    const form = document.getElementById('department-form');
    const searchInput = document.getElementById('department-search');
    const statusFilter = document.getElementById('department-status-filter');
    const emptyState = document.getElementById('departments-empty');

    const storageKey = 'capstone_academic_departments';

    let departments = [];

    // قراءة البيانات الأولية من الجدول
    function getInitialDepartments() {

        return Array.from(tableBody.querySelectorAll('tr')).map(row => ({
            id: row.dataset.departmentId,
            name: row.querySelector('td:nth-child(1) strong')?.textContent.trim() || '',
            code: row.querySelector('.department-code')?.textContent.trim() || '',
            head: row.querySelector('td:nth-child(3)')?.textContent.trim() || '',
            status: row.querySelector('.department-status')?.classList.contains('active')
                ? 'active' : 'inactive',
            description: ''
        }));

    }

    // تحميل البيانات المحفوظة
    function loadDepartments() {

        try {

            const saved = localStorage.getItem(storageKey);

            if (saved !== null) {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed)) return parsed;
            }

        } catch (error) {
            console.error('تعذر تحميل الأقسام:', error);
        }

        return getInitialDepartments();

    }

    // حفظ البيانات
    function saveDepartments() {

        try {
            localStorage.setItem(storageKey, JSON.stringify(departments));
        } catch (error) {
            alert('تعذر حفظ البيانات في المتصفح.');
        }

    }

    // حماية النصوص عند عرضها
    function escapeHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });

    }

    // تحديث الإحصائيات
    function updateStats() {

        const total = departments.length;

        const active = departments.filter(d => d.status === 'active').length;

        const inactive = total - active;

        document.getElementById('departments-total').textContent = total;

        document.getElementById('departments-active').textContent = active;

        document.getElementById('departments-inactive').textContent = inactive;

    }

    // عرض الأقسام
    function renderDepartments() {

        const search = searchInput.value.trim().toLowerCase();

        const filter = statusFilter.value;

        const filtered = departments.filter(department => {

            const matchesSearch =
                department.name.toLowerCase().includes(search) ||
                department.code.toLowerCase().includes(search) ||
                department.head.toLowerCase().includes(search);

            const matchesStatus =
                filter === 'all' || department.status === filter;

            return matchesSearch && matchesStatus;

        });

        tableBody.innerHTML = '';

        filtered.forEach(department => {

            const row = document.createElement('tr');

            row.dataset.departmentId = department.id;

            const statusText = department.status === 'active'
                ? 'نشط' : 'غير نشط';

            row.innerHTML = `
                <td>
                    <strong>${escapeHTML(department.name)}</strong>
                    <small>قسم أكاديمي</small>
                </td>

                <td>
                    <span class="department-code">
                        ${escapeHTML(department.code)}
                    </span>
                </td>

                <td>${escapeHTML(department.head || 'غير محدد')}</td>

                <td>
                    <span class="department-status ${department.status}">
                        ${statusText}
                    </span>
                </td>

                <td>
                    <div class="department-actions">

                        <button type="button"
                                data-edit-department="${escapeHTML(department.id)}"
                                title="تعديل">✎</button>

                        <button type="button"
                                data-delete-department="${escapeHTML(department.id)}"
                                title="حذف">⌫</button>

                    </div>
                </td>
            `;

            tableBody.appendChild(row);

        });

        emptyState.hidden = filtered.length !== 0;

        updateStats();

    }

    // فتح نافذة القسم
    function openModal(department = null) {

        form.reset();

        document.getElementById('department-id').value = '';

        document.getElementById('department-modal-title').textContent =
            department ? 'تعديل بيانات القسم' : 'إضافة قسم جديد';

        if (department) {

            document.getElementById('department-id').value = department.id;

            document.getElementById('department-name').value = department.name;

            document.getElementById('department-code').value = department.code;

            document.getElementById('department-head').value = department.head;

            document.getElementById('department-status').value = department.status;

            document.getElementById('department-description').value =
                department.description || '';

        }

        modal.hidden = false;

        document.body.style.overflow = 'hidden';

        document.getElementById('department-name').focus();

    }

    // إغلاق النافذة
    function closeModal() {

        modal.hidden = true;

        document.body.style.overflow = '';

        form.reset();

    }

    // زر إضافة قسم
    document.getElementById('open-department-modal')
        .addEventListener('click', function () {

            openModal();

        });

    // أزرار إغلاق النافذة
    modal.querySelectorAll('[data-close-department-modal]')
        .forEach(button => {

            button.addEventListener('click', closeModal);

        });

    // إغلاق باستخدام Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && !modal.hidden) {
            closeModal();
        }

    });

    // حفظ القسم
    form.addEventListener('submit', function (event) {

        event.preventDefault();

        const id = document.getElementById('department-id').value;

        const name = document.getElementById('department-name').value.trim();

        const code = document.getElementById('department-code')
            .value.trim().toUpperCase();

        const head = document.getElementById('department-head').value.trim();

        const status = document.getElementById('department-status').value;

        const description = document.getElementById('department-description')
            .value.trim();

        if (!name || !code) {

            alert('يرجى إدخال اسم القسم ورمزه.');

            return;

        }

        // منع تكرار الاسم أو الرمز
        const duplicate = departments.some(department => {

            if (String(department.id) === String(id)) return false;

            return department.name.toLowerCase() === name.toLowerCase() ||
                department.code.toLowerCase() === code.toLowerCase();

        });

        if (duplicate) {

            alert('اسم القسم أو رمزه مستخدم مسبقاً.');

            return;

        }

        const departmentData = {
            id: id || String(Date.now()),
            name,
            code,
            head,
            status,
            description
        };

        if (id) {

            departments = departments.map(department =>
                String(department.id) === String(id)
                    ? departmentData
                    : department
            );

        } else {

            departments.unshift(departmentData);

        }

        saveDepartments();

        renderDepartments();

        closeModal();

        alert(id ? 'تم تعديل بيانات القسم بنجاح.' : 'تمت إضافة القسم بنجاح.');

    });

    // تعديل وحذف الأقسام
    tableBody.addEventListener('click', function (event) {

        const editButton = event.target.closest('[data-edit-department]');

        const deleteButton = event.target.closest('[data-delete-department]');

        if (editButton) {

            const id = editButton.dataset.editDepartment;

            const department = departments.find(d =>
                String(d.id) === String(id)
            );

            if (department) openModal(department);

        }

        if (deleteButton) {

            const id = deleteButton.dataset.deleteDepartment;

            const department = departments.find(d =>
                String(d.id) === String(id)
            );

            if (!department) return;

            const confirmed = confirm(
                `هل أنت متأكد من حذف قسم "${department.name}"؟`
            );

            if (!confirmed) return;

            departments = departments.filter(d =>
                String(d.id) !== String(id)
            );

            saveDepartments();

            renderDepartments();

        }

    });

    // البحث
    searchInput.addEventListener('input', renderDepartments);

    // التصفية
    statusFilter.addEventListener('change', renderDepartments);

    // التشغيل الأولي
    departments = loadDepartments();

    renderDepartments();

});

/* =====================================================
   CAPSTONE - STUDENT BATCHES MANAGEMENT
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById('batches-page');

    // التأكد من أننا داخل صفحة الدفعات
    if (!page) return;


    // العناصر الرئيسية
    const modal = document.getElementById('batch-modal');
    const detailsModal = document.getElementById('batch-details-modal');

    const form = document.getElementById('batch-form');
    const tbody = document.getElementById('batches-table-body');

    const searchInput = document.getElementById('batch-search');
    const departmentFilter = document.getElementById('batch-department-filter');
    const statusFilter = document.getElementById('batch-status-filter');

    const emptyMessage = document.getElementById('batches-empty');
    const resultsLabel = document.getElementById('batches-results');

    let editingRow = null;


    // حقول النموذج
    const fields = {
        id: document.getElementById('batch-id'),
        name: document.getElementById('batch-name'),
        code: document.getElementById('batch-code'),
        department: document.getElementById('batch-department'),
        coordinator: document.getElementById('batch-coordinator'),
        start: document.getElementById('batch-start-year'),
        graduation: document.getElementById('batch-graduation'),
        students: document.getElementById('batch-students'),
        status: document.getElementById('batch-status'),
        description: document.getElementById('batch-description')
    };


    // أسماء الحالات
    function getStatusLabel(status) {

        const labels = {
            active: 'نشطة',
            completed: 'مكتملة',
            suspended: 'موقوفة'
        };

        return labels[status] || 'نشطة';
    }


    // فتح نافذة الإضافة
    function openBatchModal(row = null) {

        editingRow = row;

        form.reset();

        if (row) {

            document.getElementById('batch-modal-title').textContent =
                'تعديل بيانات الدفعة';

            fields.id.value = row.dataset.batchId || '';

            fields.name.value = row.dataset.name || '';

            fields.code.value =
                row.dataset.code ||
                row.cells[0].querySelector('small')?.textContent.trim() || '';

            fields.department.value = row.dataset.department || '';

            fields.coordinator.value = row.dataset.coordinator || '';

            fields.start.value = row.dataset.start || '';

            fields.graduation.value = row.dataset.graduation || '';

            fields.students.value = row.dataset.students || 0;

            fields.status.value = row.dataset.status || 'active';

            fields.description.value = row.dataset.description || '';

        } else {

            document.getElementById('batch-modal-title').textContent =
                'إضافة دفعة جديدة';

            fields.id.value = '';

            fields.status.value = 'active';

        }

        modal.hidden = false;

        document.body.style.overflow = 'hidden';

    }


    // إغلاق نافذة الإضافة
    function closeBatchModal() {

        modal.hidden = true;

        form.reset();

        editingRow = null;

        document.body.style.overflow = '';

    }


    // فتح نافذة التفاصيل
    function openDetailsModal(row) {

        document.getElementById('batch-details-name').textContent =
            row.dataset.name || '';

        document.getElementById('detail-batch-code').textContent =
            row.dataset.code ||
            row.cells[0].querySelector('small')?.textContent.trim() || '';

        document.getElementById('detail-batch-department').textContent =
            row.dataset.department || '';

        document.getElementById('detail-batch-start').textContent =
            row.dataset.start || '';

        document.getElementById('detail-batch-graduation').textContent =
            row.dataset.graduation || '';

        document.getElementById('detail-batch-coordinator').textContent =
            row.dataset.coordinator || '';

        document.getElementById('detail-batch-students').textContent =
            (row.dataset.students || 0) + ' طالباً';

        document.getElementById('detail-batch-status').textContent =
            getStatusLabel(row.dataset.status);

        detailsModal.hidden = false;

        document.body.style.overflow = 'hidden';

    }


    // إغلاق نافذة التفاصيل
    function closeDetailsModal() {

        detailsModal.hidden = true;

        document.body.style.overflow = '';

    }


    // إنشاء زر إجراءات الجدول
    function createActionButton(action, label, symbol) {

        const button = document.createElement('button');

        button.type = 'button';

        button.className = 'batch-action ' + action;

        button.dataset.action = action;

        button.title = label;

        button.textContent = symbol;

        return button;

    }


    // إنشاء صف جديد في الجدول
    function createBatchRow(data) {

        const row = document.createElement('tr');

        row.dataset.batchId = data.id;

        updateBatchRow(row, data);

        return row;

    }


    // تحديث بيانات الصف
    function updateBatchRow(row, data) {

        row.dataset.batchId = data.id;

        row.dataset.name = data.name;

        row.dataset.code = data.code;

        row.dataset.department = data.department;

        row.dataset.start = data.start;

        row.dataset.graduation = data.graduation;

        row.dataset.coordinator = data.coordinator;

        row.dataset.students = data.students;

        row.dataset.status = data.status;

        row.dataset.description = data.description;


        // اسم الدفعة ورمزها
        const nameCell = document.createElement('td');

        const nameContainer = document.createElement('div');

        nameContainer.className = 'batch-name-cell';

        const name = document.createElement('strong');

        name.textContent = data.name;

        const code = document.createElement('small');

        code.textContent = data.code;

        nameContainer.append(name, code);

        nameCell.appendChild(nameContainer);


        // القسم
        const departmentCell = document.createElement('td');

        departmentCell.textContent = data.department;


        // عام الالتحاق
        const startCell = document.createElement('td');

        startCell.textContent = data.start;


        // سنة التخرج
        const graduationCell = document.createElement('td');

        graduationCell.textContent = data.graduation;


        // المنسق
        const coordinatorCell = document.createElement('td');

        coordinatorCell.textContent = data.coordinator;


        // عدد الطلاب
        const studentsCell = document.createElement('td');

        const studentsBadge = document.createElement('span');

        studentsBadge.className = 'batch-student-count';

        studentsBadge.textContent = data.students + ' طالباً';

        studentsCell.appendChild(studentsBadge);


        // حالة الدفعة
        const statusCell = document.createElement('td');

        const statusBadge = document.createElement('span');

        statusBadge.className = 'batch-status ' + data.status;

        statusBadge.textContent = getStatusLabel(data.status);

        statusCell.appendChild(statusBadge);


        // الإجراءات
        const actionsCell = document.createElement('td');

        const actionsContainer = document.createElement('div');

        actionsContainer.className = 'batch-actions';

        actionsContainer.append(
            createActionButton('view', 'عرض التفاصيل', '◉'),
            createActionButton('edit', 'تعديل', '✎'),
            createActionButton('delete', 'حذف', '×')
        );

        actionsCell.appendChild(actionsContainer);


        // استبدال محتويات الصف
        row.replaceChildren(
            nameCell,
            departmentCell,
            startCell,
            graduationCell,
            coordinatorCell,
            studentsCell,
            statusCell,
            actionsCell
        );

    }


    // تحديث الإحصائيات
    function updateBatchStatistics() {

        const rows = Array.from(tbody.querySelectorAll('tr'));

        let active = 0;

        let completed = 0;

        let students = 0;

        rows.forEach(row => {

            if (row.dataset.status === 'active') {
                active++;
            }

            if (row.dataset.status === 'completed') {
                completed++;
            }

            students += Number(row.dataset.students || 0);

        });


        document.getElementById('batches-total').textContent =
            rows.length;

        document.getElementById('batches-active').textContent =
            active;

        document.getElementById('batches-students').textContent =
            students;

        document.getElementById('batches-completed').textContent =
            completed;

    }


    // البحث والتصفية
    function filterBatches() {

        const query = searchInput.value.trim().toLowerCase();

        const department = departmentFilter.value;

        const status = statusFilter.value;

        let visibleCount = 0;


        tbody.querySelectorAll('tr').forEach(row => {

            const matchesSearch =
                row.textContent.toLowerCase().includes(query);

            const matchesDepartment =
                !department ||
                row.dataset.department === department;

            const matchesStatus =
                !status ||
                row.dataset.status === status;

            const show =
                matchesSearch &&
                matchesDepartment &&
                matchesStatus;

            row.hidden = !show;

            if (show) visibleCount++;

        });


        emptyMessage.hidden = visibleCount !== 0;

        resultsLabel.textContent =
            'عرض ' + visibleCount + ' من أصل ' +
            tbody.querySelectorAll('tr').length + ' دفعات';

    }


    // زر إضافة دفعة
    document.getElementById('open-batch-modal')
        .addEventListener('click', function () {

            openBatchModal();

        });


    // إغلاق نافذة الإضافة من جميع الأزرار
    modal.querySelectorAll('[data-close-batch-modal]')
        .forEach(button => {

            button.addEventListener('click', closeBatchModal);

        });


    // حفظ الدفعة
    form.addEventListener('submit', function (event) {

        event.preventDefault();


        const data = {

            id: editingRow
                ? editingRow.dataset.batchId
                : String(Date.now()),

            name: fields.name.value.trim(),

            code: fields.code.value.trim(),

            department: fields.department.value,

            coordinator: fields.coordinator.value,

            start: fields.start.value,

            graduation: fields.graduation.value,

            students: Number(fields.students.value),

            status: fields.status.value,

            description: fields.description.value.trim()

        };


        // التحقق من البيانات
        if (
            !data.name ||
            !data.code ||
            !data.department ||
            !data.coordinator ||
            !data.start ||
            !data.graduation ||
            !data.status
        ) {

            alert('يرجى استكمال جميع البيانات المطلوبة.');

            return;

        }


        if (
            !Number.isInteger(data.students) ||
            data.students < 0
        ) {

            alert('يرجى إدخال عدد صحيح للطلاب.');

            return;

        }


        if (
            !Number.isInteger(Number(data.graduation)) ||
            Number(data.graduation) < 2020 ||
            Number(data.graduation) > 2100
        ) {

            alert('يرجى إدخال سنة تخرج صحيحة.');

            return;

        }


        // منع تكرار رمز الدفعة
        const duplicateCode = Array.from(
            tbody.querySelectorAll('tr')
        ).some(row => {

            const currentCode =
                row.dataset.code ||
                row.cells[0].querySelector('small')?.textContent.trim();

            return row !== editingRow &&
                currentCode?.toLowerCase() === data.code.toLowerCase();

        });


        if (duplicateCode) {

            alert('رمز هذه الدفعة مستخدم مسبقاً.');

            return;

        }


        // إضافة أو تعديل
        if (editingRow) {

            updateBatchRow(editingRow, data);

        } else {

            const newRow = createBatchRow(data);

            tbody.appendChild(newRow);

        }


        closeBatchModal();

        updateBatchStatistics();

        filterBatches();

        alert(
            editingRow
                ? 'تم تحديث بيانات الدفعة بنجاح.'
                : 'تمت إضافة الدفعة بنجاح.'
        );

    });


    // إجراءات الجدول: عرض وتعديل وحذف
    tbody.addEventListener('click', function (event) {

        const button = event.target.closest('[data-action]');

        if (!button) return;

        const row = button.closest('tr');

        if (!row) return;


        const action = button.dataset.action;


        // عرض التفاصيل
        if (action === 'view') {

            openDetailsModal(row);

        }


        // تعديل الدفعة
        if (action === 'edit') {

            openBatchModal(row);

        }


        // حذف الدفعة
        if (action === 'delete') {

            const batchName =
                row.dataset.name || 'هذه الدفعة';

            if (confirm('هل أنت متأكد من حذف ' + batchName + '؟')) {

                row.remove();

                updateBatchStatistics();

                filterBatches();

                alert('تم حذف الدفعة بنجاح.');

            }

        }

    });


    // إغلاق نافذة التفاصيل
    detailsModal.querySelectorAll('[data-close-batch-details]')
        .forEach(button => {

            button.addEventListener('click', closeDetailsModal);

        });


    // تشغيل البحث
    searchInput.addEventListener('input', filterBatches);


    // تشغيل تصفية الأقسام
    departmentFilter.addEventListener('change', filterBatches);


    // تشغيل تصفية الحالات
    statusFilter.addEventListener('change', filterBatches);


    // إغلاق النوافذ بزر Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            if (!modal.hidden) {
                closeBatchModal();
            }

            if (!detailsModal.hidden) {
                closeDetailsModal();
            }

        }

    });


    // تشغيل الإحصائيات عند فتح الصفحة
    updateBatchStatistics();

    filterBatches();

});

/* =====================================================
   CAPSTONE - COORDINATORS MANAGEMENT
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById('coordinators-page');

    // التأكد من أننا داخل صفحة المنسقين
    if (!page) return;


    // العناصر الرئيسية
    const modal = document.getElementById('coordinator-modal');

    const detailsModal = document.getElementById('coordinator-details-modal');

    const form = document.getElementById('coordinator-form');

    const tbody = document.getElementById('coordinators-table-body');

    const searchInput = document.getElementById('coordinator-search');

    const departmentFilter = document.getElementById('coordinator-department-filter');

    const statusFilter = document.getElementById('coordinator-status-filter');

    const emptyMessage = document.getElementById('coordinators-empty');

    const resultsLabel = document.getElementById('coordinators-results');

    let editingRow = null;


    // حقول النموذج
    const fields = {

        id: document.getElementById('coordinator-id'),

        name: document.getElementById('coordinator-name'),

        employeeNumber: document.getElementById('coordinator-employee-number'),

        email: document.getElementById('coordinator-email'),

        phone: document.getElementById('coordinator-phone'),

        department: document.getElementById('coordinator-department'),

        status: document.getElementById('coordinator-status'),

        notes: document.getElementById('coordinator-notes')

    };


    // أسماء الحالات
    function getStatusLabel(status) {

        return status === 'active' ? 'نشط' : 'موقوف';

    }


    // تقسيم الدفعات المرتبطة
    function getBatchesList(value) {

        return (value || '')
            .split(/[،,|]/)
            .map(item => item.trim())
            .filter(Boolean);

    }


    // التحكم في ظهور شريط التمرير
    function updateBodyScroll() {

        if (!modal.hidden || !detailsModal.hidden) {

            document.body.style.overflow = 'hidden';

        } else {

            document.body.style.overflow = '';

        }

    }


    // إنشاء زر إجراء
    function createActionButton(action, label, symbol) {

        const button = document.createElement('button');

        button.type = 'button';

        button.className = 'coordinator-action ' + action;

        button.dataset.action = action;

        button.title = label;

        button.textContent = symbol;

        return button;

    }


    // إنشاء صف جديد
    function createCoordinatorRow(data) {

        const row = document.createElement('tr');

        updateCoordinatorRow(row, data);

        return row;

    }


    // تحديث بيانات المنسق في الجدول
    function updateCoordinatorRow(row, data) {

        row.dataset.coordinatorId = data.id;

        row.dataset.name = data.name;

        row.dataset.employeeNumber = data.employeeNumber;

        row.dataset.department = data.department;

        row.dataset.email = data.email;

        row.dataset.phone = data.phone;

        row.dataset.batches = data.batches || '';

        row.dataset.status = data.status;

        row.dataset.notes = data.notes || '';


        // اسم المنسق والصورة الرمزية
        const nameCell = document.createElement('td');

        const nameContainer = document.createElement('div');

        nameContainer.className = 'coordinator-name-cell';

        const avatar = document.createElement('div');

        avatar.className = 'coordinator-avatar';

        avatar.textContent = data.name.trim().charAt(0) || 'م';

        const info = document.createElement('div');

        const name = document.createElement('strong');

        name.textContent = data.name;

        const role = document.createElement('small');

        role.textContent = 'منسق أكاديمي';

        info.append(name, role);

        nameContainer.append(avatar, info);

        nameCell.appendChild(nameContainer);


        // الرقم الوظيفي
        const employeeCell = document.createElement('td');

        employeeCell.textContent = data.employeeNumber;


        // القسم
        const departmentCell = document.createElement('td');

        departmentCell.textContent = data.department;


        // البريد الإلكتروني
        const emailCell = document.createElement('td');

        emailCell.textContent = data.email;


        // الهاتف
        const phoneCell = document.createElement('td');

        phoneCell.textContent = data.phone;


        // عدد الدفعات
        const batchesCell = document.createElement('td');

        const batchesBadge = document.createElement('span');

        batchesBadge.className = 'coordinator-batches-count';

        const batches = getBatchesList(data.batches);

        batchesBadge.textContent = batches.length + ' دفعة';

        batchesCell.appendChild(batchesBadge);


        // حالة الحساب
        const statusCell = document.createElement('td');

        const statusBadge = document.createElement('span');

        statusBadge.className = 'coordinator-status ' + data.status;

        statusBadge.textContent = getStatusLabel(data.status);

        statusCell.appendChild(statusBadge);


        // أزرار الإجراءات
        const actionsCell = document.createElement('td');

        const actionsContainer = document.createElement('div');

        actionsContainer.className = 'coordinator-actions';

        const toggleButton = data.status === 'active'
            ? createActionButton('toggle', 'إيقاف الحساب', 'Ⅱ')
            : createActionButton('toggle', 'تفعيل الحساب', '▶');

        actionsContainer.append(

            createActionButton('view', 'عرض التفاصيل', '◉'),

            createActionButton('edit', 'تعديل', '✎'),

            toggleButton

        );

        actionsCell.appendChild(actionsContainer);


        // استبدال محتويات الصف
        row.replaceChildren(

            nameCell,

            employeeCell,

            departmentCell,

            emailCell,

            phoneCell,

            batchesCell,

            statusCell,

            actionsCell

        );

    }


    // فتح نافذة إضافة وتعديل المنسق
    function openCoordinatorModal(row = null) {

        editingRow = row;

        form.reset();

        if (row) {

            document.getElementById('coordinator-modal-title').textContent =
                'تعديل بيانات المنسق';

            fields.id.value = row.dataset.coordinatorId;

            fields.name.value = row.dataset.name;

            fields.employeeNumber.value = row.dataset.employeeNumber;

            fields.email.value = row.dataset.email;

            fields.phone.value = row.dataset.phone;

            fields.department.value = row.dataset.department;

            fields.status.value = row.dataset.status;

            fields.notes.value = row.dataset.notes || '';

        } else {

            document.getElementById('coordinator-modal-title').textContent =
                'إضافة منسق جديد';

            fields.id.value = '';

            fields.status.value = 'active';

        }

        modal.hidden = false;

        updateBodyScroll();

    }


    // إغلاق نافذة الإضافة والتعديل
    function closeCoordinatorModal() {

        modal.hidden = true;

        form.reset();

        editingRow = null;

        updateBodyScroll();

    }


    // فتح نافذة تفاصيل المنسق
    function openCoordinatorDetails(row) {

        document.getElementById('detail-coordinator-name').textContent =
            row.dataset.name;

        document.getElementById('detail-coordinator-number').textContent =
            row.dataset.employeeNumber;

        document.getElementById('detail-coordinator-department').textContent =
            row.dataset.department;

        document.getElementById('detail-coordinator-email').textContent =
            row.dataset.email;

        document.getElementById('detail-coordinator-phone').textContent =
            row.dataset.phone;

        document.getElementById('detail-coordinator-status').textContent =
            getStatusLabel(row.dataset.status);


        // عرض الدفعات المرتبطة
        const batchesContainer = document.getElementById(
            'detail-coordinator-batches'
        );

        batchesContainer.replaceChildren();

        const batches = getBatchesList(row.dataset.batches);

        if (batches.length === 0) {

            batchesContainer.textContent = 'لا توجد دفعات مرتبطة حالياً.';

        } else {

            batches.forEach(batch => {

                const tag = document.createElement('span');

                tag.className = 'coordinator-batch-tag';

                tag.textContent = batch;

                batchesContainer.appendChild(tag);

            });

        }


        // الملاحظات
        document.getElementById('detail-coordinator-notes').textContent =
            row.dataset.notes || 'لا توجد ملاحظات إضافية.';


        detailsModal.hidden = false;

        updateBodyScroll();

    }


    // إغلاق نافذة التفاصيل
    function closeCoordinatorDetails() {

        detailsModal.hidden = true;

        updateBodyScroll();

    }


    // تحديث الإحصائيات
    function updateCoordinatorStatistics() {

        const rows = Array.from(tbody.querySelectorAll('tr'));

        let active = 0;

        let inactive = 0;

        const departments = new Set();


        rows.forEach(row => {

            if (row.dataset.status === 'active') {

                active++;

            } else {

                inactive++;

            }

            if (row.dataset.department) {

                departments.add(row.dataset.department);

            }

        });


        document.getElementById('coordinators-total').textContent =
            rows.length;

        document.getElementById('coordinators-active').textContent =
            active;

        document.getElementById('coordinators-inactive').textContent =
            inactive;

        document.getElementById('coordinators-departments').textContent =
            departments.size;

    }


    // البحث والتصفية
    function filterCoordinators() {

        const query = searchInput.value.trim().toLowerCase();

        const department = departmentFilter.value;

        const status = statusFilter.value;

        let visibleCount = 0;


        tbody.querySelectorAll('tr').forEach(row => {

            const searchableText = [

                row.dataset.name,

                row.dataset.employeeNumber,

                row.dataset.department,

                row.dataset.email,

                row.dataset.phone

            ].join(' ').toLowerCase();


            const matchesSearch = searchableText.includes(query);

            const matchesDepartment =
                !department ||
                row.dataset.department === department;

            const matchesStatus =
                !status ||
                row.dataset.status === status;


            const show =
                matchesSearch &&
                matchesDepartment &&
                matchesStatus;


            row.hidden = !show;

            if (show) visibleCount++;

        });


        emptyMessage.hidden = visibleCount !== 0;

        resultsLabel.textContent =
            'عرض ' + visibleCount + ' من أصل ' +
            tbody.querySelectorAll('tr').length + ' منسقين';

    }


    // زر إضافة منسق جديد
    document.getElementById('open-coordinator-modal')
        .addEventListener('click', function () {

            openCoordinatorModal();

        });


    // إغلاق نافذة الإضافة
    modal.querySelectorAll('[data-close-coordinator-modal]')
        .forEach(button => {

            button.addEventListener('click', closeCoordinatorModal);

        });


    // حفظ بيانات المنسق
    form.addEventListener('submit', function (event) {

        event.preventDefault();

        const wasEditing = Boolean(editingRow);


        const data = {

            id: editingRow
                ? editingRow.dataset.coordinatorId
                : String(Date.now()),

            name: fields.name.value.trim(),

            employeeNumber: fields.employeeNumber.value.trim(),

            email: fields.email.value.trim(),

            phone: fields.phone.value.trim(),

            department: fields.department.value,

            status: fields.status.value,

            batches: editingRow &&
                editingRow.dataset.department === fields.department.value
                ? editingRow.dataset.batches || ''
                : '',

            notes: fields.notes.value.trim()

        };


        // التحقق من البيانات
        if (

            !data.name ||

            !data.employeeNumber ||

            !data.email ||

            !data.phone ||

            !data.department

        ) {

            alert('يرجى استكمال جميع البيانات المطلوبة.');

            return;

        }


        // منع تكرار الرقم الوظيفي
        const duplicateNumber = Array.from(

            tbody.querySelectorAll('tr')

        ).some(row => {

            return row !== editingRow &&

                row.dataset.employeeNumber.toLowerCase() ===
                data.employeeNumber.toLowerCase();

        });


        if (duplicateNumber) {

            alert('هذا الرقم الوظيفي مستخدم مسبقاً.');

            return;

        }


        // منع تكرار البريد الإلكتروني
        const duplicateEmail = Array.from(

            tbody.querySelectorAll('tr')

        ).some(row => {

            return row !== editingRow &&

                row.dataset.email.toLowerCase() ===
                data.email.toLowerCase();

        });


        if (duplicateEmail) {

            alert('هذا البريد الإلكتروني مسجل مسبقاً.');

            return;

        }


        // إضافة أو تعديل
        if (editingRow) {

            updateCoordinatorRow(editingRow, data);

        } else {

            const newRow = createCoordinatorRow(data);

            tbody.appendChild(newRow);

        }


        // إغلاق النافذة وتحديث الصفحة
        closeCoordinatorModal();

        updateCoordinatorStatistics();

        filterCoordinators();


        alert(

            wasEditing

                ? 'تم تحديث بيانات المنسق بنجاح.'

                : 'تمت إضافة المنسق بنجاح.'

        );

    });


    // إجراءات الجدول
    tbody.addEventListener('click', function (event) {

        const button = event.target.closest('[data-action]');

        if (!button) return;

        const row = button.closest('tr');

        if (!row) return;


        const action = button.dataset.action;


        // عرض التفاصيل
        if (action === 'view') {

            openCoordinatorDetails(row);

        }


        // تعديل البيانات
        if (action === 'edit') {

            openCoordinatorModal(row);

        }


        // تفعيل وإيقاف الحساب
        if (action === 'toggle') {

            const isActive = row.dataset.status === 'active';

            const newStatus = isActive ? 'inactive' : 'active';

            const actionText = isActive ? 'إيقاف' : 'تفعيل';

            const confirmed = confirm(

                'هل أنت متأكد من ' + actionText +
                ' حساب المنسق ' + row.dataset.name + '؟'

            );


            if (!confirmed) return;


            const data = {

                id: row.dataset.coordinatorId,

                name: row.dataset.name,

                employeeNumber: row.dataset.employeeNumber,

                email: row.dataset.email,

                phone: row.dataset.phone,

                department: row.dataset.department,

                batches: row.dataset.batches,

                status: newStatus,

                notes: row.dataset.notes

            };


            updateCoordinatorRow(row, data);

            updateCoordinatorStatistics();

            filterCoordinators();


            alert(

                newStatus === 'active'

                    ? 'تم تفعيل حساب المنسق بنجاح.'

                    : 'تم إيقاف حساب المنسق بنجاح.'

            );

        }

    });


    // إغلاق نافذة التفاصيل
    detailsModal.querySelectorAll('[data-close-coordinator-details]')
        .forEach(button => {

            button.addEventListener('click', closeCoordinatorDetails);

        });


    // تشغيل البحث
    searchInput.addEventListener('input', filterCoordinators);


    // تصفية الأقسام
    departmentFilter.addEventListener('change', filterCoordinators);


    // تصفية الحالات
    statusFilter.addEventListener('change', filterCoordinators);


    // إغلاق النوافذ بزر Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            if (!modal.hidden) {

                closeCoordinatorModal();

            }

            if (!detailsModal.hidden) {

                closeCoordinatorDetails();

            }

        }

    });


    // تشغيل الإحصائيات عند فتح الصفحة
    updateCoordinatorStatistics();

    filterCoordinators();

});

/* ==========================================
   COORDINATOR - STUDENTS MANAGEMENT
   Frontend UI
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById('coordinator-students-page');

    if (!page) return;

    const $ = id => document.getElementById(id);

    const modal = $('student-modal');
    const importModal = $('student-import-modal');
    const form = $('student-form');
    const importForm = $('student-import-form');


    // فتح نموذج إضافة طالب

    $('open-student-modal').addEventListener('click', function () {

        form.reset();

        $('student-id').value = '';

        $('student-modal-title').textContent = 'إضافة طالب جديد';

        modal.hidden = false;

    });


    // إغلاق نموذج الطالب

    document.querySelectorAll('[data-close-student-modal]')
        .forEach(button => {

            button.addEventListener('click', function () {

                modal.hidden = true;

            });

        });


    // فتح نافذة استيراد ملف

    $('open-student-import').addEventListener('click', function () {

        importForm.reset();

        $('student-import-summary').hidden = true;

        $('student-selected-file').textContent =
            'لم يتم اختيار ملف بعد';

        importModal.hidden = false;

    });


    // إغلاق نافذة الاستيراد

    document.querySelectorAll('[data-close-student-import]')
        .forEach(button => {

            button.addEventListener('click', function () {

                importModal.hidden = true;

            });

        });


    // عرض اسم الملف المختار

    $('student-import-file').addEventListener('change', function () {

        const file = this.files[0];

        $('student-selected-file').textContent = file

            ? file.name

            : 'لم يتم اختيار ملف بعد';

        $('student-import-summary').hidden = true;

    });


    // معاينة زر حفظ الطالب

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        alert('معاينة النموذج ناجحة. سيتم تفعيل الحفظ عند ربط قاعدة البيانات.');

        modal.hidden = true;

    });


    // معاينة زر استيراد الملف

    importForm.addEventListener('submit', function (event) {

        event.preventDefault();

        const file = $('student-import-file').files[0];

        const summary = $('student-import-summary');

        summary.hidden = false;

        summary.textContent = file

            ? 'تم اختيار الملف: ' + file.name +
              ' — الاستيراد الفعلي سيتم لاحقاً.'

            : 'يرجى اختيار ملف الطلاب أولاً.';

    });


    // معاينة زر التصدير

    $('export-students-btn').addEventListener('click', function () {

        alert('سيتم تفعيل تصدير بيانات الطلاب في مرحلة الربط البرمجي.');

    });


    // معاينة زر تحميل نموذج Excel

    $('download-students-template').addEventListener('click', function () {

        alert('سيتم تجهيز نموذج Excel في مرحلة الربط البرمجي.');

    });


    // أزرار تعديل وتفعيل وإيقاف الطالب

    $('students-table-body').addEventListener('click', function (event) {

        const button = event.target.closest('[data-action]');

        if (!button) return;

        const row = button.closest('tr');

        if (!row) return;


        // تعديل بيانات الطالب

        if (button.dataset.action === 'edit') {

            $('student-modal-title').textContent = 'تعديل بيانات الطالب';

            $('student-id').value = row.dataset.studentId;

            $('student-full-name').value = row.dataset.studentName;

            $('student-university-id').value = row.dataset.studentNumber;

            $('student-email').value = row.dataset.studentEmail;

            $('student-phone').value = row.dataset.studentPhone;

            $('student-department').value = row.dataset.studentDepartment;

            $('student-batch').value = row.dataset.studentBatch;

            $('student-academic-year').value = row.dataset.studentYear;

            $('student-status').value = row.dataset.studentStatus;

            modal.hidden = false;

        }


        // معاينة التفعيل والإيقاف

        if (button.dataset.action === 'toggle') {

            alert('سيتم ربط حالة حساب الطالب بقاعدة البيانات لاحقاً.');

        }

    });


    // البحث والتصفية

    function filterStudents() {

        const query = $('student-search').value.trim().toLowerCase();

        const department = $('student-department-filter').value;

        const batch = $('student-batch-filter').value;

        const status = $('student-status-filter').value;

        const rows = $('students-table-body').querySelectorAll('tr');

        let visible = 0;


        rows.forEach(row => {

            const matchesSearch =
                row.textContent.toLowerCase().includes(query);

            const matchesDepartment =
                !department || row.dataset.studentDepartment === department;

            const matchesBatch =
                !batch || row.dataset.studentBatch === batch;

            const matchesStatus =
                !status || row.dataset.studentStatus === status;


            const show = matchesSearch &&
                matchesDepartment &&
                matchesBatch &&
                matchesStatus;

            row.hidden = !show;

            if (show) visible++;

        });


        $('students-empty').hidden = visible !== 0;

        $('students-results').textContent =
            `عرض ${visible} من أصل ${rows.length} طلاب`;

    }


    $('student-search').addEventListener('input', filterStudents);

    $('student-department-filter').addEventListener('change', filterStudents);

    $('student-batch-filter').addEventListener('change', filterStudents);

    $('student-status-filter').addEventListener('change', filterStudents);


    // إغلاق النوافذ عند الضغط خارجها

    modal.addEventListener('click', function (event) {

        if (event.target === modal) modal.hidden = true;

    });

    importModal.addEventListener('click', function (event) {

        if (event.target === importModal) importModal.hidden = true;

    });


    // إغلاق النوافذ باستخدام Escape

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            modal.hidden = true;

            importModal.hidden = true;

        }

    });

});
