<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إدارة الجامعات والمؤسسات الأكاديمية — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins (وفق وثيقة الهوية البصرية الرسمية) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Favicon -->
 <link
    rel="icon"
    type="image/png"
    href="{{ asset('assets/logo.png') }}"
  >

  <!-- External CSS Stylesheets: الهيدر الموحد وقائمة الحساب -->
  <link
    rel="stylesheet"
    href="{{ asset('css/header.css') }}"
  >

  <!-- External CSS Stylesheets: الهيدر الموحد وقائمة الحساب كما في باقي صفحات الأدمن -->
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">

  <!-- Master Admin Stylesheet: يوفر التناسق التام بنسبة 100% مع باقي صفحات لوحة المشرف -->
  <link rel="stylesheet" href="{{ asset('css/admin-StudentManagement.css') }}">

  <!-- Main Universities Management Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/admin-universitiesManagement.css') }}">

  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">
</head>
<body>

  <!-- ======================================================================
       1. الهيدر الموحد (Site Header) — مطابق لصفحات الأدمن 100%
       ====================================================================== -->
  <header class="site-header ready" dir="ltr">
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>

    <div class="nav-inner">
      <!-- اليسار: الشعار الرسمي للمنصة -->
      <a href="{{ route('admin.admin-dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="{{ asset('admin-assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">
          NextStep<span>AI</span>
        </div>
      </a>

      <!-- الوسط: شريط البحث وشارة حالة الخوادم بتصميم الرقائق الزجاجية الموحد -->


      <!-- اليمين: أدوات الإجراءات السريعة وحساب المشرف -->
      <div class="nav-actions">
        <!-- زر التحديث السريع -->
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="showToast('تمت مزامنة بيانات الجامعات بنجاح');">
          <svg id="topbarRefreshIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات -->
        <a href="../dashboard/notifications.html" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات" aria-label="الإشعارات">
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

          <!-- القائمة المنسدلة للمشرف -->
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
                <span>إدارة شؤون الطلاب</span>
              </a>

              <a href="{{ route('admin.admin-universities-management') }}" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>
                </svg>
                <span>إدارة الجامعات</span>
              </a>

              <a href="../dashboard/settings-general.html" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="3"></circle>
                  <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span>الإعدادات</span>
              </a>

              <div class="dd-divider"></div>

              <a href="../../index.html" class="dd-item logout" onclick="showToast('تم تسجيل الخروج بنجاح');">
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
       2. هيكل التخطيط العام (Admin Layout Architecture)
       ====================================================================== -->
  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- ====================================================================
         الشريط الجانبي الأيمن الموسع (Admin Sidebar) — مستدعى عبر رابط JS موحد
         ==================================================================== -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="universities">
      <!-- يتم حقن وتنسيق القائمة الجانبية تلقائياً عبر رابط admin-sidebar.js -->
    </aside>

    <!-- ====================================================================
         المساحة الرئيسية للمحتوى (Main Content Area)
         ==================================================================== -->
    <main class="main admin-content-body" id="adminMainContent">



      <!-- 1. البانر الترحيبي الملكي الموسع لإدارة الجامعات — مطابق لصفحات لوحة المشرف 100% -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <!-- مسار التنقل الداخلي (Breadcrumbs) المتوافق مع التصميم المرجعي -->


            <!-- وسم العنوان والاعتماد -->
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Academic Institutions & Accreditation • إدارة الجامعات والاعتماد الأكاديمي</span>
            </div>

            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إدارة الجامعات والمؤسسات الأكاديمية</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count" id="universityHeaderCount">{{ $stats['total'] }} جامعة مسجلة</span>
              </span>
            </div>
            <p class="dash-hero-desc">إدارة الكليات والتخصصات المتاحة للطلاب والتحكم في مؤشرات مطابقة القبول الأكاديمي والبيانات الرسمية لجميع المؤسسات التعليمية المعتمدة.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action add-student-btn" onclick="openAddUniversityModal()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>إضافة جامعة جديدة</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" onclick="exportToCsv()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير البيانات</span>
              </button>
            </div>

            <!-- بطاقة مؤشر الاتصال المباشر وتوقيت المزامنة -->
            <div class="ai-accuracy-badge-box hero-accuracy-box">
              <div class="ai-acc-icon">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">حالة النظام: <strong>متصل مباشر</strong></span>
                <span class="ai-acc-sub">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                  <span>آخر مزامنة: اليوم، 11:42 ص</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards) بتنسيق الأدمن الموحد -->
      <section class="kpi-stats-grid">
        <!-- بطاقة 1: إجمالي الجامعات المعتمدة -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الجامعات المعتمدة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="universityTotalCount">{{ $stats['total'] }} جامعة</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <span>+2 هذا الشهر</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>100% مغطاة بالنظام</span>
          </div>
        </div>

        <!-- بطاقة 2: الجامعات النشطة -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">الجامعات النشطة</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <polyline points="9 12 11 14 15 10"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="universityActiveCount">{{ $stats['active'] }} متاحة للطلاب</span>
            <span class="kpi-trend-badge kpi-trend-cyan">
              <span>معدل نشاط 87.5%</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>جاهزة لاستقبال الطلبة الجدد</span>
          </div>
        </div>

        <!-- بطاقة 3: إجمالي التخصصات -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي التخصصات الأكاديمية</span>
            <div class="kpi-icon-box kpi-icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="universityMajorCount">{{ $stats['majors'] }} تخصصاً</span>
            <span class="kpi-trend-badge kpi-trend-purple">
              <span>+14 مسار جديد</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>محدثة ومطابقة لعام 2025/2026</span>
          </div>
        </div>

        <!-- بطاقة 4: إجمالي الكليات -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الكليات المعتمدة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                <line x1="9" y1="22" x2="9" y2="22.01"></line>
                <path d="M9 6h6M9 10h6M9 14h6"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="universityFacultyCount">{{ $stats['faculties'] }} كلية</span>
            <span class="kpi-trend-badge kpi-trend-cyan">
              <span>5.7 كليات / جامعة</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>متوسط التوزيع الأكاديمي للمؤسسات</span>
          </div>
        </div>
      </section>

      <!-- 3. شريط البحث والفلترة المتقدمة بتنسيق لوحة الأدمن الموحد -->
      <section class="filter-search-container">
        <!-- حقل البحث الذكي -->
        <div class="search-input-wrapper">
          <span class="search-icon-inside">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </span>
          <input type="text" class="main-search-input" id="uniSearchInput" placeholder="البحث باسم الجامعة، المدينة، الرمز الأكاديمي أو التخصصات...">
        </div>

        <!-- خيارات الفلترة المنسدلة -->
        <div class="filters-dropdown-row">
          <div class="filter-select-group">
            <label class="filter-select-label">حالة الاعتماد</label>
            <select class="filter-select-control" id="filterStatus" aria-label="حالة الاعتماد">
              <option value="all">كافة الحالات</option>
              <option value="نشطة">نشطة</option>
              <option value="معطلة">معطلة</option>
            </select>
          </div>

          <div class="filter-select-group">
            <label class="filter-select-label">المدينة / المحافظة</label>
            <select class="filter-select-control" id="filterCity" aria-label="جميع المدن">
              <option value="all">جميع المدن</option>
              <option value="غزة">غزة</option>
              <option value="رام الله">رام الله</option>
              <option value="نابلس">نابلس</option>
              <option value="القدس">القدس</option>
              <option value="الخليل">الخليل</option>
              <option value="جنين">جنين</option>
            </select>
          </div>

          <div class="filter-select-group">
            <label class="filter-select-label">نوع المؤسسة</label>
            <select class="filter-select-control" id="filterType" aria-label="نوع المؤسسة">
              <option value="all">كافة الأنواع</option>
              <option value="خاصة">خاصة</option>
              <option value="حكومية">حكومية</option>
              <option value="أهلية">أهلية</option>
            </select>
          </div>

          <button type="button" class="btn-reset-filters" id="btnResetFilters" onclick="resetFilters()" title="إعادة ضبط الفلاتر">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
            <span>إعادة ضبط</span>
          </button>
        </div>
      </section>

      <!-- 4. شريط الإجراءات الجماعية (يظهر فقط عند تحديد جامعات) -->
      <section class="bulk-actions-toolbar hidden" id="bulkSelectionBar" style="display: none;">
        <div class="bulk-count-group">
          <span class="bulk-dot-indicator"></span>
          <span>تم تحديد <strong class="bulk-count-highlight font-poppins" id="bulkSelectedCountText">0</strong> جامعات من أصل 24</span>
        </div>
        <div class="bulk-buttons-group">
          <button type="button" class="bulk-btn bulk-btn-success" onclick="bulkActivate()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>تفعيل الكل</span>
          </button>
          <button type="button" class="bulk-btn" onclick="bulkDeactivate()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
            <span>تعطيل</span>
          </button>
          <button type="button" class="bulk-btn" onclick="bulkExport()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>تصدير المحددة</span>
          </button>
          <button type="button" class="bulk-btn bulk-btn-danger" onclick="bulkDelete()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>حذف</span>
          </button>
        </div>
      </section>

      <!-- 5. جدول بيانات الجامعات التفاعلي (Data Table) بتصميم الأدمن الموحد -->
      <section class="table-card-container">
        <div class="table-responsive-wrap">
          <table class="students-data-table universities-data-table">
            <thead>
              <tr>
                <th class="col-checkbox">
                  <input type="checkbox" class="custom-checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this.checked)" title="تحديد الكل">
                </th>
                <th>المؤسسة والجامعة</th>
                <th>المدينة</th>
                <th>النوع والصفة</th>
                <th>الكليات</th>
                <th>التخصصات</th>
                <th>حالة الاعتماد</th>
                <th>آخر تحديث</th>
                <th style="text-align: center;">الإجراءات</th>
              </tr>
            </thead>
     <tbody id="universitiesTableBody">
  @forelse($universities as $uni)
    <tr>
      <td>
        <div style="font-weight: 800; color: #0F244A;">{{ $uni->name }}</div>
        <div style="font-size: 11px; color: #64748B;">{{ $uni->name_en ?? '' }} • كود: {{ $uni->code ?? '—' }}</div>
      </td>
      <td>{{ $uni->location ?? 'المملكة العربية السعودية' }}</td>
      <td>{{ $uni->sector ?? 'حكومي' }}</td>
      <td>
        <span style="font-weight: 700; color: #2563EB;">{{ $uni->faculties_count ?? 0 }}</span> كليات
      </td>
      <td>
        <span style="font-weight: 700; color: #10B981;">{{ $uni->majors_count ?? 0 }}</span> تخصص
      </td>
      <td>
        @if($uni->status === 'active')
          <span style="background: #DCFCE7; color: #166534; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 700;">● نشطة</span>
        @else
          <span style="background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 700;">● معطلة</span>
        @endif
      </td>
      <td style="text-align: center;">
        <a href="{{ route('admin.admin-universities-management', ['edit' => $uni->id]) }}" class="btn-table-action" style="color: #2563EB; font-weight: 700; text-decoration: underline;">تعديل</a>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="7" style="text-align: center; color: #94A3B8; padding: 30px;">لا توجد جامعات مسجلة في قاعدة البيانات حالياً.</td>
    </tr>
  @endforelse
</tbody>
          </table>
        </div>

        <!-- تذييل الجدول وترقيم الصفحات (Pagination) -->
        <div class="table-pagination-footer">
          <div class="pagination-entries-info" id="paginationCounterText">
            عرض 1 - 7 من أصل {{ $stats['total'] }} جامعة مسجلة
          </div>

          <div class="pagination-controls-nav">
            <button type="button" class="page-nav-btn" title="الصفحة التالية" onclick="goToPage(Math.min(4, currentPage + 1))">&gt;</button>
            <button type="button" class="page-nav-btn active" onclick="goToPage(1)">1</button>
            <button type="button" class="page-nav-btn" onclick="goToPage(2)">2</button>
            <button type="button" class="page-nav-btn" onclick="goToPage(3)">3</button>
            <button type="button" class="page-nav-btn" onclick="goToPage(4)">4</button>
            <button type="button" class="page-nav-btn" title="الصفحة السابقة" onclick="goToPage(Math.max(1, currentPage - 1))">&lt;</button>
          </div>
        </div>
      </section>

      <!-- 6. بطاقة الذكاء الاصطناعي الاستراتيجية (NextStep AI Engine Banner) — متطابقة 100% مع صفحات الأدمن -->
      <section class="ai-strategic-banner-card">
        <div class="ai-engine-tag-row">
          <span class="ai-engine-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            <span>NEXTSTEP AI ACADEMIC ENGINE • محرك الذكاء الاصطناعي الأكاديمي</span>
          </span>
        </div>

        <h2 class="ai-banner-heading">تغطية تخصصات الذكاء الاصطناعي والتكنولوجيا الحديثة في الجامعات</h2>
        <p class="ai-banner-description">
          تم رصد <strong>38 تخصصاً أكاديمياً حديثاً</strong> في هندسة الذكاء الاصطناعي، علم البيانات والأمن السيبراني موزعة عبر <strong>16 جامعة ومؤسسة تعليمية فلسطينية</strong> لعام 2026/2027. جاهزية خوارزميات التوصيات ومؤشرات المطابقة بلغت <strong class="font-poppins">94.0%</strong>.
        </p>

        <div class="ai-banner-buttons-row">
          <button type="button" class="btn-ai-launch" id="btnAcademicMatchReport" onclick="openAcademicMatchReportModal()">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#2F68FF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
            </svg>
            <span>تقرير المطابقة الأكاديمية الشامل</span>
          </button>

          <button type="button" class="btn-ai-review" onclick="manageMajorsModal(1)">
            <span>استعراض التخصصات المحدثة</span>
            <span class="font-poppins">&larr;</span>
          </button>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. النوافذ المنبثقة التفاعلية (Interactive Modals)
       ====================================================================== -->

  <!-- نافذة 1: إضافة جامعة جديدة -->
  <div class="modal-layer-backdrop" id="modalAddUniversity">
    <div class="modal-dialog-panel">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path></svg>
          </div>
          <h3 class="modal-title-string">إضافة صرح أكاديمي / جامعة جديدة</h3>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalAddUniversity')">&times;</button>
      </div>

      <form id="addUniForm" onsubmit="handleAddUniversitySubmit(event)">
        <div class="modal-body-section">
          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">اسم الجامعة بالعربية *</label>
              <input type="text" class="field-input-box" id="addUniNameAr" placeholder="مثال: جامعة بيرزيت" required>
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">الاسم بالإنجليزية</label>
              <input type="text" class="field-input-box font-poppins" id="addUniNameEn" placeholder="e.g. Birzeit University">
            </div>
          </div>

          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">رمز الجامعة (Code) *</label>
              <input type="text" class="field-input-box font-poppins" id="addUniCode" placeholder="e.g. BZU" required style="text-transform:uppercase;">
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">المدينة / المقر الرئيسي *</label>
              <select class="field-select-box" id="addUniCity" required>
                <option value="القدس">القدس</option>
                <option value="رام الله">رام الله</option>
                <option value="غزة">غزة</option>
                <option value="نابلس">نابلس</option>
                <option value="الخليل">الخليل</option>
                <option value="جنين">جنين</option>
                <option value="طولكرم">طولكرم</option>
                <option value="بيت لحم">بيت لحم</option>
              </select>
            </div>
          </div>

          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">نوع المؤسسة</label>
              <select class="field-select-box" id="addUniType">
                <option value="خاصة">خاصة</option>
                <option value="حكومية">حكومية</option>
                <option value="أهلية">أهلية</option>
              </select>
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">رابط الموقع الرسمي</label>
              <input type="url" class="field-input-box font-poppins" id="addUniWebsite" placeholder="https://example.edu.ps">
            </div>
          </div>

          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">عدد الكليات</label>
              <input type="number" class="field-input-box font-poppins" id="addUniColleges" value="10" min="1">
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">عدد التخصصات</label>
              <input type="number" class="field-input-box font-poppins" id="addUniMajors" value="65" min="1">
            </div>
          </div>
        </div>

        <div class="modal-dialog-footer">
          <button type="button" class="btn-secondary" onclick="closeModal('modalAddUniversity')">إلغاء</button>
          <button type="submit" class="btn-primary">حفظ وإضافة الجامعة</button>
        </div>
      </form>
    </div>
  </div>

  <!-- نافذة 2: تعديل بيانات الجامعة -->
  <div class="modal-layer-backdrop" id="modalEditUniversity">
    <div class="modal-dialog-panel">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
          </div>
          <h3 class="modal-title-string">تعديل بيانات المؤسسة الأكاديمية</h3>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalEditUniversity')">&times;</button>
      </div>

      <form id="editUniForm" onsubmit="handleEditUniversitySubmit(event)">
        <div class="modal-body-section">
          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">اسم الجامعة بالعربية *</label>
              <input type="text" class="field-input-box" id="editUniNameAr" required>
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">الاسم بالإنجليزية</label>
              <input type="text" class="field-input-box font-poppins" id="editUniNameEn">
            </div>
          </div>

          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">رمز الجامعة (Code) *</label>
              <input type="text" class="field-input-box font-poppins" id="editUniCode" required style="text-transform:uppercase;">
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">المدينة</label>
              <input type="text" class="field-input-box" id="editUniCity" required>
            </div>
          </div>

          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">نوع المؤسسة</label>
              <select class="field-select-box" id="editUniType">
                <option value="خاصة">خاصة</option>
                <option value="حكومية">حكومية</option>
                <option value="أهلية">أهلية</option>
              </select>
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">حالة الاعتماد</label>
              <select class="field-select-box" id="editUniStatus">
                <option value="نشطة">نشطة</option>
                <option value="معطلة">معطلة</option>
              </select>
            </div>
          </div>

          <div class="form-2cols">
            <div class="form-field-unit">
              <label class="field-label-text">عدد الكليات</label>
              <input type="number" class="field-input-box font-poppins" id="editUniColleges">
            </div>
            <div class="form-field-unit">
              <label class="field-label-text">عدد التخصصات</label>
              <input type="number" class="field-input-box font-poppins" id="editUniMajors">
            </div>
          </div>
        </div>

        <div class="modal-dialog-footer">
          <button type="button" class="btn-secondary" onclick="closeModal('modalEditUniversity')">إلغاء</button>
          <button type="submit" class="btn-primary">حفظ التغييرات</button>
        </div>
      </form>
    </div>
  </div>

  <!-- نافذة 3: عرض الصفحة التعريفية للجامعة -->
  <div class="modal-layer-backdrop" id="modalViewUniversity">
    <div class="modal-dialog-panel" style="max-width:620px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="uni-avatar-badge" id="viewUniLogo" style="width:38px; height:38px;">BZU</div>
          <div>
            <h3 class="modal-title-string" id="viewUniNameAr">جامعة بيرزيت</h3>
            <span class="font-poppins" id="viewUniNameEn" style="font-size:12px; color:var(--ns-gray-500);">Birzeit University</span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalViewUniversity')">&times;</button>
      </div>

      <div class="modal-body-section">
        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; margin-bottom:18px; background:#F8FAFC; padding:12px 14px; border-radius:10px; border:1px solid var(--ns-border);">
          <div>
            <div style="font-size:11px; color:var(--ns-gray-500); font-weight:700;">المدينة والمقر</div>
            <strong id="viewUniCity" style="color:var(--ns-navy); font-size:13px;">رام الله</strong>
          </div>
          <div>
            <div style="font-size:11px; color:var(--ns-gray-500); font-weight:700;">نوع المؤسسة</div>
            <strong id="viewUniType" style="color:var(--ns-navy); font-size:13px;">خاصة</strong>
          </div>
          <div>
            <div style="font-size:11px; color:var(--ns-gray-500); font-weight:700;">حالة الاعتماد</div>
            <strong id="viewUniStatus" style="color:#059669; font-size:13px;">نشطة</strong>
          </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:16px;">
          <div style="padding:10px 12px; border:1px solid var(--ns-border-subtle); border-radius:8px;">
            <div style="font-size:11px; color:var(--ns-gray-500); margin-bottom:2px;">الكليات المعتمدة</div>
            <h4 id="viewUniColleges" style="color:var(--ns-navy); font-weight:800; font-size:14px;">12 كلية</h4>
          </div>
          <div style="padding:10px 12px; border:1px solid var(--ns-border-subtle); border-radius:8px;">
            <div style="font-size:11px; color:var(--ns-gray-500); margin-bottom:2px;">البرامج الأكاديمية</div>
            <h4 id="viewUniMajors" style="color:var(--ns-navy); font-weight:800; font-size:14px;">78 تخصصاً</h4>
          </div>
        </div>

        <div>
          <h4 style="font-size:12.5px; font-weight:700; color:var(--ns-navy); margin-bottom:8px;">الكليات التابعة للمؤسسة:</h4>
          <ul id="viewUniCollegesList" style="list-style:none; font-size:12.5px; color:var(--ns-gray-700);"></ul>
        </div>

        <div style="margin-top:14px; padding-top:12px; border-top:1px solid var(--ns-border-subtle); display:flex; align-items:center; justify-content:space-between;">
          <span style="font-size:12px; color:var(--ns-gray-500);">الموقع الإلكتروني:</span>
          <a id="viewUniWebsite" href="#" target="_blank" class="font-poppins" style="color:var(--ns-blue); font-size:12px; font-weight:600; text-decoration:none;"></a>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-primary" onclick="closeModal('modalViewUniversity')">إغلاق</button>
      </div>
    </div>
  </div>

  <!-- نافذة 4: إدارة الكليات -->
  <div class="modal-layer-backdrop" id="modalManageColleges">
    <div class="modal-dialog-panel" style="max-width:500px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="9" y1="22" x2="9" y2="22.01"></line></svg>
          </div>
          <div>
            <h3 class="modal-title-string">إدارة الكليات والأقسام</h3>
            <span id="manageCollegesUniName" style="font-size:11.5px; color:var(--ns-gray-500);"></span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalManageColleges')">&times;</button>
      </div>

      <div class="modal-body-section">
        <div style="display:flex; gap:8px; margin-bottom:14px;">
          <input type="text" id="newCollegeInput" class="field-input-box" placeholder="اسم الكلية الجديدة...">
          <button type="button" class="btn-primary" style="white-space:nowrap; padding:6px 14px;" onclick="showToast('تمت إضافة الكلية بنجاح'); document.getElementById('newCollegeInput').value='';">إضافة</button>
        </div>

        <div id="collegesListContainer" style="max-height:260px; overflow-y:auto;"></div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-primary" onclick="closeModal('modalManageColleges')">تم الانتهاء</button>
      </div>
    </div>
  </div>

  <!-- نافذة 5: إدارة التخصصات -->
  <div class="modal-layer-backdrop" id="modalManageMajors">
    <div class="modal-dialog-panel" style="max-width:500px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path></svg>
          </div>
          <div>
            <h3 class="modal-title-string">إدارة التخصصات الأكاديمية</h3>
            <span id="manageMajorsUniName" style="font-size:11.5px; color:var(--ns-gray-500);"></span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalManageMajors')">&times;</button>
      </div>

      <div class="modal-body-section">
        <p style="font-size:12.5px; color:var(--ns-gray-600); margin-bottom:12px;">ربط التخصصات بنماذج التوجيه الذكي ومطابقة معايير القبول الأكاديمي:</p>
        <div style="display:flex; gap:8px; margin-bottom:14px;">
          <input type="text" class="field-input-box" placeholder="اسم التخصص الجديد...">
          <button type="button" class="btn-primary" style="white-space:nowrap;" onclick="showToast('تمت إضافة التخصص بنجاح');">إضافة</button>
        </div>

        <div style="background:#F8FAFC; border:1px solid var(--ns-border); border-radius:8px; padding:12px;">
          <div style="font-size:11.5px; font-weight:700; color:var(--ns-navy); margin-bottom:8px;">التخصصات المعتمدة:</div>
          <div style="display:flex; flex-wrap:wrap; gap:6px;">
            <span class="type-badge-pill type-public">هندسة الذكاء الاصطناعي</span>
            <span class="type-badge-pill type-public">علم البيانات والتحليلات</span>
            <span class="type-badge-pill type-public">الأمن السيبراني</span>
            <span class="type-badge-pill type-private">هندسة البرمجيات</span>
            <span class="type-badge-pill type-private">الطب البشري</span>
          </div>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-primary" onclick="closeModal('modalManageMajors')">إغلاق</button>
      </div>
    </div>
  </div>

  <!-- نافذة 6: تقرير المطابقة الأكاديمية الشامل (Academic Match Report Modal) -->
  <div class="modal-layer-backdrop" id="modalAcademicMatchReport" role="dialog" aria-modal="true" aria-labelledby="modalAcademicMatchReportTitle">
    <div class="modal-dialog-panel report-modal-dialog">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube" style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); color: #2F68FF;">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
            </svg>
          </div>
          <div>
            <h3 class="modal-title-string" id="modalAcademicMatchReportTitle">تقرير المطابقة الأكاديمية الشامل — NextStep AI</h3>
            <span style="font-size: 11.5px; color: var(--ns-gray-500);">تحليل دقة مطابقة الذكاء الاصطناعي بين ميول الطلاب والبرامج الجامعية المعتمدة لعام 2026/2027</span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalAcademicMatchReport')" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-body-section report-modal-body">
        <!-- 1. بطاقات المؤشرات الرقمية السريعة (KPI Cards) -->
        <div class="report-kpi-grid">
          <div class="report-kpi-card">
            <span class="report-kpi-label">معدل دقة المطابقة العام</span>
            <div class="report-kpi-val green">94.0%</div>
            <span class="report-kpi-sub">▲ +2.4% مقارنة بالعام الماضي</span>
          </div>

          <div class="report-kpi-card">
            <span class="report-kpi-label">التخصصات المرصودة</span>
            <div class="report-kpi-val blue">38 تخصصاً</div>
            <span class="report-kpi-sub">ذكاء اصطناعي وتكنولوجيا حديثة</span>
          </div>

          <div class="report-kpi-card">
            <span class="report-kpi-label">الجامعات المشمولة</span>
            <div class="report-kpi-val">16 جامعة</div>
            <span class="report-kpi-sub">تغطية جغرافية وأكاديمية 100%</span>
          </div>

          <div class="report-kpi-card">
            <span class="report-kpi-label">الملفات المحللة</span>
            <div class="report-kpi-val blue">14,820</div>
            <span class="report-kpi-sub">ملف رغبات وتوجيه أكاديمي</span>
          </div>
        </div>

        <!-- 2. شريط البحث والفلترة المباشرة داخل التقرير -->
        <div class="report-filter-bar">
          <input type="text" id="reportSearchInput" class="report-search-input" placeholder="البحث باسم الجامعة أو التخصص..." oninput="filterAcademicReport()">

          <select id="reportRegionSelect" class="report-select" onchange="filterAcademicReport()">
            <option value="all">كافة المناطق والمحافظات</option>
            <option value="gaza">جامعات قطاع غزة</option>
            <option value="westbank">جامعات الضفة الغربية</option>
            <option value="jerusalem">جامعات القدس الشريف</option>
          </select>

          <select id="reportRateSelect" class="report-select" onchange="filterAcademicReport()">
            <option value="all">كافة مستويات المطابقة</option>
            <option value="high">فوق 95% (مطابقة ممتازة)</option>
            <option value="mid">90% - 95% (مطابقة مرتفعة)</option>
          </select>
        </div>

        <!-- 3. جدول تفاصيل المطابقة الأكاديمية حسب المؤسسات والتخصصات -->
        <div class="report-table-wrap">
          <table class="report-data-table" id="academicReportTable">
            <thead>
              <tr>
                <th>الجامعة والمؤسسة</th>
                <th>التخصص الأكاديمي</th>
                <th>المنطقة</th>
                <th>مؤشر دقة المطابقة</th>
                <th>الإقبال الطلابي</th>
                <th>حالة الاعتماد</th>
              </tr>
            </thead>
            <tbody id="academicReportTableBody">
              <!-- يتم ملء الصفوف تلقائياً عبر admin-universitiesManagement.js -->
            </tbody>
          </table>
        </div>

        <!-- 4. صندوق التوصية الاستراتيجية الذكية من NextStep AI -->
        <div class="report-ai-recommendation-box">
          <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-weight: 800; color: #173873;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#2F68FF" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            <span>التوصية الاستراتيجية لمحرك التوجيه الأكاديمي NextStep AI:</span>
          </div>
          <p style="margin: 0; font-size: 12.5px; line-height: 1.6;">
            أظهرت خوارزميات المطابقة الأكاديمية ارتفاعاً ملحوظاً بنسبة <strong>31%</strong> في رغبات الطلبة نحو تخصصات الذكاء الاصطناعي التطبيقي والأمن السيبراني. نوصي بتوسيع برامج التبادل والتدريب المشترك بين الجامعات الفلسطينية واعتماد مسار الدبلوم المهني التكميلي لرفع التوافق العملي للخريجين إلى <strong>97.2%</strong>.
          </p>
        </div>
      </div>

      <div class="modal-dialog-footer" style="justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <button type="button" class="btn-secondary" onclick="closeModal('modalAcademicMatchReport')">إغلاق التقرير</button>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <button type="button" class="btn-secondary" onclick="printAcademicMatchReport()">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            <span>طباعة</span>
          </button>
          <button type="button" class="btn-secondary" onclick="exportAcademicMatchReportCsv()">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="17"></line><line x1="16" y1="13" x2="8" y2="17"></line></svg>
            <span>تصدير Excel / CSV</span>
          </button>
          <button type="button" class="btn-primary" onclick="exportAcademicMatchReportPdf()">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>تحميل التقرير (PDF)</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- نافذة 7: نافذة تأكيد الإجراءات والحذف الاحترافية (Custom Action Confirmation Modal) -->
  <div class="modal-layer-backdrop" id="modalConfirmAction" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
    <div class="modal-dialog-panel confirm-modal-dialog">
      <div class="confirm-modal-content">
        <!-- أيقونة التنبيه والتحذير النابضة بتصميم الهوية -->
        <div class="confirm-icon-wrapper danger" id="confirmModalIconWrap">
          <div class="confirm-icon-pulse"></div>
          <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
          </svg>
        </div>

        <h3 class="confirm-modal-title" id="confirmModalTitle">تأكيد عملية الحذف</h3>
        <p class="confirm-modal-message" id="confirmModalMessage">هل أنت متأكد من حذف 3 جامعات من النظام نهائياً؟</p>

        <!-- صندوق التحذير الأمني -->
        <div class="confirm-warning-callout" id="confirmWarningCallout">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
          </svg>
          <span id="confirmWarningText">لا يمكن التراجع عن هذه العملية بعد التأكيد، وسيتم إزالة كافة السجلات الأكاديمية المرتبطة.</span>
        </div>

        <!-- أزرار الإجراء السريع -->
        <div class="confirm-modal-actions">
          <button type="button" class="btn-confirm-cancel" id="btnConfirmCancel" onclick="closeConfirmModal()">إلغاء الأمر</button>
          <button type="button" class="btn-confirm-action danger" id="btnConfirmSubmit">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
            <span id="btnConfirmSubmitText">نعم، تأكيد الحذف</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- القائمة الجانبية الموحدة للأدمن عبر رابط JS -->
  <script>
    window.AdminUniversityApi = {
      data: @json(route('admin.universities.data')),
      store: @json(route('admin.universities.store')),
      update: @json(route('admin.universities.update', ['university' => '__ID__'])),
      destroy: @json(route('admin.universities.destroy', ['university' => '__ID__'])),
      status: @json(route('admin.universities.status')),
      csrf: @json(csrf_token())
    };
  </script>

  <!-- Unified Admin Sidebar Component -->
  <script src="../../js/admin-sidebar.js"></script>
  <!-- Interactive JavaScript Engine -->
  <script src="../../js/admin-universitiesManagement.js"></script>
</body>
</html>
