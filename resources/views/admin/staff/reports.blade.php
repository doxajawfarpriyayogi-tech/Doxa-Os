@extends('layouts.admin')

@section('title', $isManager ? 'Employee Daily Work Reports' : 'My Daily Work Reports')

@section('content')
<style>
/* Reports Table Typography & Dual Theme System */
.report-page-header-p {
    font-size: 13px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.report-table-header {
    padding: 16px 20px;
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.report-table-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.report-date-pill {
    color: #4F46E5;
    font-weight: 700;
}

/* Interactive Clickable KPI Cards */
.crm-kpi-card-link {
    text-decoration: none !important;
    color: inherit;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 14px;
    transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    cursor: pointer;
}
.crm-kpi-card-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
}
.crm-kpi-card-link.active-blue {
    border-color: #2563EB !important;
    background: #EFF6FF !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.16) !important;
}
.crm-kpi-card-link.active-green {
    border-color: #10B981 !important;
    background: #F0FDF4 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.16) !important;
}
.crm-kpi-card-link.active-orange {
    border-color: #F59E0B !important;
    background: #FFFBEB !important;
    box-shadow: 0 4px 14px rgba(245, 158, 11, 0.16) !important;
}
.kpi-active-pill {
    position: absolute;
    top: 9px;
    right: 12px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 2px 7px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.kpi-active-pill-blue { background: #DBEAFE; color: #1D4ED8; }
.kpi-active-pill-green { background: #DCFCE7; color: #15803D; }
.kpi-active-pill-orange { background: #FEF3C7; color: #B45309; }

/* Integrated Table Footer to eliminate excessive gap */
.doxa-table-container {
    margin-bottom: 14px !important;
}
.doxa-table-footer {
    padding: 12px 20px;
    border-top: 1px solid rgba(226, 232, 240, 0.85);
    background: rgba(248, 250, 252, 0.65);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    border-radius: 0 0 16px 16px;
}
.doxa-table-footer .doxa-pagination-wrapper {
    margin-top: 0 !important;
}
.report-user-name {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.3;
}
.report-user-role {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 2px;
}
.report-task-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.35;
    word-break: break-word;
}
.report-project-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10.5px;
    font-weight: 600;
    color: #4F46E5;
    background: #EEF2FF;
    border: 1px solid #E0E7FF;
    border-radius: 6px;
    padding: 2px 7px;
    margin-top: 4px;
    width: fit-content;
}
.report-summary-text {
    font-size: 12.5px;
    color: #1E293B;
    line-height: 1.45;
    word-break: break-word;
}
.report-blocker-text {
    font-size: 12.5px;
    color: #DC2626;
    line-height: 1.45;
    word-break: break-word;
    font-weight: 500;
}
.report-blocker-none {
    color: #94A3B8;
    font-size: 12px;
}
.report-count-pill {
    background: #EEF2FF;
    color: #4F46E5;
    font-size: 11.5px;
    font-weight: 800;
    padding: 6px 14px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(79, 70, 229, 0.1);
}

/* Dark Theme Overrides */
html[data-theme="dark"] .report-page-header-p {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .page-title-icon {
    background: rgba(99, 102, 241, 0.18) !important;
    color: #A5B4FC !important;
    border-color: rgba(99, 102, 241, 0.35) !important;
}
html[data-theme="dark"] .kpi-avatar-blue {
    background: rgba(37, 99, 235, 0.2) !important;
    color: #93C5FD !important;
    border: 1px solid rgba(59, 130, 246, 0.35) !important;
}
html[data-theme="dark"] .kpi-avatar-green {
    background: rgba(16, 185, 129, 0.2) !important;
    color: #6EE7B7 !important;
    border: 1px solid rgba(16, 185, 129, 0.35) !important;
}
html[data-theme="dark"] .kpi-avatar-orange {
    background: rgba(245, 158, 11, 0.2) !important;
    color: #FCD34D !important;
    border: 1px solid rgba(245, 158, 11, 0.35) !important;
}
html[data-theme="dark"] .kpi-info-label {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .kpi-info-sub {
    color: #64748B !important;
}
html[data-theme="dark"] .report-count-pill {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.4) !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
}
html[data-theme="dark"] .report-table-header {
    background: rgba(24, 29, 41, 0.8) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .report-table-title {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .report-table-title i {
    color: #818CF8 !important;
}
html[data-theme="dark"] .report-table-title .report-date-pill {
    color: #A5B4FC !important;
}
html[data-theme="dark"] .report-user-name {
    color: #FFFFFF !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
}
html[data-theme="dark"] .report-user-role {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .report-task-title {
    color: #F1F5F9 !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
}
html[data-theme="dark"] .report-project-badge {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #C7D2FE !important;
    border-color: rgba(99, 102, 241, 0.4) !important;
}
html[data-theme="dark"] .report-summary-text {
    color: #E2E8F0 !important;
}
html[data-theme="dark"] .report-blocker-text {
    color: #FCA5A5 !important;
}
html[data-theme="dark"] .report-blocker-none {
    color: #64748B !important;
}
html[data-theme="dark"] .crm-kpi-card-link {
    background: #111827 !important;
    border-color: #1F2937 !important;
    color: #F3F4F6 !important;
}
html[data-theme="dark"] .crm-kpi-card-link:hover {
    background: #1E2433 !important;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4) !important;
}
html[data-theme="dark"] .crm-kpi-card-link.active-blue {
    background: rgba(37, 99, 235, 0.16) !important;
    border-color: #3B82F6 !important;
}
html[data-theme="dark"] .crm-kpi-card-link.active-green {
    background: rgba(16, 185, 129, 0.16) !important;
    border-color: #10B981 !important;
}
html[data-theme="dark"] .crm-kpi-card-link.active-orange {
    background: rgba(245, 158, 11, 0.16) !important;
    border-color: #F59E0B !important;
}
html[data-theme="dark"] .doxa-table-footer {
    background: #111827 !important;
    border-top-color: #1F2937 !important;
}
html[data-theme="dark"] .doxa-table-footer strong {
    color: #F3F4F6 !important;
}
</style>

<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF;">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">{{ $isManager ? 'Employee Daily Work Reports' : 'My Daily Work Reports' }}</h1>
            <p class="report-page-header-p">
                {{ $isManager ? 'Team-wide daily checkout reports, work deliverables & managerial review log.' : 'Review your daily checkout work submissions, task deliverables and sign-off statuses.' }}
            </p>
        </div>
    </div>
    <div class="form-header-actions">
        <form method="GET" action="{{ route('admin.staff.reports') }}" style="display: flex; gap: 10px; align-items: center;">
            @if($isManager)
                <input type="hidden" name="role" value="{{ $roleFilter }}">
                <input type="hidden" name="user_id" value="{{ $userId }}">
            @endif
            <input type="hidden" name="search" value="{{ $search }}">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <div class="input-with-icon-wrap">
                <i class="fa-regular fa-calendar input-icon-left"></i>
                <input type="date" name="date" class="form-control-custom font-mono" value="{{ $date }}" onchange="this.form.submit()" style="padding-left: 38px !important; padding-top: 7px; padding-bottom: 7px;">
            </div>
        </form>
    </div>
</div>

<!-- 3 Clickable Interactive KPI Stats Cards -->
@php
    $queryParams = request()->query();
    $urlTotal = route('admin.staff.reports', array_filter(array_merge($queryParams, ['status' => null, 'page' => null])));
    $urlApproved = route('admin.staff.reports', array_filter(array_merge($queryParams, ['status' => 'approved', 'page' => null])));
    $urlPending = route('admin.staff.reports', array_filter(array_merge($queryParams, ['status' => 'pending', 'page' => null])));
@endphp
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 18px;">
    <!-- 1. Total Reports -->
    <a href="{{ $urlTotal }}" class="crm-kpi-card-link {{ empty($statusFilter) ? 'active-blue' : '' }}" title="Click to view all reports for this date">
        @if(empty($statusFilter))
            <span class="kpi-active-pill kpi-active-pill-blue">
                <i class="fa-solid fa-circle" style="font-size: 5px;"></i> All
            </span>
        @endif
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-file-signature"></i>
        </div>
        <div class="kpi-info-box" style="width: 100%; min-width: 0;">
            <div class="kpi-info-label" style="display: flex; align-items: center; justify-content: space-between;">
                <span>{{ $isManager ? 'Total Reports' : 'My Filed Reports' }}</span>
                <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #94A3B8; opacity: 0.7;"></i>
            </div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $totalCount ?? $staffReports->total() }}</div>
            <div class="kpi-info-sub">{{ $isManager ? 'All reports filed on ' . $date : 'Submitted on ' . $date }}</div>
        </div>
    </a>

    <!-- 2. Approved Reports -->
    <a href="{{ $urlApproved }}" class="crm-kpi-card-link {{ $statusFilter === 'approved' ? 'active-green' : '' }}" title="Click to filter approved reports only">
        @if($statusFilter === 'approved')
            <span class="kpi-active-pill kpi-active-pill-green">
                <i class="fa-solid fa-check" style="font-size: 7px;"></i> Filtered
            </span>
        @endif
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <div class="kpi-info-box" style="width: 100%; min-width: 0;">
            <div class="kpi-info-label" style="display: flex; align-items: center; justify-content: space-between;">
                <span>Approved</span>
                <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #94A3B8; opacity: 0.7;"></i>
            </div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $approvedCount ?? 0 }}</div>
            <div class="kpi-info-sub">Signed-off by manager</div>
        </div>
    </a>

    <!-- 3. Pending Review Reports -->
    <a href="{{ $urlPending }}" class="crm-kpi-card-link {{ $statusFilter === 'pending' ? 'active-orange' : '' }}" title="Click to filter reports awaiting review">
        @if($statusFilter === 'pending')
            <span class="kpi-active-pill kpi-active-pill-orange">
                <i class="fa-solid fa-clock" style="font-size: 7px;"></i> Filtered
            </span>
        @endif
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div class="kpi-info-box" style="width: 100%; min-width: 0;">
            <div class="kpi-info-label" style="display: flex; align-items: center; justify-content: space-between;">
                <span>Pending Review</span>
                <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #94A3B8; opacity: 0.7;"></i>
            </div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $pendingCount ?? 0 }}</div>
            <div class="kpi-info-sub">Awaiting action</div>
        </div>
    </a>
</div>

<!-- Table Search, Filter & Toolbar (Matching Leads / Staff Design) -->
<form method="GET" action="{{ route('admin.staff.reports') }}" class="doxa-table-toolbar" style="margin-bottom: 14px;">
    <input type="hidden" name="date" value="{{ $date }}">
    <input type="hidden" name="status" value="{{ $statusFilter }}">

    <div class="table-toolbar-left">
        <!-- Live Search Box -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="reportLiveSearch" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search employee or task title..." autocomplete="off">
        </div>

        @if($isManager)
            <!-- Role Tier Filter -->
            <select name="role" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Tiers (Head, Staff, Intern)</option>
                <option value="head" {{ $roleFilter === 'head' ? 'selected' : '' }}>👑 Team Heads</option>
                <option value="staff" {{ $roleFilter === 'staff' ? 'selected' : '' }}>💼 Full-Time Staff</option>
                <option value="intern" {{ $roleFilter === 'intern' ? 'selected' : '' }}>🎓 Interns</option>
            </select>

            <!-- Employee Specific Filter -->
            <select name="user_id" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Employees</option>
                @foreach($allStaff as $u)
                    <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ strtoupper(str_replace('_', ' ', $u->role)) }})
                    </option>
                @endforeach
            </select>
        @else
            <span style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 700; padding: 7px 12px; border-radius: 8px; border: 1px solid #C7D2FE; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-user-check"></i> {{ auth()->user()->name }} (Self Reports)
            </span>
        @endif

        <div class="table-toolbar-actions" style="display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if($search || ($isManager && ($roleFilter || $userId)))
                <a href="{{ route('admin.staff.reports', ['date' => $date]) }}" class="btn-table-reset" title="Reset all filters">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </div>
    </div>

    <div class="table-toolbar-right" style="display: flex; gap: 10px; align-items: center;">
        <span class="report-count-pill">
            <i class="fa-solid fa-clipboard-check" style="font-size: 11px;"></i>
            <span>{{ $staffReports->total() ?? $staffReports->count() }} Reports</span>
        </span>
    </div>
