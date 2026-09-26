<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب طالب — NextStep AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>

<body>

<!-- ======================= HEADER ======================= -->
@include('partials.header')

<!-- BACKGROUND -->
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- =====================================================
         LEFT (first) — SIGNUP FORM
         نفس ترتيب صفحة تسجيل الدخول: الفورم أول عنصر بالـ DOM
         عشان .auth-shell شغالة بـ direction:ltr، فأول عنصر
         بيطلع عالشمال والتاني عاليمين
    ====================================================== -->
    <section class="auth-form-side">

        <div class="login-content">

            <div class="welcome">
                <h1>أنشئ حسابك ✨</h1>
                <p id="trackGoal">اختر مسارك، واكتشف مسارك الجامعي أو المهني المناسب</p>
            </div>

            <form id="signupForm" class="login-form" method="POST" action="{{ route('signup') }}">
                @csrf

                @if ($errors->any())
                    <div class="form-alert form-alert-error" style="background:#FDEDEE;color:#C62828;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-family:'Cairo',sans-serif;font-size:14px;">
                        <ul style="margin:0;padding-inline-start:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="form-alert form-alert-error" style="background:#FDEDEE;color:#C62828;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-family:'Cairo',sans-serif;font-size:14px;">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- اختيار المسار -->
                <div class="form-group">
                    <label class="form-label">اختر مسارك</label>
                    <div class="type-toggle">
                        <button type="button" class="type-btn {{  old('student_type', 'new_student') === 'new_student' ? 'active' : '' }}" data-track="new_student">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/><path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/></svg>
                            طالب جديد
                        </button>
                        <button type="button" class="type-btn {{ old('student_type') === 'university_student' ? 'active' : '' }}" data-track="university_student">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
                            طالب جامعي
                        </button>
                    </div>
