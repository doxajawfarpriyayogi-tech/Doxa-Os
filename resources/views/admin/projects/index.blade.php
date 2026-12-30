@extends('layouts.admin')

@section('title', 'Projects & Portfolio Hub')

@push('styles')
<style>
/* Clickable KPI Filter Boxes */
.project-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
    margin-bottom: 14px;
}

.project-kpi-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    cursor: pointer;
    transition: all 0.22s ease-in-out;
    position: relative;
    user-select: none;
    text-decoration: none !important;
    display: block;
}

.project-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    border-color: #94A3B8;
}

.project-kpi-card.active {
    border-color: #4F46E5 !important;
    background: #FAF5FF !important;
    box-shadow: 0 6px 20px rgba(79, 70, 229, 0.12) !important;
}

.project-kpi-card.active-service {
    border-color: #0284C7 !important;
    background: #F0F9FF !important;
    box-shadow: 0 6px 20px rgba(2, 132, 199, 0.12) !important;
}

.project-kpi-card.active-progress {
    border-color: #10B981 !important;
    background: #F0FDF4 !important;
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.14) !important;
}

.project-kpi-card .kpi-indicator {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #F1F5F9;
    color: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    transition: all 0.2s;
}

.project-kpi-card.active .kpi-indicator {
    background: #4F46E5;
    color: #FFFFFF;
}

.project-kpi-card.active-service .kpi-indicator {
    background: #0284C7;
    color: #FFFFFF;
}

.project-kpi-card.active-progress .kpi-indicator {
    background: #10B981;
    color: #FFFFFF;
}

/* Category Filter Tabs */
.project-category-pills {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.project-category-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    border-radius: 9999px;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s ease;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
}

.project-category-pill:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
}

.project-category-pill.active {
    background: #0F172A;
    color: #FFFFFF;
    border-color: #0F172A;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.15);
}

.project-category-pill.active-product {
    background: linear-gradient(135deg, #7C3AED 0%, #6366F1 100%);
    color: #FFFFFF;
    border-color: #6366F1;
    box-shadow: 0 3px 12px rgba(124, 58, 237, 0.28);
}

.project-category-pill.active-service {
    background: linear-gradient(135deg, #0284C7 0%, #2563EB 100%);
    color: #FFFFFF;
    border-color: #0284C7;
    box-shadow: 0 3px 12px rgba(2, 132, 199, 0.28);
}

.project-category-pill.active-progress {
    background: linear-gradient(135deg, #059669 0%, #10B981 100%);
    color: #FFFFFF;
    border-color: #10B981;
    box-shadow: 0 3px 12px rgba(16, 185, 129, 0.28);
}

.pill-count-badge {
    padding: 2px 7px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 800;
    background: rgba(0, 0, 0, 0.08);
}

.project-category-pill.active .pill-count-badge,
.project-category-pill.active-product .pill-count-badge,
.project-category-pill.active-service .pill-count-badge,
.project-category-pill.active-progress .pill-count-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #FFFFFF;
}

/* Platform & Type Badges */
.badge-type-product {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: #FAF5FF;
    color: #7E22CE;
    border: 1px solid #E9D5FF;
    white-space: nowrap;
}

.badge-type-service {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: #F0F9FF;
    color: #0369A1;
    border: 1px solid #BAE6FD;
    white-space: nowrap;
}

.badge-platform {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 9999px;
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
    white-space: nowrap;
}

/* Dedicated Live View Link Button - Compact & Sleek */
.btn-open-live {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    line-height: 1.2;
}

.btn-open-live-product {
    background: linear-gradient(135deg, #7C3AED 0%, #6366F1 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(124, 58, 237, 0.22);
    border: 1px solid rgba(124, 58, 237, 0.4);
}

.btn-open-live-product:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.35);
    color: #FFFFFF !important;
}

.btn-open-live-service {
    background: linear-gradient(135deg, #0284C7 0%, #2563EB 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(2, 132, 199, 0.22);
    border: 1px solid rgba(2, 132, 199, 0.4);
}

.btn-open-live-service:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
    color: #FFFFFF !important;
}

/* Glowing Live Dot */
.live-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #34D399;
    box-shadow: 0 0 0 2px rgba(52, 211, 153, 0.35);
    animation: livePulse 2s infinite ease-in-out;
    display: inline-block;
}

@keyframes livePulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.35); opacity: 0.75; }
}

