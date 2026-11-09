<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>الملف التعريفي للمركز | مركز التدريب — NextStep AI</title>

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
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="profile" data-center-name="{{ $center->name }}" data-center-status="{{ $center->status ?? 'active' }}" data-course-count="{{ $courseCount }}" data-student-count="{{ $studentCount }}"></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. غلاف وبطاقة المركز الرئيسية (Profile Cover Banner) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
        <!-- صورة الغلاف -->
        <div class="w-full h-48 md:h-64 bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-900 relative">
          <div class="absolute inset-0 bg-black/20"></div>
          <div class="absolute bottom-4 left-6 flex items-center gap-2">
            <a href="{{ route('center.profile.edit') }}" class="px-3.5 py-1.5 rounded-xl bg-white/90 hover:bg-white text-slate-900 text-xs font-bold shadow-md flex items-center gap-1.5 transition-colors">
              <span class="material-symbols-outlined text-[16px]">photo_camera</span>
              تغيير الغلاف
            </a>
          </div>
        </div>

        <!-- رأس الملف التعريفي والشعار -->
        <div class="p-6 md:p-8 pt-0 relative">
          <div class="flex flex-col md:flex-row items-center md:items-end justify-between gap-6 -mt-16 md:-mt-20 mb-6">
            <div class="flex flex-col md:flex-row items-center md:items-end gap-5 text-center md:text-right">
              <!-- شعار المركز -->
              <div class="w-28 h-28 md:w-32 md:h-32 rounded-2xl border-4 border-white bg-white shadow-lg overflow-hidden flex items-center justify-center relative flex-shrink-0">
                <img src="../assets/logo.png" alt="أكاديمية رواد المستقبل" class="w-20 h-20 object-contain">
              </div>

              <div>
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-1.5">
                  <h1 class="text-2xl font-bold text-slate-900">{{ $center->name }}</h1>
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                    <span class="material-symbols-outlined text-[14px]">verified</span>
                    مركز معتمد TVTC
                  </span>
                </div>
                <p class="text-xs text-slate-500 font-medium">
                  {{ $center->city ?? 'غير محدد' }}، {{ $center->country ?? 'غير محدد' }} • ترخيص رقم: {{ $center->license_number ?? 'غير متاح' }}
                </p>
              </div>
            </div>

            <!-- أزرار الإجراءات السريعة -->
            <div class="flex items-center gap-2.5">
              <a href="{{ route('center.profile.edit') }}" class="btn-primary text-xs h-10 px-5 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">edit</span>
                تعديل الملف التعريفي
              </a>
              <button onclick="navigator.clipboard.writeText(window.location.href); showCenterToast('تم نسخ رابط صفحة المركز العامة بنجاح!', 'success');" class="btn-ghost text-xs h-10 px-4 border border-slate-200 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">share</span>
                مشاركة الرابط
              </button>
              <a href="{{ route('center.courses') }}" class="btn-ghost text-xs h-10 px-4 border border-slate-200 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">visibility</span>
                معاينة الدورات
              </a>
            </div>
          </div>

          <!-- النبذة التعريفية والرسالة -->
          <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/60 leading-relaxed text-xs text-slate-700">
            {{ $center->description ?? 'لا توجد نبذة تعريفية مسجلة لهذا المركز في قاعدة البيانات.' }}
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">البرامج التدريبية المعتمدة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">menu_book</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($courseCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">{{ number_format($activeCourseCount) }} برنامج نشط</span>
          </div>
          <div class="kpi-footer-note">من الدورات المسجلة للمركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الطلاب والمتدربين</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">school</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($studentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-up">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">طلاب مسجلون لدى المركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">متوسط التقييم ورضا الطلاب</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $averageRating !== null ? $averageRating : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">{{ number_format($reviewCount) }} تقييماً</span>
          </div>
          <div class="kpi-footer-note">متوسط التقييمات المسجلة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معدل التوظيف وسوق العمل</span>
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

      <!-- 3. كادر المدربين المعتمدين (Instructors Roster Bento) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
          <div>
            <h2 class="text-base font-bold text-slate-900">كادر المدربين المعتمدين في المركز</h2>
            <p class="text-xs text-slate-500 mt-0.5">نخبة من الخبراء والأكاديميين المعتمدين ببطاقات تدريب رسمية.</p>
          </div>
          <a href="{{ route('center.settings') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">
            إدارة المدربين ←
          </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
          <div class="md:col-span-4 p-6 rounded-xl border border-slate-200 bg-slate-50/50 text-center text-sm text-slate-500">لا توجد بيانات مدربين مستقلة مرتبطة بهذا المركز في قاعدة البيانات.</div>
        </div>      </section>

      <!-- 4. الدورات المميزة للمركز (Featured Courses Showcase) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
          <div>
            <h2 class="text-base font-bold text-slate-900">أبرز البرامج التدريبية المتاحة للتسجيل</h2>
            <p class="text-xs text-slate-500 mt-0.5">البرامج الأكثر طلباً واعتماداً في منصة NextStep AI.</p>
          </div>
          <a href="{{ route('center.courses') }}" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">visibility</span>
            استعراض كافة الدورات ({{ number_format($courseCount) }})
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
          @forelse ($courses as $course)
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-blue-300 transition-all flex flex-col justify-between">
              <div>
                <div class="flex justify-between items-center mb-2">
                  <span class="text-[11px] font-bold px-2 py-0.5 bg-blue-100 text-blue-800 rounded-md">{{ $course->category ?? 'غير مصنف' }}</span>
                  <span class="font-poppins font-bold text-xs text-blue-600">{{ number_format((float) ($course->price ?? 0), 2) }} {{ $course->currency ?? 'SAR' }}</span>
                </div>
                <h3 class="text-xs font-bold text-slate-900 mb-1">{{ $course->title }}</h3>
                <p class="text-[11px] text-slate-500 mb-3">{{ $course->duration ?? 0 }} {{ $course->duration_unit ?? '' }} • {{ $course->status }}</p>
              </div>
              <div class="pt-3 border-t border-slate-200/60 flex justify-between items-center text-xs"><span class="text-slate-500">{{ number_format($course->enrollment_count) }} طالب مسجل</span><span class="text-slate-500">لا يوجد تقييم للدورة</span></div>
            </div>
          @empty
            <div class="md:col-span-3 p-6 rounded-xl border border-slate-200 bg-slate-50/50 text-center text-sm text-slate-500">لا توجد دورات مرتبطة بهذا المركز في قاعدة البيانات.</div>
          @endforelse
        </div>      </section>

    </main>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