<input type="hidden" id="student_type" name="student_type" value="{{ old('student_type', 'new_student') }}">                </div>

                <!-- الاسم + رقم الهاتف -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="name">الاسم الكامل</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            </span>
                            <input type="text" class="form-input" id="name" name="name" placeholder="أدخل اسمك الكامل" value="{{ old('name') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">رقم الهاتف</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.6a2 2 0 0 1-.45 2.11L8.09 9.62a16 16 0 0 0 6 6l1.19-1.19a2 2 0 0 1 2.11-.45c.83.29 1.7.5 2.6.62A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <input type="tel" class="form-input" id="phone" name="phone" placeholder="05xxxxxxxx" value="{{ old('phone') }}" required>
                        </div>
                    </div>
                </div>

                <!-- الإيميل + المدينة -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                            </span>
                            <input type="email" class="form-input" id="email" name="email" placeholder="example@email.com" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="city">المدينة <span class="optional">(اختياري)</span></label>
                        <select class="form-input" id="city" name="city">
                            <option value="">-- اختر المدينة --</option>
                            @foreach (['نابلس', 'رام الله', 'الخليل', 'جنين', 'بيت لحم'] as $cityOption)
                                <option value="{{ $cityOption }}" {{ old('city') === $cityOption ? 'selected' : '' }}>{{ $cityOption }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- كلمة المرور + تأكيدها -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="password">كلمة المرور</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>
                            </span>
                            <input type="password" class="form-input" id="password" name="password" placeholder="كلمة المرور الجديدة" required minlength="8">
                            <button type="button" class="password-toggle toggle-password" data-target="password" aria-label="إظهار كلمة المرور">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/><circle cx="12" cy="12" r="2.5"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="display:none;"><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 102.8 2.8"/><path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.7-2 3.1-3.5 4.2M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>
                            </span>
                            <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" placeholder="أعيد كتابة كلمة المرور" required>
                            <button type="button" class="password-toggle toggle-password" data-target="password_confirmation" aria-label="إظهار كلمة المرور">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/><circle cx="12" cy="12" r="2.5"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="display:none;"><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 102.8 2.8"/><path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.7-2 3.1-3.5 4.2M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ======= مسار: طالب جديد ======= -->
                <div class="conditional-fields" data-show-for="new_student">

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="age">العمر</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </span>
                                <input type="number" class="form-input" id="age" name="age" placeholder="20" min="14" max="60" value="{{ old('age') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="high_school_score">المعدل</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2l2.9 6.3L22 9l-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7.1-.7z"/></svg>
                                </span>
                                <input type="number" class="form-input" id="high_school_score" name="high_school_score" placeholder="95.0" min="0" max="100" step="0.1" value="{{ old('high_school_score') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="high_school_branch_id">الفرع الدراسي</label>
                            <select class="form-input" id="high_school_branch_id" name="high_school_branch_id" required>
                                <option value="">-- اختر الفرع --</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ (string) old('high_school_branch_id') === (string) $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- حقل الميول مع وصف يظهر عند التمرير -->
                        <div class="form-group">
<<<<<<< HEAD
                            <label class="form-label" for="birth_date">تاريخ الميلاد</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </span>
                                <input type="date" class="form-input @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                            </div>
                            @error('birth_date') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>
=======
                            <label class="form-label" for="inclination_id">
                                الميول
                            </label>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0

                            <select
                                class="form-input"
                                id="inclination_id"
                                name="inclination_id"
                                required
                            >
                                <option value="">-- اختر الميول --</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- ======= مسار: طالب جامعي ======= -->
                <div class="conditional-fields" data-show-for="university_student" style="display:none;">

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="university_id">الجامعة الحالية</label>
                            <select class="form-input" id="university_id" name="university_id">
                                <option value="">-- اختر الجامعة --</option>
                                @foreach ($universities as $university)
                                    <option value="{{ $university->id }}" {{ (string) old('university_id') === (string) $university->id ? 'selected' : '' }}>{{ $university->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="major_id">التخصص الحالي</label>
                            <select class="form-input" id="major_id" name="major_id" disabled>
                                <option value="">-- اختر الجامعة أولاً --</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="academic_level">السنة الدراسية / المستوى</label>
                            <select class="form-input" id="academic_level" name="academic_level">
                                <option value="">-- اختر المستوى --</option>
                                <option value="1">السنة الأولى</option>
                                <option value="2">السنة الثانية</option>
                                <option value="3">السنة الثالثة</option>
                                <option value="4">السنة الرابعة</option>
                                <option value="5">السنة الخامسة فأكثر</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="gpa">المعدل التراكمي <span class="optional">(اختياري)</span></label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2l2.9 6.3L22 9l-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7.1-.7z"/></svg>
                                </span>
                                <input type="number" class="form-input" id="gpa" name="gpa" placeholder="3.2" min="0" max="4" step="0.01" value="{{ old('gpa') }}">
                            </div>
                        </div>
                    </div>

                </div>

                <button type="submit" class="login-button">
                    <span>إنشاء الحساب <span aria-hidden="true">←</span></span>
                </button>

                <p class="signup-text">
                    لديك حساب بالفعل؟
                    <a href="{{ route('login') }}">تسجيل الدخول</a>
                </p>

            </form>

        </div>

    </section>

    <!-- =====================================================
         RIGHT (second) — NEXTSTEP HERO
    ====================================================== -->
    <section class="auth-hero">

        <div class="hero-brand">

            <div class="brand-wordmark">
                <span class="brand-next">NextStep</span><span class="brand-ai">AI</span>
            </div>

        </div>

        <div class="hero-copy">

            <h2 class="hero-title">
                منصتك الذكية
                <span class="blue">لمستقبلك الأكاديمي</span>
            </h2>

            <p class="hero-description">
                تابع من حيث توقفت — نتائج اختباراتك، توصياتك،
                وخطتك الدراسية كلها بانتظارك.
            </p>

        </div>

        <div class="logo-stage" aria-hidden="true">

            <span class="orbit orbit-one"></span>
            <span class="orbit orbit-two"></span>

            <span class="podium podium-back"></span>
            <span class="podium podium-front"></span>

            <span class="logo-halo"></span>

            <img
                src="{{ asset('assets/img/logo.png') }}"
                alt=""
                class="nextstep-logo-img"
            >

        </div>

        <div class="hero-features">

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="8"/>
                        <path d="M12 8v5l3 2"/>
                    </svg>
                </div>
                <span class="feature-title">مرشد ذكي دائم</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <rect x="5" y="4" width="14" height="16" rx="2"/>
                        <path d="M8 8h8"/>
                        <path d="M8 12h8"/>
                        <path d="M8 16h5"/>
                    </svg>
                </div>
                <span class="feature-title">خطة تطور مهاراتك</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <path d="M7 17L17 7"/>
                        <path d="M10 7h7v7"/>
                    </svg>
                </div>
                <span class="feature-title">توصيات محفوظة</span>
            </div>

        </div>

    </section>

</main>

<script>
// =====================================================
// 1. التبديل بين مسار طالب جديد / طالب جامعي
// =====================================================

const trackBtns = document.querySelectorAll('.type-btn');
const trackInput = document.getElementById('student_type');
const trackGoalText = document.getElementById('trackGoal');

const newStudentFields =
    document.querySelector('.conditional-fields[data-show-for="new_student"]');

const universityFields =
    document.querySelector('.conditional-fields[data-show-for="university_student"]');

const goals = {
    new_student: 'الهدف: اختيار تخصص وجامعة مناسبة',
    university_student: 'الهدف: تطوير المسار الأكاديمي والمهني أثناء الدراسة'
};

function setRequiredWithin(container, isRequired) {
    container.querySelectorAll('input, select').forEach(field => {
        if (field.id === 'gpa') return;
        if (field.id === 'major_id') return;

        field.required = isRequired;
    });
}

function applyTrack(track) {
    trackInput.value = track;
    trackGoalText.textContent = goals[track];

    if (track === 'new_student') {
        newStudentFields.style.display = 'block';
        universityFields.style.display = 'none';

        setRequiredWithin(newStudentFields, true);
        setRequiredWithin(universityFields, false);
    } else {
        newStudentFields.style.display = 'none';
        universityFields.style.display = 'block';

        setRequiredWithin(newStudentFields, false);
        setRequiredWithin(universityFields, true);
    }
}

trackBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        trackBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyTrack(btn.dataset.track);
    });
});

