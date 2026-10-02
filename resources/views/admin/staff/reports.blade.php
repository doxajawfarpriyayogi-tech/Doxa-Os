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
        <div>
            <div class="kpi-info-label">Total Submissions</div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $staffReports->count() }}</div>
            <div class="kpi-info-sub">Reports filed on {{ $date }}</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <div>
            <div class="kpi-info-label">Approved Reports</div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $staffReports->where('status', 'APPROVED')->count() }}</div>
            <div class="kpi-info-sub">Signed-off by manager</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div>
            <div class="kpi-info-label">Pending / Rework</div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $staffReports->where('status', '!=', 'APPROVED')->count() }}</div>
            <div class="kpi-info-sub">Awaiting action</div>
        </div>
    </div>
</div>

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
@endsection
