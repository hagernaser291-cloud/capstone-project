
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

    initPasswordValidation();

    initDemoForms();

});

/* ==========================================
   إدارة الفريق - Backend
========================================== */

document.addEventListener('DOMContentLoaded', function () {
    const page = document.getElementById('student-team-backend');
    const details = document.getElementById('student-team-details-backend');

    function showPanel(panel) {
        if (!panel) return;
        panel.hidden = false;
        panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    if (page) {
        const panels = page.querySelectorAll('.team-form-panel');

        page.querySelectorAll('[data-team-panel]').forEach(button => {
            button.addEventListener('click', () => {
                const target = page.querySelector(
                    button.dataset.teamPanel === 'create'
                        ? '#team-create-panel' : '#team-join-panel'
                );
                panels.forEach(panel => { panel.hidden = panel !== target; });
                showPanel(target);
            });
        });

        page.querySelectorAll('[data-close-panel]').forEach(button => {
            button.addEventListener('click', () => {
                const panel = button.closest('.team-form-panel');
                if (panel) panel.hidden = true;
            });
        });
    }

    if (details) {
        const panel = details.querySelector('#team-edit-panel');
        details.querySelector('#open-team-edit-panel')
            ?.addEventListener('click', () => showPanel(panel));

        ['#close-team-edit-panel', '#cancel-team-edit'].forEach(selector => {
            details.querySelector(selector)?.addEventListener('click', () => {
                if (panel) panel.hidden = true;
            });
        });
    }

    const root = page || details;
    if (!root) return;

    root.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', event => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    // التحقق النهائي والحفظ من مسؤولية Laravel.
    // لا نمنع إرسال نماذج الفريق الفعلية.
});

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
   صفحة اختيار المشرف الأكاديمي - Backend
========================================== */

document.addEventListener('DOMContentLoaded', () => {
    const page = document.getElementById('student-supervisors-backend');
    if (!page) return;

    const search = page.querySelector('#backend-supervisor-search');
    const cards = [...page.querySelectorAll('[data-backend-supervisor-card]')];
    const buttons = [...page.querySelectorAll('[data-backend-select-supervisor]')];
    const noResults = page.querySelector('#backend-supervisor-no-results');
    const confirmCard = page.querySelector('#backend-supervisor-confirm-card');
    const form = page.querySelector('#backend-supervision-request-form');
    const selectedId = page.querySelector('#backend-selected-supervisor-id');
    const selectedName = page.querySelector('#backend-selected-supervisor-name');
    const selectedSpecialty = page.querySelector('#backend-selected-supervisor-specialty');
    const cancel = page.querySelector('#backend-cancel-supervisor-selection');

    search?.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const matches = (card.dataset.search || '').toLowerCase().includes(query);
            card.hidden = !matches;
            if (matches) visible++;
        });
        if (noResults) noResults.hidden = cards.length === 0 || visible > 0;
    });

    if (!confirmCard || !form || !selectedId || !selectedName || !selectedSpecialty) return;

    function clearSelection() {
        selectedId.value = '';
        selectedName.textContent = '';
        selectedSpecialty.textContent = '';
        confirmCard.hidden = true;
        cards.forEach(card => card.classList.remove('is-selected'));
        buttons.forEach(button => button.setAttribute('aria-pressed', 'false'));
    }

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            if (button.disabled) return;
            clearSelection();
            selectedId.value = button.dataset.id;
            selectedName.textContent = button.dataset.name;
            selectedSpecialty.textContent = button.dataset.specialty;
            button.closest('.supervisor-card')?.classList.add('is-selected');
            button.setAttribute('aria-pressed', 'true');
            confirmCard.hidden = false;
            confirmCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    cancel?.addEventListener('click', clearSelection);

    form.addEventListener('submit', event => {
        if (!buttons.some(button => button.dataset.id === selectedId.value)) {
            event.preventDefault();
            window.alert('يرجى اختيار المشرف الأكاديمي أولاً.');
            return;
        }
        // إرسال POST الحقيقي إلى Laravel؛ لا نحاكي حالة الطلب.
    });
});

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
   مراحل المشروع والأنشطة - Backend
========================================== */