// تطبيق حالة المسار الحالية عند تحميل الصفحة (مهم بعد رجوع فورم فيه
// أخطاء تحقق من السيرفر وكان المستخدم مختار "طالب جامعي" مثلاً)
applyTrack(trackInput.value || 'new_student');

// =====================================================
// 2. إظهار / إخفاء كلمة المرور
// =====================================================

document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const targetInput = document.getElementById(btn.dataset.target);
        const eyeIcon = btn.querySelector('.icon-eye');
        const eyeOffIcon = btn.querySelector('.icon-eye-off');
        const isHidden = targetInput.type === 'password';

        targetInput.type = isHidden ? 'text' : 'password';
        if (eyeIcon) eyeIcon.style.display = isHidden ? 'none' : 'block';
        if (eyeOffIcon) eyeOffIcon.style.display = isHidden ? 'block' : 'none';

        btn.setAttribute(
            'aria-label',
            isHidden ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'
        );
    });
});

// =====================================================
// 3. ربط الفورم بـ API التسجيل + بيانات تجريبية
// =====================================================

const API_BASE_URL = '{{ config('services.api.base_url', 'http://127.0.0.1:8000/api') }}';
const signupForm = document.getElementById('signupForm');
const submitBtn = signupForm.querySelector('.login-button');

// القيم القديمة (old input) بعد فشل التحقق من السيرفر، لإعادة تعبئة القوائم
// اللي بتتحمّل ديناميكياً عبر AJAX (الميول والتخصص). الفرع والجامعة
// بيترجعوا "selected" تلقائياً من Blade فما بيحتاجوا هون.
const OLD_VALUES = {
    inclination_id: @json(old('inclination_id', '')),
    major_id: @json(old('major_id', '')),
    academic_level: @json(old('academic_level', ''))
};

