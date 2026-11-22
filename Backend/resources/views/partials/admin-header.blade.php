{{-- resources/views/partials/admin-header.blade.php --}}
<header class="site-header ready" dir="ltr">
  <span class="header-orb orb-one"></span>
  <span class="header-orb orb-two"></span>
  <span class="header-orb orb-three"></span>

  <div class="nav-inner">
    <a href="{{ route('admin.admin-dashboard') }}" class="brand-mark">
      <span class="brand-logo-box">
        <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
      </span>
      <div class="brand-text">NextStep<span>AI</span></div>
    </a>

    <div class="nav-actions">
      {{-- أزرار إضافية خاصة بالصفحة (مثل زر التحديث في الداشبورد) --}}
      @yield('header_actions')

      <a href="{{ route('admin.admin-notifications') }}" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات الرقابية" aria-label="الإشعارات">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <span class="notif-badge"></span>
      </a>

      <div class="account-wrap">
        <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m6 9 6 6 6-6"></path>
          </svg>
          <span class="account-meta">
            <span class="name">{{ auth()->user()->name ?? 'مدير النظام' }}</span>
            <span class="role">مدير النظام (Admin)</span>
          </span>
          <span class="user-avatar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
          </span>
        </button>

        <div class="dropdown" id="accountDropdown">
          <div class="dd-head">
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </span>
            <div>
              <div class="name">{{ auth()->user()->name ?? 'مدير النظام' }}</div>
              <div class="role">مدير النظام (Admin)</div>
            </div>
          </div>

          <div class="dd-list">
            <a href="{{ route('admin.admin-dashboard') }}" class="dd-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
              </svg>
              <span>لوحة التحكم الرئيسية</span>
            </a>

            <a href="{{ route('admin.admin-student-management') }}" class="dd-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
              </svg>
              <span>شؤون الطلاب</span>
            </a>

            <a href="{{ route('admin.admin-settings-general') }}" class="dd-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="M12 1v4M12 19v4M4.2 4.2l2.8 2.8M17 17l2.8 2.8M1 12h4M19 12h4M4.2 19.8L7 17M17 7l2.8-2.8"></path>
              </svg>
              <span>الإعدادات</span>
            </a>

            <div class="dd-divider"></div>

            <a href="#" class="dd-item logout" onclick="event.preventDefault(); document.getElementById('adminLogoutForm').submit();">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
              </svg>
              <span>تسجيل الخروج</span>
            </a>
          </div>
        </div>
      </div>

      {{-- زر فتح القائمة للجوال --}}
      <button class="topbar-hamburger-btn" id="mobileNavToggle" aria-label="فتح القائمة" type="button">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>
</header>