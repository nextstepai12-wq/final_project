<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>مركز الدعم الفني والمساعدة | مركز التدريب — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../assets/logo.png">

  <!-- Tailwind CSS CDN & NextStep Config -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            'brand-navy': '#16233D',
            'brand-blue': '#2F6BFF',
            'brand-cyan': '#35D0FF',
            'brand-mint': '#16C088',
            'surface-light': '#F8FAFC',
            'card-border': '#E2E8F0',
            primary: '#16233D',
            secondary: '#2F6BFF',
            background: '#F8FAFC',
            surface: '#FFFFFF',
            'surface-container': '#F1F5F9',
            'surface-container-low': '#F8FAFC',
            'surface-container-lowest': '#FFFFFF',
            'surface-container-high': '#E2E8F0',
            'surface-container-highest': '#CBD5E1',
            'on-surface': '#16233D',
            'on-surface-variant': '#64748B',
            'outline-variant': '#E2E8F0',
            'secondary-container': '#EEF4FF',
            'on-secondary-container': '#2F6BFF',
            error: '#EF4444',
            'error-container': '#FEE2E2',
            'on-error': '#FFFFFF',
            'on-error-container': '#991B1B'
          },
          fontFamily: {
            sans: ['Cairo', 'Poppins', 'sans-serif'],
            cairo: ['Cairo', 'sans-serif'],
            poppins: ['Poppins', 'sans-serif']
          }
        }
      }
    };
  </script>

  <!-- Portal Master Stylesheets -->
  <link rel="stylesheet" href="../css/center-portal.css">
  <link rel="stylesheet" href="../css/center-sidebar.css">