if (OLD_VALUES.academic_level) {
    const academicLevelSelect = document.getElementById('academic_level');
    if (academicLevelSelect) academicLevelSelect.value = OLD_VALUES.academic_level;
}

// ============ Modal مركزي للتنبيهات ============

let nsModalOverlay = null;

function buildNsModal() {
    if (nsModalOverlay) return;

    nsModalOverlay = document.createElement('div');
    nsModalOverlay.className = 'ns-modal-overlay';
    nsModalOverlay.innerHTML = `
        <div class="ns-modal-box">
            <div class="ns-modal-icon"></div>
            <div class="ns-modal-title"></div>
            <div class="ns-modal-text"></div>
            <button type="button" class="ns-modal-btn">حسناً</button>
        </div>
    `;
    document.body.appendChild(nsModalOverlay);

    nsModalOverlay.querySelector('.ns-modal-btn').addEventListener('click', hideNsModal);
    nsModalOverlay.addEventListener('click', function (e) {
        if (e.target === nsModalOverlay) hideNsModal();
    });
}

const NS_MODAL_ICONS = {
    error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>',
    info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 16v-5M12 8h.01"/></svg>',
    success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg>'
};

function showAlert(message, type, title) {
    buildNsModal();

    const titles = {
        error: 'حدث خطأ',
        info: 'تنبيه',
        success: 'تم بنجاح'
    };

    nsModalOverlay.setAttribute('data-type', type);
    nsModalOverlay.querySelector('.ns-modal-icon').innerHTML = NS_MODAL_ICONS[type] || NS_MODAL_ICONS.info;
    nsModalOverlay.querySelector('.ns-modal-title').textContent = title || titles[type] || titles.info;
    nsModalOverlay.querySelector('.ns-modal-text').textContent = message;

    nsModalOverlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function hideNsModal() {
    if (!nsModalOverlay) return;
    nsModalOverlay.classList.remove('show');
    document.body.style.overflow = '';
}

// الفرع الدراسي والجامعة هلق جايين جاهزين من الكونترولر (Blade)،
// فبس الميول والتخصصات (بتعتمد على الجامعة المختارة) محتاجين
// يتحمّلوا عبر AJAX.

// ملاحظة: الميول هلق جاي من جدول academic_interests عبر
// /lookups/inclinations وبيرجع { id, name, description }.
// الوصف بينخزن كـ data-description على كل <option> بدل خريطة
// ثابتة بالجافاسكريبت (زي ما كان قبل)، عشان يبقى مصدر واحد
// للحقيقة (single source of truth) وهو الداتابيس.
const DEMO_INCLINATIONS = [
    { id: 1, name: 'تكنولوجيا ومعلوماتية', description: 'تميل إلى البرمجة والتقنية والأنظمة الرقمية وحل المشكلات باستخدام التكنولوجيا.' },
    { id: 2, name: 'صحة وطب', description: 'تهتم بمجالات الصحة والطب ومساعدة الآخرين وفهم جسم الإنسان.' },
    { id: 3, name: 'هندسة وعمارة', description: 'تستمتع بالتصميم والبناء وتحليل المشكلات وتحويل الأفكار إلى حلول عملية.' },
    { id: 4, name: 'أعمال وإدارة', description: 'تهتم بالإدارة والتجارة وريادة الأعمال والتخطيط واتخاذ القرارات.' },
    { id: 0, name: 'مش متأكد من ميولي', description: 'لسا ما حددت مجال اهتمامك؟ ولا يهم، رح نساعدك تكتشفه من خلال إجاباتك.' }
];

const DEMO_MAJORS = [
    { id: 1, title: 'هندسة حاسوب' },
    { id: 2, title: 'طب بشري' },
    { id: 3, title: 'إدارة أعمال' },
    { id: 4, title: 'علوم حاسوب' }
];

let demoMode = false;

function fillSelect(select, items, placeholder, labelKey) {
    select.innerHTML = `<option value="">${placeholder}</option>`;
    items.forEach(item => {
        select.innerHTML += `<option value="${item.id}">${item[labelKey]}</option>`;
    });
}

// نسخة مخصصة لقائمة الميول: نفس منطق fillSelect بس بتضيف
// data-description على كل option (لو موجود بالعنصر)، عشان
// الـ dropdown المخصص يقرأ منه الوصف مباشرة بدل خريطة ثابتة.
function fillInclinationSelect(select, items) {
    select.innerHTML = '<option value="">-- اختر الميول --</option>';
    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.textContent = item.name;
        if (item.description) {
            opt.dataset.description = item.description;
        }
        select.appendChild(opt);
    });
}

