<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>التقارير والتحليلات الأكاديمية | مركز التدريب — NextStep AI</title>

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
      data-active="reports"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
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
            ذكاء الأعمال الأكاديمي • بيانات المركز الحالية
          </div>
          <div class="flex items-center gap-3">
            <button onclick="exportCenterData('pdf', 'تقرير_الأداء_الأكاديمي_الشامل')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
              تصدير تقرير PDF
            </button>
            <button onclick="exportCenterData('csv', 'بيانات_الأداء_الأكاديمي_والتقارير')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">table_view</span>
              تصدير كـ Excel
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">التقارير والتحليلات ومؤشرات الأداء</h1>
        <p class="dash-hero-subtitle">
          متابعة شاملة لمسارات النمو الأكاديمي، معدلات الإكمال، رضا المتدربين، الإيرادات المالية، ومؤشرات توظيف الخريجين في سوق العمل السعودي.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">معدل الرضا الأكاديمي:</span>
            <span class="hero-pill-val font-poppins">{{ $completionRate !== null ? $completionRate . '%' : 'غير متاح' }}</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">الإيرادات المحققة:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($revenue, 2) }} ر.س</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">ساعات التدريب المنفذة:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($trainingHours) }} ساعة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">نسبة توظيف الخريجين:</span>
            <span class="hero-pill-val font-poppins">غير متاح</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المتدربين المسجلين</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">group</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($enrollmentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-up">من التسجيلات</span>
          </div>
          <div class="kpi-footer-note">إجمالي التسجيلات المرتبطة بدورات المركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معدل إكمال البرامج التدريبية</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">verified</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $completionRate !== null ? $completionRate . '%' : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">معيار ممتاز</span>
          </div>
          <div class="kpi-footer-note">{{ number_format($completedEnrollmentCount) }} تسجيل مكتمل</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">صافي الإيرادات المالية</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">account_balance_wallet</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($revenue, 2) }}</span>
            <span class="kpi-trend-badge kpi-trend-up">مدفوع فعلياً</span>
          </div>
          <div class="kpi-footer-note">من مدفوعات المركز المسجلة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">نسبة التوظيف وسوق العمل</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">work</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-blue">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد حقل توظيف في قاعدة البيانات</div>
        </div>
      </section>

      <!-- 3. محدد النطاق الزمني والتصفية -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-slate-400">calendar_month</span>
          <span class="text-xs font-bold text-slate-700">الفترة الزمنية المعروضة:</span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <button class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors" onclick="showCenterToast('تم تحديث البيانات لآخر 7 أيام', 'info')">آخر 7 أيام</button>
          <button class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors" onclick="showCenterToast('تم تحديث البيانات لآخر 30 يوماً', 'info')">آخر 30 يوماً</button>
          <button class="px-4 py-1.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm font-poppins">كل البيانات الحالية</button>
          <button class="px-4 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600">من قاعدة البيانات</button>
        </div>
      </div>

      <!-- 4. التحليلات المرئية المتقدمة (Charts & Distributions Grid) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <div class="flex justify-between items-center mb-6">
            <div>
              <h3 class="text-base font-bold text-slate-900">التسجيل والإيرادات حسب البرامج</h3>
              <p class="text-xs text-slate-500 mt-0.5">بيانات الدورات والتسجيلات الحالية من قاعدة البيانات.</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-bold">
              <span class="flex items-center gap-1.5 text-blue-600"><span class="w-3 h-3 rounded-full bg-blue-600"></span>التسجيلات</span>
              <span class="flex items-center gap-1.5 text-slate-500">السعر المسجل للدورة</span>
            </div>
          </div>
          <div class="space-y-4 pt-2">
            @forelse ($courses as $course)
              <div>
                <div class="flex justify-between text-xs font-bold mb-1">
                  <span class="text-slate-800">{{ $course->title }}</span>
                  <span class="text-blue-600 font-poppins">{{ number_format($course->enrollment_count) }} تسجيل • {{ number_format((float) ($course->price ?? 0), 2) }} {{ $course->currency ?? 'SAR' }}</span>
                </div>
                <div class="w-full h-4 bg-slate-100 rounded-full overflow-hidden">
                  <div class="bg-blue-600 h-full rounded-full" style="width: {{ $enrollmentCount > 0 ? min(100, round(($course->enrollment_count / $enrollmentCount) * 100, 1)) : 0 }}%;"></div>
                </div>
              </div>
            @empty
              <p class="text-xs text-slate-500 text-center py-4">لا توجد بيانات تسجيل أو دورات لعرضها.</p>
            @endforelse
          </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
          <div>
            <h3 class="text-base font-bold text-slate-900 mb-1">توزيع المتدربين حسب التخصص</h3>
            <p class="text-xs text-slate-500 mb-4">التوزيع الفعلي للتسجيلات حسب تصنيف الدورة.</p>
            <div class="space-y-3.5">
              @forelse ($categoryDistribution as $distribution)
                <div>
                  <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-slate-700">{{ $distribution->category }}</span>
                    <span class="text-blue-600 font-poppins">{{ $distribution->percentage }}% ({{ number_format($distribution->count) }} تسجيل)</span>
                  </div>
                  <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-blue-600 rounded-full" style="width: {{ min(100, $distribution->percentage) }}%;"></div></div>
                </div>
              @empty
                <p class="text-xs text-slate-500 text-center py-4">لا توجد تسجيلات لتوزيعها حسب التخصص.</p>
              @endforelse
            </div>
          </div>
          <div class="pt-4 border-t border-slate-100 text-center"><span class="text-xs font-bold text-blue-600">محدثة من قاعدة بيانات المركز</span></div>
        </div>
      </div>
      <!-- 5. جدول الأداء التفصيلي للبرامج التدريبية (Detailed Program Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">مؤشرات الأداء التفصيلية لكل برنامج تدريبي</h2>
            <p class="text-xs text-slate-500 mt-0.5">تفصيل دقيق للحضور، نسب التخرج، التقييم العام، والعائد المالي.</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-bold">إجمالي البرامج: {{ number_format($courses->count()) }} برنامجاً</span>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>البرنامج التدريبي</th>
                <th>عدد المتدربين</th>
                <th>الحضور الفعلي</th>
                <th>نسبة الإكمال</th>
                <th>متوسط التقييم</th>
                <th>إجمالي الإيرادات (ر.س)</th>
                <th>تصنيف الأداء</th>
                <th>الإجراء</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($courses as $course)
                @php
                  $enrolled = (int) $course->enrollment_count;
                  $completed = (int) $course->completed_enrollment_count;
                  $courseCompletion = $enrolled > 0 ? round(($completed / $enrolled) * 100, 1) : null;
                  $courseRevenue = $enrolled * (float) ($course->price ?? 0);
                @endphp
                <tr>
                  <td><div class="font-bold text-slate-900 text-sm">{{ $course->title }}</div><div class="text-xs text-slate-500">{{ $course->category ?? 'غير مصنف' }} • {{ $course->duration ?? 0 }} {{ $course->duration_unit ?? '' }}</div></td>
                  <td><span class="font-poppins font-bold text-slate-900">{{ number_format($enrolled) }}</span></td>
                  <td><span class="font-poppins font-bold text-slate-400">غير متاح</span></td>
                  <td><span class="font-poppins font-bold text-blue-600">{{ $courseCompletion !== null ? $courseCompletion . '%' : 'غير متاح' }}</span></td>
                  <td><span class="font-poppins font-bold text-slate-400">غير متاح</span></td>
                  <td><span class="font-poppins font-bold text-slate-900">{{ number_format($courseRevenue, 2) }} {{ $course->currency ?? 'SAR' }}</span></td>
                  <td><span class="status-badge {{ $course->status === 'published' ? 'status-badge-active' : 'status-badge-review' }}">{{ $course->status }}</span></td>
                  <td><a href="{{ route('center.courses') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600" title="عرض الدورة"><span class="material-symbols-outlined text-[18px]">visibility</span></a></td>
                </tr>
              @empty
                <tr><td colspan="8" class="p-6 text-center text-slate-500">لا توجد دورات مرتبطة بهذا المركز في قاعدة البيانات.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- تذييل الجدول -->
        <div class="table-pagination-footer">
          <div class="text-xs text-slate-500">
            عرض <span class="font-bold text-slate-800 font-poppins">1 - {{ $courses->count() }}</span> من أصل <span class="font-bold text-slate-800 font-poppins">{{ $courses->count() }}</span> برنامجاً تدريبياً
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

    </main>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
