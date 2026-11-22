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
    {{-- زر تحديث البيانات --}}
    <button class="icon-btn"
            id="topbarRefreshBtn"
            title="تحديث البيانات"
            type="button"
            onclick="location.reload();">
        <svg viewBox="0 0 24 24" width="18" height="18"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
        </svg>
    </button>

    {{-- جرس الإشعارات التفاعلي للمركز --}}
    <div class="notif-wrap relative" id="notifWrap"
         style="position:relative; display:inline-block;">

        <button type="button"
                class="icon-btn notif-btn"
                id="notifBell"
                aria-label="الإشعارات"
                aria-haspopup="true"
                aria-expanded="false">

            <svg viewBox="0 0 24 24" width="18" height="18"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>

            <span class="notif-badge" id="notifBadge" hidden
                  style="position:absolute;top:4px;right:4px;background:#EF4444;color:#FFF;font-size:10px;font-weight:800;border-radius:999px;padding:1px 5px;">
            </span>
        </button>

        {{-- قائمة الإشعارات --}}
        <div class="notif-dropdown" id="notifDropdown" hidden
             style="position:absolute;left:0;top:calc(100% + 8px);width:320px;background:#FFF;border:1px solid #E2E8F0;border-radius:16px;box-shadow:0 10px 25px rgba(0,0,0,0.1);z-index:100;padding:12px;">

            <div class="notif-dd-head"
                 style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #F1F5F9;padding-bottom:8px;margin-bottom:8px;">

                <strong style="font-size:13px;color:#1E293B;">
                    تنبيهات المركز
                </strong>

                <button type="button"
                        id="notifReadAll"
                        style="font-size:11px;color:#2563EB;font-weight:700;background:none;border:none;cursor:pointer;">
                    تحديد الكل كمقروء
                </button>
            </div>

            <div class="notif-dd-list"
                 id="notifDdList"
                 style="max-height:280px;overflow-y:auto;font-size:12px;">

                <div class="notif-dd-empty"
                     style="text-align:center;padding:16px;color:#94A3B8;">
                    جاري التحميل...
                </div>
            </div>
        </div>
    </div>

    {{-- الحساب الشخصي --}}
    <div class="account-wrap">

        <button type="button"
                class="account-trigger"
                id="accountTrigger"
                aria-haspopup="true"
                aria-expanded="false">

            <svg class="chevron" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="m6 9 6 6 6-6"></path>
            </svg>

            <span class="account-meta">
                <span class="name">{{ $navName }}</span>
                <span class="role">مركز تدريب معتمد</span>
            </span>

            <span class="user-avatar">
                <svg viewBox="0 0 24 24" width="18" height="18"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </span>
        </button>

        <div class="dropdown" id="accountDropdown">

            <div class="dd-head">
                <span class="user-avatar">
                    <svg viewBox="0 0 24 24" width="16" height="16"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </span>

                <div>
                    <div class="name">{{ $navName }}</div>
                    <div class="role">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>

            <div class="dd-list">
                <a href="{{ route('center.dashboard') }}" class="dd-item">
                    <span>لوحة التحكم الرئيسية</span>
                </a>

                <a href="{{ route('center.profile') }}" class="dd-item">
                    <span>الملف التعريفي</span>
                </a>

                <a href="{{ route('center.subscriptions') }}" class="dd-item">
                    <span>الاشتراك والباقات</span>
                </a>

                <a href="{{ route('center.settings') }}" class="dd-item">
                    <span>إعدادات الفريق</span>
                </a>

                <div class="dd-divider"></div>

                {{-- تسجيل الخروج --}}
                <form method="POST" action="{{ route('logout') }}" data-native>
                    @csrf
                    <button type="submit"
                            class="dd-item logout"
                            style="width:100%;background:none;border:0;cursor:pointer;font:inherit;text-align:inherit;">
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- زر القائمة للموبايل --}}
    <button class="topbar-hamburger-btn"
            id="mobileNavToggle"
            aria-label="فتح القائمة"
            type="button">

        <svg viewBox="0 0 24 24" width="20" height="20"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>
</div>
  </div> 
</header>