function showDemoNotice() {
    if (demoMode) return;
    demoMode = true;
    showAlert(
        'تنبيه: تعذّر الاتصال بالسيرفر.',
        'error'
    );
}

async function loadInitialLookups() {
    try {
        const inclinationsRes = await fetch(`${API_BASE_URL}/lookups/inclinations`, {
            headers: { 'Accept': 'application/json' }
        });
        const inclinationsData = await inclinationsRes.json();

        if (inclinationsRes.ok && inclinationsData.status === 'success') {
            fillInclinationSelect(document.getElementById('inclination_id'), inclinationsData.data);
        } else {
            throw new Error('inclinations lookup failed');
        }
    } catch (err) {
        fillInclinationSelect(document.getElementById('inclination_id'), DEMO_INCLINATIONS);
        showDemoNotice();
    }

    // إعادة تعبئة قيمة الميول القديمة (بعد فشل تحقق السيرفر) بعد ما القائمة اتحملت
    applyOldLookupValues();

    // القائمة المخصصة اتبنت مسبقاً بـ options فاضية (placeholder فقط)،
    // فلازم نحدّثها هلق بعد ما القائمة الحقيقية/التجريبية اتحملت
    updateInclinationDropdownAfterLoad();
}

function applyOldLookupValues() {
    if (OLD_VALUES.inclination_id && inclinationSelect) {
        inclinationSelect.value = OLD_VALUES.inclination_id;
        updateInclinationCurrent();
        updateSelectedInclination();
    }
}

// تحميل التخصصات مباشرة لو كانت الجامعة محددة مسبقاً (Blade selected)
// — مثلاً بعد رجوع فورم فيه أخطاء وكان في جامعة مختارة أصلاً
document.addEventListener('DOMContentLoaded', function () {
    if (universitySelect.value) {
        universitySelect.dispatchEvent(new Event('change', { bubbles: true }));
    }
});

// =====================================================
// 4. تحميل التخصصات حسب الجامعة
// =====================================================

const universitySelect = document.getElementById('university_id');
const majorSelect = document.getElementById('major_id');

universitySelect.addEventListener('change', async function () {
    const universityId = this.value;
    majorSelect.innerHTML = '<option value="">-- المطلوب اختر التخصص --</option>';

    if (!universityId) {
        majorSelect.disabled = true;
        majorSelect.innerHTML = '<option value="">-- اختر الجامعة أولاً --</option>';
        return;
    }

    try {
        majorSelect.disabled = true;
        majorSelect.innerHTML = '<option value="">جاري تحميل التخصصات...</option>';

        const response = await fetch(`${API_BASE_URL}/lookups/universities/${universityId}/majors`, {
            headers: { 'Accept': 'application/json' }
        });
        const result = await response.json();

        if (response.ok && result.status === 'success') {
            majorSelect.innerHTML = '<option value="">-- اختر التخصص --</option>';

            if (result.data.length === 0) {
                majorSelect.innerHTML = '<option value="">لا توجد تخصصات متاحة لهذه الجامعة</option>';
                return;
            }

            result.data.forEach(major => {
                majorSelect.innerHTML += `<option value="${major.id}">${major.title}</option>`;
            });

            majorSelect.disabled = false;
        } else {
            throw new Error('majors lookup failed');
        }
    } catch (err) {
        fillSelect(majorSelect, DEMO_MAJORS, '-- اختر التخصص --', 'title');
        majorSelect.disabled = false;
        showDemoNotice();
    }

    if (OLD_VALUES.major_id) {
        majorSelect.value = OLD_VALUES.major_id;
    }
});

