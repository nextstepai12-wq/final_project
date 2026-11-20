<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>التقارير والتحليلات — لوحة الإدارة الذكية | NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins & Manrope (وفق وثيقة الهوية البصرية الرسمية لـ NextStep AI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

  <!-- External CSS Stylesheets: الهيدر الموحد وقائمة الحساب -->
  <link rel="stylesheet" href="../../css/header.css">
  <link rel="stylesheet" href="../../css/header-dashboard-account.css">

  <!-- Master Admin Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">

  <!-- Reports & Analytics Dedicated Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-Analyses and Reports.css">

  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-sidebar.css">
</head>
<body data-page="reports">

  <!-- ======================================================================
       1. الهيدر الموحد (Site Header) — مطابق لصفحات الأدمن 100%
       ====================================================================== -->
  <header class="site-header ready" dir="ltr">
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>

    <div class="nav-inner">
      <!-- اليسار: الشعار الرسمي للمنصة -->
      <a href="admin-dashboard.html" class="brand-mark">
        <span class="brand-logo-box">
          <img src="../../assets/logo.png" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">
          NextStep<span>AI</span>
        </div>
      </a>

      <!-- اليمين: أدوات الإجراءات السريعة وحساب المشرف بتنسيق صفحات الأدمن الموحد -->
      <div class="nav-actions">
        <!-- زر التحديث السريع -->
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button">
          <svg id="topbarRefreshIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات -->
        <a href="admin-notifications.html" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات" aria-label="الإشعارات">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <!-- كبسولة حساب المشرف والقائمة المنسدلة الموحدة -->
        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="m6 9 6 6 6-6"></path>
            </svg>
            <span class="account-meta">
              <span class="name">أحمد التميمي</span>
              <span class="role">مدير النظام (Admin)</span>
            </span>
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </span>
          </button>

          <!-- القائمة المنسدلة (Dropdown) بتنسيق header-dashboard-account.css -->
          <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
              <span class="user-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
              </span>
              <div>
                <div class="name">أحمد التميمي</div>
                <div class="role">مدير النظام (Admin)</div>
              </div>
            </div>

            <div class="dd-list">
              <a href="admin-dashboard.html" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                  <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                  <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                  <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>لوحة التحكم الرئيسية</span>
              </a>

              <a href="../dashboard/settings-general.html" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="3"></circle>
                  <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                </svg>
                <span>الإعدادات</span>
              </a>

              <div class="dd-divider"></div>

              <a href="../../index.html" class="dd-item logout" onclick="if(window.showToast)showToast('تم تسجيل الخروج بنجاح');">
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

        <!-- زر فتح القائمة للشاشات الصغيرة -->
        <button class="topbar-hamburger-btn" id="mobileNavToggle" aria-label="فتح القائمة">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <!-- خلفية التعتيم للشاشات الصغيرة -->
  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>

  <!-- التخطيط الرئيسي للأدمن -->
  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- القائمة الجانبية الموحدة -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="reports">
      <!-- يتم حقنها تلقائياً عبر سكريبت admin-sidebar.js -->
    </aside>

    <!-- المحتوى الرئيسي لصفحة التقارير والتحليلات -->
    <main class="main admin-content-body" id="adminMainContent">

      <!-- ====================================================================
           1. البانر الترحيبي الملكي الموسع (Royal Dash Hero) — مطابق لصفحات لوحة المشرف 100%
           ==================================================================== -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">

            <!-- وسم العنوان والاعتماد -->
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Reports &amp; Smart Analytics • التقارير ومؤشرات التحليل الذكية</span>
            </div>

            <div class="hero-title-flex">
              <h1 class="dash-hero-title">التقارير والتحليلات</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <span class="pulse-dot" style="background:#35D0FF; box-shadow:0 0 0 0 rgba(53,208,255,0.7); width:8px; height:8px; border-radius:50%; display:inline-block;"></span>
                <span class="badge-count">مباشر ومُحدث تلقائي</span>
              </span>
            </div>
            <p class="dash-hero-desc">لوحة أداء المنصة وسلوك المستخدمين والمخرجات الذكية لاتخاذ القرارات مبنية على البيانات.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action" id="tabBtnAnalytics" onclick="switchAnalyticsTab('analytics')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                <span>عرض التحليلات</span>
              </button>

              <button type="button" class="btn-outline-action" id="tabBtnLog" onclick="switchAnalyticsTab('log')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <span>سجل التصدير</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" onclick="openModal('modalExportReport')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير التقرير (PDF/CSV)</span>
              </button>
            </div>

            <!-- بطاقة مؤشر كفاءة الذكاء الاصطناعي والتحديث الفوري -->
            <div class="ai-accuracy-badge-box hero-accuracy-box">
              <div class="ai-acc-icon">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">كفاءة محرك التحليلات <span class="font-poppins">99.8%</span></span>
                <span class="ai-acc-sub">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                  <span>تحديث فوري</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ====================================================================
           2. شريط التصفية والفرز الزمني (Filters Bar)
           ==================================================================== -->
      <section class="reports-filter-bar">
        <div class="filters-inputs-wrap">
          <!-- فلتر الفترة -->
          <div class="filter-select-box">
            <select id="filterPeriod" aria-label="الفترة الزمنية">
              <option value="30d">الفترة: آخر 30 يوم</option>
              <option value="7d">الفترة: آخر 7 أيام</option>
              <option value="today">الفترة: اليوم</option>
              <option value="90d">الفترة: آخر 3 أشهر</option>
              <option value="year">الفترة: العام الأكاديمي 2026</option>
            </select>
            <svg class="select-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
          </div>

          <!-- فلتر العائلة الأكاديمية -->
          <div class="filter-select-box">
            <select id="filterFamily" aria-label="العائلة الأكاديمية">
              <option value="all">العائلة: جميع العائلات</option>
              <option value="cs">الحوسبة والذكاء الاصطناعي</option>
              <option value="eng">الهندسة والتقنية</option>
              <option value="biz">الأعمال والإدارة</option>
              <option value="design">التصميم والفنون الرقمية</option>
              <option value="science">العلوم والبيئة</option>
            </select>
            <svg class="select-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
          </div>

          <!-- فلتر القناة والمستخدمين -->
          <div class="filter-select-box">
            <select id="filterChannel" aria-label="القناة والمستخدمين">
              <option value="all">القناة: جميع المستخدمين</option>
              <option value="students">طلاب المدارس الثانوية</option>
              <option value="university">طلاب الجامعات</option>
              <option value="graduates">الخريجون والباحثون عن عمل</option>
            </select>
            <svg class="select-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
          </div>
        </div>

        <div class="filter-actions-wrap">
          <button type="button" class="btn-filter-apply" onclick="applyReportsFilters()">تطبيق الفلتر</button>
          <button type="button" class="btn-filter-reset" onclick="resetReportsFilters()">إعادة تعيين</button>
        </div>
      </section>

      <!-- ====================================================================
           3. بطاقات المؤشرات الرئيسية (4 Summary KPI Cards)
           ==================================================================== -->
      <section class="kpi-cards-grid">
        <!-- كرت 1: المستخدمون النشطون -->
        <div class="kpi-card">
          <div class="kpi-card-header">
            <h3 class="kpi-title">المستخدمون النشطون</h3>
            <div class="kpi-icon-avatar blue">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-block">
            <span class="kpi-number" id="kpiUsersNum">12,480</span>
            <span class="kpi-growth-pill positive">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
              <span>+14%</span>
            </span>
          </div>
          <p class="kpi-subtext">مقارنة بالفترة السابقة</p>
        </div>

        <!-- كرت 2: الاستبيانات المكتملة -->
        <div class="kpi-card">
          <div class="kpi-card-header">
            <h3 class="kpi-title">الاستبيانات المكتملة</h3>
            <div class="kpi-icon-avatar cyan">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value-block">
            <span class="kpi-number" id="kpiSurveysNum">8,920</span>
            <span class="kpi-growth-pill positive">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
              <span>+9%</span>
            </span>
          </div>
          <p class="kpi-subtext">مقارنة بالفترة السابقة</p>
        </div>

        <!-- كرت 3: التوصيات الصادرة -->
        <div class="kpi-card">
          <div class="kpi-card-header">
            <h3 class="kpi-title">التوصيات الصادرة</h3>
            <div class="kpi-icon-avatar purple">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
              </svg>
            </div>
          </div>
          <div class="kpi-value-block">
            <span class="kpi-number" id="kpiRecsNum">7,640</span>
            <span class="kpi-growth-pill positive">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
              <span>+23%</span>
            </span>
          </div>
          <p class="kpi-subtext">مقارنة بالفترة السابقة</p>
        </div>

        <!-- كرت 4: طلبات الدعم الفني -->
        <div class="kpi-card">
          <div class="kpi-card-header">
            <h3 class="kpi-title">طلبات الدعم الفني</h3>
            <div class="kpi-icon-avatar gray">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-block">
            <span class="kpi-number" id="kpiTicketsNum">186</span>
            <span class="kpi-growth-pill positive-light">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
              <span>-8%</span>
            </span>
          </div>
          <p class="kpi-subtext">مؤشر إيجابي لانخفاض المشاكل</p>
        </div>
      </section>

      <!-- ====================================================================
           4. قسم مسار المستخدم (User Funnel Card)
           ==================================================================== -->
      <section class="funnel-analytics-card">
        <div class="section-card-head">
          <div class="section-head-title-wrap">
            <div class="section-head-icon">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
            </div>
            <div>
              <h2 class="section-title">مسار المستخدم (User Funnel)</h2>
              <p class="section-subtitle">رحلة المستخدم من الدخول إلى الحصول على التوصية الذكية واستكشاف التخصص.</p>
            </div>
          </div>
          <span class="section-header-badge">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>ملاحظة ذكية: 71% من إجمالي الزوار وصلوا لمرحلة التوصية المكتملة</span>
          </span>
        </div>

        <!-- خطوات القمع الستة -->
        <div class="funnel-steps-row">
          <!-- خطوة 1 -->
          <div class="funnel-step-box">
            <div class="step-meta-top">
              <span class="step-color-dot" style="background:#2563EB;"></span>
              <span class="step-badge-num">المرحلة 01</span>
            </div>
            <h4 class="step-name-title">المستخدمون الجدد</h4>
            <div class="step-count-number">12,480</div>
            <span class="step-ratio-pill">حصة الوصول 100%</span>
          </div>

          <!-- خطوة 2 -->
          <div class="funnel-step-box">
            <div class="step-meta-top">
              <span class="step-color-dot" style="background:#06B6D4;"></span>
              <span class="step-badge-num">المرحلة 02</span>
            </div>
            <h4 class="step-name-title">بدأوا الاستبيان</h4>
            <div class="step-count-number">9,820</div>
            <span class="step-ratio-pill">معدل تحويل 78.7%</span>
          </div>

          <!-- خطوة 3 -->
          <div class="funnel-step-box">
            <div class="step-meta-top">
              <span class="step-color-dot" style="background:#0D9488;"></span>
              <span class="step-badge-num">المرحلة 03</span>
            </div>
            <h4 class="step-name-title">أكملوا الاستبيان</h4>
            <div class="step-count-number">8,920</div>
            <span class="step-ratio-pill">إكمال من البدء 90.8%</span>
          </div>

          <!-- خطوة 4 -->
          <div class="funnel-step-box">
            <div class="step-meta-top">
              <span class="step-color-dot" style="background:#10B981;"></span>
              <span class="step-badge-num">المرحلة 04</span>
            </div>
            <h4 class="step-name-title">حصلوا على توصية</h4>
            <div class="step-count-number">7,640</div>
            <span class="step-ratio-pill">من المكتملين 85.7%</span>
          </div>

          <!-- خطوة 5 -->
          <div class="funnel-step-box">
            <div class="step-meta-top">
              <span class="step-color-dot" style="background:#6366F1;"></span>
              <span class="step-badge-num">المرحلة 05</span>
            </div>
            <h4 class="step-name-title">استكشفوا تخصصاً</h4>
            <div class="step-count-number">6,320</div>
            <span class="step-ratio-pill">تفاعل التخصصات 82.7%</span>
          </div>

          <!-- خطوة 6 -->
          <div class="funnel-step-box">
            <div class="step-meta-top">
              <span class="step-color-dot" style="background:#8B5CF6;"></span>
              <span class="step-badge-num">المرحلة 06</span>
            </div>
            <h4 class="step-name-title">استكشفوا فرصة</h4>
            <div class="step-count-number">2,840</div>
            <span class="step-ratio-pill">نية التوظيف 44.9%</span>
          </div>
        </div>

        <!-- شريط التقدم التراكمي الملون -->
        <div class="funnel-ribbon-bar">
          <div class="ribbon-seg-1" title="مستخدمون جدد"></div>
          <div class="ribbon-seg-2" title="بدأوا الاستبيان"></div>
          <div class="ribbon-seg-3" title="أكملوا الاستبيان"></div>
          <div class="ribbon-seg-4" title="حصلوا على توصية"></div>
          <div class="ribbon-seg-5" title="استكشفوا تخصصاً"></div>
          <div class="ribbon-seg-6" title="استكشفوا فرصة"></div>
        </div>
        <p class="funnel-ribbon-caption">التوزيع التراكمي لتحويل المستخدمين: معدل التسرب الإجمالي 29% فقط</p>
      </section>

      <!-- ====================================================================
           5. قسم أبعاد الاستبيان الذكي 8D (Smart Survey - 8 Dimensions)
           ==================================================================== -->
      <section class="survey-8d-card">
        <div class="section-card-head">
          <div class="section-head-title-wrap">
            <div class="section-head-icon" style="background:rgba(6,182,212,0.1); color:#0891b2;">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            </div>
            <div>
              <h2 class="section-title">تحليل أبعاد الاستبيان الذكي (Smart Survey — 8 Dimensions)</h2>
              <p class="section-subtitle">متوسط مستوى الأبعاد الشخصية لدى المستخدمين خلال الفترة المحددة للمحاذاة ومعايرة مصفوفة الأوزان.</p>
            </div>
          </div>
          <span class="survey-sample-pill">عينة القياس: 8,920 استبيان مكتمل</span>
        </div>

        <div class="dimensions-8d-grid">
          <!-- بعد 1: تحليلي -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">🧠</span>
                <span class="dim-name">تحليلي (Analytical)</span>
              </div>
              <span class="dim-score-badge">71%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:71%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: تفكير استنتاجي عالي</span>
              <span>الانحراف المعياري: ± 0.14%</span>
            </div>
          </div>

          <!-- بعد 2: تقني -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">💻</span>
                <span class="dim-name">تقني (Technical)</span>
              </div>
              <span class="dim-score-badge">85%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:85%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: توجه تقني وهندسي</span>
              <span>الانحراف المعياري: ± 0.18%</span>
            </div>
          </div>

          <!-- بعد 3: دقة وتفاصيل -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">🎯</span>
                <span class="dim-name">دقة وتفاصيل (Precision)</span>
              </div>
              <span class="dim-score-badge">63%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:63%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: ضبط وتنظيم للمهام</span>
              <span>الانحراف المعياري: ± 0.11%</span>
            </div>
          </div>

          <!-- بعد 4: عملي وتطبيقي -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">🛠</span>
                <span class="dim-name">عملي وتطبيقي (Practical)</span>
              </div>
              <span class="dim-score-badge">79%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:79%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: تجريبي وواقعي مباشر</span>
              <span>الانحراف المعياري: ± 0.09%</span>
            </div>
          </div>

          <!-- بعد 5: سياق واجتماعي -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">❤️</span>
                <span class="dim-name">سياق واجتماعي (Social)</span>
              </div>
              <span class="dim-score-badge">59%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:59%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: تعاطف ودعم للأفراد</span>
              <span>الانحراف المعياري: ± 0.21%</span>
            </div>
          </div>

          <!-- بعد 6: إبداعي وتجريدي -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">💡</span>
                <span class="dim-name">إبداعي وتجريدي (Creative)</span>
              </div>
              <span class="dim-score-badge">51%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:51%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: ابتكار وحل غير نمطي</span>
              <span>الانحراف المعياري: ± 0.16%</span>
            </div>
          </div>

          <!-- بعد 7: تواصل وإقناع -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">💬</span>
                <span class="dim-name">تواصل وإقناع (Communication)</span>
              </div>
              <span class="dim-score-badge">47%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:47%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: تفاوض وعرض الأفكار</span>
              <span>الانحراف المعياري: ± 0.15%</span>
            </div>
          </div>

          <!-- بعد 8: قيادة ومبادرة -->
          <div class="dim-item-card">
            <div class="dim-header-row">
              <div class="dim-title-group">
                <span class="dim-icon">👑</span>
                <span class="dim-name">قيادة ومبادرة (Leadership)</span>
              </div>
              <span class="dim-score-badge">43%</span>
            </div>
            <div class="dim-progress-track">
              <div class="dim-progress-fill" style="width:43%;"></div>
            </div>
            <div class="dim-footer-info">
              <span>التصنيف: توجيه فرق واتخاذ قرار</span>
              <span>الانحراف المعياري: ± 0.17%</span>
            </div>
          </div>
        </div>
      </section>

      <!-- ====================================================================
           6. الشبكة المتوسطة (التخصصات والوظائف الأكثر طلباً)
           ==================================================================== -->
      <section class="middle-two-col-grid">
        <!-- العمود الأيمن: التخصصات والعائلات الأكثر اهتماماً -->
        <div class="column-card-panel">
          <div class="section-card-head">
            <div class="section-head-title-wrap">
              <div class="section-head-icon" style="background:rgba(16,185,129,0.1); color:#059669;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
              </div>
              <h2 class="section-title">التخصصات والعائلات الأكثر اهتماماً</h2>
            </div>
            <span class="section-header-badge" style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe;">توزيع الرغبات</span>
          </div>

          <!-- توزيع الاهتمام حسب العائلات -->
          <div style="display:flex; flex-direction:column; gap:12px;">
            <h4 class="panel-block-subhead">توزيع الاهتمام حسب العائلات الأكاديمية</h4>
            <div class="academic-families-list">
              <div class="family-bar-item">
                <div class="family-meta-row">
                  <span>الحوسبة والذكاء الاصطناعي</span>
                  <span class="family-ratio-label">32%</span>
                </div>
                <div class="family-track"><div class="family-fill" style="width:32%;"></div></div>
              </div>

              <div class="family-bar-item">
                <div class="family-meta-row">
                  <span>الهندسة والتقنية</span>
                  <span class="family-ratio-label">19%</span>
                </div>
                <div class="family-track"><div class="family-fill" style="width:19%; background:linear-gradient(90deg, #06b6d4, #38bdf8);"></div></div>
              </div>

              <div class="family-bar-item">
                <div class="family-meta-row">
                  <span>الأعمال والإدارة</span>
                  <span class="family-ratio-label">14%</span>
                </div>
                <div class="family-track"><div class="family-fill" style="width:14%; background:linear-gradient(90deg, #10b981, #34d399);"></div></div>
              </div>

              <div class="family-bar-item">
                <div class="family-meta-row">
                  <span>التصميم والفنون الرقمية</span>
                  <span class="family-ratio-label">11%</span>
                </div>
                <div class="family-track"><div class="family-fill" style="width:11%; background:linear-gradient(90deg, #8b5cf6, #a78bfa);"></div></div>
              </div>

              <div class="family-bar-item">
                <div class="family-meta-row">
                  <span>العلوم والبيئة</span>
                  <span class="family-ratio-label">9%</span>
                </div>
                <div class="family-track"><div class="family-fill" style="width:9%; background:linear-gradient(90deg, #f59e0b, #fbbf24);"></div></div>
              </div>

              <div class="family-bar-item">
                <div class="family-meta-row">
                  <span>مجالات أخرى</span>
                  <span class="family-ratio-label">15%</span>
                </div>
                <div class="family-track"><div class="family-fill" style="width:15%; background:linear-gradient(90deg, #64748b, #94a3b8);"></div></div>
              </div>
            </div>
          </div>

          <!-- أكثر التخصصات استكشافاً -->
          <div style="display:flex; flex-direction:column; gap:12px; margin-top:6px;">
            <h4 class="panel-block-subhead">أكثر التخصصات استكشافاً (عدد الزيارات الفريدة)</h4>
            <div class="top-specialties-ranked">
              <div class="specialty-rank-item">
                <div class="specialty-lead">
                  <span class="rank-badge-num">1</span>
                  <span class="specialty-name">علوم الحاسوب (Computer Science)</span>
                </div>
                <span class="specialty-visits">1,245 زيارة</span>
              </div>

              <div class="specialty-rank-item">
                <div class="specialty-lead">
                  <span class="rank-badge-num">2</span>
                  <span class="specialty-name">الذكاء الاصطناعي وتعلم الآلة</span>
                </div>
                <span class="specialty-visits">965 زيارة</span>
              </div>

              <div class="specialty-rank-item">
                <div class="specialty-lead">
                  <span class="rank-badge-num">3</span>
                  <span class="specialty-name">هندسة البرمجيات</span>
                </div>
                <span class="specialty-visits">893 زيارة</span>
              </div>

              <div class="specialty-rank-item">
                <div class="specialty-lead">
                  <span class="rank-badge-num">4</span>
                  <span class="specialty-name">الأمن السيبراني والتحري الرقمي</span>
                </div>
                <span class="specialty-visits">759 زيارة</span>
              </div>

              <div class="specialty-rank-item">
                <div class="specialty-lead">
                  <span class="rank-badge-num">5</span>
                  <span class="specialty-name">إدارة الأعمال وتحليل النظم</span>
                </div>
                <span class="specialty-visits">549 زيارة</span>
              </div>
            </div>
          </div>
        </div>

        <!-- العمود الأيسر: الوظائف والمهارات الأكثر طلباً -->
        <div class="column-card-panel">
          <div class="section-card-head">
            <div class="section-head-title-wrap">
              <div class="section-head-icon" style="background:rgba(37,99,235,0.1); color:#2563eb;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
              </div>
              <h2 class="section-title">الوظائف والمهارات الأكثر طلباً</h2>
            </div>
            <span class="section-header-badge" style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe;">مؤشرات السوق</span>
          </div>

          <!-- كروت سريعة للوظائف -->
          <div class="quick-jobs-stats-row">
            <div class="job-quick-pill-card">
              <span class="job-quick-label">إجمالي الوظائف</span>
              <span class="job-quick-val">1,840</span>
            </div>
            <div class="job-quick-pill-card">
              <span class="job-quick-label">العمل عن بعد</span>
              <span class="job-quick-val">620</span>
            </div>
            <div class="job-quick-pill-card">
              <span class="job-quick-label">العمل الهجين</span>
              <span class="job-quick-val">340</span>
            </div>
          </div>

          <!-- المهارات الأكثر طلباً -->
          <div style="display:flex; flex-direction:column; gap:12px; margin-top:4px;">
            <h4 class="panel-block-subhead">المهارات الأكثر طلباً في إعلانات التوظيف</h4>
            <div class="skills-demand-list">
              <div class="skill-demand-row">
                <div class="skill-meta">
                  <span>لغة بايثون (Python)</span>
                  <span class="skill-percent-label">64% من الإعلانات</span>
                </div>
                <div class="skill-track"><div class="skill-fill" style="width:64%;"></div></div>
              </div>

              <div class="skill-demand-row">
                <div class="skill-meta">
                  <span>قواعد البيانات واستعلامات (SQL)</span>
                  <span class="skill-percent-label">58% من الإعلانات</span>
                </div>
                <div class="skill-track"><div class="skill-fill" style="width:58%;"></div></div>
              </div>

              <div class="skill-demand-row">
                <div class="skill-meta">
                  <span>تحليل البيانات وتصويرها (Data Analytics)</span>
                  <span class="skill-percent-label">52% من الإعلانات</span>
                </div>
                <div class="skill-track"><div class="skill-fill" style="width:52%;"></div></div>
              </div>

              <div class="skill-demand-row">
                <div class="skill-meta">
                  <span>تعلم الآلة والنماذج التوليدية (Machine Learning)</span>
                  <span class="skill-percent-label">52% من الإعلانات</span>
                </div>
                <div class="skill-track"><div class="skill-fill" style="width:52%;"></div></div>
              </div>

              <div class="skill-demand-row">
                <div class="skill-meta">
                  <span>التواصل المرن والعمل الجماعي (Soft Skills)</span>
                  <span class="skill-percent-label">45% من الإعلانات</span>
                </div>
                <div class="skill-track"><div class="skill-fill" style="width:45%; background:linear-gradient(90deg, #10b981, #34d399);"></div></div>
              </div>
            </div>
          </div>

          <!-- مؤشر المطابقة مع السوق -->
          <div class="market-match-box">
            <svg class="match-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <p class="match-text">معدل مطابقة مخرجات الخريجين لاحتياج السوق: 84.6% توافق مرتفع</p>
          </div>
        </div>
      </section>

      <!-- ====================================================================
           7. قسم أبرز المؤشرات الاستراتيجية (Strategic Insights)
           ==================================================================== -->
      <section class="strategic-insights-section">
        <div class="section-card-head">
          <div class="section-head-title-wrap">
            <div class="section-head-icon" style="background:rgba(99,102,241,0.1); color:#4f46e5;">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
            </div>
            <div>
              <h2 class="section-title">أبرز المؤشرات الاستراتيجية</h2>
              <p class="section-subtitle">مؤشرات مستخلصة من بيانات الاستبيانات المكتملة وحالة الفجوة المعرفية لدعم اتخاذ القرار وتوجيه المسارات.</p>
            </div>
          </div>
        </div>

        <div class="strategic-insights-grid">
          <!-- كرت 1 -->
          <div class="insight-card">
            <div class="insight-card-top">
              <div class="insight-badge-row">
                <span class="insight-type-pill green">
                  <span>↗</span>
                  <span>اتجاه صاعد</span>
                </span>
                <span class="insight-cat-tag">مجالات التعليم</span>
              </div>
              <h3 class="insight-title">ارتفاع الاهتمام بالحوسبة والذكاء الاصطناعي</h3>
              <p class="insight-desc">يمثل الاهتمام بالذكاء نسبة 32% مقارنة بالفترة السابقة، مما يستدعي توفير برامج تدريبية وتوجيه ذكي إضافي.</p>
            </div>
            <button type="button" class="insight-cta-btn" onclick="openInsightDetail('ai_trend')">
              <span>عرض التفاصيل</span>
              <span aria-hidden="true">←</span>
            </button>
          </div>

          <!-- كرت 2 -->
          <div class="insight-card">
            <div class="insight-card-top">
              <div class="insight-badge-row">
                <span class="insight-type-pill yellow">
                  <span>⚠</span>
                  <span>يحتاج متابعة</span>
                </span>
                <span class="insight-cat-tag">مسار التحويل</span>
              </div>
              <h3 class="insight-title">انخفاض إكمال الاستبيان في خطوة المهارات العملية</h3>
              <p class="insight-desc">21% من المستخدمين الذين بدأوا الاستبيان توقفوا عند خطوة تقييم المهارات الفنية، مما يقتضي تبسيط صياغة الأسئلة.</p>
            </div>
            <button type="button" class="insight-cta-btn" onclick="openInsightDetail('funnel_drop')">
              <span>تحليل الأسباب</span>
              <span aria-hidden="true">←</span>
            </button>
          </div>

          <!-- كرت 3 -->
          <div class="insight-card">
            <div class="insight-card-top">
              <div class="insight-badge-row">
                <span class="insight-type-pill blue">
                  <span>★</span>
                  <span>فرصة استراتيجية</span>
                </span>
                <span class="insight-cat-tag">سوق الوظائف</span>
              </div>
              <h3 class="insight-title">ارتفاع الطلب على مهارات Python و SQL</h3>
              <p class="insight-desc">تكررت هذه المهارات في أكثر من ثلثي الوظائف الذكية المرصودة، مما يؤكد ضرورة ربط مسارات التوجيه بالبرمجة.</p>
            </div>
            <button type="button" class="insight-cta-btn" onclick="openInsightDetail('python_demand')">
              <span>عرض الوظائف</span>
              <span aria-hidden="true">←</span>
            </button>
          </div>

          <!-- كرت 4 -->
          <div class="insight-card">
            <div class="insight-card-top">
              <div class="insight-badge-row">
                <span class="insight-type-pill purple">
                  <span>⚙</span>
                  <span>مؤشر دعم فني</span>
                </span>
                <span class="insight-cat-tag">مركز التذاكر</span>
              </div>
              <h3 class="insight-title">ارتباط طلبات الدعم المتعلقة بنتائج الاستبيان</h3>
              <p class="insight-desc">رصد زيادة طفيفة في استفسارات الطلاب بنسبة 14% حول كيفية استعراض نتائج الاستبيان، وتم تحسين التغذية الراجعة التلقائية.</p>
            </div>
            <button type="button" class="insight-cta-btn" onclick="openInsightDetail('support_correlation')">
              <span>عرض التذاكر</span>
              <span aria-hidden="true">←</span>
            </button>
          </div>
        </div>
      </section>

      <!-- ====================================================================
           8. قسم آخر التقارير الصادرة (Recent Reports Table)
           ==================================================================== -->
      <section class="reports-table-card" id="recentReportsSection">
        <div class="section-card-head">
          <div>
            <h2 class="section-title">آخر التقارير الصادرة</h2>
            <p class="section-subtitle">نسخ معتمدة جاهزة للأرشفة والمشاركة الإدارية بجميع الصيغ.</p>
          </div>
          <a href="#" class="table-action-link" onclick="openModal('modalExportReport'); return false;">
            <span>عرض جميع التقارير السابقة</span>
            <span>←</span>
          </a>
        </div>

        <div class="table-responsive-wrapper">
          <table class="modern-reports-table">
            <thead>
              <tr>
                <th>عنوان التقرير</th>
                <th>مجال التقرير</th>
                <th>فترة التغطية</th>
                <th>تاريخ الإصدار</th>
                <th>إجراءات التنزيل</th>
              </tr>
            </thead>
            <tbody>
              <!-- تقرير 1 -->
              <tr>
                <td>
                  <div class="report-title-cell">
                    <div class="report-file-icon">
                      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    </div>
                    <div>
                      <span class="report-main-name">تقرير أداء المنصة الشامل — سبتمبر 2026</span>
                      <span class="report-sub-note">النسخة الرسمية المعتمدة للإدارة العليا</span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="domain-pill blue">أداء المنصة</span>
                </td>
                <td>
                  <span class="date-text">1 — 30 سبتمبر 2026</span>
                </td>
                <td>
                  <span class="date-text">30 سبتمبر 2026</span>
                </td>
                <td>
                  <div class="table-download-actions">
                    <button type="button" class="btn-file-dl pdf" onclick="downloadReport('تقرير أداء المنصة الشامل سبتمبر 2026', 'pdf')">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                      <span>تحميل PDF</span>
                    </button>
                    <button type="button" class="btn-file-dl excel" onclick="downloadReport('تقرير أداء المنصة الشامل سبتمبر 2026', 'excel')">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                      <span>تصدير Excel</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- تقرير 2 -->
              <tr>
                <td>
                  <div class="report-title-cell">
                    <div class="report-file-icon" style="background:#ecfeff; color:#0891b2;">
                      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    </div>
                    <div>
                      <span class="report-main-name">تقرير الاستبيان الذكي ومصفوفة الأبعاد — سبتمبر 2026</span>
                      <span class="report-sub-note">تحليل الأبعاد النفسية والمهنية للطلبة</span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="domain-pill cyan">استبيان الذكاء</span>
                </td>
                <td>
                  <span class="date-text">1 — 20 سبتمبر 2026</span>
                </td>
                <td>
                  <span class="date-text">20 سبتمبر 2026</span>
                </td>
                <td>
                  <div class="table-download-actions">
                    <button type="button" class="btn-file-dl pdf" onclick="downloadReport('تقرير الاستبيان الذكي ومصفوفة الأبعاد سبتمبر 2026', 'pdf')">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                      <span>تحميل PDF</span>
                    </button>
                    <button type="button" class="btn-file-dl excel" onclick="downloadReport('تقرير الاستبيان الذكي ومصفوفة الأبعاد سبتمبر 2026', 'excel')">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                      <span>تصدير Excel</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- تقرير 3 -->
              <tr>
                <td>
                  <div class="report-title-cell">
                    <div class="report-file-icon" style="background:#f0fdf4; color:#16a34a;">
                      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    </div>
                    <div>
                      <span class="report-main-name">تقرير مواءمة المهارات وسوق الوظائف — الربع الثالث 2026</span>
                      <span class="report-sub-note">دراسة الفجوة المهارية وفرص العمل والتدريب</span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="domain-pill green">التوظيف والمهارات</span>
                </td>
                <td>
                  <span class="date-text">يوليو — سبتمبر 2026</span>
                </td>
                <td>
                  <span class="date-text">25 سبتمبر 2026</span>
                </td>
                <td>
                  <div class="table-download-actions">
                    <button type="button" class="btn-file-dl pdf" onclick="downloadReport('تقرير مواءمة المهارات وسوق الوظائف الربع الثالث 2026', 'pdf')">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                      <span>تحميل PDF</span>
                    </button>
                    <button type="button" class="btn-file-dl excel" onclick="downloadReport('تقرير مواءمة المهارات وسوق الوظائف الربع الثالث 2026', 'excel')">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                      <span>تصدير Excel</span>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- ====================================================================
           تذييل صفحات الإدارة القياسي الموحد (Unified Admin Dashboard Footer)
           ==================================================================== -->
      <footer class="admin-dashboard-footer" id="adminSiteFooter">
        <div class="admin-footer-inner">
          <!-- اليمين: معلومات المنصة وحقوق الملكية -->
          <div class="admin-footer-brand-side">
            <div class="admin-footer-brand-row">
              <span class="admin-footer-logo-dot"></span>
              <span class="admin-footer-brand-name">NextStep<strong>AI</strong></span>
              <span class="admin-footer-version-tag">v2.4 Enterprise</span>
            </div>
            <p class="admin-footer-copy">
              منظومة التوجيه الأكاديمي والمهني الذكية المدعومة بنماذج الذكاء الاصطناعي — جميع الحقوق محفوظة © 2026
            </p>
          </div>

          <!-- الوسط: مؤشرات صحة النظام والذكاء الاصطناعي في الوقت الفعلي -->
          <div class="admin-footer-status-pill">
            <span class="admin-footer-pulse-dot"></span>
            <span class="admin-footer-status-text">خوادم المنظومة تعمل بكفاءة <strong>99.9%</strong></span>
            <span class="admin-footer-sep">|</span>
            <span class="admin-footer-latency">استجابة النموذج: <strong>118ms</strong></span>
          </div>

          <!-- اليسار: روابط سريعة للمشرف وزر الصعود للأعلى -->
          <div class="admin-footer-actions-side">
            <div class="admin-footer-links-row">
              <a href="admin-technicalSupport.html" class="admin-footer-link" title="مركز الدعم الفني">الدعم الفني</a>
              <span class="admin-footer-sep">•</span>
              <a href="../privacy-policy.html" class="admin-footer-link" target="_blank" title="سياسة الخصوصية">الخصوصية والأمان</a>
              <span class="admin-footer-sep">•</span>
              <a href="../Frequently AQuetions.html" class="admin-footer-link" target="_blank" title="الأسئلة الشائعة">مركز المساعدة</a>
            </div>
            <button type="button" class="admin-footer-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="الرجوع لأعلى الصفحة" aria-label="الرجوع للأعلى">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="18 15 12 9 6 15"></polyline>
              </svg>
            </button>
          </div>
        </div>
      </footer>

    </main>
  </div>

  <!-- ======================================================================
       10. النوافذ المنبثقة التفاعلية (Modals)
       ====================================================================== -->

  <!-- نافذة 1: تصدير التقارير -->
  <div class="modal-backdrop-wrap" id="modalExportReport">
    <div class="modal-content-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          </div>
          <h3 class="modal-head-title">تصدير تقرير التحليلات الشامل</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalExportReport')">&times;</button>
      </div>

      <div class="modal-card-body">
        <div class="form-field-group" style="display:flex; flex-direction:column; gap:6px;">
          <label style="font-size:13px; font-weight:700; color:#334155;">صيغة التصدير المطلوبة</label>
          <select id="exportFormatSelect" style="padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; font-family:'Cairo', sans-serif; font-size:13px;">
            <option value="PDF">مستند رسمي عالي الدقة (PDF - Certified)</option>
            <option value="CSV">جدول بيانات معالجة إحصائية (CSV)</option>
            <option value="Excel">مصنف إكسل تفاعلي (Excel XLSX)</option>
          </select>
        </div>

        <div class="form-field-group" style="display:flex; flex-direction:column; gap:6px;">
          <label style="font-size:13px; font-weight:700; color:#334155;">نطاق التقرير الزمني</label>
          <select id="exportPeriodSelect" style="padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; font-family:'Cairo', sans-serif; font-size:13px;">
            <option value="آخر 30 يوم">آخر 30 يوم (الافتراضي المعتمد)</option>
            <option value="الربع الحالي Q3">الربع الحالي 2026 (Q3)</option>
            <option value="العام الأكاديمي كامل">العام الأكاديمي كامل 2026</option>
          </select>
        </div>

        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:12px; display:flex; flex-direction:column; gap:8px;">
          <label style="font-size:12.5px; font-weight:700; color:#475569;">خيارات التضمين الإضافية:</label>
          <label style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:#334155; cursor:pointer;">
            <input type="checkbox" checked style="accent-color:#2563eb;">
            <span>تضمين رسوم مسار المستخدم (User Funnel)</span>
          </label>
          <label style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:#334155; cursor:pointer;">
            <input type="checkbox" checked style="accent-color:#2563eb;">
            <span>تضمين تحليل مصفوفة الأبعاد 8D والانحرافات المعيارية</span>
          </label>
          <label style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:#334155; cursor:pointer;">
            <input type="checkbox" checked style="accent-color:#2563eb;">
            <span>إرفاق التوصيات الاستراتيجية الصادرة من الذكاء الاصطناعي</span>
          </label>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-filter-reset" onclick="closeModal('modalExportReport')">إلغاء</button>
        <button type="button" class="btn-filter-apply" onclick="processExport()">بدء التصدير والتنزيل</button>
      </div>
    </div>
  </div>

  <!-- نافذة 2: تفاصيل المؤشر الاستراتيجي -->
  <div class="modal-backdrop-wrap" id="modalInsightDetail">
    <div class="modal-content-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background:#f0fdf4; color:#059669;">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
          </div>
          <div>
            <span class="insight-type-pill green" id="insightModalPill" style="margin-bottom:4px;">مؤشر ذكي</span>
            <h3 class="modal-head-title" id="insightModalTitle">تفاصيل المؤشر</h3>
          </div>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalInsightDetail')">&times;</button>
      </div>

      <div class="modal-card-body" id="insightModalBody">
        <!-- يتم حقن المحتوى ديناميكياً -->
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-filter-apply" onclick="closeModal('modalInsightDetail')">حسناً، تم الاطلاع</button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحدة -->
  <script src="../../js/admin-sidebar.js"></script>
  <!-- محرك صفحة التقارير والتحليلات -->
  <script src="../../js/admin-Analyses and Reports.js"></script>
</body>
</html>
