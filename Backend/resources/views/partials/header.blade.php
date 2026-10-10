<header class="site-header">
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>

    <div class="nav-inner">

        <a href="{{ route('home') }}" class="brand-mark">
            <span class="brand-logo-box">
                <img src="{{ asset('assets/img/logo.png') }}" alt="NextStep AI" class="brand-logo">
            </span>
            <div class="brand-text">
                NextStep<span>AI</span>
            </div>
        </a>

        @unless(request()->routeIs(['login', 'signup' , 'forgot-password', 'verify-reset-code', 'reset-password']))
        <nav class="main-nav">
            <ul>
                <li>
                    <a href="#">
                        <span>عن المنصة</span>
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                        </span>
                    </a>
                </li>
                <li>
                      <a href="{{ auth()->check() ? route('universities.index') : route('login') }}">
                        <span>الجامعات</span>
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5"/></svg>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="{{ auth()->check() ? route('student.quiz') : route('login') }}">
                        <span>الاختبار الذكي</span>
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M20 20v-3"/></svg>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}">
                        <span>الرئيسية</span>
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11.5 12 4l8 7.5"/><path d="M6 10v9a1 1 0 0 0 1 1h4v-5h2v5h4a1 1 0 0 0 1-1v-9"/></svg>
                        </span>
                    </a>
                </li>
            </ul>
        </nav>
        @endunless

        <div class="nav-actions">
@guest
    @if(request()->routeIs(['login', 'signup' , 'forgot-password', 'verify-reset-code', 'reset-password']))
    <a href="{{ route('home') }}" class="back-home-link">
        <span class="back-home-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5"/>
                <path d="M12 19l-7-7 7-7"/>
            </svg>
        </span>
        <span>الرجوع للرئيسية</span>
    </a>
    @else
    <a href="{{ route('login') }}" class="btn-login">
        <span>تسجيل دخول</span>
    </a>
    <a href="{{ route('signup') }}" class="btn-signin">
        <span>إنشاء حساب</span>
    </a>
    @endif
@endguest

@auth
    <a href="#" class="icon-btn notif-btn" aria-label="الإشعارات">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span class="notif-badge"></span>
    </a>

    <div class="account-wrap">
        <button class="account-trigger" id="accountTrigger" type="button" aria-haspopup="true" aria-expanded="false">
            <span class="user-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </span>
            <span class="account-meta">
                <span class="name">{{ Auth::user()->name }}</span>
                <span class="role">
                    @switch(Auth::user()->role)
                        @case('admin') حساب مسؤول @break
                        @case('university') حساب جامعة @break
                        @default حساب طالب
                    @endswitch
                </span>
            </span>
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m6 9 6 6 6-6"/>
            </svg>
        </button>

        <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
                <span class="user-avatar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <div>
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="role">
                        @switch(Auth::user()->role)
                            @case('admin') حساب مسؤول @break
                            @case('university') حساب جامعة @break
                            @default حساب طالب
                        @endswitch
                    </div>
                </div>
            </div>

            <div class="dd-list">
                <a href="{{ route('student.profile') }}" class="dd-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    ملفي الشخصي
                </a>

                <a href="{{ route('student.settings') }}" class="dd-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87M4.6 9a1.7 1.7 0 0 0-.34-1.87"/><path d="M12 3v.09M12 20.9V21M3 12h.09M20.9 12H21"/></svg>
                    الإعدادات
                </a>

                <div class="dd-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dd-item logout" style="width:100%; background:none; border:none; cursor:pointer;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>
    </div>
@endauth
        </div>

    </div>
</header>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.site-header');
    if (header) {
        header.classList.add('ready');
    }
});
</script>
