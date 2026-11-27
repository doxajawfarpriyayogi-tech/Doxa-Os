@extends('layouts.admin')

@section('title', 'Bug & Issue Tracker')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #FEF2F2; color: #EF4444; border-color: #FEE2E2;">
            <i class="fa-solid fa-bug"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Bug &amp; Issue Tracker (QA Defect Management)</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.bugs.create') }}" class="btn-form-submit" style="background: #EF4444; border-color: #DC2626; text-decoration: none !important;">
            <i class="fa-solid fa-plus"></i> Report New Bug
        </a>
    </div>
</div>

<!-- 3 KPI Metric Cards -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 20px;">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-bug"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Total Active Bugs</div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $totalOpen }}</div>
            <div class="kpi-info-sub">Open QA backlog</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-red">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Critical Blockers</div>
            <div class="kpi-info-value" style="color: #EF4444;">{{ $totalCritical }}</div>
            <div class="kpi-info-sub">Immediate attention</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Resolved / Verified</div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $totalResolved }}</div>
            <div class="kpi-info-sub">QA signed off</div>
        </div>
    </div>
</div>

<!-- Filter Toolbar -->
<div class="crm-filter-toolbar">
    <form method="GET" action="{{ route('admin.bugs.index') }}" style="display: flex; gap: 10px; width: 100%; align-items: center;">
        <div class="filter-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by bug title or description...">
        </div>

        <select name="project_id" class="filter-select">
            <option value="">All Projects</option>
            @foreach($projects as $p)
                <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
        </select>

        <select name="severity" class="filter-select">
            <option value="">All Severities</option>
            <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Critical</option>
            <option value="major" {{ request('severity') == 'major' ? 'selected' : '' }}>Major</option>
            <option value="minor" {{ request('severity') == 'minor' ? 'selected' : '' }}>Minor</option>
            <option value="cosmetic" {{ request('severity') == 'cosmetic' ? 'selected' : '' }}>Cosmetic</option>
        </select>

        <select name="status" class="filter-select">
            <option value="">All Statuses</option>
            <option value="reported" {{ request('status') == 'reported' ? 'selected' : '' }}>Reported</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
            <option value="qa_verified" {{ request('status') == 'qa_verified' ? 'selected' : '' }}>QA Verified</option>
            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
        </select>

        <button type="submit" class="btn-form-cancel">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'project_id', 'severity', 'status']))
        <a href="{{ route('admin.bugs.index') }}" class="btn-table-reset" style="text-decoration: none;" title="Reset filters">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif

        <!-- Manage Columns Dropdown -->
        <div class="manage-cols-dropdown-wrap" data-table-id="bugs-table" style="flex-shrink: 0;">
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
                        <input type="checkbox" data-col="bug_id" checked>
                        <span>Bug #</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="summary" checked>
                        <span>Bug Summary</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="project" checked>
                        <span>Project</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="severity" checked>
                        <span>Severity</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="env" checked>
                        <span>Environment</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="assignee" checked>
                        <span>Assignee</span>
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
    </form>
</div>

<style>
#bugs-table th[data-col="bug_id"],
#bugs-table td[data-col="bug_id"] {
    white-space: nowrap !important;
    min-width: 115px !important;
    width: 115px !important;
}
#bugs-table td[data-col="bug_id"] a {
    white-space: nowrap !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}
</style>

<!-- Bugs Table -->
<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="bugs-table">
            <thead>
                <tr>
                    <th data-col="bug_id" style="white-space: nowrap !important; min-width: 115px; width: 115px;">Bug #</th>
                    <th data-col="summary">Bug Summary</th>
                    <th data-col="project">Project</th>
                    <th data-col="severity">Severity</th>
                    <th data-col="env">Env</th>
                    <th data-col="assignee">Assignee</th>
                    <th data-col="status">Status</th>
                    <th data-col="actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bugs as $bug)
                <tr>
                    <td data-col="bug_id" style="white-space: nowrap !important; min-width: 115px; width: 115px;">
                        <a href="{{ route('admin.bugs.show', $bug) }}" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #EF4444; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap !important;" onmouseover="this.style.color='#DC2626'; this.style.textDecoration='underline';" onmouseout="this.style.color='#EF4444'; this.style.textDecoration='none';" title="Click to view bug #BUG-{{ $bug->id }}">
                            <span style="white-space: nowrap !important;">#BUG-{{ $bug->id }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px; opacity: 0.7; flex-shrink: 0;"></i>
                        </a>
                    </td>
                    <td data-col="summary">
                        <a href="{{ route('admin.bugs.show', $bug) }}" class="table-user-name">
                            {{ $bug->title }}
                        </a>
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">
                            Reported by {{ $bug->reporter->name ?? 'User' }} • {{ $bug->created_at->diffForHumans() }}
                        </div>
                    </td>
                    <td data-col="project">
                        <span style="font-weight: 600; color: #0284C7;">{{ $bug->project->name ?? 'N/A' }}</span>
                    </td>
                    <td data-col="severity">
                        @if($bug->severity === 'critical') <span class="temp-pill-hot">CRITICAL</span>
                        @elseif($bug->severity === 'major') <span class="temp-pill-warm">MAJOR</span>
                        @elseif($bug->severity === 'minor') <span class="stage-pill-custom">MINOR</span>
                        @else <span style="font-size: 11px; color: #64748B;">COSMETIC</span> @endif
                    </td>
                    <td data-col="env">
                        <span class="stage-pill-custom">{{ strtoupper($bug->environment) }}</span>
                    </td>
                    <td data-col="assignee" style="color: #10B981; font-weight: 600;">
                        <i class="fa-solid fa-user-gear mr-1"></i> {{ $bug->assignee->name ?? 'Unassigned' }}
                    </td>
                    <td data-col="status">
                        @if($bug->status === 'resolved' || $bug->status === 'closed' || $bug->status === 'qa_verified')
                            <span class="table-source-pill source-whatsapp">{{ strtoupper(str_replace('_', ' ', $bug->status)) }}</span>
                        @elseif($bug->status === 'in_progress')
                            <span class="stage-pill-custom">IN PROGRESS</span>
                        @else
                            <span class="temp-pill-warm">{{ strtoupper($bug->status) }}</span>
                        @endif
                    </td>
                    <td data-col="actions">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            <a href="{{ route('admin.bugs.show', $bug) }}" class="btn-table-action" title="Edit / Update Bug">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.bugs.destroy', $bug) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete bug #BUG-{{ $bug->id }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Bug" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No bugs found matching criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($bugs, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $bugs->links() }}
</div>
@endif
@endsection
