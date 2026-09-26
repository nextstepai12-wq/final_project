@extends('layouts.app')

@section('title', 'تعيين كلمة المرور — NextStep AI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        /* إخفاء الهيدر والنافبار والفوتر القادمين من القالب الرئيسي layouts.app */
        header, nav, footer, .navbar, .main-header, #header, #navbar {
            display: none !important;
        }

        /* تنسيق زر العين لإظهار/إخفاء كلمة المرور */
        .password-toggle-btn {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
            z-index: 3;
        }

        .password-toggle-btn:hover {
            color: #94a3b8;
        }

        /* ترك مساحة يسار الحقل لزر العين حتى لا يتداخل مع النص */
        .form-input.with-toggle {
            padding-left: 42px !important;
        }
    </style>
@endpush

@section('content')
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- LEFT — SET PASSWORD FORM -->
    <section class="auth-form-side">
        <div class="login-content">

            <div class="welcome">
                <h1>تعيين كلمة المرور 🔐</h1>
                <p>أكمل بياناتك لإنشاء حسابك والانضمام إلى المؤسسة</p>
            </div>

            {{-- رسالة الخطأ من الجلسة كما هي --}}
            @if(session('error'))
                <div style="background: #FDEDEE; color: #C62828; padding: 10px 14px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('organization.invitation.password.set', $token) }}" class="login-form">
                @csrf

                {{-- حقل الاسم الكامل إذا لم يكن محدداً مسبقاً --}}
                @unless($invitation->name)
                <div class="form-group">
                    <label class="form-label" for="name">الاسم الكامل</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            class="form-input"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="أدخل اسمك الكامل"
                            required
                            autofocus
                        >
                    </div>
                    @error('name')
                        <div style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
                @endunless

                {{-- حقل كلمة المرور مع زر العين --}}
                <div class="form-group">
                    <label class="form-label" for="password">كلمة المرور</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            class="form-input with-toggle"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            @if($invitation->name) autofocus @endif
                        >
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password', this)" title="إظهار / إخفاء كلمة المرور">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" width="18" height="18">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- حقل تأكيد كلمة المرور مع زر العين --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            class="form-input with-toggle"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="••••••••"
                            required
                        >
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', this)" title="إظهار / إخفاء كلمة المرور">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" width="18" height="18">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- زر الإرسال --}}
                <button type="submit" class="login-button">
                    <span>إنشاء الحساب والانضمام <span aria-hidden="true">←</span></span>
                </button>

            </form>

        </div>
    </section>

    <!-- RIGHT — NEXTSTEP HERO -->
    <section class="auth-hero">
        <div class="hero-brand">
            <div class="brand-wordmark">
                <span class="brand-next">NextStep</span><span class="brand-ai">AI</span>
            </div>
        </div>

        <div class="hero-copy">
            <h2 class="hero-title">
                انضم إلى فريقك
                <span class="blue">بخطوة وحدة بسيطة</span>
            </h2>
            <p class="hero-description">
                عيّن كلمة المرور الخاصة بحسابك وابدأ مسارك مع المؤسسة في بيئة NextStep AI الذكية والمتطورة.
            </p>
        </div>

        <div class="logo-stage" aria-hidden="true">
            <span class="orbit orbit-one"></span>
            <span class="orbit orbit-two"></span>
            <span class="podium podium-back"></span>
            <span class="podium podium-front"></span>
            <span class="logo-halo"></span>
            <img src="{{ asset('assets/img/logo.png') }}" alt="NextStep AI Logo" class="nextstep-logo-img">
        </div>

        <div class="hero-features">
            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="11" width="18" height="10" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <span class="feature-title">حساب آمن</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <span class="feature-title">فريق العمل</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="8"/>
                        <path d="M12 8v5l3 2"/>
                    </svg>
                </div>
                <span class="feature-title">وصول فوري</span>
            </div>
        </div>
    </section>

</main>

<script>
    // دالة تبديل إظهار / إخفاء كلمة المرور
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" width="18" height="18">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
            `;
        } else {
            input.type = 'password';
            btn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" width="18" height="18">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            `;
        }
    }
</script>
@endsection
