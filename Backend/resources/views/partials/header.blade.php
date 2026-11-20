
<header class="site-header {{ request()->routeIs('home') ? 'header-dark' : 'header-light' }}">
    <div class="nav-inner">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="brand-mark">
            <span class="brand-logo-box">
                <img
                    src="{{ asset('assets/img/logo.png') }}"
                    alt="NextStep AI"
                    class="brand-logo"
                >
            </span>

            <div class="brand-text">
                NextStep<span>AI</span>
            </div>
        </a>

        {{-- Main navigation --}}
        @unless(request()->routeIs([
            'login',
            'signup',
            'forgot-password',
            'verify-reset-code',
            'reset-password'
        ]))
            <nav class="main-nav" id="mainNav">
                <ul>
                    <li>
                           <a href="{{ route('jobs.index') }}">الوظائف</a>
                    </li>

                    <li>
                        <a href="{{ route('student.scholarships') }}">المنح</a>
                    </li>
<li>
    <a href="{{ url('/articles') }}">المقالات</a>
</li>
                    <li>
    <a href="{{ route('centers.general.index') }}">المراكز</a>
                    </li>


                   <li>
    <a href="{{ route('workshops.index') }}">الورشات </a>
                    </li>



                    @auth
                        <li>

                                   <a href="{{ route('universities.index') }}">الجامعات</a>
                        </li>
                    @endauth

                    <li>

  <a href="{{ auth()->check() ? route('student.quiz') : route('login') }}">
                            الاختبار الذكي
                        </a>

                    </li>

                    <li>
                         <a href="{{ route('home') }}">الرئيسية</a>
                    </li>
                </ul>
            </nav>
        @endunless

        <div class="nav-actions">

            {{-- Guest actions --}}
            @guest
                @if(request()->routeIs([
                    'login',
                    'signup',
                    'forgot-password',
                    'verify-reset-code',
                    'reset-password'
                ]))
                    <a href="{{ route('home') }}" class="back-home-link">
                        <span>الرجوع للرئيسية</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-signin">
                        تسجيل دخول
                    </a>

                    <a href="{{ route('signup') }}" class="btn-signup">
                        إنشاء حساب
                    </a>
                @endif
            @endguest

            {{-- Authenticated user actions --}}
            @auth
            <div class="notif-wrap" id="notifWrap">
    <button type="button" class="icon-btn notif-btn" id="notifBell"
            aria-label="الإشعارات" aria-haspopup="true" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span class="notif-badge" id="notifBadge" hidden></span>
    </button>

    <div class="notif-dropdown" id="notifDropdown" hidden>
        <div class="notif-dd-head">
            <strong>الإشعارات</strong>
            <button type="button" id="notifReadAll" class="notif-dd-link">تحديد الكل كمقروء</button>
        </div>
        <div class="notif-dd-list" id="notifDdList">
            <div class="notif-dd-empty">جاري التحميل...</div>
        </div>
        @if(Auth::user()->role === 'student')
            <a href="{{ route('student.notifications') }}" class="notif-dd-footer">عرض كل الإشعارات</a>
        @endif
    </div>
</div>

                <div class="account-wrap">
                    <button
                        class="account-trigger"
                        id="accountTrigger"
                        type="button"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <span class="user-avatar">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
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
                                    @case('center') حساب مركز @break
                                    @default حساب طالب
                                @endswitch
                            </span>
                        </span>

                        <svg class="chevron" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    <div class="dropdown" id="accountDropdown">
                        <div class="dd-head">
                            <div>
                                <div class="name">{{ Auth::user()->name }}</div>
                                <div class="role">
                                    @switch(Auth::user()->role)
                                        @case('admin') حساب مسؤول @break
                                        @case('university') حساب جامعة @break
                                        @case('center') حساب مركز @break
                                        @default حساب طالب
                                    @endswitch
                                </div>
                            </div>
                        </div>

                        <div class="dd-list">
                            @if(Auth::user()->role === 'student')
                                <a href="{{ route('student.profile') }}" class="dd-item">
                                    ملفي الشخصي
                                </a>
                                <a href="{{ route('student.settings') }}" class="dd-item">
                                    الإعدادات
                                </a>

                            @elseif(Auth::user()->role === 'university')
                                <a href="{{ route('university.dashboard') }}" class="dd-item">
                                    لوحة الجامعة
                                </a>
                                <a href="{{ route('university.settings') }}" class="dd-item">
                                    إعدادات الحساب
                                </a>

                            @elseif(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.admin-dashboard') }}" class="dd-item">
                                    لوحة المسؤول
                                </a>
                                <a href="{{ route('admin.admin-settings-general') }}" class="dd-item">
                                    الإعدادات
                                </a>
                            @endif

                            <div class="dd-divider"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dd-item logout">
                                    تسجيل الخروج
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            {{-- Mobile menu toggle --}}
            @unless(request()->routeIs([
                'login',
                'signup',
                'forgot-password',
                'verify-reset-code',
                'reset-password'
            ]))
                <button
                    type="button"
                    class="nav-toggle"
                    id="navToggle"
                    aria-label="القائمة"
                    aria-controls="mainNav"
                    aria-expanded="false"
                >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            @endunless

        </div>
    </div>
</header>
