<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="app-url" content="{{ url('/') }}">
<meta name="heartbeat-url" content="{{ route('admin.staff.attendance.heartbeat') }}">
<meta name="tab-close-url" content="{{ route('admin.staff.attendance.tab-close') }}">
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

<!-- Instant Anti-FOUC, Anti-Glitch Theme & Layout Preload Guard -->
<script>
(function() {
    // 1. Immediately disable transitions during page load to prevent "adi vangi" animation glitch
    document.documentElement.classList.add('preload');
    
    // 2. Synchronously set theme before ANY styles or body elements render
    var savedTheme = localStorage.getItem('doxa-theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    var metaTheme = document.querySelector('meta[name="theme-color"]');
    if (metaTheme) {
        metaTheme.setAttribute('content', savedTheme === 'dark' ? '#0B0E14' : '#F4F7F9');
    }

    // 3. Synchronously restore sidebar collapsed state so it never jumps from 250px to 76px
    if (localStorage.getItem('doxa-sidebar-collapsed') === 'true' && window.innerWidth > 991) {
        document.documentElement.classList.add('sidebar-is-collapsed');
    }
})();
</script>

<!-- Critical Anti-FOUC & Anti-Black-Flash Inline CSS (Instant Paint) -->
<style>
    /* Strict transition suppression while page is loading */
    html.preload,
    html.preload *,
    html.preload *::before,
    html.preload *::after {
        -webkit-transition: none !important;
        -moz-transition: none !important;
        -o-transition: none !important;
        -ms-transition: none !important;
        transition: none !important;
    }

    html, body {
        background-color: #F4F7F9 !important;
        background: #F4F7F9 !important;
        color: #0F172A;
        margin: 0;
        padding: 0;
        overflow-x: clip !important;
        --text-dark: #0F172A;
        --text-body: #334155;
        --text-muted: #64748B;
        --text-faint: #94A3B8;
    }
    .app-container {
        overflow-x: clip !important;
    }
    .main-wrapper {
        overflow-x: clip !important;
    }
    html[data-theme="dark"], html[data-theme="dark"] body {
        background-color: #0B0E14 !important;
        background: #0B0E14 !important;
        color: #F1F5F9 !important;
        --text-dark: #F8FAFC !important;
        --text-body: #CBD5E1 !important;
        --text-muted: #94A3B8 !important;
        --text-faint: #64748B !important;
    }

    /* Instant collapsed sidebar layout guard */
    html.sidebar-is-collapsed .sidebar {
        width: 76px !important;
        min-width: 76px !important;
        max-width: 76px !important;
    }
    html.sidebar-is-collapsed .main-wrapper {
        margin-left: 76px !important;
        width: calc(100% - 76px) !important;
        max-width: calc(100vw - 76px) !important;
    }
    html.sidebar-is-collapsed .sidebar .brand-name,
    html.sidebar-is-collapsed .sidebar .brand-tagline,
    html.sidebar-is-collapsed .sidebar .nav-label,
    html.sidebar-is-collapsed .sidebar .nav-badge,
    html.sidebar-is-collapsed .sidebar .nav-section-chevron,
    html.sidebar-is-collapsed .sidebar .sidebar-collapse-btn,
    html.sidebar-is-collapsed .sidebar .sidebar-help-card,
    html.sidebar-is-collapsed .sidebar .sidebar-watermark-art {
        display: none !important;
    }

    /* Instant topbar layout guard so it never overlaps or shifts on load & stays sticky */
    .topbar {
        height: 68px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        box-sizing: border-box !important;
        position: sticky !important;
        top: 0 !important;
        z-index: 1000 !important;
        background: rgba(255, 255, 255, 0.92) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(226, 232, 240, 0.85) !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
    }
    html[data-theme="dark"] .topbar {
        background: rgba(15, 19, 27, 0.96) !important;
        border-bottom: 1px solid #232938 !important;
    }
    .topbar-left {
        min-width: 0 !important;
        flex: 1 1 auto !important;
        overflow: hidden !important;
    }
    .topbar-omni-search-wrap {
        flex: 0 0 280px !important;
        min-width: 180px !important;
        max-width: 360px !important;
        margin: 0 6px !important;
        z-index: 95 !important;
    }
</style>

<!-- Master Typography & Fonts Partial -->
@include('admin.partials.font')

<!-- FontAwesome 6 Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Master Modular Stylesheets with Dynamic Filemtime Cache Busting -->
<link rel="stylesheet" href="{{ asset('assets/css/pwa.css') }}?v={{ @filemtime(public_path('assets/css/pwa.css')) ?? '2.2.0' }}">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ @filemtime(public_path('assets/css/app.css')) ?? '2.2.6' }}">
<link rel="stylesheet" href="{{ asset('assets/css/sidebar.css') }}?v={{ @filemtime(public_path('assets/css/sidebar.css')) ?? '2.2.5' }}">
<link rel="stylesheet" href="{{ asset('assets/css/leads.css') }}?v={{ @filemtime(public_path('assets/css/leads.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/telecalling.css') }}?v={{ @filemtime(public_path('assets/css/telecalling.css')) ?? '2.2.3' }}">
<link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}?v={{ @filemtime(public_path('assets/css/buttons.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/forms.css') }}?v={{ @filemtime(public_path('assets/css/forms.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/tables.css') }}?v={{ @filemtime(public_path('assets/css/tables.css')) ?? '2.2.6' }}">
<link rel="stylesheet" href="{{ asset('assets/css/modals.css') }}?v={{ @filemtime(public_path('assets/css/modals.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/dialer.css') }}?v={{ @filemtime(public_path('assets/css/dialer.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}?v={{ @filemtime(public_path('assets/css/toast.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/social.css') }}?v={{ @filemtime(public_path('assets/css/social.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/meta.css') }}?v={{ @filemtime(public_path('assets/css/meta.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/system-config.css') }}?v={{ @filemtime(public_path('assets/css/system-config.css')) ?? '2.2.1' }}">
<link rel="stylesheet" href="{{ asset('assets/css/mobile.css') }}?v={{ @filemtime(public_path('assets/css/mobile.css')) ?? '2.2.5' }}">
<link rel="stylesheet" href="{{ asset('assets/css/form-validator.css') }}?v={{ @filemtime(public_path('assets/css/form-validator.css')) ?? '2.3.1' }}">

@stack('styles')
@yield('styles')



<!-- DoxaOS QA Polish: Empty States, Table Overflow, Select Arrows & Badge Alignment -->
<style>
    /* 1. Prevent horizontal overflow / right-side clipping across all pages */
    .main-wrapper, .content-body, .content-container {
        min-width: 0 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .table-responsive, .table-wrapper, .crm-table-wrap, .data-table-wrap {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    /* 2. Center all table empty-state rows (override td:last-child right-alignment) */
    table tbody tr td[colspan],
    table tbody tr td.table-empty-row {
        text-align: center !important;
        display: table-cell !important;
        vertical-align: middle !important;
        white-space: normal !important;
    }
    table tbody tr td[colspan] > div,
    table tbody tr td[colspan] > form,
    table tbody tr td.table-empty-row > div {
        margin-left: auto !important;
        margin-right: auto !important;
    }

    /* 3. Fix duplicate dropdown arrows on custom <select> inputs */
    select.form-select-custom,
    select.form-control-custom,
    select.table-filter-select {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
    }

    /* 4. Fix status pill icon/text overlap (e.g. UNPAID badge on /admin/invoices) */
    .temp-pill-hot, .temp-pill-warm, .temp-pill-cold {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px !important;
        white-space: nowrap !important;
        line-height: 1.2 !important;
    }

    /* 5. Keep KPI cards responsive without right-edge clipping */
    .crm-kpi-card, .crm-kpi-card-link {
        min-width: 0 !important;
        box-sizing: border-box !important;
    }
    .kpi-info-value, .kpi-info-label, .kpi-info-sub {
        overflow-wrap: anywhere;
    }
</style>