document.addEventListener('DOMContentLoaded', () => {

    const page = document.getElementById(
        'student-stages-backend'
    );

    if (!page) return;


    // تأكيد العمليات قبل إرسالها إلى Laravel

    page.querySelectorAll('form[data-confirm]')
        .forEach(form => {

            form.addEventListener('submit', event => {

                const message = form.dataset.confirm;

                if (!window.confirm(message)) {
                    event.preventDefault();
                }

            });

        });


    // فتح نموذج نشاط واحد في كل مرة

    const panels = page.querySelectorAll('details');

    panels.forEach(panel => {

        panel.addEventListener('toggle', () => {

            if (!panel.open) return;

            panels.forEach(otherPanel => {

                if (otherPanel !== panel) {
                    otherPanel.open = false;
                }

            });

        });

    });


    // حالات الأنشطة ونسب الإنجاز
    // يتم حسابها وحفظها بواسطة Laravel.
    // لا توجد محاكاة للبيانات في JavaScript.

});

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
   صفحة الإشعارات Notifications Page — Backend
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector(
        '#notifications-page[data-backend="true"]'
    );

    if (!page) return;


    // عناصر الصفحة

    const list = page.querySelector('#notify-list');

    const searchInput = page.querySelector('#notify-search');

    const emptyState = page.querySelector('#notify-empty');

    const emptyTitle = page.querySelector('#notify-empty-title');

    const emptyDescription = page.querySelector(
        '#notify-empty-description'
    );

    const filterButtons = page.querySelectorAll('[data-filter]');

    const footerCount = page.querySelector('#notify-footer-count');


    if (
        !list ||
        !searchInput ||
        !emptyState ||
        !emptyTitle ||
        !emptyDescription ||
        !footerCount
    ) return;


    let activeFilter = 'all';


    // الحصول على الإشعارات الفعلية

    function getNotifications() {

        return [
            ...list.querySelectorAll('[data-notify-card]')
        ];
    }


    // البحث والتصفية

    function renderNotifications() {

        const notifications = getNotifications();

        const query = searchInput.value
            .trim()
            .toLowerCase();

        let visibleCount = 0;


        notifications.forEach(card => {

            const content = card.textContent.toLowerCase();

            const type = card.dataset.type;

            const unread = card.dataset.read === 'false';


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


        // عرض الحالة الفارغة

        emptyState.hidden = visibleCount > 0;


        if (notifications.length === 0) {

            emptyTitle.textContent = 'لا توجد إشعارات';

            emptyDescription.textContent =
                'ستظهر هنا الإشعارات والتحديثات الجديدة المتعلقة بمشروعك.';

        } else if (visibleCount === 0) {

            emptyTitle.textContent = 'لا توجد نتائج مطابقة';

            emptyDescription.textContent =
                'جرب تغيير كلمة البحث أو اختيار تصنيف آخر.';

        }


        // تحديث عدد الإشعارات المعروضة

        footerCount.textContent =
            `عرض ${visibleCount} من أصل ${notifications.length} إشعار`;

    }


    // البحث المباشر

    searchInput.addEventListener(
        'input',
        renderNotifications
    );


    // أزرار التصفية

    filterButtons.forEach(button => {

        button.addEventListener('click', function () {

            activeFilter = button.dataset.filter;

            filterButtons.forEach(item => {

                const isActive = item === button;

                item.classList.toggle('active', isActive);

                item.setAttribute(
                    'aria-pressed',
                    String(isActive)
                );

            });

            renderNotifications();

        });

    });


    // تأكيد حذف الإشعارات

    page.querySelectorAll('form[data-confirm]')
        .forEach(form => {

            form.addEventListener('submit', function (event) {

                const message = form.dataset.confirm;

                if (!window.confirm(message)) {

                    event.preventDefault();

                }

            });

        });


    // العرض الأولي

    renderNotifications();

});

// ==========================================
// CAPSTONE - STUDENT PROFILE
// وظائف صفحة الملف الشخصي
// ==========================================

/* ==========================================
   الملف الشخصي للطالب - Backend
========================================== */

document.addEventListener('DOMContentLoaded', () => {

    const page = document.getElementById(
        'student-profile-backend'
    );

    if (!page) return;


    // تأكيد عملية تغيير كلمة المرور

    page.querySelectorAll('form[data-confirm]')
        .forEach(form => {

            form.addEventListener('submit', event => {

                if (!window.confirm(form.dataset.confirm)) {

                    event.preventDefault();

                }

            });

        });


    // التحقق من تطابق كلمتي المرور

    const password = page.querySelector(
        '#profile-new-password'
    );

    const confirmation = page.querySelector(
        '#profile-confirm-password'
    );

    if (password && confirmation) {

        const validatePasswords = () => {

            confirmation.setCustomValidity(

                password.value !== confirmation.value

                    ? 'كلمتا المرور غير متطابقتين.'

                    : ''

            );

        };

        password.addEventListener(
            'input',
            validatePasswords
        );

        confirmation.addEventListener(
            'input',
            validatePasswords
        );

    }

});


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
   Backend Integration - Laravel & PostgreSQL
===================================================== */