</head>
<body>

  <!-- ======================================================================
       1. الهيدر الموحد لمنصة NextStep AI
       ====================================================================== -->
  <header class="site-header" dir="ltr">
    <div class="nav-inner">
      <a href="{{ route('center.dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="../assets/logo.png" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">NextStep<span>AI</span></div>
      </a>

      <div class="nav-actions">
        <button class="icon-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <a href="{{ route('center.support') }}" class="icon-btn" id="topbarNotifBtn" title="الإشعارات والتنبيهات">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
            <span class="account-meta">
              <span class="name">أكاديمية رواد المستقبل</span>
              <span class="role">مركز تدريب معتمد</span>
            </span>
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </span>
          </button>

          <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
              <span class="user-avatar">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
              </span>
              <div>
                <div class="name">أكاديمية رواد المستقبل</div>
                <div class="role">باقة التميز الأكاديمي</div>
              </div>
            </div>
            <div class="dd-list">
              <a href="{{ route('center.dashboard') }}" class="dd-item"><span>لوحة التحكم الرئيسية</span></a>
              <a href="{{ route('center.profile') }}" class="dd-item"><span>الملف التعريفي</span></a>
              <a href="{{ route('center.subscriptions') }}" class="dd-item"><span>الاشتراك والباقات</span></a>
              <a href="{{ route('center.settings') }}" class="dd-item"><span>إعدادات الفريق</span></a>
              <div class="dd-divider"></div>
              <a href="{{ url('/') }}" class="dd-item logout"><span>تسجيل الخروج</span></a>
            </div>
          </div>
        </div>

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

  <!-- ======================================================================
       2. هيكل الصفحة المتجاوب (Layout Wrap)
       ====================================================================== -->
  <div class="center-layout-wrap" id="mainCenterLayout">
    <!-- القائمة الجانبية الموحدة بعرض 280 بكسل -->
    <aside
      class="sidebar center-sidebar"
      id="centerSidebar"
      data-active="support"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
      data-course-count="{{ $sidebarCourseCount }}"
      data-student-count="{{ $sidebarStudentCount }}"
      data-certificate-count="{{ $sidebarCertificateCount }}"
    ></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            الدعم الفني المباشر • متاح 24/7 لمساندة مركزك التدريبي
          </div>
          <div class="flex items-center gap-3">
            <button onclick="openCenterModal('newTicketModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">add_task</span>
              فتح تذكرة دعم جديدة
            </button>
            <button onclick="showCenterToast('جاري بدء جلسة المحادثة المباشرة مع فريق الدعم الفني...', 'info')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">chat</span>
              المحادثة الفورية
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">مركز الدعم والمساعدة الفنية المباشرة</h1>
        <p class="dash-hero-subtitle">
          فريق الدعم الفني والأكاديمي في NextStep AI يقف معك خطوة بخطوة لحل أي استفسارات تتعلق بالربط البرمجي، التراخيص، وإدارة المتدربين.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">التذاكر النشطة:</span>
            <span class="hero-pill-val font-poppins text-cyan-300">{{ number_format($openTicketCount) }} تذكرة قيد المتابعة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">التذاكر المكتملة:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($resolvedTicketCount) }} تذكرة محلولة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">متوسط زمن الرد:</span>
            <span class="hero-pill-val font-poppins text-emerald-300">غير متاح</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">نسبة رضا الدعم:</span>
            <span class="hero-pill-val font-poppins">{{ $supportRating !== null ? $supportRating . ' / 5 ★' : 'غير متاح' }}</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">التذاكر المفتوحة حالياً</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">pending</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($openTicketCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">قيد المعالجة</span>
          </div>
          <div class="kpi-footer-note">جاري العمل عليها من فريق الهندسة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">التذاكر المنجزة بنجاح</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">task_alt</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($resolvedTicketCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">التذاكر بحالة resolved أو closed</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">متوسط سرعة الاستجابة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">speed</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-mint">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد حقل زمن استجابة في قاعدة البيانات</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معدل تقييم جودة الدعم</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $supportRating !== null ? $supportRating : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">من التقييمات</span>
          </div>
          <div class="kpi-footer-note">بناءً على {{ number_format($supportReviewCount) }} تقييم مرتبط بالمركز</div>
        </div>
      </section>

      <!-- 3. أقسام قاعدة المعرفة السريعة (Knowledge Base Categories) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-1">دليل الاستخدام وقاعدة المعرفة السريعة</h2>
        <p class="text-xs text-slate-500 mb-5">تصفح الإجابات الشائعة والحلول الفورية قبل فتح تذكرة جديدة:</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
          <!-- Cat 1 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-blue-50/40 hover:border-blue-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات إدارة الحساب والتراخيص', 'info')">
            <span class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">manage_accounts</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">إدارة الحساب والتراخيص</h4>
            <p class="text-[11px] text-slate-500">تحديث بيانات المنشأة، رخصة TVTC، وإعدادات الفريق.</p>
          </div>

          <!-- Cat 2 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-emerald-50/40 hover:border-emerald-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات الربط البرمجي API', 'info')">
            <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">integration_instructions</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">الربط البرمجي وAPI</h4>
            <p class="text-[11px] text-slate-500">مفاتيح API، ربط منصة منار، ونظام الاختبارات LMS.</p>
          </div>

          <!-- Cat 3 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-amber-50/40 hover:border-amber-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات الفواتير والاشتراكات', 'info')">
            <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">receipt_long</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">الفواتير والاشتراكات</h4>
            <p class="text-[11px] text-slate-500">طرق الدفع، فواتير ZATCA الضريبية، وترقية الباقات.</p>
          </div>

          <!-- Cat 4 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-purple-50/40 hover:border-purple-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات الشهادات والترويج', 'info')">
            <span class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">verified</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">الشهادات والترويج الذكي</h4>
            <p class="text-[11px] text-slate-500">إصدار الشهادات المشفرة بـ QR وإطلاق الحملات الإعلانية.</p>
          </div>
        </div>
      </section>

      <!-- 4. جدول سجل تذاكر الدعم الفني (Support Tickets Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">سجل تذاكر الدعم الفني والمتابعة</h2>
            <p class="text-xs text-slate-500 mt-0.5">تتبع حالة التذاكر، الردود، والحلول المقدمة من مهندسي الدعم.</p>
          </div>
          <button onclick="openCenterModal('newTicketModal')" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">add</span>
            تذكرة جديدة
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>رقم التذكرة</th>
                <th>موضوع التذكرة والقسم</th>
                <th>الأولوية</th>
                <th>تاريخ الإنشاء</th>
                <th>آخر تحديث</th>
                <th>المسؤول</th>
                <th>الحالة</th>
                <th>الإجراء</th>
              </tr>
            </thead>
                        <tbody>
              @forelse ($tickets as $ticket)
                <tr>
                  <td><span class="font-poppins font-bold text-xs text-blue-600">{{ data_get($ticket, 'ticket_number', 'غير محدد') }}</span></td>
                  <td>
                    <div class="font-bold text-slate-900 text-sm">{{ data_get($ticket, 'subject', 'بدون موضوع') }}</div>
                    <div class="text-xs text-slate-500">{{ data_get($ticket, 'category', 'غير محدد') }}</div>
                  </td>
                  <td><span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-600">{{ data_get($ticket, 'priority', 'غير محدد') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ data_get($ticket, 'created_at', 'غير محدد') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-500">{{ data_get($ticket, 'updated_at', 'غير محدد') }}</span></td>
                  <td><span class="text-xs text-slate-700">{{ data_get($ticket, 'assigned_to', 'غير مسند') }}</span></td>
                  <td><span class="status-badge {{ in_array(data_get($ticket, 'status'), ['resolved', 'closed'], true) ? 'status-badge-archived' : 'status-badge-review' }}">{{ data_get($ticket, 'status', 'غير محدد') }}</span></td>
                  <td>
                    <button class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="إرسال رد على التذكرة" type="button" onclick="openReplyTicketModal({{ data_get($ticket, 'id') }}, @js(data_get($ticket, 'subject')))">
                      <span class="material-symbols-outlined text-[18px]">forum</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="8" class="p-6 text-center text-slate-500">لا توجد تذاكر دعم مرتبطة بهذا المركز في قاعدة البيانات.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- تذييل الجدول -->
        <div class="table-pagination-footer">
          <div class="text-xs text-slate-500">
            عرض <span class="font-bold text-slate-800 font-poppins">1 - {{ $tickets->count() }}</span> من أصل <span class="font-bold text-slate-800 font-poppins">{{ $tickets->total() ?? $tickets->count() }}</span> تذكرة دعم فني
          </div>
          <div class="pagination-buttons">
            {{ $tickets->links() }}
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. نافذة منبثقة: فتح تذكرة دعم فني جديدة (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="newTicketModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">add_task</span>
          فتح تذكرة دعم فني جديدة
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('newTicketModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <form method="POST" action="{{ route('center.support.store') }}">
        @csrf
        <div class="center-modal-body space-y-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">موضوع التذكرة *</label>
            <input name="subject" class="form-input w-full text-sm font-cairo" placeholder="مثال: استفسار حول إصدار شهادات الدفعة الجديدة" type="text" id="ticketSubjectInput" required/>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">القسم المعني</label>
              <select name="category" class="form-input w-full text-sm font-cairo">
                <option value="التكامل والربط التقني">التكامل والربط التقني (API & Manar)</option>
                <option value="الفواتير والمدفوعات">الفواتير والمدفوعات</option>
                <option value="الاشتراكات وترقية الباقات">الاشتراكات وترقية الباقات</option>
                <option value="إدارة الدورات والشهادات">إدارة الدورات والشهادات</option>
                <option value="أخرى">أخرى</option>
              </select>
            </div>
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">مستوى الأولوية</label>
              <select name="priority" class="form-input w-full text-sm font-cairo">
                <option value="normal">عادية</option>
                <option value="medium">متوسطة</option>
                <option value="high">عالية جداً / عاجلة</option>
              </select>
            </div>
          </div>

          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">تفاصيل المشكلة أو الاستفسار *</label>
            <textarea name="message" class="form-input w-full text-sm font-cairo h-28" placeholder="يرجى كتابة كافة التفاصيل لمساعدة فريق الدعم في حل المشكلة بسرعة..." required></textarea>
          </div>
        </div>

        <div class="center-modal-footer">
          <button class="btn-ghost" type="button" onclick="closeCenterModal('newTicketModal')">إلغاء</button>
          <button class="btn-primary" type="submit">
            إرسال التذكرة
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- نافذة منبثقة: الرد على التذكرة -->
  <div class="center-modal-backdrop hidden" id="replyTicketModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">reply</span>
          الرد على التذكرة: <span id="replyTicketSubjectTitle" class="text-xs text-slate-500 font-normal"></span>
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('replyTicketModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <form id="replyTicketForm" method="POST" action="">
        @csrf
        <div class="center-modal-body space-y-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رسالة الرد *</label>
            <textarea name="message" class="form-input w-full text-sm font-cairo h-32" placeholder="اكتب ردك هنا..." required></textarea>
          </div>
        </div>

        <div class="center-modal-footer">
          <button class="btn-ghost" type="button" onclick="closeCenterModal('replyTicketModal')">إلغاء</button>
          <button class="btn-primary" type="submit">
            إرسال الرد
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/center-sidebar.js') }}"></script>
  <script>
    function openReplyTicketModal(ticketId, ticketSubject) {
      const form = document.getElementById('replyTicketForm');
      form.action = `/center/support/${ticketId}/reply`;
      document.getElementById('replyTicketSubjectTitle').innerText = ticketSubject || '';
      openCenterModal('replyTicketModal');
    }
  </script>
</body>
</html>
