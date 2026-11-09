<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>التقييمات وآراء المتدربين | مركز التدريب — NextStep AI</title>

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
      data-active="reviews"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
      data-course-count="{{ $sidebarCourseCount }}"
      data-student-count="{{ $sidebarStudentCount }}"
      data-certificate-count="{{ $sidebarCertificateCount }}"
    ></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">
      @if(session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
      @endif
      @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            جودة التدريب ورضا المستفيدين • تقييمات موثقة ومطابقة للهيئة
          </div>
          <div class="flex items-center gap-3">
            <button onclick="exportCenterData('csv', 'تقرير_تقييمات_الطلاب_والجودة')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">download</span>
              تصدير التقييمات
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">التقييمات والمراجعات الأكاديمية</h1>
        <p class="dash-hero-subtitle">
          إدارة آراء الطلاب وخريجي البرامج التدريبية، الرد الرسمي للأكاديمية، وتحليل مؤشرات الرضا لقياس جودة المدربين والمحتوى التعليمي.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">التقييم العام:</span>
            <span class="hero-pill-val font-poppins text-amber-300">{{ $averageRating !== null ? $averageRating . ' / 5.0 ★' : 'غير متاح' }}</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">إجمالي المراجعات:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($reviewCount) }} مراجعة موثقة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">نسبة الرضا الإيجابي:</span>
            <span class="hero-pill-val font-poppins">{{ $positiveRate !== null ? $positiveRate . '% إيجابي' : 'غير متاح' }}</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">بانتظار الرد:</span>
            <span class="hero-pill-val font-poppins text-cyan-300">{{ number_format($pendingReplyCount) }} مراجعة</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">متوسط التقييم العام للمركز</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $averageRating !== null ? $averageRating : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">امتياز أكاديمي</span>
          </div>
          <div class="kpi-footer-note">من إجمالي {{ number_format($reviewCount) }} تقييماً موثقاً</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">التقييمات الإيجابية (4 & 5 نجوم)</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">thumb_up</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $positiveRate !== null ? $positiveRate . '%' : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-up">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">{{ number_format($positiveReviewCount) }} تقييماً من أصل {{ number_format($reviewCount) }}</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معدل رد المركز الرسمي</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">forum</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-blue">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد حقل لقياس زمن الرد</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مراجعات بانتظار الرد</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">pending_actions</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($pendingReplyCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">بدون رد</span>
          </div>
          <div class="kpi-footer-note">تحتاج تعليقاً وتفاعلاً رسمياً من الإدارة</div>
        </div>
      </section>

      <!-- 3. ملخص النجوم والفلترة (Rating Distribution & Filters) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- بطاقة توزيع النجوم -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-base font-bold text-slate-900">توزيع تقييمات الطلاب</h3>
              <span class="text-xs font-bold text-slate-400">{{ number_format($reviewCount) }} تقييم</span>
            </div>

            <div class="flex items-center gap-5 mb-5 pb-5 border-b border-slate-100">
              <div class="text-center">
                <div class="text-4xl font-bold font-poppins text-slate-900 mb-1">{{ $averageRating !== null ? $averageRating : '—' }}</div>
                <div class="flex items-center text-amber-400 text-sm">
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                </div>
              </div>
              <div class="text-xs text-slate-500 leading-relaxed">
                تقييم موثق لشهادات إتمام البرامج عبر منصة NextStep AI بالربط مع المؤسسة العامة للتدريب التقني.
              </div>
            </div>

            <!-- أشرطة النجوم -->
            <div class="space-y-2.5">
              @foreach ($ratingDistribution as $rating => $distribution)
                <div class="flex items-center gap-2 text-xs">
                  <span class="w-12 font-bold text-slate-700">{{ $rating }} نجوم</span>
                  <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-amber-400 rounded-full" style="width: {{ $distribution['percentage'] }}%;"></div></div>
                  <span class="w-12 text-left font-poppins font-bold text-slate-500">{{ $distribution['percentage'] }}% ({{ number_format($distribution['count']) }})</span>
                </div>
              @endforeach
            </div>          </div>
        </div>

        <!-- قائمة المراجعات والردود -->
        <div class="lg:col-span-2 space-y-4">
          <!-- شريط الفلترة السريع -->
          <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
              <select class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
                <option>جميع الدورات والبرامج</option>
                <option>معسكر هندسة الذكاء الاصطناعي</option>
                <option>تطوير تطبيقات الويب Full-Stack</option>
                <option>تحليل البيانات الضخمة Python</option>
                <option>الأمن السيبراني ISO 27001</option>
              </select>
              <select class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
                <option>كل التقييمات (5 إلى 1 نجوم)</option>
                <option>5 نجوم فقط (ممتاز)</option>
                <option>4 نجوم فقط (جيد جداً)</option>
                <option>أقل من 4 نجوم</option>
              </select>
            </div>
            <select class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white outline-none">
              <option>الأحدث أولاً</option>
              <option>الأعلى تقييماً</option>
              <option>بانتظار رد المركز</option>
            </select>
          </div>

          <!-- قائمة التقييمات المفصلة -->
          <div class="space-y-4">
            @forelse ($reviews as $review)
              @php
                $reviewerName = $review->reviewer_name ?: 'مستخدم المركز';
                $initials = collect(preg_split('/\s+/', trim($reviewerName)))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
              @endphp
              <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 mb-3">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm font-poppins">{{ $initials ?: '؟' }}</div>
                    <div>
                      <div class="flex items-center gap-2"><h4 class="text-sm font-bold text-slate-900">{{ $reviewerName }}</h4><span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700"><span class="material-symbols-outlined text-[12px]">verified</span>تقييم موثق</span></div>
                      <p class="text-xs text-slate-500">{{ $review->course_title ?? 'بدون دورة مرتبطة' }} • {{ $review->created_at }}</p>
                    </div>
                  </div>
                  <div class="flex flex-col sm:items-end"><div class="flex items-center text-amber-400">@for ($star = 1; $star <= 5; $star++)<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">{{ $star <= $review->rating ? 'star' : 'star_border' }}</span>@endfor</div><span class="text-[11px] text-slate-400 font-poppins mt-0.5">{{ $review->rating }} / 5</span></div>
                </div>
                <p class="text-xs text-slate-700 leading-relaxed mb-4">{{ $review->comment ?: 'لا يوجد تعليق نصي.' }}</p>
                @if ($review->response)
                  <div class="bg-blue-50/70 border-r-4 border-blue-600 rounded-xl p-3.5 mr-3"><div class="flex items-center justify-between mb-1"><div class="flex items-center gap-2"><span class="material-symbols-outlined text-blue-600 text-[16px]">reply</span><span class="text-xs font-bold text-blue-900">رد رسمي من إدارة المركز:</span></div><span class="text-[10px] text-blue-600 font-poppins">{{ $review->responded_at ?? 'تم الرد' }}</span></div><p class="text-xs text-blue-950/80 leading-relaxed">{{ $review->response }}</p></div>
                @else
                  @centerCan('reviews.respond')
                  <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100"><button onclick="openReplyModal({{ $review->id }}, @js($review->reviewer_name ?? 'مستخدم'), @js($review->course_title ?? ''))" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5" type="button"><span class="material-symbols-outlined text-[16px]">reply</span>كتابة الرد الرسمي الآن</button></div>
                  @endcenterCan
                @endif
              </div>
            @empty
              <div class="bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">لا توجد تقييمات لهذا المركز في قاعدة البيانات.</div>
            @endforelse
          </div>          <!-- تذييل ترقيم الصفحات -->
          <div class="table-pagination-footer mt-4">
            <div class="text-xs text-slate-500">
              عرض <span class="font-bold text-slate-800 font-poppins">1 - {{ $reviews->count() }}</span> من أصل <span class="font-bold text-slate-800 font-poppins">{{ $reviews->count() }}</span> تقييماً ومراجعة
            </div>
            <div class="pagination-buttons">
              <button class="pagination-btn disabled">السابق</button>
              <button class="pagination-btn active">1</button>
              <button class="pagination-btn">2</button>
              <button class="pagination-btn">3</button>
              <button class="pagination-btn">التالي</button>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- ======================================================================
       3. نافذة منبثقة: كتابة رد رسمي (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="replyModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">reply</span>
          الرد الرسمي على تقييم المتدرب
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('replyModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">المتدرب والدورة</label>
          <input id="replyReviewerInfo" class="form-input w-full text-sm font-cairo bg-slate-50" readonly value="" type="text"/>
        </div>

        <form id="replyForm" method="POST" action="">
          @csrf
          @method('PATCH')
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">نص الرد الرسمي</label>
            <textarea name="response" class="form-input w-full text-sm font-cairo h-28" placeholder="اكتب رد الأكاديمية الرسمي بكل مهنية وترحيب..." required></textarea>
          </div>

          <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600 text-[18px]">verified</span>
            <p class="text-xs text-blue-800">
              سيظهر الرد تحت التقييم في صفحة المركز العامة ويتم إشعار المتدرب فوراً بالرد عبر بريده الإلكتروني.
            </p>
          </div>

          <div class="center-modal-footer">
            <button type="button" class="btn-ghost" onclick="closeCenterModal('replyModal')">إلغاء</button>
            <button type="submit" class="btn-primary">نشر الرد الرسمي</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    /**
     * الهدف: فتح Modal الرد مع تمرير بيانات التقييم الحقيقية
     */
    function openReplyModal(reviewId, reviewerName, courseTitle) {
      var form = document.getElementById('replyForm');
      if (form) form.action = '/center/reviews/' + reviewId + '/response';
      var info = document.getElementById('replyReviewerInfo');
      if (info) info.value = reviewerName + ' — ' + (courseTitle || 'بدون دورة');
      openCenterModal('replyModal');
    }
  </script>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
