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
    <link rel="stylesheet" href="{{ asset('css/auth-extra.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-updates.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>

<<<<<<< HEAD
<body>

<!-- ======================= HEADER ======================= -->
@include('partials.navbar') <!-- Assuming this exists from app layout -->
=======
@section('css')
<link href="{{ asset('Front_end/css/signup.css') }}" rel="stylesheet">
<style>
  .text-danger { color: #e3342f; font-size: 12px; margin-top: 5px; }
  .alert-danger { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
</style>
@endsection

@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">
      <img src="{{ asset('Front_end/assets/logo.png') }}" alt="NextStep AI" class="brand-logo" style="width:38px;">
      <div class="brand-text">NextStep <span>AI</span></div>
    </div>
    <div class="auth-badge">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/><path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/></svg>
      حساب طالب
    </div>
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d

<!-- BACKGROUND -->
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <section class="auth-form-side">

        <div class="login-content">

            <div class="welcome">
                <h1>أنشئ حسابك ✨</h1>
                <p id="trackGoal">اختر مسارك، واكتشف مسارك الجامعي أو المهني المناسب</p>
            </div>

            @if(session('error'))
                <div style="background:#fdeced;color:#c62828;padding:12px;border-radius:8px;margin-bottom:16px;">
                    {{ session('error') }}
                </div>
            @endif

            <form id="signupForm" class="login-form" action="{{ url('/register') }}" method="POST">
                @csrf

                <!-- اختيار المسار -->
                <div class="form-group">
                    <label class="form-label">اختر مسارك</label>
                    <div class="type-toggle">
                        <button type="button" class="type-btn {{ old('student_type', 'new_student') == 'new_student' ? 'active' : '' }}" data-track="new_student">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/><path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/></svg>
                            طالب جديد
                        </button>
                        <button type="button" class="type-btn {{ old('student_type') == 'university_student' ? 'active' : '' }}" data-track="university_student">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
                            طالب جامعي
                        </button>
                    </div>
                    <input type="hidden" id="track" name="student_type" value="{{ old('student_type', 'new_student') }}">
                </div>

                <!-- الاسم + رقم الهاتف -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="name">الاسم الكامل</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            </span>
                            <input type="text" class="form-input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="أدخل اسمك الكامل" required>
                        </div>
                        @error('name') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">رقم الهاتف</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.6a2 2 0 0 1-.45 2.11L8.09 9.62a16 16 0 0 0 6 6l1.19-1.19a2 2 0 0 1 2.11-.45c.83.29 1.7.5 2.6.62A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <input type="tel" class="form-input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="05xxxxxxxx" required>
                        </div>
                        @error('phone') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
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
                            <input type="email" class="form-input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="example@email.com" required>
                        </div>
                        @error('email') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="city">المدينة <span class="optional">(اختياري)</span></label>
                        <select class="form-input" id="city" name="city">
                            <option value="">-- اختر المدينة --</option>
                            <option value="نابلس" {{ old('city') == 'نابلس' ? 'selected' : '' }}>نابلس</option>
                            <option value="رام الله" {{ old('city') == 'رام الله' ? 'selected' : '' }}>رام الله</option>
                            <option value="الخليل" {{ old('city') == 'الخليل' ? 'selected' : '' }}>الخليل</option>
                            <option value="جنين" {{ old('city') == 'جنين' ? 'selected' : '' }}>جنين</option>
                            <option value="بيت لحم" {{ old('city') == 'بيت لحم' ? 'selected' : '' }}>بيت لحم</option>
                        </select>
                        @error('city') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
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
                            <input type="password" class="form-input @error('password') is-invalid @enderror" id="password" name="password" placeholder="كلمة المرور الجديدة" required minlength="8">
                            <button type="button" class="password-toggle toggle-password" data-target="password" aria-label="إظهار كلمة المرور">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/><circle cx="12" cy="12" r="2.5"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="display:none;"><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 102.8 2.8"/><path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.7-2 3.1-3.5 4.2M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4"/></svg>
                            </button>
                        </div>
                        @error('password') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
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
                <div class="conditional-fields" data-show-for="new_student" style="display: {{ old('student_type', 'new_student') == 'new_student' ? 'block' : 'none' }};">

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="high_school_branch_id">الفرع الدراسي</label>
                            <select class="form-input @error('high_school_branch_id') is-invalid @enderror" id="high_school_branch_id" name="high_school_branch_id">
                                <option value="">-- اختر الفرع --</option>
                                @if(isset($branches))
                                  @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('high_school_branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                  @endforeach
                                @endif
                            </select>
                            @error('high_school_branch_id') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="high_school_score">المعدل</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2l2.9 6.3L22 9l-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7.1-.7z"/></svg>
                                </span>
                                <input type="number" class="form-input @error('high_school_score') is-invalid @enderror" id="high_school_score" name="high_school_score" value="{{ old('high_school_score') }}" placeholder="95.0" min="0" max="100" step="0.1">
                            </div>
                            @error('high_school_score') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="preferred_degree_type">تفضيل الدرجة العلمية</label>
                            <select class="form-input @error('preferred_degree_type') is-invalid @enderror" id="preferred_degree_type" name="preferred_degree_type">
                                <option value="not_sure" {{ old('preferred_degree_type', 'not_sure') == 'not_sure' ? 'selected' : '' }}>ليس لدي فكرة (الكل)</option>
                                <option value="bachelor" {{ old('preferred_degree_type') == 'bachelor' ? 'selected' : '' }}>بكالوريوس</option>
                                <option value="diploma" {{ old('preferred_degree_type') == 'diploma' ? 'selected' : '' }}>دبلوم</option>
                            </select>
                            @error('preferred_degree_type') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="age">العمر</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </span>
                                <input type="number" class="form-input @error('age') is-invalid @enderror" id="age" name="age" value="{{ old('age') }}" placeholder="20" min="14" max="60">
                            </div>
                            @error('age') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- حقل الميول الديناميكي: يتم تحميله عبر AJAX بناءً على الفرع والمعدل وتفضيل الدرجة -->
                    <div class="form-group">
                        <label class="form-label" for="inclination_id">
                            الميول الأكاديمية
                            <span id="inclinationHint" style="font-size: 11px; color: #888; font-weight: 400; margin-right: 6px;"></span>
                        </label>
                        <select
                            class="form-input @error('inclination_id') is-invalid @enderror"
                            id="inclination_id"
                            name="inclination_id"
                        >
                            <option value="">-- اختر الفرع والمعدل أولاً --</option>
                        </select>
                        @error('inclination_id') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                    </div>

                </div>

                <!-- ======= مسار: طالب جامعي ======= -->
                <div class="conditional-fields" data-show-for="university_student" style="display: {{ old('student_type') == 'university_student' ? 'block' : 'none' }};">

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="university_id">الجامعة الحالية</label>
                            <select class="form-input @error('university_id') is-invalid @enderror" id="university_id" name="university_id">
                                <option value="">-- اختر الجامعة --</option>
                                @if(isset($universities))
                                  @foreach($universities as $university)
                                    <option value="{{ $university->id }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>{{ $university->name }}</option>
                                  @endforeach
                                @endif
                            </select>
                            @error('university_id') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="major_id">التخصص الحالي</label>
                            <select class="form-input @error('major_id') is-invalid @enderror" id="major_id" name="major_id">
                                <option value="">-- اختر التخصص --</option>
                            </select>
                            @error('major_id') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="academic_level">السنة الدراسية / المستوى</label>
                            <select class="form-input @error('academic_level') is-invalid @enderror" id="academic_level" name="academic_level">
                                <option value="">-- اختر المستوى --</option>
                                <option value="السنة الأولى" {{ old('academic_level') == 'السنة الأولى' ? 'selected' : '' }}>السنة الأولى</option>
                                <option value="السنة الثانية" {{ old('academic_level') == 'السنة الثانية' ? 'selected' : '' }}>السنة الثانية</option>
                                <option value="السنة الثالثة" {{ old('academic_level') == 'السنة الثالثة' ? 'selected' : '' }}>السنة الثالثة</option>
                                <option value="السنة الرابعة" {{ old('academic_level') == 'السنة الرابعة' ? 'selected' : '' }}>السنة الرابعة</option>
                                <option value="السنة الخامسة فأكثر" {{ old('academic_level') == 'السنة الخامسة فأكثر' ? 'selected' : '' }}>السنة الخامسة فأكثر</option>
                            </select>
                            @error('academic_level') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="gpa">المعدل التراكمي <span class="optional">(اختياري)</span></label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2l2.9 6.3L22 9l-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7.1-.7z"/></svg>
                                </span>
                                <input type="number" class="form-input @error('gpa') is-invalid @enderror" id="gpa" name="gpa" value="{{ old('gpa') }}" placeholder="3.2" min="0" max="4" step="0.01">
                            </div>
                            @error('gpa') <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div> @enderror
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
            <img src="{{ asset('assets/logo.png') }}" alt="" class="nextstep-logo-img">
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

<script>
// =====================================================
// 1. التبديل بين مسار طالب جديد / طالب جامعي
// =====================================================
const trackBtns = document.querySelectorAll('.type-btn');
const trackInput = document.getElementById('track');
const trackGoalText = document.getElementById('trackGoal');

const newStudentFields = document.querySelector('.conditional-fields[data-show-for="new_student"]');
const universityFields = document.querySelector('.conditional-fields[data-show-for="university_student"]');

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

// Initialize based on old input
const initialTrack = trackInput.value;
if(initialTrack === 'new_student') {
    setRequiredWithin(newStudentFields, true);
    setRequiredWithin(universityFields, false);
} else {
    setRequiredWithin(newStudentFields, false);
    setRequiredWithin(universityFields, true);
}

trackBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        trackBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const track = btn.dataset.track;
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
    });
});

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

        btn.setAttribute('aria-label', isHidden ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
    });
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
        majorSelect.innerHTML = '<option value="">-- اختر الجامعة أولاً --</option>';
        return;
    }

    try {
        majorSelect.innerHTML = '<option value="">جاري تحميل التخصصات...</option>';

        const response = await fetch(`/api/lookups/universities/${universityId}/majors`);
        const result = await response.json();

        if (response.ok && result.status === 'success') {
            majorSelect.innerHTML = '<option value="">-- اختر التخصص --</option>';

            if (result.data.length === 0) {
                majorSelect.innerHTML = '<option value="">لا توجد تخصصات متاحة لهذه الجامعة</option>';
                return;
            }

            result.data.forEach(major => {
                const selected = "{{ old('major_id') }}" == major.id ? "selected" : "";
                majorSelect.innerHTML += `<option value="${major.id}" ${selected}>${major.title}</option>`;
            });
        }
    } catch (err) {
        majorSelect.innerHTML = '<option value="">-- خطأ في التحميل --</option>';
    }
});

