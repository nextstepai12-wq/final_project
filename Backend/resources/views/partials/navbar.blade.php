<header class="site-header">
  <!-- عناصر الحركة الخلفية -->
  <span class="header-orb orb-one"></span>
  <span class="header-orb orb-two"></span>
  <span class="header-orb orb-three"></span>

  <div class="nav-inner">
    <!-- الشعار -->
    <a href="{{ route('home') }}" class="brand-mark">
      <span class="brand-logo-box">
        <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
      </span>
      <div class="brand-text">
        NextStep<span>AI</span>
      </div>
    </a>

    <!-- روابط التنقل -->
    <nav class="main-nav">
      <ul>
<<<<<<< HEAD
        <li>
          <a href="{{ url('/about') }}" class="{{ request()->is('about*') ? 'active' : '' }}">
            <span>عن المنصة</span>
            <span class="nav-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8" />
              </svg>
            </span>
          </a>
        </li>
        <li>
          <a href="{{ route('universities.index') }}" class="{{ request()->routeIs('universities.*') ? 'active' : '' }}">
            <span>الجامعات</span>
            <span class="nav-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 3 2 8l10 5 10-5-10-5Z" />
                <path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5" />
              </svg>
            </span>
          </a>
        </li>
        <li>
          <a href="{{ route('pages.quiz') }}" class="{{ request()->routeIs('pages.quiz') ? 'active' : '' }}">
            <span>الاختبار الذكي</span>
            <span class="nav-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 20V10" />
                <path d="M10 20V4" />
                <path d="M16 20v-7" />
                <path d="M20 20v-3" />
              </svg>
            </span>
          </a>
        </li>
        <li>
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <span>الرئيسية</span>
            <span class="nav-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 11.5 12 4l8 7.5" />
                <path d="M6 10v9a1 1 0 0 0 1 1h4v-5h2v5h4a1 1 0 0 0 1-1v-9" />
              </svg>
            </span>
          </a>
        </li>
=======
        <li><a href="{{ route('home') }}">الرئيسية</a></li>
        <li><a href="{{ route('pages.quiz') }}">الاختبار الذكي</a></li>
        <li><a href="#">الجامعات</a></li>
        <li><a href="#">عن المنصة</a></li>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
      </ul>
    </nav>

    <!-- الأزرار والعمليات -->
    <div class="nav-actions">
      @auth
<<<<<<< HEAD
        @php
          $currentUser = auth()->user();
          $userProfile = $currentUser->profile ?? null;
          $userAvatar = $userProfile && $userProfile->avatar_path ? asset('storage/' . $userProfile->avatar_path) : null;
          $userRoleTitle = 'حساب طالب';
          if ($currentUser->role === 'university') {
            $userRoleTitle = 'حساب جامعة';
          } elseif ($currentUser->role === 'admin') {
            $userRoleTitle = 'حساب مسؤول';
          } elseif ($userProfile && $userProfile->currentMajor) {
            $userRoleTitle = $userProfile->currentMajor->title;
          } elseif ($userProfile && $userProfile->highSchoolBranch) {
            $userRoleTitle = 'طالب ' . ($userProfile->highSchoolBranch->name ?? $userProfile->highSchoolBranch->title);
          }
        @endphp

        <!-- زر الإشعارات -->
        <a href="{{ route('student.dashboard') }}" class="icon-btn notif-btn" aria-label="الإشعارات">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
          </svg>
          <span class="notif-badge"></span>