(() => {

    const page = document.getElementById('academic-years-page');

    if (!page || page.dataset.backend !== 'true') return;


    // ==========================================
    // 1. العناصر الرئيسية
    // ==========================================

    const tableBody = page.querySelector('#ay-table-body');
    const modal = page.querySelector('#ay-modal');
    const form = page.querySelector('#ay-form');

    const addButton = page.querySelector('#ay-add-button');
    const closeButton = page.querySelector('#ay-close');
    const cancelButton = page.querySelector('#ay-cancel');

    const searchInput = page.querySelector('#ay-search');
    const filterInput = page.querySelector('#ay-filter');

    const emptyState = page.querySelector('#ay-empty');
    const results = page.querySelector('#ay-results');

    const formFeedback = page.querySelector('#ay-form-feedback');

    const modalTitle = page.querySelector('#ay-modal-title');
    const saveButton = page.querySelector('#ay-save-button');
    const infoText = page.querySelector('#ay-info-text');


    // ==========================================
    // 2. حقول النموذج
    // ==========================================

    const editId = page.querySelector('#ay-edit-id');
    const methodInput = page.querySelector('#ay-method');
    const activeInput = page.querySelector('#ay-is-active');

    const nameInput = page.querySelector('#ay-name');
    const startInput = page.querySelector('#ay-start');
    const endInput = page.querySelector('#ay-end');

    const storeUrl = form.dataset.storeUrl;

    const rows = Array.from(
        tableBody.querySelectorAll('[data-year-row]')
    );


    // ==========================================
    // 3. إخفاء رسائل النموذج
    // ==========================================

    function clearFormFeedback() {

        formFeedback.textContent = '';
        formFeedback.hidden = true;

    }


    function showFormError(message) {

        formFeedback.textContent = message;
        formFeedback.hidden = false;

    }


    // ==========================================
    // 4. البحث والتصفية
    // ==========================================

    function filterYears() {

        const query = searchInput.value
            .trim()
            .toLowerCase();

        const filter = filterInput.value;

        let visibleCount = 0;


        rows.forEach(row => {

            const searchableText = [

                row.dataset.name,
                row.dataset.start,
                row.dataset.end

            ].join(' ').toLowerCase();


            const matchesSearch =
                searchableText.includes(query);


            const matchesStatus =
                filter === 'all' ||
                row.dataset.status === filter;


            const visible =
                matchesSearch && matchesStatus;


            row.hidden = !visible;


            if (visible) {
                visibleCount++;
            }

        });


        emptyState.hidden = visibleCount !== 0;

        const emptyMessage = emptyState.querySelector('p');

        if (emptyMessage) {

            emptyMessage.textContent = rows.length === 0
                ? 'لم تتم إضافة أي أعوام دراسية حتى الآن.'
                : 'لم يتم العثور على أعوام مطابقة للبحث.';

        }


        results.textContent =
            `عرض ${visibleCount} من ${rows.length} أعوام دراسية`;

    }


    searchInput.addEventListener('input', filterYears);

    filterInput.addEventListener('change', filterYears);


    // ==========================================
    // 5. تجهيز نموذج الإضافة
    // ==========================================

    function prepareAddForm() {

        form.reset();

        clearFormFeedback();


        form.action = storeUrl;

        methodInput.disabled = true;

        editId.value = '';

        activeInput.value = '0';


        nameInput.value = '';
        startInput.value = '';
        endInput.value = '';


        modalTitle.textContent =
            'إضافة عام دراسي جديد';


        saveButton.textContent =
            'حفظ البيانات';


        infoText.textContent =
            'عند إضافة عام دراسي جديد، سيكون غير نشط حتى تقوم بتفعيله من قائمة الأعوام.';

    }


    // ==========================================
    // 6. تجهيز نموذج التعديل
    // ==========================================

    function prepareEditForm(row) {

        clearFormFeedback();


        form.action = row.dataset.updateUrl;

        methodInput.value = 'PUT';

        methodInput.disabled = false;


        editId.value = row.dataset.id;


        nameInput.value = row.dataset.name;

        startInput.value = row.dataset.start;

        endInput.value = row.dataset.end;


        activeInput.value =
            row.dataset.status === 'active' ? '1' : '0';


        modalTitle.textContent =
            'تعديل العام الدراسي';


        saveButton.textContent =
            'حفظ التعديلات';


        infoText.textContent =
            'سيتم تعديل بيانات العام الدراسي مع المحافظة على حالة تفعيله الحالية.';

    }


    // ==========================================
    // 7. فتح وإغلاق النافذة
    // ==========================================

    function openModal() {

        modal.hidden = false;

        nameInput.focus();

    }


    function closeModal() {

        modal.hidden = true;

        clearFormFeedback();

    }


    addButton.addEventListener('click', () => {

        prepareAddForm();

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
    // 8. فتح نموذج تعديل العام الدراسي
    // ==========================================

    tableBody.addEventListener('click', event => {

        const button = event.target.closest(
            '[data-action="edit"]'
        );

        if (!button) return;


        const row = button.closest('[data-year-row]');

        if (!row) return;


        prepareEditForm(row);

        openModal();

    });


    // ==========================================
    // 9. التحقق قبل إرسال النموذج إلى Laravel
    // ==========================================

    form.addEventListener('submit', event => {

        clearFormFeedback();


        nameInput.value = nameInput.value.trim();


        if (!form.reportValidity()) {

            event.preventDefault();

            return;

        }


        const name = nameInput.value;

        const start = startInput.value;

        const end = endInput.value;


        if (!name || !start || !end) {

            event.preventDefault();

            showFormError(
                'يرجى تعبئة جميع الحقول المطلوبة.'
            );

            return;

        }


        if (start >= end) {

            event.preventDefault();

            showFormError(
                'يجب أن يكون تاريخ النهاية بعد تاريخ البداية.'
            );

            return;

        }


        // إذا كانت البيانات صحيحة، يُرسل النموذج
        // مباشرة إلى Laravel دون منع الإرسال.

    });


    // ==========================================
    // 10. تأكيد تفعيل العام الدراسي
    // ==========================================

    page.querySelectorAll('[data-activate-year]')
        .forEach(activateForm => {

            activateForm.addEventListener('submit', event => {

                const row = activateForm.closest(
                    '[data-year-row]'
                );

                if (!row) {

                    event.preventDefault();

                    return;

                }


                const confirmed = window.confirm(

                    `هل تريد تفعيل العام الدراسي ${row.dataset.name}؟\n\n` +

                    'سيتم إلغاء تفعيل العام الدراسي السابق تلقائياً.'

                );


                if (!confirmed) {

                    event.preventDefault();

                }

            });

        });


    // ==========================================
    // 11. تأكيد حذف العام الدراسي
    // ==========================================

    page.querySelectorAll('[data-delete-year]')
        .forEach(deleteForm => {

            deleteForm.addEventListener('submit', event => {

                const row = deleteForm.closest(
                    '[data-year-row]'
                );

                if (!row) {

                    event.preventDefault();

                    return;

                }


                if (row.dataset.status === 'active') {

                    event.preventDefault();

                    window.alert(
                        'لا يمكن حذف العام الدراسي النشط.'
                    );

                    return;

                }


                const confirmed = window.confirm(

                    `هل أنت متأكدة من حذف العام الدراسي ${row.dataset.name}؟\n\n` +

                    'لا يمكن التراجع عن عملية الحذف.'

                );


                if (!confirmed) {

                    event.preventDefault();

                }

            });

        });


    // ==========================================
    // 12. استعادة البيانات عند وجود أخطاء Validation
    // ==========================================

    if (form.dataset.hasErrors === '1') {

        const oldValues = {

            id: editId.value,

            name: nameInput.value,

            start: startInput.value,

            end: endInput.value

        };


        if (oldValues.id) {

            const row = rows.find(
                item => item.dataset.id === oldValues.id
            );


            if (row) {

                prepareEditForm(row);

                nameInput.value = oldValues.name;

                startInput.value = oldValues.start;

                endInput.value = oldValues.end;

                openModal();

            }

        } else {

            prepareAddForm();

            nameInput.value = oldValues.name;

            startInput.value = oldValues.start;

            endInput.value = oldValues.end;

            openModal();

        }

    }


    // ==========================================
    // 13. تشغيل البحث والتصفية عند تحميل الصفحة
    // ==========================================

    filterYears();

})();

/* ==========================================
   ADMIN - ACADEMIC DEPARTMENTS
   Backend Integration
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById(
        'admin-departments-backend'
    );

    if (!page) return;

    const tableBody = document.getElementById(
        'departments-table-body'
    );

    const modal = document.getElementById(
        'department-modal'
    );

    const form = document.getElementById(
        'department-form'
    );

    const modalTitle = document.getElementById(
        'department-modal-title'
    );

    const departmentId = document.getElementById(
        'department-id'
    );

    const methodInput = document.getElementById(
        'department-method'
    );

    const nameInput = document.getElementById(
        'department-name'
    );

    const descriptionInput = document.getElementById(
        'department-description'
    );

    const searchInput = document.getElementById(
        'department-search'
    );

    const coordinatorFilter = document.getElementById(
        'department-coordinator-filter'
    );

    const emptyState = document.getElementById(
        'departments-empty'
    );

    const storeUrl = form.dataset.storeUrl;


    /* ======================================
       فتح نافذة إضافة قسم
    ====================================== */

    function openAddModal() {

        form.reset();

        departmentId.value = '';

        nameInput.value = '';

        descriptionInput.value = '';

        form.action = storeUrl;

        methodInput.disabled = true;

        modalTitle.textContent = 'إضافة قسم جديد';

        modal.hidden = false;

        nameInput.focus();

    }


    /* ======================================
       فتح نافذة تعديل القسم
    ====================================== */

    function openEditModal(button) {

        form.reset();

        departmentId.value =
            button.dataset.editDepartment;

        nameInput.value =
            button.dataset.name;

        descriptionInput.value =
            button.dataset.description;

        form.action =
            button.dataset.url;

        methodInput.disabled = false;

        methodInput.value = 'PUT';

        modalTitle.textContent = 'تعديل بيانات القسم';

        modal.hidden = false;

        nameInput.focus();

    }


    /* ======================================
       إغلاق النافذة
    ====================================== */

    function closeModal() {

        modal.hidden = true;

    }


    /* زر إضافة قسم */

    document.getElementById('open-department-modal')
        .addEventListener('click', openAddModal);


    /* أزرار الإغلاق والإلغاء */

    page.querySelectorAll('[data-close-department-modal]')
        .forEach(button => {

            button.addEventListener('click', closeModal);

        });


    /* الإغلاق باستخدام Escape */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && !modal.hidden) {

            closeModal();

        }

    });


    /* ======================================
       تعديل بيانات القسم
    ====================================== */

    tableBody.addEventListener('click', function (event) {

        const editButton = event.target.closest(
            '[data-edit-department]'
        );

        if (editButton) {

            openEditModal(editButton);

        }

    });


    /* ======================================
       تأكيد حذف القسم
    ====================================== */

    page.querySelectorAll('[data-delete-department-form]')
        .forEach(deleteForm => {

            deleteForm.addEventListener(
                'submit',
                function (event) {

                    const row = deleteForm.closest('tr');

                    const departmentName =
                        row.dataset.name;

                    const confirmed = confirm(
                        `هل أنت متأكد من حذف قسم "${departmentName}"؟`
                    );

                    if (!confirmed) {

                        event.preventDefault();

                    }

                }
            );

        });


    /* ======================================
       البحث والتصفية
    ====================================== */

    function filterDepartments() {

        const query =
            searchInput.value.trim().toLowerCase();

        const selectedFilter =
            coordinatorFilter.value;

        const rows = tableBody.querySelectorAll(
            '[data-department-id]'
        );

        let visibleCount = 0;

        rows.forEach(row => {

            const name =
                row.dataset.name.toLowerCase();

            const id =
                row.dataset.departmentId;

            const coordinator =
                row.dataset.coordinator;

            const matchesSearch =
                name.includes(query) ||
                id.includes(query);

            const matchesFilter =
                selectedFilter === 'all' ||
                coordinator === selectedFilter;

            const visible =
                matchesSearch && matchesFilter;

            row.hidden = !visible;

            if (visible) {

                visibleCount++;

            }

        });

        emptyState.hidden = visibleCount > 0;

    }


    /* تشغيل البحث */

    searchInput.addEventListener(
        'input',
        filterDepartments
    );


    /* تشغيل التصفية */

    coordinatorFilter.addEventListener(
        'change',
        filterDepartments
    );


    /* ======================================
       استعادة النموذج عند حدوث خطأ في التحقق
    ====================================== */

    const oldName = nameInput.value;

    const oldDescription = descriptionInput.value;

    const oldId = departmentId.value;

    if (oldName || oldDescription || oldId) {

        if (oldId) {

            const editButton = Array.from(
                page.querySelectorAll('[data-edit-department]')
            ).find(button =>
                button.dataset.editDepartment === oldId
            );

            if (editButton) {

                openEditModal(editButton);

                nameInput.value = oldName;

                descriptionInput.value = oldDescription;

            }

        } else {

            openAddModal();

            nameInput.value = oldName;

            descriptionInput.value = oldDescription;

        }

    }


    /* التشغيل الأولي */

    filterDepartments();

});

