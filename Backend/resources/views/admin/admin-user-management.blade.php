<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إدارة المستخدمين والصلاحيات — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins (دليل الهوية البصرية الرسمي لـ NextStep AI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

  <!-- Stylesheets الموحدة للهيدر وحساب المشرف -->
  <link rel="stylesheet" href="../../css/header.css">
  <link rel="stylesheet" href="../../css/header-dashboard-account.css">

  <!-- Master Admin Stylesheet: يوفر الأساس البصري الموحد لصفحات الأدمن -->
  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">

  <!-- ملف التنسيق المخصص لإدارة المستخدمين والصلاحيات مطابق 100% للتصميم -->
  <link rel="stylesheet" href="../../css/admin-UserManagement.css">

  <!-- Master Sidebar Stylesheet: يوفر القائمة الجانبية وقواعد التجاوب الموحدة -->
  <link rel="stylesheet" href="../../css/admin-sidebar.css">
</head>
<body data-page="users">

  <!-- ======================================================================
       1. الهيدر الموحد (Site Header) — مطابق لجميع صفحات الأدمن 100%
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

        <!-- زر الإشعارات مع الشارة الحمراء -->
        <a href="admin-notifications.html" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات" aria-label="الإشعارات">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <!-- كبسولة حساب المشرف والقائمة المنسدلة -->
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

          <!-- القائمة المنسدلة (Dropdown) -->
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

  <!-- خلفية التعتيم للشاشات المتنقلة -->
  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>

  <!-- ======================================================================
       2. تخطيط الصفحة الرئيسي (Admin Grid Layout)
       ====================================================================== -->
  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- الشريط الجانبي الأيمن الموحد — يتم حقنه تلقائياً من admin-sidebar.js -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="users"></aside>

    <!-- المساحة الرئيسية للمحتوى (Main Content Panel) -->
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
              <span>User Management &amp; RBAC Permissions • إدارة المستخدمين والصلاحيات المركزية</span>
            </div>

            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إدارة المستخدمين والصلاحيات</h1>
              <span class="hero-academic-year">
                <span class="pulse-dot" style="width: 7px; height: 7px; background: #10B981; border-radius: 50%; display: inline-block;"></span>
                <span>النظام متصل ومستقر (v2.4)</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count" id="heroTotalUsersCount">24 مستخدماً مسجلاً</span>
              </span>
            </div>
            <p class="dash-hero-desc">تحكم بحسابات المشرفين ومسؤولي التوجيه، تعيين الأدوار الإدارية ومصفوفة الصلاحيات (RBAC)، ومراقبة سياسات المصادقة الثنائية (2FA).</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action add-student-btn" onclick="window.openAddUserModal()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>إضافة مستخدم جديد</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" onclick="window.exportUsersCsv()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير تقرير (CSV)</span>
              </button>
            </div>

            <!-- بطاقة مؤشر أمان الجلسات والمصادقة المباشرة -->
            <div class="ai-accuracy-badge-box hero-accuracy-box" onclick="window.openSecurityPolicyModal()" style="cursor: pointer;" title="عرض تفاصيل سياسة الأمان والجلسات">
              <div class="ai-acc-icon" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">أمان الجلسات والمصادقة</span>
                <span class="ai-acc-sub" style="color: #10B981;">
                  <span class="pulse-dot" style="width: 6px; height: 6px; background: #10B981; border-radius: 50%;"></span>
                  <span>سياسة 2FA مفعلة</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           2. شريط التبويبات والتنقل السريع (Subnav Navigation Tabs Strip)
           ================================================================== -->
      <nav class="admin-subnav-strip" aria-label="أقسام إدارة المستخدمين">
        <div class="subnav-tabs-group" role="tablist">
          <!-- تبويب 1: إدارة المستخدمين -->
          <button type="button" class="subnav-tab-item active" role="tab" aria-selected="true" onclick="window.showToast('أنت حالياً في صفحة إدارة المستخدمين');">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <span>إدارة المستخدمين</span>
            <span class="tab-count-badge" id="tabTotalUsersCount">24</span>
          </button>

          <!-- تبويب 2: الأدوار ومصفوفة الصلاحيات RBAC -->
          <button type="button" class="subnav-tab-item" role="tab" onclick="window.openRbacModal();">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span>الأدوار ومصفوفة الصلاحيات (RBAC)</span>
            <span class="tab-count-badge">5</span>
          </button>

          <!-- تبويب 3: سجل النشاطات والرقابة الأمنية -->
          <button type="button" class="subnav-tab-item" role="tab" onclick="window.openAuditLogModal();">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="12 8 12 12 14 14"></polyline>
              <path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"></path>
            </svg>
            <span>سجل النشاطات والرقابة الأمنية</span>
            <span class="tab-live-badge">مباشر</span>
          </button>
        </div>

        <div class="subnav-extra-tools">
          <button type="button" class="btn-subnav-policy" onclick="window.openSecurityPolicyModal()" title="إدارة سياسة الجلسات والأمان">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <polyline points="9 12 11 14 15 10"></polyline>
            </svg>
            <span>سياسة الأمان والجلسات مفعلة</span>
          </button>
        </div>
      </nav>

      <!-- ==================================================================
           3. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards) بتنسيق الأدمن الموحد
           ================================================================== -->
      <section class="kpi-stats-grid">
        <!-- 1. إجمالي المستخدمين (Card 1) -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المستخدمين</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiTotalUsersValue">24</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"></polyline></svg>
              <span>+ 2 هذا الشهر</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>جميع المشرفين والإداريين</span>
          </div>
        </div>

        <!-- 2. المستخدمون النشطون (Card 2) -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">المستخدمون النشطون</span>
            <div class="kpi-icon-box kpi-icon-mint" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="9 12 11 14 15 10"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiActiveUsersValue" style="color: #10B981;">21</span>
            <span class="kpi-trend-badge kpi-trend-cyan">
              <span id="kpiActivePercentText">87.5% من الإجمالي</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>حسابات مفعلة ومصرح لها</span>
          </div>
        </div>

        <!-- 3. حسابات معطلة أو مؤرخة (Card 3) -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">حسابات معطلة أو مؤرخة</span>
            <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #F59E0B;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="10" y1="15" x2="10" y2="9"></line>
                <line x1="14" y1="15" x2="14" y2="9"></line>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiDisabledUsersValue" style="color: #F59E0B;">3</span>
            <span class="kpi-trend-badge" style="background: rgba(245, 158, 11, 0.1); color: #D97706;">
              <span>مؤرشفة بأمان</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>يمكن استعادتها فورياً</span>
          </div>
        </div>

        <!-- 4. جلسات الدخول النشطة اليوم (Card 4) -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">جلسات الدخول النشطة اليوم</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiActiveSessionsValue" style="color: #0284C7;">8</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <span class="pulse-dot" style="width: 5px; height: 5px; background: #10B981; border-radius: 50%; display: inline-block;"></span>
              <span>موثقة بـ 2FA</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>جلسات مشفرة ومراقبة</span>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           د. شريط الفلاتر والبحث والتحكم بالعرض (Filter & View Toolbar)
           مطابق تماماً لما يظهر في شريط الأدوات بالصورة
           ================================================================== -->
      <section class="users-filter-toolbar">
        <div class="filter-controls-group">
          <!-- حقل البحث الموسع -->
          <div class="toolbar-search-input-wrap">
            <svg class="toolbar-search-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" class="toolbar-search-input" id="usersSearchInput" placeholder="ابحث بالاسم، البريد الإلكتروني، أو المعرف...">
          </div>

          <!-- قائمة تصفية الأدوار -->
          <select class="filter-dropdown-select" id="filterRoleSelect" aria-label="تصفية الأدوار">
            <option value="all">كافة الأدوار (5)</option>
            <option value="super_admin">المشرف العام (Super Admin)</option>
            <option value="survey_manager">مدير المسح الذكي (Survey)</option>
            <option value="jobs_manager">مدير الوظائف والمسارات (Jobs)</option>
            <option value="content_manager">مدير المحتوى الأكاديمي (Content)</option>
            <option value="analyst">محلل بيانات (Analyst)</option>
          </select>

          <!-- قائمة تصفية الحالات -->
          <select class="filter-dropdown-select" id="filterStatusSelect" aria-label="تصفية الحالات">
            <option value="all">جميع الحالات</option>
            <option value="active">نشط</option>
            <option value="pending">دعوة معلقة</option>
            <option value="disabled">معطل / مؤرشف</option>
          </select>

          <!-- قائمة تصفية المصادقة الثنائية 2FA -->
          <select class="filter-dropdown-select" id="filter2faSelect" aria-label="تصفية المصادقة الثنائية">
            <option value="all">المصادقة الثنائية (2FA)</option>
            <option value="hardware">مفعل (Hardware Key)</option>
            <option value="authenticator">مفعل (Authenticator App)</option>
            <option value="sms">مفعل (SMS OTP)</option>
            <option value="setup">قيد الإعداد</option>
            <option value="disabled">معطل</option>
          </select>

          <!-- زر إعادة ضبط الفلاتر -->
          <button type="button" class="btn-reset-filters" onclick="window.resetAllFilters()" title="إلغاء جميع الفلاتر">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
              <path d="M21 3v5h-5"></path>
              <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
              <path d="M3 21v-5h5"></path>
            </svg>
            <span>إعادة ضبط</span>
          </button>
        </div>

        <!-- أزرار التبديل بين عرض الجدول وعرض البطاقات -->
        <div class="view-switch-controls">
          <span class="view-switch-label">عرض:</span>
          <div class="view-buttons-wrap">
            <!-- زر الجدول (افتراضي) -->
            <button type="button" class="btn-view-toggle active" id="btnViewTable" title="عرض الجدول" onclick="window.setViewMode('table')">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="8" y1="6" x2="21" y2="6"></line>
                <line x1="8" y1="12" x2="21" y2="12"></line>
                <line x1="8" y1="18" x2="21" y2="18"></line>
                <line x1="3" y1="6" x2="3.01" y2="6"></line>
                <line x1="3" y1="12" x2="3.01" y2="12"></line>
                <line x1="3" y1="18" x2="3.01" y2="18"></line>
              </svg>
            </button>
            <!-- زر البطاقات (Grid) -->
            <button type="button" class="btn-view-toggle" id="btnViewGrid" title="عرض الشبكة / البطاقات" onclick="window.setViewMode('grid')">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"></rect>
                <rect x="14" y="3" width="7" height="7"></rect>
                <rect x="14" y="14" width="7" height="7"></rect>
                <rect x="3" y="14" width="7" height="7"></rect>
              </svg>
            </button>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           شريط الإجراءات الجماعية (يظهر عند تحديد مستخدمين) مطابق للصورة 100%
           ================================================================== -->
      <section class="bulk-actions-toolbar" id="bulkActionsToolbar" style="display: none;">
        <div class="bulk-count-group">
          <span class="bulk-dot-indicator"></span>
          <span>تم تحديد <strong class="bulk-count-highlight font-poppins" id="selectedCountNum">0</strong> <span id="selectedCountLabel">مستخدمين</span> من أصل <span id="bulkTotalCount" class="font-poppins">24</span></span>
        </div>
        <div class="bulk-buttons-group">
          <!-- 1. حذف -->
          <button type="button" class="bulk-btn bulk-btn-danger" onclick="window.triggerBulkDelete()">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
            <span>حذف</span>
          </button>

          <!-- 2. تعديل المستخدمين -->
          <button type="button" class="bulk-btn" onclick="window.openModal('modalBulkEdit')">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 20h9"></path>
              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
            </svg>
            <span>تعديل المستخدمين</span>
          </button>

          <!-- 3. رسائل -->
          <button type="button" class="bulk-btn" onclick="window.openModal('modalBulkMessage')">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            <span>رسائل</span>
          </button>

          <!-- 4. تفعيل -->
          <button type="button" class="bulk-btn bulk-btn-success" onclick="window.triggerBulkActivate()">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>تفعيل</span>
          </button>
        </div>
      </section>

      <!-- ==================================================================
           هـ. جدول بيانات المستخدمين (Users Data Table)
           مطابق 100% للأعمدة والصفوف والتنسيق الظاهر في الصورة
           ================================================================== -->
      <section class="users-table-container" id="usersTableContainer">
        <div class="table-responsive-wrapper">
          <table class="users-data-table" id="usersDataTable">
            <thead>
              <tr>
                <th class="th-checkbox">
                  <input type="checkbox" class="custom-checkbox" id="selectAllCheckbox" onchange="window.handleSelectAllChange(this.checked)" title="تحديد الكل">
                </th>
                <th>المستخدم</th>
                <th>الدور والمسؤولية</th>
                <th>الحالة</th>
                <th>المصادقة الثنائية (2FA)</th>
                <th>آخر تسجيل دخول</th>
                <th>تاريخ الإنشاء</th>
                <th>الإجراءات</th>
              </tr>
            </thead>
         <tbody id="usersTableBody">
  @forelse($users as $user)
    <tr>
      <td>
        <div style="font-weight: 800; color: #0F244A;">{{ $user->name }}</div>
        <div style="font-size: 11px; color: #64748B;">{{ $user->email }}</div>
      </td>
      <td>
        <span style="background: #EFF6FF; color: #1D4ED8; padding: 4px 10px; border-radius: 10px; font-size: 12px; font-weight: 700;">
          {{ $user->role }}
        </span>
      </td>
      <td>{{ $user->created_at ? $user->created_at->format('Y/m/d') : '—' }}</td>
      <td>
        <span style="background: #DCFCE7; color: #166534; padding: 4px 10px; border-radius: 10px; font-size: 12px; font-weight: 700;">● نشط</span>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="4" style="text-align: center; color: #94A3B8; padding: 30px;">لا يوجد مستخدمون مسجلون.</td>
    </tr>
  @endforelse
