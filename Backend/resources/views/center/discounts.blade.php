<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إدارة العروض والخصومات | مركز التدريب — NextStep AI</title>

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
      data-active="discounts"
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
            حملات الترويج والعروض النشطة • الربع السنوي الرابع 2024
          </div>
          <div class="flex items-center gap-3">
            @centerCan('discounts.create')
            <button onclick="openCenterModal('newCouponModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">add_circle</span>
              إنشاء كوبون جديد
            </button>
            @endcenterCan
            <button onclick="exportCenterData('csv', 'سجل_كوبونات_الخصم_والعروض')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">download</span>
              تصدير التقرير
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">إدارة العروض والخصومات والكوبونات</h1>
        <p class="dash-hero-subtitle">
          تحكم بحملات التخفيضات والكوبونات الترويجية، راقب معدلات الاستخدام، وارفع مبيعات الدورات عبر استراتيجيات التسويق الذكية من NextStep AI.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">الكوبونات النشطة:</span>
            <span class="hero-pill-val">{{ number_format($activeDiscountCount) }} كوبونات فعالة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">إجمالي الاستخدامات:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($discountUsageCount) }} استخدام</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">المبيعات الناتجة:</span>
            <span class="hero-pill-val font-poppins">غير متاح</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">متوسط نسبة الخصم:</span>
            <span class="hero-pill-val font-poppins">{{ $averageDiscountAmount !== null ? $averageDiscountAmount : 'غير متاح' }}</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">الكوبونات النشطة حالياً</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">confirmation_number</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($activeDiscountCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">من أصل {{ number_format($discountCount) }}</span>
          </div>
          <div class="kpi-footer-note">من أصل {{ number_format($discountCount) }} كوبون</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">المبيعات المدفوعة بالعروض</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">payments</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-up">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد جدول مبيعات مرتبط بالكوبونات</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي مرات الاستخدام</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">groups</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($discountUsageCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">استخدام فعلي</span>
          </div>
          <div class="kpi-footer-note">الاستخدامات المسجلة فعلياً</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">متوسط التوفير للمتدرب</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">savings</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $averageDiscountAmount !== null ? $averageDiscountAmount : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">متوسط قيمة الخصم</span>
          </div>
          <div class="kpi-footer-note">حسب سجلات الخصومات الحالية</div>
        </div>
      </section>

      <!-- 3. شريط البحث والفلترة المتقدم (Filter & Search Bar) -->
      <section class="filter-search-container">
        <div class="filter-search-group">
          <div class="search-input-wrapper">
            <span class="material-symbols-outlined search-icon">search</span>
            <input placeholder="البحث برمز الكوبون، اسم الحملة، أو البرنامج المستهدف..." type="text" id="couponSearchInput"/>
          </div>
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
            <option>جميع الحالات (النشطة والمنتهية)</option>
            <option>نشط حالياً (6)</option>
            <option>مجدول قريباً (3)</option>
            <option>منتهي الصلاحية (5)</option>
          </select>
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
            <option>جميع أنواع الخصم</option>
            <option>نسبة مئوية (%)</option>
            <option>مبلغ مالي ثابت (ر.س)</option>
          </select>
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none hidden md:block">
            <option>جميع الدورات</option>
            <option>هندسة الذكاء الاصطناعي</option>
            <option>تطوير الويب المتكامل Full-Stack</option>
            <option>تحليل البيانات الضخمة</option>
          </select>
        </div>

        <div class="filter-actions-group">
          <span class="text-xs font-bold text-slate-500">فرز حسب:</span>
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
            <option>الأحدث إنشاءً</option>
            <option>الأعلى مبيعات</option>
            <option>الأكثر استخداماً</option>
            <option>قرب الانتهاء</option>
          </select>
        </div>
      </section>

      <!-- 4. شبكة الكوبونات النشطة المميزة (Featured Live Coupons) -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse ($discounts->where('is_active', true) as $discount)
          @php
            $usageLimit = (int) ($discount->usage_limit ?? 0);
            $usageCount = (int) ($discount->usage_count ?? 0);
            $usagePercent = $usageLimit > 0 ? min(100, round(($usageCount / $usageLimit) * 100, 1)) : null;
          @endphp
          <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
            <div class="absolute top-0 right-0 w-2 h-full bg-blue-600"></div>
            <div>
              <div class="flex items-center justify-between mb-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                  نشط
                </span>
                <span class="text-xs font-bold text-blue-600 font-poppins">{{ $discount->type === 'percentage' ? $discount->amount . '%' : $discount->amount . ' ' . ($discount->currency ?? '') }}</span>
              </div>
              <div class="flex items-center justify-between bg-slate-50 border border-slate-200/70 rounded-xl p-3 mb-3">
                <span class="font-poppins font-bold text-base text-blue-600 tracking-wider">{{ $discount->code }}</span>
                <button onclick="navigator.clipboard.writeText(@js($discount->code)); showCenterToast('تم نسخ الكوبون بنجاح!', 'success');" class="text-xs font-bold text-slate-600 hover:text-blue-600 flex items-center gap-1" type="button">
                  <span class="material-symbols-outlined text-[16px]">content_copy</span> نسخ
                </button>
              </div>
              <h3 class="text-sm font-bold text-slate-900 mb-1">{{ $discount->course_title ?? 'خصم مرتبط بالمركز' }}</h3>
              <p class="text-xs text-slate-500 mb-3">يبدأ {{ $discount->starts_at ?? 'غير محدد' }} وينتهي {{ $discount->ends_at ?? 'غير محدد' }}</p>
            </div>
            <div>
              <div class="flex justify-between items-center text-xs mb-1.5">
                <span class="text-slate-500 font-medium">الاستخدام: {{ number_format($usageCount) }}{{ $usageLimit > 0 ? ' / ' . number_format($usageLimit) : '' }}</span>
                <span class="font-bold text-blue-600 font-poppins">{{ $usagePercent !== null ? $usagePercent . '%' : 'غير محدد' }}</span>
              </div>
              <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-blue-600 rounded-full" style="width: {{ $usagePercent ?? 0 }}%;"></div></div>
            </div>
          </div>
        @empty
          <div class="md:col-span-3 rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">لا توجد كوبونات نشطة لهذا المركز في قاعدة البيانات.</div>
        @endforelse
      </div>
      <!-- 5. جدول إدارة الكوبونات والحملات الترويجية الموسع (Data Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">سجل الكوبونات والعروض الترويجية</h2>
            <p class="text-xs text-slate-500 mt-0.5">تفاصيل جميع الكوبونات النشطة، التواريخ، الإيرادات المترتبة، وحالة الاستخدام.</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-bold">إجمالي الكوبونات: {{ number_format($discountCount) }}</span>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>رمز الكوبون</th>
                <th>اسم الحملة والبرنامج المطبق</th>
                <th>قيمة الخصم</th>
                <th>معدل الاستخدام / الحد</th>
                <th>الإيرادات الناتجة (ر.س)</th>
                <th>تاريخ الانتهاء</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($discounts as $discount)
                <tr>
                  <td><span class="px-2.5 py-1 bg-blue-50 text-blue-700 font-poppins font-bold rounded-lg text-xs border border-blue-100">{{ $discount->code }}</span></td>
                  <td><div class="font-bold text-slate-900 text-sm">{{ $discount->course_title ?? 'خصم مرتبط بالمركز' }}</div><div class="text-xs text-slate-500">{{ $discount->type === 'percentage' ? 'نسبة مئوية' : 'مبلغ ثابت' }}</div></td>
                  <td><span class="font-poppins font-bold text-slate-900">{{ $discount->amount }} {{ $discount->type === 'percentage' ? '%' : ($discount->currency ?? '') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ number_format($discount->usage_count ?? 0) }}{{ $discount->usage_limit ? ' / ' . number_format($discount->usage_limit) : '' }}</span></td>
                  <td><span class="text-xs text-slate-500">غير متاح</span></td>
                  <td><span class="text-xs text-slate-600 font-poppins">{{ $discount->ends_at ?? 'غير محدد' }}</span></td>
                  <td>
                    <div class="flex items-center gap-1.5">
                      <button class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="نسخ الكوبون" type="button" onclick="navigator.clipboard.writeText(@js($discount->code)); showCenterToast('تم نسخ الكوبون بنجاح!', 'success');">
                        <span class="material-symbols-outlined text-[18px]">content_copy</span>
                      </button>
                      @centerCan('discounts.delete')
                      <form method="POST" action="{{ route('center.discounts.destroy', $discount->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكوبون؟')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="حذف الكوبون" type="submit">
                          <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                      </form>
                      @endcenterCan
                    </div>
                  </td>
              @empty
                <tr><td colspan="8" class="p-6 text-center text-slate-500">لا توجد خصومات أو كوبونات لهذا المركز في قاعدة البيانات.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- تذييل ترقيم الصفحات -->
        <div class="table-pagination-footer">
          <div class="text-xs text-slate-500">
            عرض <span class="font-bold text-slate-800 font-poppins">1 - {{ $discounts->count() }}</span> من أصل <span class="font-bold text-slate-800 font-poppins">{{ $discounts->count() }}</span> كوبون وحملة ترويجية
          </div>
          <div class="pagination-buttons">
            <button class="pagination-btn disabled">السابق</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button class="pagination-btn">التالي</button>
          </div>
        </div>
      </section>

      <!-- 6. بطاقة التحليلات الذكية والتوصيات التسويقية (AI Recommendations) -->
      <section class="bg-gradient-to-r from-blue-900 to-indigo-950 rounded-2xl p-6 text-white relative overflow-hidden shadow-lg">
        <div class="absolute -left-10 -bottom-10 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-cyan-300 flex-shrink-0">
              <span class="material-symbols-outlined text-2xl">psychology</span>
            </div>
            <div>
              <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cyan-400/20 text-cyan-200 mb-1 border border-cyan-400/30">
                رؤى الذكاء الاصطناعي لـ NextStep AI
              </div>
              <h3 class="text-base font-bold text-white mb-1">توصية تسويقية ذكية لزيادة الإيرادات</h3>
              <p class="text-xs text-blue-200/80 leading-relaxed max-w-2xl">
                أظهرت التحليلات أن تقديم خصم بقيمة ثابتة (250 ر.س) على دورات Full-Stack يحقق معدل تحويل أعلى بنسبة 28% مقارنة بنسبة الخصم المئوية. نوصي بإطلاق حملة استهداف لخريجي الجامعات خلال عطلة نهاية الأسبوع.
              </p>
            </div>
          </div>
          <button onclick="openCenterModal('newCouponModal')" class="px-5 py-2.5 rounded-xl bg-cyan-400 text-slate-950 text-xs font-bold hover:bg-cyan-300 transition-colors flex items-center gap-2 whitespace-nowrap shadow-md">
            <span class="material-symbols-outlined text-[18px]">rocket_launch</span>
            تطبيق التوصية الآن
          </button>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. نافذة منبثقة: إنشاء كوبون جديد (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="newCouponModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">sell</span>
          إنشاء كوبون خصم وحملة ترويجية جديدة
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('newCouponModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <form method="POST" action="{{ route('center.discounts.store') }}">
        @csrf
        <div class="center-modal-body space-y-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رمز الكوبون (Promo Code) *</label>
            <input name="code" class="form-input w-full text-sm font-poppins uppercase tracking-wider" placeholder="مثال: AUTUMN24" type="text" id="couponCodeInput" required/>
            <p class="text-[11px] text-slate-400 mt-1">يجب أن يتكون من أحرف إنجليزية وأرقام بدون مسافات.</p>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">نوع الخصم *</label>
              <select name="type" class="form-input w-full text-sm">
                <option value="percentage">نسبة مئوية (%)</option>
                <option value="fixed">مبلغ ثابت (ريال سعودي)</option>
              </select>
            </div>
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">قيمة الخصم *</label>
              <input name="amount" class="form-input w-full text-sm font-poppins" placeholder="25" type="number" step="0.01" min="0" id="discountValueInput" required/>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">أقصى عدد للاستخدام (Limit)</label>
              <input name="usage_limit" class="form-input w-full text-sm font-poppins" placeholder="500" type="number" min="1"/>
            </div>
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">تاريخ الانتهاء</label>
              <input name="ends_at" class="form-input w-full text-sm" type="date"/>
            </div>
          </div>
        </div>

        <div class="center-modal-footer">
          <button class="btn-ghost" type="button" onclick="closeCenterModal('newCouponModal')">إلغاء</button>
          <button class="btn-primary" type="submit">
            تفعيل ونشر الكوبون
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