</form>

<!-- Table Container -->
<div class="doxa-table-container">
    <div class="report-table-header">
        <h3 class="report-table-title">
            <i class="fa-regular fa-calendar-check"></i> Submissions for Date: <span class="font-mono report-date-pill">{{ $date }}</span>
        </h3>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table">
            <thead>
                <tr>
                    <th>Employee &amp; Role</th>
                    <th>Task &amp; Project</th>
                    <th>Accomplished Summary</th>
                    <th>Pending Blockers</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th>Media</th>
                    <th style="text-align: right; padding-right: 18px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffReports as $rep)
                <tr>
                    <td>
                        <div class="report-user-name">{{ $rep->user->name }}</div>
                        <div class="report-user-role">{{ $rep->user->staffProfile->designation ?? ucwords(str_replace('_', ' ', $rep->user->role)) }}</div>
                    </td>
                    <td>
                        <div class="report-task-title" title="{{ $rep->task->title ?? '' }}">{{ $rep->task->title ?? 'Task #' . $rep->task_id }}</div>
                        <div class="report-project-badge">
                            <i class="fa-solid fa-folder-tree" style="font-size: 9px;"></i> 
                            <span>{{ $rep->task->project->name ?? 'General' }}</span>
                        </div>
                    </td>
                    <td style="max-width: 280px;">
                        <div class="report-summary-text">{{ $rep->completed_summary }}</div>
                    </td>
                    <td style="max-width: 220px;">
                        @if($rep->pending_summary)
                            <div class="report-blocker-text">{{ $rep->pending_summary }}</div>
                        @else
                            <span class="report-blocker-none">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge-custom badge-purple font-mono" style="font-size: 12px; font-weight: 700;">
                            {{ $rep->completion_pct }}%
                        </span>
                    </td>
                    <td>
                        @if($rep->status === 'APPROVED')
                            <span class="badge-custom badge-green"><i class="fa-solid fa-check" style="font-size: 10px; margin-right: 3px;"></i> APPROVED</span>
                        @elseif($rep->status === 'REWORK_REQUESTED')
                            <span class="badge-custom badge-red"><i class="fa-solid fa-rotate-left" style="font-size: 10px; margin-right: 3px;"></i> REWORK</span>
                        @else
                            <span class="badge-custom badge-orange"><i class="fa-solid fa-clock" style="font-size: 10px; margin-right: 3px;"></i> SUBMITTED</span>
                        @endif
                    </td>
                    <td>
                        @if($rep->media->isNotEmpty())
                            <div style="display: flex; gap: 4px;">
                                @foreach($rep->media as $m)
                                    <a href="{{ $m->media_type === 'STAGING_LINK' ? $m->file_path_or_url : asset('storage/' . $m->file_path_or_url) }}" target="_blank" class="btn-table-dial" title="View {{ $m->media_type }}">
                                         <i class="fa-solid fa-paperclip"></i>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <span style="color: #94A3B8; font-size: 11px;">None</span>
                        @endif
                    </td>
                    <td style="text-align: right; white-space: nowrap; padding-right: 18px;">
                        <div style="display: inline-flex; align-items: center; gap: 6px; justify-content: flex-end;">
                            <!-- Inspect Detail Button -->
                            <button type="button" class="btn-table-dial" onclick="openReportModal({{ json_encode([
                                'id' => $rep->id,
                                'employee' => $rep->user->name,
                                'role' => $rep->user->staffProfile->designation ?? ucwords(str_replace('_', ' ', $rep->user->role)),
                                'task' => $rep->task->title ?? 'Task #' . $rep->task_id,
                                'project' => $rep->task->project->name ?? 'General',
                                'summary' => $rep->completed_summary,
                                'blockers' => $rep->pending_summary ?: 'None',
                                'progress' => $rep->completion_pct . '%',
                                'status' => $rep->status,
                                'date' => $rep->work_date ? $rep->work_date->format('d M Y') : $date,
                                'decision_url' => route('admin.tasks.worklogs.decide', $rep)
                            ]) }})" title="View Full Report" style="width: 30px; height: 30px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">
                                <i class="fa-regular fa-eye" style="font-size: 11px;"></i>
                            </button>

                            @if($isManager)
                                @if($rep->status === 'SUBMITTED' || $rep->status === 'PENDING')
                                    <!-- Quick Approve Form -->
                                    <form method="POST" action="{{ route('admin.tasks.worklogs.decide', $rep) }}" style="display: inline-block; margin: 0;">
                                        @csrf
                                        <button type="submit" name="decision" value="APPROVED" title="Approve Report" style="width: 30px; height: 30px; border-radius: 8px; background: #10B981; color: #FFFFFF; border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(16, 185, 129, 0.25);">
                                            <i class="fa-solid fa-check" style="font-size: 11px;"></i>
                                        </button>
                                    </form>

                                    <!-- Quick Rework Form -->
                                    <form method="POST" action="{{ route('admin.tasks.worklogs.decide', $rep) }}" style="display: inline-block; margin: 0;">
                                        @csrf
                                        <button type="submit" name="decision" value="REWORK_REQUESTED" title="Request Rework" style="width: 30px; height: 30px; border-radius: 8px; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-rotate-left" style="font-size: 11px;"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.tasks.approvals') }}" class="btn-table-dial" title="View in Task Approvals" style="width: 30px; height: 30px; border-radius: 8px; background: #F8FAFC; color: #64748B; border: 1px solid #CBD5E1; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">
                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                                    </a>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        {{ $isManager ? 'No employee work reports submitted for date: ' . $date : 'You have not submitted any daily work reports for date: ' . $date }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Integrated Clean Table Footer -->
    <div class="doxa-table-footer">
        <div style="font-size: 12px; color: #64748B; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
            <span>Showing <strong style="color: #0F172A;">{{ $staffReports->firstItem() ?? ($staffReports->count() > 0 ? 1 : 0) }}</strong> to <strong style="color: #0F172A;">{{ $staffReports->lastItem() ?? $staffReports->count() }}</strong> of <strong style="color: #0F172A;">{{ $staffReports->total() }}</strong> reports</span>
            @if($statusFilter)
                <a href="{{ route('admin.staff.reports', array_filter(array_merge(request()->query(), ['status' => null, 'page' => null]))) }}" style="font-size: 11px; padding: 2px 8px; border-radius: 9999px; background: {{ $statusFilter === 'approved' ? '#DCFCE7' : '#FEF3C7' }}; color: {{ $statusFilter === 'approved' ? '#166534' : '#92400E' }}; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Click to clear status filter">
                    <span>{{ ucfirst($statusFilter) }}</span>
                    <i class="fa-solid fa-xmark" style="font-size: 9px;"></i>
                </a>
            @endif
        </div>
        @if(method_exists($staffReports, 'links'))
        <div style="display: flex; align-items: center;">
            {{ $staffReports->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Report Detail Modal -->
<div id="reportDetailModal" onclick="if(event.target===this)closeReportModal()" style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(3px); align-items: center; justify-content: center; padding: 18px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); overflow: hidden; border: 1px solid #E2E8F0;">
        <div style="background: linear-gradient(135deg, #4F46E5, #6366F1); padding: 18px 22px; color: #FFF; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <h3 id="modalEmployeeName" style="font-size: 15px; font-weight: 800; margin: 0; line-height: 1.2;">Work Report Details</h3>
                    <div id="modalEmployeeRole" style="font-size: 11px; color: #E0E7FF; font-weight: 600;">Staff Member</div>
                </div>
            </div>
            <button type="button" onclick="closeReportModal()" style="background: rgba(255, 255, 255, 0.15); border: none; border-radius: 8px; width: 28px; height: 28px; color: #FFF; font-size: 13px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="padding: 20px; max-height: 70vh; overflow-y: auto;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px;">
                    <span style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Task &amp; Project</span>
                    <strong id="modalTaskTitle" style="font-size: 13px; color: #0F172A; display: block; margin-top: 2px;">-</strong>
                    <span id="modalProjectName" style="font-size: 11px; color: #4F46E5; font-weight: 700;">-</span>
                </div>
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px;">
                    <span style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Date &amp; Progress</span>
                    <strong id="modalDate" style="font-size: 13px; color: #0F172A; display: block; margin-top: 2px;">-</strong>
                    <span id="modalProgress" style="font-size: 11px; color: #059669; font-weight: 700;">-</span>
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; display: block; margin-bottom: 4px;">Accomplished Summary</label>
                <div id="modalSummary" style="font-size: 13px; color: #1E293B; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; line-height: 1.5; white-space: pre-wrap;"></div>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; display: block; margin-bottom: 4px;">Pending Blockers</label>
                <div id="modalBlockers" style="font-size: 13px; color: #DC2626; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px; padding: 10px 12px; line-height: 1.4;"></div>
            </div>

            @if($isManager)
            <div id="modalManagerActions" style="display: flex; gap: 8px; justify-content: flex-end; border-top: 1px solid #F1F5F9; padding-top: 14px; margin-top: 10px;">
                <form id="modalApproveForm" method="POST" action="" style="margin: 0;">
                    @csrf
                    <button type="submit" name="decision" value="APPROVED" style="background: #10B981; color: #FFF; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-check"></i> Approve Report
                    </button>
                </form>
                <form id="modalReworkForm" method="POST" action="" style="margin: 0;">
                    @csrf
                    <button type="submit" name="decision" value="REWORK_REQUESTED" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-rotate-left"></i> Request Rework
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function openReportModal(data) {
    if (!data) return;
    document.getElementById('modalEmployeeName').innerText = data.employee || 'Staff Report';
    document.getElementById('modalEmployeeRole').innerText = data.role || '';
    document.getElementById('modalTaskTitle').innerText = data.task || '-';
    document.getElementById('modalProjectName').innerText = data.project || '-';
    document.getElementById('modalDate').innerText = data.date || '-';
    document.getElementById('modalProgress').innerText = data.progress || '0%';
    document.getElementById('modalSummary').innerText = data.summary || '-';
    document.getElementById('modalBlockers').innerText = data.blockers || 'None';

    const approveForm = document.getElementById('modalApproveForm');
    const reworkForm = document.getElementById('modalReworkForm');
    if (approveForm && data.decision_url) approveForm.action = data.decision_url;
    if (reworkForm && data.decision_url) reworkForm.action = data.decision_url;

    const modal = document.getElementById('reportDetailModal');
    if (modal) modal.style.display = 'flex';
}

function closeReportModal() {
    const modal = document.getElementById('reportDetailModal');
    if (modal) modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('reportLiveSearch');
    const tableBody = document.querySelector('.doxa-table tbody');
    if (!searchInput || !tableBody) return;

    searchInput.addEventListener('input', function () {
        const term = this.value.toLowerCase().trim();
        const rows = tableBody.querySelectorAll('tr:not(.table-empty-row)');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
});
</script>
@endsection
