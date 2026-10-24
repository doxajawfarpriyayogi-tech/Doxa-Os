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
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="DoxaOS">
<meta name="theme-color" content="#F4F7F9">
<meta name="pwa-sw-url" content="{{ asset('sw.js') }}">
<meta name="pwa-icon-url" content="{{ asset('android-chrome-192x192.png') }}">

<!-- Critical Anti-FOUC & Anti-Black-Flash Inline CSS (Instant Paint) -->
<style>
    html, body {
        background-color: #F4F7F9 !important;
        background: #F4F7F9 !important;
        color: #0F172A;
        margin: 0;
        padding: 0;
    }
    html[data-theme="dark"], html[data-theme="dark"] body {
        background-color: #0B0E14 !important;
        background: #0B0E14 !important;
        color: #C8CDD8;
    }
</style>

<!-- Dark Mode: Apply BEFORE paint to prevent flash -->
<script>
(function() {
    var savedTheme = localStorage.getItem('doxa-theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    var metaTheme = document.querySelector('meta[name="theme-color"]');
    if (metaTheme) {
        metaTheme.setAttribute('content', savedTheme === 'dark' ? '#0B0E14' : '#F4F7F9');
    }
})();
</script>

<!-- Master Typography & Fonts Partial -->
@include('admin.partials.font')

<!-- FontAwesome 6 Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Master Modular Stylesheets with Stable Cache Version -->
<link rel="stylesheet" href="{{ asset('assets/css/pwa.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/sidebar.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/leads.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/telecalling.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/forms.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/tables.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/modals.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/dialer.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/social.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/meta.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/system-config.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/mobile.css') }}?v=2.2.0">
<link rel="stylesheet" href="{{ asset('assets/css/form-validator.css') }}?v=2.2.0">

@stack('styles')
@yield('styles')

