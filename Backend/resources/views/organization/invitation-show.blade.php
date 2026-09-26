@extends('layouts.app')

@section('title', 'دعوة للانضمام — NextStep AI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        /* إخفاء الفوتر والنافبار القادمين من القالب الرئيسي layouts.app */
        footer, header, nav {
            display: none !important;
        }

        /* تنسيق مخصص لبطاقة تفاصيل الدعوة لتنسجم مع قالب الـ auth */
        .invitation-details-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            text-align: right;
        }

        .invitation-details-box p {
            margin: 6px 0;
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .invitation-details-box strong {
            color: #38bdf8;
        }

        .invitation-details-box .expiry-date {
            color: #94a3b8;
            font-size: 0.85rem;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
@endpush

@section('content')
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- LEFT — ACCEPT INVITATION FORM -->
    <section class="auth-form-side">
        <div class="login-content">

            <div class="welcome">
                <h1>دعوة للانضمام 🚀</h1>
                @if($invitation->name)
                    <p>مرحباً بك، <strong>{{ $invitation->name }}</strong></p>
                @else
                    <p>تمت دعوتك رسمياً للانضمام إلى مساحة العمل في NextStep AI</p>
                @endif
            </div>

            {{-- صندوق تفاصيل الدعوة --}}
            <div class="invitation-details-box">
                <p>
                    تمت دعوتك للانضمام
                    @if($invitation->role)
                        بصفة <strong>{{ $invitation->role }}</strong>
                    @endif
                </p>

                @if($invitation->expires_at)
                    <div class="expiry-date">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span>هذه الدعوة صالحة حتى: {{ $invitation->expires_at?->format('Y-m-d H:i') }}</span>
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('organization.invitation.accept', $token) }}" class="login-form">
                @csrf

                <button type="submit" class="login-button">
                    <span>قبول الدعوة والانضمام <span aria-hidden="true">←</span></span>
                </button>

                <p class="signup-text">
                    <a href="{{ url('/') }}">العودة للصفحة الرئيسية</a>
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
                انضم إلى فريقك
                <span class="blue">وابدأ رحلتك الآن</span>
            </h2>
            <p class="hero-description">
                تمت دعوتك لمساحة العمل المشتركة. بالضغط على قبول الدعوة
                ستتمكن من الوصول لكافة أدوات ومسارات NextStep AI.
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
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <span class="feature-title">صلاحيات مخصصة</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                </div>
                <span class="feature-title">وصول فوري</span>
            </div>
        </div>
    </section>

</main>
@endsection