/* =====================================================
   CAPSTONE - BATCHES MANAGEMENT - BACKEND
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById('admin-batches-backend');

    if (!page) return;


    /* ======================================
       العناصر الرئيسية
    ====================================== */

    const modal = document.getElementById('batch-modal');

    const detailsModal = document.getElementById('batch-details-modal');

    const form = document.getElementById('batch-form');

    const tbody = document.getElementById('batches-table-body');

    const modalTitle = document.getElementById('batch-modal-title');

    const saveButton = document.getElementById('batch-save-button');

    const formMethod = document.getElementById('batch-form-method');

    const searchInput = document.getElementById('batch-search');

    const departmentFilter = document.getElementById('batch-department-filter');

    const statusFilter = document.getElementById('batch-status-filter');

    const emptyMessage = document.getElementById('batches-empty');

    const resultsLabel = document.getElementById('batches-results');


    /* ======================================
       حقول النموذج
    ====================================== */

    const fields = {

        id: document.getElementById('batch-id'),

        name: document.getElementById('batch-name'),

        department: document.getElementById('batch-department'),

        academicYear: document.getElementById('batch-academic-year')

    };


    /* ======================================
       فتح نافذة إضافة دفعة
    ====================================== */

    function openAddModal() {

        form.reset();

        form.action = form.dataset.storeUrl;

        formMethod.disabled = true;

        fields.id.value = '';

        fields.name.value = '';

        fields.department.value = '';

        fields.academicYear.value = '';

        modalTitle.textContent = 'إضافة دفعة جديدة';

        saveButton.textContent = 'حفظ الدفعة';

        modal.hidden = false;

        document.body.style.overflow = 'hidden';

        fields.name.focus();

    }


    /* ======================================
       فتح نافذة تعديل الدفعة
    ====================================== */

    function openEditModal(row) {

        form.reset();

        form.action = row.dataset.updateUrl;

        formMethod.disabled = false;

        fields.id.value = row.dataset.batchId || '';

        fields.name.value = row.dataset.name || '';

        fields.department.value = row.dataset.departmentId || '';

        fields.academicYear.value = row.dataset.academicYearId || '';

        modalTitle.textContent = 'تعديل بيانات الدفعة';

        saveButton.textContent = 'حفظ التعديلات';

        modal.hidden = false;

        document.body.style.overflow = 'hidden';

        fields.name.focus();

    }


    /* ======================================
       إغلاق نافذة الإضافة والتعديل
    ====================================== */

    function closeBatchModal() {

        modal.hidden = true;

        document.body.style.overflow = '';

    }


    /* ======================================
       عرض تفاصيل الدفعة
    ====================================== */

    function openDetailsModal(row) {

        document.getElementById('batch-details-name').textContent =
            row.dataset.name || 'غير محدد';

        document.getElementById('detail-batch-id').textContent =
            row.dataset.batchId || '—';

        document.getElementById('detail-batch-department').textContent =
            row.dataset.department || 'غير محدد';

        document.getElementById('detail-batch-academic-year').textContent =
            row.dataset.academicYear || 'غير محدد';

        document.getElementById('detail-batch-coordinator').textContent =
            row.dataset.coordinator || 'غير معين';

        document.getElementById('detail-batch-students').textContent =
            (row.dataset.students || '0') + ' طالباً';

        document.getElementById('detail-batch-status').textContent =
            row.dataset.status === 'active'
                ? 'نشط'
                : 'غير نشط';

        detailsModal.hidden = false;

        document.body.style.overflow = 'hidden';

    }


    /* ======================================
       إغلاق نافذة التفاصيل
    ====================================== */

    function closeDetailsModal() {

        detailsModal.hidden = true;

        document.body.style.overflow = '';

    }


    /* ======================================
       زر إضافة دفعة جديدة
    ====================================== */

    document.getElementById('open-batch-modal')
        .addEventListener('click', openAddModal);


    /* ======================================
       أزرار إغلاق النوافذ
    ====================================== */

    page.querySelectorAll('[data-close-batch-modal]')
        .forEach(function (button) {

            button.addEventListener('click', closeBatchModal);

        });


    page.querySelectorAll('[data-close-batch-details]')
        .forEach(function (button) {

            button.addEventListener('click', closeDetailsModal);

        });


    /* ======================================
       إغلاق النوافذ باستخدام Escape
    ====================================== */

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


    /* ======================================
       أزرار التعديل وعرض التفاصيل
    ====================================== */

    tbody.addEventListener('click', function (event) {

        const button = event.target.closest('[data-action]');

        if (!button) return;

        const row = button.closest('[data-batch-id]');

        if (!row) return;


        if (button.dataset.action === 'edit') {

            openEditModal(row);

        }


        if (button.dataset.action === 'view') {

            openDetailsModal(row);

        }

    });


    /* ======================================
       تأكيد حذف الدفعة
    ====================================== */

    page.querySelectorAll('[data-delete-batch]')
        .forEach(function (deleteForm) {

            deleteForm.addEventListener('submit', function (event) {

                const row = deleteForm.closest('[data-batch-id]');

                const batchName = row?.dataset.name || 'هذه الدفعة';

                const confirmed = confirm(
                    'هل أنت متأكد من حذف الدفعة "' +
                    batchName +
                    '"؟'
                );

                if (!confirmed) {

                    event.preventDefault();

                }

            });

        });


    /* ======================================
       البحث والتصفية
    ====================================== */

    function filterBatches() {

        const query = searchInput.value.trim().toLowerCase();

        const selectedDepartment = departmentFilter.value;

        const selectedStatus = statusFilter.value;

        const rows = tbody.querySelectorAll('[data-batch-id]');

        let visibleCount = 0;


        rows.forEach(function (row) {

            const name = (row.dataset.name || '').toLowerCase();

            const department = (row.dataset.department || '').toLowerCase();

            const academicYear = (row.dataset.academicYear || '').toLowerCase();

            const coordinator = (row.dataset.coordinator || '').toLowerCase();

            const id = row.dataset.batchId || '';


            const matchesSearch =

                name.includes(query) ||

                department.includes(query) ||

                academicYear.includes(query) ||

                coordinator.includes(query) ||

                id.includes(query);


            const matchesDepartment =

                selectedDepartment === '' ||

                row.dataset.departmentId === selectedDepartment;


            const matchesStatus =

                selectedStatus === '' ||

                row.dataset.status === selectedStatus;


            const visible =

                matchesSearch &&

                matchesDepartment &&

                matchesStatus;


            row.hidden = !visible;


            if (visible) {

                visibleCount++;

            }

        });


        emptyMessage.hidden = visibleCount > 0;

        resultsLabel.textContent =

            'عرض ' + visibleCount +

            ' من ' + rows.length +

            ' دفعات';

    }


    /* ======================================
       تشغيل البحث والتصفية
    ====================================== */

    searchInput.addEventListener('input', filterBatches);

    departmentFilter.addEventListener('change', filterBatches);

    statusFilter.addEventListener('change', filterBatches);


    /* ======================================
       استعادة النموذج عند حدوث خطأ
    ====================================== */

    const hasErrors = form.dataset.hasErrors === '1';

    const oldId = form.dataset.oldId || '';

    const oldName = form.dataset.oldName || '';

    const oldDepartment = form.dataset.oldDepartment || '';

    const oldAcademicYear = form.dataset.oldAcademicYear || '';


    if (hasErrors || oldId) {

        let restoreForm = false;

        if (oldId) {

            const row = Array.from(

                tbody.querySelectorAll('[data-batch-id]')

            ).find(function (item) {

                return item.dataset.batchId === oldId;

            });


            if (row) {

                openEditModal(row);

                restoreForm = true;

            }

        } else {

            openAddModal();

            restoreForm = true;

        }


        if (restoreForm) {

            fields.name.value = oldName;

            fields.department.value = oldDepartment;

            fields.academicYear.value = oldAcademicYear;

        }

    }


    /* ======================================
       التشغيل الأولي
    ====================================== */

    filterBatches();

});