/* Direct Project Live URL Pill under title */
.project-url-link-preview {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 600;
    color: #4F46E5;
    background: #EEF2FF;
    border: 1px solid #C7D2FE;
    padding: 1px 7px;
    border-radius: 5px;
    text-decoration: none !important;
    transition: all 0.15s ease;
    max-width: 190px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.project-url-link-preview:hover {
    background: #E0E7FF;
    color: #3730A3;
    border-color: #A5B4FC;
}

/* Fluid Zero-Scroll Responsive Table Engine */
.doxa-table-container {
    overflow: hidden !important;
    border-radius: 14px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    width: 100% !important;
}

.table-responsive-wrapper {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    width: 100% !important;
    scrollbar-width: thin;
}

/* Elegant minimal scrollbar fallback only if viewport is tiny mobile (<600px) */
.table-responsive-wrapper::-webkit-scrollbar {
    height: 4px;
}

.table-responsive-wrapper::-webkit-scrollbar-track {
    background: transparent;
}

.table-responsive-wrapper::-webkit-scrollbar-thumb {
    background: rgba(203, 213, 225, 0.7);
    border-radius: 999px;
}

#projects-table {
    width: 100% !important;
    min-width: 0 !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
}

#projects-table th,
#projects-table td {
    padding: 9px 8px !important;
    vertical-align: middle !important;
}

#projects-table th:first-child,
#projects-table td:first-child {
    padding-left: 14px !important;
}

#projects-table th:last-child,
#projects-table td:last-child {
    padding-right: 14px !important;
}

/* Action button sizes to prevent cut off */
.table-actions-cell {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 4px !important;
    white-space: nowrap !important;
}

.table-actions-cell .btn-table-action {
    width: 26px !important;
    height: 26px !important;
    min-width: 26px !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 6px !important;
    font-size: 11px !important;
    flex-shrink: 0 !important;
}

/* Sticky Header on scroll */
.doxa-table thead th {
    position: sticky;
    top: 0;
    background: #F8FAFC;
    z-index: 4;
    border-bottom: 1.5px solid #E2E8F0;
}

/* ========================================================
   PROJECTS HUB DARK THEME HIGH-CONTRAST OVERRIDES
   ======================================================== */
html[data-theme="dark"] .project-kpi-card {
    background: #181D29 !important;
    border-color: #232938 !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35) !important;
}

html[data-theme="dark"] .project-kpi-card:hover {
    border-color: #6366F1 !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
}

html[data-theme="dark"] .project-kpi-card .kpi-indicator {
    background: #232938;
    color: transparent;
}

html[data-theme="dark"] .project-kpi-card.active {
    background: rgba(79, 70, 229, 0.18) !important;
    border-color: #6366F1 !important;
}
html[data-theme="dark"] .project-kpi-card.active .kpi-indicator {
    background: #6366F1 !important;
    color: #FFFFFF !important;
}

html[data-theme="dark"] .project-kpi-card.active-service {
    background: rgba(2, 132, 199, 0.18) !important;
    border-color: #38BDF8 !important;
}
html[data-theme="dark"] .project-kpi-card.active-service .kpi-indicator {
    background: #0284C7 !important;
    color: #FFFFFF !important;
}

html[data-theme="dark"] .project-kpi-card.active-progress {
    background: rgba(16, 185, 129, 0.18) !important;
    border-color: #34D399 !important;
}
html[data-theme="dark"] .project-kpi-card.active-progress .kpi-indicator {
    background: #10B981 !important;
    color: #FFFFFF !important;
}

html[data-theme="dark"] .project-kpi-card [style*="color: #0F172A"],
html[data-theme="dark"] .project-kpi-card [style*="color:#0F172A"] {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .project-kpi-card [style*="color: #64748B"],
html[data-theme="dark"] .project-kpi-card [style*="color:#64748B"],
html[data-theme="dark"] .project-kpi-card [style*="color: #6B7280"],
html[data-theme="dark"] .project-kpi-card [style*="color:#6B7280"] {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .project-category-pill {
    background: #181D29 !important;
    border-color: #232938 !important;
    color: #CBD5E1 !important;
}

html[data-theme="dark"] .project-category-pill:hover {
    background: #232938 !important;
    color: #FFFFFF !important;
}

html[data-theme="dark"] .project-category-pill.active {
    background: #4F46E5 !important;
    border-color: #6366F1 !important;
    color: #FFFFFF !important;
}

html[data-theme="dark"] .project-category-pill .pill-count-badge {
    background: rgba(255, 255, 255, 0.14) !important;
    color: inherit !important;
}

/* Projects Table Dark Overrides */
html[data-theme="dark"] .doxa-table thead th {
    background: #181D29 !important;
    border-bottom: 1.5px solid #232938 !important;
    color: #94A3B8 !important;
}

html[data-theme="dark"] #projects-table .table-user-name {
    color: #F8FAFC !important;
}

html[data-theme="dark"] #projects-table td div[style*="color: #1E293B"],
html[data-theme="dark"] #projects-table td div[style*="color:#1E293B"] {
    color: #E2E8F0 !important;
}