=======
        <a href="{{ route('pages.profile') }}" class="btn-ghost" style="display:inline-flex; align-items:center; gap:6px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
          {{ auth()->user()->name }}
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
        </a>

        <!-- حساب المستخدم + القائمة المنسدلة -->
        <div class="account-wrap">
          <button class="account-trigger" id="accountTrigger" type="button" aria-haspopup="true" aria-expanded="false">
            <span class="user-avatar">
              @if($userAvatar)
                <img src="{{ $userAvatar }}" alt="{{ $currentUser->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
              @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                  <circle cx="12" cy="7" r="4" />
                </svg>
              @endif
            </span>

            <span class="account-meta">
              <span class="name">{{ $currentUser->name }}</span>
              <span class="role">{{ $userRoleTitle }}</span>
            </span>

            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="m6 9 6 6 6-6" />
            </svg>
          </button>

          <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
              <span class="user-avatar">
                @if($userAvatar)
                  <img src="{{ $userAvatar }}" alt="{{ $currentUser->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                @else
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                  </svg>
                @endif
              </span>
              <div>
                <div class="name">{{ $currentUser->name }}</div>
                <div class="role">{{ $userRoleTitle }}</div>
              </div>
            </div>

            <div class="dd-list">
              @if($currentUser->role === 'student')
                <a href="{{ route('student.dashboard') }}" class="dd-item">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
                  لوحة الطالب
                </a>
                <a href="{{ route('student.profile') }}" class="dd-item">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  ملفي الشخصي
                </a>
                <a href="{{ route('pages.settings') }}" class="dd-item">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87M4.6 9a1.7 1.7 0 0 0-.34-1.87"/><path d="M12 3v.09M12 20.9V21M3 12h.09M20.9 12H21"/></svg>
                  الإعدادات
                </a>
              @elseif($currentUser->role === 'university')
                <a href="{{ route('university.dashboard') }}" class="dd-item">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                  لوحة الجامعة
                </a>
              @elseif($currentUser->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="dd-item">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                  لوحة الإدارة
                </a>
              @endif

              <div class="dd-divider"></div>

              <a href="{{ route('logout') }}" class="dd-item logout" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                تسجيل الخروج
              </a>
              <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </div>
          </div>
        </div>
      @else
<<<<<<< HEAD
        <a href="{{ route('login') }}" class="btn-signin">
          <span>تسجيل دخول</span>
=======
        <a href="{{ route('login') }}" class="btn-ghost">تسجيل دخول</a>
        <a href="{{ route('signup') }}" class="btn-nav-primary">
          ابدأ الآن
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
        </a>
      @endauth
    </div>
  </div>
</header>

<script>
(function() {
  function initHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;

    // Scroll state
    function onScroll() {
      if (window.scrollY > 20) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    }

    // Parallax
    var orbs = header.querySelectorAll('.header-orb');
    var mouseX = 0, mouseY = 0;
    var currentX = 0, currentY = 0;

    function mouseMove(e) {
      mouseX = (e.clientX / window.innerWidth) - 0.5;
      mouseY = (e.clientY / window.innerHeight) - 0.5;
    }

    function animateParallax() {
      currentX += (mouseX - currentX) * 0.035;
      currentY += (mouseY - currentY) * 0.035;

      if (orbs.length) {
        orbs[0].style.transform = 'translate(' + (currentX * 18) + 'px,' + (currentY * 10) + 'px)';
        if (orbs[1]) orbs[1].style.transform = 'translate(' + (currentX * -12) + 'px,' + (currentY * -8) + 'px)';
        if (orbs[2]) orbs[2].style.transform = 'translate(' + (currentX * 8) + 'px,' + (currentY * -5) + 'px)';
      }
      requestAnimationFrame(animateParallax);
    }

    // Account Dropdown
    var trigger = header.querySelector('#accountTrigger');
    var dropdown = header.querySelector('#accountDropdown');

    if (trigger && dropdown) {
      trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        var isOpen = dropdown.classList.toggle('open');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });

      document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target) && !trigger.contains(e.target)) {
          dropdown.classList.remove('open');
          trigger.setAttribute('aria-expanded', 'false');
        }
      });

      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          dropdown.classList.remove('open');
          trigger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // Header ready
    requestAnimationFrame(function() {
      header.classList.add('ready');
      onScroll();
      animateParallax();
    });

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('mousemove', mouseMove, { passive: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeader);
  } else {
    initHeader();
  }
})();
</script>