// =====================================================
// 5. تسجيل الحساب — فورم عادي (POST + CSRF) عبر WebAuthController
//    ما في fetch هون؛ الفورم بيعمل submit طبيعي والسيرفر بيرجع
//    redirect (نجاح) أو نفس الصفحة مع $errors (فشل التحقق).
// =====================================================

signupForm.addEventListener('submit', function () {
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>جارٍ الإنشاء...</span>';
    // ملاحظة: ما منعيد تفعيل الزر هون لأنه الصفحة رح تتنقل
    // (redirect أو reload)، فما في داعي لإعادة الحالة يدوياً.
});

// =====================================================
// 6. ★ Dropdown الميول المخصص مع النافذة المنبثقة الشارحة ★
//    ملاحظة: القائمة والـ tooltip بيتولدوا كأبناء لـ <body>
//    مباشرة (مش جوه الفورم) وبيتموضعوا بـ position: fixed
//    عشان ما يتحاصروا جوه أي stacking context تبع عناصر
//    الفورم (زي .conditional-fields اللي عندها transform/animation)
//    وبالتالي يطلعوا فوق زر "إنشاء الحساب" مش تحته.
//
//    ★ التعديل الأهم: الوصف هلق بينقرا من data-description تبع
//    كل <option> (جاي من الـ API: name + description) بدل خريطة
//    ثابتة inclinationDescriptions كانت معبّاة يدوياً بالجافاسكريبت.
// =====================================================

const inclinationSelect = document.getElementById('inclination_id');

const inclinationStyle = document.createElement('style');
inclinationStyle.textContent = `
.inclination-custom {
    position: relative;
    width: 100%;
    z-index: 1000;
}

.inclination-trigger {
    width: 100%;
    min-height: 52px;
    padding: 0 16px;
    border: 1px solid #d8dee8;
    border-radius: 12px;
    background: #fff;
    color: #26364a;
    font-family: 'Cairo', sans-serif;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.inclination-trigger:hover,
.inclination-custom.open .inclination-trigger {
    border-color: #2f70ff;
    box-shadow: 0 0 0 3px rgba(47,112,255,.12);
}

.inclination-arrow {
    width: 8px;
    height: 8px;
    border-left: 1.5px solid #667085;
    border-bottom: 1.5px solid #667085;
    transform: rotate(-45deg);
    transition: transform .2s ease;
}

.inclination-custom.open .inclination-arrow {
    transform: rotate(135deg);
}

/* القائمة بقت معلّقة على <body> مباشرة بـ position: fixed،
   فالفتح/الإغلاق بيتحكم فيه class على .inclination-menu نفسها
   مش عبر ancestor selector */
.inclination-menu {
    position: fixed;
    background: #fff;
    border: 1px solid #d8dee8;
    border-radius: 10px;
    box-shadow: 0 14px 35px rgba(15, 23, 42, .14);
    overflow: visible;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-6px);
    transition: opacity .18s ease, transform .18s ease, visibility .18s ease;
    z-index: 999999;
}

.inclination-menu.open {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.inclination-option {
    position: relative;
    min-height: 46px;
    padding: 11px 15px;
    display: flex;
    align-items: center;
    color: #26364a;
    background: #fff;
    font-family: 'Cairo', sans-serif;
    font-size: 14px;
    cursor: pointer;
    transition: background .15s ease, color .15s ease;
}

.inclination-option:first-child { border-radius: 10px 10px 0 0; }
.inclination-option:last-child { border-radius: 0 0 10px 10px; }

.inclination-option:hover {
    background: linear-gradient(90deg, rgba(47,112,255,.10), rgba(47,112,255,.03));
    color: #1a73e8;
}

.inclination-option.selected {
    background: rgba(47,112,255,.08);
    color: #1a73e8;
    font-weight: 600;
}

/* الفقاعة المنبثقة للشرح */
.inclination-tooltip {
    position: fixed;
    width: 255px;
    padding: 12px 14px;
    background: var(--ns-navy);
    color: #fff;
    border-radius: 10px;
    font-family: 'Cairo', sans-serif;
    font-size: 12.5px;
    line-height: 1.8;
    text-align: right;
    box-shadow: 0 12px 30px rgba(15,23,42,.22);
    opacity: 0;
    visibility: hidden;
    transform: translateX(8px);
    transition: opacity .16s ease, transform .16s ease;
    pointer-events: none;
    z-index: 9999999;
}

.inclination-tooltip::after {
    content: '';
    position: absolute;
    top: 18px;
    right: -6px;
    width: 12px;
    height: 12px;
    background: var(--ns-navy);
    transform: rotate(45deg);
}

.inclination-tooltip.show {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.inclination-tooltip-title {
    display: block;
    margin-bottom: 4px;
    color: var(--ns-cyan);
    font-size: 12px;
    font-weight: 700;
}
`;

