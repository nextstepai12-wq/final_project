<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

  <title>شؤون الطلاب — بوابة الإدارة الذكية | NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet"
  >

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

  <link
    rel="stylesheet"
    href="{{ asset('css/header-dashboard-account.css') }}"
  >

  <!-- Student Management CSS -->
  <link
    rel="stylesheet"
    href="{{ asset('css/admin/admin-StudentManagement.css') }}"
  >

  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link
    rel="stylesheet"
    href="{{ asset('css/admin-sidebar.css') }}"
  >
</head>

<body>

  <!-- ======================================================================
       1. الهيدر الموحد (Site Header) — بتنسيقات CSS الطالب وقائمة الحساب المنسدلة
       ====================================================================== -->
  <header class="site-header ready" dir="ltr">
    <!-- عناصر الحركة الخلفية والبلور الضبابي كما في هيدر الطالب -->
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>

    <div class="nav-inner">
      <!-- اليسار: الشعار الرسمي للمنصة مطابق لصفحات الطالب 100% -->
      <a href="admin-dashboard.html" class="brand-mark">
        <span class="brand-logo-box">
          <img src="../../assets/logo.png" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">
          NextStep<span>AI</span>
        </div>
      </a>

      <!-- اليمين: أدوات الإجراءات السريعة وحساب المشرف بتنسيقات الطالب -->
      <div class="nav-actions">
        <!-- زر التحديث السريع بنمط أيقونة الطالب الدائرية -->
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button">
          <svg id="topbarRefreshIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات الدائري المطابق لزر إشعارات الطالب -->
        <a href="../dashboard/notifications.html" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات" aria-label="الإشعارات">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <!-- كبسولة حساب المشرف والقائمة المنسدلة (مطابقة تماماً لحساب الطالب في الهيدر) -->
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

              <a href="admin-StudentManagement.html" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                </svg>
                <span>إدارة شؤون الطلاب</span>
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

  <!-- ======================================================================
       خلفية التعتيم للشاشات الصغيرة عند فتح القائمة (Mobile Overlay)
       ====================================================================== -->
  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>

  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- ======================================================================
         1. الشريط الجانبي الأيمن الموحد — يتم توليده برمجياً عبر admin-sidebar.js
         ====================================================================== -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="students">
      <!-- يتم حقن عناصر القائمة الجانبية التفاعلية تلقائياً عبر سكريبت admin-sidebar.js -->
    </aside>

    <!-- ======================================================================
         2. المساحة الرئيسية للمحتوى الموسعة (100% Fluid Main Content Area)
         ====================================================================== -->
    <main class="main admin-content-body" id="adminMainContent">

      <!-- البانر الترحيبي الموسع لشؤون الطلاب -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">

            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Student Management & Records • شؤون الطلاب والقبول</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">الطلاب</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count">12,450 طالب</span>
              </span>
            </div>
            <p class="dash-hero-desc">إدارة ومتابعة جميع الطلاب المسجلين على منصة NextStep، ومراجعة تقدمهم المهني والأكاديمي والتحليلات الذكية.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action add-student-btn" onclick="openModal('modalAddStudent')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>إضافة طالب جديد</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" onclick="triggerExportModal()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير البيانات</span>
              </button>
            </div>

            <!-- بطاقة مؤشر دقة نماذج التوجيه الذكي -->
            <div class="ai-accuracy-badge-box hero-accuracy-box">
              <div class="ai-acc-icon">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">دقة نماذج التوجيه <span class="font-poppins">94.0%</span></span>
                <span class="ai-acc-sub">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                  <span>تحديث فوري</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

        <!-- 2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards) -->
        <section class="kpi-stats-grid">
          <!-- بطاقة 1: إجمالي الطلاب -->
          <div class="kpi-card-item">
            <div class="kpi-card-head">
              <span class="kpi-card-label">إجمالي الطلاب</span>
              <div class="kpi-icon-box kpi-icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2">
                        </path><circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87">
                            </path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              </div>
            </div>
            <div class="kpi-value-row">
              <span class="kpi-number-big">{{ number_format($studentTotal) }}</span>
              <span class="kpi-trend-badge kpi-trend-up">
                <span>نمو +12.5%</span>
              </span>
            </div>
            <div class="kpi-footer-note">
              <span>مقارنة بالشهر السابق</span>
            </div>
          </div>

          <!-- بطاقة 2: الطلاب النشطون -->
          <div class="kpi-card-item">
            <div class="kpi-card-head">
              <span class="kpi-card-label">الطلاب النشطون</span>
              <div class="kpi-icon-box kpi-icon-cyan">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg>
              </div>
            </div>
            <div class="kpi-value-row">
              <span class="kpi-number-big">{{ $newThisMonth }}</span>
              <span class="kpi-trend-badge kpi-trend-cyan">
                <span>+8.3% ↑</span>
              </span>
            </div>
            <div class="kpi-footer-note">
              <span>نشطون بآخر 30 يوماً</span>
            </div>
          </div>

          <!-- بطاقة 3: طلاب جدد هذا الشهر -->
          <div class="kpi-card-item">
            <div class="kpi-card-head">
              <span class="kpi-card-label">طلاب جدد هذا الشهر</span>
              <div class="kpi-icon-box kpi-icon-purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
              </div>
            </div>
            <div class="kpi-value-row">
              <span class="kpi-number-big">840</span>
              <span class="kpi-trend-badge kpi-trend-purple">
                <span>نمو +15.7%</span>
              </span>
            </div>
            <div class="kpi-footer-note">
              <span>مقارنة بالعام الماضي</span>
            </div>
          </div>

          <!-- بطاقة 4: غير النشطين -->
          <div class="kpi-card-item">
            <div class="kpi-card-head">
              <span class="kpi-card-label">غير النشطين</span>
              <div class="kpi-icon-box kpi-icon-danger">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7"></path><line x1="2" y1="2" x2="22" y2="22"></line><path d="M10 4.16a3 3 0 0 1 5 1.84v1"></path><circle cx="8" cy="10" r="3"></circle></svg>
              </div>
            </div>
            <div class="kpi-value-row">
              <span class="kpi-number-big">1,230</span>
              <span class="kpi-trend-badge kpi-trend-down">
                <span>-3.1% ↓</span>
              </span>
            </div>
            <div class="kpi-footer-note">
              <span>انخفاض في نسبة الانقطاع</span>
            </div>
          </div>
        </section>

        <!-- 3. شريط البحث والفلترة المتقدمة -->
