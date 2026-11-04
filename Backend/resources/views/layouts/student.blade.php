<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'لوحة الطالب | NextStep AI')</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- CSS المشترك فقط --}}
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">

@stack('styles')
<link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body>


@include('partials.header')

<div class="layout">
    @include('partials.student-sidebar')
    <main class="main">
        @yield('content')
    </main>
</div>
@include('partials.student-floating-widgets')

@stack('modals')
<script src="{{ asset('js/header-index.js') }}"></script>
<script src="{{ asset('js/notifications-bell.js') }}"></script>
@stack('scripts')

</body>
</html>
