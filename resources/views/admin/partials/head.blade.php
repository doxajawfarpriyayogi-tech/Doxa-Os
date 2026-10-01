<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — Doxa Business OS</title>

<!-- Favicons & App Icons -->
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">

<!-- Dark Mode: Apply BEFORE paint to prevent flash -->
<script>
(function() {
    var savedTheme = localStorage.getItem('doxa-theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
})();
</script>

<!-- Master Typography & Fonts Partial -->
@include('admin.partials.font')

<!-- FontAwesome 6 Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Master Modular Stylesheets with Cache Buster -->
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/sidebar.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/leads.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/telecalling.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/forms.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/tables.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/modals.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/dialer.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/social.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/meta.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('assets/css/system-config.css') }}?v={{ time() }}">

@stack('styles')
@yield('styles')