<!-- 3. شريط البحث والفلترة المتقدمة -->

<!-- 3. شريط البحث والفلترة المتقدمة -->
      <section class="filter-search-container">
          <!-- حقل البحث الرئيسي -->
          <div class="search-input-wrapper">
            <span class="search-icon-inside">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <input type="text" class="main-search-input" id="studentSearchInput" placeholder="البحث بالاسم أو البريد الإلكتروني أو الرقم الجامعي أو رقم الهاتف...">
          </div>

          <!-- قوائم الفلترة المتعددة -->
          <div class="filters-dropdown-row">
            <div class="filter-select-group">
              <label class="filter-select-label">المرحلة الدراسية</label>
              <select class="filter-select-control" id="filterStage">
                <option value="all">الكل</option>
           <option value="university_student"
        {{ request('stage') === 'university_student' ? 'selected' : '' }}>
        جامعي
    </option>

     <option value="new_student"
        {{ request('stage') === 'new_student' ? 'selected' : '' }}>
        مدرسي
    </option>
              </select>
            </div>

           <div class="filter-select-group">
    <label class="filter-select-label">حالة الحساب</label>

    <select class="filter-select-control" id="filterStatus">
        <option value="">جميع الحالات</option>

        <option value="verified"
            {{ request('email_status') === 'verified' ? 'selected' : '' }}>
            نشط
        </option>

        <option value="unverified"
            {{ request('email_status') === 'unverified' ? 'selected' : '' }}>
            غير نشط
        </option>
    </select>
