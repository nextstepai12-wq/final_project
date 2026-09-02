<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تسجيل الدخول — NextStep AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>

<body>

    <!-- ======================= HEADER ======================= -->
    <script src="{{ asset('js/header-index.js') }}"></script>

    <div class="auth-bg" aria-hidden="true">
        <div class="auth-grid"></div>
    </div>

    <main class="auth-shell">

        <!-- =========================================
             LOGIN
             ========================================= -->
        <section class="auth-form-side">

            <div class="login-content">

                <div class="welcome">
                    <h1>
                        مرحباً بعودتك
                        <span class="wave" aria-hidden="true">👋</span>
                    </h1>

                    <p>
                        سجّل دخولك وكمل رحلتك الأكاديمية.
                    </p>
                </div>

                <form class="login-form" id="loginForm" action="{{ route('login') }}" method="POST">
                    @csrf

                    @if ($errors->any())
                        <div class="form-error-box" style="background:#fdeced;color:#c62828;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="form-group">
                        <label class="form-label" for="email">
                            البريد الإلكتروني
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="M3 7l9 6 9-6"/>
                                </svg>
                            </span>

                            <input
                                id="email"
                                name="email"
                                class="form-input"
                                type="email"
                                placeholder="example@email.com"
                                autocomplete="email"
                                value="{{ old('email') }}"
                                required
                            >

                        </div>
                    </div>

                    <div class="form-group">

                        <label class="form-label" for="password">
                            كلمة المرور
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7">
                                    <rect x="5" y="10" width="14" height="10" rx="2"/>
                                    <path d="M8 10V7a4 4 0 018 0v3"/>
                                </svg>
                            </span>

                            <input
                                id="password"
                                name="password"
                                class="form-input"
                                type="password"
                                placeholder="••••••••••"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="إظهار كلمة المرور"
                                aria-pressed="false"
                            >
                                <svg
                                    id="eyeIcon"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >
                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </button>

                        </div>
                    </div>

                    <div class="forgot-row">
                        <a href="{{ route('forgot-password') }}" class="forgot-link">
                            نسيت كلمة المرور؟
                        </a>
                    </div>

                    <button type="submit" class="login-button">
                        <span>
                            تسجيل الدخول
                            <span aria-hidden="true">←</span>
                        </span>
                    </button>

                    <div class="divider">
                        <span>أو</span>
                    </div>

                    <button
                        type="button"
                        class="google-button"
                        id="googleLogin"
                    >
                        <span class="google-icon" aria-hidden="true">G</span>
                        <span>المتابعة باستخدام Google</span>
                    </button>

                    <p class="signup-text">
                        ما عندك حساب؟
                        <a href="{{ route('signup') }}">أنشئ حساب جديد</a>
                    </p>

                </form>

            </div>

        </section>

        <!-- =========================================
             BRAND / HERO
             ========================================= -->
        <section class="auth-hero">

            <div class="hero-brand">

                  <span class="brand-next">NextStep<span class="brand-ai">AI</span>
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
                    src="{{ asset('assets/logo.png') }}"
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
        /* =========================================
           PASSWORD VISIBILITY
           ========================================= */

        const passwordInput = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
        const eyeIcon = document.getElementById("eyeIcon");

        togglePassword.addEventListener("click", () => {

            const showPassword = passwordInput.type === "password";

            passwordInput.type = showPassword ? "text" : "password";

            togglePassword.setAttribute(
                "aria-label",
                showPassword
                    ? "إخفاء كلمة المرور"
                    : "إظهار كلمة المرور"
            );

            togglePassword.setAttribute(
                "aria-pressed",
                String(showPassword)
            );

            eyeIcon.innerHTML = showPassword
                ? `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 102.8 2.8"/>
                    <path d="M9.9 5.2C10.6 5.1 11.3 5 12 5c6 0 9.5 7 9.5 7-.8 1.6-2 3-3.5 4.2"/>
                    <path d="M6.1 6.2C3.7 8 2.5 12 2.5 12c.9 1.7 2.2 3.2 3.8 4.4 1.6 1.2 3.5 2 5.7 2 1.2 0 2.3-.2 3.3-.6"/>
                `
                : `
                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                    <circle cx="12" cy="12" r="2.5"/>
                `;
        });

        /* =========================================
           LOGIN FORM
           لا يوجد أي JS هون — الفورم بيبعت POST عادي
           لـ route('login')، والكونترولر (WebAuthController)
           هو يلي بيتحقق ويوجّه المستخدم حسب دوره.
           ========================================= */

        /* =========================================
           GOOGLE
           ========================================= */

        document.getElementById("googleLogin")
            .addEventListener("click", () => {
                console.log("Google Login");
            });
    </script>

    <!-- ======================= FOOTER ======================= -->
    <script src="{{ asset('js/footer-index.js') }}"></script>

</body>
</html>