html[data-theme="dark"] #projects-table td div[style*="color: #581C87"],
html[data-theme="dark"] #projects-table td div[style*="color:#581C87"] {
    color: #C084FC !important;
}

html[data-theme="dark"] #projects-table td div[style*="color: #64748B"],
html[data-theme="dark"] #projects-table td div[style*="color:#64748B"],
html[data-theme="dark"] #projects-table td div[style*="color: #6B7280"],
html[data-theme="dark"] #projects-table td div[style*="color:#6B7280"] {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .badge-platform {
    background: #1E293B !important;
    border-color: #334155 !important;
    color: #CBD5E1 !important;
}

html[data-theme="dark"] .project-url-link-preview {
    background: #1E293B !important;
    border-color: #334155 !important;
    color: #A5B4FC !important;
}

html[data-theme="dark"] .badge-type-product {
    background: rgba(124, 58, 237, 0.15) !important;
    border-color: rgba(124, 58, 237, 0.3) !important;
    color: #C084FC !important;
}

html[data-theme="dark"] .badge-type-service {
    background: rgba(2, 132, 199, 0.15) !important;
    border-color: rgba(2, 132, 199, 0.3) !important;
    color: #38BDF8 !important;
}
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="form-page-header" style="margin-bottom: 14px;">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%); color: #4F46E5; border-color: #C7D2FE;">
            <i class="fa-solid fa-diagram-project"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Projects &amp; Portfolio Hub</h1>
            <p class="form-subtitle">Unified management for In-House Products &amp; Client Projects with Direct View Links</p>
        </div>
    </div>
    @if(!Auth::user()->isStaff() && !Auth::user()->isIntern())
    <div class="form-header-actions">
        <a href="{{ route('admin.projects.create', ['type' => request('type')]) }}" class="btn-form-submit" style="text-decoration: none !important; background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%); box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);">
            <i class="fa-solid fa-plus"></i> New Project
        </a>
    </div>
    @endif
</div>

<!-- 4 Executive KPI Metric Cards (Clickable) -->
<div class="project-kpi-grid">
    <!-- 1. All Projects -->
    <a href="{{ route('admin.projects.index') }}" class="project-kpi-card {{ !request('type') && !request('status') ? 'active' : '' }}" title="View all company and client projects">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(15, 23, 42, 0.06); color: #0F172A; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0;">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>
                <div>
                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">All Projects</div>
                    <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.1;">{{ $stats['total'] }}</div>
                    <div style="font-size: 10.5px; color: #64748B; margin-top: 2px;">Entire Portfolio</div>
                </div>
            </div>
            <div class="kpi-indicator">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </a>

    <!-- 2. In-House Products -->
    <a href="{{ route('admin.projects.index', ['type' => 'product']) }}" class="project-kpi-card {{ request('type') === 'product' ? 'active' : '' }}" title="View In-House Company Products (Amizdham, Bizcafe, Synzo, etc.)">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(124, 58, 237, 0.12); color: #7C3AED; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0;">
                    <i class="fa-solid fa-rocket"></i>
                </div>
                <div>
                    <div style="font-size: 10.5px; font-weight: 700; color: #7C3AED; text-transform: uppercase; letter-spacing: 0.04em;">In-House Products</div>
                    <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.1;">{{ $stats['product'] }}</div>
                    <div style="font-size: 10.5px; color: #6B7280; margin-top: 2px;">Amizdham, Bizcafe, Synzo, etc.</div>
                </div>
            </div>
            <div class="kpi-indicator">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </a>

    <!-- 3. Client Projects -->
    <a href="{{ route('admin.projects.index', ['type' => 'service']) }}" class="project-kpi-card {{ request('type') === 'service' ? 'active-service' : '' }}" title="View Client Solutions (Chennai Angadi, ZPlus, KMFly, etc.)">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(2, 132, 199, 0.12); color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0;">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <div>
                    <div style="font-size: 10.5px; font-weight: 700; color: #0284C7; text-transform: uppercase; letter-spacing: 0.04em;">Client Projects</div>
                    <div style="font-size: 22px; font-weight: 800; color: #0284C7; line-height: 1.1;">{{ $stats['service'] }}</div>
                    <div style="font-size: 10.5px; color: #6B7280; margin-top: 2px;">Chennai Angadi, ZPlus, etc.</div>
                </div>
            </div>
            <div class="kpi-indicator">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </a>

    <!-- 4. Active & In Progress -->
    <a href="{{ route('admin.projects.index', ['status' => 'IN_PROGRESS']) }}" class="project-kpi-card {{ request('status') === 'IN_PROGRESS' ? 'active-progress' : '' }}" title="Filter Active In-Progress Projects">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(16, 185, 129, 0.12); color: #059669; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0;">
                    <i class="fa-solid fa-bars-progress"></i>
                </div>
                <div>
                    <div style="font-size: 10.5px; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 0.04em;">In Progress</div>
                    <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.1;">{{ $stats['in_progress'] }}</div>
                    <div style="font-size: 10.5px; color: #64748B; margin-top: 2px;">{{ $stats['completed'] }} Launches Completed</div>
                </div>
            </div>
            <div class="kpi-indicator">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </a>