/* =====================================================
   CAPSTONE - COORDINATORS MANAGEMENT
   Laravel Backend
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById(
        'admin-coordinators-backend'
    );

    if (!page) return;

    const get = id => page.querySelector('#' + id);

    /* ==========================================
       01. العناصر الرئيسية
    ========================================== */

    const modal = get('coordinator-modal');
    const detailsModal = get('coordinator-details-modal');
    const activateModal = get('coordinator-activate-modal');

    const form = get('coordinator-form');
    const formMethod = get('coordinator-form-method');
    const coordinatorId = get('coordinator-id');
    const operation = get('coordinator-operation');

    const modalTitle = get('coordinator-modal-title');
    const formHint = get('coordinator-form-hint');
    const saveButton = get('coordinator-save-button');

    const nameInput = get('coordinator-name');
    const emailInput = get('coordinator-email');
    const phoneInput = get('coordinator-phone');
    const departmentInput = get('coordinator-department');

    const passwordInput = get('coordinator-password');

    const passwordConfirmation = get(
        'coordinator-password-confirmation'
    );

    const addButton = get('open-coordinator-modal');

    const searchInput = get('coordinator-search');

    const departmentFilter = get(
        'coordinator-department-filter'
    );

    const statusFilter = get('coordinator-status-filter');

    const tableBody = get('coordinators-table-body');
    const emptyState = get('coordinators-empty');
    const results = get('coordinators-results');

    const activateForm = get('coordinator-activate-form');
    const activateId = get('activate-coordinator-id');
    const activateName = get('activate-coordinator-name');

    const activateDepartment = get(
        'activate-coordinator-department'
    );

    const rows = Array.from(
        tableBody.querySelectorAll('[data-coordinator-id]')
    );


    /* ==========================================
       02. فتح وإغلاق النوافذ
    ========================================== */

    function openModal(target) {

        target.hidden = false;
        document.body.style.overflow = 'hidden';

    }

    function closeModal(target) {

        target.hidden = true;

        if (
            modal.hidden &&
            detailsModal.hidden &&
            activateModal.hidden
        ) {
            document.body.style.overflow = '';
        }

    }

    page.querySelectorAll('[data-close-coordinator-modal]')
        .forEach(button => {

            button.addEventListener('click', () => {
                closeModal(modal);
            });

        });

    page.querySelectorAll('[data-close-coordinator-details]')
        .forEach(button => {

            button.addEventListener('click', () => {
                closeModal(detailsModal);
            });

        });

    page.querySelectorAll('[data-close-coordinator-activate]')
        .forEach(button => {

            button.addEventListener('click', () => {
                closeModal(activateModal);
            });

        });

    document.addEventListener('keydown', event => {

        if (event.key !== 'Escape') return;

        closeModal(modal);
        closeModal(detailsModal);
        closeModal(activateModal);

    });


    /* ==========================================
       03. تحديد الأقسام المتاحة
    ========================================== */

    function updateDepartmentOptions(currentId = '') {

        Array.from(departmentInput.options)
            .forEach(option => {

                if (!option.value) return;

                const assignedTo =
                    option.dataset.assignedTo || '';

                option.disabled =
                    assignedTo !== '' &&
                    assignedTo !== String(currentId);

            });

    }


    /* ==========================================
       04. إعداد حقول كلمة المرور
    ========================================== */

    function configurePassword(required) {

        passwordInput.value = '';
        passwordConfirmation.value = '';

        passwordInput.required = required;
        passwordConfirmation.required = required;

        passwordConfirmation.setCustomValidity('');

        passwordInput.placeholder = required
            ? '8 أحرف على الأقل'
            : 'اترك الحقل فارغاً للإبقاء على كلمة المرور';

        passwordConfirmation.placeholder = required
            ? 'أعد إدخال كلمة المرور'
            : 'تأكيد كلمة المرور الجديدة';

    }

    function validatePasswords() {

        const matches =
            passwordInput.value ===
            passwordConfirmation.value;

        passwordConfirmation.setCustomValidity(
            matches ? '' : 'كلمتا المرور غير متطابقتين.'
        );

    }

    passwordInput.addEventListener(
        'input',
        validatePasswords
    );

    passwordConfirmation.addEventListener(
        'input',
        validatePasswords
    );


    /* ==========================================
       05. إضافة منسق جديد
    ========================================== */

    function openCreateModal() {

        form.reset();

        form.action = form.dataset.storeUrl;

        formMethod.disabled = true;

        coordinatorId.value = '';
        operation.value = 'create';

        nameInput.value = '';
        emailInput.value = '';
        phoneInput.value = '';

        updateDepartmentOptions();

        departmentInput.disabled = false;
        departmentInput.required = true;
        departmentInput.value = '';

        configurePassword(true);

        modalTitle.textContent = 'إضافة منسق جديد';

        saveButton.textContent = 'حفظ بيانات المنسق';

        formHint.textContent =
            'يتم إنشاء الحساب بدور منسق أكاديمي وتفعيله تلقائياً عند الحفظ.';

        openModal(modal);

        nameInput.focus();

    }

    addButton.addEventListener('click', () => {

        if (!addButton.disabled) {
            openCreateModal();
        }

    });


    /* ==========================================
       06. تعديل بيانات المنسق
    ========================================== */

    function openEditModal(row) {

        const data = row.dataset;

        form.reset();

        form.action = data.updateUrl;

        formMethod.disabled = false;
        formMethod.value = 'PUT';

        coordinatorId.value = data.coordinatorId;
        operation.value = 'update';

        nameInput.value = data.name || '';
        emailInput.value = data.email || '';
        phoneInput.value = data.phone || '';

        updateDepartmentOptions(data.coordinatorId);

        departmentInput.value = data.departmentId || '';

        const isActive = data.status === 'active';

        departmentInput.required = isActive;
        departmentInput.disabled = !isActive;

        configurePassword(false);

        modalTitle.textContent = 'تعديل بيانات المنسق';

        saveButton.textContent = 'حفظ التعديلات';

        formHint.textContent = isActive
            ? 'يمكن تعديل بيانات المنسق والقسم الأكاديمي. اترك كلمة المرور فارغة إذا لم ترغب في تغييرها.'
            : 'يمكن تعديل البيانات الشخصية للحساب الموقوف. يتم تعيين القسم عند إعادة تفعيل الحساب.';

        openModal(modal);

        nameInput.focus();

    }


    /* ==========================================
       07. عرض تفاصيل المنسق
    ========================================== */

    function openDetailsModal(row) {

        const data = row.dataset;

        get('detail-coordinator-name').textContent =
            data.name || '—';

        get('detail-coordinator-number').textContent =
            '#' + data.coordinatorId;

        get('detail-coordinator-department').textContent =
            data.department || 'دون قسم';

        get('detail-coordinator-email').textContent =
            data.email || '—';

        get('detail-coordinator-phone').textContent =
            data.phone || '—';

        get('detail-coordinator-status').textContent =
            data.status === 'active' ? 'نشط' : 'موقوف';

        const batchesContainer = get(
            'detail-coordinator-batches'
        );

        batchesContainer.replaceChildren();

        let batches = [];

        try {

            batches = JSON.parse(data.batches || '[]');

            if (!Array.isArray(batches)) {
                batches = [];
            }

        } catch (error) {

            batches = [];

        }

        if (batches.length === 0) {

            const message = document.createElement('p');

            message.textContent =
                'لا توجد دفعات مرتبطة بهذا المنسق حالياً.';

            batchesContainer.appendChild(message);

        } else {

            batches.forEach(batch => {

                const item = document.createElement('div');

                item.className = 'coordinator-batch-item';

                item.textContent = batch;

                batchesContainer.appendChild(item);

            });

        }

        openModal(detailsModal);

    }


    /* ==========================================
       08. إعادة تفعيل حساب المنسق
    ========================================== */

    function openActivateModal(row) {

        const data = row.dataset;

        activateForm.reset();

        activateForm.action = data.activateUrl;

        activateId.value = data.coordinatorId;

        activateName.textContent = data.name;

        activateDepartment.value = '';

        openModal(activateModal);

        activateDepartment.focus();

    }


    /* ==========================================
       09. إجراءات جدول المنسقين
    ========================================== */

    tableBody.addEventListener('click', event => {

        const button = event.target.closest(
            'button[data-action]'
        );

        if (!button || button.disabled) return;

        const row = button.closest(
            '[data-coordinator-id]'
        );

        if (!row) return;

        switch (button.dataset.action) {

            case 'view':

                openDetailsModal(row);
                break;

            case 'edit':

                openEditModal(row);
                break;

            case 'activate':

                openActivateModal(row);
                break;

        }

    });


    /* ==========================================
       10. تأكيد تعطيل الحساب
    ========================================== */

    page.querySelectorAll('[data-deactivate-coordinator]')
        .forEach(deactivateForm => {

            deactivateForm.addEventListener(
                'submit',
                event => {

                    const confirmed = window.confirm(
                        'هل أنت متأكد من تعطيل حساب المنسق؟\n\n' +
                        'سيتم إيقاف إمكانية تسجيل دخوله وتحرير القسم الأكاديمي، مع الاحتفاظ ببيانات حسابه.'
                    );

                    if (!confirmed) {
                        event.preventDefault();
                    }

                }
            );

        });


    /* ==========================================
       11. التحقق قبل إرسال النماذج
    ========================================== */

    form.addEventListener('submit', event => {

        nameInput.value = nameInput.value.trim();
        emailInput.value = emailInput.value.trim();
        phoneInput.value = phoneInput.value.trim();

        validatePasswords();

        if (!form.reportValidity()) {

            event.preventDefault();
            return;

        }

        // السماح بإرسال النموذج إلى Laravel

    });

    activateForm.addEventListener('submit', event => {

        if (!activateForm.reportValidity()) {

            event.preventDefault();
            return;

        }

        const confirmed = window.confirm(
            'هل تريد إعادة تفعيل حساب المنسق وربطه بالقسم المحدد؟'
        );

        if (!confirmed) {
            event.preventDefault();
        }

    });


    /* ==========================================
       12. البحث والتصفية
    ========================================== */

    function filterCoordinators() {

        const query =
            searchInput.value.trim().toLowerCase();

        const department = departmentFilter.value;

        const status = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(row => {

            const data = row.dataset;

            const content = [
                data.coordinatorId,
                '#' + data.coordinatorId,
                data.name,
                data.email,
                data.phone,
                data.department
            ].join(' ').toLowerCase();

            const matchesSearch =
                content.includes(query);

            const matchesDepartment =
                department === '' ||
                (
                    department === 'unassigned' &&
                    !data.departmentId
                ) ||
                department === data.departmentId;

            const matchesStatus =
                status === '' ||
                status === data.status;

            const visible =
                matchesSearch &&
                matchesDepartment &&
                matchesStatus;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }

        });

        emptyState.hidden = visibleCount > 0;

        results.textContent =
            `عرض ${visibleCount} من أصل ${rows.length} منسق`;

    }

    searchInput.addEventListener(
        'input',
        filterCoordinators
    );

    departmentFilter.addEventListener(
        'change',
        filterCoordinators
    );

    statusFilter.addEventListener(
        'change',
        filterCoordinators
    );


    /* ==========================================
       13. استعادة النموذج عند أخطاء Laravel
    ========================================== */

    function restoreFormAfterValidation() {

        if (form.dataset.hasErrors !== '1') return;

        const oldOperation = form.dataset.oldOperation;
        const oldId = form.dataset.oldId;

        const row = rows.find(item => {

            return item.dataset.coordinatorId === oldId;

        });

        if (oldOperation === 'activate') {

            if (!row) return;

            openActivateModal(row);

            activateDepartment.value =
                form.dataset.oldDepartment || '';

            return;

        }

        if (oldOperation === 'update') {

            if (!row) return;

            openEditModal(row);

        } else if (oldOperation === 'create') {

            openCreateModal();

        } else {

            return;

        }

        nameInput.value = form.dataset.oldName || '';

        emailInput.value = form.dataset.oldEmail || '';

        phoneInput.value = form.dataset.oldPhone || '';

        departmentInput.value =
            form.dataset.oldDepartment || '';

        // لا تتم استعادة كلمات المرور لأسباب أمنية

    }


    /* ==========================================
       14. التهيئة الأولية
    ========================================== */

    filterCoordinators();

    restoreFormAfterValidation();

});

