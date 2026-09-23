@extends('layouts.app')

@section('title', 'نسيت كلمة المرور — NextStep AI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        /* إخفاء الفوتر القادم من القالب الرئيسي layouts.app */
        footer {
            display: none !important;
        }
    </style>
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

            {{-- هذا الـ div بيستخدمه الـ JS لعرض رسائل النجاح/الخطأ القادمة من الـ API --}}
            <div id="forgotAlert" style="display:none;padding:10px 14px;border-radius:8px;margin-bottom:15px;"></div>

            <form method="POST" id="forgotPasswordForm" class="login-form">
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
                            class="form-input"
                            id="email"
                            name="email"
                            placeholder="example@email.com"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <button type="submit" class="login-button" id="forgotSubmitBtn">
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

<script>
    const API_BASE_URL = @json(url('/api'));

    const forgotForm = document.getElementById('forgotPasswordForm');
    const forgotAlert = document.getElementById('forgotAlert');
    const forgotSubmitBtn = document.getElementById('forgotSubmitBtn');
    const emailInput = document.getElementById('email');

    function showForgotAlert(message, type) {
        forgotAlert.textContent = message;
        forgotAlert.style.display = 'block';
        if (type === 'error') {
            forgotAlert.style.background = '#FDEDEE';
            forgotAlert.style.color = '#C62828';
        } else {
            forgotAlert.style.background = 'rgba(75,230,176,0.12)';
            forgotAlert.style.color = '#1C8F63';
        }
    }

    forgotForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const email = emailInput.value.trim();
        if (!email) {
            showForgotAlert('يرجى إدخال البريد الإلكتروني.', 'error');
            return;
        }

        forgotSubmitBtn.disabled = true;
        const originalContent = forgotSubmitBtn.innerHTML;
        forgotSubmitBtn.textContent = 'جارٍ الإرسال...';
        forgotAlert.style.display = 'none';

        try {
            const response = await fetch(`${API_BASE_URL}/forgot-password`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ email }),
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                showForgotAlert(data.message || 'تم إرسال الكود إلى بريدك الإلكتروني', 'success');
                setTimeout(() => {
                    window.location.href =
                        `{{ route('verify-reset-code') }}?email=${encodeURIComponent(email)}`;
                }, 900);
            } else {
                showForgotAlert(data.message || 'تعذر إرسال الكود، حاول لاحقاً', 'error');
                forgotSubmitBtn.disabled = false;
                forgotSubmitBtn.innerHTML = originalContent;
            }
        } catch (err) {
            showForgotAlert('تعذر الاتصال بالسيرفر. تأكد إنه الباك اند شغال.', 'error');
            console.error('Forgot password error:', err);
            forgotSubmitBtn.disabled = false;
            forgotSubmitBtn.innerHTML = originalContent;
        }
    });
</script>
@endsection
