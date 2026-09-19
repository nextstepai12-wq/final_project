<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<<<<<<< HEAD
    <title>تسجيل الدخول — NextStep AI</title>
=======
@section('css')
{{-- <link href="{{ asset('fronted/css/home.css') }}" rel="stylesheet"> --}}
<style>
  /* ======================= AUTH CARD ======================= */
  .auth-wrap{
    display:flex;
    align-items:center;
    justify-content:center;
    padding:56px 16px 80px;
    background:var(--light);
    flex:1;
  }
  .auth-card{
    background:#fff;
    border:1px solid var(--border);
    border-radius:20px;
    box-shadow:0 14px 36px rgba(23,59,115,0.08);
    max-width:420px;
    width:100%;
    padding:44px 36px 34px;
  }
  .auth-logo{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    margin-bottom:26px;
  }
  .auth-logo svg{width:38px;height:38px;flex-shrink:0;}
  .auth-logo .brand-text{
    font-family:'Poppins',sans-serif;
    font-weight:800;
    font-size:23px;
    color:var(--navy);
  }
  .auth-logo .brand-text span{color:var(--mint);}
  .auth-title{
    text-align:center;
    font-family:'Poppins',sans-serif;
    font-weight:800;
    font-size:22px;
    color:var(--dark);
    margin-bottom:6px;
  }
  .auth-subtitle{
    text-align:center;
    font-size:13.5px;
    color:var(--gray);
    margin-bottom:28px;
  }
  .form-group{margin-bottom:18px;}
  .form-group label{
    display:block;
    font-weight:600;
    font-size:13px;
    color:var(--dark);
    margin-bottom:7px;
  }
  .form-control{
    width:100%;
    padding:12px 16px;
    border:1.5px solid var(--border);
    border-radius:11px;
    font-family:'Cairo',sans-serif;
    font-size:14px;
    color:var(--dark);
    background:#fff;
    transition:border-color .2s ease, box-shadow .2s ease;
  }
  .form-control::placeholder{color:#AAB4C2;}
  .form-control:focus{
    outline:none;
    border-color:var(--blue);
    box-shadow:0 0 0 4px rgba(47,107,255,0.12);
  }
  .form-meta{
    display:flex;
    justify-content:flex-end;
    margin:-8px 0 22px;
  }
  .form-meta a{
    font-size:12.5px;
    color:var(--blue);
    font-weight:600;
  }
  .form-meta a:hover{text-decoration:underline;}
  .btn-submit{
    width:100%;
    padding:14px;
    border:none;
    border-radius:999px;
    background:linear-gradient(90deg, var(--blue), var(--cyan));
    color:#fff;
    font-family:'Cairo',sans-serif;
    font-weight:700;
    font-size:15px;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    box-shadow:0 10px 22px rgba(47,107,255,0.30);
    transition:transform .2s ease;
  }
  .btn-submit svg{width:16px;height:16px;}
  .btn-submit:hover{transform:translateY(-2px);}
  .auth-footer-text{
    text-align:center;
    font-size:13px;
    color:var(--gray);
    margin-top:22px;
  }
  .auth-footer-text a{
    color:var(--blue);
    font-weight:700;
  }
  .auth-footer-text a:hover{text-decoration:underline;}
  .text-danger{color:#e3342f;font-size:12px;margin-top:5px;}
  .alert-danger{background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:15px;font-size:14px;}
</style>
@endsection
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d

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
    @include('partials.navbar') <!-- Assuming partials.navbar exists or equivalent -->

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

                @if(session('error'))
                    <div style="background:#fdeced;color:#c62828;padding:12px;border-radius:8px;margin-bottom:16px;">
                        {{ session('error') }}
                    </div>
                @endif

                <form class="login-form" id="loginForm" action="{{ route('login') }}" method="POST">
                    @csrf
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
                                class="form-input @error('email') is-invalid @enderror"
                                type="email"
                                placeholder="example@email.com"
                                autocomplete="email"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                        @error('email')
                            <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div>
                        @enderror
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
                                class="form-input @error('password') is-invalid @enderror"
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
                        @error('password')
                            <div style="color:#c62828;font-size:12px;margin-top:5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="forgot-row">
                        <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}" class="forgot-link">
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
                        <a href="{{ route('register') }}">أنشئ حساب جديد</a>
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
    </script>
</body>
</html>
