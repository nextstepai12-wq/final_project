@php $navName = $navCenter->name ?? (auth()->user()->name ?? 'المركز'); @endphp

<header class="site-header" dir="ltr">
  <div class="nav-inner">
    <a href="{{ route('center.dashboard') }}" class="brand-mark">
      <span class="brand-logo-box">
        <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
      </span>
      <div class="brand-text">NextStep<span>AI</span></div>
    </a>

    <div class="nav-actions">
      <button class="icon-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path>
          <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
        </svg>
      </button>

      <a href="{{ route('center.support') }}" class="icon-btn" id="topbarNotifBtn" title="الإشعارات والتنبيهات">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <span class="notif-badge"></span>
      </a>

      <div class="account-wrap">
        <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
          <span class="account-meta">
            <span class="name">{{ $navName }}</span>
            <span class="role">مركز تدريب معتمد</span>
          </span>
          <span class="user-avatar">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          </span>
        </button>

        <div class="dropdown" id="accountDropdown">
          <div class="dd-head">
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </span>
            <div>
              <div class="name">{{ $navName }}</div>
              <div class="role">{{ auth()->user()->email ?? '' }}</div>
            </div>
          </div>
          <div class="dd-list">
            <a href="{{ route('center.dashboard') }}" class="dd-item"><span>لوحة التحكم الرئيسية</span></a>
            <a href="{{ route('center.profile') }}" class="dd-item"><span>الملف التعريفي</span></a>
            <a href="{{ route('center.subscriptions') }}" class="dd-item"><span>الاشتراك والباقات</span></a>
            <a href="{{ route('center.settings') }}" class="dd-item"><span>إعدادات الفريق</span></a>
            <div class="dd-divider"></div>
            {{-- تسجيل الخروج: POST فعلي (data-native عشان ما يعترضه center-sidebar.js) --}}
            <form method="POST" action="{{ route('logout') }}" data-native>
              @csrf
              <button type="submit" class="dd-item logout" style="width:100%;background:none;border:0;cursor:pointer;font:inherit;text-align:inherit;">
                <span>تسجيل الخروج</span>
              </button>
            </form>
          </div>
        </div>
      </div>

      <button class="topbar-hamburger-btn" id="mobileNavToggle" aria-label="فتح القائمة" type="button">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>
</header>
