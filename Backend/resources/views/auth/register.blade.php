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
<script src="{{ asset('js/header-index.js') }}"></script>

<!-- BACKGROUND -->
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- =====================================================
         LEFT — SIGNUP FORM
    ====================================================== -->
    <section class="auth-form-side">

        <div class="login-content">

            <div class="welcome">
                <h1>أنشئ حسابك ✨</h1>
                <p id="trackGoal">
                    اختر مسارك، واكتشف مسارك الجامعي أو المهني المناسب
                </p>
            </div>

            <form
                id="signupForm"
                class="login-form"
                method="POST"
                action="{{ route('signup') }}"
            >
                @csrf

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="form-alert form-alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="form-alert form-alert-error">
                        {{ session('error') }}
                    </div>
                @endif


                <!-- ===================== اختيار المسار ===================== -->
                <div class="form-group">

                    <label class="form-label">اختر مسارك</label>

                    <div class="type-toggle">

                        <button
                            type="button"
                            class="type-btn {{ old('student_type', 'new_student') === 'new_student' ? 'active' : '' }}"
                            data-track="new_student"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 10v6"/>
                                <path d="M2 10l10-5 10 5-10 5-10-5z"/>
                                <path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/>
                            </svg>
                            <span>طالب جديد</span>
                        </button>

                        <button
                            type="button"
                            class="type-btn {{ old('student_type') === 'university_student' ? 'active' : '' }}"
                            data-track="university_student"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 21h18"/>
                                <path d="M5 21V7l7-4 7 4v14"/>
                                <path d="M9 9h1"/>
                                <path d="M14 9h1"/>
                                <path d="M9 13h1"/>
                                <path d="M14 13h1"/>
                                <path d="M9 17h1"/>
                                <path d="M14 17h1"/>
                            </svg>
                            <span>طالب جامعي</span>
                        </button>

                    </div>

                    <input
                        type="hidden"
                        id="student_type"
                        name="student_type"
                        value="{{ old('student_type', 'new_student') }}"
                    >

                </div>


                <!-- ===================== الاسم + الهاتف ===================== -->
                <div class="form-row-2">

                    <div class="form-group">
                        <label class="form-label" for="name">الاسم الكامل</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                                </svg>
                            </span>
                            <input
                                type="text"
                                class="form-input"
                                id="name"
                                name="name"
                                placeholder="أدخل اسمك الكامل"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">رقم الهاتف</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2"/>
                                    <path d="M19.82 21.92a19.79 19.79 0 0 1-8.63-3.07"/>
                                    <path d="M11.19 18.85a19.5 19.5 0 0 1-6-6"/>
                                    <path d="M5.19 12.85A19.79 19.79 0 0 1 2.12 4.18"/>
                                    <path d="M2.12 4.18A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/>
                                    <path d="M9.11 3.72c.12.9.33 1.77.62 2.6"/>
                                    <path d="M9.28 8.43a2 2 0 0 1-.45 2.11"/>
                                    <path d="M8.09 9.62a16 16 0 0 0 6 6"/>
                                    <path d="M14.09 15.62l1.19-1.19a2 2 0 0 1 2.11-.45"/>
                                    <path d="M17.39 13.98c.83.29 1.7.5 2.6.62"/>
                                    <path d="M19.99 14.6A2 2 0 0 1 22 16.92"/>
                                </svg>
                            </span>
                            <input
                                type="tel"
                                class="form-input"
                                id="phone"
                                name="phone"
                                placeholder="05xxxxxxxx"
                                value="{{ old('phone') }}"
                                required
                            >
                        </div>
                    </div>

                </div>


                <!-- ===================== الإيميل + المدينة ===================== -->
                <div class="form-row-2">

                    <div class="form-group">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="M3 7l9 6 9-6"/>
                                </svg>
                            </span>
                            <input
                                type="email"
                                class="form-input"
                                id="email"
                                name="email"
                                placeholder="example@email.com"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="city">
                            المدينة
                            <span class="optional">(اختياري)</span>
                        </label>

                        <select class="form-input" id="city" name="city">
                            <option value="">-- اختر المدينة --</option>

                            @foreach (['شمال غزة ', 'غزة ', 'جنوب غزة', 'الوسطى', 'خانيونس' , 'رفح'] as $cityOption)
                                <option
                                    value="{{ $cityOption }}"
                                    {{ old('city') === $cityOption ? 'selected' : '' }}
                                >
                                    {{ $cityOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>


                <!-- ===================== كلمة المرور + التأكيد ===================== -->
                <div class="form-row-2">

                    <div class="form-group">
                        <label class="form-label" for="password">كلمة المرور</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="5" y="10" width="14" height="10" rx="2"/>
                                    <path d="M8 10V7a4 4 0 018 0v3"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                class="form-input"
                                id="password"
                                name="password"
                                placeholder="كلمة المرور الجديدة"
                                required
                                minlength="8"
                            >
                            <button
                                type="button"
                                class="password-toggle toggle-password"
                                data-target="password"
                                aria-label="إظهار كلمة المرور"
                            >
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="display:none;">
                                    <path d="M3 3l18 18"/>
                                    <path d="M10.6 10.6a2 2 0 102.8 2.8"/>
                                    <path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.7-2 3.1-3.5 4.2"/>
                                    <path d="M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="5" y="10" width="14" height="10" rx="2"/>
                                    <path d="M8 10V7a4 4 0 018 0v3"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                class="form-input"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="أعيد كتابة كلمة المرور"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle toggle-password"
                                data-target="password_confirmation"
                                aria-label="إظهار كلمة المرور"
                            >
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="display:none;">
                                    <path d="M3 3l18 18"/>
                                    <path d="M10.6 10.6a2 2 0 102.8 2.8"/>
                                    <path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.7-2 3.1-3.5 4.2"/>
                                    <path d="M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>


                <!-- ===================== طالب جديد ===================== -->
                <div class="conditional-fields" data-show-for="new_student">

                    <div class="form-row-2">

                        <div class="form-group">
                            <label class="form-label" for="age">العمر</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <path d="M16 2v4"/>
                                        <path d="M8 2v4"/>
                                        <path d="M3 10h18"/>
                                    </svg>
                                </span>
                                <input
                                    type="number"
                                    class="form-input"
                                    id="age"
                                    name="age"
                                    placeholder="20"
                                    min="14"
                                    max="60"
                                    value="{{ old('age') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="high_school_score">المعدل</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M12 2l2.9 6.3L22 9l-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7.1-.7z"/>
                                    </svg>
                                </span>
                                <input
                                    type="number"
                                    class="form-input"
                                    id="high_school_score"
                                    name="high_school_score"
                                    placeholder="95.0"
                                    min="0"
                                    max="100"
                                    step="0.1"
                                    value="{{ old('high_school_score') }}"
                                    required
                                >
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <label class="form-label" for="preferred_degree_type">نوع الدرجة المطلوبة</label>
                        <select
                            class="form-input"
                            id="preferred_degree_type"
                            name="preferred_degree_type"
                            required
                        >
                            <option value="">-- اختر نوع الدرجة --</option>
                            <option value="bachelor" {{ old('preferred_degree_type') === 'bachelor' ? 'selected' : '' }}>بكالوريوس</option>
                            <option value="diploma" {{ old('preferred_degree_type') === 'diploma' ? 'selected' : '' }}>دبلوم</option>
                        </select>
                    </div>

                    <div class="form-row-2">

                        <div class="form-group">
                            <label class="form-label" for="high_school_branch_id">الفرع الدراسي</label>
                            <select
                                class="form-input"
                                id="high_school_branch_id"
                                name="high_school_branch_id"
                                required
                            >
                                <option value="">-- اختر الفرع --</option>

                                @foreach ($branches as $branch)
                                    <option
                                        value="{{ $branch->id }}"
                                        {{ (string) old('high_school_branch_id') === (string) $branch->id ? 'selected' : '' }}
                                    >
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                   <div class="form-group">
    <label class="form-label" for="inclination_id">الميول</label>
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


                <!-- ===================== طالب جامعي ===================== -->
                <div class="conditional-fields" data-show-for="university_student" hidden>

                    <div class="form-row-2">

                        <div class="form-group">
                            <label class="form-label" for="university_id">الجامعة الحالية</label>
                            <select class="form-input" id="university_id" name="university_id">
                                <option value="">-- اختر الجامعة --</option>

                                @foreach ($universities as $university)
                                    <option
                                        value="{{ $university->id }}"
                                        {{ (string) old('university_id') === (string) $university->id ? 'selected' : '' }}
                                    >
                                        {{ $university->name }}
                                    </option>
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
                            <label class="form-label" for="gpa">
                                المعدل التراكمي
                                <span class="optional">(اختياري)</span>
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M12 2l2.9 6.3L22 9l-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7.1-.7z"/>
                                    </svg>
                                </span>
                                <input
                                    type="number"
                                    class="form-input"
                                    id="gpa"
                                    name="gpa"
                                    placeholder="95.20"
                                    min="0"
                                    max="4"
                                    step="0.01"
                                    value="{{ old('gpa') }}"
                                >
                            </div>
                        </div>

                    </div>

                </div>


                <!-- ===================== Submit ===================== -->
                <button type="submit" class="login-button">
                    <span>
                        إنشاء الحساب
                        <span aria-hidden="true">←</span>
                    </span>
                </button>

                <p class="signup-text">
                    لديك حساب بالفعل؟
                    <a href="{{ route('login') }}">تسجيل الدخول</a>
                </p>

            </form>

        </div>

    </section>


    <!-- =====================================================
         RIGHT — HERO
    ====================================================== -->
    <section class="auth-hero">

        <div class="hero-brand">
            <div class="brand-wordmark">
                <span class="brand-next">NextStep</span>
                <span class="brand-ai">AI</span>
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
            <img src="{{ asset('assets/img/logo.png') }}" alt="" class="nextstep-logo-img">
        </div>

        <div class="hero-features">

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="8"/>
                        <path d="M12 8v5l3 2"/>
                    </svg>
                </div>
                <span class="feature-title">مرشد ذكي دائم</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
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
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M7 17L17 7"/>
                        <path d="M10 7h7v7"/>
                    </svg>
                </div>
                <span class="feature-title">توصيات محفوظة</span>
            </div>

        </div>

    </section>

</main>

{{-- إظهار/إخفاء كلمة المرور + showToast (كان مكرر داخل الصفحة، صار بملف مشترك) --}}
<script src="{{ asset('js/auth.js') }}"></script>

<script>
// =====================================================
// 2. ربط الفورم بـ API والبيانات الأساسية
// =====================================================

const API_BASE_URL = @json(url('/api'));

const signupForm = document.getElementById('signupForm');
const submitBtn = signupForm.querySelector('.login-button');

const OLD_VALUES = {
    inclination_id: @json(old('inclination_id', '')),
    major_id: @json(old('major_id', '')),
    academic_level: @json(old('academic_level', ''))
};

const inclinationSelect = document.getElementById('inclination_id');
const universitySelect = document.getElementById('university_id');
const majorSelect = document.getElementById('major_id');


// =====================================================
// استرجاع المستوى الدراسي القديم
// =====================================================

if (OLD_VALUES.academic_level) {
    const academicLevelSelect = document.getElementById('academic_level');

    if (academicLevelSelect) {
        academicLevelSelect.value = OLD_VALUES.academic_level;
    }
}


// =====================================================
// Modal مركزي للتنبيهات
// =====================================================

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

    nsModalOverlay
        .querySelector('.ns-modal-btn')
        .addEventListener('click', hideNsModal);

    nsModalOverlay.addEventListener('click', function (e) {
        if (e.target === nsModalOverlay) {
            hideNsModal();
        }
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

    nsModalOverlay.querySelector('.ns-modal-icon').innerHTML =
        NS_MODAL_ICONS[type] || NS_MODAL_ICONS.info;

    nsModalOverlay.querySelector('.ns-modal-title').textContent =
        title || titles[type] || titles.info;

    nsModalOverlay.querySelector('.ns-modal-text').textContent = message;

    nsModalOverlay.classList.add('show');

    document.body.style.overflow = 'hidden';
}

function hideNsModal() {
    if (!nsModalOverlay) return;

    nsModalOverlay.classList.remove('show');
    document.body.style.overflow = '';
}


// =====================================================
// تحميل الميول من API
// =====================================================

async function loadInitialLookups() {
    try {
        const response = await fetch(
            `${API_BASE_URL}/lookups/inclinations`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const result = await response.json();

        if (!response.ok || result.status !== 'success') {
            throw new Error('Failed to load inclinations');
        }

        inclinationSelect.innerHTML =
            '<option value="">-- اختر الميول --</option>';

        result.data.forEach(item => {
            const option = document.createElement('option');

            option.value = item.id;
            option.textContent = item.name;

            if (item.description) {
                option.dataset.description = item.description;
            }

            inclinationSelect.appendChild(option);
        });

        if (OLD_VALUES.inclination_id) {
            inclinationSelect.value = OLD_VALUES.inclination_id;
        }

    } catch (error) {
        console.error('Failed to load inclinations:', error);

        inclinationSelect.innerHTML =
            '<option value="">تعذّر تحميل الميول</option>';

        showAlert(
            'تعذّر تحميل الميول من السيرفر. حاول تحديث الصفحة.',
            'error'
        );
    }
}


// =====================================================
// تحميل التخصصات حسب الجامعة
// =====================================================

universitySelect.addEventListener('change', async function () {

    const universityId = this.value;

    majorSelect.innerHTML =
        '<option value="">-- اختر التخصص --</option>';

    if (!universityId) {
        majorSelect.disabled = true;

        majorSelect.innerHTML =
            '<option value="">-- اختر الجامعة أولاً --</option>';

        return;
    }

    try {

        majorSelect.disabled = true;

        majorSelect.innerHTML =
            '<option value="">جاري تحميل التخصصات...</option>';

        const response = await fetch(
            `${API_BASE_URL}/lookups/universities/${universityId}/majors`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const result = await response.json();

        if (response.ok && result.status === 'success') {

            majorSelect.innerHTML =
                '<option value="">-- اختر التخصص --</option>';

            if (result.data.length === 0) {

                majorSelect.innerHTML =
                    '<option value="">لا توجد تخصصات متاحة لهذه الجامعة</option>';

                return;
            }

            result.data.forEach(major => {

                const option = document.createElement('option');

                option.value = major.id;
                option.textContent = major.title;

                majorSelect.appendChild(option);
            });

            majorSelect.disabled = false;

        } else {
            throw new Error('majors lookup failed');
        }

    } catch (error) {

        console.error('Failed to load majors:', error);

        majorSelect.disabled = true;

        majorSelect.innerHTML =
            '<option value="">تعذّر تحميل التخصصات. حاول مرة أخرى.</option>';
    }

    if (OLD_VALUES.major_id) {
        majorSelect.value = OLD_VALUES.major_id;
    }
});


// =====================================================
// تحميل البيانات عند فتح الصفحة
// =====================================================

document.addEventListener('DOMContentLoaded', function () {

    loadInitialLookups();

    if (universitySelect.value) {
        universitySelect.dispatchEvent(
            new Event('change', { bubbles: true })
        );
    }
});


// =====================================================
// تسجيل الحساب — فورم عادي POST + CSRF
// =====================================================

signupForm.addEventListener('submit', function () {

    submitBtn.disabled = true;

    submitBtn.innerHTML =
        '<span>جارٍ الإنشاء...</span>';
});

</script>

</body>
</html>
