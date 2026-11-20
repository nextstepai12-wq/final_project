<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

  <title>إدارة المنح الدراسية — بوابة الإدارة الذكية | NextStep AI</title>



  <!-- Google Fonts: Cairo & Poppins (وفق وثيقة الهوية البصرية الرسمية) -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">



  <!-- Favicon -->

  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">



  <!-- Master External Stylesheets -->

  <link rel="stylesheet" href="../../css/header.css">

  <link rel="stylesheet" href="../../css/header-dashboard-account.css">



  <!-- Master Admin Layout & Stylesheets -->

  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">

  <link rel="stylesheet" href="../../css/admin-sidebar.css">



  <style>

    /* أنماط بطاقات إدخال المنح المتوافقة مع الهوية الرسمية */

    .scholarship-form-card {

      background: #FFFFFF;

      border: 1px solid #E5E9F2;

      border-radius: 16px;

      padding: 24px;

      box-shadow: 0 4px 18px rgba(23, 55, 107, 0.05);

      margin-bottom: 24px;

      transition: box-shadow 0.25s ease;

    }

    .scholarship-form-card:hover {

      box-shadow: 0 8px 25px rgba(23, 55, 107, 0.08);

    }

    .card-step-header {

      display: flex;

      align-items: center;

      justify-content: space-between;

      padding-bottom: 16px;

      margin-bottom: 20px;

      border-bottom: 1px solid #F1F5F9;

    }

    .step-badge {

      width: 34px;

      height: 34px;

      border-radius: 10px;

      background: #EEF4FF;

      color: #2F68FF;

      display: flex;

      align-items: center;

      justify-content: center;

      font-weight: 800;

      font-size: 15px;

      font-family: 'Poppins', sans-serif;

      flex-shrink: 0;

    }

    .step-title-box h3 {

      font-size: 16px;

      font-weight: 800;

      color: #0F244A;

      margin: 0 0 2px 0;

    }

    .step-title-box p {

      font-size: 12.5px;

      color: #64748B;

      margin: 0;

    }

    .form-grid-2 {

      display: grid;

      grid-template-columns: repeat(2, 1fr);

      gap: 18px;

    }

    .form-grid-full {

      grid-column: 1 / -1;

    }

    @media (max-width: 768px) {

      .form-grid-2 {

        grid-template-columns: 1fr;

      }

    }

    .admin-form-label {

      display: block;

      font-size: 13px;

      font-weight: 700;

      color: #1E293B;

      margin-bottom: 6px;

    }

    .admin-form-input,

    .admin-form-select,

    .admin-form-textarea {

      width: 100%;

      height: 42px;

      padding: 0 14px;

      border-radius: 10px;

      border: 1.5px solid #CBD5E1;

      background: #FFFFFF;

      color: #0F172A;

      font-size: 13.5px;

      font-family: 'Cairo', sans-serif;

      box-sizing: border-box;

      transition: all 0.2s ease;

    }

    .admin-form-textarea {

      height: auto;

      padding: 12px 14px;

      resize: vertical;

      line-height: 1.6;

    }

    .admin-form-input:focus,

    .admin-form-select:focus,

    .admin-form-textarea:focus {

      outline: none;

      border-color: #2F68FF;

      box-shadow: 0 0 0 3px rgba(47, 104, 255, 0.12);

    }

    .tags-container {

      display: flex;

      flex-wrap: wrap;

      gap: 8px;

      padding: 8px 12px;

      background: #F8FAFC;

      border: 1.5px solid #CBD5E1;

      border-radius: 10px;

      min-height: 44px;

      align-items: center;

    }

    .tag-item {

      display: inline-flex;

      align-items: center;

      gap: 6px;

      padding: 4px 10px;

      border-radius: 6px;

      font-size: 12px;

      font-weight: 600;

      background: #EEF4FF;

      color: #2F68FF;

      border: 1px solid #DBEAFE;

    }

    .tag-close {

      cursor: pointer;

      color: #2F68FF;

      font-weight: bold;

    }

    .tag-close:hover {

      color: #DC2626;

    }

    .radio-card-grid {

      display: grid;

      grid-template-columns: repeat(3, 1fr);

      gap: 10px;

    }

    @media (max-width: 640px) {

      .radio-card-grid {

        grid-template-columns: 1fr;

      }

    }

    .radio-card-option {

      border: 1.5px solid #CBD5E1;

      border-radius: 10px;

      padding: 10px 14px;

      display: flex;

      align-items: center;

      gap: 8px;

      cursor: pointer;

      background: #FFFFFF;

      transition: all 0.2s;

    }

    .radio-card-option:hover {

      border-color: #2F68FF;

      background: #F8FAFC;

    }

    .radio-card-option.selected {

      border-color: #2F68FF;

      background: #EFF6FF;

      color: #2F68FF;

      font-weight: 700;

    }



    /* Modal */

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

      max-width: 520px;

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

  </style>

