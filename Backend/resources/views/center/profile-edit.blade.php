<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>تعديل الملف التعريفي للمركز | مركز التدريب — NextStep AI</title>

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
  <link rel="stylesheet" href="{{ asset('css/center-portal.css') }}">
  <link rel="stylesheet" href="{{ asset('css/center-sidebar.css') }}">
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
    <aside
      class="sidebar center-sidebar"
      id="centerSidebar"
      data-active="profile"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
    ></aside>

    <!-- المحتوى الرئيسي الفسيح والمكتمل بالبيانات -->
    <main class="center-content-panel flex flex-col gap-6">

      <!-- Header & Action Buttons -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 mb-2">
            <span class="material-symbols-outlined text-[16px]">edit_square</span>
            تعديل بيانات وهوية المركز العام
          </div>
          <h1 class="text-2xl font-bold text-slate-900">إدارة وتحديث الملف التعريفي للمركز</h1>
          <p class="text-xs text-slate-500 mt-1">قم بتحديث معلومات المركز، الشعار، صورة الغلاف، وبيانات الاتصال والاعتمادات الرسمية.</p>
        </div>

        <div class="flex items-center gap-3">
          <a href="{{ route('center.profile') }}" class="btn-ghost text-xs h-10 px-4 border border-slate-200 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">visibility</span>
            معاينة الملف التعريفي
          </a>
          <button type="submit" class="btn-primary text-xs h-10 px-5 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">save</span>
            حفظ كافة التغييرات
          </button>
        </div>
      </div>

      <!-- Main Form Container -->
      <form id="profileEditForm" method="POST" action="{{ route('center.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PATCH')
        @if (session('status'))
          <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-700">
            {{ session('status') }}
          </div>
        @endif

        <!-- 1. الصور والهوية البصرية للمركز (Cover & Logo) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">image</span>
            الهوية البصرية والغلاف الرقمي
          </h2>

          <div class="space-y-6">
            <!-- غلاف المركز -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-2">صورة الغلاف (Banner)</label>
              <div class="relative w-full h-44 md:h-56 rounded-2xl overflow-hidden border border-slate-200 bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-900 group">
                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                  <button type="button" class="px-4 py-2 bg-white text-slate-900 rounded-xl text-xs font-bold shadow-lg flex items-center gap-1.5 hover:bg-slate-50" onclick="document.getElementById('coverFileInput').click()">
                    <span class="material-symbols-outlined text-[16px]">upload</span>
                    تغيير صورة الغلاف
                  </button>
                </div>
            <input type="file" id="logoFileInput" name="logo" accept="image/*" class="hidden">
              </div>
              <p class="text-[11px] text-slate-400 mt-1.5">المقاس الموصى به: 1200×400 بكسل، بتنسيق JPG أو PNG (الحد الأقصى 5 ميغابايت).</p>
            </div>

            <!-- شعار المركز (Logo) -->
            <div class="flex items-center gap-5 pt-2">
              <div class="relative w-24 h-24 rounded-2xl overflow-hidden border-2 border-slate-200 bg-white shadow-sm flex-shrink-0 flex items-center justify-center group">
              @if($center->logo_path)
    <img src="{{ asset('storage/' . $center->logo_path) }}" alt="{{ $center->name }}" class="w-16 h-16 object-cover rounded-xl">
@else
    <img src="{{ asset('assets/logo.png') }}" alt="شعار المركز" class="w-16 h-16 object-contain">
@endif
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                  <button type="button" class="p-1.5 bg-white text-slate-900 rounded-lg shadow hover:bg-slate-50" onclick="document.getElementById('logoFileInput').click()">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                  </button>
                </div>
                <input type="file" id="logoFileInput" accept="image/*" class="hidden" onchange="showCenterToast('تم اختيار شعار جديد للمركز', 'info')">
              </div>

              <div>
                <h4 class="text-sm font-bold text-slate-900">شعار الأكاديمية التدريبية</h4>
                <p class="text-xs text-slate-500 mt-0.5">يظهر الشعار بجانب اسم المركز في كافة الشهادات المعتمدة والصفحات العامة.</p>
                <button type="button" class="mt-2.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-1.5" onclick="document.getElementById('logoFileInput').click()">
                  <span class="material-symbols-outlined text-[16px]">add_photo_alternate</span>
                  رفع شعار بديل
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. المعلومات الأساسية والتراخيص (Legal & Basic Info) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">domain</span>
            البيانات الأساسية والتراخيص الحكومية
          </h2>

          <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">اسم المركز التدريبي (عربي)</label>
                <input type="text" name="name" class="form-input w-full text-sm font-cairo" value="{{ old('name', $center->name) }}" required>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">اسم المركز بالإنجليزية</label>
                <input type="text" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">رقم ترخيص التدريب TVTC</label>
                <input type="text" class="form-input w-full text-sm font-poppins bg-slate-50" readonly value="غير متاح في قاعدة البيانات">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">رقم السجل التجاري CR</label>
                <input type="text" class="form-input w-full text-sm font-poppins bg-slate-50" readonly value="غير متاح في قاعدة البيانات">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">الرقم الضريبي ZATCA</label>
                <input type="text" class="form-input w-full text-sm font-poppins bg-slate-50" readonly value="غير متاح في قاعدة البيانات">
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">النبذة التعريفية ورسالة المركز</label>
              <textarea class="form-input w-full text-sm font-cairo h-28 leading-relaxed" readonly>غير متاح في قاعدة البيانات</textarea>
            </div>
          </div>
        </div>

        <!-- 3. بيانات الاتصال والموقع الجغرافي (Contact & Location) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">contact_phone</span>
            بيانات الاتصال والعنوان الوطني
          </h2>

          <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">البريد الإلكتروني الرسمي</label>
                <input type="email" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">رقم الهاتف الموحد</label>
                <input type="tel" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">واتساب خدمة العملاء</label>
                <input type="tel" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">العنوان الوطني والمدينة</label>
                <input type="text" class="form-input w-full text-sm font-cairo" value="غير متاح في قاعدة البيانات" readonly>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">الموقع الإلكتروني الرسمي</label>
                <input type="url" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. روابط قنوات التواصل الاجتماعي (Social Media) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">share</span>
            روابط قنوات التواصل الاجتماعي
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">منصة إكس (Twitter / X)</label>
              <input type="text" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">لينكد إن (LinkedIn)</label>
              <input type="text" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">يوتيوب (YouTube)</label>
              <input type="text" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">إنستغرام (Instagram)</label>
              <input type="text" class="form-input w-full text-sm font-poppins" value="غير متاح في قاعدة البيانات" readonly>
            </div>
          </div>
        </div>

        <!-- أزرار الحفظ السفلية -->
        <div class="flex items-center justify-end gap-3 pt-4">
          <a href="{{ route('center.profile') }}" class="btn-ghost text-xs h-10 px-5 border border-slate-200">إلغاء</a>
          <button type="submit" class="btn-primary text-xs h-10 px-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">save</span>
            حفظ كافة التغييرات
          </button>
        </div>
      </form>

    </main>
  </div>

  <!-- سكريبت القائمة الجانبية الموحد والتفاعل -->
  <script src="{{ asset('js/center-sidebar.js') }}"></script>
  <script>
  </script>
</body>
</html>
