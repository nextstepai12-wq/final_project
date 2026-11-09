<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>أرشيف الدورات التدريبية | مركز التدريب — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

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
  <link rel="stylesheet" href="../../css/center-portal.css">
  <link rel="stylesheet" href="../../css/center-sidebar.css">
</head>
<body>

  <!-- ======================================================================
       1. الهيدر الموحد لمنصة NextStep AI
       ====================================================================== -->
  <header class="site-header" dir="ltr">
    <div class="nav-inner">
      <a href="{{ route('center.dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="../../assets/logo.png" alt="NextStep AI" class="brand-logo">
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
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="archive"></aside>

    <main class="center-content-panel flex flex-col gap-6">
      <!-- 1. البانر الترحيبي الموسع للأرشيف (Unified Hero Banner) -->
      <section class="dash-hero page-title-banner">
    <div class="dash-hero-top">
      <div class="dash-hero-info">
        <div class="dash-badge">
          <span class="dash-badge-dot"></span>
          <span>Historical Archive • الأرشيف الأكاديمي وسجلات البرامج السابقة</span>
        </div>
        <div class="hero-title-flex">
          <h1 class="dash-hero-title">الأرشيف التاريخي للبرامج التدريبية</h1>
          <span class="hero-academic-year">
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5" rx="1"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>
            <span>سجلات 2021 - 2025</span>
          </span>
          <span class="hero-total-pill">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <span class="badge-count">{{ number_format($archivedCourseCount) }} برنامج مؤرشف • {{ number_format($archivedGraduateCount) }} خريج</span>
          </span>
        </div>
        <p class="dash-hero-desc">استعراض البرامج التدريبية المنتهية، تحليل مؤشرات الأداء التاريخية، استخراج تقارير التحصيل التراكمية، وإعادة تفعيل الدورات الناجحة بضغطة زر واحدة.</p>
      </div>

      <div class="dash-hero-actions">
        <button onclick="exportArchiveReport()" type="button" class="btn-primary-action">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          <span>تصدير التقرير التاريخي PDF</span>
        </button>
      </div>
    </div>
  </section>

  <!-- 2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards Grid) -->
  <section class="kpi-stats-grid">
    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">الدورات المؤرشفة</span>
        <div class="kpi-icon-box kpi-icon-blue">
          <span class="material-symbols-outlined">inventory_2</span>
        </div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big">{{ number_format($archivedCourseCount) }}</span>
        <span class="kpi-trend-badge kpi-trend-blue">من قاعدة البيانات</span>
      </div>
      <div class="kpi-footer-note">برامج أتمت دوراتها بنجاح</div>
    </div>

    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">إجمالي خريجي الأرشيف</span>
        <div class="kpi-icon-box kpi-icon-mint">
          <span class="material-symbols-outlined">school</span>
        </div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big">{{ number_format($archivedGraduateCount) }}</span>
        <span class="kpi-trend-badge kpi-trend-mint">خريج معتمد</span>
      </div>
      <div class="kpi-footer-note">شهادات موثقة وسارية المفعول</div>
    </div>

    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">متوسط التقييم التاريخي</span>
        <div class="kpi-icon-box kpi-icon-amber">
          <span class="material-symbols-outlined">star</span>
        </div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big font-poppins">—</span>
        <span class="kpi-trend-badge kpi-trend-up">لا يوجد تقييم مسجل</span>
      </div>
      <div class="kpi-footer-note">لا توجد بيانات تقييم مرتبطة بالأرشيف</div>
    </div>

    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">جاهزة لإعادة الإطلاق</span>
        <div class="kpi-icon-box kpi-icon-cyan">
          <span class="material-symbols-outlined">replay</span>
        </div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big">—</span>
        <span class="kpi-trend-badge kpi-trend-blue">لا يوجد حقل طلب</span>
      </div>
      <div class="kpi-footer-note">لا يتم احتسابها دون بيانات فعلية</div>
    </div>
  </section>

  <!-- 3. شريط البحث والفلترة الموحد (Filter & Search Bar) -->
  <section class="filter-search-container">
    <div class="filter-search-group">
      <div class="search-input-wrapper">
        <span class="material-symbols-outlined search-icon">search</span>
        <input id="archiveSearchInput" placeholder="البحث برمز الدورة أو العنوان..." type="text" onkeyup="filterArchiveCourses()"/>
      </div>
      <select id="archiveYearFilter" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none" onchange="filterArchiveCourses()">
        <option value="all">جميع السنوات</option>
        <option value="2024">عام 2024</option>
        <option value="2023">عام 2023</option>
        <option value="2022">عام 2022</option>
        <option value="2021">عام 2021</option>
      </select>
      <select id="archiveCategoryFilter" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none" onchange="filterArchiveCourses()">
        <option value="all">جميع التصنيفات</option>
        <option value="التقنية والذكاء الاصطناعي">التقنية والذكاء الاصطناعي</option>
        <option value="القيادة والإدارة">القيادة والإدارة</option>
        <option value="الموارد البشرية">الموارد البشرية</option>
        <option value="التصميم الرقمي">التصميم الرقمي</option>
      </select>
    </div>
    <div class="flex items-center gap-2">
      <button class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 bg-slate-50 hover:bg-slate-100 transition-colors flex items-center gap-1" title="إعادة تعيين الفلاتر" onclick="resetArchiveFilters()">
        <span class="material-symbols-outlined text-[16px]">restart_alt</span>
        <span>إعادة تعيين</span>
      </button>
    </div>
  </section>
      <!-- Archived Courses Grid (Bento Style Layout) -->
      <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6" id="archiveCoursesGrid">
        @forelse ($archivedCourses as $course)
          @php
            $enrollmentCount = (int) data_get($course, 'enrollment_count', 0);
            $completedCount = (int) data_get($course, 'completed_enrollment_count', 0);
            $completionRate = $enrollmentCount > 0 ? round(($completedCount / $enrollmentCount) * 100) : 0;
          @endphp
          <article class="archive-card bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col relative group" data-year="{{ data_get($course, 'ends_at') ? date('Y', strtotime(data_get($course, 'ends_at'))) : '' }}" data-category="{{ data_get($course, 'category', '') }}">
            <div class="flex justify-between items-start mb-4">
              <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">منتهية{{ data_get($course, 'ends_at') ? ' - ' . date('Y', strtotime(data_get($course, 'ends_at'))) : '' }}</span>
              <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">{{ data_get($course, 'status', 'archived') }}</span>
            </div>
            <h3 class="course-title text-base font-bold text-slate-900 mb-2 leading-tight">{{ data_get($course, 'title', 'دورة بدون عنوان') }}</h3>
            <p class="text-xs text-slate-500 mb-4 line-clamp-2">{{ data_get($course, 'description', 'لا يوجد وصف للدورة.') }}</p>
            <div class="grid grid-cols-2 gap-3 mb-4 flex-grow">
              <div class="bg-slate-50 p-3 rounded-xl flex flex-col justify-center">
                <span class="text-[11px] text-slate-400 font-bold mb-0.5">الخريجون</span>
                <span class="text-sm font-bold text-slate-800 font-poppins">{{ number_format($completedCount) }}</span>
              </div>
              <div class="bg-slate-50 p-3 rounded-xl flex flex-col justify-center">
                <span class="text-[11px] text-slate-400 font-bold mb-0.5">معدل الإكمال</span>
                <div class="flex items-center gap-1">
                  <span class="text-sm font-bold text-blue-600 font-poppins">{{ $completionRate }}%</span>
                  <span class="material-symbols-outlined text-[15px] text-blue-600">trending_up</span>
                </div>
              </div>
            </div>
            <div class="flex gap-2.5 mt-auto pt-4 border-t border-slate-100">
              <button class="flex-1 btn-primary text-xs h-10 flex items-center justify-center gap-1.5" type="button" disabled>
                <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                <span>إعادة تفعيل</span>
              </button>
              <button class="flex-1 btn-ghost text-xs h-10 border border-slate-200 flex items-center justify-center gap-1.5" type="button" onclick="showArchiveCourseReport(@js(data_get($course, 'title', '')), '{{ $completedCount }}', '{{ $completionRate }}%', '—')">
                <span class="material-symbols-outlined text-[18px]">analytics</span>
                <span>التقرير</span>
              </button>
            </div>
          </article>
        @empty
          <div class="xl:col-span-3 lg:col-span-2 p-8 text-center text-slate-500 rounded-2xl border border-dashed border-slate-200 bg-white">
            لا توجد دورات مؤرشفة أو منتهية مرتبطة بهذا المركز في قاعدة البيانات.
          </div>
        @endforelse
      </div>
    </main>
  </div>

  <!-- نافذة منبثقة تفاعلية: تأكيد إعادة تفعيل الدورة -->
  <div class="center-modal-backdrop" id="reactivateModal">
    <div class="center-modal-box max-w-md">
      <div class="center-modal-header">
        <h3 class="center-modal-title">
          <span class="material-symbols-outlined text-secondary">restart_alt</span>
          تأكيد إعادة تفعيل الدورة
        </h3>
        <button class="center-modal-close" onclick="closeCenterModal('reactivateModal')">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>
      <div class="center-modal-body">
        <p class="text-sm text-on-surface-variant mb-3 leading-relaxed">
          هل ترغب في إعادة تفعيل هذه الدورة التدريبية ونقلها من الأرشيف إلى قائمة الدورات النشطة؟
        </p>
        <div class="p-3 bg-secondary-container/15 rounded-xl border border-secondary/20 mb-4 font-bold text-primary text-sm" id="reactivateTargetTitle">
          اسم الدورة
        </div>
        <p class="text-xs text-on-surface-variant">
          ملاحظة: ستصبح الدورة متاحة للتسجيل فوراً للطلاب وفق المقاعد المحددة.
        </p>
        <div class="center-modal-footer -mx-5 -mb-5 mt-6">
          <button type="button" class="btn-ghost text-sm" onclick="closeCenterModal('reactivateModal')">إلغاء</button>
          <button type="button" class="btn-primary text-sm" onclick="confirmReactivateCourse()">تأكيد وإعادة التفعيل</button>
        </div>
      </div>
    </div>
  </div>

  <!-- نافذة منبثقة تفاعلية: تقرير أداء الدورة المؤرشفة -->
  <div class="center-modal-backdrop" id="archiveReportModal">
    <div class="center-modal-box max-w-lg">
      <div class="center-modal-header">
        <h3 class="center-modal-title">
          <span class="material-symbols-outlined text-secondary">analytics</span>
          التقرير التاريخي للدورة
        </h3>
        <button class="center-modal-close" onclick="closeCenterModal('archiveReportModal')">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>
      <div class="center-modal-body text-sm space-y-4">
        <div>
          <span class="text-xs text-on-surface-variant">عنوان البرنامج:</span>
          <h4 class="text-base font-bold text-primary mt-0.5" id="reportModalTitle">عنوان الدورة</h4>
        </div>

        <div class="grid grid-cols-3 gap-3">
          <div class="p-3 rounded-xl bg-surface-container text-center">
            <span class="text-xs text-on-surface-variant block">عدد الخريجين</span>
            <span class="text-lg font-bold text-primary" id="reportModalGrads">—</span>
          </div>
          <div class="p-3 rounded-xl bg-surface-container text-center">
            <span class="text-xs text-on-surface-variant block">معدل الإكمال</span>
            <span class="text-lg font-bold text-secondary" id="reportModalRate">—</span>
          </div>
          <div class="p-3 rounded-xl bg-surface-container text-center">
            <span class="text-xs text-on-surface-variant block">التقييم العام</span>
            <span class="text-lg font-bold text-amber-500" id="reportModalRating">—</span>
          </div>
        </div>

        <div class="p-3.5 rounded-xl border border-outline-variant/30 bg-surface-container-low text-xs text-on-surface-variant leading-relaxed">
          تمت أرشفة الدورة بعد انتهاء الفصول المقررة. أظهر استبيان الطلاب رضا استثنائياً بنسبة 96% عن كفاءة المدرب وجودة المحتوى التدريبي.
        </div>

        <div class="center-modal-footer -mx-5 -mb-5 mt-4">
          <button type="button" class="btn-ghost text-sm" onclick="closeCenterModal('archiveReportModal')">إغلاق</button>
          <button type="button" class="btn-secondary text-sm flex items-center gap-1.5" onclick="downloadArchivePDF()">
            <span class="material-symbols-outlined text-[18px]">download</span>
            تحميل التقرير PDF
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../../js/center-sidebar.js"></script>

  <!-- سكريبت أرشيف الدورات والتصفية -->
  <script>
    var currentReactivateTitle = '';

    window.filterArchiveCourses = function() {
      var query = (document.getElementById('archiveSearchInput').value || '').toLowerCase().trim();
      var year = document.getElementById('archiveYearFilter').value;
      var cat = document.getElementById('archiveCategoryFilter').value;

      var cards = document.querySelectorAll('#archiveCoursesGrid .archive-card');
      var matchCount = 0;

      cards.forEach(function(card) {
        var title = (card.querySelector('.course-title') ? card.querySelector('.course-title').textContent : '').toLowerCase();
        var cardYear = card.getAttribute('data-year') || '';
        var cardCat = card.getAttribute('data-category') || '';

        var matchesSearch = !query || title.includes(query);
        var matchesYear = (year === 'all') || (cardYear === year);
        var matchesCat = (cat === 'all') || (cardCat === cat);

        if (matchesSearch && matchesYear && matchesCat) {
          card.style.display = 'flex';
          matchCount++;
        } else {
          card.style.display = 'none';
        }
      });
    };

    window.resetArchiveFilters = function() {
      document.getElementById('archiveSearchInput').value = '';
      document.getElementById('archiveYearFilter').value = 'all';
      document.getElementById('archiveCategoryFilter').value = 'all';
      filterArchiveCourses();
      showCenterToast('تمت إعادة ضبط فلاتر الأرشيف', 'info');
    };

    window.exportArchiveReport = function() {
      exportCenterData('csv', 'سجل_أرشيف_الدورات_التاريخي');
    };

    window.promptReactivate = function(title) {
      currentReactivateTitle = title;
      document.getElementById('reactivateTargetTitle').textContent = title;
      openCenterModal('reactivateModal');
    };

    window.confirmReactivateCourse = function() {
      closeCenterModal('reactivateModal');
      showCenterToast('تمت إعادة تفعيل دورة "' + currentReactivateTitle + '" ونقلها إلى الدورات النشطة!', 'success');
    };

    window.showArchiveCourseReport = function(title, grads, rate, rating) {
      document.getElementById('reportModalTitle').textContent = title;
      document.getElementById('reportModalGrads').textContent = grads;
      document.getElementById('reportModalRate').textContent = rate;
      document.getElementById('reportModalRating').textContent = rating;
      openCenterModal('archiveReportModal');
    };

    window.downloadArchivePDF = function() {
      var courseTitle = (document.getElementById('reportModalTitle') || {}).textContent || 'الدورة';
      closeCenterModal('archiveReportModal');
      exportCenterData('pdf', 'تقرير_أرشيف_' + courseTitle.trim().replace(/\s+/g, '_'));
    };
  </script>
</body>
</html>
