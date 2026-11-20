<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>مركز الدعم الفني والمحادثات المباشرة — NextStep AI</title>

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

  <!-- Technical Support Dedicated Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-technicalSupport.css">

  <!-- Unified Admin Sidebar Master Stylesheet -->
  <link rel="stylesheet" href="../../css/admin-sidebar.css">
</head>
<body data-page="support">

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
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="support">
      <!-- يتم حقنها تلقائياً عبر سكريبت admin-sidebar.js -->
    </aside>

    <!-- المحتوى الرئيسي لصفحة الدعم الفني -->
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
              <span>Helpdesk &amp; Live Chat • مركز الدعم الفني والمحادثات المباشرة</span>
            </div>

            <div class="hero-title-flex">
              <h1 class="dash-hero-title">مركز الدعم الفني</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <span class="pulse-dot" style="background:#10B981; box-shadow:0 0 0 0 rgba(16,185,129,0.7); width:8px; height:8px; border-radius:50%; display:inline-block;"></span>
                <span class="badge-count">النظام مستقر</span>
              </span>
            </div>
            <p class="dash-hero-desc">إدارة ومتابعة تذاكر الدعم التقني، المحادثات المباشرة، وحل مشاكل استبيانات الطلاب ومخرجات التوجيه الذكي في الوقت الفعلي.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action add-student-btn" onclick="openModal('modalNewTicket')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>إنشاء تذكرة جديدة</span>
              </button>

              <button type="button" class="btn-outline-action hero-export-btn" id="heroExportBtn" onclick="exportTicketsLog()">
                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير السجل</span>
              </button>
            </div>

            <!-- بطاقة مؤشر جودة الخدمة وSLA -->
            <div class="ai-accuracy-badge-box hero-accuracy-box">
              <div class="ai-acc-icon">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <div class="ai-acc-info">
                <span class="ai-acc-title">معدل الاستجابة SLA <span class="font-poppins">98.2%</span></span>
                <span class="ai-acc-sub">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                  <span>متوسط الرد: 3 دقائق</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ====================================================================
           2. شريط إحصائيات التذاكر السريع وأدوات الفرز (Tickets Stats Strip)
           ==================================================================== -->
      <section class="support-stats-strip">
        <div class="support-metrics-pills-row">
          <div class="metric-pill-item total" onclick="filterInbox('all')">
            <span>إجمالي التذاكر:</span>
            <span class="metric-count">248</span>
          </div>

          <div class="metric-pill-item open" onclick="filterInbox('open')">
            <span>مفتوحة:</span>
            <span class="metric-count">24</span>
          </div>

          <div class="metric-pill-item in-progress" onclick="filterInbox('open')">
            <span>قيد المعالجة:</span>
            <span class="metric-count">12</span>
          </div>

          <div class="metric-pill-item waiting">
            <span>بانتظار المستخدم:</span>
            <span class="metric-count">7</span>
          </div>

          <div class="metric-pill-item solved" onclick="filterInbox('closed')">
            <span>تم الحل:</span>
            <span class="metric-count">18</span>
          </div>

          <div class="metric-pill-item closed" onclick="filterInbox('closed')">
            <span>مغلقة:</span>
            <span class="metric-count">187</span>
          </div>
        </div>

        <div class="support-strip-actions">
          <button type="button" class="unassigned-badge-btn" onclick="if(window.showToast)showToast('يوجد 4 تذاكر جديدة بحاجة لتعيين وكيل');">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span>التذاكر غير المسندة 4</span>
          </button>

          <button type="button" class="btn-support-refresh" onclick="refreshSupportData()">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
            <span>تحديث مباشر</span>
          </button>

          <button type="button" class="btn-create-ticket-top" onclick="openModal('modalNewTicket')">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>إنشاء تذكرة</span>
          </button>
        </div>
      </section>

      <!-- ====================================================================
           3. المساحة التشغيلية الثلاثية (3-Column Workspace Grid)
           ==================================================================== -->
      <section class="support-workspace-grid">

        <!-- ================================================================
             العمود 1: صندوق الرسائل وقائمة التذاكر (Right Column in RTL)
             ================================================================ -->
        <div class="support-inbox-panel">
          <div class="inbox-panel-header">
            <div class="inbox-title-row">
              <h2 class="inbox-title">صندوق الرسائل</h2>
              <span class="inbox-count-badge">24 محادثة</span>
            </div>

            <!-- مربع البحث في المحادثات -->
            <div class="inbox-search-box">
              <input type="text" class="inbox-search-input" placeholder="ابحث عن محادثة..." oninput="searchInbox(this.value)">
              <svg class="inbox-search-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>

            <!-- تبويبات التصفية السريعة -->
            <div class="inbox-filter-tabs">
              <button type="button" class="inbox-tab-btn active" onclick="filterInbox('all', this)">الكل (24)</button>
              <button type="button" class="inbox-tab-btn" onclick="filterInbox('unread', this)">غير مقروءة 🔵</button>
              <button type="button" class="inbox-tab-btn" onclick="filterInbox('open', this)">مفتوحة</button>
              <button type="button" class="inbox-tab-btn" onclick="filterInbox('closed', this)">مغلقة</button>
            </div>
          </div>

          <!-- قائمة التذاكر القابلة للتمرير -->
          <div class="ticket-items-list" id="ticketItemsList">
            <!-- تذكرة 1 (نشطة) -->
            <div class="ticket-card-item active" data-ticket-id="NS-1042" data-status="open" onclick="selectTicket('NS-1042')">
              <div class="ticket-meta-header">
                <span class="ticket-id-tag">#NS-1042</span>
                <span class="ticket-time-tag">منذ 5 دقائق</span>
                <span class="ticket-status-pill open">مفتوحة</span>
              </div>
              <h3 class="ticket-user-name">أحمد محمد</h3>
              <h4 class="ticket-subject-title">مشكلة في نتيجة الاستبيان</h4>
              <p class="ticket-snippet-text">"ما زالت المشكلة موجودة بعد المحاولة..."</p>
              <div class="ticket-footer-row">
                <span class="priority-badge high">● عالية</span>
                <span class="agent-assigned-tag">● أنت (المسؤول)</span>
              </div>
            </div>

            <!-- تذكرة 2 -->
            <div class="ticket-card-item" data-ticket-id="NS-1039" data-status="in_progress" onclick="selectTicket('NS-1039')">
              <div class="ticket-meta-header">
                <span class="ticket-id-tag">#NS-1039</span>
                <span class="ticket-time-tag">منذ 20 دقيقة</span>
                <span class="ticket-status-pill in-progress">قيد المعالجة</span>
              </div>
              <h3 class="ticket-user-name">سارة علي</h3>
              <h4 class="ticket-subject-title">استفسار عن التخصص المهني</h4>
              <p class="ticket-snippet-text">"هل هذا التخصص مناسب لي مع معدل 85%؟"</p>
              <div class="ticket-footer-row">
                <span class="priority-badge medium">● متوسطة</span>
                <span class="agent-assigned-tag">المسؤول: ندى</span>
              </div>
            </div>

            <!-- تذكرة 3 -->
            <div class="ticket-card-item" data-ticket-id="NS-1035" data-status="open" onclick="selectTicket('NS-1035')">
              <div class="ticket-meta-header">
                <span class="ticket-id-tag">#NS-1035</span>
                <span class="ticket-time-tag">منذ ساعة</span>
                <span class="ticket-status-pill open">مفتوحة</span>
              </div>
              <h3 class="ticket-user-name">محمد خالد</h3>
              <h4 class="ticket-subject-title">مشكلة في تسجيل الدخول</h4>
              <p class="ticket-snippet-text">"لا أستطيع الدخول إلى حسابي عبر البريد..."</p>
              <div class="ticket-footer-row">
                <span class="priority-badge high">● عاجلة</span>
                <span class="agent-assigned-tag">المسؤول: عمر</span>
              </div>
            </div>

            <!-- تذكرة 4 -->
            <div class="ticket-card-item" data-ticket-id="NS-1028" data-status="waiting" onclick="selectTicket('NS-1028')">
              <div class="ticket-meta-header">
                <span class="ticket-id-tag">#NS-1028</span>
                <span class="ticket-time-tag">أمس</span>
                <span class="ticket-status-pill waiting">بانتظار الرد</span>
              </div>
              <h3 class="ticket-user-name">ليندا قاسم</h3>
              <h4 class="ticket-subject-title">تحميل التقرير الإرشادي</h4>
              <p class="ticket-snippet-text">"شكراً جزيلاً، سأقوم بالتجربة..."</p>
              <div class="ticket-footer-row">
                <span class="priority-badge low">● منخفضة</span>
                <span class="agent-assigned-tag">المسؤول: أحمد</span>
              </div>
            </div>
          </div>

          <div class="inbox-panel-footer">
            <span style="display:inline-flex; align-items:center; gap:6px;">
              <span style="width:7px; height:7px; border-radius:50%; background:#10B981; display:inline-block;"></span>
              <span>3 وكلاء متصلين</span>
            </span>
            <span>جاهز لاستلام المهام</span>
          </div>
        </div>

        <!-- ================================================================
             العمود 2: المحادثة المباشرة وسجل الرسائل (Middle Column in RTL)
             ================================================================ -->
        <div class="support-chat-panel">
          <!-- شريط الرأس الخاص بالتذكرة النشطة -->
          <div class="chat-panel-topbar">
            <div class="chat-topbar-primary-row">
              <div class="ticket-identity-heading">
                <span class="ticket-id-large-pill" id="chatTicketId">NS-1042 #</span>
                <h3 class="chat-ticket-title" id="chatTicketTitle">مشكلة في نتيجة الاستبيان</h3>
                <span class="ticket-status-pill open" id="chatTicketStatusPill">مفتوحة</span>
                <span class="priority-badge high" id="chatTicketPriorityPill">أولوية عالية</span>
              </div>

              <div class="chat-topbar-controls">
                <button type="button" class="btn-resolve-ticket" id="btnResolveTicket" onclick="resolveCurrentTicket()" title="حل التذكرة بنقرة واحدة">
                  <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                  </svg>
                  <span>تأكيد حل التذكرة</span>
                </button>

                <div class="chat-options-wrap" id="chatOptionsWrap">
                  <button type="button" class="btn-icon-options" id="btnTicketOptions" title="خيارات إضافية" onclick="toggleTicketOptions(event)" aria-haspopup="true" aria-expanded="false">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                      <circle cx="12" cy="5" r="1.5"></circle>
                      <circle cx="12" cy="12" r="1.5"></circle>
                      <circle cx="12" cy="19" r="1.5"></circle>
                    </svg>
                  </button>

                  <!-- القائمة المنسدلة للخيارات المتقدمة -->
                  <div class="chat-options-dropdown" id="chatOptionsDropdown">
                    <button type="button" class="chat-dd-item" onclick="reassignTicket()">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                      </svg>
                      <span>إعادة تعيين المسؤول</span>
                    </button>
                    <button type="button" class="chat-dd-item" onclick="escalateToAiTeam()">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                      </svg>
                      <span>تحويل لفريق الذكاء الاصطناعي</span>
                    </button>
                    <button type="button" class="chat-dd-item" onclick="copyCurrentTicketId()">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                      </svg>
                      <span>نسخ رقم التذكرة</span>
                    </button>
                    <button type="button" class="chat-dd-item" onclick="printChatThread()">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                      </svg>
                      <span>طباعة سجل المحادثة</span>
                    </button>
                    <div class="chat-dd-divider"></div>
                    <button type="button" class="chat-dd-item danger" onclick="closeCurrentTicketPermanently()">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                      </svg>
                      <span>إغلاق التذكرة نهائياً</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- معلومات فرعية عن التذكرة -->
            <div class="chat-topbar-sub-row">
              <span class="chat-sub-info-item">المسؤول: <strong id="chatTicketAssignee">أحمد (أنت)</strong></span>
              <span class="chat-sub-info-item">التصنيف: <strong id="chatTicketCategory">الاستبيان الذكي والتوصيات</strong></span>
              <span class="chat-sub-info-item">آخر تحديث من العميل: <strong id="chatTicketUpdate">منذ 5 دقائق</strong></span>
            </div>
          </div>

          <!-- مسار الرسائل والملاحظات -->
          <div class="chat-messages-stream" id="chatMessagesStream">
            <!-- يتم حقن الرسائل ديناميكياً عبر JS -->
          </div>

          <!-- صندوق الرد والملاحظات الداخلية -->
          <div class="chat-composer-box">
            <div class="composer-tabs-row">
              <div class="composer-mode-tabs">
                <button type="button" class="composer-mode-btn active" id="btnModeReply" onclick="setComposerMode('reply')">
                  <span>⤶ رد على المستخدم</span>
                </button>
                <button type="button" class="composer-mode-btn" id="btnModeInternal" onclick="setComposerMode('internal')">
                  <span>🔒 إضافة ملاحظة داخلية</span>
                </button>
              </div>
              <span class="composer-hint-label">اضغط Enter للإرسال السريع</span>
            </div>

            <textarea class="composer-textarea" id="composerTextarea" placeholder="اكتب ردك هنا لمساعدة الطالب..."></textarea>

            <div class="composer-actions-bar">
              <div class="composer-quick-tools">
                <!-- قائمة الردود الجاهزة -->
                <select class="canned-responses-select" onchange="applyCannedResponse(this)">
                  <option value="">⚡ الردود الجاهزة: اختر قالباً...</option>
                  <option value="screenshot">طلب لقطة شاشة للخطأ</option>
                  <option value="cache">مسح الذاكرة المؤقتة وإعادة المحاولة</option>
                  <option value="solved">تأكيد حل المشكلة بنجاح</option>
                  <option value="ai_escalate">تحويل التذكرة لفريق الـ AI</option>
                </select>

                <button type="button" class="btn-attach-file" title="إرفاق ملف أو صورة" onclick="if(window.showToast)showToast('خاصية إرفاق الملفات جاهزة');">
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                </button>
              </div>

              <button type="button" class="btn-send-message" id="btnSendMessage" onclick="sendMessage()">
                <span>إرسال الرد</span>
                <span aria-hidden="true">↗</span>
              </button>
            </div>
          </div>
        </div>

        <!-- ================================================================
             العمود 3: الملف التعريفي للطالب والذكاء الاصطناعي (Left Column in RTL)
             ================================================================ -->
        <div class="support-profile-panel" id="supportProfilePanel">
          <!-- هوية الطالب -->
          <div class="profile-identity-card">
            <div class="profile-avatar-large" id="profileAvatarLarge">
              <span>أم</span>
              <span class="online-pulse-dot"></span>
            </div>
            <h3 class="profile-user-name" id="profileUserName">أحمد محمد</h3>
            <p class="profile-role-tag" id="profileUserRole">طالب جامعي مسجل</p>
            <p class="profile-contact-line" id="profileUserEmail">ahmed@example.com</p>
            <span class="profile-status-pill" id="profileAccountStatus">حساب نشط</span>
          </div>

          <!-- الملف الأكاديمي -->
          <div class="profile-section-block">
            <h4 class="profile-section-title">
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
              <span>الملف الأكاديمي</span>
            </h4>
            <div class="info-pair-row">
              <span>الجامعة:</span>
              <strong id="profileUserUni">كلية العلوم التطبيقية</strong>
            </div>
            <div class="info-pair-row">
              <span>التخصص الحالي:</span>
              <strong id="profileUserMajor">علوم الحاسوب (سنة 4)</strong>
            </div>
            <div class="info-pair-row">
              <span>المعدل:</span>
              <strong id="profileUserGpa" class="font-poppins">4.00 / 3.45</strong>
            </div>
          </div>

          <!-- نشاط الذكاء الاصطناعي -->
          <div class="ai-activity-box">
            <div class="ai-activity-header">
              <span class="profile-section-title" style="margin:0;">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#2563EB" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                <span>نشاط الذكاء الاصطناعي</span>
              </span>
              <span class="ai-pill-brand">NextStep AI</span>
            </div>
            <div class="info-pair-row">
              <span>آخر استبيان:</span>
              <strong id="profileSurveyComp" style="color:#2563eb;">مكتمل 88%</strong>
            </div>
            <div class="ai-progress-track">
              <div class="ai-progress-fill" id="profileSurveyBar" style="width:88%;"></div>
            </div>
            <div style="font-size:11px; color:#64748b; margin-top:2px;">التوصية المقترحة:</div>
            <p class="ai-rec-text" id="profileRecText">مهندس ذكاء اصطناعي وحوسبة سحابية</p>
            <div class="info-pair-row" style="margin-top:4px; font-size:11px;">
              <span>آخر تسجيل دخول:</span>
              <strong id="profileLastLogin">اليوم 09:30 ص</strong>
            </div>
          </div>

          <!-- إجراءات سريعة بنقرة واحدة -->
          <div class="profile-section-block">
            <h4 class="profile-section-title">إجراءات سريعة بنقرة واحدة:</h4>
            <div class="quick-action-links-list">
              <a href="../results.html" class="quick-action-link-btn" target="_blank">
                <span>عرض نتيجة الاستبيان مباشرة</span>
                <span>←</span>
              </a>
              <a href="../specialization-detail.html" class="quick-action-link-btn" target="_blank">
                <span>عرض التوصية المهنية</span>
                <span>←</span>
              </a>
              <a href="admin-StudentManagement.html" class="quick-action-link-btn">
                <span>فتح الملف الكامل للطالب</span>
                <span>←</span>
              </a>
              <a href="#" class="quick-action-link-btn" onclick="if(window.showToast)showToast('سجل الطالب يضم 3 تذاكر سابقة محلولة'); return false;">
                <span>سجل تذاكر المستخدم (3 تذاكر)</span>
                <span>←</span>
              </a>
            </div>
          </div>

          <!-- اتفاقية الاستجابة SLA والقناة -->
          <div class="ticket-sla-meta-card">
            <div class="info-pair-row">
              <span>تاريخ الإنشاء:</span>
              <span id="profileCreatedDate">2 أكتوبر 2026</span>
            </div>
            <div class="info-pair-row">
              <span>القناة:</span>
              <span id="profileChannel">البوابة المباشرة</span>
            </div>
            <div class="info-pair-row">
              <span>اتفاقية SLA:</span>
              <span class="sla-status-positive" id="profileSlaStatus">ضمن النطاق (3 دقائق)</span>
            </div>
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
       4. النوافذ المنبثقة التفاعلية (Modals)
       ====================================================================== -->

  <!-- نافذة إنشاء تذكرة جديدة — مطابقة 100% للتصميم بالصورة media_1791034531495.png -->
  <div class="modal-backdrop-wrap" id="modalNewTicket" onclick="handleModalBackdropClick(event)">
    <div class="modal-content-card new-ticket-modal-card">
      <div class="modal-card-head">
        <div class="modal-title-with-icon">
          <div class="modal-icon-badge">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
          </div>
          <h3 class="modal-head-title">إنشاء تذكرة دعم فني جديدة</h3>
        </div>
        <button type="button" class="modal-close-box-btn" onclick="closeModal('modalNewTicket')" aria-label="إغلاق النافذة">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>

      <div class="modal-card-body">
        <div class="form-field-group">
          <label for="newTicketStudentName">اسم الطالب أو رقم الهوية</label>
          <input type="text" id="newTicketStudentName" placeholder="مثال: يوسف إبراهيم أو 20241088" autocomplete="off">
        </div>

        <div class="form-field-group">
          <label for="newTicketSubject">عنوان التذكرة / المشكلة</label>
          <input type="text" id="newTicketSubject" placeholder="مثال: صعوبة في تحميل التقرير أو تعديل التخصص" autocomplete="off">
        </div>

        <div class="modal-form-grid-2">
          <div class="form-field-group">
            <label for="newTicketPriority">درجة الأولوية</label>
            <select id="newTicketPriority">
              <option value="medium" selected>متوسطة</option>
              <option value="high">عالية</option>
              <option value="low">منخفضة</option>
            </select>
          </div>

          <div class="form-field-group">
            <label for="newTicketCategory">التصنيف</label>
            <select id="newTicketCategory">
              <option value="survey" selected>الاستبيان الذكي 8D</option>
              <option value="admission">القبول والتخصصات</option>
              <option value="auth">تسجيل الدخول والحسابات</option>
              <option value="other">استفسار عام</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-card-foot">
        <button type="button" class="btn-modal-cancel" onclick="closeModal('modalNewTicket')">إلغاء</button>
        <button type="button" class="btn-modal-confirm" onclick="createNewTicket()">تأكيد الإنشاء والتكليف</button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحدة لجميع صفحات الأدمن -->
  <script src="../../js/admin-sidebar.js"></script>
  <!-- محرك مركز الدعم الفني والمحادثات المباشرة -->
  <script src="../../js/admin-technicalSupport.js"></script>
</body>
</html>
