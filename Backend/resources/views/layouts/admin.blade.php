<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'لوحة الإدارة') — NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

  {{-- CSS المشترك لبوابة الأدمن --}}
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/centers.css') }}">
  <style>
    .admin-flash { padding: 12px 18px; border-radius: 12px; margin-bottom: 16px; font-size: 13px; font-weight: 700; }
    .admin-flash.success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
    .admin-flash.error   { background: #FFF1F2; border: 1px solid #FECDD3; color: #9F1239; }
    /* زر الهامبرغر مخفي على الكمبيوتر؛ admin-sidebar.css يظهره عند 991px وأقل */
    .topbar-hamburger-btn { display: none; }
  </style>

  @stack('styles')
</head>
<body data-page="@yield('active', 'overview')">

  @include('partials.admin-header')

  {{-- خلفية التعتيم للجوال --}}
  <div class="mobile-sidebar-backdrop" id="mobileSidebarBackdrop"></div>

  <div class="layout admin-app-layout @yield('layout_class')" id="mainAdminLayout">
    {{-- القائمة الجانبية: بتتبنى من admin-sidebar.js حسب data-active --}}
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="@yield('active', 'overview')"></aside>

    <main class="main admin-content-body @yield('main_class')" id="adminMainContent">
      @if (session('success') || session('status'))
        <div class="admin-flash success">✓ {{ session('success') ?? session('status') }}</div>
      @endif
      @if (session('error'))
        <div class="admin-flash error">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="admin-flash error">{{ $errors->first() }}</div>
      @endif

      @yield('content')
    </main>
  </div>

  {{-- فورم تسجيل الخروج (يستخدمه الهيدر والسايدبار) --}}
  <form id="adminLogoutForm" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>

  @stack('modals')

  {{-- مسارات السايدبار (اختياري: الصفحة تقدر تضيف مسارات إضافية) --}}
  <script>
    window.AdminDashboardRoutes = Object.assign({
      overview: @json(route('admin.admin-dashboard')),
      students: @json(route('admin.admin-student-management')),
      universities: @json(route('admin.admin-universities-management')),
      questions: @json(route('admin.admin-question-management')),
      scholarships: @json(route('admin.admin-scholarships')),
      jobs: @json(route('admin.admin-jobs')),
      centers: @json(route('admin.admin-centers')),
      aiAssistant: @json(route('admin.admin-ai-assistant')),
      settings: @json(route('admin.admin-settings-general'))
    }, window.AdminDashboardRoutes || {});
  </script>
  <script src="{{ asset('js/admin-sidebar.js') }}"></script>

  {{-- قائمة الحساب المنسدلة: الداشبورد عنده سكربت خاص فيها، فيتخطاها عبر @section('skip_account_js') --}}
  @hasSection('skip_account_js')
  @else
  <script>
    (function () {
      var trigger = document.getElementById('accountTrigger');
      var dropdown = document.getElementById('accountDropdown');
      if (!trigger || !dropdown) return;
      var wrap = trigger.closest('.account-wrap');
      function setOpen(open) {
        dropdown.classList.toggle('open', open);
        if (wrap) wrap.classList.toggle('open', open);
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      }
      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        setOpen(!dropdown.classList.contains('open'));
      });
      document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target)) setOpen(false);
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
      });
    })();
  </script>
  @endif

  @stack('scripts')
</body>
</html>