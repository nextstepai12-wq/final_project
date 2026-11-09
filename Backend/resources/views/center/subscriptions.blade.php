<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>الاشتراك والباقات الأكاديمية | مركز التدريب — NextStep AI</title>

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
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="subscriptions"></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            الاشتراك السنوي النشط • باقة التميز الأكاديمي المعتمدة
          </div>
          <div class="flex items-center gap-3">
            <a href="{{ route('center.billing') }}" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">receipt_long</span>
              إدارة الفواتير والمدفوعات
            </a>
            <button onclick="openCenterModal('upgradePlanModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">upgrade</span>
              ترقية الباقة
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">الاشتراك والباقات الأكاديمية</h1>
        <p class="dash-hero-subtitle">
          إدارة خطة اشتراك المركز، متابعة استهلاك الموارد وسعة الدورات، والتحكم بالترقية للحصول على سعات غير محدودة وأدوات ذكاء اصطناعي متقدمة.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">الباقة الحالية:</span>
            <span class="hero-pill-val font-bold text-cyan-300">التميز الأكاديمي (Pro)</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">الدورات النشطة:</span>
            <span class="hero-pill-val font-poppins">24 / 30 دورة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">عدد الطلاب المسموح:</span>
            <span class="hero-pill-val text-emerald-300">غير محدود ∞</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">تاريخ التجديد القادم:</span>
            <span class="hero-pill-val font-poppins">15 تشرين ثاني 2025</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">حالة الاشتراك الحالي</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">workspace_premium</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big text-2xl font-bold">نشط ومفعل</span>
            <span class="kpi-trend-badge kpi-trend-mint">سنوي (توفير 20%)</span>
          </div>
          <div class="kpi-footer-note">باقة التميز الأكاديمي الشاملة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">سعة الدورات النشطة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">menu_book</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">24</span>
            <span class="kpi-trend-badge kpi-trend-blue">متبقي 6 دورات</span>
          </div>
          <div class="kpi-footer-note">من إجمالي 30 دورة نشطة متاحة بالباقة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">رصيد الترويج الشهري</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">campaign</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">2</span>
            <span class="kpi-trend-badge kpi-trend-mint">من أصل 4 أرصدة</span>
          </div>
          <div class="kpi-footer-note">يتجدد في الأول من كل شهر ميلادي</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">استهلاك الذكاء الاصطناعي AI</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">smart_toy</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">8,450</span>
            <span class="kpi-trend-badge kpi-trend-blue">84.5% مستهلك</span>
          </div>
          <div class="kpi-footer-note">من 10,000 استعلام تحليل وتوصية مهنية</div>
        </div>
      </section>

      <!-- 3. لوحة مراقبة استهلاك الموارد (Resource Quota Monitor) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
          <div>
            <h2 class="text-base font-bold text-slate-900">مراقبة استهلاك الموارد والباقة الحالية</h2>
            <p class="text-xs text-slate-500 mt-0.5">تفاصيل السعة المستخدمة والمتبقية لمركزك التدريبي خلال دورة الفوترة الحالية.</p>
          </div>
          <button onclick="openCenterModal('cancelPlanModal')" class="text-xs font-bold text-slate-400 hover:text-rose-600 transition-colors">
            إلغاء الاشتراك أو التراجع للباقة المجانية
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
          <!-- دورات نشطة -->
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
            <div class="flex justify-between items-center mb-2">
              <span class="text-xs font-bold text-slate-700">الدورات النشطة</span>
              <span class="text-xs font-bold text-blue-600 font-poppins">80%</span>
            </div>
            <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden mb-2">
              <div class="h-full bg-blue-600 rounded-full" style="width: 80%;"></div>
            </div>
            <div class="text-[11px] text-slate-500">24 دورة مستخدمة من 30 دورة</div>
          </div>

          <!-- الطلاب والمسجلين -->
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
            <div class="flex justify-between items-center mb-2">
              <span class="text-xs font-bold text-slate-700">سعة المتدربين</span>
              <span class="text-xs font-bold text-emerald-600 font-poppins">غير محدود ∞</span>
            </div>
            <div class="w-full h-2 bg-emerald-100 rounded-full overflow-hidden mb-2">
              <div class="h-full bg-emerald-500 rounded-full" style="width: 100%;"></div>
            </div>
            <div class="text-[11px] text-slate-500">2,840 طالب نشط ومسجل حالياً</div>
          </div>

          <!-- فريق العمل والمدربين -->
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
            <div class="flex justify-between items-center mb-2">
              <span class="text-xs font-bold text-slate-700">حسابات فريق العمل</span>
              <span class="text-xs font-bold text-purple-600 font-poppins">60%</span>
            </div>
            <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden mb-2">
              <div class="h-full bg-purple-600 rounded-full" style="width: 60%;"></div>
            </div>
            <div class="text-[11px] text-slate-500">6 أعضاء مفعلين من أصل 10 مقاعد</div>
          </div>

          <!-- الشهادات الرقمية المشفرة -->
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
            <div class="flex justify-between items-center mb-2">
              <span class="text-xs font-bold text-slate-700">إصدار الشهادات QR</span>
              <span class="text-xs font-bold text-cyan-600 font-poppins">غير محدود ∞</span>
            </div>
            <div class="w-full h-2 bg-cyan-100 rounded-full overflow-hidden mb-2">
              <div class="h-full bg-cyan-500 rounded-full" style="width: 100%;"></div>
            </div>
            <div class="text-[11px] text-slate-500">3,890 شهادة صادرة وموثقة</div>
          </div>
        </div>
      </section>

      <!-- 4. مفتاح الفوترة ومقارنة الباقات (Pricing Plans & Toggle) -->
      <section class="mt-2">
        <div class="text-center max-w-xl mx-auto mb-8">
          <h2 class="text-xl font-bold text-slate-900 mb-2">باقات وخطط اشتراك المراكز التدريبية</h2>
          <p class="text-xs text-slate-500 mb-6">اختر الباقة المناسبة لحجم ونشاط مركزك التدريبي، مع إمكانية الترقية أو التبديل في أي وقت.</p>

          <!-- Toggle سنوي / شهري -->
          <div class="inline-flex items-center gap-3 p-1.5 rounded-full bg-slate-100 border border-slate-200/80">
            <button class="px-5 py-2 rounded-full text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors" onclick="showCenterToast('تم استعراض الأسعار الشهرية', 'info')">
              الدفع الشهري
            </button>
            <button class="px-5 py-2 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm flex items-center gap-1.5">
              <span>الدفع السنوي</span>
              <span class="px-2 py-0.5 rounded-full bg-cyan-400 text-slate-950 text-[10px] font-bold">توفير 20%</span>
            </button>
          </div>
        </div>

        <!-- بطاقات الباقات الثلاث -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          <!-- Tier 1: Basic -->
          <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-all">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">للمراكز الناشئة</span>
                <span class="material-symbols-outlined text-slate-400">rocket</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-1">باقة الانطلاق</h3>
              <p class="text-xs text-slate-500 mb-5">تجربة مجانية للمراكز والمدربين المستقلين لبدء نشر الدورات.</p>
              
              <div class="mb-6 pb-6 border-b border-slate-100">
                <span class="text-3xl font-bold font-poppins text-slate-900">مجاناً</span>
                <span class="text-xs text-slate-500 mr-2">دائماً بدون رسوم</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-700 mb-6">
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  حد أقصى 3 دورات تدريبية نشطة
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  حتى 100 متدرب كحد أقصى
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  إصدار شهادات إتمام أساسية
                </li>
                <li class="flex items-center gap-2 text-slate-400">
                  <span class="material-symbols-outlined text-slate-300 text-[18px]">cancel</span>
                  بدون رصيد ترويجي شهري
                </li>
                <li class="flex items-center gap-2 text-slate-400">
                  <span class="material-symbols-outlined text-slate-300 text-[18px]">cancel</span>
                  بدون توصيات الذكاء الاصطناعي
                </li>
              </ul>
            </div>

            <button class="w-full py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors" onclick="openCenterModal('cancelPlanModal')">
              الرجوع للباقة المجانية
            </button>
          </div>

          <!-- Tier 2: Pro (Active Plan) -->
          <div class="bg-white rounded-2xl border-2 border-blue-600 p-6 shadow-lg flex flex-col justify-between relative">
            <div class="absolute -top-3 right-6 px-3 py-1 rounded-full bg-blue-600 text-white text-[11px] font-bold shadow-md flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">star</span>
              باقتك الحالية المفعلة
            </div>

            <div>
              <div class="flex items-center justify-between mb-4 mt-2">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">الأكثر شعبية</span>
                <span class="material-symbols-outlined text-blue-600">workspace_premium</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-1">التميز الأكاديمي (Pro)</h3>
              <p class="text-xs text-slate-500 mb-5">الحل المتكامل للمراكز والمعاهد المعتمدة الساعية للتوسع.</p>
              
              <div class="mb-6 pb-6 border-b border-slate-100 flex items-baseline">
                <span class="text-3xl font-bold font-poppins text-blue-600">1,490</span>
                <span class="text-xs font-bold text-slate-700 font-cairo mr-1">ر.س / سنوياً</span>
                <span class="text-[11px] text-slate-400 mr-auto line-through">1,800 ر.س</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-700 mb-6">
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  حتى 30 دورة تدريبية نشطة متزامنة
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  عدد طلاب ومتدربين غير محدود (Unlimited)
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  4 حملات ترويجية مجانية شهرياً
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  محرك توصيات الذكاء الاصطناعي NextStep AI
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  شهادات رقمية مشفرة بـ QR متوافقة مع TVTC
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  إدارة فريق العمل حتى 10 أعضاء ومدربين
                </li>
              </ul>
            </div>

            <div class="w-full py-2.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold text-center border border-blue-200">
              باقتك النشطة حالياً (صالحة حتى تشرين ثاني 2025)
            </div>
          </div>

          <!-- Tier 3: Enterprise -->
          <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-all">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-purple-50 text-purple-700">للمؤسسات الكبرى</span>
                <span class="material-symbols-outlined text-purple-600">corporate_fare</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-1">المؤسسات والجامعات</h3>
              <p class="text-xs text-slate-500 mb-5">حلول سحابية مخصصة للجامعات، الهيئات، وشبكات المعاهد الكبرى.</p>
              
              <div class="mb-6 pb-6 border-b border-slate-100 flex items-baseline">
                <span class="text-3xl font-bold font-poppins text-purple-600">3,990</span>
                <span class="text-xs font-bold text-slate-700 font-cairo mr-1">ر.س / سنوياً</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-700 mb-6">
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  دورات وبرامج تدريبية غير محدودة
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  ربط برمجي كامل API مع أنظمة LMS الداخلية
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  نطاق مخصص (Custom Domain & White Label)
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  15 حملة ترويجية شهرية مدعومة
                </li>
                <li class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                  مدير حساب مخصص ودعم فني على مدار الساعة VIP
                </li>
              </ul>
            </div>

            <button class="w-full py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold shadow-md transition-colors flex items-center justify-center gap-2" onclick="openCenterModal('upgradePlanModal')">
              <span class="material-symbols-outlined text-[16px]">upgrade</span>
              الترقية إلى باقة المؤسسات
            </button>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. النوافذ المنبثقة: الترقية وإلغاء الاشتراك (Modals)
       ====================================================================== -->
  <!-- modal 1: Upgrade Plan -->
  <div class="center-modal-backdrop hidden" id="upgradePlanModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-purple-600">corporate_fare</span>
          الترقية إلى باقة المؤسسات والجامعات
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('upgradePlanModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <p class="text-xs text-slate-600 leading-relaxed">
          ستحصل على وصول غير محدود للدورات والطلاب، ربط برمجي API، ونطاق مخصص لمركزك مع دعم استشاري مباشر من فريق NextStep AI.
        </p>

        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
          <div class="flex justify-between text-xs">
            <span class="text-slate-500">سعر الباقة السنوي:</span>
            <span class="font-bold text-slate-800 font-poppins">3,990 ر.س</span>
          </div>
          <div class="flex justify-between text-xs">
            <span class="text-slate-500">رصيد اشتراكك الحالي المتبقي (خصم):</span>
            <span class="font-bold text-emerald-600 font-poppins">- 820 ر.س</span>
          </div>
          <div class="border-t border-slate-200 pt-2 flex justify-between text-xs font-bold">
            <span class="text-slate-900">المبلغ المستحق للدفع اليوم:</span>
            <span class="text-blue-600 font-poppins text-sm">3,170 ر.س</span>
          </div>
        </div>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('upgradePlanModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تمت ترقية الباقة بنجاح! مرحباً بك في باقة المؤسسات.', 'success'); closeCenterModal('upgradePlanModal');">
          تأكيد الترقية والدفع
        </button>
      </div>
    </div>
  </div>

  <!-- modal 2: Cancel Plan -->
  <div class="center-modal-backdrop hidden" id="cancelPlanModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title text-rose-600">
          <span class="material-symbols-outlined text-rose-600">warning</span>
          إلغاء الاشتراك
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('cancelPlanModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-3">
        <p class="text-xs text-slate-600 leading-relaxed">
          هل أنت متأكد من رغبتك في إلغاء الاشتراك بباقة التميز الأكاديمي؟ عند الإلغاء ستفقد ميزات:
        </p>
        <ul class="text-xs text-slate-600 space-y-1.5 list-disc list-inside bg-rose-50/50 p-3 rounded-xl border border-rose-100">
          <li>نشر أكثر من 3 دورات نشطة.</li>
          <li>رصيد الحملات الترويجية الشهرية.</li>
          <li>محرك توصيات الذكاء الاصطناعي وخوارزميات التوظيف.</li>
        </ul>
        <p class="text-[11px] text-slate-400">ستظل باقتك الحالية فعالة حتى تاريخ انتهاء الفترة المدفوعة: 15 تشرين ثاني 2025.</p>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('cancelPlanModal')">التراجع</button>
        <button class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition-colors" onclick="showCenterToast('تم تسجيل طلب إلغاء التجديد التلقائي بنجاح.', 'info'); closeCenterModal('cancelPlanModal');">
          تأكيد إلغاء التجديد
        </button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