/* ==========================================
   COORDINATOR - STUDENTS MANAGEMENT
   Backend Integration
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById(
        'coordinator-students-page'
    );

    if (!page || page.dataset.backend !== 'true') return;

    const $ = id => document.getElementById(id);

    const modal = $('student-modal');
    const form = $('student-form');
    const batchSelect = $('student-batch');
    const academicYear = $('student-academic-year');


    // تحديث العام الدراسي حسب الدفعة

    function updateAcademicYear() {

        const selected =
            batchSelect.options[batchSelect.selectedIndex];

        academicYear.value =
            selected?.dataset.year || '';

    }

    batchSelect.addEventListener(
        'change',
        updateAcademicYear
    );


    // فتح نموذج إضافة طالب

    $('open-student-modal').addEventListener(
        'click',
        function () {

            form.reset();

            $('student-full-name').value = '';
            $('student-university-id').value = '';
            $('student-email').value = '';
            $('student-phone').value = '';

            batchSelect.value = '';

            updateAcademicYear();

            modal.hidden = false;

            $('student-full-name').focus();

        }
    );


    // إغلاق النموذج

    page.querySelectorAll('[data-close-student-modal]')
        .forEach(button => {

            button.addEventListener('click', function () {

                modal.hidden = true;

            });

        });


    // البحث والتصفية

    function filterStudents() {

        const query = $('student-search')
            .value.trim().toLowerCase();

        const department =
            $('student-department-filter').value;

        const batch =
            $('student-batch-filter').value;

        const status =
            $('student-status-filter').value;

        const rows = $('students-table-body')
            .querySelectorAll('tr[data-student-id]');

        let visible = 0;

        rows.forEach(row => {

            const searchableText = [

                row.dataset.studentName,
                row.dataset.studentNumber,
                row.dataset.studentEmail

            ].join(' ').toLowerCase();

            const matchesSearch =
                searchableText.includes(query);

            const matchesDepartment =
                !department ||
                row.dataset.studentDepartment === department;

            const matchesBatch =
                !batch ||
                row.dataset.studentBatch === batch;

            const matchesStatus =
                !status ||
                row.dataset.studentStatus === status;

            const show =
                matchesSearch &&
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

    $('student-search').addEventListener(
        'input',
        filterStudents
    );

    $('student-department-filter').addEventListener(
        'change',
        filterStudents
    );

    $('student-batch-filter').addEventListener(
        'change',
        filterStudents
    );

    $('student-status-filter').addEventListener(
        'change',
        filterStudents
    );


    // تأكيد إعادة إصدار رمز التفعيل

    page.querySelectorAll('[data-regenerate-code]')
        .forEach(codeForm => {

            codeForm.addEventListener('submit', function (event) {

                const confirmed = confirm(
                    'هل تريد إصدار رمز تفعيل جديد؟ ' +
                    'سيتم إلغاء صلاحية الرمز السابق.'
                );

                if (!confirmed) {

                    event.preventDefault();

                }

            });

        });


    // نسخ رمز التفعيل

    const copyButton = $('copy-activation-code');

    if (copyButton) {

        copyButton.addEventListener('click', async function () {

            const code = $('generated-activation-code')
                .textContent.trim();

            try {

                await navigator.clipboard.writeText(code);

                copyButton.textContent = 'تم النسخ ✓';

            } catch (error) {

                alert('تعذر النسخ التلقائي. يرجى نسخ الرمز يدوياً.');

            }

        });

    }


    // إغلاق النافذة عند الضغط خارجها

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {

            modal.hidden = true;

        }

    });


    // إغلاق النافذة باستخدام Escape

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            modal.hidden = true;

        }

    });


    // إعادة فتح النموذج عند وجود أخطاء Validation

    if (form.dataset.reopen === 'true') {

        modal.hidden = false;

    }


    // تهيئة الصفحة

    updateAcademicYear();

    filterStudents();

});
