<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>لوحة التحكم | مركز التدريب — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.png') }}">

  <!-- Tailwind CSS -->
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

  <!-- Portal Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/center-portal.css') }}">
  <link rel="stylesheet" href="{{ asset('css/center-sidebar.css') }}">
</head>
<body>

  <!-- ======================================================================
       1. الهيدر الموحد لمنصة NextStep AI
       ====================================================================== -->
  <header class="site-header" dir="ltr">
    <div class="nav-inner">
      <!-- الشعار الرسمي -->
      <a href="{{ route('center.dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">
          NextStep<span>AI</span>
        </div>
      </a>

      <!-- الأدوات وقائمة الحساب -->
      <div class="nav-actions">
        <!-- زر التحديث السريع -->
        <button class="icon-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <!-- زر الإشعارات -->
        <a href="{{ route('center.support') }}" class="icon-btn" id="topbarNotifBtn" title="الإشعارات والتنبيهات">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <!-- كبسولة حساب المركز -->
        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="m6 9 6 6 6-6"></path>
            </svg>
            <span class="account-meta">
              <span class="name">{{ $center->name }}</span>
              <span class="role">حالة المركز: {{ $center->status }}</span>
            </span>
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </span>
          </button>

          <!-- القائمة المنسدلة -->
          <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
              <span class="user-avatar">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
              </span>
              <div>
                <div class="name">{{ $center->name }}</div>
                <div class="role">المركز رقم {{ $center->id }}</div>
              </div>
            </div>

            <div class="dd-list">
              <a href="{{ route('center.dashboard') }}" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect></svg>
                <span>لوحة التحكم الرئيسية</span>
              </a>
              <a href="{{ route('center.profile') }}" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                <span>الملف التعريفي</span>
              </a>
              <a href="{{ route('center.subscriptions') }}" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                <span>الاشتراك والباقات</span>
              </a>
              <a href="{{ route('center.settings') }}" class="dd-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                <span>إعدادات الفريق</span>
              </a>
              <div class="dd-divider"></div>
              <a href="{{ url('/') }}" class="dd-item logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>تسجيل الخروج</span>
              </a>
            </div>
          </div>
        </div>

        <!-- زر الهامبورغر للشاشات الصغيرة -->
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

    <!-- القائمة الجانبية الموحدة الموجهة بالسكريبت -->
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="overview">
      <!-- يتم حقن عناصر القائمة الجانبية تلقائياً بواسطة center-sidebar.js -->
    </aside>

    <!-- مساحة المحتوى الرئيسية -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. البانر الترحيبي الموسع لمركز التدريب (Unified Royal Hero Banner) -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>NextStep AI Training Portal • مركز التدريب والتطوير المهني</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">{{ $center->name }}</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count">{{ $centerCourseCount }} دورة • {{ $centerEnrollmentCount }} تسجيل</span>
              </span>
            </div>
            <p class="dash-hero-desc">لوحة القيادة الذكية لإدارة ومتابعة البرامج التدريبية المعتمدة، إقبال المتدربين، تحليلات فجوة المهارات في سوق العمل، وتوصيات الذكاء الاصطناعي لتطوير المناهج.</p>
          </div>

          <div class="dash-hero-actions">
            <a href="{{ route('center.courses') }}" class="btn-primary-action">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>إضافة دورة جديدة</span>
            </a>
            <button type="button" class="btn-outline-action" onclick="exportCenterData('csv', 'التقرير_الفصلي_أكاديمية_رواد_المستقبل')">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>تصدير التقرير الفصلي</span>
            </button>
          </div>
        </div>
      </section>

      <!-- 2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards Grid) -->
      <section class="kpi-stats-grid">
        <!-- بطاقة 1: إجمالي المتدربين -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المتدربين المسجلين</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">groups</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($centerEnrollmentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">إجمالي تسجيلات الدورات المرتبطة بالمركز</div>
        </div>

        <!-- بطاقة 2: الدورات المعتمدة والنشطة -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">البرامج التدريبية المعتمدة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">verified</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($centerCourseCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">{{ $centerEnrollmentCount }} تسجيل</span>
          </div>
          <div class="kpi-footer-note">الدورات المرتبطة بهذا المركز</div>
        </div>

        <!-- بطاقة 3: نسبة إكمال التدريب -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معدل الإكمال الأكاديمي</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">workspace_premium</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($centerCompletedEnrollmentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">{{ $centerCertificatesCount }} شهادة</span>
          </div>
          <div class="kpi-footer-note">التسجيلات المكتملة من قاعدة البيانات</div>
        </div>

        <!-- بطاقة 4: العوائد المالية -->
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">صافي العوائد الفصلية</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">payments</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big font-poppins">{{ number_format($centerCertificatesCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">شهادة صادرة</span>
          </div>
          <div class="kpi-footer-note">الشهادات الصادرة للدورات المرتبطة بالمركز</div>
        </div>
      </section>

      <!-- شبكة المحتوى المزدوج: فجوة المهارات + الدورات الحديثة -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- قسم ذكاء السوق وفجوة المهارات (Market Gap AI Insights) -->
        <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[18px]">radar</span>
                </div>
                <h2 class="text-base font-bold text-slate-900">المهارات الأكثر طلباً في السوق</h2>
              </div>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">توصية AI</span>
            </div>
            <p class="text-xs text-slate-500 mb-4">لا توجد بيانات تحليل سوق مرتبطة بهذا المركز في قاعدة البيانات حاليًا.</p>

            <div class="space-y-3">
              @if ($centerCourseCount > 0)
              <!-- مهارة 1 -->
              <div class="border border-slate-100 bg-slate-50/50 hover:bg-slate-50 rounded-xl p-3.5 transition-colors">
                <div class="flex items-center justify-between mb-1.5">
                  <h4 class="text-xs font-bold text-slate-800">تحليل البيانات بالذكاء الاصطناعي</h4>
                  <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">طلب عالي جداً</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                  <span>احتياج السوق: 450+ طالب</span>
                  <span class="text-rose-600 font-semibold flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[14px]">error</span> 0 دورة مغطية
                  </span>
                </div>
                <a href="{{ route('center.courses') }}" class="w-full py-1.5 rounded-lg border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white transition-all text-xs font-bold flex items-center justify-center gap-1">
                  <span class="material-symbols-outlined text-[14px]">add</span> إنشاء دورة بهذه المهارة
                </a>
              </div>

              <!-- مهارة 2 -->
              <div class="border border-slate-100 bg-slate-50/50 hover:bg-slate-50 rounded-xl p-3.5 transition-colors">
                <div class="flex items-center justify-between mb-1.5">
                  <h4 class="text-xs font-bold text-slate-800">إدارة المشاريع الرشيقة (Agile Scrum)</h4>
                  <span class="text-[10px] font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full">طلب متزايد</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                  <span>احتياج السوق: 310+ طالب</span>
                  <span class="text-amber-600 font-semibold flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[14px]">info</span> تغطية جزئية
                  </span>
                </div>
                <a href="{{ route('center.courses') }}" class="w-full py-1.5 rounded-lg border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white transition-all text-xs font-bold flex items-center justify-center gap-1">
                  <span class="material-symbols-outlined text-[14px]">add</span> إضافة مسار تدريبي
                </a>
              </div>
              @else
              <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4 text-xs text-slate-500">
                لا توجد توصيات قابلة للعرض.
              </div>
              @endif
            </div>
          </div>

          <div class="mt-4 pt-3 border-t border-slate-100 text-center">
            <a href="{{ route('center.reports') }}" class="text-xs font-bold text-blue-600 hover:underline">عرض التحليل الموسّع للسوق الأكاديمي ←</a>
          </div>
        </div>

        <!-- قسم أحدث الدورات وحالاتها (Recent Courses & Workflow) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[18px]">school</span>
                </div>
                <h2 class="text-base font-bold text-slate-900">آخر الدورات وحالة الاعتماد</h2>
              </div>
              <a href="{{ route('center.courses') }}" class="text-xs font-bold text-blue-600 hover:underline">عرض جميع الدورات (24)</a>
            </div>

            <!-- جدول متجاوب تماماً -->
            <div class="table-responsive-wrapper">
              <table class="w-full text-right text-xs">
                <thead>
                  <tr class="border-b border-slate-200 bg-slate-50/70 text-slate-500 font-bold">
                    <th class="p-3">اسم الدورة</th>
                    <th class="p-3">التصنيف</th>
                    <th class="p-3">المسجلون</th>
                    <th class="p-3">الحالة</th>
                    <th class="p-3 text-center">الإجراء</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                  @forelse ($centerCourses as $course)
                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900">{{ $course->title }}</td>
                    <td class="p-3 text-slate-500">{{ $course->category ?: '—' }}</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">{{ $course->enrollment_count }}</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $course->status === 'published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                        <span class="material-symbols-outlined text-[13px]">{{ $course->status === 'published' ? 'check_circle' : 'draft' }}</span>
                        {{ $course->status }}
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                      </a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="p-6 text-center text-slate-500">لا توجد دورات مرتبطة بهذا المركز.</td>
                  </tr>
                  @endforelse
                  @if (false)
                  @if ($centerCourseCount === 0)
                  <tr>
                    <td colspan="5" class="p-6 text-center text-slate-500">
                      لا توجد دورات مرتبطة بهذا المركز في قاعدة البيانات حاليًا.
                    </td>
                  </tr>
                  @else
                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold">UI</div>
                      تصميم واجهات وتجربة المستخدم (UI/UX)
                    </td>
                    <td class="p-3 text-slate-500">تقنية وتصميم</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">48 طالب</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="material-symbols-outlined text-[13px]">check_circle</span> معتمدة ونشطة
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                      </a>
                    </td>
                  </tr>

                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold">FS</div>
                      تطوير تطبيقات الويب الكاملة (Full-Stack)
                    </td>
                    <td class="p-3 text-slate-500">برمجة وتطوير</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">32 طالب</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <span class="material-symbols-outlined text-[13px]">schedule</span> قيد التدقيق
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                      </a>
                    </td>
                  </tr>

                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold">AC</div>
                      المحاسبة المالية لغير المحاسبين
                    </td>
                    <td class="p-3 text-slate-500">إدارة وأعمال</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">12 طالب</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="material-symbols-outlined text-[13px]">edit_note</span> تحتاج تعديل
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                      </a>
                    </td>
                  </tr>

                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center font-bold">DM</div>
                      التسويق الرقمي وإدارة الحملات الإعلانية
                    </td>
                    <td class="p-3 text-slate-500">تسويق ومبيعات</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">64 طالب</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="material-symbols-outlined text-[13px]">check_circle</span> معتمدة ونشطة
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                      </a>
                    </td>
                  </tr>

                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">AI</div>
                      معسكر هندسة الذكاء الاصطناعي وتطبيقات LLM
                    </td>
                    <td class="p-3 text-slate-500">تقنية وذكاء اصطناعي</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">184 طالب</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="material-symbols-outlined text-[13px]">check_circle</span> معتمدة ونشطة
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                      </a>
                    </td>
                  </tr>

                  <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold">PM</div>
                      إدارة المشاريع الاحترافية (PMP)
                    </td>
                    <td class="p-3 text-slate-500">إدارة وأعمال</td>
                    <td class="p-3 font-poppins font-bold text-slate-800">95 طالب</td>
                    <td class="p-3">
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="material-symbols-outlined text-[13px]">check_circle</span> معتمدة ونشطة
                      </span>
                    </td>
                    <td class="p-3 text-center">
                      <a href="{{ route('center.courses') }}" class="text-slate-400 hover:text-blue-600">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                      </a>
                    </td>
                  </tr>
                  @endif
                  @endif
                </tbody>
              </table>
            </div>
          </div>

          <!-- أدوات سريعة أسفل الجدول -->
          <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs text-slate-400">آخر تحديث للبيانات: {{ $center->updated_at?->diffForHumans() ?? 'غير متاح' }}</span>
            <div class="flex items-center gap-2">
              <a href="{{ route('center.students') }}" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">إدارة المتدربين</a>
              <a href="{{ route('center.certificates') }}" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition-colors">إصدار الشهادات</a>
            </div>
          </div>
        </div>

      </div>

      <!-- قسم الإجراءات السريعة (Quick Action Grid) -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600 text-[18px]">bolt</span>
          روابط وخدمات سريعة لمركز التدريب
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <a href="{{ route('center.courses') }}" class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-blue-50/40 hover:border-blue-200 transition-all flex flex-col items-center text-center gap-1.5 group">
            <span class="material-symbols-outlined text-blue-600 group-hover:scale-110 transition-transform">add_box</span>
            <span class="text-xs font-bold text-slate-800">إضافة دورة جديدة</span>
          </a>
          <a href="{{ route('center.certificates') }}" class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-emerald-50/40 hover:border-emerald-200 transition-all flex flex-col items-center text-center gap-1.5 group">
            <span class="material-symbols-outlined text-emerald-600 group-hover:scale-110 transition-transform">workspace_premium</span>
            <span class="text-xs font-bold text-slate-800">اعتماد الشهادات</span>
          </a>
          <a href="{{ route('center.discounts') }}" class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-purple-50/40 hover:border-purple-200 transition-all flex flex-col items-center text-center gap-1.5 group">
            <span class="material-symbols-outlined text-purple-600 group-hover:scale-110 transition-transform">sell</span>
            <span class="text-xs font-bold text-slate-800">إنشاء كوبون خصم</span>
          </a>
          <a href="{{ route('center.promotions') }}" class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-amber-50/40 hover:border-amber-200 transition-all flex flex-col items-center text-center gap-1.5 group">
            <span class="material-symbols-outlined text-amber-600 group-hover:scale-110 transition-transform">campaign</span>
            <span class="text-xs font-bold text-slate-800">ترويج في المنصة</span>
          </a>
        </div>
      </div>

    </main>
  </div>

  <!-- سكريبت القائمة الجانبية المشترك والتفاعل -->
  <script src="{{ asset('js/center-sidebar.js') }}"></script>
</body>
</html>