</head>

<body data-page="scholarships">



  <!-- ======================================================================

       1. الهيدر الموحد (Site Header) — مطابق لصفحات لوحة الإدارة 100%

       ====================================================================== -->

  <header class="site-header ready" dir="ltr">

    <span class="header-orb orb-one"></span>

    <span class="header-orb orb-two"></span>

    <span class="header-orb orb-three"></span>



    <div class="nav-inner">

      <a href="admin-dashboard.html" class="brand-mark">

        <span class="brand-logo-box">

          <img src="../../assets/logo.png" alt="NextStep AI" class="brand-logo">

        </span>

        <div class="brand-text">

          NextStep<span>AI</span>

        </div>

      </a>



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



        <!-- كبسولة حساب المشرف -->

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



  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>



  <!-- Layout Container -->

  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- Unified Admin Sidebar Panel -->

    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="scholarships"></aside>



    <!-- Main Content Area -->

    <main class="main admin-content-body" id="adminMainContent">



      <!-- ======================================================================

           البانر الترحيبي الملكي الموسع لإدارة المنح الدراسية (Royal Navy Hero)

           ====================================================================== -->

      <section class="dash-hero page-title-banner">

        <div class="dash-hero-top">

          <div class="dash-hero-info">

            <div class="dash-badge">

              <span class="dash-badge-dot"></span>

              <span>Scholarships Management & Portals • إدارة وتوثيق المنح الدراسية</span>

            </div>

            <div class="hero-title-flex">

              <h1 class="dash-hero-title">إدارة المنح الدراسية</h1>

              <span class="hero-academic-year">

                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>

                <span>2026/2027</span>

              </span>

              <span class="hero-total-pill">

                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>

                <span class="badge-count">156 منحة موثقة</span>

              </span>

            </div>

            <p class="dash-hero-desc">إضافة وتحديث المنح الدراسية والبرامج التمويلية الدولية والمحلية لتوفير فرص تعليمية دقيقة تتوافق مع قدرات وتخصصات الطلاب ومساراتهم الذكية.</p>

          </div>



          <div class="dash-hero-actions page-banner-actions-group">

            <div class="page-quick-actions">

              <button type="button" class="btn-outline-action" onclick="document.getElementById('scholarshipForm').reset(); alert('تم بدء مسودة منحة جديدة');">

                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>

                <span>مسودة جديدة</span>

              </button>



              <button type="button" class="btn-primary-action" onclick="openPublishModal()">

                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>

                <span>حفظ ونشر المنحة</span>

              </button>

            </div>



            <!-- بطاقة مطابقة الذكاء الاصطناعي -->

            <div class="ai-accuracy-badge-box hero-accuracy-box">

              <div class="ai-acc-icon">

                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>

              </div>

              <div class="ai-acc-info">

                <span class="ai-acc-title">مطابقة الذكاء الاصطناعي <span class="font-poppins">مفعلة</span></span>

                <span class="ai-acc-sub">

                  <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>

                  <span>توصية فورية للطلاب</span>

                </span>

              </div>

            </div>

          </div>

        </div>

      </section>



      <!-- ========================================================

           2. المؤشرات الإحصائية الأربعة (4 KPI Cards)

           ======================================================== -->

      <section class="kpi-stats-grid">

        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">إجمالي المنح المسجلة</span>

            <div class="kpi-icon-box kpi-icon-blue">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">156</span>

            <span class="kpi-trend-badge kpi-trend-up">

              <span>نمو +14.2%</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>جميع المنح والبرامج المسجلة</span>

          </div>

        </div>



        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">منح ممولة بالكامل</span>

            <div class="kpi-icon-box kpi-icon-mint">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">98</span>

            <span class="kpi-trend-badge kpi-trend-cyan">

              <span>تغطية 62.8%</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>تشمل الرسوم والسكن ومخصص شهري</span>

          </div>

        </div>



        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">طلبات التقديم النشطة</span>

            <div class="kpi-icon-box kpi-icon-cyan">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">3,420</span>

            <span class="kpi-trend-badge kpi-trend-up">

              <span>+18.5% إقبال</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>طلبات مقدمة خلال هذا الفصل</span>

          </div>

        </div>



        <div class="kpi-card-item">

          <div class="kpi-card-head">

            <span class="kpi-card-label">معدل القبول والمطابقة</span>

            <div class="kpi-icon-box kpi-icon-purple">

              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>

            </div>

          </div>

          <div class="kpi-value-row">

            <span class="kpi-number-big">87.5%</span>

            <span class="kpi-trend-badge kpi-trend-purple">

              <span>توجيه عالي الدقة</span>

            </span>

          </div>

          <div class="kpi-footer-note">

            <span>مطابقة متوافقة مع متطلبات المنحة</span>

          </div>

        </div>

      </section>



      <!-- ========================================================

           3. نموذج إدخال وتوثيق المنحة الشامل

           ======================================================== -->

      <form id="scholarshipForm" onsubmit="event.preventDefault(); openPublishModal();">



        <!-- 1. المعلومات الأساسية -->

        <div class="scholarship-form-card">

          <div class="card-step-header">

            <div style="display: flex; align-items: center; gap: 12px;">

              <span class="step-badge">1</span>

              <div class="step-title-box">

                <h3>المعلومات الأساسية للمنحة</h3>

                <p>اسم المنحة، الجهة الراعية، ونبذة تعريفية شاملة</p>

              </div>

            </div>

            <span style="font-size: 12px; color: #2F68FF; background: #EEF4FF; padding: 4px 10px; border-radius: 6px; font-weight: 700;">حقول إلزامية *</span>

          </div>



          <div class="form-grid-2">

            <div class="form-grid-full">

              <label class="admin-form-label">اسم المنحة الأكاديمية *</label>

              <input type="text" class="admin-form-input" required value="منحة التميز الأكاديمي للذكاء الاصطناعي والتقنيات المتقدمة 2026">

            </div>



            <div>

              <label class="admin-form-label">الجهة المانحة أو الراعية *</label>

              <input type="text" class="admin-form-input" required value="الهيئة الوطنية للبحث العلمي والشراكات التقنية">

            </div>



            <div>

              <label class="admin-form-label">نوع المنحة (المستوى التعليمي) *</label>

              <select class="admin-form-select" required>

                <option value="bachelor">بكالوريوس (Bachelor's Degree)</option>

                <option value="master" selected>ماجستير (Master's Degree)</option>

                <option value="phd">دكتوراه (PhD)</option>

                <option value="fellowship">زمالة بحثية وتدريب متقدم</option>

              </select>

            </div>



            <div>

              <label class="admin-form-label">نوع التغطية والتمويل *</label>

              <select class="admin-form-select" required>

                <option value="full" selected>ممولة بالكامل (Full Scholarship)</option>

                <option value="partial">ممولة جزئياً (Partial Coverage)</option>

                <option value="tuition">إعفاء من الرسوم الدراسية فقط</option>

                <option value="stipend">مخصص مالي شهري فقط</option>

              </select>

            </div>



            <div>

              <label class="admin-form-label">المدينة أو مقر الدراسة *</label>

              <input type="text" class="admin-form-input" required value="الرياض - الحرم الجامعي الرئيسي والافتراضي">

            </div>



            <div class="form-grid-full">

              <label class="admin-form-label">وصف مختصر يظهر في بطاقات المنح وقوائم التوصيات الذكية *</label>

              <input type="text" class="admin-form-input" required value="برنامج نخبوي متكامل لدعم الباحثين والطلاب المتميزين في مجالات الذكاء الاصطناعي والحوسبة الكمية للعام 2026.">

            </div>



            <div class="form-grid-full">

              <label class="admin-form-label">الوصف الكامل والتفصيلي للمنحة والشروط الخاصة *</label>

              <textarea class="admin-form-textarea" rows="4" required>تهدف منحة التميز الأكاديمي للذكاء الاصطناعي لعام 2026 إلى استقطاب الكفاءات والمواهب الواعدة محلياً وإقليمياً، وتوفير بيئة تعليمية وبحثية استثنائية تشمل تغطية كاملة للمصاريف الأكاديمية، والاندماج في مختبرات بحثية متطورة بمرافقة نخبة من أساتذة وخبراء التكنولوجيا العالمية.</textarea>

            </div>

          </div>

        </div>



        <!-- 2. التخصصات والأهلية -->

        <div class="scholarship-form-card">

          <div class="card-step-header">

            <div style="display: flex; align-items: center; gap: 12px;">

              <span class="step-badge">2</span>

              <div class="step-title-box">

                <h3>الفئة والتخصصات المستهدفة</h3>

                <p>تحديد البرامج الأكاديمية المؤهلة لاستقبال توصيات الذكاء الاصطناعي</p>

              </div>

            </div>

          </div>



          <div class="form-grid-2">

            <div class="form-grid-full">

              <label class="admin-form-label">التخصصات الأكاديمية المحددة (Tags)</label>

              <div class="tags-container">

                <span class="tag-item"><span>علوم الحاسوب</span> <span class="tag-close">✕</span></span>

                <span class="tag-item"><span>الذكاء الاصطناعي وتعلم الآلة</span> <span class="tag-close">✕</span></span>

                <span class="tag-item"><span>هندسة البرمجيات</span> <span class="tag-close">✕</span></span>

                <span class="tag-item"><span>الأمن السيبراني</span> <span class="tag-close">✕</span></span>

                <input type="text" placeholder="+ اكتب تخصصاً ثم اضغط Enter..." style="border: none; background: transparent; outline: none; font-size: 12.5px; font-family: 'Cairo', sans-serif; flex: 1; min-width: 150px;">

              </div>

            </div>



            <div>

              <label class="admin-form-label">الحد الأدنى للمعدل التراكمي (GPA)</label>

              <input type="text" class="admin-form-input" value="3.20 من 4.00 (أو 80% فأعلى)">

            </div>



            <div>

              <label class="admin-form-label">متطلبات اللغة الإنجليزية</label>

              <input type="text" class="admin-form-input" value="IELTS 6.5 أو TOEFL iBT 85 أو ما يعادلها">

            </div>



            <div class="form-grid-full">

              <label class="admin-form-label">نمط الحضور والدراسة</label>

              <div class="radio-card-grid">

                <label class="radio-card-option selected">

                  <input type="radio" name="study_type" checked style="accent-color: #2F68FF;">

                  <span>حضوري بالكامل</span>

                </label>

                <label class="radio-card-option">

                  <input type="radio" name="study_type" style="accent-color: #2F68FF;">

                  <span>هجين (مدمج)</span>

                </label>

                <label class="radio-card-option">

                  <input type="radio" name="study_type" style="accent-color: #2F68FF;">

                  <span>عن بُعد (أونلاين)</span>

                </label>

              </div>

            </div>

          </div>

        </div>



        <!-- 3. المواعيد والتقديم -->

        <div class="scholarship-form-card">

          <div class="card-step-header">

            <div style="display: flex; align-items: center; gap: 12px;">

              <span class="step-badge">3</span>

              <div class="step-title-box">

                <h3>المواعيد وروابط التقديم الرسمية</h3>

                <p>الجدول الزمني لفتح وإغلاق التقديم ورابط البوابة</p>

              </div>

            </div>

          </div>



          <div class="form-grid-2">

            <div>

              <label class="admin-form-label">تاريخ فتح باب التقديم *</label>

              <input type="date" class="admin-form-input" value="2026-11-01" required>

            </div>



            <div>

              <label class="admin-form-label">الموعد النهائي للتقديم (Deadline) *</label>

              <input type="date" class="admin-form-input" value="2027-02-15" required>

            </div>



            <div class="form-grid-full">

              <label class="admin-form-label">رابط التقديم الرسمي الخارجي أو بوابة القبول *</label>

              <input type="url" class="admin-form-input" required value="https://scholarships.gov.sa/programs/ai-excellence-2026">

            </div>



            <div>

              <label class="admin-form-label">حالة المنحة في النظام</label>

              <select class="admin-form-select">

                <option value="active" selected>نشطة ومفتوحة للتقديم</option>

                <option value="upcoming">قادمة قريباً</option>

                <option value="closed">مغلقة مؤقتاً</option>

              </select>

            </div>



            <div>

              <label class="admin-form-label">محرك الذكاء الاصطناعي</label>

              <select class="admin-form-select">

                <option value="match_all" selected>توصية فورية للطلاب المؤهلين</option>

                <option value="featured">تثبيت كمنحة موصى بها في الرئيسية</option>

                <option value="standard">إدراج في دليل المنح فقط</option>

              </select>

            </div>

          </div>



          <div style="margin-top: 24px; display: flex; align-items: center; justify-content: flex-end; gap: 12px; border-top: 1px solid #F1F5F9; padding-top: 16px;">

            <button type="button" class="btn-outline-action" onclick="document.getElementById('scholarshipForm').reset();" style="color: #475569; border-color: #CBD5E1;">مسح النموذج</button>

            <button type="submit" class="btn-primary-action">

              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>

              <span>حفظ واعتماد المنحة فوراً</span>

            </button>

          </div>

        </div>



      </form>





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

       MODAL: تأكيد نشر واعتماد المنحة

       ======================================================== -->

  <div class="admin-modal-overlay" id="publishModal">

    <div class="admin-modal-card">

      <div style="padding: 24px; text-align: center;">

        <div style="width: 54px; height: 54px; border-radius: 50%; background: #ECFDF5; color: #10B981; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;">

          <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>

        </div>

        <h3 style="font-size: 18px; font-weight: 800; color: #0F244A; margin-bottom: 8px;">تأكيد نشر المنحة الدراسية</h3>

        <p style="font-size: 13.5px; color: #64748B; margin-bottom: 20px; line-height: 1.6;">

          سيتم حفظ المنحة في قاعدة البيانات وتفعيل خوارزميات المطابقة الفورية لتوصية الطلاب المستحقين وإرسال إشعارات لهم.

        </p>

        <div style="display: flex; align-items: center; justify-content: center; gap: 12px;">

          <button type="button" class="btn-outline-action" onclick="closePublishModal()" style="color: #475569; border-color: #CBD5E1;">مراجعة البيانات</button>

          <button type="button" class="btn-primary-action" onclick="confirmPublish()">تأكيد ونشر للطلاب</button>

        </div>

      </div>

    </div>

  </div>



  <script>

    function openPublishModal() {

      const modal = document.getElementById('publishModal');

      if (modal) modal.classList.add('active');

    }



    function closePublishModal() {

      const modal = document.getElementById('publishModal');

      if (modal) modal.classList.remove('active');

    }



    function confirmPublish() {

      closePublishModal();

      alert('✓ تم نشر المنحة الدراسية بنجاح، وبدأت خوارزمية NextStep Matcher في توجيه الطلاب!');

    }



    document.addEventListener('click', function(e) {

      const modal = document.getElementById('publishModal');

      if (e.target === modal) {

        closePublishModal();

      }

    });

  </script>



  <!-- Unified Admin Sidebar Controller -->

  <script src="../../js/admin-sidebar.js"></script>

</body>

</html>