</div>

            <div class="filter-select-group">
              <label class="filter-select-label">الجامعة أو المعهد</label>
              <select class="filter-select-control" id="filterUniversity">
                <option value="all">جميع الجامعات</option>

        @foreach($universities as $university)
            <option value="{{ $university->id }}"
                {{ (string) request('university_id') === (string) $university->id ? 'selected' : '' }}>
                {{ $university->name }}
            </option>
        @endforeach

              </select>
            </div>

            <div class="filter-select-group">
              <label class="filter-select-label">التخصص الأكاديمي</label>
              <select class="filter-select-control" id="filterMajor">
                <option value="all">جميع التخصصات</option>
                 @foreach($majors as $major)
            <option value="{{ $major->id }}"
                {{ (string) request('major_id') === (string) $major->id ? 'selected' : '' }}>
                {{ $major->title }}
            </option>
        @endforeach
              </select>
            </div>

            <div class="filter-select-group">
              <label class="filter-select-label">آخر تفاعل</label>
              <select class="filter-select-control" id="filterLastActivity">
                <option value="all">كل الأوقات</option>
                <option value="today">اليوم</option>
                <option value="week">آخر 7 أيام</option>
                <option value="month">هذا الشهر</option>
              </select>
            </div>
<button type="button" class="btn-reset-filters" id="btnResetFilters">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="1 4 1 10 7 10"></polyline>
        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
    </svg>
    <span>إعادة ضبط</span>
