<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>قائمة الدورات التدريبية | مركز التدريب — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="../../assets/logo.png">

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
            'on-secondary-container': '#2F6BFF'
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
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="courses"></aside>

    <main class="center-content-panel flex flex-col gap-6">
      @if(session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ session('status') }}
        </div>
      @endif

      @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- 1. البانر الترحيبي الموسع للبرامج التدريبية (Unified Hero Banner) -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Course Portfolio & Programs • إدارة وتطوير البرامج التدريبية</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">قائمة الدورات والبرامج الأكاديمية</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>2026/2027</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count">{{ $courseCount }} برنامج مرتبط بالمركز</span>
              </span>
            </div>
            <p class="dash-hero-desc">إدارة شاملة لكتالوج البرامج التدريبية المعتمدة لمركزك، متابعة مسار الاعتماد من هيئة تقويم التعليم والمؤسسة العامة، ومراقبة إقبال المتدربين والتقييمات الأكاديمية.</p>
          </div>

          <div class="dash-hero-actions">
            @centerCan('courses.create')
            <button onclick="toggleAddCourseModal()" type="button" class="btn-primary-action">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>إضافة دورة جديدة</span>
            </button>
            @endcenterCan
            <button type="button" class="btn-outline-action" onclick="exportCenterData('pdf', 'دليل_البرامج_التدريبية_المعتمدة')">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>تصدير دليل البرامج PDF</span>
            </button>
          </div>
        </div>
      </section>

      <!-- 2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards Grid) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي البرامج المطروحة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">menu_book</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $courseCount }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">الدورات المرتبطة بالمركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">دورات نشطة ومعتمدة</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">verified</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $publishedCourseCount }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">منشورة</span>
          </div>
          <div class="kpi-footer-note">حالة الدورة: published</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">قيد المراجعة والتدقيق</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">pending_actions</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $draftCourseCount }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">مسودة</span>
          </div>
          <div class="kpi-footer-note">حالة الدورة: draft</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المتدربين المسجلين</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">group</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big font-poppins">{{ $enrollmentCount }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">تسجيل فعلي</span>
          </div>
          <div class="kpi-footer-note">إجمالي التسجيلات في دورات المركز</div>
        </div>
      </section>

      <!-- 3. شريط البحث والفلترة المتقدم (Filter & Search Bar) -->
      <section class="filter-search-container">
        <div class="filter-search-group">
          <div class="search-input-wrapper">
            <span class="material-symbols-outlined search-icon">search</span>
            <input placeholder="البحث عن اسم الدورة، المدرب، أو المجال..." type="text"/>
          </div>
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
            <option>جميع المسارات والتخصصات</option>
            <option>الذكاء الاصطناعي وعلوم البيانات</option>
            <option>البرمجة وهندسة البرمجيات</option>
            <option>تصميم واجهات وتجربة المستخدم</option>
            <option>الأمن السيبراني وشبكات الحاسب</option>
            <option>إدارة الأعمال والمشاريع الاحترافية</option>
          </select>
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
            <option>جميع الحالات</option>
            <option>معتمدة ونشطة (18)</option>
            <option>قيد المراجعة (4)</option>
            <option>بحاجة لتعديلات (1)</option>
            <option>مسودة (1)</option>
          </select>
        </div>
        <div class="flex items-center gap-2">
          <select class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
            <option>الترتيب: الأكثر تسجيلاً</option>
            <option>الترتيب: الأعلى تقييماً</option>
            <option>الترتيب: الأحدث إضافة</option>
            <option>الترتيب: السعر من الأعلى</option>
          </select>
        </div>
      </section>

      <!-- 4. شبكة البطاقات الغنية للدورات -->
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($courses as $course)
          <article class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-all flex flex-col relative overflow-hidden group">
            <div class="flex justify-between items-start mb-3">
              <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold {{ data_get($course, 'status') === 'published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                  <span class="material-symbols-outlined text-[13px]">{{ data_get($course, 'status') === 'published' ? 'check_circle' : 'pending' }}</span>
                  {{ data_get($course, 'status', 'غير محدد') }}
                </span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ data_get($course, 'level', 'غير محدد') }}</span>
              </div>
              <span class="text-xs text-slate-400 font-poppins">#{{ data_get($course, 'id') }}</span>
            </div>

            <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-1">{{ data_get($course, 'title', 'دورة بدون عنوان') }}</h3>
            <p class="text-xs text-slate-500 mb-3 line-clamp-2">{{ data_get($course, 'description', 'لا يوجد وصف للدورة.') }}</p>

            <div class="flex items-center gap-2 mb-3 pb-3 border-b border-slate-100 text-xs text-slate-600">
              <span class="px-2 py-1 rounded-lg bg-blue-50 text-blue-700">{{ data_get($course, 'category', 'غير مصنف') }}</span>
              <span class="text-slate-300">•</span>
              <span>{{ data_get($course, 'delivery_mode', 'غير محدد') }}</span>
            </div>

            <div class="mt-auto flex items-center justify-between pt-2">
              <div class="flex items-center gap-3 text-xs text-slate-500 font-poppins">
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">schedule</span> {{ data_get($course, 'duration', '—') }} {{ data_get($course, 'duration_unit', '') }}</span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">group</span> {{ number_format(data_get($course, 'enrollment_count', 0)) }} مسجل</span>
              </div>
              <span class="font-bold text-sm text-blue-600 font-poppins">{{ number_format((float) data_get($course, 'price', 0), 2) }} {{ data_get($course, 'currency', 'SAR') }}</span>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
              @centerCan('courses.edit')
              <a href="{{ route('center.courses.edit', $course->id) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-700 hover:bg-slate-50 transition-colors">تعديل</a>
              @endcenterCan
              @if (($course->status ?? '') !== 'published')
                <form method="POST" action="{{ route('center.courses.publish', $course->id) }}">
                  @csrf
                  <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] font-bold text-emerald-700 hover:bg-emerald-100 transition-colors">نشر</button>
                </form>
              @endif
              @centerCan('courses.delete')
              <form method="POST" action="{{ route('center.courses.destroy', $course->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذه الدورة؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[11px] font-bold text-red-700 hover:bg-red-100 transition-colors">حذف</button>
              </form>
              @endcenterCan
            </div>
          </article>
        @empty
          <div class="xl:col-span-3 md:col-span-2 p-8 text-center text-slate-500 rounded-2xl border border-dashed border-slate-200 bg-white">
            لا توجد دورات مرتبطة بهذا المركز في قاعدة البيانات.
          </div>
        @endforelse
      </div>
      <!-- 5. شريط الترقيم والتنقل السفلي (Pagination Footer) -->
      <div class="table-pagination-footer rounded-2xl border border-slate-200 bg-white">
        <span>عرض 1 إلى {{ $courseCount }} من أصل {{ $courseCount }} دورة تدريبية مسجلة</span>
        <div class="pagination-btn-group">
          {{ $courses->links() }}
        </div>
      </div>

    </main>
  </div>

  <!-- Add Course Modal -->
  <div class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm transition-opacity opacity-0" id="addCourseModal">
    <div class="bg-white w-full max-w-lg mx-4 rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300" id="addCourseModalContent">
      <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600">add_circle</span>
          <h3 class="text-lg font-bold text-slate-900">إضافة دورة تدريبية جديدة</h3>
        </div>
        <button class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200 transition-colors" onclick="toggleAddCourseModal()">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form method="POST" action="{{ route('center.courses.store') }}" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
        @csrf
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">عنوان الدورة التدريبية</label>
          <input name="title" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" placeholder="مثال: هندسة الأوامر وتطبيقات الذكاء الاصطناعي" type="text" required>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">المجال / التصنيف</label>
            <input name="category" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none bg-white" type="text" placeholder="تقنية المعلومات والذكاء الاصطناعي">
          </div>

          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">المستوى</label>
            <select name="level" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none bg-white">
              <option value="">اختر المستوى</option>
              <option value="beginner">مبتدئ</option>
              <option value="intermediate">متوسط</option>
              <option value="advanced">متقدم</option>
              <option value="all">كافة المستويات</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">عدد الساعات التدريبية</label>
            <input name="duration" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none font-poppins" placeholder="مثال: 36" type="number" min="1">
          </div>

          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رسوم التسجيل (ريال)</label>
            <input name="price" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none font-poppins" placeholder="0 = مجانية" type="number" min="0" step="0.01">
          </div>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">نبذة تعريفية ومخرجات التعلم</label>
          <textarea name="description" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none h-24 resize-none" placeholder="اكتب وصفاً موجزاً للدورة وأبرز المهارات المكتسبة..."></textarea>
        </div>

        <div class="p-6 -mx-6 -mb-6 mt-2 border-t border-slate-200 flex justify-end gap-3 bg-slate-50">
          <button class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200 transition-colors border border-slate-200" onclick="toggleAddCourseModal()" type="button">إلغاء</button>
          <button class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors" type="submit">إرسال للمراجعة</button>
        </div>
      </form>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../../js/center-sidebar.js"></script>
  <script>
    function toggleAddCourseModal() {
      const modal = document.getElementById('addCourseModal');
      const content = document.getElementById('addCourseModalContent');
      if (!modal) return;
      
      if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
          modal.classList.remove('opacity-0');
          modal.classList.add('opacity-100');
          if (content) {
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
          }
        });
      } else {
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        if (content) {
          content.classList.remove('scale-100');
          content.classList.add('scale-95');
        }
        setTimeout(() => {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }, 300);
      }
    }

    // تفعيل أزرار خيارات الدورات (more_vert)
    document.querySelectorAll('button:has(.material-symbols-outlined)').forEach(btn => {
      if (btn.querySelector('.material-symbols-outlined')?.textContent.trim() === 'more_vert') {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          showCenterToast('خيارات الدورة: تعديل المحتوى، إيقاف التسجيل، أو الأرشفة', 'info');
        });
      }
    });
  </script>
</body>
</html>
