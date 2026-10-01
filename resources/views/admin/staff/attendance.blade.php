@extends('layouts.admin')

@section('title', 'Staff Attendance & Activity Clock')

@section('content')
<style>
.doxa-table-container {
    overflow: hidden !important;
}
.table-responsive-wrapper {
    overflow-x: hidden !important;
    overflow-y: hidden !important;
    width: 100% !important;
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.table-responsive-wrapper::-webkit-scrollbar {
    display: none !important;
    height: 0 !important;
    width: 0 !important;
}
#attendance-matrix-table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}
#attendance-matrix-table th {
    padding: 12px 14px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    letter-spacing: 0.03em !important;
    white-space: nowrap !important;
}
#attendance-matrix-table td {
    padding: 12px 14px !important;
    font-size: 12.5px !important;
}
</style>

<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #ECFDF5; color: #10B981; border-color: #D1FAE5;">
            <i class="fa-solid fa-user-clock"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Staff Attendance &amp; Active vs Idle Time</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <form method="GET" action="{{ route('admin.staff.attendance') }}" style="display: flex; gap: 10px; align-items: center;">
            <div class="input-with-icon-wrap">
                <i class="fa-regular fa-calendar input-icon-left"></i>
                <input type="date" name="date" class="form-control-custom font-mono" value="{{ $selectedDate }}" onchange="this.form.submit()" style="padding-top: 7px; padding-bottom: 7px;">
            </div>
        </form>
    </div>
</div>

<!-- 3 KPI Stats Cards -->
@php
    $totalActiveSecs = $attendances->sum('total_active_seconds');
    $totalIdleSecs = $attendances->sum('total_idle_seconds');
    $activeHrs = round($totalActiveSecs / 3600, 1);
    $idleHrs = round($totalIdleSecs / 3600, 1);
@endphp
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 22px;">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="kpi-info-label">Punched-In Staff</div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $attendances->count() }}</div>
            <div class="kpi-info-sub">Active login sessions today</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-chart-simple"></i>
        </div>
        <div>
            <div class="kpi-info-label">Productive Active Hours</div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $activeHrs }} hrs</div>
            <div class="kpi-info-sub">Aggregated keyboard/mouse activity</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-mug-hot"></i>
        </div>
        <div>
            <div class="kpi-info-label">Idle / Inactive Time</div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $idleHrs }} hrs</div>
            <div class="kpi-info-sub">Break &amp; away periods</div>
        </div>
    </div>
</div>

<!-- Table Container -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #10B981;"></i>
            <span>Attendance Matrix for Date:</span>
            <span class="font-mono" style="color: #059669; font-weight: 800;">{{ $selectedDate }}</span>
        </h3>
    </div>

    <div class="table-responsive-wrapper" style="overflow-x: hidden !important; overflow-y: hidden; width: 100%;">
        <table class="doxa-table" id="attendance-matrix-table" style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <th style="width: 22%;">STAFF MEMBER</th>
                    <th style="width: 20%;">DEPT &amp; ROLE</th>
                    <th style="width: 12%;">PUNCH IN</th>
                    <th style="width: 11%;">ACTIVE</th>
                    <th style="width: 11%;">IDLE</th>
                    <th style="width: 10%;">TOTAL</th>
                    <th style="width: 8%;">STATUS</th>
                    <th style="width: 6%; text-align: right;">REPORT GATE</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $att->user->name }}</strong>
                        <div style="font-size: 11.5px; color: #64748B;">{{ $att->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #1E293B;">{{ $att->user->staffProfile->department ?? 'Operations' }}</div>
                        <div style="font-size: 11px; color: #6366F1; text-transform: uppercase; font-weight: 600;">{{ $att->user->role }}</div>
                    </td>
                    <td class="font-mono" style="color: #475569;">
                        {{ $att->login_time ? $att->login_time->format('h:i A') : '--:--' }}
                    </td>
                    <td>
                        <span class="badge-custom badge-green font-mono" style="font-size: 12px;">
                            {{ round($att->total_active_seconds / 3600, 2) }} hrs
                        </span>
                    </td>
                    <td>
                        <span class="badge-custom badge-orange font-mono" style="font-size: 12px;">
                            {{ round($att->total_idle_seconds / 3600, 2) }} hrs
                        </span>
                    </td>
                    <td class="font-mono" style="font-weight: 700; color: #0F172A;">
                        {{ round(($att->total_active_seconds + $att->total_idle_seconds) / 3600, 2) }} hrs
                    </td>
                    <td>
                        <span class="badge-custom badge-green">{{ $att->status }}</span>
                    </td>
                    <td style="text-align: right;">
                        @if($att->is_logout_locked)
                            <span class="badge-custom badge-red"><i class="fa-solid fa-lock" style="font-size: 10px; margin-right: 3px;"></i> Locked</span>
                        @else
                            <span class="badge-custom badge-green"><i class="fa-solid fa-lock-open" style="font-size: 10px; margin-right: 3px;"></i> Unlocked</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
                        <div style="width: 52px; height: 52px; border-radius: 50%; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px auto;">
                            <i class="fa-regular fa-folder-open"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Attendance Records Found
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 420px; margin: 0 auto;">
                            No active staff logins or punch-ins recorded for date: {{ $selectedDate }}
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($attendances, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 16px;">
    {{ $attendances->links() }}
</div>
@endif
@endsection
