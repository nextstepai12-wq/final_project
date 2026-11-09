<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>الإعدادات وإدارة الفريق | مركز التدريب — NextStep AI</title>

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
              <span class="name">{{ $center->name }}</span>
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
                <div class="name">{{ $center->name }}</div>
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
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="settings" data-center-name="{{ $center->name }}" data-center-status="{{ $center->status ?? 'active' }}" data-student-count="" data-course-count=""></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            لوحة التحكم والإعدادات المتقدمة • إدارة الصلاحيات والأمان
          </div>
          <div class="flex items-center gap-3">
            @centerCan('team.invite')
            <button onclick="openCenterModal('inviteTeamModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">person_add</span>
              دعوة عضو جديد
            </button>
            @endcenterCan
            <button type="button" onclick="switchSettingsTab('profileTab')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">save</span>
              حفظ التغييرات
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">إعدادات المركز وإدارة فريق العمل</h1>
        <p class="dash-hero-subtitle">
          إدارة بيانات المركز الرسمية، ضبط صلاحيات المدربين والمشرفين، مراقبة سجلات الأمان والتحقق بخطوتين، والربط البرمجي مع أنظمة المنصة.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">فريق العمل:</span>
            <span class="hero-pill-val font-poppins text-cyan-300">{{ number_format($teamMemberCount) }} أعضاء مرتبطين</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">مستويات الصلاحية:</span>
            <span class="hero-pill-val">حسب أدوار المستخدمين</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">التحقق بخطوتين:</span>
            <span class="hero-pill-val text-emerald-300">غير متاح</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">آخر نشاط مسجل:</span>
            <span class="hero-pill-val font-poppins">غير متاح</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">أعضاء الفريق النشطين</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">group</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($teamMemberCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">مستخدمون مرتبطون بهذا المركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مستوى أمان الحساب</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">shield</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big text-2xl font-bold">—</span>
            <span class="kpi-trend-badge kpi-trend-mint">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا توجد بيانات قياس أمان في قاعدة البيانات</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">عمليات تسجيل الدخول (30 يوم)</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">login</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-mint">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد سجل دخول مرتبط بصفحة المركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مفاتيح الربط البرمجي API</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">api</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big text-2xl font-bold">—</span>
            <span class="kpi-trend-badge kpi-trend-blue">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد جدول مفاتيح API للمركز</div>
        </div>
      </section>

      <!-- 3. التبويبات الرئيسية للإعدادات (Settings Tabs) -->
      <div class="flex items-center gap-2 border-b border-slate-200 pb-3">
        <button id="tabBtn1" onclick="switchSettingsTab('profileTab')" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm flex items-center gap-2 transition-all">
          <span class="material-symbols-outlined text-[16px]">domain</span>
          بيانات المركز الرسمية
        </button>
        @centerCan('team.view')
        <button id="tabBtn2" onclick="switchSettingsTab('teamTab')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 flex items-center gap-2 transition-all">
          <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
          فريق العمل والصلاحيات ({{ $teamMemberCount }})
        </button>
        @endcenterCan
        @centerCan('settings.update')
        <button id="tabBtn3" onclick="switchSettingsTab('securityTab')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 flex items-center gap-2 transition-all">
          <span class="material-symbols-outlined text-[16px]">security</span>
          الأمان والربط البرمجي API
        </button>
        @endcenterCan
      </div>

      <!-- Tab 1: بيانات المركز الرسمية -->
      <section id="profileTab" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600">apartment</span>
          المعلومات القانونية وجهات الاتصال
        </h2>

        <form method="POST" action="{{ route('center.settings.update') }}" class="space-y-5">
          @csrf
          @method('PATCH')
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">الاسم القانوني للمركز (عربي)</label>
              <input name="name" type="text" class="form-input w-full text-sm font-cairo" value="{{ $center->name }}" required>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">اسم المركز بالإنجليزية (Legal Name)</label>
              <input type="text" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات">
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">رقم السجل التجاري (CR)</label>
              <input type="text" class="form-input w-full text-sm font-poppins bg-slate-50" readonly value="غير متاح في قاعدة البيانات">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">رقم ترخيص التدريب TVTC</label>
              <input type="text" class="form-input w-full text-sm font-poppins bg-slate-50" readonly value="{{ $center->license_number ?? 'غير متاح' }}">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">الرقم الضريبي ZATCA</label>
              <input type="text" class="form-input w-full text-sm font-poppins bg-slate-50" readonly value="غير متاح في قاعدة البيانات">
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">البريد الإلكتروني الرسمي للتواصل</label>
              <input name="email" type="email" class="form-input w-full text-sm font-poppins" value="{{ $center->email ?? '' }}">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">رقم الهاتف الموحد / واتساب الأعمال</label>
              <input name="phone" type="tel" class="form-input w-full text-sm font-poppins" value="{{ $center->phone ?? '' }}">
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">المدينة والعنوان الوطني</label>
              <input name="city" type="hidden" value="{{ $center->city ?? '' }}">
              <input name="address" type="text" class="form-input w-full text-sm font-cairo" value="{{ $center->address ?? '' }}" placeholder="{{ $center->city ?? 'المدينة' }}">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">الموقع الإلكتروني الرسمي</label>
              <input name="website" type="url" class="form-input w-full text-sm font-poppins" value="{{ $center->website ?? '' }}">
            </div>
          </div>

          <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" class="btn-primary text-xs h-10 px-6 flex items-center gap-2">
              <span class="material-symbols-outlined text-[18px]">save</span>
              حفظ التحديثات
            </button>
          </div>
        </form>
      </section>

      <!-- Tab 2: فريق العمل والصلاحيات (Hidden by default, switched via JS) -->
      <section id="teamTab" class="center-table-card hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">قائمة مسؤولي ومدربي المركز (Team Members)</h2>
            <p class="text-xs text-slate-500 mt-0.5">التحكم في أدوار وصلاحيات الوصول للوحة التحكم وإدارة البرامج التدريبية.</p>
          </div>
          <button onclick="openCenterModal('inviteTeamModal')" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">person_add</span>
            دعوة عضو جديد
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>عضو الفريق</th>
                <th>الدور والصلاحية</th>
                <th>البريد الإلكتروني</th>
                <th>الهاتف</th>
                <th>تاريخ الانضمام</th>
                <th>آخر تسجيل دخول</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($teamMembers as $member)
                @php $initials = collect(preg_split('/\s+/', trim($member->name)))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode(''); @endphp
                <tr>
                  <td><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">{{ $initials ?: '؟' }}</div><div><div class="font-bold text-slate-900 text-sm">{{ $member->name }}</div><div class="text-[11px] text-slate-400">{{ $member->role ?? 'عضو فريق' }}</div></div></div></td>
                  <td><span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">{{ $member->role ?? 'غير محدد' }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-700">{{ $member->email }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">غير متاح</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ $member->created_at }}</span></td>
                  <td><span class="text-xs font-bold text-slate-500">{{ $member->last_active_at ?? 'غير متاح' }}</span></td>
                  <td><span class="status-badge status-badge-active">مرتبط</span></td>
                  <td><span class="text-xs text-slate-400 font-bold">بيانات فعلية</span></td>
                </tr>
              @empty
                <tr><td colspan="8" class="p-6 text-center text-slate-500">لا يوجد أعضاء مرتبطون بهذا المركز في قاعدة البيانات.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <!-- Tab 3: الأمان والتكامل البرمجي API (Hidden by default) -->
      <section id="securityTab" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hidden space-y-6">
        <div>
          <h2 class="text-base font-bold text-slate-900 mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">lock</span>
            إعدادات الأمان وتسجيل الدخول
          </h2>
          <p class="text-xs text-slate-500 mb-4">حماية حساب المركز وبيانات الطلاب عبر التحقق الثنائي وإدارة الجلسات.</p>

          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">verified_user</span>
              </span>
              <div>
                <h4 class="text-xs font-bold text-slate-900">التحقق الثنائي بخطوتين (2FA)</h4>
                <p class="text-[11px] text-slate-500">إلزام إرسال رمز تحقق عبر تطبيق المصادقة أو رسالة SMS عند الدخول.</p>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">غير متاح في قاعدة البيانات</span>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
          <h2 class="text-base font-bold text-slate-900 mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">key</span>
            مفاتيح التكامل البرمجي (NextStep AI API Keys)
          </h2>
          <p class="text-xs text-slate-500 mb-4">استخدم مفاتيح الـ API لربط بوابة التدريب بأنظمة الـ LMS الخارجية أو قواعد بيانات المركز.</p>

          <div class="space-y-3">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row justify-between sm:items-center gap-3">
              <div>
                <div class="text-xs font-bold text-slate-900 mb-1">Production Live Key (البيئة الحية)</div>
                <div class="font-poppins text-xs text-slate-600 bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                  غير متاح — لا يوجد جدول مفاتيح API
                </div>
              </div>
              <span class="text-xs text-slate-400 font-bold">غير متاح</span>
            </div>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. نافذة منبثقة: دعوة عضو جديد (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="inviteTeamModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">person_add</span>
          دعوة عضو جديد لفريق العمل
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('inviteTeamModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">الاسم الكامل للمدرب أو المسؤول</label>
          <input class="form-input w-full text-sm font-cairo" placeholder="مثال: م. فهد العتيبي" type="text"/>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">البريد الإلكتروني المهني</label>
          <input class="form-input w-full text-sm font-poppins" placeholder="fahad@futurepioneers.edu.sa" type="email"/>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">الدور ومستوى الصلاحية</label>
          <select class="form-input w-full text-sm font-cairo">
            <option>مدرب معتمد (إدارة الدورات المخصصة له فقط)</option>
            <option>مشرف أكاديمي (إدارة كافة الدورات والشهادات)</option>
            <option>مسؤول مالي (استعراض الفواتير والاشتراكات)</option>
            <option>مدير عام (صلاحيات كاملة للوحة التحكم)</option>
          </select>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">رقم الجوال (للمصادقة الثنائية 2FA)</label>
          <input class="form-input w-full text-sm font-poppins" placeholder="+966 5X XXX XXXX" type="tel"/>
        </div>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('inviteTeamModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تم إرسال دعوة الانضمام ورابط التفعيل بنجاح!', 'success'); closeCenterModal('inviteTeamModal');">
          إرسال الدعوة
        </button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
  <script>
    function switchSettingsTab(tabId) {
      document.getElementById('profileTab').classList.add('hidden');
      document.getElementById('teamTab').classList.add('hidden');
      document.getElementById('securityTab').classList.add('hidden');

      document.getElementById('tabBtn1').className = 'px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 flex items-center gap-2 transition-all';
      document.getElementById('tabBtn2').className = 'px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 flex items-center gap-2 transition-all';
      document.getElementById('tabBtn3').className = 'px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 flex items-center gap-2 transition-all';

      document.getElementById(tabId).classList.remove('hidden');

      if (tabId === 'profileTab') {
        document.getElementById('tabBtn1').className = 'px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm flex items-center gap-2 transition-all';
      } else if (tabId === 'teamTab') {
        document.getElementById('tabBtn2').className = 'px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm flex items-center gap-2 transition-all';
      } else if (tabId === 'securityTab') {
        document.getElementById('tabBtn3').className = 'px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm flex items-center gap-2 transition-all';
      }
    }
  </script>
</body>
</html>