// Trigger change on load if old value exists
if("{{ old('university_id') }}") {
    universitySelect.dispatchEvent(new Event('change'));
}

// =====================================================
// 5. تحميل الميول الأكاديمية ديناميكياً بناءً على الفرع والمعدل وتفضيل الدرجة
// =====================================================
const branchSelect = document.getElementById('high_school_branch_id');
const scoreInput = document.getElementById('high_school_score');
const degreeSelect = document.getElementById('preferred_degree_type');
const inclinationSelect = document.getElementById('inclination_id');
const inclinationHint = document.getElementById('inclinationHint');

let inclinationDebounce = null;

async function loadEligibleInterests() {
    const branchId = branchSelect ? branchSelect.value : '';
    const score = scoreInput ? scoreInput.value : '';
    const degreeType = degreeSelect ? degreeSelect.value : 'not_sure';

    // لا نقوم بالبحث إذا لم يتم اختيار الفرع والمعدل
    if (!branchId || !score) {
        inclinationSelect.innerHTML = '<option value="">-- اختر الفرع والمعدل أولاً --</option>';
        if (inclinationHint) inclinationHint.textContent = '';
        return;
    }

    inclinationSelect.innerHTML = '<option value="">جاري تحميل الميول المتاحة...</option>';
    if (inclinationHint) inclinationHint.textContent = '';

    try {
        const params = new URLSearchParams({
            branch_id: branchId,
            score: score,
            degree_type: degreeType
        });

        const response = await fetch(`/api/lookups/eligible-interests?${params.toString()}`);
        const result = await response.json();

        if (response.ok && result.status === 'success') {
            if (result.data.length === 0) {
                inclinationSelect.innerHTML = '<option value="">لا توجد ميول متاحة لمعاييرك الحالية</option>';
                if (inclinationHint) inclinationHint.textContent = '⚠️ جرب تغيير المعدل أو تفضيل الدرجة';
                return;
            }

            inclinationSelect.innerHTML = '<option value="">-- اختر الميول --</option>';
            const oldVal = "{{ old('inclination_id') }}";
            result.data.forEach(interest => {
                const selected = oldVal == interest.id ? 'selected' : '';
                inclinationSelect.innerHTML += `<option value="${interest.id}" ${selected}>${interest.name}</option>`;
            });

            if (inclinationHint) inclinationHint.textContent = `(${result.data.length} ميول متاحة)`;
        }
    } catch (err) {
        inclinationSelect.innerHTML = '<option value="">-- خطأ في التحميل --</option>';
        console.error('Error loading eligible interests:', err);
    }
}

// مراقبة تغيير الفرع وتفضيل الدرجة (يحمل فوراً)
if (branchSelect) branchSelect.addEventListener('change', loadEligibleInterests);
if (degreeSelect) degreeSelect.addEventListener('change', loadEligibleInterests);

// مراقبة تغيير المعدل (مع تأخير 500ms لتجنب طلبات زائدة أثناء الكتابة)
if (scoreInput) {
    scoreInput.addEventListener('input', () => {
        clearTimeout(inclinationDebounce);
        inclinationDebounce = setTimeout(loadEligibleInterests, 500);
    });
}

// تحميل تلقائي عند فتح الصفحة إذا كانت القيم موجودة مسبقاً (مثل old input)
if (branchSelect && branchSelect.value && scoreInput && scoreInput.value) {
    loadEligibleInterests();
}
</script>

</body>
</html>
