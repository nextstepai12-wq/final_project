@extends('layouts.app')

@section('title', 'نسيت كلمة المرور — NextStep AI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-extra.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-updates.css') }}">
@endpush

@section('content')
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- LEFT — FORGOT PASSWORD FORM -->
    <section class="auth-form-side">
        <div class="login-content">

            <div class="welcome">
                <h1>نسيتِ كلمة المرور؟ 🔑</h1>
                <p>أدخلي بريدك الإلكتروني المسجّل وسنرسل لكِ كوداً لإعادة تعيين كلمة المرور</p>
            </div>

            {{-- رسائل التنبيه والخطأ من Session و Validation --}}
            @if (session('status'))
                <div class="alert alert-success" style="background: rgba(75,230,176,0.12); color: #1C8F63; padding: 10px 14px; border-radius: 8px; margin-bottom: 15px;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="background: #FDEDEE; color: #C62828; padding: 10px 14px; border-radius: 8px; margin-bottom: 15px;">
                    {{ $errors->first() }}
                </div>
            @endif

<form method="POST" action="{{ route('forgot-password.send') }}" class="login-form">
                @csrf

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
                            class="form-input @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <span>إرسال الكود <span aria-hidden="true">←</span></span>
                </button>

                <p class="signup-text">
                    تذكرتِ كلمة المرور؟
                    <a href="{{ route('login') }}">تسجيل الدخول</a>
                </p>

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
                استعيد وصولك
                <span class="blue">بخطوة وحدة بسيطة</span>
            </h2>
            <p class="hero-description">
                رح نرسل كود تحقق على بريدك، وبتقدري بعدها تعيّني
                كلمة مرور جديدة والرجوع لمسارك الدراسي فوراً.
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
                <span class="feature-title">استرجاع آمن</span>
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
