<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>مركز الإشعارات والتنبيهات الرقابية — بوابة الإدارة الذكية | NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            'brand-navy': '#16233D',
            'brand-blue': '#2F6BFF',
            'brand-cyan': '#35D0FF',
            'brand-mint': '#16C088',
            'surface-light': '#F8FAFC',
            'card-border': '#E2E8F0',
          },
          fontFamily: {
            sans: ['Cairo', 'Poppins', 'sans-serif'],
            cairo: ['Cairo', 'sans-serif'],
            poppins: ['Poppins', 'sans-serif']
          }
        }
      }
    };
  </script>

  <!-- Master External Stylesheets -->
  <link rel="stylesheet" href="../../css/header.css">
  <link rel="stylesheet" href="../../css/header-dashboard-account.css">
  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">
  <link rel="stylesheet" href="../../css/admin-sidebar.css">

  <style>
    /* أنماط البانر الملكي للإدارة المركزية */
    .dash-hero,
    .page-title-banner {
      background: radial-gradient(circle at 20% 30%, rgba(53, 208, 255, 0.22), transparent 30rem),
                  linear-gradient(135deg, #0B1F3A 0%, #113567 52%, #1B4E8C 100%) !important;
      border: 1px solid rgba(255, 255, 255, 0.14) !important;
      border-radius: 18px !important;
      padding: 26px 30px !important;
      box-shadow: 0 10px 32px rgba(11, 31, 58, 0.14) !important;
      position: relative !important;
      overflow: visible !important;
      z-index: 10 !important;
      color: #FFFFFF !important;
      transition: all 0.3s ease !important;
      width: 100% !important;
      box-sizing: border-box !important;
      margin-bottom: 24px;
    }
    .dash-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: 18px;
      background: radial-gradient(circle at 10% 20%, rgba(53, 208, 255, 0.16) 0%, transparent 45%),
                  radial-gradient(circle at 90% 80%, rgba(47, 107, 255, 0.14) 0%, transparent 45%);
      pointer-events: none;
      z-index: 1;
    }
    .dash-hero-top {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 20px !important;
      flex-wrap: wrap !important;
      position: relative !important;
      z-index: 2 !important;
      width: 100% !important;
    }
    .dash-hero-info {
      flex: 1 !important;
      min-width: 280px !important;
    }
    .dash-badge {
      display: inline-flex !important;
      align-items: center !important;
      gap: 8px !important;
      background: rgba(255, 255, 255, 0.12) !important;
      border: 1px solid rgba(255, 255, 255, 0.22) !important;
      backdrop-filter: blur(8px) !important;
      -webkit-backdrop-filter: blur(8px) !important;
      border-radius: 9999px !important;
      padding: 5px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #FFFFFF !important;
      margin-bottom: 10px !important;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12) !important;
    }
    .dash-badge-dot {
      width: 7px !important;
      height: 7px !important;
      border-radius: 50% !important;
      background: #35D0FF !important;
      box-shadow: 0 0 8px rgba(53, 208, 255, 0.8) !important;
      animation: pulse-badge 2s infinite !important;
    }
    @keyframes pulse-badge {
      0% { transform: scale(0.9); opacity: 0.7; }
      50% { transform: scale(1.2); opacity: 1; }
      100% { transform: scale(0.9); opacity: 0.7; }
    }
    .hero-title-flex {
      display: flex !important;
      align-items: center !important;
      gap: 12px !important;
      margin-bottom: 8px !important;
      flex-wrap: wrap !important;
    }
    .dash-hero-title {
      font-size: 26px !important;
      font-weight: 800 !important;
      color: #FFFFFF !important;
      margin: 0 !important;
      line-height: 1.25 !important;
    }
    .hero-academic-year {
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      padding: 3px 10px !important;
      border-radius: 9999px !important;
      background: rgba(255, 255, 255, 0.14) !important;
      border: 1px solid rgba(255, 255, 255, 0.25) !important;
      color: #FFFFFF !important;
      font-size: 11.5px !important;
      font-weight: 700 !important;
      font-family: 'Poppins', 'Cairo', sans-serif !important;
    }
    .hero-total-pill {
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      padding: 3px 10px !important;
      border-radius: 9999px !important;
      background: rgba(53, 208, 255, 0.18) !important;
      border: 1px solid rgba(53, 208, 255, 0.45) !important;
      color: #FFFFFF !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      font-family: 'Poppins', 'Cairo', sans-serif !important;
    }
    .dash-hero-desc {
      font-size: 13.5px !important;
      color: rgba(255, 255, 255, 0.88) !important;
      margin: 0 !important;
      line-height: 1.6 !important;
      max-width: 820px !important;
    }
    .dash-hero-actions {
      display: flex !important;
      align-items: center !important;
      gap: 10px !important;
      flex-wrap: wrap !important;
    }
    .btn-primary-action {
      display: inline-flex !important;
      align-items: center !important;
      gap: 8px !important;
      padding: 9px 18px !important;
      background: linear-gradient(135deg, #2F6BFF 0%, #35D0FF 100%) !important;
      color: #FFFFFF !important;
      font-size: 13.5px !important;
      font-weight: 700 !important;
      border-radius: 10px !important;
      border: 1px solid rgba(255, 255, 255, 0.25) !important;
      box-shadow: 0 4px 16px rgba(47, 107, 255, 0.35) !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
      text-decoration: none !important;
    }
    .btn-primary-action:hover {
      transform: translateY(-2px) !important;
      box-shadow: 0 8px 22px rgba(47, 107, 255, 0.45) !important;
      color: #FFFFFF !important;
    }
    .btn-outline-action {
      display: inline-flex !important;
      align-items: center !important;
      gap: 8px !important;
      padding: 9px 16px !important;
      background: rgba(255, 255, 255, 0.14) !important;
      border: 1px solid rgba(255, 255, 255, 0.28) !important;
      backdrop-filter: blur(8px) !important;
      -webkit-backdrop-filter: blur(8px) !important;
      color: #FFFFFF !important;
      font-size: 13px !important;
      font-weight: 700 !important;
      border-radius: 10px !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
      text-decoration: none !important;
    }
    .btn-outline-action:hover {
      background: rgba(255, 255, 255, 0.24) !important;
      border-color: #35D0FF !important;
      color: #FFFFFF !important;
      box-shadow: 0 4px 14px rgba(53, 208, 255, 0.25) !important;
    }

    /* كروت التنبيهات */
    .notif-item-card {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 16px;
      padding: 20px;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
      gap: 14px;
      position: relative;
    }
    .notif-item-card:hover {
      border-color: #CBD5E1;
      box-shadow: 0 8px 24px rgba(22, 35, 61, 0.06);
      transform: translateY(-2px);
    }
    .notif-item-card.is-unread {
      background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);
      border-right: 4px solid #2F6BFF;
      box-shadow: 0 4px 18px rgba(47, 107, 255, 0.08);
    }
    .notif-icon-circle {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .unread-indicator-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #2F6BFF;
      box-shadow: 0 0 10px rgba(47, 107, 255, 0.6);
      display: inline-block;
    }
    .filter-tab-pill {
      padding: 8px 16px;
      font-size: 13px;
      font-weight: 700;
      border-radius: 12px;
      border: 1px solid #E2E8F0;
      background: #FFFFFF;
      color: #64748B;
      transition: all 0.2s ease;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .filter-tab-pill:hover {
      background: #F8FAFC;
      color: #1E293B;
      border-color: #CBD5E1;
    }
    .filter-tab-pill.active {
      background: #16233D;
      color: #FFFFFF;
      border-color: #16233D;
      box-shadow: 0 4px 14px rgba(22, 35, 61, 0.25);
    }
  </style>
</head>
<body data-page="notifications">

  <!-- ======================================================================
       1. الهيدر الموحد لمنصة NextStep AI (Admin Site Header)
       ====================================================================== -->
  <header class="site-header" dir="ltr">
    <div class="nav-inner">
      <a href="admin-dashboard.html" class="brand-mark">
        <span class="brand-logo-box">
          <img src="../../assets/logo.png" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">NextStep<span>AI</span></div>
      </a>

      <div class="nav-actions">
        <!-- زر التحديث السريع -->
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات (نشط) -->
        <a href="admin-notifications.html" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات الرقابية" style="background: rgba(47, 107, 255, 0.12); color: #2F6BFF; border-color: rgba(47, 107, 255, 0.3);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <!-- كبسولة حساب المشرف العام -->
        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
            <span class="account-meta">
              <span class="name">الإدارة المركزية</span>
              <span class="role">مدير النظام العام</span>
            </span>
            <span class="user-avatar" style="background: linear-gradient(135deg, #2F6BFF, #16233D); color: #fff;">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path></svg>
            </span>
          </button>

          <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
              <span class="user-avatar">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
              </span>
              <div>
                <div class="name">الإدارة المركزية</div>
                <div class="role">admin@nextstep-ai.edu</div>
              </div>
            </div>
            <div class="dd-list">
              <a href="admin-dashboard.html" class="dd-item"><span>لوحة الإدارة الرئيسية</span></a>
              <a href="admin-Analyses and Reports.html" class="dd-item"><span>التقارير الرقابية</span></a>
              <a href="admin-technicalSupport.html" class="dd-item"><span>تذاكر الدعم الفني</span></a>
              <div class="dd-divider"></div>
              <a href="../../index.html" class="dd-item logout"><span>تسجيل الخروج</span></a>
            </div>
          </div>
        </div>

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

  <!-- ======================================================================
       2. هيكل الصفحة المتجاوب
       ====================================================================== -->
  <div class="layout" id="mainAdminLayout">
    <aside class="sidebar admin-sidebar" id="adminSidebar" data-active="notifications"></aside>

    <main class="main" style="padding: 24px; max-width: 1400px; margin: 0 auto; width: 100%;">

      <!-- البانر الكحلي الملكي الموحد لمركز التنبيهات الرقابية -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>System Control & Alerts • تنبيهات وإشعارات الإدارة المركزية</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">مركز التنبيهات والإشعارات الرقابية للإدارة</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count" id="heroUnreadCount">5 تنبيهات رقابية بانتظار الإجراء</span>
              </span>
            </div>
            <p class="dash-hero-desc">مراقبة طلبات اعتماد المراكز والجهات المانحة، التحقق من التراخيص الحكومية، تقارير النشاط الطلابي، وبلاغات الأمان الفورية.</p>
          </div>

          <div class="dash-hero-actions">
            <button type="button" class="btn-primary-action" id="markAllReadBtn" onclick="markAllNotificationsRead();">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>تحديد الكل كمقروء</span>
            </button>
            <button type="button" class="btn-outline-action" onclick="exportAdminData('txt', 'سجل_تنبيهات_الإدارة_العامة')">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>تصدير التقرير الرقابي</span>
            </button>
          </div>
        </div>
      </section>

      <!-- شبكة المؤشرات السريعة للإشعارات (4 KPI Stats) -->
      <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-sm">
          <div class="text-xs text-slate-500 font-bold mb-1">إجمالي التنبيهات</div>
          <div class="text-2xl font-bold text-slate-900 font-poppins" id="statTotalNotifs">8</div>
          <span class="text-[11px] text-slate-400">سجل الرقابة الموحد</span>
        </div>
        <div class="bg-white border border-blue-200 p-4 rounded-2xl shadow-sm bg-gradient-to-br from-white to-blue-50/30">
          <div class="text-xs text-blue-700 font-bold mb-1">تتطلب إجراءً فورياً</div>
          <div class="text-2xl font-bold text-blue-600 font-poppins" id="statUnreadNotifs">5</div>
          <span class="text-[11px] text-blue-500 font-bold">بانتظار قرار المشرف</span>
        </div>
        <div class="bg-white border border-emerald-200 p-4 rounded-2xl shadow-sm">
          <div class="text-xs text-emerald-700 font-bold mb-1">مراكز وجهات مانحة</div>
          <div class="text-2xl font-bold text-emerald-600 font-poppins">3</div>
          <span class="text-[11px] text-emerald-600">طلبات توثيق جديدة</span>
        </div>
        <div class="bg-white border border-purple-200 p-4 rounded-2xl shadow-sm">
          <div class="text-xs text-purple-700 font-bold mb-1">الأمان والنظام</div>
          <div class="text-2xl font-bold text-purple-600 font-poppins">2</div>
          <span class="text-[11px] text-purple-600">حالة الخوادم والنسخ</span>
        </div>
      </section>

      <!-- شريط أدوات الفلترة والبحث -->
      <div class="bg-white border border-slate-200 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 mb-6 shadow-sm">
        <!-- التبويبات -->
        <div class="flex flex-wrap items-center gap-2" id="notifTabs">
          <button class="filter-tab-pill active" data-category="all">
            <span>كافة التنبيهات</span>
            <span class="font-poppins text-xs px-2 py-0.5 rounded-full bg-slate-200/60 text-slate-800" id="badgeAllCount">8</span>
          </button>
          <button class="filter-tab-pill" data-category="unread">
            <span>تتطلب إجراء</span>
            <span class="font-poppins text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 font-bold" id="badgeUnreadCount">5</span>
          </button>
          <button class="filter-tab-pill" data-category="partner">
            <span>المراكز التدريبية</span>
            <span class="font-poppins text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">3</span>
          </button>
          <button class="filter-tab-pill" data-category="donor">
            <span>المنح والمؤسسات</span>
            <span class="font-poppins text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">2</span>
          </button>
          <button class="filter-tab-pill" data-category="system">
            <span>الأمان والنظام</span>
            <span class="font-poppins text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">2</span>
          </button>
        </div>

        <!-- حقل البحث السريع -->
        <div class="relative min-w-[260px]">
          <input type="text" id="notifSearchInput" placeholder="بحث بعنوان التنبيه أو اسم الجهة..." class="w-full pr-9 pl-4 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 bg-white">
          <span class="material-symbols-outlined absolute right-2.5 top-2.5 text-slate-400 text-sm">search</span>
        </div>
      </div>

      <!-- قائمة بطاقات التنبيهات الإدارية -->
      <section class="space-y-4" id="notifsContainer">

        <!-- تنبيه 1: طلب اعتماد مركز جديد (غير مقروء) -->
        <article class="notif-item-card is-unread" data-category="partner" data-status="unread">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-blue-50 text-blue-600 border border-blue-200">
                <span class="material-symbols-outlined text-2xl">domain_add</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="unread-indicator-dot" title="غير مقروء"></span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">طلب اعتماد مركز تدريب</span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">بانتظار مصادقة الترخيص</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">منذ 10 دقائق</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">طلب تسجيل واعتماد مركز جديد: أكاديمية رواد المستقبل للتدريب المتقدم</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  قدّم المركز السجل التجاري ورخصة مزاولة التدريب المعتمدة من وزارة التعليم العالي، بانتظار قرار التوثيق لمنحه لوحة تحكم المركز الرسمية.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs rounded-lg font-bold mark-single-btn" onclick="markSingleAsRead(this)">تحديد كمقروء</button>
              <a href="admin-partners-analytics.html" class="btn-primary-action text-xs py-1.5 px-3 rounded-lg font-bold">معاينة واعتماد المركز</a>
            </div>
          </div>
        </article>

        <!-- تنبيه 2: طلب تسجيل جهة مانحة (غير مقروء) -->
        <article class="notif-item-card is-unread" data-category="donor" data-status="unread">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-emerald-50 text-emerald-600 border border-emerald-200">
                <span class="material-symbols-outlined text-2xl">account_balance</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="unread-indicator-dot" title="غير مقروء"></span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">طلب توثيق جهة مانحة</span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-poppins">PAL-DONOR-2024-8841</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">اليوم، 10:30 ص</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">طلب انضمام جهة مانحة: مؤسسة الأمل لدعم التعليم والتميز الأكاديمي</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  ترغب المؤسسة في طرح 12 منحة دراسية للعام الحالي بميزانية مرصودة 250,000 شيكل، تم التحقق من شهادة التسجيل لدى وزارة الداخلية.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs rounded-lg font-bold mark-single-btn" onclick="markSingleAsRead(this)">تحديد كمقروء</button>
              <a href="admin-scholarships.html" class="btn-primary-action text-xs py-1.5 px-3 rounded-lg font-bold">مراجعة ملف المؤسسة والمنح</a>
            </div>
          </div>
        </article>

        <!-- تنبيه 3: تقرير النشاط الأكاديمي (غير مقروء) -->
        <article class="notif-item-card is-unread" data-category="system" data-status="unread">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-purple-50 text-purple-600 border border-purple-200">
                <span class="material-symbols-outlined text-2xl">insights</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="unread-indicator-dot" title="غير مقروء"></span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200">تقرير الذكاء الاصطناعي الشهري</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">اليوم، 09:15 ص</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">ارتفاع إقبال الطلاب على اختبار التوجيه المهني: تجاوز 12,450 طالباً هذا الشهر</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  أظهرت التحليلات نمواً بنسبة 34% في الإقبال على تخصصات الذكاء الاصطناعي والأمن السيبراني، مع استقرار مؤشر دقة التوصيات عند 96.2%.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs rounded-lg font-bold mark-single-btn" onclick="markSingleAsRead(this)">تحديد كمقروء</button>
              <a href="admin-Analyses and Reports.html" class="btn-primary-action text-xs py-1.5 px-3 rounded-lg font-bold">استعراض التحليلات والرسوم</a>
            </div>
          </div>
        </article>

        <!-- تنبيه 4: تذكرة دعم فني عاجلة (غير مقروء) -->
        <article class="notif-item-card is-unread" data-category="system" data-status="unread">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-amber-50 text-amber-600 border border-amber-200">
                <span class="material-symbols-outlined text-2xl">support_agent</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="unread-indicator-dot" title="غير مقروء"></span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">تذكرة دعم فني عاجلة</span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-poppins">TICKET-9921</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">أمس، 06:20 م</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">استفسار تكامل برمجي (API): جامعة النجاح الوطنية تطلب تحديث شهادة الأمان</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  تطلب عمادة القبول والتسجيل تجديد مفتاح التكامل الأكاديمي الموحد لمزامنة درجات التوجيهي وبيانات المقبولين تلقائياً.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs rounded-lg font-bold mark-single-btn" onclick="markSingleAsRead(this)">تحديد كمقروء</button>
              <a href="admin-technicalSupport.html" class="btn-primary-action text-xs py-1.5 px-3 rounded-lg font-bold">متابعة التذكرة الفنية</a>
            </div>
          </div>
        </article>

        <!-- تنبيه 5: تدقيق مستندات طلاب (غير مقروء) -->
        <article class="notif-item-card is-unread" data-category="partner" data-status="unread">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-blue-50 text-blue-600 border border-blue-200">
                <span class="material-symbols-outlined text-2xl">verified_user</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="unread-indicator-dot" title="غير مقروء"></span>
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">تدقيق ومصادقة وثائق</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">أمس، 03:40 م</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">15 طالباً بانتظار مصادقة الشهادات الأكاديمية والوثائق الرسمية</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  أكمل الطلاب رفع كشوف الدرجات الرسمية للتوجيهي لإتمام إجراءات مطابقة القبول في الجامعات الشريكة.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs rounded-lg font-bold mark-single-btn" onclick="markSingleAsRead(this)">تحديد كمقروء</button>
              <a href="admin-StudentManagement.html" class="btn-primary-action text-xs py-1.5 px-3 rounded-lg font-bold">لوحة تدقيق الطلاب</a>
            </div>
          </div>
        </article>

        <!-- تنبيه 6: نسخ احتياطي ناجح (مقروء) -->
        <article class="notif-item-card" data-category="system" data-status="read">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-slate-100 text-slate-600 border border-slate-200">
                <span class="material-symbols-outlined text-2xl">cloud_sync</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">نسخ احتياطي سحابي</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">منذ يومين</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">اكتمل النسخ الاحتياطي التلقائي لقاعدة البيانات بنجاح (حجم: 4.8 GB)</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  تم تشفير وتخزين النسخة الاحتياطية اليومية في الخوادم السحابية الآمنة وفق معايير الأمان المعتمدة.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span class="text-xs text-slate-500 font-bold">مكتمل تلقائياً ✓</span>
            </div>
          </div>
        </article>

        <!-- تنبيه 7: تخريج دورة تدريبية (مقروء) -->
        <article class="notif-item-card" data-category="partner" data-status="read">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-slate-100 text-slate-600 border border-slate-200">
                <span class="material-symbols-outlined text-2xl">school</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">تخريج دورة تدريبية</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">منذ 3 أيام</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">تخريج 48 متدرباً في مسار الذكاء الاصطناعي لدى أكاديمية رواد المستقبل</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  تم إصدار الشهادات الرقمية المعتمدة رسمياً وتوثيق سجل الساعات التدريبية للملتحقين.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <a href="admin-CoursesManagement.html" class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs rounded-lg font-bold">إدارة الدورات</a>
            </div>
          </div>
        </article>

        <!-- تنبيه 8: تحديث أمني (مقروء) -->
        <article class="notif-item-card" data-category="system" data-status="read">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <div class="notif-icon-circle bg-slate-100 text-slate-600 border border-slate-200">
                <span class="material-symbols-outlined text-2xl">security</span>
              </div>
              <div>
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">تحديث أمني</span>
                  <span class="text-xs text-slate-400 font-poppins mr-auto">منذ 5 أيام</span>
                </div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">تفعيل ميزة المصادقة الثنائية (2FA) لجميع حسابات المشرفين والإدارة</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                  تم تطبيق سياسة الأمان الإلزامية لحماية لوحات التحكم والبيانات الحساسة للطلاب والجهات الشريكة.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span class="text-xs text-slate-500 font-bold">مفعل بنجاح ✓</span>
            </div>
          </div>
        </article>

      </section>

    </main>
  </div>

  <!-- التفاعلات البرمجية لصفحة إشعارات الإدارة -->
  <script>
    function markSingleAsRead(btn) {
      var card = btn.closest('.notif-item-card');
      if (card && card.classList.contains('is-unread')) {
        card.classList.remove('is-unread');
        card.setAttribute('data-status', 'read');
        var dot = card.querySelector('.unread-indicator-dot');
        if (dot) dot.remove();
        btn.remove();
        updateNotificationCounters();
        alert('تم تحديد التنبيه الرقابي كمقروء ومؤرشف.');
      }
    }

    function markAllNotificationsRead() {
      var unreadCards = document.querySelectorAll('.notif-item-card.is-unread');
      unreadCards.forEach(function(card) {
        card.classList.remove('is-unread');
        card.setAttribute('data-status', 'read');
        var dot = card.querySelector('.unread-indicator-dot');
        if (dot) dot.remove();
        var singleBtn = card.querySelector('.mark-single-btn');
        if (singleBtn) singleBtn.remove();
      });

      var topbarBadge = document.querySelector('.notif-badge');
      if (topbarBadge) topbarBadge.style.display = 'none';

      updateNotificationCounters();
      alert('تم تحديد كافة التنبيهات الرقابية كمقروءة بنجاح!');
    }

    function updateNotificationCounters() {
      var unreadCards = document.querySelectorAll('.notif-item-card[data-status="unread"]');
      var unreadCount = unreadCards.length;

      var statEl = document.getElementById('statUnreadNotifs');
      if (statEl) statEl.textContent = unreadCount;

      var badgeUnread = document.getElementById('badgeUnreadCount');
      if (badgeUnread) badgeUnread.textContent = unreadCount;

      var heroCount = document.getElementById('heroUnreadCount');
      if (heroCount) {
        heroCount.textContent = unreadCount > 0 ? (unreadCount + ' تنبيهات رقابية بانتظار الإجراء') : 'كافة التنبيهات مقروءة ومكتملة';
      }
    }

    function exportAdminData(format, filename) {
      var content = '=== تقرير التنبيهات والإشعارات الرقابية للإدارة المركزية ===\\n' +
                    'المنصة: NextStep AI Management Portal\\n' +
                    'تاريخ التصدير: ' + new Date().toLocaleDateString('ar-EG') + '\\n\\n' +
                    '1. طلب اعتماد مركز تدريب جديد: أكاديمية رواد المستقبل (بانتظار القرار)\\n' +
                    '2. طلب انضمام جهة مانحة: مؤسسة الأمل لدعم التعليم (مرخص)\\n' +
                    '3. تقرير النشاط الأكاديمي الشهري: 12,450 طالب مسجل\\n' +
                    '4. تذكرة دعم فني عاجلة: جامعة النجاح الوطنية (API)\\n' +
                    '5. تدقيق ومصادقة وثائق: 15 طالباً بانتظار الاعتماد\\n';

      var blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = (filename || 'سجل_تنبيهات_الإدارة') + '.txt';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    }

    document.addEventListener('DOMContentLoaded', function() {
      var tabs = document.querySelectorAll('#notifTabs .filter-tab-pill');
      var cards = document.querySelectorAll('.notif-item-card');
      var searchInput = document.getElementById('notifSearchInput');

      function applyFilter() {
        var activeTab = document.querySelector('#notifTabs .filter-tab-pill.active');
        var filter = activeTab ? activeTab.getAttribute('data-category') : 'all';
        var query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        cards.forEach(function(card) {
          var cardCategory = card.getAttribute('data-category');
          var cardStatus = card.getAttribute('data-status');
          var cardText = card.textContent.toLowerCase();

          var matchFilter = false;
          if (filter === 'all') {
            matchFilter = true;
          } else if (filter === 'unread') {
            matchFilter = (cardStatus === 'unread');
          } else {
            matchFilter = (cardCategory === filter);
          }

          var matchSearch = !query || cardText.includes(query);

          if (matchFilter && matchSearch) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      }

      tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
          tabs.forEach(function(t) { t.classList.remove('active'); });
          tab.classList.add('active');
          applyFilter();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
      }
    });
  </script>

  <!-- السكريبت الموحد للقائمة الجانبية للأدمن -->
  <script src="../../js/admin-sidebar.js"></script>
</body>
</html>