</div>

<!-- Category Tabs / Pills Switcher -->
<div class="project-category-pills" style="margin-bottom: 12px;">
    <a href="{{ route('admin.projects.index') }}" class="project-category-pill {{ !request('type') && !request('status') ? 'active' : '' }}">
        <i class="fa-solid fa-folder-tree"></i>
        <span>All Projects</span>
        <span class="pill-count-badge">{{ $stats['total'] }}</span>
    </a>
    <a href="{{ route('admin.projects.index', ['type' => 'product']) }}" class="project-category-pill {{ request('type') === 'product' ? 'active-product' : '' }}">
        <i class="fa-solid fa-rocket"></i>
        <span>In-House Products</span>
        <span class="pill-count-badge">{{ $stats['product'] }}</span>
    </a>
    <a href="{{ route('admin.projects.index', ['type' => 'service']) }}" class="project-category-pill {{ request('type') === 'service' ? 'active-service' : '' }}">
        <i class="fa-solid fa-briefcase"></i>
        <span>Client Projects</span>
        <span class="pill-count-badge">{{ $stats['service'] }}</span>
    </a>
    <a href="{{ route('admin.projects.index', ['status' => 'IN_PROGRESS']) }}" class="project-category-pill {{ request('status') === 'IN_PROGRESS' ? 'active-progress' : '' }}">
        <i class="fa-solid fa-bars-progress"></i>
        <span>In Progress</span>
        <span class="pill-count-badge">{{ $stats['in_progress'] }}</span>
    </a>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.projects.index') }}" class="doxa-table-toolbar" style="margin-bottom: 14px; padding: 10px 16px; align-items: center;">
    @if(request('type'))
        <input type="hidden" name="type" value="{{ request('type') }}">
    @endif

    <div class="table-toolbar-left" style="display: flex; align-items: center; gap: 8px; flex: 1; flex-wrap: wrap;">
        <!-- Search Input -->
        <div class="table-search-box" style="min-width: 170px; max-width: 240px; flex: 1;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ request('search') }}" placeholder="Search project name, client..." autocomplete="off">
        </div>

        <!-- Project Type Filter (if not locked by pill) -->
        @if(!request('type'))
        <select name="type" class="table-filter-select" style="max-width: 140px;">
            <option value="">All Categories</option>
            <option value="product" {{ request('type') == 'product' ? 'selected' : '' }}>🚀 In-House Products</option>
            <option value="service" {{ request('type') == 'service' ? 'selected' : '' }}>💼 Client Projects</option>
        </select>
        @endif

        <!-- Status Filter -->
        <select name="status" class="table-filter-select" style="max-width: 130px;">
            <option value="">All Statuses</option>
            <option value="NOT_STARTED" {{ request('status') == 'NOT_STARTED' ? 'selected' : '' }}>Not Started</option>
            <option value="IN_PROGRESS" {{ request('status') == 'IN_PROGRESS' ? 'selected' : '' }}>In Progress</option>
            <option value="ON_HOLD" {{ request('status') == 'ON_HOLD' ? 'selected' : '' }}>On Hold</option>
            <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>Completed</option>
            <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <!-- Platform Filter -->
        <select name="platform" class="table-filter-select" style="max-width: 140px;">
            <option value="">All Platforms</option>
            <option value="web" {{ request('platform') == 'web' ? 'selected' : '' }}>🌐 Web Applications</option>
            <option value="mobile_app" {{ request('platform') == 'mobile_app' ? 'selected' : '' }}>📱 Mobile Apps</option>
            <option value="ecosystem" {{ request('platform') == 'ecosystem' ? 'selected' : '' }}>🔄 Ecosystems</option>
            <option value="saas" {{ request('platform') == 'saas' ? 'selected' : '' }}>☁️ SaaS Software</option>
        </select>

        <!-- Action Buttons Group (Apply & Reset stay together) -->
        <div class="table-toolbar-actions" style="display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if(request()->hasAny(['search', 'status', 'platform']) || request('type'))
            <a href="{{ route('admin.projects.index') }}" class="btn-table-reset" title="Reset all filters">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
            @endif
        </div>
    </div>

    <div class="table-toolbar-right" style="flex-shrink: 0;">
        <div class="manage-cols-dropdown-wrap" data-table-id="projects-table">
            <button type="button" class="btn-manage-cols">
                <i class="fa-solid fa-sliders"></i> Columns <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94A3B8;"></i>
            </button>
            <div class="manage-cols-popover">
                <div class="manage-cols-header">
                    <span class="manage-cols-title">Manage Columns</span>
                    <button type="button" class="btn-reset-cols">Reset</button>
                </div>
                <div class="manage-cols-list">
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="project" checked>
                        <span>Project &amp; Platform</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="view_link" checked>
                        <span>View Link</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="category" checked>
                        <span>Category</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="client" checked>
                        <span>Client / Entity</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="timeline" checked>
                        <span>Timeline</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="progress" checked>
                        <span>Progress</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="status" checked>
                        <span>Status</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="actions" checked>
                        <span>Action</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Data Table Container with Full Horizontal Visibility -->
