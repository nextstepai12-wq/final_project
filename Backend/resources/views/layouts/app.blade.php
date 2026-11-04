<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'NextStep AI')</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/header.css') }}" rel="stylesheet">
<link href="{{ asset('css/footer.css') }}" rel="stylesheet">
<link href="{{ asset('css/header.css') }}" rel="stylesheet">
<link href="{{ asset('css/header-dashboard-account.css') }}" rel="stylesheet">

@stack('styles')
</head>
<body class="@yield('body_class')">

@include('partials.header')
<div class="header-spacer"></div>

@yield('content')

@unless(View::hasSection('hide_footer'))
    @include('partials.footer')
@endunless

<script src="{{ asset('js/header-index.js') }}"></script>
<script src="{{ asset('js/notifications-bell.js') }}"></script>
@stack('scripts')
</body>
</html>