document.head.appendChild(inclinationStyle);

let inclinationCustom = null;
let inclinationMenu = null;
let inclinationTooltip = null;

// يحسب موضع القائمة بالنسبة للـ trigger ويطبّقه كـ position: fixed
function positionInclinationMenu() {
    if (!inclinationCustom || !inclinationMenu) return;
    const rect = inclinationCustom.getBoundingClientRect();

    inclinationMenu.style.top = `${rect.bottom + 7}px`;
    inclinationMenu.style.left = `${rect.left}px`;
    inclinationMenu.style.width = `${rect.width}px`;

    // لو القائمة طالعة برة الشاشة تحت، افتحها لفوق بدل تحت
    const menuHeight = inclinationMenu.offsetHeight;
    if (rect.bottom + 7 + menuHeight > window.innerHeight && rect.top - menuHeight - 7 > 0) {
        inclinationMenu.style.top = `${rect.top - menuHeight - 7}px`;
    }
}

function openInclinationMenu() {
    inclinationCustom.classList.add('open');
    inclinationMenu.classList.add('open');
    positionInclinationMenu();
}

function closeInclinationMenu() {
    inclinationCustom.classList.remove('open');
    inclinationMenu.classList.remove('open');
}

function buildInclinationDropdown() {
    if (!inclinationSelect || inclinationCustom) return;

    inclinationCustom = document.createElement('div');
    inclinationCustom.className = 'inclination-custom';

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'inclination-trigger';
    trigger.innerHTML = `
        <span class="inclination-current">-- اختر الميول --</span>
        <span class="inclination-arrow"></span>
    `;

    // ★ القائمة بتتولد كابن مباشر لـ body، مش جوه inclinationCustom،
    //   عشان تتفلت من أي stacking context بيصير جوه الفورم
    inclinationMenu = document.createElement('div');
    inclinationMenu.className = 'inclination-menu';
    document.body.appendChild(inclinationMenu);

    inclinationTooltip = document.createElement('div');
    inclinationTooltip.className = 'inclination-tooltip';
    document.body.appendChild(inclinationTooltip);

    inclinationCustom.appendChild(trigger);

    inclinationSelect.style.display = 'none';
    inclinationSelect.parentNode.insertBefore(inclinationCustom, inclinationSelect);

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        if (inclinationCustom.classList.contains('open')) {
            closeInclinationMenu();
        } else {
            openInclinationMenu();
        }
    });

    document.addEventListener('click', function () {
        closeInclinationMenu();
        hideInclinationTooltip();
    });

    inclinationCustom.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    // القائمة صارت برة inclinationCustom بالـ DOM، فلازم توقف
    // الـ click تبعها لحالها عشان ما يسكرها الـ document listener
    inclinationMenu.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    // إعادة حساب موضع القائمة لو المستخدم عمل scroll أو resize وهي مفتوحة
    window.addEventListener('resize', function () {
        if (inclinationCustom.classList.contains('open')) positionInclinationMenu();
    });
    window.addEventListener('scroll', function () {
        if (inclinationCustom.classList.contains('open')) positionInclinationMenu();
    }, true);

    refreshInclinationOptions();
}