</button>
          </div>
        </section>



        <!-- 4. شريط الإجراءات الجماعية (يظهر عند تحديد طلاب) -->
        <section class="bulk-actions-toolbar" id="bulkActionsToolbar">
          <div class="bulk-count-group">
            <span class="bulk-dot-indicator"></span>
            <span>تم تحديد <strong class="bulk-count-highlight font-poppins" id="selectedCountNum">3</strong> طلاب من أصل 12,450</span>
          </div>
          <div class="bulk-buttons-group">
            <button type="button" class="bulk-btn bulk-btn-danger" onclick="triggerBulkDelete()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
              <span>حذف</span>
            </button>
            <button type="button" class="bulk-btn" onclick="openModal('modalBulkEdit')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
              <span>تعديل المستخدمين</span>
            </button>
            <button type="button" class="bulk-btn" onclick="openModal('modalBulkMessage')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
              <span>رسائل</span>
            </button>
            <button type="button" class="bulk-btn bulk-btn-success" onclick="triggerBulkActivate()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>تفعيل</span>
            </button>
          </div>
        </section>

        <!-- 5. جدول بيانات الطلاب التفاعلي (Data Table) -->
        <section class="table-card-container">
          <div class="table-responsive-wrap">
            <table class="students-data-table">
              <thead>
                <tr>
                  <th class="col-checkbox">
                    <input type="checkbox" class="custom-checkbox" id="checkSelectAll" title="تحديد الكل">
                  </th>
                  <th>الطالب</th>
                  <th>المرحلة</th>
                  <th>الجامعة</th>
                  <th>التخصص الأكاديمي</th>
                  <th>توافق AI</th>
                  <th>حالة الحساب</th>
                  <th>إجراءات</th>
                </tr>
              </thead>
           <tbody id="studentsTableBody">
  @forelse($students as $student)
    @php
      $profile = $student->studentProfile;

      $isUniversityStudent = $profile?->student_type === 'university_student';

      $stageLabel = match ($profile?->student_type) {
          'university_student' => 'جامعي',
          'new_student' => 'مدرسي',
          default => 'غير محدد',
      };

      $stageClass = match ($profile?->student_type) {
          'university_student' => 'college',
          'new_student' => 'school',
          default => '',
      };

      /*
       * لا يوجد حاليًا status مستقل في الـController.
       * لذلك نعرض حالة التحقق/تغيير كلمة المرور فقط كحالة مؤقتة
       * إلى أن يتم ربط status الحقيقي إذا كان موجودًا في المشروع.
       */
      if ($student->must_change_password) {
          $statusLabel = 'معلق';
          $statusClass = 'suspended';
      } elseif ($student->email_verified_at) {
          $statusLabel = 'نشط';
          $statusClass = 'active';
      } else {
          $statusLabel = 'غير نشط';
          $statusClass = 'inactive';
      }

      $institutionName = $isUniversityStudent
          ? $profile?->currentUniversity?->name
          : $profile?->highSchoolBranch?->name;

      $majorName = $profile?->currentMajor?->title;

      $matchPercentage = $student->topRecommendation?->match_percentage;

      $studentInitials = collect(preg_split('/\s+/u', trim($student->name ?? '')))
          ->filter()
          ->take(2)
          ->map(fn ($part) => mb_substr($part, 0, 1))
          ->implode('');

      $studentInitials = $studentInitials !== ''
          ? $studentInitials
          : 'ط';
    @endphp

    <tr
      data-student-id="{{ $student->id }}"
      data-name="{{ $student->name }}"
      data-email="{{ $student->email }}"
      data-stage="{{ $profile?->student_type }}"
      data-stage-label="{{ $stageLabel }}"
      data-university-id="{{ $profile?->current_university_id }}"
      data-university="{{ $institutionName }}"
      data-major-id="{{ $profile?->current_major_id }}"
      data-major="{{ $majorName }}"
      data-status="{{ $statusLabel }}"
    >
      <td class="col-checkbox">
        <input
          type="checkbox"
          class="custom-checkbox student-row-check"
          value="{{ $student->id }}"
          aria-label="تحديد الطالب {{ $student->name }}"
        >
      </td>

      <td>
        <div class="student-profile-cell">
          <div class="student-avatar-box">
            {{ $studentInitials }}
          </div>

          <div class="student-name-email">
            <span class="student-full-name">
              {{ $student->name }}
            </span>

            <span class="student-email-link">
              {{ $student->email }}
            </span>
          </div>
        </div>
      </td>

      <td>
        <span class="stage-pill {{ $stageClass }}">
          {{ $stageLabel }}
        </span>
      </td>

      <td>
        <span class="univ-name-text">
          {{ $institutionName ?: '—' }}
        </span>
      </td>

      <td>
        <div class="major-cell-wrap">
          <span class="major-icon-tag">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <polyline points="16 18 22 12 16 6"></polyline>
              <polyline points="8 6 2 12 8 18"></polyline>
            </svg>
          </span>

          <span>
            {{ $majorName ?: '—' }}
          </span>
        </div>
      </td>

      <td>
        @if($matchPercentage !== null)
          @php
            $matchPercentage = (float) $matchPercentage;

            $matchBarClass = match (true) {
                $matchPercentage >= 90 => 'mint',
                $matchPercentage >= 80 => '',
                default => 'warning',
            };
          @endphp

          <div class="ai-match-progress-wrap">
            <span class="ai-match-pct-text">
              {{ rtrim(rtrim(number_format($matchPercentage, 1), '0'), '.') }}%
            </span>

            <div class="ai-match-bar-track">
              <div
                class="ai-match-bar-fill {{ $matchBarClass }}"
                style="width: {{ min(max($matchPercentage, 0), 100) }}%;"
              ></div>
            </div>
          </div>
        @else
          <span class="ai-match-pct-text">—</span>
        @endif
      </td>

      <td>
        <span class="account-status-badge {{ $statusClass }}">
          <span class="status-dot-pulse"></span>
          <span>{{ $statusLabel }}</span>
        </span>
      </td>

      <td>
        <button
          type="button"
          class="action-icon-trigger"
          title="خيارات الطالب"
          onclick="openStudentDetails(this)"
          data-student-id="{{ $student->id }}"
        >
          <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <circle cx="12" cy="12" r="1"></circle>
            <circle cx="12" cy="5" r="1"></circle>
            <circle cx="12" cy="19" r="1"></circle>
          </svg>
        </button>
      </td>
    </tr>

  @empty
    <tr>
      <td colspan="8" style="text-align:center; padding:40px 20px;">
        <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">
          <svg
            viewBox="0 0 24 24"
            width="42"
            height="42"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            style="opacity:.45;"
          >
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 21a8 8 0 0 1 16 0"></path>
          </svg>

          <strong style="color:var(--ns-navy);">
            لا يوجد طلاب لعرضهم
          </strong>

          <span style="font-size:13px; color:var(--ns-gray-600);">
            جرّب تغيير معايير البحث أو الفلترة.
          </span>
        </div>
      </td>
    </tr>
  @endforelse
