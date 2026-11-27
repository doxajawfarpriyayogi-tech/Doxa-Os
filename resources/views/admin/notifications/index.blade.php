@extends('layouts.admin')

@section('title', 'Notifications Center & System Alerts')

@section('content')
<style>
/* ========================================================
   NOTIFICATIONS CENTER - RESPONSIVE LIGHT & DARK THEME
   ======================================================== */
.notif-kpi-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 14px;
    padding: 12px 16px;
    box-shadow: 0 1px 3px rgba(15,23,42,0.04);
    display: flex;
    align-items: center;
    gap: 12px;
    height: 100%;
    min-height: 74px;
    box-sizing: border-box;
    cursor: pointer;
    transition: transform 0.15s, box-shadow 0.15s, border-color 0.15s, background-color 0.15s;
}
.notif-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
}
.notif-kpi-card.active-total {
    border-color: #6366F1 !important;
    background: #EEF2FF !important;
    box-shadow: 0 4px 16px rgba(99, 102, 241, 0.18) !important;
}
.notif-kpi-card.active-unread {
    border-color: #EF4444 !important;
    background: #FEF2F2 !important;
    box-shadow: 0 4px 16px rgba(239, 68, 68, 0.18) !important;
}
.notif-kpi-card.unread-pending {
    border-color: #C7D2FE;
}
.notif-kpi-card.active-task {
    border-color: #0EA5E9 !important;
    background: #F0F9FF !important;
    box-shadow: 0 4px 16px rgba(14, 165, 233, 0.18) !important;
}
.notif-kpi-card.active-today {
    border-color: #10B981 !important;
    background: #F0FDF4 !important;
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.18) !important;
}
.crm-header {
    width: 100%;
    box-sizing: border-box;
}
.notif-filter-bar {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 16px;
    padding: 14px 18px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    width: 100%;
    box-sizing: border-box;
    min-width: 0;
}
.notif-card {
    background: #FFFFFF;
    border-radius: 14px;
    padding: 18px 20px;
    transition: all 0.2s ease;
    width: 100%;
    box-sizing: border-box;
    min-width: 0;
}
.notif-title {
    color: #0F172A;
    word-break: break-word;
    overflow-wrap: break-word;
}
.notif-msg {
    color: #475569;
    word-break: break-word;
    overflow-wrap: break-word;
}

/* ========================================================
   DARK THEME HIGH-CONTRAST OVERRIDES
   ======================================================== */
