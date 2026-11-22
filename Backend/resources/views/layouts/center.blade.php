<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'لوحة المركز') — NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

  {{-- Tailwind CDN + إعدادات NextStep --}}
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            'brand-navy': '#16233D', 'brand-blue': '#2F6BFF', 'brand-cyan': '#35D0FF', 'brand-mint': '#16C088',
            'surface-light': '#F8FAFC', 'card-border': '#E2E8F0',
            primary: '#16233D', secondary: '#2F6BFF', background: '#F8FAFC', surface: '#FFFFFF',
            'surface-container': '#F1F5F9', 'surface-container-low': '#F8FAFC', 'surface-container-lowest': '#FFFFFF',
            'surface-container-high': '#E2E8F0', 'surface-container-highest': '#CBD5E1',
            'on-surface': '#16233D', 'on-surface-variant': '#64748B', 'outline-variant': '#E2E8F0',
            'secondary-container': '#EEF4FF', 'on-secondary-container': '#2F6BFF',
            error: '#EF4444', 'error-container': '#FEE2E2', 'on-error': '#FFFFFF', 'on-error-container': '#991B1B'
          },
          fontFamily: { sans: ['Cairo', 'Poppins', 'sans-serif'], cairo: ['Cairo', 'sans-serif'], poppins: ['Poppins', 'sans-serif'] }
        }
      }
    };
  </script>

  {{-- CSS بوابة المركز المشترك --}}
  <link rel="stylesheet" href="{{ asset('css/center-portal.css') }}">
  <link rel="stylesheet" href="{{ asset('css/center-sidebar.css') }}">

  @stack('styles')
</head>
<body>

  @include('partials.center-header')

  <div class="center-layout-wrap" id="mainCenterLayout">
    {{-- القائمة الجانبية: بتتبنى من center-sidebar.js حسب الـ data-* --}}
    <aside class="sidebar center-sidebar" id="centerSidebar"
           data-active="@yield('active', 'overview')"
           data-center-name="{{ $navCenter->name ?? '' }}"
           data-center-status="{{ $navCenter->status ?? 'active' }}"
           data-course-count="{{ $navCourseCount ?? 0 }}"
           data-student-count="{{ $navStudentCount ?? 0 }}"
           data-certificate-count="{{ $navCertificateCount ?? 0 }}"></aside>

    <main class="center-content-panel flex flex-col gap-6">
      @if (session('success') || session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-bold px-4 py-3">✓ {{ session('success') ?? session('status') }}</div>
      @endif
      @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 text-red-800 text-sm font-bold px-4 py-3">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 text-red-800 text-sm font-bold px-4 py-3">{{ $errors->first() }}</div>
      @endif

      @yield('content')
    </main>
  </div>

  @stack('modals')
<script src="{{ asset('js/notifications-bell.js') }}"></script>
  <script src="{{ asset('js/center-sidebar.js') }}"></script>
  @stack('scripts')
</body>
</html>
