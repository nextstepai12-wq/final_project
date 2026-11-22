<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>نظرة عامة على لوحة المشرف — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

  <!-- External CSS Stylesheets: الهيدر الموحد وقائمة الحساب كما في صفحات الطالب -->
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">

  <!-- Dashboard CSS -->
<link rel="stylesheet" href="{{ asset('css/admin/admin-dashboard.css') }}">
  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">
</head>
<body>

  <!-- ======================================================================
       1. الهيدر الشفاف الموحد (Site Header) — مطابق لصفحة الطالب 100%
       ====================================================================== -->
  <header class="site-header ready" dir="ltr">
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>

    <div class="nav-inner">
      <!-- اليسار: الشعار الرسمي للمنصة مطابق لصفحات الطالب 100% -->
      <a href="{{ route('admin.admin-dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">
          NextStep<span>AI</span>
        </div>
      </a>

      <!-- اليمين: أدوات الإجراءات وقائمة الحساب في اليمين بتنسيق الطالب -->
      <div class="nav-actions">
        <!-- زر التحديث السريع -->
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button">
          <svg id="topbarRefreshIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات الدائري المطابق لزر إشعارات الطالب -->
<a href="{{ route('admin.admin-notifications') }}" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات الرقابية" aria-label="الإشعارات">          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                  <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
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
        <!-- زر فتح القائمة للشاشات الصغيرة والمتنقلة -->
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

  <!-- خلفية التعتيم للشاشات الصغيرة -->
  <div class="mobile-sidebar-backdrop" id="mobileSidebarBackdrop"></div>

  <!-- ======================================================================
       2. هيكل الصفحة الرئيسي (Dashboard Layout) — توسيع 100% مرن
       ====================================================================== -->
  <div class="layout dashboard-layout-wrap" id="mainDashboardLayout">

    <!-- ======================================================================
         الشريط الجانبي الأيمن (Floating Right Sidebar) — ممتلئ بالكامل
         ====================================================================== -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="overview">
      <!-- يتم حقن عناصر القائمة الجانبية التفاعلية تلقائياً عبر سكريبت admin-sidebar.js -->
    </aside>

    <!-- مساحة المحتوى الرئيسية (على اليسار في RTL) -->
    <main class="main dashboard-content-panel" id="dashboardMainContent">

      <!-- البانر الترحيبي الملكي (Hero Banner) المعتمد في الهوية البصرية الرسمية -->
      <section class="dash-hero">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>نظام الإشراف والتحليلات المباشرة • Real-time Admin Suite</span>
            </div>
            <h1 class="dash-hero-title">نظرة عامة على لوحة المشرف</h1>
            <p class="dash-hero-desc">متابعة شاملة لمسارات الطلاب، تفاعل المساعد الذكي، ومؤشرات القبول للعام الأكاديمي الحالي.</p>
          </div>

          <div class="dash-hero-actions">
            <!-- فلتر الفترة الزمنية مع القائمة المنسدلة التفاعلية الطافية بالكامل -->
            <div class="date-filter-dropdown-wrap" id="dateFilterDropdownWrap">
              <button class="btn-pill-filter hero-date-pill" id="dateFilterDropdownBtn" type="button" onclick="toggleDateFilterDropdown(event)" aria-haspopup="true" aria-expanded="false" title="تغيير الفترة الزمنية للوحة">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span id="dateFilterText">{{ $periodLabel }}</span>
                <svg class="filter-chevron-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                  <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
              </button>

              <!-- القائمة المنسدلة للخيارات كقائمة (Dropdown Menu) -->
              <div class="date-filter-dropdown-menu" id="dateFilterDropdownMenu" role="menu">
                <div class="date-filter-menu-head">الفترة الزمنية للتحليلات</div>
                <ul class="date-filter-options-list">
                  <li class="date-filter-option" data-value="today" role="menuitem">
                    <span class="option-name">اليوم (مباشر)</span>
                    <span class="badge-live">Live</span>
                  </li>
                  <li class="date-filter-option" data-value="7days" role="menuitem">
                    <span class="option-name">آخر 7 أيام</span>
                  </li>
                  <li class="date-filter-option" data-value="30days" role="menuitem">
                    <span class="option-name">آخر 30 يومًا</span>
                  </li>
                  <li class="date-filter-option active" data-value="90days" role="menuitem">
                    <span class="option-name">آخر 90 يومًا</span>
                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  </li>
                  <li class="date-filter-option" data-value="academic_year" role="menuitem">
                    <span class="option-name">هذا العام الأكاديمي 2025/2026</span>
                  </li>
                  <li class="date-filter-option" data-value="custom" role="menuitem">
                    <span class="option-name">تخصيص نطاق تاريخي...</span>
                  </li>
                </ul>
              </div>
            </div>

            <!-- زر توليد تقرير شامل بتدرج الهوية البصرية اللامع -->
            <button class="btn-pill-generate hero-report-btn" id="btnGenerateReport" type="button" onclick="openReportModal()" title="توليد تقرير تحليلي شامل">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
              <span>توليد تقرير شامل</span>
            </button>
          </div>
        </div>
      </section>

      <!-- ======================= 1. صف بطاقات الـ KPI الستة ======================= -->
      <section class="kpi-cards-grid">
        <!-- 1. إجمالي المستخدمين -->
        <div class="kpi-box">
          <div class="kpi-box-top">
            <span class="kpi-box-title">إجمالي الطلاب</span>
            <div class="kpi-box-icon blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
          </div>
          <span class="kpi-box-val">{{ number_format($totalStudents) }}</span>
          <div class="kpi-box-trend">
            <span>جميع حسابات الطلاب</span>
          </div>
        </div>

        <!-- 2. المستخدمون النشطون -->
        <div class="kpi-box">
          <div class="kpi-box-top">
            <span class="kpi-box-title">إجمالي المستخدمين</span>
            <div class="kpi-box-icon cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <polyline points="17 11 19 13 23 9"></polyline>
              </svg>
            </div>
          </div>
          <span class="kpi-box-val">{{ number_format($totalUsers) }}</span>
          <div class="kpi-box-trend">
            <span>جميع أدوار المستخدمين</span>
          </div>
        </div>

        <!-- 3. المستخدمون الجدد -->
        <div class="kpi-box">
          <div class="kpi-box-top">
            <span class="kpi-box-title">الطلاب الجدد</span>
            <div class="kpi-box-icon mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <line x1="20" y1="8" x2="20" y2="14"></line>
                <line x1="23" y1="11" x2="17" y2="11"></line>
              </svg>
            </div>
          </div>
          <span class="kpi-box-val">{{ number_format($newStudents) }}</span>
          <div class="kpi-box-trend">
            <span>{{ $newStudentsTrend === null ? '—' : (($newStudentsTrend > 0 ? '+' : '') . number_format($newStudentsTrend, 1) . '%') }}</span>
            <span class="trend-note">مقارنة بالفترة السابقة</span>
          </div>
        </div>

        <!-- 4. التقييمات المكتملة -->
        <div class="kpi-box">
          <div class="kpi-box-top">
            <span class="kpi-box-title">التقييمات المكتملة</span>
            <div class="kpi-box-icon green">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M9 11l3 3L22 4"></path>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
              </svg>
            </div>
          </div>
          <span class="kpi-box-val">{{ number_format($completedAssessments) }}</span>
          <div class="kpi-box-trend">
            <span>{{ $completedAssessmentsTrend === null ? '—' : (($completedAssessmentsTrend > 0 ? '+' : '') . number_format($completedAssessmentsTrend, 1) . '%') }}</span>
            <span class="trend-note">مقارنة بالفترة السابقة</span>
          </div>
        </div>

        <!-- 5. الفرص النشطة -->
        <div class="kpi-box">
          <div class="kpi-box-top">
            <span class="kpi-box-title">المنح النشطة</span>
            <div class="kpi-box-icon amber">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
              </svg>
            </div>
          </div>
          <span class="kpi-box-val">{{ number_format($activeScholarships) }}</span>
          <div class="kpi-box-trend">
            <span>حسب حالة التفعيل المخزنة</span>
          </div>
        </div>

        <!-- 6. الجامعات المسجلة -->
        <div class="kpi-box">
          <div class="kpi-box-top">
            <span class="kpi-box-title">الجامعات</span>
            <div class="kpi-box-icon purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
              </svg>
            </div>
          </div>
          <span class="kpi-box-val">{{ number_format($universityCount) }}</span>
          <div class="kpi-box-trend"><span>{{ number_format($majorCount) }} تخصصًا مسجلًا</span></div>
        </div>
      </section>

      <!-- ======================= 2. شبكة الرسوم 1: نمو المستخدمين ورحلة الطالب ======================= -->
      <section class="dashboard-grid-halves">
        <!-- كارت نمو المستخدمين (على اليمين في RTL) -->
        <div class="panel-card">
          <div class="panel-card-head">
            <div class="panel-card-titles">
              <h2 class="panel-main-title">
                <span class="title-bar"></span>
                <span>نمو المستخدمين</span>
              </h2>
              <span class="panel-subtitle">تسجيلات الطلاب والتقييمات المكتملة خلال {{ $periodLabel }}.</span>
            </div>
            <div class="chart-legends">
              <div class="legend-tag legend-active">
                <span class="legend-dot blue"></span>
                <span>الطلاب الجدد</span>
              </div>
              <div class="legend-tag legend-new">
                <span class="legend-dot cyan"></span>
                <span>التقييمات المكتملة</span>
              </div>
            </div>
          </div>

          <div class="growth-svg-wrap">
            <!-- بالون الذروة لليوم 25 -->
            <div class="growth-peak-badge">
              <span class="peak-dot"></span>
              <span>{{ $periodLabel }}</span>
            </div>

            <svg class="growth-svg" viewBox="0 0 540 180" preserveAspectRatio="none">
              <defs>
                <linearGradient id="activeAreaGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#2F68FF" stop-opacity="0.32"/>
                  <stop offset="60%" stop-color="#2F68FF" stop-opacity="0.08"/>
                  <stop offset="100%" stop-color="#2F68FF" stop-opacity="0.0"/>
                </linearGradient>
                <linearGradient id="newAreaGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#35D0FF" stop-opacity="0.28"/>
                  <stop offset="100%" stop-color="#35D0FF" stop-opacity="0.0"/>
                </linearGradient>
              </defs>

              <!-- خطوط خفيفة -->
              <line x1="0" y1="35" x2="540" y2="35" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4,4"/>
              <line x1="0" y1="80" x2="540" y2="80" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4,4"/>
              <line x1="0" y1="125" x2="540" y2="125" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4,4"/>

              <!-- مساحة وتدرج المستخدمين النشطين -->
              <path d="{{ $growth['students_area'] }}" fill="url(#activeAreaGrad)"/>
              <path d="{{ $growth['students_line'] }}" fill="none" stroke="#2F68FF" stroke-width="3" stroke-linecap="round"/>

              <!-- مساحة وتدرج المستخدمين الجدد -->
              <path d="{{ $growth['assessments_area'] }}" fill="url(#newAreaGrad)"/>
              <path d="{{ $growth['assessments_line'] }}" fill="none" stroke="#35D0FF" stroke-width="2.5" stroke-linecap="round"/>

              <!-- دائرة نقطة الذروة عند X=135, Y=35 -->
            </svg>

            <!-- تسميات المحور الأفقي -->
            <div class="chart-x-axis">
              <span>{{ $growth['first_label'] }}</span>
              <span>{{ $growth['middle_label'] }}</span>
              <span class="x-axis-peak-label">{{ $growth['last_label'] }}</span>
            </div>
          </div>
        </div>

        <!-- كارت رحلة الطالب (على اليسار في RTL) -->
        <div class="panel-card">
          <div class="panel-card-head">
            <div class="panel-card-titles">
              <h2 class="panel-main-title">
                <span class="title-bar"></span>
                <span>رحلة الطالب</span>
              </h2>
              <span class="panel-subtitle">نسبة انتقال الطلاب بين مراحل المنصة.</span>
            </div>
            <div class="funnel-filter-wrap" id="funnelFilterWrap">
              <button class="topbar-icon-btn" id="btnFunnelFilter" style="width: 28px; height: 28px;" title="فلترة مراحل رحلة الطالب" type="button" aria-haspopup="true" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
              </button>
              <div class="funnel-filter-menu" id="funnelFilterMenu" role="menu">
                <div class="funnel-filter-head">تصفية حسب الشريحة</div>
                <button type="button" class="funnel-filter-opt active" data-cohort="all">جميع المسجلين (كلي)</button>
                <button type="button" class="funnel-filter-opt" data-cohort="uni">الطلبة الجامعيين</button>
                <button type="button" class="funnel-filter-opt" data-cohort="school">طلبة الثانوية العامة</button>
                <button type="button" class="funnel-filter-opt" data-cohort="scholarship">المتقدمين للمنح</button>
              </div>
            </div>
          </div>

          <div class="funnel-steps-container">
            @foreach($funnelStages as $index => $stage)
              <div class="funnel-row">
                <div class="funnel-header-line">
                  <span class="funnel-stage-name">{{ $stage['label'] }}</span>
                  <span class="funnel-val-num {{ $index === 3 ? 'val-amber' : '' }}">{{ number_format($stage['count']) }} · {{ $stage['percentage'] === null ? 'غير متاح' : $stage['percentage'] . '%' }}</span>
                </div>
                <div class="funnel-bar-rail">
                  <div class="funnel-bar-fill {{ $index === 3 ? 'amber' : '' }}" style="width: {{ $stage['width'] }}%;"></div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="panel-footer-row">
            <span class="conversion-pill">إكمال التقييم: <strong>{{ $funnelStages[3]['percentage'] === null ? 'غير متاح' : $funnelStages[3]['percentage'] . '%' }}</strong></span>
            <button type="button" class="panel-footer-link" id="btnAnalyzeFunnel" onclick="openFunnelModal()" title="عرض التحليل التفصيلي لمراحل رحلة الطالب">
              <span>تحليل المراحل</span>
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
          </div>
        </div>
      </section>

      <!-- ======================= 3. شبكة الرسوم 2: الأكثر اهتماماً ونشاط الطلاب ======================= -->
      <section class="dashboard-grid-halves">
        <!-- كارت الأكثر اهتماماً (على اليمين في RTL) -->
        <div class="panel-card">
          <div class="panel-card-head">
            <div class="panel-card-titles">
              <h2 class="panel-main-title">
                <span class="title-bar"></span>
                <span>الأكثر اهتماماً</span>
              </h2>
              <span class="panel-subtitle">المسارات الأكثر بحثاً وزيارة من الطلاب.</span>
            </div>
            <!-- تبويبات التخصصات والجامعات والفرص -->
            <div class="tab-pills-row" id="popularTabPills">
              <button class="tab-pill-btn active" data-tab="majors">التخصصات</button>
              <button class="tab-pill-btn" data-tab="universities">الجامعات</button>
              <button class="tab-pill-btn" data-tab="opportunities">الفرص</button>
            </div>
          </div>

          <div class="popular-ranks-wrap" id="popularRanksContainer">
            @forelse($popularTabs['majors'] as $index => $item)
              <div class="rank-row-card">
                <div class="rank-right-flex">
                  <span class="rank-badge-box b{{ $index + 1 }}">{{ $index + 1 }}</span>
                  <div class="rank-names-col">
                    <span class="rank-major-title">{{ $item['title'] }}</span>
                    <span class="rank-faculty-tag">{{ $item['tag'] }}</span>
                  </div>
                </div>
                <div class="rank-left-stats"><span class="rank-view-num">{{ number_format($item['count']) }}</span></div>
              </div>
            @empty
              <p>لا توجد نتائج توصية ضمن الفترة المحددة.</p>
            @endforelse
          </div>
        </div>

        <!-- كارت نشاط الطلاب (على اليسار في RTL) -->
        <div class="panel-card">
          <div class="panel-card-head">
            <div class="panel-card-titles">
              <h2 class="panel-main-title">
                <span class="title-bar"></span>
                <span>نشاط الطلاب</span>
              </h2>
              <span class="panel-subtitle">توزيع استخدام الميزات الرئيسية في المنصة.</span>
            </div>
            <button class="topbar-icon-btn" id="btnRefreshActivity" style="width: 28px; height: 28px;" title="تحديث توزيع نشاط الطلاب" type="button">
              <svg id="refreshActivityIcon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
            </button>
          </div>

          <div class="funnel-steps-container">
            @forelse($activityItems as $index => $item)
              <div class="activity-item-col">
                <div class="activity-text-row">
                  <div class="activity-color-label">
                    <span class="activity-bullet {{ ['b-blue', 'b-cyan', 'b-mint'][$index] }}"></span>
                    <span>{{ $item['label'] }}</span>
                  </div>
                  <span class="activity-percentage">{{ number_format($item['count']) }}</span>
                </div>
                <div class="activity-track-rail">
                  <div class="activity-fill-bar {{ ['bar-blue', 'bar-cyan', 'bar-mint'][$index] }}" style="width: {{ $item['width'] }}%;"></div>
                </div>
              </div>
            @empty
              <p>لا توجد أحداث أكاديمية مسجلة خلال الفترة المحددة.</p>
            @endforelse
          </div>

          <div class="panel-footer-row">
            <span class="activity-footer-badge">النطاق: <strong>{{ $periodLabel }}</strong></span>
            <span class="activity-footer-total">الأحداث الأكاديمية المسجلة: <strong>{{ number_format($activityTotal) }}</strong></span>
          </div>
        </div>
      </section>

      <!-- ======================= 4. شبكة الرسوم 3: أداء الفرص والمنح ومؤشر الإرشاد الذكي ======================= -->
      <section class="dashboard-grid-halves">
        <!-- أداء الفرص والمنح -->
        <div class="panel-card">
          <div class="panel-card-head">
            <div class="panel-card-titles">
              <h2 class="panel-main-title">
                <span class="title-bar"></span>
                <span>أداء الفرص والمنح</span>
              </h2>
              <span class="panel-subtitle">المنح النشطة وبرامج التدريب المخزنة؛ لا يوجد سجل طلبات/قبول متاح.</span>
            </div>
            <a href="{{ route('admin.admin-scholarships') }}" class="panel-footer-link">إدارة الفرص</a>
          </div>

          <div class="opp-dual-grid">
            <div class="opp-inner-box">
              <div class="opp-box-header">
                <span class="opp-box-label">المنح الدراسية النشطة</span>
                <span class="opp-box-count">{{ number_format($activeScholarships) }}</span>
              </div>
              @forelse($activeScholarshipItems as $scholarship)
                <div class="opp-stats-flex">
                  <div class="opp-stat-col">
                    <span class="opp-sub-label">{{ $scholarship->title }}</span>
                    <span class="opp-sub-num">{{ $scholarship->university_name ?? 'غير محددة' }}</span>
                  </div>
                  <div class="opp-stat-col">
                    <span class="opp-sub-label">نسبة الخصم المخزنة</span>
                    <span class="opp-sub-num">{{ number_format((float) $scholarship->discount_percentage, 1) }}%</span>
                  </div>
                </div>
              @empty
                <p>لا توجد منح نشطة حاليًا.</p>
              @endforelse
            </div>

            <div class="opp-inner-box">
              <div class="opp-box-header">
                <span class="opp-box-label">برامج التدريب المخزنة</span>
                <span class="opp-box-count">{{ number_format($trainingCourseCount) }}</span>
              </div>
              <p>لا تتوفر حالة تفعيل أو بيانات تقديم وقبول في سجل برامج التدريب الحالي.</p>
            </div>
          </div>
        </div>

        <!-- مؤشر الإرشاد الذكي AI Accuracy -->
        <div class="panel-card">
          <div class="panel-card-head">
            <div class="panel-card-titles">
              <h2 class="panel-main-title">
                <span class="title-bar"></span>
                <span>مؤشر الإرشاد الذكي (NextStep AI)</span>
              </h2>
              <span class="panel-subtitle">متوسط match_percentage في نتائج التوصية المحفوظة خلال {{ $periodLabel }}.</span>
            </div>
            <span class="badge-ai-live">{{ number_format($periodRecommendationCount) }} نتيجة مخزنة</span>
          </div>

          <div class="ai-metrics-grid">
            @if($averageMatch !== null)
              <div class="ai-radial-col">
                <div class="ai-big-dial">
                  <svg viewBox="0 0 36 36" width="116" height="116" class="ai-dial-svg">
                    <path stroke="#E2E8F0" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                    <path stroke="#2F68FF" stroke-width="3" stroke-linecap="round" fill="none" stroke-dasharray="{{ min(100, max(0, $averageMatch)) }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                  </svg>
                  <div class="ai-dial-content">
                    <span class="dial-percent">{{ number_format($averageMatch, 1) }}%</span>
                    <span class="dial-tag">متوسط التوافق المخزن</span>
                  </div>
                </div>
              </div>
              <p>هذه قيمة متوسط match_percentage في {{ number_format($periodRecommendationCount) }} نتيجة توصية، وليست قياسًا لدقة النموذج.</p>
            @else
              <p>لا توجد نتائج توصية في الفترة المحددة لاحتساب متوسط التوافق.</p>
            @endif
          </div>
        </div>
      </section>

      <!-- ======================= 5. جدول أحدث الطلاب المسجلين ======================= -->
      <section class="panel-card table-panel-card">
        <div class="panel-card-head">
          <div class="panel-card-titles">
            <h2 class="panel-main-title">
              <span class="title-bar"></span>
              <span>أحدث الطلاب المسجلين</span>
            </h2>
            <span class="panel-subtitle">متابعة سريعة لأحدث الطلبة المنضمين وتوافقهم الأكاديمي.</span>
          </div>
          <a href="{{ route('admin.admin-student-management') }}" class="panel-footer-link" id="btnViewAllStudents" title="الانتقال إلى سجل وإدارة الطلاب الكامل">
            <span>عرض سجل الطلاب الكامل</span>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </a>
        </div>

        <div class="table-responsive-wrapper">
          <table class="recent-students-table">
            <thead>
              <tr>
                <th>اسم الطالب</th>
                <th>الجامعة الحالية</th>
                <th>التخصص الحالي</th>
                <th>حالة البريد</th>
                <th>تاريخ التسجيل</th>
              </tr>
            </thead>
            <tbody>
              @forelse($latestStudents as $student)
                <tr>
                  <td>
                    <div class="student-user-flex">
                      <span class="table-avatar bg-blue">{{ mb_substr($student->name, 0, 2) }}</span>
                      <div>
                        <span class="student-name">{{ $student->name }}</span>
                        <span class="student-email">{{ $student->email }}</span>
                      </div>
                    </div>
                  </td>
                  <td>{{ $student->university_name ?? 'غير مسجل' }}</td>
                  <td><strong>{{ $student->major_title ?? 'غير مسجل' }}</strong></td>
                  <td><span class="status-badge-live {{ $student->email_verified_at ? 'active' : 'pending' }}">{{ $student->email_verified_at ? 'مؤكد' : 'غير مؤكد' }}</span></td>
                  <td>{{ \Carbon\Carbon::parse($student->created_at)->format('Y-m-d H:i') }}</td>
                </tr>
              @empty
                <tr><td colspan="5">لا يوجد طلاب مسجلون.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <!-- ======================= 6. البانر الترويجي للذكاء التوجيهي ======================= -->
      <section class="ai-strategic-banner-card">
        <div class="ai-banner-content-side">
          <div class="ai-banner-badge">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path></svg>
            <span>محرك التوجيه الذكي المتقدم • AI Academic Engine v2.4</span>
          </div>
          <h3 class="ai-banner-headline">طلاب مسجلون: {{ number_format($totalStudents) }}</h3>
          <p class="ai-banner-description">
            @if($averageMatch !== null)
              متوسط التوافق في {{ number_format($periodRecommendationCount) }} نتيجة توصية خلال {{ $periodLabel }} هو {{ number_format($averageMatch, 1) }}%.
            @else
              لا توجد نتائج توصية مخزنة خلال {{ $periodLabel }} لعرض متوسط التوافق.
            @endif
          </p>
        </div>
        <div class="ai-banner-buttons-row">
          <button type="button" class="btn-ai-launch" id="btnAiLaunchModel" onclick="openAiTrainingModal()" title="عرض توفر بيانات تدريب الذكاء الاصطناعي">
            <svg id="aiLaunchIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
            <span id="aiLaunchText">حالة بيانات AI</span>
          </button>
          <a href="{{ route('admin.admin-ai-assistant') }}" class="btn-ai-review">
            <span>تفاعل مع المساعد الذكي</span>
          </a>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. نافذة توليد التقرير الشامل (Modal Report Generator)
       ====================================================================== -->
  <div class="modal-backdrop-wrap" id="modalGenerateReport" role="dialog" aria-modal="true" aria-labelledby="modalReportTitle">
    <div class="modal-content-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
          </div>
          <h3 class="modal-head-title" id="modalReportTitle">توليد تقرير تحليلي شامل</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeReportModal()" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-card-body">
        <p class="modal-instruction-text">
          اختر المعايير والنطاق الزمني لتصدير بيانات المنصة والإحصائيات الخاصة بالطلاب والجامعات والمنح.
        </p>

        <div class="form-field-group">
          <label class="form-field-label">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#2F68FF" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span>الفترة الزمنية للتقرير</span>
          </label>
          <select class="form-control-select" id="reportPeriodSelect">
            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>اليوم</option>
            <option value="7days" {{ $period === '7days' ? 'selected' : '' }}>آخر 7 أيام</option>
            <option value="30days" {{ $period === '30days' ? 'selected' : '' }}>آخر 30 يومًا</option>
            <option value="90days" {{ $period === '90days' ? 'selected' : '' }}>آخر 90 يومًا</option>
            <option value="academic_year" {{ $period === 'academic_year' ? 'selected' : '' }}>آخر 365 يومًا</option>
          </select>
        </div>

        <div class="form-field-group">
          <label class="form-field-label">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#2F68FF" stroke-width="2.2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
            <span>صيغة التصدير المطلوبة</span>
          </label>
          <div class="format-cards-grid">
            <div class="format-card active" id="formatCardPdf">
              <div class="format-card-radio">
                <input type="radio" name="reportFormat" value="pdf" checked>
              </div>
              <div class="format-card-badge format-badge-pdf">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
              </div>
              <div class="format-card-info">
                <div class="format-card-title">مستند رسمي (PDF)</div>
                <div class="format-card-desc">تقرير منسق ومجهز للطباعة والمشاركة الرسمية</div>
              </div>
            </div>
            <div class="format-card" id="formatCardExcel">
              <div class="format-card-radio">
                <input type="radio" name="reportFormat" value="excel">
              </div>
              <div class="format-card-badge format-badge-excel">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="17"></line><line x1="16" y1="13" x2="8" y2="17"></line></svg>
              </div>
              <div class="format-card-info">
                <div class="format-card-title">جدول بيانات (Excel / CSV)</div>
                <div class="format-card-desc">بيانات خام قابلة للتحليل الإحصائي الإضافي</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-cancel" onclick="closeReportModal()">إلغاء</button>
        <button type="button" class="btn-confirm-action" id="btnExecuteGenerateReport">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          <span id="btnExecuteReportText">بدء توليد وتحميل التقرير</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ======================================================================
       نافذة تحليل مراحل رحلة الطالب (Modal Funnel Analytics)
       ====================================================================== -->
  <div class="modal-backdrop-wrap" id="modalFunnelAnalysis" role="dialog" aria-modal="true" aria-labelledby="modalFunnelTitle">
    <div class="modal-content-card" style="max-width: 650px;">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background: #EEF4FF; color: #2F68FF;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
          </div>
          <h3 class="modal-head-title" id="modalFunnelTitle">التحليل التفصيلي لمراحل رحلة الطالب</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeFunnelModal()" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-card-body">
        <div class="funnel-summary-kpis" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 18px;">
          @foreach([$funnelStages[0], $funnelStages[1], $funnelStages[3]] as $stage)
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px; text-align: center;">
              <span style="font-size: 11.5px; color: #64748B; font-weight: 600; display: block;">{{ $stage['label'] }}</span>
              <strong style="font-size: 20px; color: #173873;">{{ number_format($stage['count']) }}</strong>
            </div>
          @endforeach
        </div>

        <div style="margin-bottom: 16px;">
          <span style="font-size: 13px; font-weight: 700; color: #173873; display: block; margin-bottom: 8px;">تفاصيل نسب الإكمال والانتقال بين المراحل</span>
          <div style="border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: right;">
              <thead>
                <tr style="background: #F1F5F9; color: #475569;">
                  <th style="padding: 10px 12px;">المرحلة الأكاديمية</th>
                  <th style="padding: 10px 12px;">العدد التقديري</th>
                  <th style="padding: 10px 12px;">نسبة التحويل</th>
                  <th style="padding: 10px 12px;">الفرق عن المرحلة السابقة</th>
                </tr>
              </thead>
              <tbody>
                @foreach($funnelStages as $index => $stage)
                  <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 8px 12px; font-weight: 700;">{{ $stage['label'] }}</td>
                    <td style="padding: 8px 12px;">{{ number_format($stage['count']) }}</td>
                    <td style="padding: 8px 12px; font-weight: 700;">{{ $stage['percentage'] === null ? 'غير متاح' : $stage['percentage'] . '%' }}</td>
                    <td style="padding: 8px 12px;">{{ $index === 0 ? '—' : number_format($funnelStages[$index - 1]['count'] - $stage['count']) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 10px; padding: 12px 14px; font-size: 12.5px; color: #1E40AF; line-height: 1.6;">
          <strong style="display: block; margin-bottom: 4px; color: #173873;">توصية الذكاء الاصطناعي NextStep AI:</strong>
          لا تتوفر بيانات أحداث الزيارة أو طلبات المنح أو توصيات AI التشغيلية في الجداول الحالية؛ الأعداد أعلاه مقتصرة على التسجيلات والملفات والإجابات ونتائج التوصية المخزنة.
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-cancel" onclick="closeFunnelModal()">إغلاق</button>
        <button type="button" class="btn-confirm-action" onclick="exportFunnelAnalyticsReport()">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          <span>تصدير تحليل الرحلة (HTML)</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ======================================================================
       نافذة محاكاة تحديث التوصيات ومطابقة الذكاء الاصطناعي (AI Training Modal)
       ====================================================================== -->
  <div class="modal-backdrop-wrap" id="modalAiTraining" role="dialog" aria-modal="true" aria-labelledby="modalAiTrainingTitle">
    <div class="modal-content-card" style="max-width: 580px;">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge" style="background: #E0F2FE; color: #0284C7;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path>
            </svg>
          </div>
          <h3 class="modal-head-title" id="modalAiTrainingTitle">بيانات الذكاء الاصطناعي المتاحة</h3>
        </div>
        <button type="button" class="modal-close-button" onclick="closeAiTrainingModal()" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-card-body" style="padding: 20px;">
        @if($averageMatch !== null)
          <p>متوسط match_percentage المسجل هو {{ number_format($averageMatch, 1) }}% من {{ number_format($periodRecommendationCount) }} نتيجة توصية خلال {{ $periodLabel }}.</p>
        @else
          <p>لا توجد نتائج توصية في الفترة المحددة.</p>
        @endif
        <p>لا يوجد في المخطط الحالي سجلّ لأداء النموذج أو عمليات التدريب أو رضا المستخدمين؛ لذلك لا تُعرض لها نسب.</p>
      </div>

      <div class="modal-card-foot" style="justify-content: flex-end;">
        <button type="button" class="btn-cancel" id="btnCancelAiTraining" onclick="closeAiTrainingModal()">إغلاق</button>
      </div>
    </div>
  </div>

  <!-- ======================================================================
       4. السكريبتات التفاعلية (Interactive JavaScript)
       ====================================================================== -->
  <form id="adminLogoutForm" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>
  <script>
    window.AdminDashboardRoutes = {
      overview: @json(route('admin.admin-dashboard')),
      students: @json(route('admin.admin-student-management')),
      universities: @json(route('admin.admin-universities-management')),
      questions: @json(route('admin.admin-question-management')),
      scholarships: @json(route('admin.admin-scholarships')),
      jobs: @json(route('admin.admin-jobs')),
      centers: @json(route('admin.admin-centers')),
      aiAssistant: @json(route('admin.admin-ai-assistant')),
      settings: @json(route('admin.admin-settings-general'))
    };
    window.AdminDashboardData = {
      popularTabs: @json($popularTabs)
    };
  </script>
  <script src="{{ asset('js/admin-sidebar.js') }}"></script>
  <script type="module" src="{{ asset('js/admin-dashboard.js') }}"></script>
</body>
</html>
