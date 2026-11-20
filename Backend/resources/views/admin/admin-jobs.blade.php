<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إضافة وظيفة جديدة — إدارة الوظائف والفرص | NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins (الهوية البصرية الرسمية لـ NextStep AI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

  <!-- External Master Stylesheets: الهيدر الموحد وقائمة الحساب -->
  <link rel="stylesheet" href="../../css/header.css">
  <link rel="stylesheet" href="../../css/header-dashboard-account.css">

  <!-- Master Admin Layout & Sidebar Stylesheets -->
  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">

  <!-- Job Management Dedicated Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-JobManagement.css">

  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-sidebar.css">
</head>
<body data-page="jobs">

  <!-- ======================================================================
       1. الهيدر الموحد (Site Header) — مطابق لصفحات لوحة الإدارة 100%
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

      <!-- اليمين: أدوات الإجراءات السريعة وحساب المشرف -->
      <div class="nav-actions">
        <!-- زر التحديث السريع -->
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button">
          <svg id="topbarRefreshIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات وقائمتها المنبثقة -->
        <div class="notif-wrap" style="position: relative;">
          <button class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات والتنبيهات" aria-label="الإشعارات" aria-haspopup="true" aria-expanded="false" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <span class="notif-badge"></span>
          </button>

          <!-- القائمة المنبثقة للإشعارات (Notifications Dropdown) -->
          <div class="dropdown notif-dropdown" id="notifDropdown">
            <div class="dd-head" style="justify-content: space-between;">
              <div style="display: flex; align-items: center; gap: 8px;">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#2563EB" stroke-width="2">
                  <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                  <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <span style="font-weight: 800; font-size: 13.5px; color: #0F172A;">مركز التنبيهات</span>
              </div>
              <span class="tab-count-badge" style="background: #EFF6FF; color: #2563EB;">3 جديدة</span>
            </div>

            <div class="dd-list notif-items-list">
              <div class="notif-drop-item unread" onclick="if(window.showToast)showToast('💼 تم توجيه 5 طلاب مرشحين للوظيفة');">
                <div class="notif-icon-box" style="background: #EFF6FF; color: #2563EB;">💼</div>
                <div class="notif-text-box">
                  <span class="notif-title">تقدم 5 طلاب جدد</span>
                  <span class="notif-desc">على وظيفة مهندس ذكاء اصطناعي (NextStep)</span>
                  <span class="notif-time">منذ 10 دقائق</span>
                </div>
              </div>

              <div class="notif-drop-item unread" onclick="if(window.applyJobFilter)applyJobFilter('review');">
                <div class="notif-icon-box" style="background: #FFFBEB; color: #D97706;">⏳</div>
                <div class="notif-text-box">
                  <span class="notif-title">وظيفة قيد المراجعة</span>
                  <span class="notif-desc">باحث نماذج توليدية (سدايا) بانتظار الاعتماد</span>
                  <span class="notif-time">منذ ساعة</span>
                </div>
              </div>

              <div class="notif-drop-item" onclick="if(window.showToast)showToast('⚡ محرك التوصيات متصل ويعمل بنجاح');">
                <div class="notif-icon-box" style="background: #ECFDF5; color: #059669;">⚡</div>
                <div class="notif-text-box">
                  <span class="notif-title">محرك التوصيات متصل</span>
                  <span class="notif-desc">تمت مزامنة معايير الأوزان والتوافق 8D</span>
                  <span class="notif-time">اليوم، 09:30 ص</span>
                </div>
              </div>
            </div>

            <div class="dd-foot" style="padding: 10px 14px; border-top: 1px solid #F1F5F9; text-align: center;">
              <a href="../dashboard/notifications.html" style="font-size: 12.5px; font-weight: 700; color: #2563EB; text-decoration: none;">عرض كافة الإشعارات</a>
            </div>
          </div>
        </div>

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

  <!-- ======================================================================
       2. هيكل التخطيط العام لصفحات الأدمن (Admin Layout Architecture)
       ====================================================================== -->
  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- الشريط الجانبي الأيمن الموسع الموحد — يتم حقنه تلقائياً عبر admin-sidebar.js -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="jobs"></aside>

    <!-- المساحة الرئيسية للمحتوى (Main Content Area) -->
    <main class="main admin-content-body admin-main-wrap" id="adminMainContent">

      <!-- ==================================================================
           1. البانر الترحيبي الملكي الموسع (Royal Dash Hero) — مطابق لصفحات لوحة المشرف 100%
           ================================================================== -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <!-- وسم العنوان والاعتماد مطابق للهوية الرسمية -->
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Job Management &amp; Opportunities • إدارة الوظائف والفرص الذكية</span>
            </div>

            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إضافة وظيفة جديدة</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                <span>النموذج المتقدم الذكي</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                <span class="badge-count">245 وظيفة مسجلة</span>
              </span>
            </div>
            <p class="dash-hero-desc">أدخل وظيفة جديدة إلى منصة NextStep لتظهر للطلاب والخريجين وتتوافق لحظياً مع محرك التوجيه الذكي ومصفوفة المهارات.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action add-student-btn hero-main-toggle-btn" id="heroMainToggleBtn" onclick="switchView(currentView === 'create' ? 'list' : 'create')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span id="heroMainToggleText">إضافة وظيفة جديدة</span>
              </button>

              <button type="button" class="btn-outline-action hero-preview-btn" onclick="openStudentPreviewModal()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <span>معاينة للطلاب</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" onclick="saveDraftJob()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                <span>حفظ كمسودة</span>
              </button>
            </div>

            <!-- بطاقة مؤشر دقة نماذج التوجيه الذكي -->
            <div class="ai-accuracy-badge-box hero-accuracy-box" onclick="if(window.showToast)showToast('🤖 محرك التوصيات الذكي (8D Vectors) متصل ويعمل بدقة 99.9%');" style="cursor: pointer;" title="انقر لعرض حالة محرك التوصيات">
              <div class="ai-acc-icon">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">محرك التوصيات <span class="font-poppins">متصل (نشط)</span></span>
                <span class="ai-acc-sub">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                  <span>تحديث فوري 99.9%</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           2. شبكة المؤشرات الإحصائية الخمسة (5 KPI Cards) بتنسيق الأدمن الموحد
           تفاعلية بالكامل: النقر على أي بطاقة يقوم بتصفية وعرض الوظائف فورياً
           ================================================================== -->
      <section class="kpi-stats-grid job-kpi-stats-grid">
        <!-- كرت 1: إجمالي الوظائف -->
        <div class="kpi-card-item kpi-filter-card active-kpi" data-filter="all" role="button" tabindex="0" title="انقر لعرض جميع الوظائف (245)">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الوظائف</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiCountAll">245</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
              <span>+12.5%</span>
            </span>
          </div>
          <div class="kpi-click-hint">
            <span class="kpi-hint-dot"></span>
            <span>انقر للاستعراض</span>
          </div>
        </div>

        <!-- كرت 2: وظيفة نشطة -->
        <div class="kpi-card-item kpi-filter-card" data-filter="active" role="button" tabindex="0" title="انقر لتصفية الوظائف النشطة (198)">
          <div class="kpi-card-head">
            <span class="kpi-card-label">وظيفة نشطة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiCountActive">198</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
              <span>نشطة حالياً</span>
            </span>
          </div>
          <div class="kpi-click-hint">
            <span class="kpi-hint-dot"></span>
            <span>انقر للاستعراض</span>
          </div>
        </div>

        <!-- كرت 3: قيد المراجعة -->
        <div class="kpi-card-item kpi-filter-card" data-filter="review" role="button" tabindex="0" title="انقر لتصفية وظائف قيد المراجعة (11)">
          <div class="kpi-card-head">
            <span class="kpi-card-label">قيد المراجعة</span>
            <div class="kpi-icon-box" style="background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiCountReview">11</span>
            <span class="kpi-trend-badge" style="background: #FEF3C7; color: #B45309; font-weight: 700; padding: 2px 8px; border-radius: 999px; font-size: 11px;">
              <span>بانتظار الاعتماد</span>
            </span>
          </div>
          <div class="kpi-click-hint">
            <span class="kpi-hint-dot"></span>
            <span>انقر للاستعراض</span>
          </div>
        </div>

        <!-- كرت 4: انتهى نشرها -->
        <div class="kpi-card-item kpi-filter-card" data-filter="expired" role="button" tabindex="0" title="انقر لتصفية الوظائف المنتهية (17)">
          <div class="kpi-card-head">
            <span class="kpi-card-label">انتهى نشرها</span>
            <div class="kpi-icon-box kpi-icon-danger">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiCountExpired">17</span>
            <span class="kpi-trend-badge" style="background: #FEE2E2; color: #B91C1C; font-weight: 700; padding: 2px 8px; border-radius: 999px; font-size: 11px;">
              <span>مؤرشفة</span>
            </span>
          </div>
          <div class="kpi-click-hint">
            <span class="kpi-hint-dot"></span>
            <span>انقر للاستعراض</span>
          </div>
        </div>

        <!-- كرت 5: وظيفة نموذجية -->
        <div class="kpi-card-item kpi-filter-card" data-filter="featured" role="button" tabindex="0" title="انقر لتصفية الوظائف النموذجية (19)">
          <div class="kpi-card-head">
            <span class="kpi-card-label">وظيفة نموذجية</span>
            <div class="kpi-icon-box kpi-icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiCountFeatured">19</span>
            <span class="kpi-trend-badge" style="background: #EDE9FE; color: #6D28D9; font-weight: 700; padding: 2px 8px; border-radius: 999px; font-size: 11px;">
              <span>توصية فائقة</span>
            </span>
          </div>
          <div class="kpi-click-hint">
            <span class="kpi-hint-dot"></span>
            <span>انقر للاستعراض</span>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           3. شريط التبويبات والتنقل السريع (Navigation Subnav Strip)
           ================================================================== -->
      <nav class="admin-subnav-strip" aria-label="أقسام إدارة الوظائف">
        <div class="subnav-tabs-group" role="tablist">
          <!-- تبويب 1: استعراض وإدارة الوظائف -->
          <button type="button" class="subnav-tab-item active" id="tabBtnJobsList" role="tab" aria-selected="true" onclick="switchView('list')">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
              <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
            </svg>
            <span>استعراض وإدارة الوظائف</span>
            <span class="tab-count-badge" id="tabTotalJobsCount">245</span>
          </button>

          <!-- تبويب 2: محرر إضافة وظيفة جديدة -->
          <button type="button" class="subnav-tab-item" id="tabBtnCreateJob" role="tab" aria-selected="false" onclick="switchView('create')">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>محرر إضافة وظيفة جديدة</span>
            <span class="tab-live-badge">النموذج الذكي</span>
          </button>
        </div>

        <div class="subnav-extra-tools">
          <button type="button" class="btn-subnav-create-job" onclick="switchView('create')">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>+ إضافة وظيفة جديدة</span>
          </button>
        </div>
      </nav>

      <!-- ==================================================================
           4. قسم استعراض وإدارة الوظائف والفرص (Jobs Directory & Filtered List)
           ================================================================== -->
      <section class="jobs-list-view-section" id="jobsListView">
        <!-- شريط الفلاتر والبحث والتحكم -->
        <div class="jobs-toolbar-card">
          <!-- كبسولة التصفية النشطة -->
          <div class="active-filter-alert" id="activeFilterAlert">
            <div class="filter-alert-content">
              <span class="filter-alert-badge-icon" id="filterAlertBadgeIcon">💼</span>
              <span class="filter-alert-text">
                عرض: <strong id="filterAlertLabel">جميع الوظائف والفرص المسجلة</strong>
                (<span id="filterAlertCount" class="font-poppins">245</span> وظيفة)
              </span>
            </div>
            <button type="button" class="btn-clear-filter" id="btnClearFilter" onclick="resetJobFilter()" title="إلغاء التصفية وعرض الكل">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
              <span>عرض جميع الوظائف (245)</span>
            </button>
          </div>

          <div class="jobs-controls-row">
            <!-- حقل البحث الذكي الفوري -->
            <div class="jobs-search-wrap">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
              <input type="text" id="jobSearchInput" placeholder="بحث بالمسمى الوظيفي، اسم الشركة، التخصص، أو المهارة..." oninput="handleJobSearch(this.value)">
              <button type="button" class="search-clear-btn" id="jobSearchClear" onclick="clearJobSearch()" style="display: none;" title="مسح نص البحث">✕</button>
            </div>

            <!-- فلاتر نمط العمل السريعة -->
            <div class="workmode-filter-pills" id="workModePills">
              <button type="button" class="filter-pill-btn active" data-mode="all" onclick="filterByWorkMode('all')">كافة الأنماط</button>
              <button type="button" class="filter-pill-btn" data-mode="remote" onclick="filterByWorkMode('remote')">عن بعد (Remote)</button>
              <button type="button" class="filter-pill-btn" data-mode="onsite" onclick="filterByWorkMode('onsite')">حضوري (On-site)</button>
              <button type="button" class="filter-pill-btn" data-mode="hybrid" onclick="filterByWorkMode('hybrid')">هجين (Hybrid)</button>
            </div>

            <!-- تبديل طريقة العرض (كروت / جدول) -->
            <div class="view-mode-toggle-group">
              <button type="button" class="view-toggle-btn active" id="btnViewGrid" onclick="toggleJobsLayout('grid')" title="عرض الكروت">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="7" height="7"></rect>
                  <rect x="14" y="3" width="7" height="7"></rect>
                  <rect x="14" y="14" width="7" height="7"></rect>
                  <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
              </button>
              <button type="button" class="view-toggle-btn" id="btnViewTable" onclick="toggleJobsLayout('table')" title="عرض الجدول">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="8" y1="6" x2="21" y2="6"></line>
                  <line x1="8" y1="12" x2="21" y2="12"></line>
                  <line x1="8" y1="18" x2="21" y2="18"></line>
                  <line x1="3" y1="6" x2="3.01" y2="6"></line>
                  <line x1="3" y1="12" x2="3.01" y2="12"></line>
                  <line x1="3" y1="18" x2="3.01" y2="18"></line>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- شبكة بطاقات الوظائف (Cards Grid) -->
        <div id="jobsGridContainer" class="jobs-cards-grid">
          <!-- يتم تعبئتها ديناميكياً بواسطة JavaScript -->
        </div>

        <!-- جدول الوظائف (Table View) -->
        <div id="jobsTableContainer" class="jobs-table-card" style="display: none;">
          <div class="table-responsive">
            <table class="jobs-data-table">
              <thead>
                <tr>
                  <th>المسمى الوظيفي والشركة</th>
                  <th>الموقع والنمط</th>
                  <th>نوع التوظيف</th>
                  <th>الراتب التقديري</th>
                  <th>المتقدمين</th>
                  <th>التوافق الذكي</th>
                  <th>الحالة</th>
                  <th style="text-align: center;">الإجراءات</th>
                </tr>
              </thead>
              <tbody id="jobsTableBody">
                <!-- يتم تعبئتها ديناميكياً بواسطة JavaScript -->
              </tbody>
            </table>
          </div>
        </div>

        <!-- حالة عدم وجود نتائج (Empty State) -->
        <div class="jobs-empty-state" id="jobsEmptyState" style="display: none;">
          <div class="empty-state-icon-box">
            <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="#2563EB" stroke-width="1.8">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
          </div>
          <h3 class="empty-state-title">لا توجد وظائف مطابقة لمعايير البحث الحالية</h3>
          <p class="empty-state-desc">جرّب تعديل كلمات البحث، أو إلغاء فلاتر التصفية للوصول إلى كافة الوظائف المسجلة في المنصة.</p>
          <button type="button" class="btn-bar-primary" onclick="resetJobFilter()" style="margin: 0 auto;">عرض كافة الوظائف (245)</button>
        </div>
      </section>

      <!-- ==================================================================
           5. مساحة العمل الرئيسية بعمودين (Form & Side Panels): محرر الوظيفة
           ================================================================== -->
      <div class="job-editor-workspace" id="jobEditorView" style="display: none;">

        <!-- العمود الرئيسي: بطاقات خطوات النموذج (Main Form Steps Column) -->
        <div class="job-form-column">

          <!-- الخطوة 1: المعلومات الأساسية للوظيفة -->
          <section class="form-step-card" id="step1">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">1</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">المعلومات الأساسية للوظيفة</h2>
                  <p class="step-card-desc">البيانات التعريفية وهوية الشركة الناشرة للفرصة</p>
                </div>
              </div>
              <span class="step-tag-required">حقول إلزامية *</span>
            </div>

            <div class="step-card-body">
              <div class="form-grid-2">
                <div class="form-group">
                  <label class="form-label" for="jobTitle">المسمى الوظيفي <span class="req-star">*</span></label>
                  <input type="text" id="jobTitle" class="form-input" value="مهندس ذكاء اصطناعي وتعلّم آلي (AI Engineer)" placeholder="مثال: مهندس ذكاء اصطناعي، مطور واجهات...">
                </div>

                <div class="form-group">
                  <label class="form-label" for="companyName">اسم الشركة / المؤسسة <span class="req-star">*</span></label>
                  <input type="text" id="companyName" class="form-input" value="NextStep Technologies" placeholder="مثال: أرامكو، تحكم، نيكست ستيب...">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="jobShortDescription">
                  <span>وصف مختصر للوظيفة</span>
                  <span class="req-star">*</span>
                  <span class="field-hint">(يُعرض في بطاقات المعاينة ونتائج البحث الذكي)</span>
                </label>
                <textarea id="jobShortDescription" class="form-textarea" rows="2">نبحث عن مهندس ذكاء اصطناعي بارع للانضمام إلى فريق تطوير النماذج اللغوية والتوصيات الذكية لتطوير البنية التحتية الخاصة بمنصة NextStep التوجيهية للطلاب والخريجين.</textarea>
              </div>

              <div class="form-group">
                <label class="form-label" for="jobDetailedDescription">الوصف الوظيفي المفصل والمهام الرئيسة <span class="req-star">*</span></label>

                <!-- شريط أدوات النص المنسق -->
                <div class="rich-text-wrapper">
                  <div class="rich-toolbar">
                    <button type="button" class="toolbar-btn" data-action="bold" title="عريض"><b>B</b></button>
                    <button type="button" class="toolbar-btn" data-action="italic" title="مائل"><i>I</i></button>
                    <button type="button" class="toolbar-btn" data-action="underline" title="تسطير"><u>U</u></button>
                    <span class="toolbar-sep"></span>
                    <button type="button" class="toolbar-btn" data-action="bullet" title="قائمة نقطية">• قائمة</button>
                    <button type="button" class="toolbar-btn" data-action="number" title="قائمة مرقمة">1. ترقيم</button>
                    <button type="button" class="toolbar-btn" data-action="link" title="إدراج رابط">🔗 رابط</button>
                  </div>
                  <textarea id="jobDetailedDescription" class="form-textarea rich-textarea" rows="6">المسؤوليات الرئيسية:
• البحث وتطوير خوارزميات التعلم العميق وتحسين دقة النماذج الحالية لمساعدة الطلاب في اختيار مساراتهم التعليمية.
• بناء خطوط استخراج المعلومات ومعالجة البيانات الضخمة (ETL / Data Pipelines) الخاصة ببيانات سوق العمل والتخصصات.
• التعاون مع مهندسي البرمجيات لنشر النماذج واستضافتها عبر بيئات السحاب (API / Microservices).
• اختبار جودة التوصيات المهنية وإجراء تجارب A/B testing للتحسين المستمر للأداء.</textarea>
                </div>
              </div>

              <div class="form-grid-2">
                <div class="form-group">
                  <label class="form-label" for="applyUrlOriginal">رابط التقديم الأصلي للوظيفة <span class="req-star">*</span></label>
                  <input type="url" id="applyUrlOriginal" class="form-input" dir="ltr" value="https://careers.nextstep.ai/jobs/ai-eng-012" placeholder="https://company.com/apply">
                </div>

                <div class="form-group">
                  <label class="form-label" for="applyUrlPartner">رابط النموذج الإلكتروني الشريك <span class="field-hint">(اختياري)</span></label>
                  <input type="url" id="applyUrlPartner" class="form-input" dir="ltr" value="https://nextstep.ai/apply" placeholder="https://forms.nextstep.ai/job">
                </div>
              </div>
            </div>
          </section>

          <!-- الخطوة 2: طبيعة ونمط الوظيفة -->
          <section class="form-step-card" id="step2">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">2</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">طبيعة ونمط الوظيفة</h2>
                  <p class="step-card-desc">تحديد نوع العقد ونمط الدوام ومستوى الخبرة المهنية المطلوبة</p>
                </div>
              </div>
            </div>

            <div class="step-card-body">
              <!-- نوع التوظيف -->
              <div class="form-group">
                <label class="form-label">نوع التوظيف <span class="req-star">*</span></label>
                <div class="pills-group" id="jobTypePills">
                  <button type="button" class="pill-option-btn selected">دوام كامل (Full-Time)</button>
                  <button type="button" class="pill-option-btn">دوام جزئي (Part-Time)</button>
                  <button type="button" class="pill-option-btn">تدريب تعاوني / صيفي (Internship)</button>
                  <button type="button" class="pill-option-btn">عمل حر (Freelance)</button>
                  <button type="button" class="pill-option-btn">عقد محدد المدة</button>
                  <button type="button" class="pill-option-btn">تطوع</button>
                </div>
              </div>

              <!-- نمط العمل: بطاقات تفاعلية ثلاثية -->
              <div class="form-group">
                <label class="form-label">نمط العمل <span class="req-star">*</span></label>
                <div class="work-mode-cards-grid">
                  <!-- بطاقة 1: عن بعد -->
                  <div class="work-mode-card selected" data-mode="remote">
                    <div class="work-mode-top">
                      <div class="mode-icon-box">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                          <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                          <line x1="8" y1="21" x2="16" y2="21"></line>
                          <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                      </div>
                      <span class="mode-radio-check"></span>
                    </div>
                    <span class="mode-title">عن بُعد بالكامل (Remote)</span>
                    <p class="mode-desc">العمل بالكامل من أي مكان وبمرونة تامة دون إلزام بالحضور المكتبي.</p>
                  </div>

                  <!-- بطاقة 2: من مقر الشركة -->
                  <div class="work-mode-card" data-mode="onsite">
                    <div class="work-mode-top">
                      <div class="mode-icon-box">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>
                        </svg>
                      </div>
                      <span class="mode-radio-check"></span>
                    </div>
                    <span class="mode-title">من مقر الشركة (On-site)</span>
                    <p class="mode-desc">حضور يومي في مقر العمل الرئيسي أو الفروع المعتمدة للشركة.</p>
                  </div>

                  <!-- بطاقة 3: هجين -->
                  <div class="work-mode-card" data-mode="hybrid">
                    <div class="work-mode-top">
                      <div class="mode-icon-box">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                          <circle cx="12" cy="12" r="10"></circle>
                          <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                          <path d="M2 12h20"></path>
                        </svg>
                      </div>
                      <span class="mode-radio-check"></span>
                    </div>
                    <span class="mode-title">هجين (Hybrid)</span>
                    <p class="mode-desc">مزيج مرن يجمع بين العمل المكتبي والعمل عن بعد بالتنسيق مع الإدارة.</p>
                  </div>
                </div>
              </div>

              <!-- مستوى الخبرة المطلوب -->
              <div class="form-group">
                <label class="form-label">مستوى الخبرة المطلوب <span class="req-star">*</span></label>
                <div class="pills-group" id="experiencePills">
                  <button type="button" class="pill-option-btn">بدون خبرة سابقة</button>
                  <button type="button" class="pill-option-btn">حديث تخرج (0-1 سنة)</button>
                  <button type="button" class="pill-option-btn selected">مبتدئ / واعد (1-3 سنوات)</button>
                  <button type="button" class="pill-option-btn">متوسط (3-5 سنوات)</button>
                  <button type="button" class="pill-option-btn">متقدم (5-8 سنوات)</button>
                  <button type="button" class="pill-option-btn">قيادي / مدير (+8 سنوات)</button>
                </div>
              </div>
            </div>
          </section>

          <!-- الخطوة 3: الموقع الجغرافي ونطاق العمل -->
          <section class="form-step-card" id="step3">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">3</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">الموقع الجغرافي ونطاق العمل</h2>
                  <p class="step-card-desc">تحديد البلد ونطاق القبول الجغرافي للمتقدمين عن بعد</p>
                </div>
              </div>
            </div>

            <div class="step-card-body">
              <div class="form-grid-3">
                <div class="form-group">
                  <label class="form-label" for="countrySelect">الدولة الرئيسية <span class="req-star">*</span></label>
                  <select id="countrySelect" class="form-select">
                    <option value="sa" selected>المملكة العربية السعودية</option>
                    <option value="ae">الإمارات العربية المتحدة</option>
                    <option value="eg">جمهورية مصر العربية</option>
                    <option value="jo">المملكة الأردنية الهاشمية</option>
                    <option value="qa">دولة قطر</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label" for="cityInput">المدينة</label>
                  <input type="text" id="cityInput" class="form-input" value="الرياض" placeholder="الرياض، جدة، القاهرة...">
                </div>

                <div class="form-group">
                  <label class="form-label" for="addressInput">العنوان التفصيلي <span class="field-hint">(اختياري)</span></label>
                  <input type="text" id="addressInput" class="form-input" value="حي العليا - مجمع التقنية" placeholder="الشارع، الحي، المبنى...">
                </div>
              </div>

              <!-- نطاق قبول المتقدمين -->
              <div class="form-group">
                <label class="form-label">نطاق قبول المتقدمين عن بُعد (Remote Eligibility)</label>
                <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 10px;">
                  <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                    <input type="radio" name="remoteScope" value="global">
                    <span>من أي مكان في العالم (Anywhere Globally)</span>
                  </label>
                  <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                    <input type="radio" name="remoteScope" value="mena" checked>
                    <span>منطقة الشرق الأوسط وشمال أفريقيا (MENA Only)</span>
                  </label>
                  <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                    <input type="radio" name="remoteScope" value="custom">
                    <span>دول معينة فقط</span>
                  </label>
                </div>

                <!-- وسوم الدول المقبولة -->
                <div class="tags-cloud-wrapper" id="countryTagsContainer">
                  <span class="tag-badge">
                    <span>السعودية</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>الإمارات</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>مصر</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>الأردن</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <button type="button" class="tag-add-btn" onclick="promptAddTag('countryTagsContainer', 'أدخل اسم الدولة:')">
                    <span>+ إضافة دولة</span>
                  </button>
                </div>
              </div>
            </div>
          </section>

          <!-- الخطوة 4: العائلة المهنية والتخصصات المستهدفة -->
          <section class="form-step-card" id="step4">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">4</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">العائلة المهنية والتخصصات المستهدفة</h2>
                  <p class="step-card-desc">توجيه الوظيفة لمستويات الطلاب والخريجين المتخصصين</p>
                </div>
              </div>
            </div>

            <div class="step-card-body">
              <div class="form-group">
                <label class="form-label">المجال والعائلة المهنية <span class="req-star">*</span></label>
                <div class="tags-cloud-wrapper" id="careerDomainTags">
                  <span class="tag-badge">
                    <span>الذكاء الاصطناعي (AI)</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>تعلم الآلة (Machine Learning)</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>هندسة البيانات (Data Engineering)</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <button type="button" class="tag-add-btn" onclick="promptAddTag('careerDomainTags', 'أدخل اسم العائلة المهنية:')">
                    <span>+ إضافة عائلة مهنية</span>
                  </button>
                </div>
              </div>

              <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                  <label class="form-label" style="margin-bottom: 0;">التخصصات الأكاديمية المستهدفة</label>
                  <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--jm-text-muted); cursor: pointer;">
                    <input type="checkbox">
                    <span>المطابقة حساسة لجميع التخصصات</span>
                  </label>
                </div>
                <div class="tags-cloud-wrapper" id="academicMajorsTags">
                  <span class="tag-badge">
                    <span>علوم الحاسب (Computer Science)</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>هندسة البرمجيات (Software Engineering)</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <span class="tag-badge">
                    <span>نظم المعلومات الذكية</span>
                    <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
                  </span>
                  <button type="button" class="tag-add-btn" onclick="promptAddTag('academicMajorsTags', 'أدخل اسم التخصص المستهدف:')">
                    <span>+ اكتب تخصصاً ثم اضغط Enter</span>
                  </button>
                </div>
              </div>
            </div>
          </section>

          <!-- الخطوة 5: المهارات المطلوبة وحساب التوافق -->
          <section class="form-step-card" id="step5">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">5</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">المهارات المطلوبة وحساب التوافق</h2>
                  <p class="step-card-desc">تحديد المهارات البرمجية والتقنية وتأثيرها على قياس التوافق والذكاء الاصطناعي</p>
                </div>
              </div>
              <button type="button" class="btn-bar-outline" style="padding: 6px 14px; font-size: 12.5px;" onclick="openAddSkillModal()">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>+ إضافة مهارة جديدة</span>
              </button>
            </div>

            <div class="step-card-body">
              <div class="skills-table-container">
                <table class="skills-table">
                  <thead>
                    <tr>
                      <th>المهارة</th>
                      <th>درجة الأهمية</th>
                      <th>تصنيف المهارة</th>
                      <th>أثرها في المطابقة</th>
                      <th>الإجراء</th>
                    </tr>
                  </thead>
                  <tbody id="skillsTableBody">
                    <!-- يتم بناؤه تفاعلياً عبر JS -->
                  </tbody>
                </table>
                <div class="skills-footer-note">
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                  </svg>
                  <span>ملاحظة: مجموع أوزان المهارات المحددة حالياً يمثل <b id="totalSkillsWeight" class="font-poppins">85%</b> من درجة المطابقة الكلية للطالب المرشح.</span>
                </div>
              </div>
            </div>
          </section>

          <!-- الخطوة 6: المؤهلات والشروط الإلزامية -->
          <section class="form-step-card" id="step6">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">6</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">المؤهلات والشروط الإلزامية</h2>
                  <p class="step-card-desc">شروط الاستحقاق والشهادات الأكاديمية والمهنية المطلوبة</p>
                </div>
              </div>
            </div>

            <div class="step-card-body">
              <div class="form-grid-3">
                <div class="form-group">
                  <label class="form-label" for="minDegree">المؤهل العلمي الأدنى <span class="req-star">*</span></label>
                  <select id="minDegree" class="form-select">
                    <option value="bachelor" selected>بكالوريوس (Bachelor's Degree)</option>
                    <option value="diploma">دبلوم متوسط</option>
                    <option value="master">ماجستير (Master's Degree)</option>
                    <option value="phd">دكتوراه (PhD)</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label" for="minExpYears">الحد الأدنى لسنوات الخبرة</label>
                  <input type="number" id="minExpYears" class="form-input" min="0" max="20" value="1">
                </div>

                <div class="form-group">
                  <label class="form-label" for="minGpa">الحد الأدنى للمعدل التراكمي (GPA)</label>
                  <input type="text" id="minGpa" class="form-input" value="3.0 من 4 أو ما يعادلها" placeholder="مثال: 3.0 من 4">
                </div>
              </div>

              <div class="form-grid-2">
                <div class="form-group">
                  <label class="form-label">اللغات المطلوبة</label>
                  <div class="tags-cloud-wrapper" id="languagesTags">
                    <span class="tag-badge">
                      <span>العربية (لغة أم / طلاقة)</span>
                      <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)">×</button>
                    </span>
                    <span class="tag-badge">
                      <span>الإنجليزية (متقدم / طلاقة)</span>
                      <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)">×</button>
                    </span>
                    <button type="button" class="tag-add-btn" onclick="promptAddTag('languagesTags', 'أدخل اسم اللغة:')">
                      <span>+ إضافة لغة</span>
                    </button>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">الشهادات المهنية المفضلة</label>
                  <div class="tags-cloud-wrapper" id="certificationsTags">
                    <span class="tag-badge">
                      <span>AWS Certified ML</span>
                      <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)">×</button>
                    </span>
                    <span class="tag-badge">
                      <span>TensorFlow Developer</span>
                      <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)">×</button>
                    </span>
                    <button type="button" class="tag-add-btn" onclick="promptAddTag('certificationsTags', 'أدخل اسم الشهادة المهنية:')">
                      <span>+ إضافة شهادة</span>
                    </button>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="additionalRequirements">شروط ومتطلبات إضافية خاصة بالمنصب</label>
                <textarea id="additionalRequirements" class="form-textarea" rows="2" placeholder="أدخل أية شروط إضافية كاجتياز اختبار تقني، أو توفر بورتفوليو مشاريع على GitHub..."></textarea>
              </div>
            </div>
          </section>

          <!-- الخطوة 7: نطاق الراتب والمزايا الوظيفية -->
          <section class="form-step-card" id="step7">
            <div class="step-card-header">
              <div class="step-header-right">
                <span class="step-number-badge">7</span>
                <div class="step-title-group">
                  <h2 class="step-card-title">نطاق الراتب والمزايا الوظيفية</h2>
                  <p class="step-card-desc">حزمة المكافآت والبدلات والمزايا الخاصة بالفرصة</p>
                </div>
              </div>
            </div>

            <div class="step-card-body">
              <div class="form-grid-4">
                <div class="form-group">
                  <label class="form-label" for="minSalary">الحد الأدنى للراتب</label>
                  <input type="text" id="minSalary" class="form-input font-poppins" value="12,000">
                </div>

                <div class="form-group">
                  <label class="form-label" for="maxSalary">الحد الأقصى للراتب</label>
                  <input type="text" id="maxSalary" class="form-input font-poppins" value="18,000">
                </div>

                <div class="form-group">
                  <label class="form-label" for="currencySelect">العملة</label>
                  <select id="currencySelect" class="form-select">
                    <option value="sar" selected>ريال سعودي (SAR)</option>
                    <option value="usd">دولار أمريكي (USD)</option>
                    <option value="aed">درهم إماراتي (AED)</option>
                    <option value="egp">جنيه مصري (EGP)</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label" for="payPeriod">دورة الدفع</label>
                  <select id="payPeriod" class="form-select">
                    <option value="monthly" selected>شهرياً</option>
                    <option value="yearly">سنوياً</option>
                    <option value="hourly">بالساعة</option>
                  </select>
                </div>
              </div>

              <div class="form-group" style="margin-top: -6px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; color: #334155;">
                  <input type="checkbox" id="negotiableSalary">
                  <span>الراتب قابل للتفاوض (تُكتب "الراتب تنافسي يحدد بعد المقابلة" في بطاقة الوظيفة)</span>
                </label>
              </div>

              <!-- المزايا والتعويضات الإضافية -->
              <div class="form-group">
                <label class="form-label">المزايا والتعويضات الإضافية</label>
                <div class="perks-checkbox-grid">
                  <label class="perk-checkbox-label checked">
                    <input type="checkbox" checked style="display: none;">
                    <span class="perk-custom-checkbox">✓</span>
                    <span class="perk-name">تأمين صحي شامل</span>
                  </label>

                  <label class="perk-checkbox-label checked">
                    <input type="checkbox" checked style="display: none;">
                    <span class="perk-custom-checkbox">✓</span>
                    <span class="perk-name">ساعات عمل مرنة</span>
                  </label>

                  <label class="perk-checkbox-label checked">
                    <input type="checkbox" checked style="display: none;">
                    <span class="perk-custom-checkbox">✓</span>
                    <span class="perk-name">ميزانية تدريب وتطوير</span>
                  </label>

                  <label class="perk-checkbox-label checked">
                    <input type="checkbox" checked style="display: none;">
                    <span class="perk-custom-checkbox">✓</span>
                    <span class="perk-name">بدل عمل عن بعد</span>
                  </label>

                  <label class="perk-checkbox-label">
                    <input type="checkbox" style="display: none;">
                    <span class="perk-custom-checkbox"></span>
                    <span class="perk-name">مكافأة سنوية وأرباح</span>
                  </label>

                  <label class="perk-checkbox-label">
                    <input type="checkbox" style="display: none;">
                    <span class="perk-custom-checkbox"></span>
                    <span class="perk-name">إجازات مدفوعة إضافية</span>
                  </label>

                  <label class="perk-checkbox-label">
                    <input type="checkbox" style="display: none;">
                    <span class="perk-custom-checkbox"></span>
                    <span class="perk-name">بدل سكن ومواصلات</span>
                  </label>

                  <label class="perk-checkbox-label">
                    <input type="checkbox" style="display: none;">
                    <span class="perk-custom-checkbox"></span>
                    <span class="perk-name">كمبيوتر محمول وأجهزة</span>
                  </label>
                </div>
              </div>
            </div>
          </section>

        </div>

        <!-- العمود الجانبي: تقييم الذكاء الاصطناعي وجدولة النشر (Side Panels Column) -->
        <div class="job-side-column">

          <!-- البطاقة A: جاهزية الوظيفة للتوصية -->
          <div class="side-panel-card">
            <div class="panel-header">
              <h3 class="panel-title">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#2563EB" stroke-width="2">
                  <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path>
                </svg>
                <span>جاهزية الوظيفة للتوصية</span>
              </h3>
            </div>

            <div class="readiness-gauge-box">
              <div class="gauge-circle-outer">
                <svg class="gauge-svg" viewBox="0 0 100 100">
                  <defs>
                    <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" stop-color="#38BDF8" />
                      <stop offset="100%" stop-color="#2563EB" />
                    </linearGradient>
                  </defs>
                  <circle class="gauge-bg-ring" cx="50" cy="50" r="45"></circle>
                  <circle class="gauge-fill-ring" id="aiReadinessRing" cx="50" cy="50" r="45"></circle>
                </svg>
                <div class="gauge-center-text">
                  <span class="gauge-percentage" id="aiReadinessPct">85%</span>
                  <span class="gauge-label">جاهزة</span>
                </div>
              </div>

              <!-- معايير التقييم الذكي -->
              <div class="gauge-checklist">
                <div class="checklist-item">
                  <span class="checklist-label">اكتمال المهارات المطلوبة</span>
                  <span class="status-badge status-done">✓ مكتمل</span>
                </div>
                <div class="checklist-item">
                  <span class="checklist-label">التخصصات والجامعات المحددة</span>
                  <span class="status-badge status-done">✓ مكتمل</span>
                </div>
                <div class="checklist-item">
                  <span class="checklist-label">مستوى الخبرة وراتب التقدير</span>
                  <span class="status-badge status-done">✓ مكتمل</span>
                </div>
                <div class="checklist-item">
                  <span class="checklist-label">شروط الترشيح واضحة</span>
                  <span class="status-badge status-done">✓ مكتمل</span>
                </div>
                <div class="checklist-item">
                  <span class="checklist-label">الميزانية والراتب ونمط العمل</span>
                  <span class="status-badge status-pending">⚠ متبقي جزئياً</span>
                </div>
              </div>

              <!-- سويتش تضمين الذكاء الاصطناعي -->
              <div class="ai-toggle-box" style="width: 100%;">
                <div class="ai-toggle-info">
                  <span class="ai-toggle-title">تضمين في محرك التوصيات AI</span>
                  <span class="ai-toggle-sub">توجيه مباشر للطلاب المطابقين</span>
                </div>
                <label class="switch-control">
                  <input type="checkbox" checked>
                  <span class="switch-slider"></span>
                </label>
              </div>
            </div>
          </div>

          <!-- البطاقة B: مراجعة وجدولة النشر -->
          <div class="side-panel-card">
            <div class="panel-header">
              <h3 class="panel-title">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>مراجعة الوظيفة</span>
              </h3>
              <span class="status-badge status-done">مجدولة للنشر</span>
            </div>

            <div class="form-group">
              <label class="form-label" for="scheduledPublishDate">تاريخ النشر المجدول</label>
              <input type="date" id="scheduledPublishDate" class="form-input" value="2026-05-10">
            </div>

            <div class="form-group">
              <label class="form-label" for="applyDeadline">آخر موعد للتقديم <span class="req-star">*</span></label>
              <input type="date" id="applyDeadline" class="form-input" value="2026-05-31">
            </div>

            <div class="form-group">
              <label class="form-label" for="workStartDate">تاريخ بدء العمل المتوقع</label>
              <input type="date" id="workStartDate" class="form-input" value="2026-07-01">
            </div>
          </div>

          <!-- البطاقة C: مصدر الوظيفة والتحقق -->
          <div class="side-panel-card">
            <div class="panel-header">
              <h3 class="panel-title">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span>مصدر الوظيفة والتحقق</span>
              </h3>
            </div>

            <div class="form-group">
              <label class="form-label">جهة النشر <span class="req-star">*</span></label>
              <input type="text" class="form-input" value="NextStep Direct (فرصة حصرية عبر المنصة)" readonly style="background: #F8FAFC;">
            </div>

            <div class="form-group">
              <label class="form-label">رابط الفحص الأصلي</label>
              <input type="url" class="form-input" dir="ltr" value="https://careers.nextstep.ai/v/job-941" readonly style="background: #F8FAFC;">
            </div>

            <div class="verification-callout">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
              <p class="verification-callout-text">
                <b>تم التحقق والتوثيق:</b> الفرصة موثوقة ومراجعة من فريق الجودة لضمان أمان الطلاب الأكاديمي والمهني ومطابقة شروط سوق العمل.
              </p>
            </div>
          </div>

          <!-- البطاقة D: خيارات النشر والظهور -->
          <div class="side-panel-card">
            <div class="panel-header">
              <h3 class="panel-title">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span>خيارات النشر والظهور</span>
              </h3>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px;">
              <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                <input type="checkbox" checked>
                <span>إبراز الوظيفة في استكشاف الطلاب (Featured)</span>
              </label>

              <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                <input type="checkbox" checked>
                <span>إرسال تنبيه فوري للطلاب المطابقين بنسبة 80%+</span>
              </label>

              <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                <input type="checkbox">
                <span>إدراج في نشرة فرص العمل الأسبوعية للطلاب</span>
              </label>
            </div>
          </div>

          <!-- البطاقة E: سجل نشاط الوظيفة -->
          <div class="side-panel-card">
            <div class="panel-header">
              <h3 class="panel-title">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>سجل نشاط الوظيفة</span>
              </h3>
              <span style="font-size: 11px; color: var(--jm-primary); font-weight: 700;">3 أحداث</span>
            </div>

            <div class="activity-timeline">
              <div class="timeline-item">
                <div class="timeline-avatar">أحمد</div>
                <div class="timeline-content">
                  <span class="timeline-user">أحمد التميمي (Admin)</span>
                  <span class="timeline-desc">أنشأ مسودة الوظيفة وحدد متطلبات الذكاء الاصطناعي</span>
                  <span class="timeline-time">اليوم، 09:12 ص</span>
                </div>
              </div>

              <div class="timeline-item">
                <div class="timeline-avatar" style="background: #F0FDF4; color: #16A34A; border-color: #BBF7D0;">AI</div>
                <div class="timeline-content">
                  <span class="timeline-user">NextStep AI (محرك المطابقة)</span>
                  <span class="timeline-desc">تم فحص اكتمال متطلبات الترشيح وحساب الأوزان</span>
                  <span class="timeline-time">اليوم، 09:18 ص</span>
                </div>
              </div>

              <div class="timeline-item">
                <div class="timeline-avatar">أحمد</div>
                <div class="timeline-content">
                  <span class="timeline-user">أحمد التميمي (Admin)</span>
                  <span class="timeline-desc">عدّل نطاق الرواتب وبدلات التدريب</span>
                  <span class="timeline-time">اليوم، 11:35 ص</span>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

    </main>

  </div>

  <!-- ======================================================================
       3. الشريط السفلي الثابت للإجراءات (Sticky Action Bottom Bar)
       ====================================================================== -->
  <div class="sticky-action-bar">
    <div class="action-bar-status">
      <span class="status-check-circle">
        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="3">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </span>
      <span>جميع الحقول الإلزامية مكتملة: 14 من أصل 14 حقل رئيسي مكتمل</span>
    </div>

    <div class="action-bar-buttons">
      <button type="button" class="btn-bar-ghost" onclick="if(confirm('هل أنت متأكد من إلغاء التعديلات؟')) window.location.href='admin-dashboard.html';">إلغاء</button>
      <button type="button" class="btn-bar-outline" onclick="saveDraftJob()">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
        <span>حفظ كمسودة</span>
      </button>
      <button type="button" class="btn-bar-outline" onclick="openStudentPreviewModal()">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
        <span>معاينة الوظيفة كما تظهر للطلاب</span>
      </button>
      <button type="button" class="btn-bar-primary" onclick="publishJobNow()">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
        <span>نشر الوظيفة الآن</span>
      </button>
    </div>
  </div>

  <!-- ======================================================================
       4. النوافذ المنبثقة التفاعلية (Modals)
       ====================================================================== -->

  <!-- نافذة معاينة الوظيفة كما تظهر للطالب -->
  <div class="modal-backdrop" id="modalStudentPreview">
    <div class="modal-dialog-box">
      <div class="modal-dialog-header">
        <h3 class="modal-title">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#2563EB" stroke-width="2">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
          <span>معاينة بطاقة الوظيفة في واجهة الطالب</span>
        </h3>
        <button type="button" class="modal-close-btn" onclick="closeStudentPreviewModal()">✕</button>
      </div>

      <div class="modal-dialog-body">
        <div class="student-preview-card">
          <div class="sp-header">
            <div class="sp-company-info">
              <div class="sp-company-logo">NS</div>
              <div>
                <h4 id="spJobTitle" style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">مهندس ذكاء اصطناعي</h4>
                <span id="spCompanyName" style="font-size: 13px; color: #64748B; font-weight: 600;">NextStep Technologies</span>
              </div>
            </div>
            <span class="status-badge status-done">فرصة موثوقة ✓</span>
          </div>

          <div class="sp-match-bar">
            <span style="font-size: 13px; font-weight: 700; color: #0F172A;">درجة التوافق المقدرة مع تخصص الطالب:</span>
            <span class="sp-match-score">92% تطابق ذكي</span>
          </div>

          <p id="spShortDesc" style="font-size: 13.5px; color: #334155; line-height: 1.6; margin: 0;"></p>

          <div style="display: flex; gap: 12px; flex-wrap: wrap; font-size: 12.5px; color: #475569;">
            <span>💼 نمط الدوام: <b id="spJobType" style="color:#0F172A;"></b></span>
            <span>📍 نمط العمل: <b id="spWorkMode" style="color:#0F172A;"></b></span>
            <span>💰 الراتب التقديري: <b id="spSalary" style="color:#059669;"></b></span>
          </div>

          <div style="margin-top: 6px;">
            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 6px;">المهارات المطلوبة للوظيفة:</label>
            <div class="tags-cloud-wrapper" id="spSkillsContainer"></div>
          </div>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-bar-primary" onclick="closeStudentPreviewModal()">إغلاق المعاينة</button>
      </div>
    </div>
  </div>

  <!-- نافذة إضافة مهارة جديدة -->
  <div class="modal-backdrop" id="modalAddSkill">
    <div class="modal-dialog-box" style="max-width: 480px;">
      <div class="modal-dialog-header">
        <h3 class="modal-title">+ إضافة مهارة جديدة</h3>
        <button type="button" class="modal-close-btn" onclick="closeAddSkillModal()">✕</button>
      </div>

      <form onsubmit="submitNewSkill(event)">
        <div class="modal-dialog-body">
          <div class="form-group">
            <label class="form-label" for="modalSkillName">اسم المهارة <span class="req-star">*</span></label>
            <input type="text" id="modalSkillName" class="form-input" placeholder="مثال: Docker, FastAPI, NLP..." required>
          </div>

          <div class="form-group">
            <label class="form-label" for="modalSkillImportance">درجة الأهمية</label>
            <select id="modalSkillImportance" class="form-select">
              <option value="must">أساسية (Must)</option>
              <option value="important" selected>مهمة (Important)</option>
              <option value="nice">إضافية (Nice-to-have)</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="modalSkillCategory">تصنيف المهارة</label>
            <select id="modalSkillCategory" class="form-select">
              <option value="تقنية (Technical)" selected>تقنية (Technical)</option>
              <option value="شخصية وناعمة (Soft Skills)">شخصية وناعمة (Soft Skills)</option>
              <option value="أدوات وحزم (Tools & Libraries)">أدوات وحزم (Tools & Libraries)</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="modalSkillWeight">أثر المهارة في المطابقة (%)</label>
            <input type="number" id="modalSkillWeight" class="form-input font-poppins" min="1" max="50" value="15">
          </div>
        </div>

        <div class="modal-dialog-footer">
          <button type="button" class="btn-bar-ghost" onclick="closeAddSkillModal()">إلغاء</button>
          <button type="submit" class="btn-bar-primary">إضافة المهارة</button>
        </div>
      </form>
    </div>
  </div>

  <!-- نافذة تفاصيل الوظيفة الكاملة (Job Details Modal) -->
  <div class="modal-backdrop" id="modalJobDetails">
    <div class="modal-dialog-box" style="max-width: 680px;">
      <div class="modal-dialog-header">
        <h3 class="modal-title">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#2563EB" stroke-width="2">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
          </svg>
          <span id="jdModalHeaderTitle">تفاصيل الوظيفة والفرصة</span>
        </h3>
        <button type="button" class="modal-close-btn" onclick="closeJobDetailsModal()">✕</button>
      </div>

      <div class="modal-dialog-body" id="jdModalContent">
        <!-- يتم ملؤها ديناميكياً بواسطة JavaScript -->
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-bar-ghost" onclick="closeJobDetailsModal()">إغلاق</button>
        <button type="button" class="btn-bar-outline" id="jdBtnEditAction" onclick="editJobFromModal()">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
          <span>تعديل في المحرر</span>
        </button>
        <button type="button" class="btn-bar-primary" id="jdBtnStatusAction" onclick="toggleJobStatusFromModal()">
          <span>تغيير الحالة</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ======================================================================
       5. استدعاء ملفات الـ JavaScript
       ====================================================================== -->
  <!-- القائمة الجانبية الموحدة للأدمن -->
  <script src="../../js/admin-sidebar.js"></script>

  <!-- المحرك التفاعلي لصفحة الوظائف -->
  <script src="../../js/admin-JobManagement.js"></script>
</body>
</html>