html[data-theme="dark"] .crm-title {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .crm-subtitle {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .notif-kpi-card {
    background: #181D29 !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35) !important;
}
html[data-theme="dark"] .notif-kpi-card:hover {
    border-color: #6366F1 !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
}
html[data-theme="dark"] .notif-kpi-card.active-total {
    background: rgba(99, 102, 241, 0.2) !important;
    border-color: #818CF8 !important;
}
html[data-theme="dark"] .notif-kpi-card.active-unread {
    background: rgba(239, 68, 68, 0.2) !important;
    border-color: #F87171 !important;
}
html[data-theme="dark"] .notif-kpi-card.active-task {
    background: rgba(14, 165, 233, 0.2) !important;
    border-color: #38BDF8 !important;
}
html[data-theme="dark"] .notif-kpi-card.active-today {
    background: rgba(16, 185, 129, 0.2) !important;
    border-color: #34D399 !important;
}
html[data-theme="dark"] .notif-kpi-label {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .notif-kpi-val {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .notif-kpi-card [style*="color: #0F172A"],
html[data-theme="dark"] .notif-kpi-card [style*="color:#0F172A"] {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .notif-filter-bar {
    background: #181D29 !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35) !important;
}
html[data-theme="dark"] .notif-filter-pill:not(.active) {
    background: #1E293B !important;
    color: #CBD5E1 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .notif-search-input {
    background: #12161F !important;
    border-color: #2D3448 !important;
    color: #F8FAFC !important;
}
html[data-theme="dark"] .notif-search-input::placeholder {
    color: #64748B !important;
}
html[data-theme="dark"] .notif-filter-bar a[style*="background: #F1F5F9"],
html[data-theme="dark"] .notif-filter-bar a[style*="background:#F1F5F9"] {
    background: #1E293B !important;
    color: #CBD5E1 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .notif-card {
    background: #181D29 !important;
    border-color: #232938 !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35) !important;
}
html[data-theme="dark"] .notif-card:hover {
    border-color: #6366F1 !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
}
html[data-theme="dark"] .notif-title {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .notif-msg {
    color: #CBD5E1 !important;
}
html[data-theme="dark"] .notif-card span[style*="background: #F1F5F9"],
html[data-theme="dark"] .notif-card span[style*="background:#F1F5F9"] {
    background: #1E293B !important;
    color: #CBD5E1 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .notif-card span[style*="background: #EEF2FF"],
html[data-theme="dark"] .notif-card span[style*="background:#EEF2FF"] {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
}
html[data-theme="dark"] .notif-card span[style*="background: #FEF3C7"],
html[data-theme="dark"] .notif-card span[style*="background:#FEF3C7"] {
    background: rgba(245, 158, 11, 0.2) !important;
    color: #FCD34D !important;
    border: 1px solid rgba(245, 158, 11, 0.35) !important;
}
html[data-theme="dark"] button[style*="background: #FFFFFF"],
html[data-theme="dark"] button[style*="background:#FFFFFF"] {
    background: #1E293B !important;
    border-color: #334155 !important;
    color: #A5B4FC !important;
}
html[data-theme="dark"] button[style*="background: #FFF1F2"],
html[data-theme="dark"] button[style*="background:#FFF1F2"] {
    background: rgba(239, 68, 68, 0.15) !important;
    border-color: rgba(239, 68, 68, 0.3) !important;
    color: #F87171 !important;
}
html[data-theme="dark"] button[style*="background: #F8FAFC"],
html[data-theme="dark"] button[style*="background:#F8FAFC"] {
    background: #1E293B !important;
    border-color: #334155 !important;
    color: #CBD5E1 !important;
}
html[data-theme="dark"] .empty-state-card {
    background: #181D29 !important;
    border-color: #2D3448 !important;
}
html[data-theme="dark"] .empty-state-card h3 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .empty-state-card p {
    color: #94A3B8 !important;
}
</style>

<!-- ============================================================================== -->
<!-- 🔔 HEADER SECTION -->
<!-- ============================================================================== -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap;">
    <div style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 280px;">
        <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #4F46E5 0%, #6366F1 50%, #7C3AED 100%); color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35); flex-shrink: 0;">
            <i class="fa-regular fa-bell"></i>
        </div>
        <div>
            <h1 class="crm-title" style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
                Notifications Center
            </h1>
            <p class="crm-subtitle" style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                System alerts, assigned tasks, deadline reminders, and real-time operational updates.
            </p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: flex; gap: 10px; align-items: center; margin-left: auto; flex-wrap: wrap;">
        @if($unreadCount > 0)
        <form action="{{ route('admin.notifications.markAllRead') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-dark-pill" style="background: #FFFFFF; color: #4F46E5; border: 1.5px solid #C7D2FE; box-shadow: 0 2px 8px rgba(79, 70, 229, 0.1); font-weight: 700; font-size: 12.5px; padding: 9px 16px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 7px;">
                <i class="fa-solid fa-check-double"></i> Mark All as Read
            </button>
        </form>
        @endif

        @if($totalCount > 0)
        <form action="{{ route('admin.notifications.clearAll') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear all your notifications?');" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-dark-pill" style="background: #FFF1F2; color: #E11D48; border: 1px solid #FECDD3; font-weight: 700; font-size: 12.5px; padding: 9px 14px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-regular fa-trash-can"></i> Clear All
            </button>
        </form>
        @endif

        <a href="{{ route('admin.reminders.index') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35); text-decoration: none; font-weight: 700; font-size: 12.5px; padding: 9px 18px; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-clock-rotate-left"></i> View Reminders
        </a>
    </div>
</div>

<!-- ============================================================================== -->
<!-- 📊 KPI STATISTICS CARDS -->
<!-- ============================================================================== -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 18px; align-items: stretch; width: 100%; box-sizing: border-box;">
    <!-- 1. Total Notifications -->
    @php
        $isAllActive = empty($type) && ($filter === 'all' || empty($filter));
    @endphp
    <a href="{{ route('admin.notifications.index') }}" style="text-decoration: none; color: inherit; height: 100%; display: flex; flex-direction: column; cursor: pointer;" title="Show All Notifications">
        <div class="notif-kpi-card {{ $isAllActive ? 'active-total' : '' }}">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                <i class="fa-regular fa-bell"></i>
            </div>
            <div>
                <div class="notif-kpi-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Total Alerts</div>
                <div class="notif-kpi-val" style="font-size: 20px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $totalCount }}</div>
                <div style="font-size: 10.5px; color: #6366F1; font-weight: 600;">All activity history</div>
            </div>
        </div>
    </a>

    <!-- 2. Unread Alerts -->
    @php
        $isUnreadActive = ($filter === 'unread');
    @endphp
    <a href="{{ $isUnreadActive ? route('admin.notifications.index') : route('admin.notifications.index', ['filter' => 'unread']) }}" style="text-decoration: none; color: inherit; height: 100%; display: flex; flex-direction: column; cursor: pointer;" title="{{ $isUnreadActive ? 'Clear Unread Filter' : 'Filter Unread Notifications' }}">
        <div class="notif-kpi-card {{ $isUnreadActive ? 'active-unread' : ($unreadCount > 0 ? 'unread-pending' : '') }}">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                <i class="fa-solid fa-bell {{ $unreadCount > 0 ? 'fa-shake' : '' }}"></i>
            </div>
            <div>
                <div class="notif-kpi-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Unread Notifications</div>
                <div class="notif-kpi-val" style="font-size: 20px; font-weight: 800; color: {{ $unreadCount > 0 ? '#EF4444' : '#0F172A' }}; line-height: 1.2;">{{ $unreadCount }}</div>
                <div style="font-size: 10.5px; color: #EF4444; font-weight: 600;">Requires attention</div>
            </div>
        </div>
    </a>

    <!-- 3. Task Assignments -->
    @php
        $isTaskActive = ($type === 'TASK_ASSIGNED');
    @endphp
    <a href="{{ $isTaskActive ? route('admin.notifications.index') : route('admin.notifications.index', ['type' => 'TASK_ASSIGNED']) }}" style="text-decoration: none; color: inherit; height: 100%; display: flex; flex-direction: column; cursor: pointer;" title="{{ $isTaskActive ? 'Clear Task Filter' : 'Filter Assigned Tasks' }}">
        <div class="notif-kpi-card {{ $isTaskActive ? 'active-task' : '' }}">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <div class="notif-kpi-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Assigned Tasks</div>
                <div class="notif-kpi-val" style="font-size: 20px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $taskCount }}</div>
                <div style="font-size: 10.5px; color: #0EA5E9; font-weight: 600;">Project & sprint work</div>
            </div>
        </div>
    </a>

    <!-- 4. Today's Alerts -->
    @php
        $isTodayActive = ($filter === 'today');
    @endphp
    <a href="{{ $isTodayActive ? route('admin.notifications.index') : route('admin.notifications.index', ['filter' => 'today']) }}" style="text-decoration: none; color: inherit; height: 100%; display: flex; flex-direction: column; cursor: pointer;" title="{{ $isTodayActive ? 'Clear Today Filter' : 'Filter Today\'s Alerts' }}">
        <div class="notif-kpi-card {{ $isTodayActive ? 'active-today' : '' }}">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <div>
                <div class="notif-kpi-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Received Today</div>
                <div class="notif-kpi-val" style="font-size: 20px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $todayCount }}</div>
                <div style="font-size: 10.5px; color: #10B981; font-weight: 600;">Today's timeline</div>
            </div>
        </div>
    </a>
</div>

<!-- ============================================================================== -->
<!-- 🔍 FILTER TABS & SEARCH BAR -->
<!-- ============================================================================== -->
<div class="notif-filter-bar">
    <!-- Filter Pills -->
    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
        @php
            $isAllActive = ($filter === 'all' || empty($filter)) && empty($type) && empty($search);
        @endphp
        <a href="{{ route('admin.notifications.index') }}"
           onclick="window.location.href='{{ route('admin.notifications.index') }}'; return true;"
           class="notif-filter-pill {{ $isAllActive ? 'active' : '' }}"
           style="text-decoration: none; padding: 7px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; transition: all 0.15s; cursor: pointer !important; display: inline-flex; align-items: center; {{ $isAllActive ? 'background: #4F46E5; color: #FFFFFF; box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25);' : 'background: #F1F5F9; color: #475569;' }}">
            All ({{ $totalCount }})
        </a>

        <a href="{{ route('admin.notifications.index', ['filter' => 'unread']) }}"
           class="notif-filter-pill {{ $filter === 'unread' && empty($search) ? 'active' : '' }}"
           style="text-decoration: none; padding: 7px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; transition: all 0.15s; cursor: pointer !important; display: inline-flex; align-items: center; {{ $filter === 'unread' && empty($search) ? 'background: #EF4444; color: #FFFFFF; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);' : 'background: #F1F5F9; color: #475569;' }}">
            Unread ({{ $unreadCount }})
        </a>

        <a href="{{ route('admin.notifications.index', ['filter' => 'read']) }}"
           class="notif-filter-pill {{ $filter === 'read' && empty($search) ? 'active' : '' }}"
           style="text-decoration: none; padding: 7px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; transition: all 0.15s; cursor: pointer !important; display: inline-flex; align-items: center; {{ $filter === 'read' && empty($search) ? 'background: #10B981; color: #FFFFFF; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);' : 'background: #F1F5F9; color: #475569;' }}">
            Read
        </a>

        <a href="{{ route('admin.notifications.index', ['filter' => 'today']) }}"
           class="notif-filter-pill {{ $filter === 'today' && empty($search) ? 'active' : '' }}"
           style="text-decoration: none; padding: 7px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; transition: all 0.15s; cursor: pointer !important; display: inline-flex; align-items: center; {{ $filter === 'today' && empty($search) ? 'background: #059669; color: #FFFFFF; box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);' : 'background: #F1F5F9; color: #475569;' }}">
            📅 Today ({{ $todayCount }})
        </a>

        <a href="{{ route('admin.notifications.index', ['type' => 'TASK_ASSIGNED']) }}"
           class="notif-filter-pill {{ $type === 'TASK_ASSIGNED' && empty($search) ? 'active' : '' }}"
           style="text-decoration: none; padding: 7px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; transition: all 0.15s; cursor: pointer !important; display: inline-flex; align-items: center; {{ $type === 'TASK_ASSIGNED' && empty($search) ? 'background: #6366F1; color: #FFFFFF; box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25);' : 'background: #F1F5F9; color: #475569;' }}">
            🎯 Tasks ({{ $taskCount }})
        </a>

        <a href="{{ route('admin.notifications.index', ['type' => 'TASK_DUE_REMINDER']) }}"
           class="notif-filter-pill {{ $type === 'TASK_DUE_REMINDER' && empty($search) ? 'active' : '' }}"
           style="text-decoration: none; padding: 7px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; transition: all 0.15s; cursor: pointer !important; display: inline-flex; align-items: center; {{ $type === 'TASK_DUE_REMINDER' && empty($search) ? 'background: #D97706; color: #FFFFFF; box-shadow: 0 2px 8px rgba(217, 119, 6, 0.25);' : 'background: #F1F5F9; color: #475569;' }}">
            ⏰ Deadlines
        </a>
    </div>

    <!-- Search Box -->
    <form id="notifSearchForm" action="{{ route('admin.notifications.index') }}" method="GET" style="display: flex; gap: 8px; align-items: center; margin: 0; min-width: 250px; flex: 1; max-width: 400px;">
        @if(!empty($filter) && $filter !== 'all')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif
        @if(!empty($type))
            <input type="hidden" name="type" value="{{ $type }}">
        @endif
        <div style="position: relative; width: 100%; display: flex; align-items: center;">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; color: #94A3B8; font-size: 13px; pointer-events: none;"></i>
            <input type="text" id="notifSearchInput" name="search" class="notif-search-input" value="{{ $search ?? '' }}" placeholder="Search alerts & tasks..." 
                   autocomplete="off"
                   style="width: 100%; padding: 8px 32px 8px 34px; border-radius: 10px; border: 1px solid #CBD5E1; font-size: 13px; color: #0F172A; background: #F8FAFC; outline: none; transition: border 0.15s;">
            <!-- Instant Clear Button inside input -->
            <button type="button" id="notifSearchClearBtn" onclick="clearNotifSearch()" 
                    style="position: absolute; right: 9px; background: none; border: none; color: #94A3B8; cursor: pointer; padding: 4px; display: {{ !empty($search) ? 'inline-flex' : 'none' }}; align-items: center; justify-content: center; font-size: 14px;"
                    title="Clear search text">
                <i class="fa-solid fa-circle-xmark"></i>
            </button>
        </div>
        <button type="submit" class="btn-dark-pill" style="background: #4F46E5; color: #FFF; border: none; padding: 8px 14px; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; flex-shrink: 0;" title="Search">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        @if(!empty($search) || !empty($type) || ($filter && $filter !== 'all'))
            <a href="{{ route('admin.notifications.index') }}" onclick="window.location.href='{{ route('admin.notifications.index') }}'; return true;" style="color: #64748B; font-size: 12px; font-weight: 700; text-decoration: none; padding: 7px 11px; background: #E2E8F0; border-radius: 8px; flex-shrink: 0; display: inline-flex; align-items: center; gap: 5px;" title="Reset all filters & search">
                <i class="fa-solid fa-rotate-left" style="font-size: 11px;"></i> Reset
            </a>
        @endif
    </form>
</div>

<!-- ============================================================================== -->
<!-- 📋 NOTIFICATIONS FEED -->
<!-- ============================================================================== -->
<div style="display: flex; flex-direction: column; gap: 12px;">
    @forelse($notifications as $notif)
        @php
            $isUnread = !$notif->is_read;
            $isTask = $notif->type === 'TASK_ASSIGNED';
            $isDeadline = $notif->type === 'TASK_DUE_REMINDER';
        @endphp
        <div class="notif-card" 
             @if(!empty($notif->action_url))
             onclick="if(!event.target.closest('button, form, a')) { markNotifReadQuick({{ $notif->id }}); window.location.href='{{ $notif->action_url }}'; }"
             @endif
             style="cursor: {{ !empty($notif->action_url) ? 'pointer' : 'default' }}; border: 1.5px solid {{ $isUnread ? '#C7D2FE' : '#E2E8F0' }}; border-left: 5px solid {{ $isUnread ? '#4F46E5' : ($isTask ? '#0EA5E9' : '#94A3B8') }}; box-shadow: {{ $isUnread ? '0 4px 14px rgba(79, 70, 229, 0.08)' : '0 1px 3px rgba(15, 23, 42, 0.03)' }}; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; width: 100%; box-sizing: border-box; min-width: 0; padding: 14px 18px;">
            
            <!-- Left Info Area -->
            <div style="display: flex; gap: 14px; flex: 1 1 auto; min-width: 0; align-items: flex-start;">
                <!-- Icon Box -->
                <div style="width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 18px; 
                     @if($isDeadline)
                        background: rgba(245, 158, 11, 0.15); color: #D97706;
                     @elseif($isTask)
                        background: rgba(79, 70, 229, 0.15); color: #4F46E5;
                     @else
                        background: rgba(14, 165, 233, 0.15); color: #0284C7;
                     @endif">
                    @if($isDeadline)
                        <i class="fa-solid fa-clock"></i>
                    @elseif($isTask)
                        <i class="fa-solid fa-list-check"></i>
                    @else
                        <i class="fa-solid fa-bell"></i>
                    @endif
                </div>

                <!-- Text Content -->
                <div style="flex: 1 1 auto; min-width: 0; word-break: break-word;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px; flex-wrap: wrap;">
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 6px; 
                             @if($isDeadline)
                                 background: #FEF3C7; color: #B45309; border: 1px solid #FCD34D;
                             @elseif($isTask)
                                 background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE;
                             @else
                                 background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0;
                             @endif">
                            {{ str_replace('_', ' ', $notif->type ?? 'ALERT') }}
                        </span>

                        @if($isUnread)
                            <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 10.5px; font-weight: 700; color: #EF4444; background: #FEE2E2; padding: 2px 8px; border-radius: 9999px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #EF4444; display: inline-block;"></span>
                                UNREAD
                            </span>
                        @endif

                        <span style="font-size: 12px; color: #94A3B8; display: inline-flex; align-items: center; gap: 5px;">
                            <i class="fa-regular fa-clock"></i>
                            {{ $notif->created_at ? $notif->created_at->diffForHumans() : 'Just now' }}
                            ({{ $notif->created_at ? $notif->created_at->format('d M Y, h:i A') : '' }})
                        </span>
                    </div>

                    <h3 class="notif-title" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700; margin: 0 0 6px 0; line-height: 1.35; word-break: break-word; overflow-wrap: break-word;">
                        {{ $notif->title }}
                    </h3>

                    <div class="notif-msg" style="font-size: 13.5px; line-height: 1.6; white-space: pre-line; word-break: break-word; overflow-wrap: break-word;">
                        {{ $notif->message }}
                    </div>
                </div>
            </div>

            <!-- Right Actions Area -->
            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px; flex-shrink: 0; margin-left: auto;">
                @if(!empty($notif->action_url))
                    <a href="{{ $notif->action_url }}" onclick="markNotifReadQuick({{ $notif->id }})" 
                       style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-size: 12px; font-weight: 700; padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25); white-space: nowrap;">
                        <span>Open &amp; View</span>
                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                    </a>
                @endif

                <div style="display: flex; align-items: center; gap: 6px;">
                    <!-- Toggle Read Status -->
                    <form action="{{ route('admin.notifications.toggleRead', $notif->id) }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" title="{{ $isUnread ? 'Mark as read' : 'Mark as unread' }}" 
                                style="background: #F8FAFC; border: 1px solid #CBD5E1; color: #64748B; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s;">
                            <i class="fa-solid {{ $isUnread ? 'fa-check' : 'fa-envelope' }}"></i>
                        </button>
                    </form>

                    <!-- Delete Notification -->
                    <form action="{{ route('admin.notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Remove this notification?');" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Delete notification" 
                                style="background: #FFF1F2; border: 1px solid #FECDD3; color: #E11D48; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s;">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    @empty
        <!-- Empty State -->
        <div class="empty-state-card" style="background: #FFFFFF; border: 1.5px dashed #CBD5E1; border-radius: 18px; padding: 60px 24px; text-align: center; margin-top: 10px;">
            <div style="width: 64px; height: 64px; border-radius: 20px; background: rgba(99, 102, 241, 0.1); color: #6366F1; font-size: 28px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 800; color: #0F172A; margin: 0 0 8px 0;">
                You're All Caught Up!
            </h3>
            <p style="color: #64748B; font-size: 13.5px; max-width: 440px; margin: 0 auto 20px auto; line-height: 1.6;">
                @if(!empty($search) || !empty($type) || $filter !== 'all')
                    No notifications matched your active filter or search criteria.
                @else
                    There are no pending alerts or unread task notifications at this time. New tasks and department alerts will appear here in real-time.
                @endif
            </p>
            @if(!empty($search) || !empty($type) || $filter !== 'all')
                <a href="{{ route('admin.notifications.index') }}" onclick="window.location.href='{{ route('admin.notifications.index') }}'; return true;" class="btn-dark-pill" style="background: #4F46E5; color: #FFF; text-decoration: none; padding: 9px 18px; font-size: 12.5px; font-weight: 700; border-radius: 10px; display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                    <i class="fa-solid fa-rotate-left"></i> View All Notifications
                </a>
            @endif
        </div>
    @endforelse
</div>

<!-- ============================================================================== -->
<!-- 📄 PAGINATION -->
<!-- ============================================================================== -->
@if($notifications->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $notifications->links() }}
    </div>
@endif

<script>
function markNotifReadQuick(id) {
    if (!id) return;
    fetch(`{{ url('admin/notifications') }}/${id}/mark-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).catch(() => {});
}

function clearNotifSearch() {
    const input = document.getElementById('notifSearchInput');
    if (input) {
        input.value = '';
    }
    // Clean redirect to base notifications
    window.location.href = "{{ route('admin.notifications.index') }}";
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('notifSearchInput');
    const clearBtn = document.getElementById('notifSearchClearBtn');
    const searchForm = document.getElementById('notifSearchForm');

    if (searchInput && clearBtn) {
        searchInput.addEventListener('input', function() {
            if (this.value.trim().length > 0) {
                clearBtn.style.display = 'inline-flex';
            } else {
                clearBtn.style.display = 'none';
            }
        });
    }

    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            // When search input is completely empty, do a clean redirect
            if (!searchInput.value.trim()) {
                e.preventDefault();
                window.location.href = "{{ route('admin.notifications.index') }}";
            }
        });
    }
});
</script>

@endsection
