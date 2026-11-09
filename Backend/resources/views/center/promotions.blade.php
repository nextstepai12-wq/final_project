<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>الترويج والظهور المميز | مركز التدريب — NextStep AI</title>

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
      data-active="promotions"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
      data-course-count="{{ $sidebarCourseCount }}"
    ></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            محرك الترويج الذكي • الحملات المسجلة للمركز
          </div>
          <div class="flex items-center gap-3">
            <button onclick="openCenterModal('newCampaignModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">rocket_launch</span>
              بدء حملة ترويجية جديدة
            </button>
            <button onclick="openCenterModal('buyCreditsModal')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
              شحن رصيد ترويجي
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">الترويج والإعلانات والظهور المميز</h1>
        <p class="dash-hero-subtitle">
          ارفع معدل تسجيل الطلاب وظهور برامجك التدريبية في صدارة توصيات الذكاء الاصطناعي وبطاقات الدورات المقترحة على منصة NextStep AI.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">الرصيد المتاح:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($activePromotionCount) }} حملة نشطة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">مرات الظهور الكلية:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($promotionCount) }} حملة مسجلة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">النقرات المباشرة:</span>
            <span class="hero-pill-val font-poppins">غير متاح</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">العائد على الإعلان:</span>
            <span class="hero-pill-val font-poppins">غير متاح</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مرات الظهور المميز (Impressions)</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">visibility</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($promotionCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-up">حملة مسجلة</span>
          </div>
          <div class="kpi-footer-note">في صدارة نتائج وتوصيات الذكاء الاصطناعي</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">النقرات المؤكدة (Clicks)</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">ads_click</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-blue">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا توجد بيانات نقرات مرتبطة بالحملات</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">المسجلون عبر الحملات (Conversions)</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">how_to_reg</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-mint">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا توجد بيانات تسجيل مرتبطة بالحملات</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">العائد المالي المحقق (Revenue)</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">monetization_on</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-mint">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا توجد بيانات مبيعات مرتبطة بالحملات</div>
        </div>
      </section>

      <!-- 3. لوحة الرصيد وأماكن الظهور (Credit & Placements Bento) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- رصيد الباقة -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">stars</span>
                </span>
                <h3 class="text-base font-bold text-slate-900">رصيد المنشورات الترويجية</h3>
              </div>
              <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">باقة التميز</span>
            </div>
            <div class="my-3">
              <div class="flex items-baseline gap-2">
                <span class="text-4xl font-bold font-poppins text-blue-600">{{ number_format($activePromotionCount) }}</span>
                <span class="text-sm text-slate-500 font-medium">حملة نشطة من قاعدة البيانات</span>
              </div>
              <p class="text-xs text-slate-500 mt-2">لا يوجد جدول أرصدة ترويجية مستقل في قاعدة البيانات.</p>
            </div>
          </div>
          <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button onclick="openCenterModal('buyCreditsModal')" class="btn-primary flex-1 text-xs h-10 flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]">add_circle</span>
              لا توجد بيانات أسعار الأرصدة
            </button>
          </div>
        </div>

        <!-- أماكن الظهور الأكثر فاعلية -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="text-base font-bold text-slate-900">أماكن الظهور المتاحة ومعدل التفاعل</h3>
              <p class="text-xs text-slate-500 mt-0.5">يتم عرض دورتك عبر خوارزميات التوصية الذكية بناءً على رغبات واهتمامات المتدربين.</p>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div class="p-4 rounded-xl border-2 border-blue-500/30 bg-blue-50/30 relative">
              <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-blue-600 text-2xl">recommend</span>
                <span class="text-[11px] font-bold px-2 py-0.5 bg-blue-600 text-white rounded-md">الأعلى تحويلاً</span>
              </div>
              <h4 class="text-xs font-bold text-slate-900 mb-1">صدارة توصيات الذكاء الاصطناعي</h4>
              <p class="text-[11px] text-slate-500 mb-2">تظهر دورتك كأول اقتراح للطالب عند فحص مساره المهني.</p>
              <div class="text-[11px] font-bold text-blue-700 font-poppins">بيانات التفاعل غير متاحة</div>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
              <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-emerald-600 text-2xl">view_carousel</span>
                <span class="text-[11px] font-bold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-md">شريط رئيسي</span>
              </div>
              <h4 class="text-xs font-bold text-slate-900 mb-1">شريط الصفحة الرئيسية المميز</h4>
              <p class="text-[11px] text-slate-500 mb-2">مكان ظهور ترويجي متاح حسب إعدادات المنصة.</p>
              <div class="text-[11px] font-bold text-emerald-700 font-poppins">بيانات التفاعل غير متاحة</div>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
              <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-purple-600 text-2xl">mark_email_read</span>
                <span class="text-[11px] font-bold px-2 py-0.5 bg-purple-100 text-purple-800 rounded-md">بريد مباشر</span>
              </div>
              <h4 class="text-xs font-bold text-slate-900 mb-1">النشرة البريدية الذكية</h4>
              <p class="text-[11px] text-slate-500 mb-2">إرسال مخصص للطلاب المهتمين بمجال الدورة تحديداً.</p>
              <div class="text-[11px] font-bold text-purple-700 font-poppins">بيانات التفاعل غير متاحة</div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. جدول الحملات الترويجية والتحليلات (Data Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">سجل الحملات الترويجية المباشرة</h2>
            <p class="text-xs text-slate-500 mt-0.5">متابعة دقيقة لكل حملة: مرات الظهور، معدل النقر، التسجيلات المؤكدة، والعائد المالي.</p>
          </div>
          <div class="flex items-center gap-2">
            <button onclick="openCenterModal('newCampaignModal')" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]">add</span>
              حملة جديدة
            </button>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>الدورة والحملة الترويجية</th>
                <th>مكان الظهور</th>
                <th>فترة الحملة</th>
                <th>مرات الظهور</th>
                <th>النقرات (CTR)</th>
                <th>المسجلون الجدد</th>
                <th>الإيرادات (ر.س)</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($promotions as $promotion)
                <tr>
                  <td>
                    <div class="font-bold text-slate-900 text-sm">{{ $promotion->course_title ?? $promotion->title }}</div>
                    <div class="text-xs text-slate-500">{{ $promotion->description ?? 'حملة ترويجية للمركز' }}</div>
                  </td>
                  <td><span class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg"><span class="material-symbols-outlined text-[14px]">campaign</span>حملة ترويجية</span></td>
                  <td><span class="text-xs font-poppins text-slate-600">{{ $promotion->starts_at ?? 'غير محدد' }} - {{ $promotion->ends_at ?? 'غير محدد' }}</span></td>
                  <td><span class="font-poppins font-bold text-slate-400">غير متاح</span></td>
                  <td><span class="font-poppins font-bold text-slate-400">غير متاح</span></td>
                  <td><span class="font-poppins font-bold text-slate-400">غير متاح</span></td>
                  <td><span class="font-poppins font-bold text-slate-400">غير متاح</span></td>
                  <td><span class="status-badge {{ $promotion->status === 'active' ? 'status-badge-active' : 'status-badge-review' }}">{{ $promotion->status }}</span></td>
                  <td><a class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600" title="فتح رابط الحملة" href="{{ $promotion->call_to_action_url ?: '#' }}"><span class="material-symbols-outlined text-[18px]">open_in_new</span></a></td>
                </tr>
              @empty
                <tr><td colspan="9" class="p-6 text-center text-slate-500">لا توجد حملات ترويجية لهذا المركز في قاعدة البيانات.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- تذييل الجدول -->
        <div class="table-pagination-footer">
          <div class="text-xs text-slate-500">
            عرض <span class="font-bold text-slate-800 font-poppins">1 - {{ $promotions->count() }}</span> من أصل <span class="font-bold text-slate-800 font-poppins">{{ $promotions->count() }}</span> حملات ترويجية
          </div>
          <div class="pagination-buttons">
            <button class="pagination-btn disabled">السابق</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn disabled">التالي</button>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. النوافذ المنبثقة: بدء حملة وشراء رصيد (Modals)
       ====================================================================== -->
  <!-- modal 1: New Campaign -->
  <div class="center-modal-backdrop hidden" id="newCampaignModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">rocket_launch</span>
          بدء حملة ترويجية جديدة
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('newCampaignModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">اختر الدورة المراد ترويجها</label>
          <select class="form-input w-full text-sm">
            <option>معسكر هندسة الذكاء الاصطناعي</option>
            <option>تطوير تطبيقات الويب Full-Stack</option>
            <option>تحليل البيانات الضخمة Python & PowerBI</option>
            <option>الأمن السيبراني ISO 27001</option>
            <option>إدارة المشاريع الاحترافية PMP</option>
          </select>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">مكان الظهور المستهدف</label>
          <select class="form-input w-full text-sm">
            <option>صدارة توصيات خوارزميات NextStep AI (أعلى تحويل)</option>
            <option>الشريط الرئيسي للمنصة (الوصول الواسع)</option>
            <option>النشرة البريدية المخصصة للمهتمين</option>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">تاريخ البدء</label>
            <input class="form-input w-full text-sm" type="date"/>
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">مدة الحملة</label>
            <select class="form-input w-full text-sm">
              <option>أسبوع واحد (1 رصيد)</option>
              <option>أسبوعان (2 رصيد)</option>
              <option>شهر كامل (4 أرصدة)</option>
            </select>
          </div>
        </div>

        <div class="p-3.5 bg-blue-50 border border-blue-100 rounded-xl flex items-center gap-3">
          <span class="material-symbols-outlined text-blue-600">info</span>
          <p class="text-xs text-blue-800">
            سيتم خصم 1 رصيد ترويجي من رصيدك المتاح (المتبقي: 2 أرصدة). الحملة تبدأ فوراً بعد المراجعة الآلية.
          </p>
        </div>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('newCampaignModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تم إطلاق الحملة الترويجية بنجاح!', 'success'); closeCenterModal('newCampaignModal');">
          تأكيد وإطلاق الحملة
        </button>
      </div>
    </div>
  </div>

  <!-- modal 2: Buy Credits -->
  <div class="center-modal-backdrop hidden" id="buyCreditsModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">add_shopping_cart</span>
          شحن رصيد الحملات الترويجية
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('buyCreditsModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <p class="text-xs text-slate-500">اختر عدد الأرصدة الإضافية التي ترغب في شرائها لإبراز دوراتك أمام الطلاب:</p>
        
        <div class="space-y-2.5">
          <label class="flex items-center justify-between p-3.5 rounded-xl border-2 border-blue-600 bg-blue-50/50 cursor-pointer">
            <div class="flex items-center gap-3">
              <input type="radio" name="creditPack" checked class="text-blue-600 focus:ring-blue-500">
              <div>
                <div class="text-xs font-bold text-slate-900">باقة الانطلاق (2 رصيد ترويجي)</div>
                <div class="text-[11px] text-slate-500">صالحة لمدة 6 أشهر</div>
              </div>
            </div>
            <span class="font-poppins font-bold text-blue-600 text-sm">350 ر.س</span>
          </label>

          <label class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer">
            <div class="flex items-center gap-3">
              <input type="radio" name="creditPack" class="text-blue-600 focus:ring-blue-500">
              <div>
                <div class="text-xs font-bold text-slate-900">باقة النمو والتميز (5 أرصدة - توفير 15%)</div>
                <div class="text-[11px] text-slate-500">صالحة لمدة سنة كاملة</div>
              </div>
            </div>
            <span class="font-poppins font-bold text-emerald-600 text-sm">750 ر.س</span>
          </label>

          <label class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer">
            <div class="flex items-center gap-3">
              <input type="radio" name="creditPack" class="text-blue-600 focus:ring-blue-500">
              <div>
                <div class="text-xs font-bold text-slate-900">باقة المؤسسات الكبرى (12 رصيد - توفير 25%)</div>
                <div class="text-[11px] text-slate-500">وصول دائم ودعم تسويقي مخصص</div>
              </div>
            </div>
            <span class="font-poppins font-bold text-purple-600 text-sm">1,600 ر.س</span>
          </label>
        </div>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('buyCreditsModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تم شراء الرصيد بنجاح وإضافته إلى محفظتك!', 'success'); closeCenterModal('buyCreditsModal');">
          متابعة الدفع
        </button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
