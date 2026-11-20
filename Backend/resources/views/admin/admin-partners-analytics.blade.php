<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

  <title>مراكز التدريب والشركاء — بوابة الإدارة الذكية | NextStep AI</title>



  <!-- Google Fonts: Cairo & Poppins (وفق وثيقة الهوية البصرية الرسمية) -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">



  <!-- Favicon -->

  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">



  <!-- Master External Stylesheets -->

  <link rel="stylesheet" href="../../css/header.css">

  <link rel="stylesheet" href="../../css/header-dashboard-account.css">



  <!-- Master Admin Layout & Stylesheet -->

  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">

  <link rel="stylesheet" href="../../css/admin-sidebar.css">



  <style>

    /* تحسينات إضافية متناسقة مع كروت وصفوف الشركاء */

    .partner-brand-logo {

      width: 42px;

      height: 42px;

      border-radius: 10px;

      display: flex;

      align-items: center;

      justify-content: center;

      font-weight: 800;

      font-size: 17px;

      font-family: 'Poppins', sans-serif;

      flex-shrink: 0;

    }

    .partner-brand-a { background: #EEF4FF; color: #2166FF; border: 1px solid #DBEAFE; }

    .partner-brand-n { background: #E6FAFF; color: #0099B8; border: 1px solid #BAF3FF; }

    .partner-brand-t { background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; }

    .partner-brand-f { background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0; }

    .partner-brand-d { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }



    .programs-badge {

      display: inline-flex;

      align-items: center;

      justify-content: center;

      min-width: 30px;

      height: 26px;

      padding: 0 8px;

      border-radius: 6px;

      font-size: 12px;

      font-weight: 700;

      font-family: 'Poppins', sans-serif;

    }

    .programs-free { background: #ECFDF5; color: #059669; border: 1px solid #D1FAE5; }

    .programs-paid { background: #EEF4FF; color: #2166FF; border: 1px solid #DBEAFE; }

    .programs-total { background: #F1F5F9; color: #0F172A; border: 1px solid #E2E8F0; }



    /* Modal Styling */

    .admin-modal-overlay {

      position: fixed;

      inset: 0;

      background: rgba(15, 36, 74, 0.5);

      backdrop-filter: blur(4px);

      -webkit-backdrop-filter: blur(4px);

      z-index: 2000;

      display: flex;

      align-items: center;

      justify-content: center;

      padding: 16px;

      opacity: 0;

      visibility: hidden;

      transition: all 0.25s ease;

    }

    .admin-modal-overlay.active {

      opacity: 1;

      visibility: visible;

    }

    .admin-modal-card {

      background: #FFFFFF;

      width: 100%;

      max-width: 600px;

      border-radius: 18px;

      box-shadow: 0 25px 60px rgba(15, 36, 74, 0.25);

      border: 1px solid #E5E9F2;

      overflow: hidden;

      transform: scale(0.95);

      transition: transform 0.25s ease;

    }

    .admin-modal-overlay.active .admin-modal-card {

      transform: scale(1);

    }

    .admin-modal-header {

      padding: 20px 24px;

      background: #FAFCFF;

      border-bottom: 1px solid #E5E9F2;

      display: flex;

      align-items: center;

      justify-content: space-between;

    }

    .admin-modal-title {

      font-size: 17px;

      font-weight: 800;

      color: #0F244A;

      margin: 0;

    }

    .admin-modal-close {

      width: 32px;

      height: 32px;

      border-radius: 8px;

      background: #F1F5F9;

      border: none;

      color: #64748B;

      cursor: pointer;

      display: flex;

      align-items: center;

      justify-content: center;

      transition: all 0.2s ease;

    }

    .admin-modal-close:hover {

      background: #FEE2E2;

      color: #DC2626;

    }

    .admin-modal-body {

      padding: 24px;

      display: grid;

      grid-template-columns: repeat(2, 1fr);

      gap: 16px;

    }

    .admin-modal-footer {

      padding: 16px 24px;

      background: #FAFCFF;

      border-top: 1px solid #E5E9F2;

      display: flex;

      align-items: center;

      justify-content: flex-end;

      gap: 12px;

    }

    .form-group-full {

      grid-column: 1 / -1;

    }

    .modal-form-label {

      display: block;

      font-size: 13px;

      font-weight: 700;

      color: #334155;

      margin-bottom: 6px;

    }

    .modal-form-control {

      width: 100%;

      height: 42px;

      border-radius: 10px;

      border: 1.5px solid #CBD5E1;

      padding: 0 14px;

      font-size: 13.5px;

      font-family: 'Cairo', sans-serif;

      color: #0F172A;

      background: #FFFFFF;

      transition: border-color 0.2s, box-shadow 0.2s;

    }

    .modal-form-control:focus {

      outline: none;

      border-color: #2F68FF;

      box-shadow: 0 0 0 3px rgba(47, 104, 255, 0.12);

    }

  </style>

</head>

<body data-page="centers">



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

        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">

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



              <a href="../student/student-settings.html" class="dd-item">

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



  <!-- Mobile Overlay Backdrop -->

  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>



  <!-- Main Layout Architecture -->

  <div class="layout admin-app-layout" id="mainAdminLayout">



    <!-- Unified Admin Sidebar Panel -->

    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="centers"></aside>



    <!-- Main Content Area -->

    <main class="main admin-content-body" id="adminMainContent">



      <!-- ======================================================================

           البانر الترحيبي الملكي الموسع لإدارة وتحليلات الشركاء (Royal Navy Hero)

           ====================================================================== -->

      <section class="dash-hero page-title-banner">

        <div class="dash-hero-top">

          <div class="dash-hero-info">

            <div class="dash-badge">

              <span class="dash-badge-dot"></span>

              <span>Partners & Training Centers Analytics • تحليلات الشركاء ومراكز التدريب</span>

            </div>

            <div class="hero-title-flex">

              <h1 class="dash-hero-title">مراكز التدريب والشركاء</h1>

              <span class="hero-academic-year">

                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>

                <span>2026/2027</span>

              </span>

              <span class="hero-total-pill">

                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>

                <span class="badge-count">24 شريك ومؤسسة</span>

              </span>

            </div>

            <p class="dash-hero-desc">إدارة الشركات والمراكز التدريبية والمؤسسات المتعاونة مع NextStep ومتابعة مؤشرات الأداء والفرص الأكاديمية والمهنية المقدمة.</p>

          </div>



          <div class="dash-hero-actions page-banner-actions-group">

            <div class="page-quick-actions">

              <button type="button" class="btn-primary-action" onclick="openModal()">

                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>

                <span>إضافة شريك جديد</span>

              </button>



              <button type="button" class="btn-outline-action" onclick="alert('جارٍ تصدير تقرير أداء الشركاء ومراكز التدريب بصيغة Excel')">

                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>

                <span>تصدير البيانات</span>

              </button>

            </div>



            <!-- بطاقة مؤشر دقة الشراكات -->

            <div class="ai-accuracy-badge-box hero-accuracy-box">

              <div class="ai-acc-icon">

                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>

              </div>

              <div class="ai-acc-info">

                <span class="ai-acc-title">معدل رضا التدريب <span class="font-poppins">96.8%</span></span>

                <span class="ai-acc-sub">

                  <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>

                  <span>شركاء معتمدون</span>

                </span>

              </div>

            </div>

          </div>

        </div>

      </section>



      <!-- ========================================================

           2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards)

           ======================================================== -->

      <section class="kpi-stats-grid">

        <!-- KPI 1 -->

        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">إجمالي الشركاء</span>

            <div class="kpi-icon-box kpi-icon-blue">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">24</span>

            <span class="kpi-trend-badge kpi-trend-up">

              <span>نمو +8.5%</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>جميع المؤسسات المسجلة بالمنصة</span>

          </div>

        </div>



        <!-- KPI 2 -->

        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">الشركاء النشطون</span>

            <div class="kpi-icon-box kpi-icon-mint">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">20</span>

            <span class="kpi-trend-badge kpi-trend-cyan">

              <span>فعال 83.3%</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>حسابات نشطة تقدم دورات حالياً</span>

          </div>

        </div>



        <!-- KPI 3 -->

        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">الكورسات المجانية</span>

            <div class="kpi-icon-box kpi-icon-cyan">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">48</span>

            <span class="kpi-trend-badge kpi-trend-up">

              <span>+12 هذا الفصل</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>متاحة لجميع الطلاب مجاناً</span>

          </div>

        </div>



        <!-- KPI 4 -->

        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">البرامج المدفوعة</span>

            <div class="kpi-icon-box kpi-icon-purple">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">34</span>

            <span class="kpi-trend-badge kpi-trend-purple">

              <span>شراكات مميزة</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>دورات تخصصية وشهادات مهنية</span>

          </div>

        </div>

      </section>



      <!-- ========================================================

           3. شريط البحث والفلترة المتقدمة (Filter & Search)

           ======================================================== -->

      <section class="filter-search-container">

        <!-- حقل البحث الرئيسي -->

        <div class="search-input-wrapper">

          <span class="search-icon-inside">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>

          </span>

          <input type="text" class="main-search-input" id="partnerSearchInput" placeholder="البحث باسم المؤسسة، نوع الشريك، أو المدينة...">

        </div>



        <!-- قوائم الفلترة المتعددة -->

        <div class="filters-dropdown-row">

          <div class="filter-select-group">

            <label class="filter-select-label">نوع المؤسسة</label>

            <select class="filter-select-control" id="filterPartnerType">

              <option value="all">جميع أنواع المؤسسات</option>

              <option value="consulting">شركة هندسة وتخطيط</option>

              <option value="training">مركز تدريب معتمد</option>

              <option value="tech">مؤسسة تعليمية تقنية</option>

              <option value="career">مؤسسة تطوير مهني</option>

            </select>

          </div>



          <div class="filter-select-group">

            <label class="filter-select-label">حالة الحساب</label>

            <select class="filter-select-control" id="filterPartnerStatus">

              <option value="all">جميع الحالات</option>

              <option value="active">نشط</option>

              <option value="suspended">موقوف</option>

            </select>

          </div>



          <div class="filter-select-group">

            <label class="filter-select-label">تصنيف البرامج</label>

            <select class="filter-select-control" id="filterPrograms">

              <option value="all">جميع البرامج</option>

              <option value="free">كورسات مجانية</option>

              <option value="paid">كورسات مدفوعة</option>

              <option value="events">فعاليات حضورية</option>

            </select>

          </div>



          <button type="button" class="btn-reset-filters" id="btnResetPartnerFilters" onclick="resetFilters()">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>

            <span>إعادة ضبط</span>

          </button>

        </div>

      </section>



      <!-- ========================================================

           4. جدول بيانات الشركاء (Partners Data Table)

           ======================================================== -->

      <section class="table-card-container">

        <div class="table-card-header">

          <div class="table-header-title-box">

            <h3 class="table-main-title">قائمة الشركاء والمراكز المعتمدة</h3>

            <span class="table-count-tag">24 شريك ومؤسسة</span>

          </div>

          <div style="font-size: 13px; color: #64748B;">

            تحديث فوري للمعلومات والنشاط

          </div>

        </div>



        <div class="table-responsive-wrap">

          <table class="students-data-table admin-data-table">

            <thead>

              <tr>

                <th>المؤسسة</th>

                <th>نوع المؤسسة</th>

                <th style="text-align: center;">كورسات مجانية</th>

                <th style="text-align: center;">كورسات مدفوعة</th>

                <th style="text-align: center;">فعاليات مجانية</th>

                <th style="text-align: center;">فعاليات مدفوعة</th>

                <th style="text-align: center;">إجمالي البرامج</th>

                <th style="text-align: center;">حالة الحساب</th>

                <th style="text-align: center;">الإجراءات</th>

              </tr>

            </thead>

            <tbody>

              <!-- ROW 1: Auiva -->

              <tr>

                <td>

                  <div style="display: flex; align-items: center; gap: 12px;">

                    <div class="partner-brand-logo partner-brand-a">A</div>

                    <div>

                      <div style="font-weight: 700; color: #0F172A; font-size: 14px;">Auiva</div>

                      <div style="font-size: 12px; color: #64748B;">شركة هندسة وتخطيط معماري</div>

                    </div>

                  </div>

                </td>

                <td style="font-weight: 600; color: #334155;">شركة استشارية وهندسية</td>

                <td style="text-align: center;"><span class="programs-badge programs-free">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">1</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-free">4</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-total">9 برامج</span></td>

                <td style="text-align: center;">

                  <span class="status-pill status-active">

                    <span class="status-bullet"></span>

                    <span>نشط</span>

                  </span>

                </td>

                <td style="text-align: center;">

                  <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                    <button type="button" class="action-btn" title="تعديل بيانات الحساب" onclick="openModal()">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>

                    </button>

                    <button type="button" class="action-btn" title="سجل النشاط" onclick="alert('سجل نشاط مؤسسة Auiva متاح')">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>

                    </button>

                  </div>

                </td>

              </tr>



              <!-- ROW 2: Nawres Edu -->

              <tr>

                <td>

                  <div style="display: flex; align-items: center; gap: 12px;">

                    <div class="partner-brand-logo partner-brand-n">N</div>

                    <div>

                      <div style="font-weight: 700; color: #0F172A; font-size: 14px;">Nawres Edu</div>

                      <div style="font-size: 12px; color: #64748B;">مركز تدريب وتعليم وتطوير</div>

                    </div>

                  </div>

                </td>

                <td style="font-weight: 600; color: #334155;">مركز تدريب معتمد</td>

                <td style="text-align: center;"><span class="programs-badge programs-free">5</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">3</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-free">3</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-total">13 برنامج</span></td>

                <td style="text-align: center;">

                  <span class="status-pill status-active">

                    <span class="status-bullet"></span>

                    <span>نشط</span>

                  </span>

                </td>

                <td style="text-align: center;">

                  <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                    <button type="button" class="action-btn" title="تعديل بيانات الحساب" onclick="openModal()">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>

                    </button>

                    <button type="button" class="action-btn" title="سجل النشاط" onclick="alert('سجل نشاط مؤسسة Nawres Edu متاح')">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>

                    </button>

                  </div>

                </td>

              </tr>



              <!-- ROW 3: Tech Academy -->

              <tr>

                <td>

                  <div style="display: flex; align-items: center; gap: 12px;">

                    <div class="partner-brand-logo partner-brand-t">T</div>

                    <div>

                      <div style="font-weight: 700; color: #0F172A; font-size: 14px;">Tech Academy</div>

                      <div style="font-size: 12px; color: #64748B;">أكاديمية تدريب تقني وبرمجي</div>

                    </div>

                  </div>

                </td>

                <td style="font-weight: 600; color: #334155;">أكاديمية تقنية</td>

                <td style="text-align: center;"><span class="programs-badge programs-free">4</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-free">6</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">3</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-total">15 برنامج</span></td>

                <td style="text-align: center;">

                  <span class="status-pill status-active">

                    <span class="status-bullet"></span>

                    <span>نشط</span>

                  </span>

                </td>

                <td style="text-align: center;">

                  <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                    <button type="button" class="action-btn" title="تعديل بيانات الحساب" onclick="openModal()">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>

                    </button>

                    <button type="button" class="action-btn" title="سجل النشاط" onclick="alert('سجل نشاط مؤسسة Tech Academy متاح')">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>

                    </button>

                  </div>

                </td>

              </tr>



              <!-- ROW 4: Future Skills -->

              <tr>

                <td>

                  <div style="display: flex; align-items: center; gap: 12px;">

                    <div class="partner-brand-logo partner-brand-f">F</div>

                    <div>

                      <div style="font-weight: 700; color: #0F172A; font-size: 14px;">Future Skills</div>

                      <div style="font-size: 12px; color: #64748B;">مؤسسة تطوير مهارات المستقبل</div>

                    </div>

                  </div>

                </td>

                <td style="font-weight: 600; color: #334155;">مؤسسة تنمية مهارات</td>

                <td style="text-align: center;"><span class="programs-badge programs-free">3</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">1</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-free">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">1</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-total">7 برامج</span></td>

                <td style="text-align: center;">

                  <span class="status-pill status-inactive">

                    <span class="status-bullet"></span>

                    <span>موقوف</span>

                  </span>

                </td>

                <td style="text-align: center;">

                  <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                    <button type="button" class="action-btn" title="تعديل بيانات الحساب" onclick="openModal()">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>

                    </button>

                    <button type="button" class="action-btn" title="إعادة تنشيط الحساب" onclick="alert('تم تفعيل حساب المؤسسة')">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>

                    </button>

                  </div>

                </td>

              </tr>



              <!-- ROW 5: Digital Minds -->

              <tr>

                <td>

                  <div style="display: flex; align-items: center; gap: 12px;">

                    <div class="partner-brand-logo partner-brand-d">D</div>

                    <div>

                      <div style="font-weight: 700; color: #0F172A; font-size: 14px;">Digital Minds</div>

                      <div style="font-size: 12px; color: #64748B;">مؤسسة تعليم رقمي وبرمجة</div>

                    </div>

                  </div>

                </td>

                <td style="font-weight: 600; color: #334155;">مؤسسة تعليم رقمي</td>

                <td style="text-align: center;"><span class="programs-badge programs-free">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">2</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-free">3</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-paid">1</span></td>

                <td style="text-align: center;"><span class="programs-badge programs-total">8 برامج</span></td>

                <td style="text-align: center;">

                  <span class="status-pill status-active">

                    <span class="status-bullet"></span>

                    <span>نشط</span>

                  </span>

                </td>

                <td style="text-align: center;">

                  <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                    <button type="button" class="action-btn" title="تعديل بيانات الحساب" onclick="openModal()">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>

                    </button>

                    <button type="button" class="action-btn" title="سجل النشاط" onclick="alert('سجل نشاط مؤسسة Digital Minds متاح')">

                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>

                    </button>

                  </div>

                </td>

              </tr>

            </tbody>

          </table>

        </div>



        <!-- Table Footer / Pagination -->

        <div class="table-pagination-footer pagination-container">

          <div class="pagination-entries-info pagination-info">

            <span>عرض <strong>5</strong> من أصل <strong>24</strong> مؤسسة شريكة</span>

          </div>

          <div class="pagination-controls-nav pagination-controls">

            <button type="button" class="page-nav-btn pagination-btn disabled" disabled>السابق</button>

            <button type="button" class="page-nav-btn pagination-btn active">1</button>

            <button type="button" class="page-nav-btn pagination-btn">2</button>

            <button type="button" class="page-nav-btn pagination-btn">3</button>

            <button type="button" class="page-nav-btn pagination-btn">التالي</button>

          </div>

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



  <!-- ========================================================

       MODAL: إضافة / تعديل شريك جديد

       ======================================================== -->

  <div class="admin-modal-overlay" id="addPartnerModal">

    <div class="admin-modal-card">

      <div class="admin-modal-header">

        <div style="display: flex; align-items: center; gap: 10px;">

          <div style="width: 36px; height: 36px; border-radius: 10px; background: #EEF4FF; color: #2F68FF; display: flex; align-items: center; justify-content: center;">

            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>

          </div>

          <div>

            <h3 class="admin-modal-title">إضافة شريك أو مركز تدريب جديد</h3>

            <p style="font-size: 12px; color: #64748B; margin: 0;">تسجيل بيانات الشريك للاعتماد وإتاحة نشر البرامج</p>

          </div>

        </div>

        <button type="button" class="admin-modal-close" onclick="closeModal()">

          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>

        </button>

      </div>



      <form id="partnerForm" onsubmit="handlePartnerSubmit(event)">

        <div class="admin-modal-body">

          <div class="form-group-full">

            <label class="modal-form-label">اسم المؤسسة أو المركز التدريبي *</label>

            <input type="text" class="modal-form-control" required placeholder="مثال: أكاديمية المستقبل للتقنية">

          </div>



          <div>

            <label class="modal-form-label">نوع المؤسسة *</label>

            <select class="modal-form-control" required>

              <option value="training">مركز تدريب معتمد</option>

              <option value="consulting">شركة هندسة واستشارات</option>

              <option value="tech">مؤسسة تعليمية تقنية</option>

              <option value="career">مؤسسة تنمية مهارات</option>

            </select>

          </div>



          <div>

            <label class="modal-form-label">حالة الحساب</label>

            <select class="modal-form-control">

              <option value="active">نشط ومعتمد</option>

              <option value="pending">قيد التدقيق الأكاديمي</option>

              <option value="suspended">موقوف مؤقتاً</option>

            </select>

          </div>



          <div>

            <label class="modal-form-label">البريد الإلكتروني الرسمي *</label>

            <input type="email" class="modal-form-control" required placeholder="contact@domain.com">

          </div>



          <div>

            <label class="modal-form-label">رقم الهاتف / التواصل</label>

            <input type="text" class="modal-form-control" placeholder="+970 59 000 0000">

          </div>



          <div class="form-group-full">

            <label class="modal-form-label">الموقع الإلكتروني أو رابط الاعتماد</label>

            <input type="url" class="modal-form-control" placeholder="https://example.com">

          </div>

        </div>



        <div class="admin-modal-footer">

          <button type="button" class="btn-outline-action" onclick="closeModal()" style="color: #475569; border-color: #CBD5E1;">إلغاء</button>

          <button type="submit" class="btn-primary-action">حفظ واعتماد الشريك</button>

        </div>

      </form>

    </div>

  </div>



  <script>

    function openModal() {

      const modal = document.getElementById('addPartnerModal');

      if (modal) modal.classList.add('active');

    }



    function closeModal() {

      const modal = document.getElementById('addPartnerModal');

      if (modal) modal.classList.remove('active');

    }



    function handlePartnerSubmit(e) {

      e.preventDefault();

      closeModal();

      alert('✓ تم حفظ واعتماد الشريك الجديد بنجاح في النظام');

    }



    function resetFilters() {

      const search = document.getElementById('partnerSearchInput');

      const f1 = document.getElementById('filterPartnerType');

      const f2 = document.getElementById('filterPartnerStatus');

      const f3 = document.getElementById('filterPrograms');

      if (search) search.value = '';

      if (f1) f1.value = 'all';

      if (f2) f2.value = 'all';

      if (f3) f3.value = 'all';

    }



    // إغلاق المودال عند النقر خارج الكرت

    document.addEventListener('click', function(e) {

      const modal = document.getElementById('addPartnerModal');

      if (e.target === modal) {

        closeModal();

      }

    });

  </script>



  <!-- Unified Admin Sidebar Controller -->

  <script src="../../js/admin-sidebar.js"></script>

</body>

</html>