</tbody>
</table>
</div>

<!-- شريط الترقيم والتنقل في أسفل الجدول -->
<div class="table-pagination-footer">

  <div class="pagination-entries-info" id="paginationEntriesInfo">
    @if($students->total() > 0)
      عرض
      {{ $students->firstItem() }}
      -
      {{ $students->lastItem() }}
      من أصل
      {{ number_format($students->total()) }}
      طالباً
    @else
      لا توجد نتائج
    @endif
  </div>

  @if($students->hasPages())
    <nav class="pagination-controls-nav" aria-label="التنقل بين صفحات الطلاب">

      {{-- السابق --}}
      @if($students->onFirstPage())
        <button
          type="button"
          class="page-nav-btn"
          id="btnPrevPage"
          disabled
        >
          السابق &gt;
        </button>
      @else
        <a
          href="{{ $students->previousPageUrl() }}"
          class="page-nav-btn"
          id="btnPrevPage"
        >
          السابق &gt;
        </a>
      @endif


      @php
        $currentPage = $students->currentPage();
        $lastPage = $students->lastPage();

        /*
         * نعرض الصفحات القريبة من الصفحة الحالية،
         * مع أول وآخر صفحة عند الحاجة.
         */
        $paginationPages = [];

        $paginationPages[] = 1;

        for ($page = max(2, $currentPage - 2); $page <= min($lastPage - 1, $currentPage + 2); $page++) {
            $paginationPages[] = $page;
        }

        if ($lastPage > 1) {
            $paginationPages[] = $lastPage;
        }

        $paginationPages = array_values(array_unique($paginationPages));
        sort($paginationPages);
      @endphp


      {{-- أرقام الصفحات --}}
      @php
        $previousRenderedPage = null;
      @endphp

      @foreach($paginationPages as $page)

        @if(
          $previousRenderedPage !== null &&
          $page > $previousRenderedPage + 1
        )
          <span class="page-nav-ellipsis">...</span>
        @endif

        @if($page === $currentPage)

          <span class="page-nav-btn active">
            {{ number_format($page) }}
          </span>

        @else

          <a
            href="{{ $students->url($page) }}"
            class="page-nav-btn"
          >
            {{ number_format($page) }}
          </a>

        @endif

        @php
          $previousRenderedPage = $page;
        @endphp

      @endforeach


      {{-- التالي --}}
      @if($students->hasMorePages())

        <a
          href="{{ $students->nextPageUrl() }}"
          class="page-nav-btn"
          id="btnNextPage"
        >
          &lt; التالي
        </a>

      @else

        <button
          type="button"
          class="page-nav-btn"
          id="btnNextPage"
          disabled
        >
          &lt; التالي
        </button>

      @endif

    </nav>
  @endif