function refreshInclinationOptions() {
    if (!inclinationMenu) return;
    inclinationMenu.innerHTML = '';

    Array.from(inclinationSelect.options).forEach(function (option) {
        const item = document.createElement('div');
        item.className = 'inclination-option';
        item.dataset.value = option.value;
        item.textContent = option.textContent.trim();

        if (!option.value) {
            item.style.color = '#777';
        }

        if (option.value === inclinationSelect.value) {
            item.classList.add('selected');
        }

        // إظهار النافذة المنبثقة عند التأشير (Hover)
        // ★ الوصف هلق بينقرا مباشرة من data-description تبع الـ
        //   option (جاي أصلاً من الـ API)، مش من خريطة ثابتة بالاسم
        item.addEventListener('mouseenter', function () {
            const description = option.dataset.description;

            if (!option.value || !description) {
                hideInclinationTooltip();
                return;
            }

            const text = option.textContent.trim();
            showInclinationTooltip(item, text, description);
        });

        item.addEventListener('mouseleave', function () {
            hideInclinationTooltip();
        });

        item.addEventListener('click', function () {
            inclinationSelect.value = option.value;
            inclinationSelect.dispatchEvent(new Event('change', { bubbles: true }));

            updateInclinationCurrent();
            updateSelectedInclination();
            closeInclinationMenu();
            hideInclinationTooltip();
        });

        inclinationMenu.appendChild(item);
    });

    updateInclinationCurrent();
}

function updateInclinationCurrent() {
    const current = inclinationCustom?.querySelector('.inclination-current');
    if (!current) return;

    const selected = inclinationSelect.options[inclinationSelect.selectedIndex];
    if (selected && selected.value) {
        current.textContent = selected.textContent.trim();
    } else {
        current.textContent = '-- اختر الميول --';
    }
}

function updateSelectedInclination() {
    if (!inclinationMenu) return;
    inclinationMenu.querySelectorAll('.inclination-option').forEach(function (item) {
        item.classList.toggle('selected', item.dataset.value === inclinationSelect.value);
    });
}

function showInclinationTooltip(item, title, description) {
    if (!inclinationTooltip) return;

    inclinationTooltip.innerHTML = `
        <span class="inclination-tooltip-title">${title}</span>
        <span>${description}</span>
    `;

    const rect = item.getBoundingClientRect();

    // حساب الموضع على يسار القائمة
    let left = rect.left - 267;
    let top = rect.top + (rect.height / 2) - 35;

    // ضبط الموضع إذا خرج عن الشاشة
    if (left < 10) {
        left = rect.right + 12;
    }
    if (top < 10) {
        top = 10;
    }
    if (top + 100 > window.innerHeight) {
        top = window.innerHeight - 110;
    }

    inclinationTooltip.style.left = `${left}px`;
    inclinationTooltip.style.top = `${top}px`;
    inclinationTooltip.classList.add('show');
}

function hideInclinationTooltip() {
    if (!inclinationTooltip) return;
    inclinationTooltip.classList.remove('show');
}

function updateInclinationDropdownAfterLoad() {
    if (!inclinationCustom) {
        buildInclinationDropdown();
    } else {
        refreshInclinationOptions();
    }
}

if (inclinationSelect) {
    const inclinationObserver = new MutationObserver(function () {
        updateInclinationDropdownAfterLoad();
    });

    inclinationObserver.observe(inclinationSelect, { childList: true });

    inclinationSelect.addEventListener('change', function () {
        updateInclinationCurrent();
        updateSelectedInclination();
    });
}

document.addEventListener('DOMContentLoaded', function () {
    loadInitialLookups();
    buildInclinationDropdown();
});

</script>

<!-- ======================= FOOTER ======================= -->

</body>
</html>
