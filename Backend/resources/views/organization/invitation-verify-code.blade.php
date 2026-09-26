@extends('layouts.app')

@section('title', 'التحقق من الكود — NextStep AI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        /* إخفاء الفوتر والقالب الرئيسي فقط لتبقى ألوان auth.css نقية */
        footer, header, nav {
            display: none !important;
        }
    </style>
@endpush

@section('content')
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- LEFT — VERIFY CODE FORM -->
    <section class="auth-form-side">
        <div class="login-content">

            <div class="welcome">
                <h1>أدخل كود التحقق 🔢</h1>
                <p>تم إرسال كود مكوّن من 6 أرقام إلى {{ $invitation->email }}</p>
            </div>

            {{-- رسائل التنبيه والخطأ بنفس ألوان القالب الأول --}}
            @if(session('status'))
                <div style="background: rgba(75,230,176,0.12); color: #1C8F63; padding: 10px 14px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #FDEDEE; color: #C62828; padding: 10px 14px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                    {{ session('error') }}
                </div>
            @endif

            {{-- فورم التحقق بنفس كلاسات الفورم الطبيعية في auth.css --}}
            <form method="POST" action="{{ route('organization.invitation.code.verify', $token) }}" class="login-form">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="code">كود التحقق</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            class="form-input"
                            id="code"
                            name="code"
                            maxlength="6"
                            placeholder="------"
                            style="text-align: center; letter-spacing: 8px; font-size: 22px; font-weight: bold; direction: ltr;"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <span>تحقق <span aria-hidden="true">←</span></span>
                </button>
            </form>

            {{-- زر إعادة إرسال الكود بتنسيق signup-text الطبيعي --}}
            <form method="POST" action="{{ route('organization.invitation.send-code', $token) }}" style="text-align: center; margin-top: 15px;">
                @csrf
                <p class="signup-text" style="margin: 0;">
                    لم يصلك الكود؟
                    <button type="submit" style="background: none; border: none; color: inherit; font: inherit; cursor: pointer; text-decoration: underline; padding: 0;">
                        إعادة إرسال الكود
                    </button>
                </p>
            </form>

            <p class="signup-text" style="margin-top: 15px;">
                <a href="{{ url('/') }}">العودة للصفحة الرئيسية</a>
            </p>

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
                تأكيد الهوية
                <span class="blue">بخطوة وحدة بسيطة</span>
            </h2>
            <p class="hero-description">
                أدخل رمز الأمان المرسل إلى بريدك الإلكتروني للتحقق
                من ملكية الحساب ومتابعة إعداد حسابك والانضمام للمؤسسة.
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
                <span class="feature-title">تحقق آمن</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="M22 6l-10 7L2 6"/>
                    </svg>
                </div>
                <span class="feature-title">كود عبر البريد</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="8"/>
                        <path d="M12 8v5l3 2"/>
                    </svg>
                </div>
                <span class="feature-title">رجوع سريع لحسابك</span>
            </div>
        </div>
    </section>

</main>
@endsection
