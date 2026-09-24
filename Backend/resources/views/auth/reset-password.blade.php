<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور — NextStep AI</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Links -->
    <link rel="stylesheet" href="../../css/app.css">
    <link rel="stylesheet" href="../../css/header.css">
    <link rel="stylesheet" href="../../css/auth.css">
    <link rel="stylesheet" href="../../css/footer.css">

    <style>
        /* تنسيق مخصص لصندوق التنبيه */
        #resetAlert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: none;
            transition: all 0.3s ease;
        }
    </style>
</head>

<body>

    <!-- ======================= HEADER ======================= -->
    <script src="../../js/header-index.js"></script>

    <!-- BACKGROUND -->
    <div class="auth-bg">
        <div class="auth-grid"></div>
    </div>

    <!-- MAIN CONTAINER -->
    <main class="auth-shell">

        <!-- =====================================================
             LEFT SIDE — RESET PASSWORD FORM
        ====================================================== -->
        <section class="auth-form-side">

            <div class="login-content">

                <div class="welcome">
                    <h1>إعادة تعيين كلمة المرور 🔒</h1>
                    <p>يرجى إدخال كلمة المرور الجديدة للوصول إلى حسابك على الأكاديمية</p>
                </div>

                <form id="resetForm" class="login-form">

                    <!-- البريد الإلكتروني (قراءة فقط للتأكيد) -->
                    <div class="form-group">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                            </span>
                            <input type="email" class="form-input" id="email" name="email" placeholder="example@email.com" required readonly>
                        </div>
                    </div>

                    <!-- كلمة المرور الجديدة -->
                    <div class="form-group">
                        <label class="form-label" for="password">كلمة المرور الجديدة</label>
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

                    <!-- تأكيد كلمة المرور -->
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>
                            </span>
                            <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" placeholder="أعيدي كتابة كلمة المرور" required minlength="8">
                            <button type="button" class="password-toggle toggle-password" data-target="password_confirmation" aria-label="إظهار كلمة المرور">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/><circle cx="12" cy="12" r="2.5"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" style="display:none;"><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 102.8 2.8"/><path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.7-2 3.1-3.5 4.2M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- قائمة المتطلبات -->
                    <div class="requirements-box">
                        <p class="req-title">متطلبات كلمة المرور:</p>
                        <ul style="list-style:none; margin:0; padding:0;">
                            <li class="requirement-item" id="reqLength">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                8 أحرف على الأقل
                            </li>
                            <li class="requirement-item" id="reqNumber">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                تحتوي على رقم واحد على الأقل
                            </li>
                            <li class="requirement-item" id="reqSymbol">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                تحتوي على رمز خاص (@#$%^&*)
                            </li>
                        </ul>
                    </div>

                    <button type="submit" class="login-button">
                        <span>حفظ كلمة المرور <span aria-hidden="true">←</span></span>
                    </button>

                    <p class="signup-text">
                        تذكرتِ كلمة المرور؟
                        <a href="{{ route('login') }}">تسجيل الدخول</a>
                    </p>

                </form>

            </div>

        </section>

        <!-- =====================================================
             RIGHT SIDE — HERO / BRANDING
        ====================================================== -->
        <section class="auth-hero">

            <div class="hero-brand">
                <div class="brand-wordmark">
                    <span class="brand-next">NextStep</span><span class="brand-ai">AI</span>
                </div>
            </div>

            <div class="hero-copy">


                <h2 class="hero-title">
                    كلمة مرور جديدة
                    <span class="blue">وحساب آمن من جديد</span>
                </h2>

                <p class="hero-description">
                    اختاري كلمة مرور قوية وسهلة تتذكريها، وارجعي فوراً لمتابعة توصياتك ومسارك الدراسي.
                </p>
            </div>

            <div class="logo-stage" aria-hidden="true">
                <span class="orbit orbit-one"></span>
                <span class="orbit orbit-two"></span>
                <span class="podium podium-back"></span>
                <span class="podium podium-front"></span>
                <span class="logo-halo"></span>
                <img src="../../assets/img/logo.png" alt="" class="nextstep-logo-img">
            </div>

            <div class="hero-features">
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="5" y="10" width="14" height="10" rx="2"/>
                            <path d="M8 10V7a4 4 0 018 0v3"/>
                        </svg>
                    </div>
                    <span class="feature-title">حماية أقوى</span>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <path d="M22 4L12 14.01l-3-3"/>
                        </svg>
                    </div>
                    <span class="feature-title">تأكيد فوري</span>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="8"/>
                            <path d="M12 8v5l3 2"/>
                        </svg>
                    </div>
                    <span class="feature-title">رجوع سريع</span>
                </div>
            </div>

        </section>

    </main>

    <!-- ======================= JAVASCRIPT ======================= -->
    <script>
        /* إظهار / إخفاء كلمة المرور */
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetInput = document.getElementById(btn.dataset.target);
                const eyeIcon = btn.querySelector('.icon-eye');
                const eyeOffIcon = btn.querySelector('.icon-eye-off');
                const isHidden = targetInput.type === 'password';

                targetInput.type = isHidden ? 'text' : 'password';
                eyeIcon.style.display = isHidden ? 'none' : 'block';
                eyeOffIcon.style.display = isHidden ? 'block' : 'none';
                btn.setAttribute('aria-label', isHidden ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
            });
        });

        /* متطلبات كلمة المرور — تحديث حي أثناء الكتابة */
        const passwordInput = document.getElementById('password');
        const reqLength = document.getElementById('reqLength');
        const reqNumber = document.getElementById('reqNumber');
        const reqSymbol = document.getElementById('reqSymbol');

        function updateRequirement(el, isMet) {
            el.classList.toggle('met', isMet);
        }

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            updateRequirement(reqLength, val.length >= 8);
            updateRequirement(reqNumber, /\d/.test(val));
            updateRequirement(reqSymbol, /[@#$%^&*!.,_\-+=]/.test(val));
        });

        /* التعامل مع API إعادة التعيين */
        const API_BASE_URL = 'http://127.0.0.1:8000/api';
        const resetForm = document.getElementById('resetForm');
        const submitBtn = resetForm.querySelector('.login-button');
        const emailInput = document.getElementById('email');

        const alertBox = document.createElement('div');
        alertBox.id = 'resetAlert';
        resetForm.prepend(alertBox);

        function showAlert(message, type) {
            alertBox.textContent = message;
            alertBox.style.display = 'block';
            if (type === 'error') {
                alertBox.style.background = '#FDEDEE';
                alertBox.style.color = '#C62828';
                alertBox.style.border = '1px solid #FAD2D4';
            } else {
                alertBox.style.background = 'rgba(75,230,176,0.12)';
                alertBox.style.color = '#1C8F63';
                alertBox.style.border = '1px solid rgba(75,230,176,0.3)';
            }
        }

        /* قراءة الـ Token و الـ Email من رابط URL */
        const urlParams = new URLSearchParams(window.location.search);
        const resetToken = urlParams.get('token');
        const resetEmail = urlParams.get('email');

        if (resetEmail) {
            emailInput.value = resetEmail;
        }

        if (!resetToken || !resetEmail) {
            showAlert('رابط إعادة التعيين غير صالح أو منتهي الصلاحية. قم بطلب رابط جديد.', 'error');
            submitBtn.disabled = true;
        }

        resetForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;

            if (password !== passwordConfirmation) {
                showAlert('كلمتا المرور غير متطابقتين', 'error');
                return;
            }

            const payload = {
                token: resetToken,
                email: resetEmail,
                password: password,
                password_confirmation: passwordConfirmation,
            };

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>جارٍ الحفظ...</span>';
            alertBox.style.display = 'none';

            try {
                const response = await fetch(`${API_BASE_URL}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    showAlert('تم تغيير كلمة المرور بنجاح! جارٍ تحويلك لتسجيل الدخول...', 'success');
                   setTimeout(() => {
        window.location.href = '{{ route('login') }}';
    }, 2000);
                } else {
                    const errorMsg = data.message || 'تعذر تغيير كلمة المرور، تأكد أن الرابط ما زال صالحاً وحاول مجدداً.';
                    showAlert(errorMsg, 'error');
                    submitBtn.disabled = false;
                }
            } catch (err) {
                showAlert('تعذر الاتصال بالسيرفر. تأكد من اتصال الخادم.', 'error');
                console.error('Reset password error:', err);
                submitBtn.disabled = false;
            } finally {
                submitBtn.innerHTML = '<span>حفظ كلمة المرور <span aria-hidden="true">←</span></span>';
            }
        });
    </script>

    <!-- ======================= FOOTER ======================= -->

</body>
</html>
