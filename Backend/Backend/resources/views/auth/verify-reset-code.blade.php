@extends('layouts.app')

@section('title', 'التحقق من الكود — NextStep AI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        .otp-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            direction: ltr;
            margin-bottom: 12px;
        }
        .otp-box {
            width: 46px;
            height: 52px;
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            border: 1.5px solid #E1E4E8;
            border-radius: 10px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            font-family: 'Poppins', sans-serif;
            background: #fff;
        }
        .otp-box:focus {
            border-color: #1C8F63;
            box-shadow: 0 0 0 3px rgba(28,143,99,0.12);
        }
        .otp-box.filled {
            border-color: #1C8F63;
        }
        .otp-timer {
            text-align: center;
            font-size: 13px;
            color: #6B7280;
            margin-bottom: 20px;
        }
        .otp-timer span {
            font-weight: 700;
            color: #1C8F63;
            font-family: 'Poppins', sans-serif;
        }
        .btn-resend-link {
            background: none;
            border: none;
            color: #1C8F63;
            font-weight: 700;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
            font-size: 13px;
        }
        .btn-resend-link:disabled {
            color: #9CA3AF;
            cursor: not-allowed;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
<div class="auth-bg">
    <div class="auth-grid"></div>
</div>

<main class="auth-shell">

    <!-- LEFT — VERIFY FORM -->
    <section class="auth-form-side">
        <div class="login-content">

            <div class="welcome">
                <h1>التحقق من الكود 📩</h1>
                <p id="codeSubtitle">أرسلنا كود مكوّن من 6 أرقام إلى بريدك الإلكتروني، يرجى إدخاله بالأسفل</p>
            </div>

            <div id="verifyAlert" style="display:none;padding:10px 14px;border-radius:8px;margin-bottom:15px;"></div>

            <form id="verifyForm" class="login-form">
                @csrf

                <div class="form-group">
                    <div class="otp-group" id="otpGroup">
                        <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="0" autofocus>
                        <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="1">
                        <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="2">
                        <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="3">
                        <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="4">
                        <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="5">
                    </div>
                </div>

                <p class="otp-timer" id="otpTimer">الكود صالح لمدة <span id="timerDisplay">02:00</span></p>

                <button type="submit" class="login-button" id="verifyBtn">
                    <span>تحقق من الكود <span aria-hidden="true">←</span></span>
                </button>

                <p class="signup-text" style="margin-top: 15px;">
                    لم يصلك الكود؟
                    <button type="button" class="btn-resend-link" id="resendBtn" disabled>إعادة إرسال الكود</button>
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
                خطوة واحدة تفصلك
                <span class="blue">عن حسابك</span>
            </h2>
            <p class="hero-description">
                أدخلي الكود المكون من 6 أرقام للتحقق من ملكيتك للبريد الإلكتروني وتعيين كلمة مرور جديدة.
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
                <span class="feature-title">تشفير كامل</span>
            </div>

            <div class="feature">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <span class="feature-title">كود مؤقت</span>
            </div>
        </div>
    </section>

</main>

@push('scripts')
<script>
    const API_BASE_URL = @json(url('/api'));
    const CODE_VALIDITY_SECONDS = 120;

    const urlParams = new URLSearchParams(window.location.search);
    const email = urlParams.get('email');

    const codeSubtitle = document.getElementById('codeSubtitle');
    if (email) {
        codeSubtitle.textContent = `أرسلنا كود مكوّن من 6 أرقام إلى ${email}، يرجى إدخاله بالأسفل`;
    }

    const verifyForm = document.getElementById('verifyForm');
    const verifyAlert = document.getElementById('verifyAlert');
    const resendBtn = document.getElementById('resendBtn');
    const verifyBtn = document.getElementById('verifyBtn');
    const timerDisplay = document.getElementById('timerDisplay');
    const otpTimer = document.getElementById('otpTimer');

    function showAlert(message, type) {
        verifyAlert.textContent = message;
        verifyAlert.style.display = 'block';
        if (type === 'error') {
            verifyAlert.style.background = '#FDEDEE';
            verifyAlert.style.color = '#C62828';
        } else {
            verifyAlert.style.background = 'rgba(75,230,176,0.12)';
            verifyAlert.style.color = '#1C8F63';
        }
    }

    const otpBoxes = Array.from(document.querySelectorAll('.otp-box'));

    otpBoxes.forEach((box, i) => {
        box.addEventListener('input', () => {
            box.value = box.value.replace(/[^0-9]/g, '').slice(0, 1);
            box.classList.toggle('filled', box.value !== '');
            if (box.value && i < otpBoxes.length - 1) {
                otpBoxes[i + 1].focus();
            }
        });

        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !box.value && i > 0) {
                otpBoxes[i - 1].focus();
            }
        });

        box.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
            if (!pasted) return;
            pasted.split('').forEach((digit, idx) => {
                if (otpBoxes[idx]) {
                    otpBoxes[idx].value = digit;
                    otpBoxes[idx].classList.add('filled');
                }
            });
            const nextIndex = Math.min(pasted.length, otpBoxes.length - 1);
            otpBoxes[nextIndex].focus();
        });
    });

    function getCode() {
        return otpBoxes.map(b => b.value).join('');
    }

    let remaining = CODE_VALIDITY_SECONDS;
    let intervalId = null;

    function formatTime(sec) {
        const m = String(Math.floor(sec / 60)).padStart(2, '0');
        const s = String(sec % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    function startTimer() {
        remaining = CODE_VALIDITY_SECONDS;
        resendBtn.disabled = true;
        otpTimer.style.display = 'block';
        timerDisplay.textContent = formatTime(remaining);

        clearInterval(intervalId);
        intervalId = setInterval(() => {
            remaining--;
            timerDisplay.textContent = formatTime(remaining);
            if (remaining <= 0) {
                clearInterval(intervalId);
                otpTimer.innerHTML = 'انتهت صلاحية الكود، يمكنك إعادة الإرسال الآن.';
                resendBtn.disabled = false;
            }
        }, 1000);
    }

    startTimer();

    resendBtn.addEventListener('click', async function () {
        if (!email) {
            showAlert('تعذر تحديد البريد الإلكتروني، يرجى العودة لصفحة الاسترجاع.', 'error');
            return;
        }

        resendBtn.disabled = true;
        verifyAlert.style.display = 'none';

        try {
            const response = await fetch(`${API_BASE_URL}/forgot-password`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email }),
            });
            const data = await response.json();

            if (response.ok && data.status === 'success') {
                showAlert('تم إعادة إرسال الكود بنجاح', 'success');
                otpBoxes.forEach(b => { b.value = ''; b.classList.remove('filled'); });
                otpBoxes[0].focus();
                startTimer();
            } else {
                showAlert(data.message || 'تعذر إعادة إرسال الكود، حاول لاحقاً', 'error');
                resendBtn.disabled = false;
            }
        } catch (err) {
            showAlert('تعذر الاتصال بالسيرفر. تأكد أن الباك إند يعمل.', 'error');
            resendBtn.disabled = false;
        }
    });

    verifyForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const code = getCode();
        if (code.length !== 6) {
            showAlert('يرجى إدخال الكود كاملاً (6 أرقام)', 'error');
            return;
        }

        verifyBtn.disabled = true;
        const originalContent = verifyBtn.innerHTML;
        verifyBtn.textContent = 'جارٍ التحقق...';
        verifyAlert.style.display = 'none';

        try {
            const response = await fetch(`${API_BASE_URL}/verify-reset-code`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email, code }),
            });

            const data = await response.json();
            const resetToken = data.token || (data.data && data.data.token);

            if (response.ok && data.status === 'success' && resetToken) {
                showAlert('تم التحقق من الكود بنجاح! جارٍ التحويل...', 'success');
                clearInterval(intervalId);
                setTimeout(() => {
                    window.location.href = `{{ route('reset-password') }}?token=${encodeURIComponent(resetToken)}&email=${encodeURIComponent(email)}`;
                }, 1000);
            } else {
                showAlert(data.message || 'الكود غير صحيح أو منتهي الصلاحية', 'error');
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = originalContent;
            }
        } catch (err) {
            showAlert('تعذر الاتصال بالسيرفر. تأكد أن الباك إند يعمل.', 'error');
            verifyBtn.disabled = false;
            verifyBtn.innerHTML = originalContent;
        }
    });
</script>
@endpush
@endsection