<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="projects-table" style="width: 100%;">
            <thead>
                <tr>
                    <th data-col="project" style="min-width: 175px;">Project &amp; Platform</th>
                    <th data-col="view_link" style="width: 85px; text-align: center;">View Link</th>
                    <th data-col="category" style="width: 75px;">Category</th>
                    <th data-col="client" style="min-width: 125px;">Client / Entity</th>
                    <th data-col="timeline" style="width: 95px;">Timeline</th>
                    <th data-col="progress" style="width: 95px;">Progress</th>
                    <th data-col="status" style="width: 90px;">Status</th>
                    <th data-col="actions" style="width: 95px; text-align: right; padding-right: 14px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $prj)
                @php
                    $initials = strtoupper(substr($prj->name, 0, 2));
                    $isProduct = ($prj->project_type === 'product');
                    
                    // Platform metadata
                    $platformIcons = [
                        'web'        => ['icon' => 'fa-globe', 'label' => 'Web App'],
                        'mobile_app' => ['icon' => 'fa-mobile-screen', 'label' => 'Mobile App'],
                        'ecosystem'  => ['icon' => 'fa-cubes', 'label' => 'Ecosystem'],
                        'saas'       => ['icon' => 'fa-cloud', 'label' => 'SaaS Software'],
                    ];
                    $platform = $platformIcons[$prj->platform_type] ?? ['icon' => 'fa-laptop-code', 'label' => ucfirst($prj->platform_type ?? 'Software')];
                    $host = $prj->live_url ? parse_url($prj->live_url, PHP_URL_HOST) : null;
                @endphp
                <tr>
                    <!-- 1. Project Name & Platform -->
                    <td data-col="project">
                        <div class="table-user-cell" style="display: flex; align-items: center; gap: 9px;">
                            <div class="table-user-avatar {{ $isProduct ? 'avatar-purple-soft' : 'avatar-blue-soft' }}" style="width: 32px; height: 32px; min-width: 32px; border-radius: 8px; font-size: 11px; font-weight: 800; display: flex; align-items: center; justify-content: center; {{ $isProduct ? 'background: #FAF5FF; color: #7E22CE; border: 1px solid #E9D5FF;' : 'background: #F0F9FF; color: #0284C7; border: 1px solid #BAE6FD;' }}">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta" style="min-width: 0;">
                                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 190px;">
                                    <a href="{{ route('admin.projects.show', $prj) }}" class="table-user-name" style="font-weight: 700; font-size: 12.5px; color: #0F172A; text-decoration: none;" title="{{ $prj->name }}">
                                        {{ $prj->name }}
                                    </a>
                                </div>
                                <div style="display: flex; align-items: center; gap: 4px; margin-top: 2px; flex-wrap: wrap;">
                                    <span class="badge-platform" style="font-size: 9.5px; padding: 1px 5px;">
                                        <i class="fa-solid {{ $platform['icon'] }}"></i> {{ $platform['label'] }}
                                    </span>
                                    @if($prj->live_url)
                                        <a href="{{ $prj->live_url }}" target="_blank" rel="noopener noreferrer" class="project-url-link-preview" style="font-size: 9.5px; padding: 1px 5px; max-width: 110px;" title="Open {{ $prj->live_url }}">
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 8px;"></i> {{ $host ?: 'Link' }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- 2. Dedicated View Link Column -->
                    <td data-col="view_link" style="white-space: nowrap; text-align: center;">
                        @if($prj->live_url)
                            <a href="{{ $prj->live_url }}" target="_blank" rel="noopener noreferrer" 
                               class="btn-open-live {{ $isProduct ? 'btn-open-live-product' : 'btn-open-live-service' }}" 
                               style="padding: 3px 8px; font-size: 10.5px; gap: 4px;"
                               title="Click to view live {{ $prj->name }} ({{ $prj->live_url }})">
                                <span class="live-dot" style="width: 5px; height: 5px;"></span>
                                <span>View</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 8.5px;"></i>
                            </a>
                        @else
                            <button type="button" onclick="openQuickUrlModal({{ $prj->id }}, '{{ addslashes($prj->name) }}', '')" class="btn-table-action" style="font-size: 10px; color: #64748B; background: #F8FAFC; border-color: #CBD5E1; padding: 2px 6px; width: auto !important; height: auto !important; border-radius: 5px;">
                                <i class="fa-solid fa-plus"></i> Link
                            </button>
                        @endif
                    </td>

                    <!-- 3. Category Badge -->
                    <td data-col="category" style="white-space: nowrap;">
                        @if($isProduct)
                            <span class="badge-type-product" style="font-size: 9.5px; padding: 2px 6px;">
                                <i class="fa-solid fa-rocket"></i> Product
                            </span>
                        @else
                            <span class="badge-type-service" style="font-size: 9.5px; padding: 2px 6px;">
                                <i class="fa-solid fa-briefcase"></i> Client
                            </span>
                        @endif
                    </td>

                    <!-- 4. Client / Entity -->
                    <td data-col="client">
                        @if($isProduct)
                            <div style="font-weight: 700; color: #581C87; font-size: 11.5px; line-height: 1.25;">
                                {{ $prj->client ? $prj->client->name : 'Doxa In-House' }}
                            </div>
                            <div style="font-size: 9.5px; color: #6B7280;">Internal IP</div>
                        @else
                            <div style="font-weight: 600; color: #1E293B; font-size: 11.5px; line-height: 1.25;">
                                {{ $prj->client ? $prj->client->name : 'Client Project' }}
                            </div>
                            @if($prj->client && $prj->client->company_name && trim(strtolower($prj->client->company_name)) !== trim(strtolower($prj->client->name)))
                                <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">{{ $prj->client->company_name }}</div>
                            @endif
                        @endif
                    </td>

                    <!-- 5. Timeline (Combined Start & Deadline to save horizontal space) -->
                    <td data-col="timeline" style="white-space: nowrap;">
                        <div style="font-family: 'JetBrains Mono', monospace; font-size: 11px; color: #1E293B; font-weight: 600;">
                            {{ $prj->deadline ? \Carbon\Carbon::parse($prj->deadline)->format('M d, Y') : 'N/A' }}
                        </div>
                        <div style="font-size: 9.5px; color: #94A3B8; margin-top: 1px;">
                            Start: {{ $prj->start_date ? \Carbon\Carbon::parse($prj->start_date)->format('M d, Y') : 'N/A' }}
                        </div>
                    </td>

                    <!-- 6. Progress -->
                    <td data-col="progress">
                        <div style="background: #F1F5F9; border-radius: 999px; height: 6px; width: 65px; overflow: hidden; margin-bottom: 2px;">
                            <div style="background: {{ $isProduct ? 'linear-gradient(90deg, #7C3AED, #6366F1)' : 'linear-gradient(90deg, #0284C7, #10B981)' }}; width: {{ $prj->progress_percent }}%; height: 100%; border-radius: 999px;"></div>
                        </div>
                        <span style="font-size: 9.5px; font-weight: 700; color: #64748B; font-family: 'JetBrains Mono', monospace;">{{ $prj->progress_percent }}%</span>
                    </td>

                    <!-- 7. Status -->
                    <td data-col="status" style="white-space: nowrap;">
                        @php
                            $statusClasses = [
                                'IN_PROGRESS' => ['bg' => '#EFF6FF', 'color' => '#1D4ED8', 'border' => '#BFDBFE'],
                                'COMPLETED'   => ['bg' => '#F0FDF4', 'color' => '#15803D', 'border' => '#BBF7D0'],
                                'NOT_STARTED' => ['bg' => '#F8FAFC', 'color' => '#64748B', 'border' => '#E2E8F0'],
                                'ON_HOLD'     => ['bg' => '#FFFBEB', 'color' => '#B45309', 'border' => '#FDE68A'],
                                'CANCELLED'   => ['bg' => '#FEF2F2', 'color' => '#B91C1C', 'border' => '#FECACA'],
                            ];
                            $st = $statusClasses[$prj->status] ?? ['bg' => '#F1F5F9', 'color' => '#475569', 'border' => '#CBD5E1'];
                        @endphp
                        <span style="display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 9.5px; font-weight: 700; background: {{ $st['bg'] }}; color: {{ $st['color'] }}; border: 1px solid {{ $st['border'] }};">
                            {{ str_replace('_', ' ', $prj->status) }}
                        </span>
                    </td>

                    <!-- 8. Actions (Never Cut Off) -->
                    <td data-col="actions" style="text-align: right; padding-right: 14px; white-space: nowrap;">
                        <div class="table-actions-cell" style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 4px;">
                            <a href="{{ route('admin.projects.show', $prj) }}" class="btn-table-action" title="View Project Details &amp; Milestones">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            @if(!auth()->user()->isStaff() && !auth()->user()->isIntern())
                            <button type="button" onclick="openEditProjectModal({{ json_encode([
                                'id' => $prj->id,
                                'name' => $prj->name,
                                'project_type' => $prj->project_type ?? 'service',
                                'platform_type' => $prj->platform_type ?? 'web',
                                'client_id' => $prj->client_id,
                                'start_date' => $prj->start_date ? \Carbon\Carbon::parse($prj->start_date)->format('Y-m-d') : '',
                                'deadline' => $prj->deadline ? \Carbon\Carbon::parse($prj->deadline)->format('Y-m-d') : '',
                                'status' => $prj->status,
                                'progress_percent' => $prj->progress_percent ?? 0,
                                'live_url' => $prj->live_url ?? '',
                                'description' => $prj->description ?? '',
                                'update_url' => route('admin.projects.update', $prj)
                            ]) }})" class="btn-table-action" title="Edit Project">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            @endif
                            <button type="button" onclick="openQuickUrlModal({{ $prj->id }}, '{{ addslashes($prj->name) }}', '{{ addslashes($prj->live_url ?? '') }}')" class="btn-table-action" title="Edit View Link">
                                <i class="fa-solid fa-link"></i>
                            </button>
                            @if(!auth()->user()->isStaff() && !auth()->user()->isIntern() || auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.projects.destroy', $prj) }}" style="display: inline-flex; margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete project \'{{ addslashes($prj->name) }}\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Project">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row" style="padding: 40px 20px; text-align: center;">
                        <i class="fa-solid fa-folder-open" style="font-size: 36px; margin-bottom: 12px; display: block; color: #CBD5E1;"></i>
                        <div style="font-size: 15px; font-weight: 700; color: #334155;">No projects found</div>
                        <p style="font-size: 12.5px; color: #64748B; margin-top: 4px;">Try adjusting your filters or click New Project to add one.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($projects, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $projects->links() }}
