<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>الفواتير والمدفوعات الضريبية | مركز التدريب — NextStep AI</title>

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
    <!-- القائمة الجانبية الموحدة بعرض 280 بكسل -->
    <aside class="sidebar center-sidebar" id="centerSidebar" data-active="billing"></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            الفوترة والامتثال الضريبي • متوافق مع هيئة الزكاة والضريبة والجمارك (ZATCA)
          </div>
          <div class="flex items-center gap-3">
            <button onclick="openCenterModal('paymentMethodModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">credit_card</span>
              تحديث وسيلة الدفع
            </button>
            <button onclick="exportCenterData('csv', 'الكشف_الضريبي_السنوي_2024')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">receipt</span>
              الكشف الضريبي السنوي
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">الفواتير وسجل المدفوعات الضريبية</h1>
        <p class="dash-hero-subtitle">
          استعراض وتحميل الفواتير الإلكترونية المعتمدة برمز الاستجابة السريعة (QR)، إدارة البطاقات المصرفية، ومتابعة العمليات المالية لمركزك.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">إجمالي المدفوعات المسددة:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($paidAmount, 2) }} ر.س</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">الفواتير الضريبية:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($invoiceCount) }} فاتورة صادرة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">الفواتير المستحقة:</span>
            <span class="hero-pill-val text-emerald-300">{{ number_format($outstandingAmount, 2) }} ر.س</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">البطاقة الافتراضية:</span>
            <span class="hero-pill-val font-poppins">مدى Mada •••• 8824</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المدفوعات المسددة</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">verified</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($paidAmount, 2) }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">مسدد بالكامل</span>
          </div>
          <div class="kpi-footer-note">ريال سعودي إجمالي المعاملات لعام 2024</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">الفواتير الضريبية ZATCA</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">receipt_long</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($invoiceCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">المرحلة الثانية (ربط)</span>
          </div>
          <div class="kpi-footer-note">فواتير إلكترونية متوافقة مع الأنظمة السعودية</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">الفاتورة القادمة المتوقعة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">event_upcoming</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">1,490</span>
            <span class="kpi-trend-badge kpi-trend-blue">15 تشرين ثاني 2025</span>
          </div>
          <div class="kpi-footer-note">ريال سعودي تجديد باقة التميز السنوية</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">ضريبة القيمة المضافة المسددة (15%)</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined">account_balance</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">6,286</span>
            <span class="kpi-trend-badge kpi-trend-mint">15% VAT</span>
          </div>
          <div class="kpi-footer-note">ريال سعودي مسجلة في الإقرار الضريبي</div>
        </div>
      </section>

      <!-- 3. لوحة وسيلة الدفع ومعاينة الاستحقاق (Bento Grid) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- وسيلة الدفع الحالية -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[18px]">credit_card</span>
                </span>
                <h3 class="text-base font-bold text-slate-900">وسيلة الدفع الأساسية</h3>
              </div>
              <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">نشطة وموثقة</span>
            </div>

            <!-- بطاقة بنكية سعودية أنيقة -->
            <div class="bg-gradient-to-tr from-slate-900 via-blue-950 to-indigo-900 text-white rounded-2xl p-5 shadow-md relative overflow-hidden my-3">
              <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-blue-500/20 rounded-full blur-xl pointer-events-none"></div>
              <div class="flex justify-between items-center mb-6">
                <span class="text-xs font-bold tracking-wider text-slate-300">أكاديمية رواد المستقبل</span>
                <span class="px-2.5 py-1 bg-white/10 rounded-md text-[11px] font-bold text-white font-poppins">mada / مدى</span>
              </div>
              <div class="font-poppins text-lg tracking-widest font-bold mb-4">
                •••• •••• •••• 8824
              </div>
              <div class="flex justify-between items-center text-[11px] text-slate-300 font-poppins">
                <span>EXP: 12/27</span>
                <span>DEBIT CARD</span>
              </div>
            </div>
            
            <p class="text-xs text-slate-500 mt-2">
              يتم خصم الاشتراكات والتجديدات تلقائياً من هذه البطاقة. لا توجد أي مدفوعات متأخرة.
            </p>
          </div>

          <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button onclick="openCenterModal('paymentMethodModal')" class="btn-primary flex-1 text-xs h-10 flex items-center justify-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]">edit</span>
              تغيير أو إضافة بطاقة
            </button>
          </div>
        </div>

        <!-- تفاصيل الفاتورة القادمة والبيانات الضريبية -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div>
                <h3 class="text-base font-bold text-slate-900">البيانات الضريبية وتفاصيل الاستحقاق القادم</h3>
                <p class="text-xs text-slate-500 mt-0.5">الرقم الضريبي الموحد للمنشأة: <span class="font-poppins font-bold text-slate-700">310293847200003</span></p>
              </div>
              <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">دورة الفوترة السنوية</span>
            </div>

            <div class="bg-slate-50 border border-slate-200/60 rounded-xl p-4 space-y-3 mb-4">
              <div class="flex justify-between items-center text-xs">
                <span class="text-slate-600">اشتراك باقة التميز الأكاديمي السنوية (2025 - 2026):</span>
                <span class="font-bold text-slate-900 font-poppins">1,490.00 ر.س</span>
              </div>
              <div class="flex justify-between items-center text-xs">
                <span class="text-slate-600">ضريبة القيمة المضافة VAT (15%):</span>
                <span class="font-bold text-slate-900 font-poppins">223.50 ر.س</span>
              </div>
              <div class="flex justify-between items-center text-xs text-emerald-600 font-bold">
                <span>خصم الدفع السنوي (20% وفر مطبق):</span>
                <span class="font-poppins">- 350.00 ر.س</span>
              </div>
              <div class="border-t border-slate-200 pt-2 flex justify-between items-center text-sm font-bold">
                <span class="text-slate-900">المبلغ الإجمالي المستحق في 15 تشرين ثاني 2025:</span>
                <span class="text-blue-600 font-poppins text-base">1,363.50 ر.س</span>
              </div>
            </div>

            <div class="flex items-start gap-3 p-3 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-800 text-xs">
              <span class="material-symbols-outlined text-[18px] text-emerald-600 mt-0.5">verified_user</span>
              <p>
                كافة فواتير منصة NextStep AI تصدر إلكترونياً بصيغة XML وPDF مشفرة ومتوافقة بالكامل مع اشتراطات هيئة الزكاة والضريبة والجمارك (الفاتورة الإلكترونية - فاتورة).
              </p>
            </div>
          </div>

          <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>تاريخ إصدار الفاتورة الأولى: 15 تشرين ثاني 2023</span>
            <span class="font-bold text-slate-700">الحالة: سداد تلقائي مفعل</span>
          </div>
        </div>
      </div>

      <!-- 4. جدول سجل الفواتير الإلكترونية المعتمدة (Invoices Data Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">سجل الفواتير الضريبية الرسمية</h2>
            <p class="text-xs text-slate-500 mt-0.5">جميع الفواتير السابقة مع تفاصيل الضريبة ورمز التحقق QR.</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-bold">إجمالي الفواتير: 14</span>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>رقم الفاتورة</th>
                <th>الوصف / الخدمة المقدمة</th>
                <th>تاريخ الفاتورة</th>
                <th>المبلغ قبل الضريبة</th>
                <th>ضريبة القيمة المضافة (15%)</th>
                <th>الإجمالي المسدد (ر.س)</th>
                <th>طريقة الدفع</th>
                <th>الحالة</th>
                <th>تحميل PDF</th>
              </tr>
            </thead>
              @forelse($invoices ?? [] as $invoice)
                <tr>
                  <td>
                    <span class="font-poppins font-bold text-xs text-blue-600">{{ $invoice->invoice_number ?? '—' }}</span>
                  </td>
                  <td>
                    <div class="font-bold text-slate-900 text-sm">{{ $invoice->description ?? 'فاتورة اشتراك' }}</div>
                  </td>
                  <td>
                    <span class="font-poppins text-xs text-slate-600">{{ $invoice->issued_at ?? '—' }}</span>
                  </td>
                  <td>
                    <span class="font-poppins text-xs text-slate-800">{{ number_format($invoice->subtotal ?? 0, 2) }} ر.س</span>
                  </td>
                  <td>
                    <span class="font-poppins text-xs text-slate-800">{{ number_format($invoice->tax_amount ?? 0, 2) }} ر.س</span>
                  </td>
                  <td>
                    <span class="font-poppins font-bold text-slate-900 text-sm">{{ number_format($invoice->total_amount ?? 0, 2) }} ر.س</span>
                  </td>
                  <td>
                    <span class="text-xs font-bold text-slate-700">{{ $invoice->payment_method ?? '—' }}</span>
                  </td>
                  <td>
                    <span class="status-badge {{ ($invoice->status ?? '') === 'paid' ? 'status-badge-active' : 'status-badge-pending' }}">
                      {{ ($invoice->status ?? '') === 'paid' ? 'مسددة بالكامل' : ($invoice->status ?? '—') }}
                    </span>
                  </td>
                  <td>
                    {{-- TODO: route invoices.download غير موجودة بعد --}}
                    <button class="p-1.5 rounded-lg text-slate-400" disabled title="قريباً">
                      <span class="material-symbols-outlined text-[18px]">download</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="p-6 text-center text-slate-500">لا توجد فواتير مسجلة لهذا المركز حتى الآن.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- تذييل الجدول -->
        <div class="table-pagination-footer">
          <div class="text-xs text-slate-500">
            عرض <span class="font-bold text-slate-800 font-poppins">{{ $invoices->count() ?? 0 }}</span> فاتورة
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

  <!-- ======================================================================
       3. نافذة منبثقة: تحديث وسيلة الدفع (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="paymentMethodModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">credit_card</span>
          تحديث وسيلة الدفع والبطاقة المصرفية
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('paymentMethodModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="center-modal-body space-y-4">
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">الاسم المدون على البطاقة</label>
          <input class="form-input w-full text-sm font-cairo" placeholder="أكاديمية رواد المستقبل للتدريب" type="text"/>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">رقم البطاقة (مدى / فيزا / ماستركارد)</label>
          <input class="form-input w-full text-sm font-poppins" placeholder="4000 1234 5678 8824" type="text"/>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">تاريخ الانتهاء (شهر / سنة)</label>
            <input class="form-input w-full text-sm font-poppins" placeholder="MM/YY" type="text"/>
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رمز الأمان (CVC/CVV)</label>
            <input class="form-input w-full text-sm font-poppins" placeholder="123" type="password"/>
          </div>
        </div>

        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-2">
          <span class="material-symbols-outlined text-emerald-600 text-[18px]">lock</span>
          <p class="text-xs text-slate-600">
            بيانات بطاقتك مشفرة بالكامل بتشفير بنكي 256-bit ومتوافقة مع معايير PCI-DSS وبوابة الدفع السعودية مدى.
          </p>
        </div>
      </div>

      <div class="center-modal-footer">
        <button class="btn-ghost" onclick="closeCenterModal('paymentMethodModal')">إلغاء</button>
        <button class="btn-primary" onclick="showCenterToast('تم حفظ وتحديث وسيلة الدفع بنجاح!', 'success'); closeCenterModal('paymentMethodModal');">
          حفظ البطاقة
        </button>
      </div>
    </div>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="../../js/center-sidebar.js"></script>
</body>
</html>
