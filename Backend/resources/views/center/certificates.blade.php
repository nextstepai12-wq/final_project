<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إدارة الشهادات والاعتمادات | مركز التدريب — NextStep AI</title>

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
    <aside
      class="sidebar center-sidebar"
      id="centerSidebar"
      data-active="certificates"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
      data-course-count="{{ $sidebarCourseCount }}"
      data-student-count="{{ $sidebarStudentCount }}"
      data-certificate-count="{{ $certificateCount }}"
    ></aside>

    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. البانر الترحيبي الموسع لإدارة الشهادات (Unified Hero Banner) -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Accredited Credentials & Verification • الاعتماد والشهادات الرقمية</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إدارة الشهادات وقوالب التخرج المعتمدة</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                <span>التحقق الرقمي المباشر</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count">{{ number_format($certificateCount) }} شهادة مُصدرة</span>
              </span>
            </div>
            <p class="dash-hero-desc">تصميم قوالب الشهادات الرسمية، ربط الأختام والتواقيع الرقمية المشفرة، إدارة التحقق الفوري عبر الـ QR Code وبوابات التوظيف الوطنية.</p>
          </div>

          <div class="dash-hero-actions">
            <button onclick="openCenterModal('newTemplateModal')" type="button" class="btn-primary-action">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>إنشاء قالب جديد</span>
            </button>
            <button onclick="openCenterModal('sealModal')" type="button" class="btn-outline-action">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 8v8M8 12h8"></path></svg>
              <span>الختم والتوقيع الرسمي</span>
            </button>
          </div>
        </div>
      </section>

      <!-- 2. شبكة المؤشرات الإحصائية الأربعة (4 KPI Cards Grid) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الشهادات المصدرة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">workspace_premium</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($certificateCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-up">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">شهادات رقمية موثقة ومعتمدة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">قوالب التصميم النشطة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">style</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-blue">لا توجد قوالب مسجلة</span>
          </div>
          <div class="kpi-footer-note">لا يوجد جدول قوالب مرتبط بالمركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">شهادات قيد التدقيق</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">hourglass_top</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($pendingCertificateCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">قيد المراجعة</span>
          </div>
          <div class="kpi-footer-note">بانتظار الاعتماد الأكاديمي</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">نسبة الموثوقية الرقمية</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">verified_user</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big font-poppins">{{ $certificateCount > 0 ? round(($certificateCount - $pendingCertificateCount) / $certificateCount * 100, 1) : 0 }}%</span>
            <span class="kpi-trend-badge kpi-trend-mint">حسب الحالة</span>
          </div>
          <div class="kpi-footer-note">ربط مباشر بنظام التحقق السحابي</div>
        </div>
      </section>

      <!-- 3. قسم قوالب الشهادات (Templates Grid) -->
      <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">style</span>
            <h2 class="text-base font-bold text-slate-900">قوالب الشهادات المعتمدة</h2>
          </div>
          <span class="text-xs text-slate-500 font-poppins">لا توجد قوالب في قاعدة البيانات</span>
        </div>

        <div class="p-6 text-center text-slate-500 rounded-2xl border border-dashed border-slate-200 bg-slate-50">
          لا توجد قوالب شهادات مرتبطة بالمركز في قاعدة البيانات.
        </div>
      </section>
      <!-- Recent Certificates List -->
      <section class="flex flex-col gap-4 relative">
        <div class="flex justify-between items-center border-b border-slate-200/80 pb-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">history</span>
            <h2 class="text-base font-bold text-slate-900">أحدث الشهادات المُصدرة</h2>
          </div>
          <button class="text-blue-600 hover:text-blue-700 text-xs font-bold flex items-center gap-1" onclick="showCenterToast('يتم عرض كافة الشهادات المصدرة (إجمالي {{ $certificateCount }} شهادة)', 'info')">
            <span>عرض الكل</span>
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
          </button>
        </div>

        <div class="center-table-card">
          <div class="overflow-x-auto">
            <table class="center-data-table">
              <thead>
                <tr>
                  <th>اسم الطالب</th>
                  <th>الدورة التدريبية</th>
                  <th>تاريخ الإصدار</th>
                  <th>حالة QR Code</th>
                  <th class="text-center">إجراءات</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($certificates as $certificate)
                  <tr>
                    <td class="font-bold text-slate-900">{{ data_get($certificate, 'student_name', 'غير محدد') }}</td>
                    <td class="text-slate-600">{{ data_get($certificate, 'course_title', 'غير محدد') }}</td>
                    <td class="text-slate-500 font-poppins">{{ data_get($certificate, 'issued_at', 'غير محدد') }}</td>
                    <td><span class="status-badge {{ data_get($certificate, 'status') === 'issued' || data_get($certificate, 'status') === 'approved' ? 'status-badge-active' : 'status-badge-pending' }}">{{ data_get($certificate, 'status', 'غير محدد') }}</span></td>
                    <td class="text-center">
                      <div class="flex items-center justify-center gap-1.5">
                        @if (in_array(data_get($certificate, 'status'), ['pending', 'under_review']))
                          @centerCan('certs.issue')
                          <form method="POST" action="{{ route('center.certificates.approve', data_get($certificate, 'id')) }}" onsubmit="return confirm('هل تريد اعتماد هذه الشهادة وإصدارها للمتدرب؟')">
                            @csrf
                            @method('PATCH')
                            <button class="px-2 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors" title="اعتماد الشهادة" type="submit">
                              اعتماد
                            </button>
                          </form>
                          @endcenterCan
                        @endif
                        <button class="text-slate-400 p-1.5 rounded-lg" title="تحميل الشهادة" type="button" disabled>
                          <span class="material-symbols-outlined text-[18px]">download</span>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="p-6 text-center text-slate-500">لا توجد شهادات مرتبطة بهذا المركز في قاعدة البيانات.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Settings Section -->
      <section class="flex flex-col gap-4 mt-2">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600">settings</span>
          <h2 class="text-base font-bold text-slate-900">إعدادات الأختام والتواقيع</h2>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="flex flex-col gap-4 md:border-l md:border-slate-100 md:pl-8">
            <h3 class="text-sm font-bold text-slate-900">الختم الرسمي للمركز</h3>
            <div class="flex items-center gap-4">
              <div class="w-20 h-20 rounded-full border-2 border-dashed border-slate-200 bg-slate-50 flex flex-col items-center justify-center text-slate-400 hover:border-blue-500 hover:text-blue-600 cursor-pointer transition-colors" onclick="openCenterModal('sealModal')">
                <span class="material-symbols-outlined text-[20px]">add_photo_alternate</span>
                <span class="text-[10px] mt-0.5">رفع ختم</span>
              </div>
              <div class="flex-1">
                <p class="text-xs text-slate-500 mb-2">قم برفع صورة بخلفية شفافة (PNG) للختم الرسمي للمركز.</p>
                <button class="text-blue-600 border border-slate-200 px-3.5 py-1.5 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors" onclick="openCenterModal('sealModal')">
                  إدارة الأختام
                </button>
              </div>
            </div>
          </div>
          <div class="flex flex-col gap-4">
            <h3 class="text-sm font-bold text-slate-900">توقيع المدير المعتمد</h3>
            <div class="flex items-center gap-4">
              <div class="w-28 h-16 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 flex flex-col items-center justify-center text-slate-400 hover:border-blue-500 hover:text-blue-600 cursor-pointer transition-colors" onclick="openCenterModal('sealModal')">
                <span class="material-symbols-outlined text-[20px]">draw</span>
                <span class="text-[10px] mt-0.5">رفع توقيع</span>
              </div>
              <div class="flex-1">
                <p class="text-xs text-slate-500 mb-2">قم برفع التوقيع الرقمي للمدير ليتم إدراجه تلقائياً.</p>
                <button class="text-blue-600 border border-slate-200 px-3.5 py-1.5 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors" onclick="openCenterModal('sealModal')">
                  تحديث التوقيع
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- New Template Modal -->
  <div class="center-modal-backdrop hidden" id="newTemplateModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">workspace_premium</span>
          إنشاء قالب شهادة جديد
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('newTemplateModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
      <div class="center-modal-body space-y-4">
        {{-- TODO: route center.certificates.templates.store pending --}}
        <form method="POST" action="#" onsubmit="event.preventDefault(); showCenterToast('قريباً', 'info');">
          @csrf
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">اسم القالب</label>
            <input name="name" class="form-input w-full text-sm" placeholder="مثال: شهادة التميز في البرمجة والذكاء الاصطناعي" type="text" required>
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">نوع الشهادة</label>
            <select name="type" class="form-input w-full text-sm">
              <option>شهادة إتمام واجتياز دورة</option>
              <option>شهادة تميز وتفوق أكاديمي</option>
              <option>شهادة حضور ورشة عمل</option>
              <option>شهادة دبلوم مهني معتمد</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">النمط البصري للقالب</label>
            <div class="grid grid-cols-2 gap-3">
              <label class="cursor-pointer">
                <input checked name="t_style" type="radio" class="sr-only peer"/>
                <div class="p-3 rounded-xl border border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 flex flex-col items-center gap-1 text-center">
                  <span class="material-symbols-outlined text-blue-600">brush</span>
                  <span class="text-xs font-bold">عصري أزرق (NextStep)</span>
                </div>
              </label>
              <label class="cursor-pointer">
                <input name="t_style" type="radio" class="sr-only peer"/>
                <div class="p-3 rounded-xl border border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 flex flex-col items-center gap-1 text-center">
                  <span class="material-symbols-outlined text-amber-600">military_tech</span>
                  <span class="text-xs font-bold">ذهبي ملكي كلاسيكي</span>
                </div>
              </label>
            </div>
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">تضمين رمز التحقق الرقمي (QR Verification)</label>
            <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
              <input checked type="checkbox" name="qr_enabled" value="1" class="rounded text-blue-600"/>
              تفعيل التحقق التلقائي المباشر عبر منصة NextStep AI
            </label>
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">ملف القالب</label>
            <input name="template_file" type="file" accept=".png,.jpg,.pdf" class="form-input w-full text-sm">
          </div>

          <div class="center-modal-footer">
            <button type="button" class="btn-ghost" onclick="closeCenterModal('newTemplateModal')">إلغاء</button>
            <button type="submit" class="btn-primary">حفظ القالب</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Seal / Signature Modal -->
  <div class="center-modal-backdrop hidden" id="sealModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">verified</span>
          تحديث الختم والتوقيع الرقمي
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('sealModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
      <div class="center-modal-body space-y-4">
        <div class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-blue-500 cursor-pointer bg-slate-50 transition-colors">
          <span class="material-symbols-outlined text-3xl text-slate-400">upload_file</span>
          <p class="text-xs font-bold text-slate-700 mt-2">انقر لاختيار ملف الختم أو التوقيع</p>
          <p class="text-[11px] text-slate-400 mt-1">PNG شفاف بدقة عالية حتى 5 ميجابايت</p>
        </div>
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">اسم المسؤول الموقع</label>
          <input class="form-input w-full text-sm" placeholder="د. أحمد التميمي - المشرف الأكاديمي" type="text"/>
        </div>
      </div>
      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('sealModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تم تحديث بيانات الختم والتوقيع المعتمد!'); closeCenterModal('sealModal');">اعتماد وحفظ</button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../../js/center-sidebar.js"></script>
</body>
</html>