</div>
@endif

<!-- Quick Edit View Link Modal -->
<div id="quickUrlModal" class="doxa-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); overflow: hidden; border: 1px solid #E2E8F0; margin: 20px;">
        <div style="padding: 18px 22px; background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: #6366F1; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-link"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A;">Update Live View Link</h3>
                    <p id="modalProjectName" style="margin: 2px 0 0 0; font-size: 12px; color: #64748B; font-weight: 600;">Project</p>
                </div>
            </div>
            <button type="button" onclick="closeQuickUrlModal()" style="border: none; background: none; font-size: 18px; color: #64748B; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="quickUrlForm" method="POST" style="padding: 22px;">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                    Live Website / App URL <span style="color: #EF4444;">*</span>
                </label>
                <div style="position: relative;">
                    <i class="fa-solid fa-globe" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
                    <input type="url" name="live_url" id="modalLiveUrl" required placeholder="https://example.com" 
                           style="width: 100%; height: 42px; border: 1.5px solid #CBD5E1; border-radius: 10px; padding: 0 14px 0 38px; font-size: 13.5px; font-weight: 600; color: #0F172A; outline: none; box-sizing: border-box;">
                </div>
                <small style="display: block; font-size: 11px; color: #64748B; margin-top: 5px;">
                    Enter the public web URL, Android/iOS demo, or staging link.
                </small>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" onclick="closeQuickUrlModal()" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFF; color: #475569; font-weight: 700; font-size: 13px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="padding: 8px 20px; border-radius: 8px; border: none; background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%); color: #FFF; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);">
                    <i class="fa-solid fa-check"></i> Save Link
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Project Modal -->
<div id="editProjectModal" class="doxa-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 580px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 40px rgba(0,0,0,0.2); border: 1px solid #E2E8F0; margin: 20px;">
        <div style="padding: 18px 22px; background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: #4F46E5; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-folder-tree"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A;">Edit Project Details</h3>
                    <p id="editModalProjectName" style="margin: 2px 0 0 0; font-size: 12px; color: #64748B; font-weight: 600;">Project</p>
                </div>
            </div>
            <button type="button" onclick="closeEditProjectModal()" style="border: none; background: none; font-size: 18px; color: #64748B; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="editProjectForm" method="POST" style="padding: 22px; display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @method('PUT')
            <div class="form-group-custom">
                <label class="form-label-custom">Project Name <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-folder-tree input-icon-left"></i>
                    <input type="text" id="editPrjName" name="name" class="form-control-custom" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Project Type <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select id="editPrjType" name="project_type" class="form-select-custom no-icon" required>
                            <option value="service">Service-Based (Client)</option>
                            <option value="product">Product-Based (In-House)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Platform Type</label>
                    <div class="select-with-icon-wrap">
                        <select id="editPrjPlatform" name="platform_type" class="form-select-custom no-icon">
                            <option value="web">Web App</option>
                            <option value="mobile_app">Mobile App</option>
                            <option value="ecosystem">Ecosystem</option>
                            <option value="saas">SaaS Software</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Client / Organization</label>
                <div class="select-with-icon-wrap">
                    <select id="editPrjClient" name="client_id" class="form-select-custom no-icon">
                        <option value="">-- Internal / Doxa In-House --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Start Date</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" id="editPrjStartDate" name="start_date" class="form-control-custom font-mono" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Deadline <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar-check input-icon-left"></i>
                        <input type="date" id="editPrjDeadline" name="deadline" class="form-control-custom font-mono" required>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Status</label>
                    <div class="select-with-icon-wrap">
                        <select id="editPrjStatus" name="status" class="form-select-custom no-icon">
                            <option value="IN_PROGRESS">IN PROGRESS</option>
                            <option value="COMPLETED">COMPLETED</option>
                            <option value="ON_HOLD">ON HOLD</option>
                            <option value="CANCELLED">CANCELLED</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Progress Percent (%)</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">%</span>
                        <input type="number" min="0" max="100" id="editPrjProgress" name="progress_percent" class="form-control-custom font-mono">
                    </div>
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Live Website / App URL</label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-link input-icon-left"></i>
                    <input type="url" id="editPrjLiveUrl" name="live_url" class="form-control-custom font-mono" placeholder="https://example.com">
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Description</label>
                <textarea id="editPrjDesc" name="description" class="form-textarea-custom" rows="3" placeholder="Project details..."></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px; border-top: 1px solid #E2E8F0; padding-top: 14px;">
                <button type="button" onclick="closeEditProjectModal()" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFF; color: #475569; font-weight: 700; font-size: 13px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="padding: 8px 20px; border-radius: 8px; border: none; background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%); color: #FFF; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);">
                    <i class="fa-solid fa-check"></i> Save Project
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditProjectModal(data) {
    document.getElementById('editProjectForm').action = data.update_url;
    document.getElementById('editModalProjectName').textContent = data.name || 'Project';
    document.getElementById('editPrjName').value = data.name || '';
    document.getElementById('editPrjType').value = data.project_type || 'service';
    document.getElementById('editPrjPlatform').value = data.platform_type || 'web';
    document.getElementById('editPrjClient').value = data.client_id || '';
    document.getElementById('editPrjStartDate').value = data.start_date || '';
    document.getElementById('editPrjDeadline').value = data.deadline || '';
    document.getElementById('editPrjStatus').value = data.status || 'IN_PROGRESS';
    document.getElementById('editPrjProgress').value = data.progress_percent !== undefined ? data.progress_percent : 0;
    document.getElementById('editPrjLiveUrl').value = data.live_url || '';
    document.getElementById('editPrjDesc').value = data.description || '';
    document.getElementById('editProjectModal').style.display = 'flex';
}

function closeEditProjectModal() {
    var modal = document.getElementById('editProjectModal');
    if (modal) modal.style.display = 'none';
}

function openQuickUrlModal(projectId, projectName, currentUrl) {
    document.getElementById('modalProjectName').textContent = projectName;
    document.getElementById('modalLiveUrl').value = currentUrl || '';
    document.getElementById('quickUrlForm').action = '{{ url('admin/projects') }}/' + projectId;
    var modal = document.getElementById('quickUrlModal');
    modal.style.display = 'flex';
}

function closeQuickUrlModal() {
    var modal = document.getElementById('quickUrlModal');
    modal.style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuickUrlModal();
        closeEditProjectModal();
    }
});

['editProjectModal', 'quickUrlModal'].forEach(function(id) {
    var modal = document.getElementById(id);
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    }
});
</script>
@endpush
@endsection