</div>
</section>
        <!-- 6. بطاقة الذكاء الاصطناعي الاستراتيجية (NextStep AI Engine Banner) -->
        <section class="ai-strategic-banner-card">
          <div class="ai-engine-tag-row">
            <span class="ai-engine-pill">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              <span>NEXTSTEP AI STUDENT ENGINE</span>
            </span>
          </div>

          <h2 class="ai-banner-heading">توصيات توجيهية استباقية للطلاب غير النشطين</h2>
          <p class="ai-banner-description">
            أظهرت أحدث التحليلات أن إرسال اختبار توجيهي مخصص لـ <strong>1,230</strong> طالباً غير نشط يزيد من معدل عودتهم بنسبة <strong>42%</strong>. هل ترغب بإطلاق الحملة الذكية الآن؟
          </p>

          <div class="ai-banner-buttons-row">
            <button type="button" class="btn-ai-launch" onclick="triggerAiCampaign()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
              <span>إطلاق حملة إعادة التفاعل بالذكاء الاصطناعي</span>
            </button>

            <button type="button" class="btn-ai-review" onclick="openModal('modalAiCampaign')">
              <span>مراجعة القائمة المحددة</span>
              <span class="font-poppins">&larr;</span>
            </button>
          </div>
        </section>

      </main>
  </div>

  <!-- ======================================================================
       النوافذ المنبثقة التفاعلية (Modals)
       ====================================================================== -->

  <!-- نافذة 1: إضافة طالب جديد -->
  <div class="modal-backdrop-wrap" id="modalAddStudent">
    <div class="modal-content-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          </div>
          <h3 class="modal-head-title">إضافة طالب جديد للمنظومة</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalAddStudent')">&times;</button>
      </div>

      <form id="formAddStudent">
        <div class="modal-card-body">
          <div class="form-grid-2">
            <div class="form-field-group">
              <label class="form-field-label">اسم الطالب الكامل</label>
              <input type="text" class="form-field-control" id="newStudentName" placeholder="مثال: يوسف إبراهيم العلي" required>
            </div>
            <div class="form-field-group">
              <label class="form-field-label">البريد الإلكتروني الجامعي</label>
              <input type="email" class="form-field-control" id="newStudentEmail" placeholder="student@university.edu" required dir="ltr" style="text-align: right;">
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-field-group">
              <label class="form-field-label">المرحلة الدراسية</label>
              <select class="form-field-control" id="newStudentStage" required>
                <option value="جامعي">جامعي</option>
                <option value="مدرسي">مدرسي</option>
                <option value="خريج">خريج</option>
              </select>
            </div>
            <div class="form-field-group">
              <label class="form-field-label">حالة الحساب</label>
              <select class="form-field-control" id="newStudentStatus">
                <option value="نشط">نشط</option>
                <option value="معلق">معلق</option>
                <option value="غير نشط">غير نشط</option>
              </select>
            </div>
          </div>

          <div class="form-field-group">
            <label class="form-field-label">الجامعة أو المؤسسة التعليمية</label>
            <input type="text" class="form-field-control" id="newStudentUniv" placeholder="مثال: جامعة القدس المفتوحة" required>
          </div>

          <div class="form-field-group">
            <label class="form-field-label">التخصص الأكاديمي</label>
            <input type="text" class="form-field-control" id="newStudentMajor" placeholder="مثال: أمن المعلومات والشبكات" required>
          </div>
        </div>

        <div class="modal-card-foot">
          <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalAddStudent')">إلغاء</button>
          <button type="submit" class="topbar-btn topbar-btn-primary">حفظ وإضافة الطالب</button>
        </div>
      </form>
    </div>
  </div>

  <!-- نافذة 2: حملة الذكاء الاصطناعي الاستباقية -->
  <div class="modal-backdrop-wrap" id="modalAiCampaign">
    <div class="modal-content-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background:#F0FDF4; color:#059669;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          </div>
          <h3 class="modal-head-title">إطلاق حملة إعادة التفاعل الذكية</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalAiCampaign')">&times;</button>
      </div>

      <div class="modal-card-body">
        <div style="background:#F0F9FF; border:1px solid #BAE6FD; border-radius:12px; padding:14px 16px; font-size:13px; color:#0369A1; line-height:1.6;">
          🎯 <strong>الفئة المستهدفة:</strong> سيتم توجيه اختبار تفاعلي مدعوم بالذكاء الاصطناعي إلى <strong>1,230 طالباً غير نشط</strong> بهدف تنشيط شغفهم ومساعدتهم في اختيار المسار الجامعي المناسب.
        </div>

        <div style="display:flex; flex-direction:column; gap:10px;">
          <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:700;">
            <span style="color:var(--ns-navy);">معدل الاستجابة المتوقع:</span>
            <span style="color:#059669;" class="font-poppins">+42.0%</span>
          </div>
          <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:700;">
            <span style="color:var(--ns-navy);">قنوات الإرسال:</span>
            <span>البريد الإلكتروني + إشعار المنصة</span>
          </div>
        </div>

        <div class="form-field-group">
          <label class="form-field-label">نص الرسالة المخصصة</label>
          <textarea class="form-field-control" rows="3" readonly style="resize:none; background:#F8FAFC;">مرحباً بك! فريق NextStep AI أعد لك اختباراً ذكياً سريعاً ومخصصاً لك لتحديد أفضل المنح والتخصصات الصاعدة في عام 2026. انقر هنا للبدء مجاناً.</textarea>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalAiCampaign')">إلغاء</button>
        <button type="button" class="topbar-btn topbar-btn-primary" onclick="launchAiCampaignConfirmed()">تأكيد وإطلاق الحملة الآن</button>
      </div>
    </div>
  </div>

  <!-- نافذة 3: تأكيد الحذف الجماعي -->
  <div class="modal-backdrop-wrap" id="modalConfirmDelete">
    <div class="modal-content-card" style="max-width:440px;">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background:#FEF2F2; color:#DC2626;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          </div>
          <h3 class="modal-head-title">تأكيد عملية الحذف</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalConfirmDelete')">&times;</button>
      </div>

      <div class="modal-card-body">
        <p style="font-size:13.5px; color:var(--ns-gray-700); line-height:1.6; margin:0;">
          هل أنت متأكد من رغبتك في حذف الطلاب المحددين؟ سيتم إزالة كافة السجلات الأكاديمية والارتباطات الخاصة بهم ولا يمكن التراجع عن هذا الإجراء.
        </p>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalConfirmDelete')">إلغاء</button>
        <button type="button" class="bulk-btn bulk-btn-danger" style="padding:8px 18px; font-size:13px;" onclick="executeConfirmedDelete()">تأكيد الحذف</button>
      </div>
    </div>
  </div>

  <!-- نافذة 4: تصدير البيانات -->
  <div class="modal-backdrop-wrap" id="modalExportData">
    <div class="modal-content-card" style="max-width:460px;">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          </div>
          <h3 class="modal-head-title">تصدير بيانات الطلاب</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalExportData')">&times;</button>
      </div>

      <div class="modal-card-body">
        <p style="font-size:13px; color:var(--ns-gray-600); margin-bottom:8px;">اختر الصيغة المفضلة لتصدير سجلات الطلاب المحددة أو الكل:</p>
        <div style="display:flex; flex-direction:column; gap:10px;">
          <button type="button" class="bulk-btn" style="padding:12px 16px; justify-content:space-between;" onclick="executeExport('excel')">
            <span style="font-weight:700;">ملف إكسل (Excel - .xlsx)</span>
            <span class="font-poppins" style="color:var(--ns-blue); font-size:12px;">XLSX &larr;</span>
          </button>
          <button type="button" class="bulk-btn" style="padding:12px 16px; justify-content:space-between;" onclick="executeExport('csv')">
            <span style="font-weight:700;">ملف نصي مفصول بفواصل (.csv)</span>
            <span class="font-poppins" style="color:var(--ns-blue); font-size:12px;">CSV &larr;</span>
          </button>
          <button type="button" class="bulk-btn" style="padding:12px 16px; justify-content:space-between;" onclick="executeExport('pdf')">
            <span style="font-weight:700;">تقرير جاهز للطباعة (.pdf)</span>
            <span class="font-poppins" style="color:var(--ns-blue); font-size:12px;">PDF &larr;</span>
          </button>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalExportData')">إلغاء</button>
      </div>
    </div>
  </div>

  <!-- نافذة 5: عرض وتعديل تفاصيل ملف الطالب -->
  <div class="modal-backdrop-wrap" id="modalStudentDetails">
    <div class="modal-content-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background:#EFF6FF; color:#2F68FF;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          </div>
          <h3 class="modal-head-title">ملف وتفاصيل الطالب الأكاديمية</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalStudentDetails')">&times;</button>
      </div>

      <div class="modal-card-body">
        <div class="form-grid-2">
          <div class="form-field-group">
            <label class="form-field-label">اسم الطالب الكامل</label>
            <input type="text" class="form-field-control" id="detailStudentName" required>
          </div>
          <div class="form-field-group">
            <label class="form-field-label">البريد الإلكتروني</label>
            <input type="email" class="form-field-control" id="detailStudentEmail" required dir="ltr" style="text-align: right;">
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-field-group">
            <label class="form-field-label">المرحلة الدراسية</label>
            <select class="form-field-control" id="detailStudentStage">
              <option value="جامعي">جامعي</option>
              <option value="مدرسي">مدرسي</option>
              <option value="خريج">خريج</option>
            </select>
          </div>
          <div class="form-field-group">
            <label class="form-field-label">حالة الحساب</label>
            <select class="form-field-control" id="detailStudentStatus">
              <option value="نشط">نشط</option>
              <option value="معلق">معلق</option>
              <option value="غير نشط">غير نشط</option>
            </select>
          </div>
        </div>

        <div class="form-field-group">
          <label class="form-field-label">الجامعة أو المدرسة</label>
          <input type="text" class="form-field-control" id="detailStudentUniv" required>
        </div>

        <div class="form-field-group">
          <label class="form-field-label">التخصص الأكاديمي</label>
          <input type="text" class="form-field-control" id="detailStudentMajor" required>
        </div>
      </div>

      <div class="modal-card-foot" style="justify-content: space-between;">
        <button type="button" class="bulk-btn bulk-btn-danger" onclick="deleteSingleStudent()">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          <span>حذف الطالب</span>
        </button>
        <div style="display:flex; gap:10px;">
          <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalStudentDetails')">إلغاء</button>
          <button type="button" class="topbar-btn topbar-btn-primary" onclick="saveStudentDetails()">حفظ التعديلات</button>
        </div>
      </div>
    </div>
  </div>

  <!-- نافذة 6: تعديل جماعي لحالة الطلاب -->
  <div class="modal-backdrop-wrap" id="modalBulkEdit">
    <div class="modal-content-card" style="max-width:440px;">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background:#EFF6FF; color:#2F68FF;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
          </div>
          <h3 class="modal-head-title">تعديل بيانات الطلاب المحددين</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalBulkEdit')">&times;</button>
      </div>

      <div class="modal-card-body">
        <p style="font-size:13px; color:var(--ns-gray-600); margin:0 0 14px 0;">اختر الحالة الجديدة لتطبيقها على جميع الطلاب الذين تم تحديدهم:</p>
        <div class="form-field-group">
          <label class="form-field-label">تغيير حالة الحساب إلى</label>
          <select class="form-field-control" id="bulkNewStatus">
            <option value="نشط">نشط (Active)</option>
            <option value="معلق">معلق (Suspended)</option>
            <option value="غير نشط">غير نشط (Inactive)</option>
          </select>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalBulkEdit')">إلغاء</button>
        <button type="button" class="topbar-btn topbar-btn-primary" onclick="applyBulkStatusEdit()">تطبيق التعديلات</button>
      </div>
    </div>
  </div>

  <!-- نافذة 7: إرسال رسائل جماعية -->
  <div class="modal-backdrop-wrap" id="modalBulkMessage">
    <div class="modal-content-card" style="max-width:480px;">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background:#F0FDF4; color:#059669;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
          </div>
          <h3 class="modal-head-title">إرسال إشعار / رسالة للطلاب</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeModal('modalBulkMessage')">&times;</button>
      </div>

      <div class="modal-card-body">
        <div class="form-field-group">
          <label class="form-field-label">عنوان الرسالة أو الموضوع</label>
          <input type="text" class="form-field-control" placeholder="مثال: تحديث مواعيد المنح الدراسية للعام 2026">
        </div>
        <div class="form-field-group">
          <label class="form-field-label">نص الإشعار أو الرسالة</label>
          <textarea class="form-field-control" rows="4" style="resize:none;" placeholder="اكتب نص الرسالة التي ستصل للطلاب عبر البريد وإشعارات التطبيق..."></textarea>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="topbar-btn topbar-btn-outline" onclick="closeModal('modalBulkMessage')">إلغاء</button>
        <button type="button" class="topbar-btn topbar-btn-primary" onclick="closeModal('modalBulkMessage'); showToast('تم إرسال الرسالة إلى جميع الطلاب المحددين بنجاح!');">إرسال الآن</button>
      </div>
    </div>
  </div>

  <!-- Unified Admin Sidebar Component -->
  <script src="../../js/admin-sidebar.js"></script>
  <!-- Interactive JavaScript Engine -->
  <script src="../../js/admin-StudentManagement.js"></script>
</body>
</html>
