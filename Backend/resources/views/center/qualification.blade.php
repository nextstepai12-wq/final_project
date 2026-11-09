<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>الاعتماد والتأهيل الأكاديمي | مركز التدريب — NextStep AI</title>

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
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="qualification"></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            الاعتماد الأكاديمي والمهني • موثق ومعتمد رسمياً لدى TVTC & NELC
          </div>
          <div class="flex items-center gap-3">
            <button onclick="exportCenterData('pdf', 'شهادة_الاعتماد_الأكاديمي_TVTC')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">verified</span>
              تحميل شهادة الاعتماد
            </button>
            <button onclick="openCenterModal('requestAuditModal')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">fact_check</span>
              طلب تدقيق / تجديد
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">الاعتماد والتأهيل المهني للمركز التدريبي</h1>
        <p class="dash-hero-subtitle">
          متابعة حالة الترخيص الرسمي لدى المؤسسة العامة للتدريب التقني والمهني (TVTC)، تدقيق متطلبات التعليم الإلكتروني (NELC)، والامتثال لمعايير الجودة الوطنية.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">رقم الترخيص الرسمي:</span>
            <span class="hero-pill-val font-poppins text-cyan-300">{{ data_get($latestQualification, 'title', 'غير متاح') }}</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">حالة الاعتماد:</span>
            <span class="hero-pill-val text-emerald-300">{{ data_get($latestQualification, 'status', 'غير متاح') }}</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">درجة التدقيق:</span>
            <span class="hero-pill-val font-poppins">{{ $approvedQualificationCount }} / {{ $qualificationCount }}</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">صلاحية الترخيص:</span>
            <span class="hero-pill-val font-poppins">{{ data_get($latestQualification, 'expires_at', 'غير متاح') }}</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">حالة الاعتماد الأكاديمي</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">verified_user</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big text-2xl font-bold">{{ $approvedQualificationCount }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">وثيقة معتمدة</span>
          </div>
          <div class="kpi-footer-note">من أصل {{ $qualificationCount }} وثيقة مرتبطة بالمركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مؤشر الامتثال والجودة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">analytics</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $qualificationCount > 0 ? round(($approvedQualificationCount / $qualificationCount) * 100, 1) : 0 }}%</span>
            <span class="kpi-trend-badge kpi-trend-blue">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">نسبة الوثائق بحالة approved</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">المعايير المكتملة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">task_alt</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $qualificationCount }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">وثيقة مسجلة</span>
          </div>
          <div class="kpi-footer-note">عدد سجلات التأهيل المرتبطة بالمركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">موعد التدقيق والتجديد</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">event_available</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big font-poppins text-2xl">{{ data_get($latestQualification, 'expires_at', '—') }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">تاريخ الانتهاء</span>
          </div>
          <div class="kpi-footer-note">آخر وثيقة مسجلة في قاعدة البيانات</div>
        </div>
      </section>

      <!-- 3. مستودع الوثائق والشهادات الرسمية (Documents Bento) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
          <div>
            <h2 class="text-base font-bold text-slate-900">مستودع التراخيص والوثائق الرسمية للمركز</h2>
            <p class="text-xs text-slate-500 mt-0.5">التراخيص المعتمدة الصادرة من الهيئات والجهات الحكومية في المملكة العربية السعودية.</p>
          </div>
          <button onclick="openCenterModal('requestAuditModal')" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">upload_file</span>
            رفع وثيقة جديدة
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
          @forelse ($qualifications as $qualification)
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-50 hover:border-blue-300 transition-all flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-3">
                  <span class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">badge</span>
                  </span>
                  <span class="text-[10px] font-bold px-2 py-0.5 {{ $qualification->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} rounded-md">
                    {{ $qualification->status === 'approved' ? 'معتمد' : $qualification->status }}
                  </span>
                </div>
                <h4 class="text-xs font-bold text-slate-900 mb-1">{{ $qualification->title }}</h4>
                <p class="text-[11px] text-slate-500 mb-3">{{ $qualification->type ?: 'وثيقة' }} • {{ $qualification->expires_at ? 'تنتهي في ' . $qualification->expires_at : 'لا يوجد تاريخ انتهاء' }}</p>
              </div>
              <div class="pt-3 border-t border-slate-200/60 flex items-center justify-between">
                <span class="text-[10px] text-slate-400 font-poppins">{{ $qualification->file_path ? 'ملف' : 'لا يوجد ملف' }}</span>
                <button class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1" type="button">
                  <span class="material-symbols-outlined text-[16px]">download</span>
                  تحميل
                </button>
              </div>
            </div>
          @empty
            <div class="col-span-full p-6 text-center text-slate-500 rounded-xl border border-dashed border-slate-200 bg-slate-50">
              لا توجد وثائق أو تراخيص مرتبطة بهذا المركز في قاعدة البيانات.
            </div>
          @endforelse
        </div>
      </section>

      <!-- 4. جدول معايير الجودة والامتثال الأكاديمي (Compliance Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">سجل استيفاء معايير الجودة والتدقيق المؤسسي</h2>
            <p class="text-xs text-slate-500 mt-0.5">تفاصيل المعايير الـ 12 المشترطة من هيئة التدريب التقني والمهني والمركز الوطني للتعليم الإلكتروني.</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs text-emerald-600 font-bold bg-emerald-50 px-2.5 py-1 rounded-full">الامتثال: 100% مكتمل</span>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>العنوان</th>
                <th>النوع</th>
                <th>الحالة</th>
                <th>تاريخ الانتهاء</th>
                <th>ملاحظات المراجعة</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($qualifications as $qualification)
                <tr>
                  <td>
                    <div class="font-bold text-slate-900 text-sm">{{ data_get($qualification, 'title', 'غير محدد') }}</div>
                    <div class="text-xs text-slate-500">{{ data_get($qualification, 'reference', data_get($qualification, 'type', 'وثيقة مركزية')) }}</div>
                  </td>
                  <td>
                    <span class="font-bold text-slate-800 text-xs">{{ data_get($qualification, 'type', 'غير محدد') }}</span>
                  </td>
                  <td>
                    <span class="status-badge {{ data_get($qualification, 'status') === 'approved' ? 'status-badge-active' : 'status-badge-pending' }}">
                      {{ data_get($qualification, 'status', 'غير محدد') }}
                    </span>
                  </td>
                  <td>
                    <span class="font-poppins text-xs text-slate-600">{{ data_get($qualification, 'expires_at', 'غير محدد') }}</span>
                  </td>
                  <td>
                    <span class="text-xs text-slate-500">{{ data_get($qualification, 'review_notes', data_get($qualification, 'notes', 'لا توجد ملاحظات')) }}</span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="p-6 text-center text-slate-500">لا توجد وثائق أو تراخيص مرتبطة بهذا المركز.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

    </main>
  </div>

  <!-- ======================================================================
       3. نافذة منبثقة: طلب تدقيق وتحديث الترخيص (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="requestAuditModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">fact_check</span>
          طلب تدقيق أو رفع ترخيص محدث
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('requestAuditModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">نوع الطلب أو الوثيقة</label>
          <select class="form-input w-full text-sm font-cairo">
            <option>تحديث رخصة المنشأة TVTC</option>
            <option>إضافة مدرب معتمد جديد للسجل الأكاديمي</option>
            <option>اعتماد حقيبة تدريبية جديدة</option>
            <option>تحديث ترخيص التعليم الإلكتروني NELC</option>
          </select>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">رقم الترخيص / الوثيقة الجديد</label>
          <input class="form-input w-full text-sm font-poppins" placeholder="TVTC-CR-2024-XXXXX" type="text"/>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">رفع ملف الوثيقة (PDF أو صورة عالية الجودة)</label>
          <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-slate-50 cursor-pointer">
            <span class="material-symbols-outlined text-3xl text-blue-600 mb-1">cloud_upload</span>
            <p class="text-xs font-bold text-slate-700">اسحب الملف هنا أو انقر للتصفح</p>
            <p class="text-[11px] text-slate-400 mt-1">الحد الأقصى: 10 ميغابايت (PDF, JPG, PNG)</p>
          </div>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">ملاحظات إضافية للجنة التدقيق</label>
          <textarea class="form-input w-full text-sm font-cairo h-20" placeholder="أي تفاصيل ترغب في توضيحها لفريق التدقيق والاعتماد..."></textarea>
        </div>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('requestAuditModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تم إرسال طلب التدقيق وتحديث الوثائق بنجاح! سيتم فحصها خلال 24 ساعة.', 'success'); closeCenterModal('requestAuditModal');">
          إرسال طلب التدقيق
        </button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../js/center-sidebar.js"></script>
</body>
</html>
