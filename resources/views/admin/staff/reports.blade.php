@extends('layouts.admin')

@section('title', 'Employee Daily Work Reports')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF;">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Employee Daily Work Reports</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <form method="GET" action="{{ route('admin.staff.reports') }}" style="display: flex; gap: 10px; align-items: center;">
            <input type="hidden" name="role" value="{{ $roleFilter }}">
            <input type="hidden" name="user_id" value="{{ $userId }}">
            <input type="hidden" name="search" value="{{ $search }}">
            <div class="input-with-icon-wrap">
                <i class="fa-regular fa-calendar input-icon-left"></i>
                <input type="date" name="date" class="form-control-custom font-mono" value="{{ $date }}" onchange="this.form.submit()" style="padding-left: 38px !important; padding-top: 7px; padding-bottom: 7px;">
            </div>
        </form>
    </div>
</div>

<!-- 3 KPI Stats Cards -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 22px;">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-file-signature"></i>
        </div>
        <div class="kpi-info-box" style="width: 100%; min-width: 0;">
            <div class="kpi-info-label">Total Reports</div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $staffReports->total() ?? $staffReports->count() }}</div>
            <div class="kpi-info-sub">Reports filed on {{ $date }}</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <div class="kpi-info-box" style="width: 100%; min-width: 0;">
            <div class="kpi-info-label">Approved</div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $staffReports->where('status', 'APPROVED')->count() }}</div>
            <div class="kpi-info-sub">Signed-off by manager</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div class="kpi-info-box" style="width: 100%; min-width: 0;">
            <div class="kpi-info-label">Pending Review</div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $staffReports->where('status', '!=', 'APPROVED')->count() }}</div>
            <div class="kpi-info-sub">Awaiting action</div>
        </div>
    </div>
</div>

<!-- Table Search, Filter & Toolbar (Matching Leads / Staff Design) -->
<form method="GET" action="{{ route('admin.staff.reports') }}" class="doxa-table-toolbar" style="margin-bottom: 20px;">
    <input type="hidden" name="date" value="{{ $date }}">

    <div class="table-toolbar-left">
        <!-- Live Search Box -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="reportLiveSearch" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search employee or task title..." autocomplete="off">
        </div>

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

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if($search || $roleFilter || $userId)
            <a href="{{ route('admin.staff.reports', ['date' => $date]) }}" class="btn-table-reset" title="Reset all filters">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
        @endif
    </div>

    <div class="table-toolbar-right" style="display: flex; gap: 10px; align-items: center;">
        <span style="background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(79, 70, 229, 0.1);">
            <i class="fa-solid fa-clipboard-check" style="font-size: 11px;"></i>
            <span>{{ $staffReports->total() ?? $staffReports->count() }} Reports</span>
        </span>
    </div>
</form>

<!-- Table Container -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-regular fa-calendar-check" style="color: #6366F1;"></i> Submissions for Date: <span class="font-mono" style="color: #4F46E5;">{{ $date }}</span>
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
                </tr>
            </thead>
            <tbody>
                @forelse($staffReports as $rep)
                <tr>
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $rep->user->name }}</strong>
                        <div style="font-size: 11.5px; color: #64748B;">{{ $rep->user->staffProfile->designation ?? $rep->user->role }}</div>
                    </td>
                    <td>
                        <strong style="color: #1E293B;">{{ $rep->task->title ?? 'Task #' . $rep->task_id }}</strong>
                        <div style="font-size: 11.5px; color: #6366F1; font-weight: 600;">{{ $rep->task->project->name ?? 'General' }}</div>
                    </td>
                    <td style="max-width: 280px; font-size: 12.5px; color: #334155; line-height: 1.4;">
                        {{ $rep->completed_summary }}
                    </td>
                    <td style="max-width: 220px; font-size: 12.5px; color: #DC2626; line-height: 1.4;">
                        {{ $rep->pending_summary ?: '—' }}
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
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No employee work reports submitted for date: {{ $date }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($staffReports, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $staffReports->links() }}
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('reportLiveSearch');
    const tableBody = document.querySelector('.doxa-table tbody');
    if (!searchInput || !tableBody) return;

    searchInput.addEventListener('keyup', function (e) {
        if (e.key === 'Enter') return; // let form submit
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