</tbody>
          </table>
        </div>

        <!-- تذييل الجدول والترقيم (Pagination Footer) -->
        <div class="table-footer-controls">
          <!-- عدد السجلات في الصفحة -->
          <div class="records-per-page-wrap">
            <span>عرض السجلات:</span>
            <select class="records-per-page-select" id="recordsPerPageSelect">
              <option value="5" selected>5 سجلات لكل صفحة</option>
              <option value="10">10 سجلات لكل صفحة</option>
              <option value="20">20 سجلاً لكل صفحة</option>
            </select>
          </div>

          <!-- ملخص السجلات المعروضة -->
          <div class="records-summary-text" id="recordsSummaryText">
            عرض <strong>1 - 5</strong> من أصل <strong>24</strong> مستخدم
          </div>

          <!-- أزرار التنقل بين الصفحات -->
          <div class="pagination-nav-group" id="paginationNavGroup">
            <!-- يتم رسم الأزرار تلقائياً عبر JavaScript -->
          </div>
        </div>
      </section>

      <!-- حاوية عرض البطاقات (Grid View) تظهر عند التبديل -->
      <section class="users-cards-grid-view" id="usersCardsGrid" style="display: none;">
        <!-- يتم رسم البطاقات تلقائياً عبر JavaScript -->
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
       3. النوافذ المنبثقة التفاعلية (Modals System)
       ====================================================================== -->

  <!-- 1. نافذة إضافة مستخدم جديد (Add User Modal) -->
  <div class="admin-modal-backdrop" id="modalAddUser" role="dialog" aria-modal="true" aria-labelledby="modalAddUserTitle">
    <div class="admin-modal-card">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="8.5" cy="7" r="4"></circle>
              <line x1="20" y1="8" x2="20" y2="14"></line>
              <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
          </div>
          <div>
            <h3 class="modal-title" id="modalAddUserTitle">إضافة مستخدم جديد</h3>
            <p class="modal-subtitle">إنشاء حساب مشرف جديد، تعيين الصلاحيات وإرسال دعوة التفعيل</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalAddUser')" aria-label="إغلاق">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="addUserForm">
        <div class="modal-card-body">
          <div class="form-grid-2col">
            <div class="form-group-field">
              <label class="form-label" for="addUserName">الاسم الكامل <span class="required-mark">*</span></label>
              <input type="text" class="form-input-control" id="addUserName" required placeholder="مثال: د. إياد السعدي">
            </div>
            <div class="form-group-field">
              <label class="form-label" for="addUserEmail">البريد الإلكتروني <span class="required-mark">*</span></label>
              <input type="email" class="form-input-control" id="addUserEmail" required placeholder="name@nextstep.ai">
            </div>
          </div>

          <div class="form-grid-2col">
            <div class="form-group-field">
              <label class="form-label" for="addUserRole">الدور الإداري والصلاحيات <span class="required-mark">*</span></label>
              <select class="form-select-control" id="addUserRole" required>
                <option value="super_admin">المشرف العام (Super Admin)</option>
                <option value="survey_manager" selected>مدير المسح الذكي (Survey Manager)</option>
                <option value="jobs_manager">مدير الوظائف والمسارات (Jobs)</option>
                <option value="content_manager">مدير المحتوى الأكاديمي (Content)</option>
                <option value="analyst">محلل بيانات (Analyst - قراءة فقط)</option>
              </select>
            </div>
            <div class="form-group-field">
              <label class="form-label" for="addUser2fa">طريقة المصادقة الثنائية (2FA) <span class="required-mark">*</span></label>
              <select class="form-select-control" id="addUser2fa" required>
                <option value="hardware">مفتاح أمان مادي (Hardware Key - FIDO2)</option>
                <option value="authenticator" selected>تطبيق المصادقة (Authenticator App - TOTP)</option>
                <option value="sms">رسائل نصية قصيرة (SMS OTP)</option>
              </select>
            </div>
          </div>

          <div class="form-group-field" style="background: #F8FAFC; padding: 14px; border-radius: 10px; border: 1px solid #E2E8F0;">
            <label class="form-checkbox-label">
              <input type="checkbox" class="custom-checkbox" id="addUserSendInvite" checked>
              <span>إرسال بريد دعوة تفعيل مع رابط إنشاء كلمة المرور فوراً</span>
            </label>
          </div>
        </div>

        <div class="modal-card-foot">
          <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalAddUser')">إلغاء</button>
          <button type="submit" class="btn-modal-submit">حفظ وإضافة المستخدم</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 2. نافذة تعديل المستخدم (Edit User Modal) -->
  <div class="admin-modal-backdrop" id="modalEditUser" role="dialog" aria-modal="true" aria-labelledby="modalEditUserTitle">
    <div class="admin-modal-card">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
            </svg>
          </div>
          <div>
            <h3 class="modal-title" id="modalEditUserTitle">تعديل بيانات المستخدم والصلاحيات</h3>
            <p class="modal-subtitle">تحديث الدور، الحالة، وطرق التحقق لحساب المشرف</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalEditUser')" aria-label="إغلاق">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="editUserForm">
        <input type="hidden" id="editUserIdInput">
        <div class="modal-card-body">
          <div class="form-grid-2col">
            <div class="form-group-field">
              <label class="form-label" for="editUserNameInput">الاسم الكامل</label>
              <input type="text" class="form-input-control" id="editUserNameInput" required>
            </div>
            <div class="form-group-field">
              <label class="form-label" for="editUserEmailInput">البريد الإلكتروني</label>
              <input type="email" class="form-input-control" id="editUserEmailInput" required>
            </div>
          </div>

          <div class="form-grid-2col">
            <div class="form-group-field">
              <label class="form-label" for="editUserRoleSelect">الدور والمسؤولية</label>
              <select class="form-select-control" id="editUserRoleSelect">
                <option value="super_admin">المشرف العام (Super Admin)</option>
                <option value="survey_manager">مدير المسح الذكي (Survey Manager)</option>
                <option value="jobs_manager">مدير الوظائف والمسارات (Jobs)</option>
                <option value="content_manager">مدير المحتوى الأكاديمي (Content)</option>
                <option value="analyst">محلل بيانات (Analyst)</option>
              </select>
            </div>
            <div class="form-group-field">
              <label class="form-label" for="editUserStatusSelect">حالة الحساب</label>
              <select class="form-select-control" id="editUserStatusSelect">
                <option value="active">نشط</option>
                <option value="pending">دعوة معلقة</option>
                <option value="disabled">معطل (Disabled)</option>
              </select>
            </div>
          </div>

          <div class="form-group-field">
            <label class="form-label" for="editUser2faSelect">المصادقة الثنائية (2FA)</label>
            <select class="form-select-control" id="editUser2faSelect">
              <option value="hardware">مفعل (Hardware Key)</option>
              <option value="authenticator">مفعل (Authenticator App)</option>
              <option value="sms">مفعل (SMS OTP)</option>
              <option value="setup">قيد إعداد كلمة المرور</option>
              <option value="disabled">معطل تلقائياً</option>
            </select>
          </div>
        </div>

        <div class="modal-card-foot">
          <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalEditUser')">إلغاء</button>
          <button type="submit" class="btn-modal-submit">حفظ التغييرات</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 3. نافذة سياسة أمان الجلسات (Security Sessions Policy Modal) -->
  <div class="admin-modal-backdrop" id="modalSecurityPolicy" role="dialog" aria-modal="true">
    <div class="admin-modal-card">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon" style="background: #ECFDF5; color: #10B981;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <polyline points="9 12 11 14 15 10"></polyline>
            </svg>
          </div>
          <div>
            <h3 class="modal-title">سياسة أمان الجلسات والمصادقة (2FA)</h3>
            <p class="modal-subtitle">إدارة شروط الأمان، مهلة الجلسات، وفرض التحقق الإلزامي</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalSecurityPolicy')">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="modal-card-body">
        <div style="background: #EEF4FF; padding: 14px; border-radius: 10px; border: 1px solid #C7D2FE; font-size: 13px; color: #173873; line-height: 1.6;">
          🔒 <strong>الحالة الأمنية العامة:</strong> سياسة الأمان مفعلة وجميع حسابات المشرفين ملزمة بالمصادقة الثنائية من الدرجة المؤسسية لضمان سرية توجيه الطلبة والبيانات الأكاديمية.
        </div>

        <div class="form-group-field">
          <label class="form-label">الحد الأقصى لخمول الجلسة قبل تسجيل الخروج التلقائي</label>
          <select class="form-select-control">
            <option value="15">15 دقيقة</option>
            <option value="30" selected>30 دقيقة (الموصى به)</option>
            <option value="60">ساعة واحدة</option>
            <option value="120">ساعتان</option>
          </select>
        </div>

        <div class="form-group-field">
          <label class="form-checkbox-label" style="font-weight: 700; color: #173873;">
            <input type="checkbox" class="custom-checkbox" checked disabled>
            <span>فرض المصادقة الثنائية (2FA) إجبارياً على كافة رتب المشرفين</span>
          </label>
        </div>

        <div class="form-group-field">
          <label class="form-checkbox-label">
            <input type="checkbox" class="custom-checkbox" checked>
            <span>حظر تسجيل الدخول من عناوين IP غير معروفة خارج النطاق الجغرافي المصرح به</span>
          </label>
        </div>

        <div style="border-top: 1px solid #E2E8F0; padding-top: 14px; display: flex; align-items: center; justify-content: space-between;">
          <span style="font-size: 13px; font-weight: 700; color: #DC2626;">إنهاء كافة الجلسات النشطة حالياً</span>
          <button type="button" class="btn-danger-action" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 7px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; font-family: 'Cairo', sans-serif; cursor: pointer; transition: all 0.2s ease;" onclick="window.showToast('تم بنجاح إنهاء وتجميد جميع الجلسات النشطة للمشرفين.', 'warning'); window.closeModal('modalSecurityPolicy');">
            تجميد الجلسات فوراً
          </button>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalSecurityPolicy')">إغلاق</button>
        <button type="button" class="btn-modal-submit" onclick="window.showToast('تم حفظ سياسات الأمان بنجاح'); window.closeModal('modalSecurityPolicy');">تطبيق السياسة</button>
      </div>
    </div>
  </div>

  <!-- 4. نافذة مصفوفة الصلاحيات (RBAC Permissions Matrix Modal) -->
  <div class="admin-modal-backdrop" id="modalRbacMatrix" role="dialog" aria-modal="true">
    <div class="admin-modal-card modal-lg">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon" style="background: #F5F3FF; color: #8B5CF6;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
          </div>
          <div>
            <h3 class="modal-title">الأدوار ومصفوفة الصلاحيات (RBAC Matrix)</h3>
            <p class="modal-subtitle">عرض وتعديل صلاحيات الوصول والتحكم لكل رتبة إدارية في منصة NextStep AI</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalRbacMatrix')">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="modal-card-body">
        <div class="rbac-table-wrap">
          <table class="rbac-matrix-table">
            <thead>
              <tr style="background: #F8FAFC;">
                <th>الصلاحية الإدارية / الوحدة</th>
                <th>المشرف العام (Super Admin)</th>
                <th>مدير المسح (Survey Mgr)</th>
                <th>مدير الوظائف (Jobs Mgr)</th>
                <th>مدير المحتوى (Content)</th>
                <th>محلل بيانات (Analyst)</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>إدارة حسابات المشرفين وتعيين الرتب</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td>—</td>
                <td>—</td>
                <td>—</td>
                <td>—</td>
              </tr>
              <tr>
                <td>تعديل بنك الأسئلة ومصفوفة الأوزان 8D</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td>—</td>
                <td>قراءة فقط</td>
                <td>قراءة فقط</td>
              </tr>
              <tr>
                <td>إدارة مسارات الطلاب وسجلات التوجيه</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td>قراءة فقط</td>
                <td>قراءة فقط</td>
              </tr>
              <tr>
                <td>إدارة الجامعات والبرامج والمنح الدراسية</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td>قراءة فقط</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td>قراءة فقط</td>
              </tr>
              <tr>
                <td>تصدير التقارير وسجلات الرقابة الأمنية</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
                <td>—</td>
                <td><span style="color: #10B981; font-weight: 800;">✓ كاملة</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalRbacMatrix')">إغلاق</button>
        <button type="button" class="btn-modal-submit" onclick="window.showToast('تم تحديث مصفوفة الصلاحيات RBAC بنجاح'); window.closeModal('modalRbacMatrix');">حفظ المصفوفة</button>
      </div>
    </div>
  </div>

  <!-- 5. نافذة سجل النشاطات الرقابي (Security Audit Log Modal) -->
  <div class="admin-modal-backdrop" id="modalAuditLog" role="dialog" aria-modal="true">
    <div class="admin-modal-card modal-lg">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon" style="background: #E0F2FE; color: #0284C7;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2">
              <polyline points="12 8 12 12 14 14"></polyline>
              <path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"></path>
            </svg>
          </div>
          <div>
            <h3 class="modal-title">سجل النشاطات والرقابة الأمنية (Audit Log)</h3>
            <p class="modal-subtitle">المراقبة الفورية لعمليات الدخول، تعديل الأدوار، ومحاولات التحقق 2FA</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalAuditLog')">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="modal-card-body">
        <div style="display: flex; flex-direction: column; gap: 10px;">
          <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; font-size: 13px;">
            <div>
              <strong style="color: #173873;">أحمد التميمي (USR-001)</strong> قام بتسجيل دخول ناجح عبر Hardware Key
              <div style="font-size: 11.5px; color: #64748B; font-family: 'Poppins', sans-serif;">IP: 192.168.1.45 • القدس</div>
            </div>
            <span style="color: #10B981; font-weight: 700; font-family: 'Poppins', sans-serif;">09:42 ص</span>
          </div>

          <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; font-size: 13px;">
            <div>
              <strong style="color: #173873;">سارة علي (USR-004)</strong> قامت بتعديل أوزان مصفوفة التخصصات (8D)
              <div style="font-size: 11.5px; color: #64748B; font-family: 'Poppins', sans-serif;">IP: 176.44.20.12 • غزة</div>
            </div>
            <span style="color: #2F68FF; font-weight: 700; font-family: 'Poppins', sans-serif;">08:15 ص</span>
          </div>

          <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; font-size: 13px;">
            <div>
              <strong style="color: #173873;">النظام التلقائي:</strong> تم تجميد جلسة الحساب المعطل (USR-011) بعد محاولة غير مصرح بها
              <div style="font-size: 11.5px; color: #64748B; font-family: 'Poppins', sans-serif;">Security Watchdog Daemon</div>
            </div>
            <span style="color: #DC2626; font-weight: 700; font-family: 'Poppins', sans-serif;">أمس</span>
          </div>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalAuditLog')">إغلاق</button>
        <button type="button" class="btn-modal-submit" onclick="window.showToast('تم تنزيل سجل النشاطات الأمني كاملاً'); window.closeModal('modalAuditLog');">تنزيل السجل كاملاً</button>
      </div>
    </div>
  </div>

  <!-- 6. نافذة تعديل بيانات المستخدمين المحددين (Bulk Edit Modal) -->
  <div class="admin-modal-backdrop" id="modalBulkEdit" role="dialog" aria-modal="true" aria-labelledby="modalBulkEditTitle">
    <div class="admin-modal-card" style="max-width: 460px;">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon" style="background:#EFF6FF; color:#2F68FF;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 20h9"></path>
              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
            </svg>
          </div>
          <div>
            <h3 class="modal-title" id="modalBulkEditTitle">تعديل بيانات المستخدمين</h3>
            <p class="modal-subtitle">تطبيق التعديلات على كافة الحسابات المحددة دفعة واحدة</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalBulkEdit')" aria-label="إغلاق">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="modal-card-body">
        <p style="font-size:13px; color:#4B5563; margin-bottom:14px;">
          سيتم تطبيق الإعدادات المختارة أدناه على جميع الحسابات المحددة حالياً.
        </p>
        <div class="form-group-field">
          <label class="form-label" for="bulkNewRole">تغيير الرتبة الإدارية والصلاحيات</label>
          <select class="form-select-control" id="bulkNewRole">
            <option value="">-- الإبقاء على الرتب الحالية دون تغيير --</option>
            <option value="super_admin">المشرف العام (Super Admin)</option>
            <option value="survey_manager">مدير المسح الذكي (Survey Manager)</option>
            <option value="jobs_manager">منسق الشراكات والوظائف (Jobs)</option>
            <option value="content_manager">مدير المحتوى الأكاديمي (Content)</option>
            <option value="analyst">محلل بيانات (Analyst)</option>
          </select>
        </div>

        <div class="form-group-field">
          <label class="form-label" for="bulkNewStatus">تغيير حالة الحساب</label>
          <select class="form-select-control" id="bulkNewStatus">
            <option value="active">نشط (Active)</option>
            <option value="disabled">معطل (Disabled)</option>
            <option value="pending">دعوة معلقة (Pending)</option>
          </select>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalBulkEdit')">إلغاء</button>
        <button type="button" class="btn-modal-submit" onclick="window.applyBulkStatusEdit()">تطبيق التعديلات الآن</button>
      </div>
    </div>
  </div>

  <!-- 7. نافذة إرسال رسائل جماعية (Bulk Message Modal) -->
  <div class="admin-modal-backdrop" id="modalBulkMessage" role="dialog" aria-modal="true" aria-labelledby="modalBulkMessageTitle">
    <div class="admin-modal-card" style="max-width: 480px;">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon" style="background:#F0FDF4; color:#059669;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
          </div>
          <div>
            <h3 class="modal-title" id="modalBulkMessageTitle">إرسال رسائل وتنبيهات</h3>
            <p class="modal-subtitle">إرسال إشعار فوري لجميع المستخدمين المحددين</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalBulkMessage')" aria-label="إغلاق">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="modal-card-body">
        <div class="form-group-field">
          <label class="form-label" for="bulkMessageTitleInput">عنوان الرسالة / الموضوع</label>
          <input type="text" class="form-input-control" id="bulkMessageTitleInput" placeholder="مثال: تنبيه أمني / تحديث صلاحيات الحساب">
        </div>
        <div class="form-group-field">
          <label class="form-label" for="bulkMessageContentInput">نص الرسالة</label>
          <textarea class="form-input-control" id="bulkMessageContentInput" rows="4" style="resize:none;" placeholder="اكتب نص الرسالة التي ستصل للمستخدمين المحددين عبر البريد والإشعارات..."></textarea>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalBulkMessage')">إلغاء</button>
        <button type="button" class="btn-modal-submit" onclick="window.sendBulkMessage()">إرسال الرسالة الآن</button>
      </div>
    </div>
  </div>

  <!-- 8. نافذة تأكيد الحذف الجماعي (Confirm Bulk Delete Modal) -->
  <div class="admin-modal-backdrop" id="modalConfirmBulkDelete" role="dialog" aria-modal="true" aria-labelledby="modalConfirmBulkDeleteTitle">
    <div class="admin-modal-card" style="max-width: 440px;">
      <div class="modal-card-head">
        <div class="modal-head-title-wrap">
          <div class="modal-head-icon" style="background:#FEF2F2; color:#DC2626;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
          </div>
          <div>
            <h3 class="modal-title" id="modalConfirmBulkDeleteTitle" style="color:#DC2626;">تأكيد حذف المستخدمين</h3>
            <p class="modal-subtitle">إجراء نهائي لا يمكن الرجوع عنه</p>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="window.closeModal('modalConfirmBulkDelete')" aria-label="إغلاق">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div class="modal-card-body">
        <p style="font-size:13.5px; color:#1E293B; line-height:1.6; margin:0 0 12px 0;">
          هل أنت متأكد من رغبتك في حذف <strong id="confirmDeleteCount" style="color:#DC2626;">0</strong> من المستخدمين المحددين نهائياً؟
        </p>
        <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:10px; padding:12px 14px; font-size:12.5px; color:#92400E; line-height:1.5;">
          ⚠️ سيتم إبطال كافة الصلاحيات والجلسات النشطة وحذف سجلات الحساب من المنصة.
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="window.closeModal('modalConfirmBulkDelete')">إلغاء</button>
        <button type="button" class="btn-modal-submit" style="background:#DC2626;" onclick="window.executeConfirmedBulkDelete()">نعم، تأكيد الحذف</button>
      </div>
    </div>
  </div>

  <!-- ======================================================================
       4. السكريبتات التفاعلية الموحدة (JavaScript Scripts)
       ====================================================================== -->
  <script src="../../js/admin-sidebar.js"></script>
  <script src="../../js/admin-UserManagement.js"></script>
</body>
</html>
