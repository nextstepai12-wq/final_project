<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إدارة الأسئلة ومصفوفة الأوزان (8D Dimensions) — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins (وفق وثيقة الهوية البصرية الرسمية) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

  <!-- External CSS Stylesheets: الهيدر الموحد وقائمة الحساب كما في باقي صفحات الأدمن -->
  <link rel="stylesheet" href="../../css/header.css">
  <link rel="stylesheet" href="../../css/header-dashboard-account.css">

  <!-- Master Admin Stylesheet: يوفر التناسق التام بنسبة 100% مع باقي صفحات لوحة المشرف -->
  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">

  <!-- Main Question & 8D Matrix Stylesheet — مطابق 100% للتصميم بالصورة -->
  <link rel="stylesheet" href="../../css/admin-QuestionManagement.css">

  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-sidebar.css">
</head>
<body data-page="questions">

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

  <!-- ======================================================================
       2. هيكل التخطيط العام لصفحات الأدمن (Admin Layout Architecture)
       ====================================================================== -->
  <div class="layout admin-app-layout" id="mainAdminLayout">

    <!-- الشريط الجانبي الأيمن الموسع الموحد — يتم توليده برمجياً عبر admin-sidebar.js -->
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="questions"></aside>

    <!-- المساحة الرئيسية للمحتوى الموسعة (Main Content Area) -->
    <main class="main admin-content-body admin-main-wrap" id="adminMainContent">

      <!-- ==================================================================
           1. البانر الترحيبي الملكي الموسع (Royal Dash Hero) — مطابق لصفحات لوحة المشرف 100%
           ================================================================== -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <!-- مسار التنقل الداخلي (Breadcrumbs) -->


            <!-- وسم العنوان والاعتماد -->
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Questions Bank &amp; 8D Vectors • إدارة الأسئلة وتوجيه المسار الأكاديمي</span>
            </div>

            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إدارة الأسئلة ومصفوفة الأوزان</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                <span>DIMENSIONS-8D v2.6</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count">42 سؤالاً معتمداً</span>
              </span>
            </div>
            <p class="dash-hero-desc">معايرة متجهات القرار الأكاديمي، ضبط ارتباط مقاييس التخصصات ومحاكاة تجربة الطالب في الوقت الفعلي وفق معايير التوجيه الذكي المتقدمة.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action add-student-btn" onclick="openAddQuestionModal()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>إضافة سؤال جديد</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" onclick="exportWeightsMatrixCsv()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير المصفوفة (CSV)</span>
              </button>

              <button type="button" class="btn-outline-action hero-preview-btn" onclick="openModal('modalFullStudentPreview')" style="background: rgba(255, 255, 255, 0.12); color: #FFFFFF; border-color: rgba(255, 255, 255, 0.28);">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                <span>معاينة تجربة الطالب</span>
              </button>
            </div>

            <!-- بطاقة مؤشر دقة نماذج التوجيه الذكي -->
            <div class="ai-accuracy-badge-box hero-accuracy-box">
              <div class="ai-acc-icon">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">دقة التوجيه الأكاديمي <span class="font-poppins">98.4%</span></span>
                <span class="ai-acc-sub">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                  <span>معايرة نشطة</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards) بتنسيق الأدمن الموحد
           ================================================================== -->
      <section class="kpi-stats-grid">
        <!-- بطاقة 1: إجمالي الأسئلة المعتمدة -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الأسئلة المعتمدة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">42</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <span>نشط 100%</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>موزعة على كافة التخصصات والمسارات</span>
          </div>
        </div>

        <!-- بطاقة 2: أسئلة مفعلة في الاستبيان -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">أسئلة مفعلة في الاستبيان</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">39</span>
            <span class="kpi-trend-badge kpi-trend-up">
              <span>جاهزة للطلاب</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>تظهر مباشرة في مسار التوجيه الذكي</span>
          </div>
        </div>

        <!-- بطاقة 3: أسئلة قيد المراجعة والمعايرة -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مسودات وقيد المراجعة</span>
            <div class="kpi-icon-box kpi-icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">03</span>
            <span class="kpi-trend-badge kpi-trend-purple">
              <span>تتطلب اعتماد</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>بانتظار معايرة أوزان الأبعاد</span>
          </div>
        </div>

        <!-- بطاقة 4: معامل دقة التوافق (8D) -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معامل دقة التوافق (8D)</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">98.4%</span>
            <span class="kpi-trend-badge kpi-trend-cyan">
              <span>دقة فائقة</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>مطابقة لمعايير نموذج التوجيه الأكاديمي</span>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           3. شريط اختيار المسار الأكاديمي وفلاتر الاستعراض السريع
           ================================================================== -->
      <section class="family-track-filter-bar">
        <div class="track-info-side">
          <div class="track-icon-badge">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
          </div>
          <div class="track-text-group">
            <span class="track-caption">العائلة التخصصية والمسار الحالي:</span>
            <div class="track-select-box">
              <select id="academicTrackSelect" class="track-custom-select" onchange="if(typeof filterByTrack === 'function') filterByTrack(this.value)">
                <option value="computing" selected>الحوسبة والذكاء الاصطناعي (Computing &amp; AI Track)</option>
                <option value="engineering">الهندسة والتقنيات المتقدمة (Engineering Track)</option>
                <option value="business">إدارة الأعمال والتقنية المالية (Business &amp; FinTech Track)</option>
                <option value="health">العلوم الصحية والطبية (Health &amp; Medicine Track)</option>
                <option value="arts">الفنون والتصميم الرقمي (Arts &amp; Design Track)</option>
              </select>
            </div>
          </div>
        </div>

        <div class="track-actions-side">
          <div class="track-search-input-wrap">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="filterQuestionsSearch" placeholder="بحث في الأسئلة أو المعايير..." oninput="if(typeof handleSearchQuestion === 'function') handleSearchQuestion(this.value)">
          </div>
          <div class="track-active-counter">
            <span class="counter-dot"></span>
            <span id="trackQuestionCountBadge">8 أسئلة في هذا المسار</span>
          </div>
        </div>
      </section>

      <!-- ==================================================================
           3. مساحة العمل المركزية (محرر السؤال يميناً والمعاينة الحية يساراً)
           ================================================================== -->
      <section class="q-workspace-grid">

        <!-- العمود الأيمن (المحرر الرئيسي ومصفوفة الأوزان) -->
        <div class="q-editor-panel">
          <!-- ترويسة بطاقة المحرر -->
          <div class="editor-header-bar">
            <div class="editor-title-right">
              <span class="num-cube" id="editorQuestionIndex">001</span>
              <div class="editor-title-wrap">
                <h3 class="editor-title">محرر السؤال، وأوزان الأبعاد الثمانية (8D)</h3>
                <div class="editor-meta-chips">
                  <span class="chip-code" id="editorQuestionCode">ID: Q-CS-0021</span>
                  <span class="chip-diff" id="editorQuestionDiff">صعوبة: 0.72</span>
                  <span class="chip-std">مقياس 8D</span>
                </div>
              </div>
            </div>

            <div class="editor-controls-left">
              <label class="toggle-status-wrap">
                <span class="toggle-switch">
                  <input type="checkbox" id="questionActiveToggle" checked onchange="saveQuestionChanges()">
                  <span class="toggle-slider"></span>
                </span>
                <span class="toggle-text">حالة السؤال: <strong>مفعل للطلاب</strong></span>
              </label>

              <button type="button" class="btn-save-primary" onclick="saveQuestionChanges()">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>حفظ التعديلات</span>
              </button>
            </div>
          </div>

          <!-- جسم بطاقة المحرر -->
          <div class="editor-body-inner">
            <!-- 1. نص السؤال الأكاديمي -->
            <div class="form-unit-group">
              <div class="form-unit-head">
                <span class="form-unit-label">نص السؤال الأكاديمي (Question Stem) *</span>
                <span class="char-count-pill" id="stemCharCounter">78 / 160 حرف</span>
              </div>
              <textarea class="stem-text-input" id="questionStemInput" rows="3" placeholder="اكتب نص السؤال الأكاديمي هنا..."></textarea>
              <button type="button" class="btn-ai-rewrite-chip" onclick="triggerAiRewrite()">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                <span>تحسين الصياغة بالذكاء الاصطناعي</span>
              </button>
            </div>

            <!-- 2. العائلات التخصصية ونوع السؤال وطريقة احتساب الأوزان -->
            <div class="form-double-grid">
              <div class="form-sub-box">
                <span class="sub-box-title">العائلات التخصصية المرتبطة بهذا المقياس</span>
                <div class="tags-cluster" id="questionFamiliesList">
                  <span class="tag-pill-item">
                    <span>الحوسبة والذكاء الاصطناعي</span>
                    <button type="button" class="remove-btn" onclick="this.parentElement.remove()">&times;</button>
                  </span>
                  <span class="tag-pill-item">
                    <span>الهندسة والطاقة</span>
                    <button type="button" class="remove-btn" onclick="this.parentElement.remove()">&times;</button>
                  </span>
                  <span class="tag-pill-item">
                    <span>العلوم الحيوية</span>
                    <button type="button" class="remove-btn" onclick="this.parentElement.remove()">&times;</button>
                  </span>
                  <button type="button" class="btn-add-tag-chip" onclick="showToast('حدد عائلة تخصصية إضافية للربط...')">+ ربط عائلة أخرى</button>
                </div>
              </div>

              <div class="form-sub-box">
                <span class="sub-box-title">نوع السؤال وطريقة احتساب الأوزان</span>
                <select class="custom-select-box" id="questionMethodSelect">
                  <option value="vector-single">اختيار من متعدد أحادي — (Single Vector Score)</option>
                  <option value="vector-multi">اختيار متعدد — (Cumulative Multi-Vector)</option>
                  <option value="likert">مقياس ليكرت المتدرج — (Likert Scale 1-5)</option>
                </select>
              </div>
            </div>

            <!-- 3. قسم خيارات الإجابة ومصفوفة الأبعاد الثمانية 8D -->
            <div class="options-engine-section">
              <div class="options-engine-header">
                <div class="options-header-text">
                  <h4 class="options-main-title">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#2F68FF" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    <span>خيارات الإجابة ومصفوفة الأبعاد الثمانية (8D)</span>
                  </h4>
                  <span class="options-sub-note">الأوزان تتراوح من 0 إلى 3 في مساهمة كل خيار في توجيه التخصص</span>
                </div>

                <div class="legend-scale-strip">
                  <span class="legend-scale-label">دليل الدرجات:</span>
                  <span class="scale-item">0 معدوم</span>
                  <span class="scale-item">1 منخفض</span>
                  <span class="scale-item">2 متوسط</span>
                  <span class="scale-item high">3 مرتفع جداً</span>
                </div>
              </div>

              <!-- حاوية الخيارات التفاعلية (Options Stack) -->
              <div id="optionsListContainer" class="options-list-stack"></div>

              <!-- زر إضافة خيار إجابة إضافي -->
              <button type="button" class="btn-add-option-dashed" onclick="addNewOption()">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>إضافة خيار إجابة إضافي (Option D)</span>
              </button>
            </div>
          </div>
        </div>

        <!-- العمود الأيسر (معاينة تجربة الطالب وقائمة الأسئلة) -->
        <div class="q-sidebar-panel">

          <!-- 1. بطاقة المعاينة الحية لتجربة الطالب (NextStep Student UI Mockup) -->
          <div class="student-preview-widget">
            <div class="preview-widget-head">
              <div class="preview-head-title">
                <span class="pulse-indicator-green"></span>
                <span>معاينة حية لتجربة الطالب</span>
              </div>
              <span class="preview-platform-badge font-poppins">NextStep Student UI</span>
            </div>

            <div class="preview-widget-body">
              <div class="preview-progress-row">
                <span class="preview-progress-label">سؤال 01 من 25</span>
                <span class="preview-progress-pct font-poppins">4% مكتمل</span>
              </div>

              <div class="preview-progress-track">
                <div class="preview-progress-fill" style="width: 4%;"></div>
              </div>

              <span class="preview-track-tag">مسار تقييم الميول الفكرية</span>

              <h4 class="preview-stem-title" id="studentPreviewStem">
                عند مواجهة مشكلة برمجية أو تقنية معقدة أثناء مشروع تطبيقي، ما هي الخطوة الأولى التي تفضل القيام بها عادة؟
              </h4>

              <!-- خيارات الطالب التفاعلية (تتحدث لحظياً مع المحرر) -->
              <div class="preview-choices-column" id="studentPreviewChoices">
                <!-- يتم بناؤها وتحديثها تلقائياً عبر JS -->
              </div>

              <!-- أزرار التنقل كما تظهر للطالب -->
              <div class="preview-nav-actions">
                <button type="button" class="btn-preview-nav prev" disabled>السابق</button>
                <button type="button" class="btn-preview-nav next" onclick="showToast('هذه محاكاة تفاعلية لتجربة الطالب')">السؤال التالي &rarr;</button>
              </div>
            </div>

            <div class="preview-widget-foot">
              <span>المعاينة الحية متزامنة تلقائياً مع محرر السؤال والأوزان.</span>
            </div>
          </div>

          <!-- 2. بطاقة قائمة أسئلة عائلة الحوسبة (Questions Navigator) -->
          <div class="questions-nav-widget">
            <div class="questions-nav-header">
              <div class="nav-header-right">
                <h4 class="nav-header-title">أسئلة عائلة الحوسبة</h4>
                <span class="nav-count-badge font-poppins">42 سؤال</span>
              </div>
              <button type="button" class="btn-reorder-link" onclick="showToast('جارٍ فرز الأسئلة حسب مؤشر التمييز والصعوبة...')">إعادة ترتيب</button>
            </div>

            <!-- قائمة تصفح الأسئلة السريعة -->
            <div class="questions-nav-scroll" id="questionsNavStack">
              <!-- يتم ملؤها تفاعلياً عبر JS -->
            </div>

            <a href="#" class="btn-view-all-link" onclick="showToast('فتح الجدول الشامل لجميع الأسئلة الـ 42'); return false;">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
              <span>عرض جميع الأسئلة الـ 42 في جدول تفصيلي &larr;</span>
            </a>
          </div>

          <!-- 3. صندوق التنبيه الأمني / المعايرة الحية -->
          <div class="calibration-callout-box">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#D97706" stroke-width="2" class="callout-icon">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div class="callout-text">
              <strong>تنبيه المعايرة الحية:</strong> تعديل أوزان الأسئلة النشطة ينعكس فوراً على خوارزمية توصية التخصصات للطلاب الجدد. يتم حفظ نتائج الطلاب الذين أكملوا المقياس مسبقاً دون تغيير.
            </div>
          </div>

        </div>

      </section>

      <!-- ==================================================================
           4. سجل التعديلات ومطابقة الذكاء الاصطناعي (Audit Info Banner)
           ================================================================== -->
      <section class="audit-history-banner">
        <div class="audit-content-right">
          <div class="audit-icon-cube">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          </div>
          <div class="audit-text-block">
            <h4 class="audit-title">سجل التعديلات ومطابقة الذكاء الاصطناعي</h4>
            <p class="audit-meta">تم التحديث عبر <strong>د. ماجد اليافعي</strong> (مدير الفحص الأكاديمي) • منذ يومين</p>
          </div>
        </div>

        <div class="audit-actions-left">
          <button type="button" class="btn-version-history" onclick="openModal('modalVersionHistory')">عرض سجل النسخ السابقة (Versions)</button>
          <span class="audit-badge-pill">مواءمة الوثائق: 8D</span>
        </div>
      </section>

      <!-- ==================================================================
           5. مرجع أبعاد القياس الثمانية لمنصة نكست ستيب (NextStep 8D Framework)
           مطابق تماماً للهوية البصرية الملكية لمنصة نكست ستيب (8 أبعاد)
           ================================================================== -->
      <section class="dimensions-8d-framework-card">
        <div class="framework-header">
          <div class="framework-title-group">
            <div class="framework-icon-wrap">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
            </div>
            <div>
              <h3 class="framework-title">
                <span class="title-bar"></span>
                <span>مرجع أبعاد القياس الثمانية لمنصة نكست ستيب (NextStep 8D Framework)</span>
              </h3>
              <p class="framework-sub">المعيار الأكاديمي الدولي المعتمد للتوجيه العلمي الذكي ومطابقة التخصصات</p>
            </div>
          </div>
          <div class="framework-cert-badge">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <span>المعيار الأكاديمي المعتمد • 8D Matrix</span>
          </div>
        </div>

        <div class="framework-cards-row">
          <!-- 1. تحليلي -->
          <div class="dim-framework-pill dim-analytical">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"></path><path d="M12 6v6l4 2"></path></svg>
            </div>
            <strong class="dim-fw-name-ar">تحليلي</strong>
            <span class="dim-fw-name-en font-poppins">Analytical</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 2. تقني -->
          <div class="dim-framework-pill dim-technical">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
            </div>
            <strong class="dim-fw-name-ar">تقني</strong>
            <span class="dim-fw-name-en font-poppins">Technical</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 3. إبداعي -->
          <div class="dim-framework-pill dim-creative">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path></svg>
            </div>
            <strong class="dim-fw-name-ar">إبداعي</strong>
            <span class="dim-fw-name-en font-poppins">Creative</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 4. عملي -->
          <div class="dim-framework-pill dim-practical">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
            </div>
            <strong class="dim-fw-name-ar">عملي</strong>
            <span class="dim-fw-name-en font-poppins">Practical</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 5. تواصل -->
          <div class="dim-framework-pill dim-communication">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
            <strong class="dim-fw-name-ar">تواصل</strong>
            <span class="dim-fw-name-en font-poppins">Communication</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 6. قيادة -->
          <div class="dim-framework-pill dim-leadership">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            </div>
            <strong class="dim-fw-name-ar">قيادة</strong>
            <span class="dim-fw-name-en font-poppins">Leadership</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 7. إنساني -->
          <div class="dim-framework-pill dim-human">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <strong class="dim-fw-name-ar">إنساني</strong>
            <span class="dim-fw-name-en font-poppins">Human-Centric</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
          </div>

          <!-- 8. دقة -->
          <div class="dim-framework-pill dim-precision">
            <div class="dim-fw-icon">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
            </div>
            <strong class="dim-fw-name-ar">دقة</strong>
            <span class="dim-fw-name-en font-poppins">Precision</span>
            <span class="dim-fw-weight font-poppins">12.5%</span>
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

  <!-- ======================================================================
       النوافذ المنبثقة التفاعلية (Modals System)
       ====================================================================== -->

  <!-- نافذة 1: إضافة سؤال جديد إلى بنك الأسئلة -->
  <div class="modal-layer-backdrop" id="modalAddQuestion" role="dialog" aria-modal="true" aria-labelledby="modalAddQuestionTitle">
    <div class="modal-dialog-panel" style="max-width: 640px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          </div>
          <div>
            <h3 class="modal-title-string" id="modalAddQuestionTitle">إضافة سؤال جديد إلى بنك المقاييس الأكاديمية (8D)</h3>
            <span class="modal-subtitle-text">تحديد صياغة السؤال وربطه بالمسارات الأكاديمية ومعايرة أوزان الأبعاد الثمانية</span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalAddQuestion')" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-body-section">
        <div class="modal-form-wrap">
          <div class="modal-form-group">
            <label class="modal-form-label" for="modalNewQuestionStem">نص رأس السؤال الأكاديمي (Question Stem) *</label>
            <textarea id="modalNewQuestionStem" class="modal-form-control modal-textarea" rows="3" placeholder="اكتب نص السؤال الأكاديمي الجديد بصياغة دقيقة وموجهة..."></textarea>
          </div>

          <div class="modal-form-row">
            <div class="modal-form-group">
              <label class="modal-form-label" for="modalNewQuestionDiff">معامل الصعوبة التمييزي (Difficulty)</label>
              <input type="text" id="modalNewQuestionDiff" class="modal-form-control font-poppins" value="0.75" placeholder="0.00 - 1.00">
            </div>
            <div class="modal-form-group">
              <label class="modal-form-label" for="modalNewQuestionCode">رمز السؤال التعريفي (Code)</label>
              <input type="text" id="modalNewQuestionCode" class="modal-form-control font-poppins" value="Q-CS-0025" placeholder="Q-XX-0000">
            </div>
          </div>

          <div class="modal-form-group">
            <label class="modal-form-label" for="modalNewQuestionFamily">العائلة التخصصية الرئيسية المرتبطة</label>
            <select id="modalNewQuestionFamily" class="modal-form-control modal-select">
              <option value="الحوسبة والذكاء الاصطناعي" selected>الحوسبة والذكاء الاصطناعي (Computing &amp; AI)</option>
              <option value="الهندسة والطاقة">الهندسة والتقنيات المتقدمة (Engineering)</option>
              <option value="العلوم الطبية والصحية">العلوم الطبية والصحية (Health Sciences)</option>
              <option value="إدارة الأعمال والتكنولوجيا">إدارة الأعمال والتقنية المالية (Business &amp; Tech)</option>
              <option value="الفنون والتصميم">الفنون والتصميم الرقمي (Arts &amp; Design)</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-modal-cancel" onclick="closeModal('modalAddQuestion')">إلغاء</button>
        <button type="button" class="btn-modal-primary" onclick="handleAddQuestionSubmit()">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span>إنشاء السؤال وإدراجه</span>
        </button>
      </div>
    </div>
  </div>

  <!-- نافذة 2: اقتراحات الصياغة بالذكاء الاصطناعي (AI Rewrite Suggestions) -->
  <div class="modal-layer-backdrop" id="modalAiRewrite" role="dialog" aria-modal="true" aria-labelledby="modalAiRewriteTitle">
    <div class="modal-dialog-panel" style="max-width: 600px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube" style="background: linear-gradient(135deg, #EEF4FF 0%, #E0EFFF 100%); color:#2F68FF;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
          </div>
          <div>
            <h3 class="modal-title-string" id="modalAiRewriteTitle">اقتراحات الصياغة الأكاديمية الذكية (AI Rewrite)</h3>
            <span class="modal-subtitle-text">تحسين صياغة نص السؤال وفق معايير مقاييس بلوم وتوجيه الذكاء 8D</span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalAiRewrite')" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-body-section" id="aiRewriteModalBody">
        <div style="display:flex; flex-direction:column; gap:14px;">
          <div class="ai-box-original">
            <span class="ai-box-label">النص الأصلي الحالي:</span>
            <p id="aiOriginalStem" class="ai-box-text"></p>
          </div>

          <div class="ai-box-suggested">
            <div class="ai-suggested-head">
              <span class="ai-engine-tag">
                <span class="dot-pulse"></span>
                <span>الصياغة المقترحة بواسطة محرك NextStep 8D:</span>
              </span>
              <span class="ai-acc-chip font-poppins">دقة أعلى +18%</span>
            </div>
            <p id="aiSuggestedStem" class="ai-suggested-text"></p>
            <button type="button" class="btn-modal-primary" onclick="applyAiRewrite()" style="width:100%;">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>اعتماد وتطبيق هذه الصياغة في المحرر فوراً</span>
            </button>
          </div>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-modal-cancel" onclick="closeModal('modalAiRewrite')">إلغاء</button>
      </div>
    </div>
  </div>

  <!-- نافذة 3: سجل النسخ والتعديلات السابقة (Version History) -->
  <div class="modal-layer-backdrop" id="modalVersionHistory" role="dialog" aria-modal="true" aria-labelledby="modalVersionHistoryTitle">
    <div class="modal-dialog-panel" style="max-width: 560px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          </div>
          <div>
            <h3 class="modal-title-string" id="modalVersionHistoryTitle">سجل النسخ والمعايرات السابقة لهذا السؤال</h3>
            <span class="modal-subtitle-text">تاريخ التعديلات والأوزان والمسؤولين عن الاعتماد الأكاديمي</span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalVersionHistory')" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-body-section">
        <div style="display:flex; flex-direction:column; gap:12px;">
          <div class="version-entry-card active-version">
            <div class="version-entry-head">
              <strong class="version-entry-title">الإصدار v2.6 (النسخة الحالية)</strong>
              <span class="version-entry-status-badge live">مفعلة الآن</span>
            </div>
            <p class="version-entry-desc">تم تحديث وزن البُعد التقني للخيار (أ) من 2 إلى 3 بواسطة د. ماجد اليافعي.</p>
          </div>

          <div class="version-entry-card archived-version">
            <div class="version-entry-head">
              <strong class="version-entry-title">الإصدار v2.5 (14 أبريل 2025)</strong>
              <span class="version-entry-status-badge archived">مؤرشفة</span>
            </div>
            <p class="version-entry-desc">إعادة صياغة الخيار (ج) ليتضمن مفهوم النماذج السريعة Rapid Prototyping.</p>
          </div>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-modal-primary" onclick="closeModal('modalVersionHistory')">إغلاق النافذة</button>
      </div>
    </div>
  </div>

  <!-- نافذة 4: محاكاة كاملة لاختبار الطالب في الوقت الفعلي -->
  <div class="modal-layer-backdrop" id="modalFullStudentPreview" role="dialog" aria-modal="true" aria-labelledby="modalFullStudentPreviewTitle">
    <div class="modal-dialog-panel student-sim-modal-panel" style="max-width: 680px;">
      <div class="modal-dialog-header">
        <div class="modal-heading-group">
          <div class="modal-icon-cube">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
          </div>
          <div>
            <h3 class="modal-title-string" id="modalFullStudentPreviewTitle">محاكاة واجهة الاختبار للطلاب في الوقت الفعلي</h3>
            <span class="modal-subtitle-text">معاينة تفاعلية حية لتجربة الطالب عند أداء اختبار الميول وتحديد التخصصات</span>
          </div>
        </div>
        <button type="button" class="modal-close-cross" onclick="closeModal('modalFullStudentPreview')" aria-label="إغلاق">&times;</button>
      </div>

      <div class="modal-body-section sim-body-section">
        <div class="sim-student-card">
          <div class="sim-card-topbar">
            <span class="sim-test-badge">اختبار الميول التخصصية والقدرات الأكاديمية</span>
            <span class="sim-progress-pct font-poppins">4% مكتمل</span>
          </div>
          <div class="sim-progress-track">
            <div class="sim-progress-bar" style="width: 4%;"></div>
          </div>

          <div class="sim-stem-box">
            <span class="sim-q-badge">السؤال 01 من 42</span>
            <p class="sim-stem-text">
              عند مواجهة مشكلة برمجية أو تقنية معقدة أثناء مشروع تطبيقي، ما هي الخطوة الأولى التي تفضل القيام بها عادة؟
            </p>
          </div>

          <div class="sim-options-list">
            <label class="sim-option-label selected">
              <input type="radio" name="previewFullChoice" checked class="sim-radio-input">
              <span class="sim-radio-custom"></span>
              <span class="sim-option-text">أقوم بتفكيك المشكلة تحليلياً إلى أجزاء صغيرة وأبحث في وثائق النظام وخوارزميات الحل.</span>
            </label>
            <label class="sim-option-label">
              <input type="radio" name="previewFullChoice" class="sim-radio-input">
              <span class="sim-radio-custom"></span>
              <span class="sim-option-text">أفضل استشارة زملائي أو طرح المشكلة في مجتمعات المطورين للنقاش والوصول إلى حل مشترك.</span>
            </label>
            <label class="sim-option-label">
              <input type="radio" name="previewFullChoice" class="sim-radio-input">
              <span class="sim-radio-custom"></span>
              <span class="sim-option-text">أقوم بتجربة حلول ابتكارية غير تقليدية وبناء نماذج سريعة (Rapid Prototyping) حتى أكتشف نمط العطل.</span>
            </label>
          </div>
        </div>
      </div>

      <div class="modal-dialog-footer">
        <button type="button" class="btn-modal-primary" onclick="closeModal('modalFullStudentPreview')">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span>إنهاء المعاينة والعودة للمحرر</span>
        </button>
      </div>
    </div>
  </div>

  <!-- القائمة الجانبية الموحدة للأدمن عبر رابط JS -->
  <script src="../../js/admin-sidebar.js"></script>

  <!-- Interactive JavaScript Engine -->
  <script src="../../js/admin-QuestionManagement.js"></script>
</body>
</html>
