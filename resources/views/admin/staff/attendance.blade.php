@extends('layouts.admin')

@section('title', 'Staff Attendance & Activity Clock')

@section('content')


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
    <div class="form-header-actions" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <!-- Date Selector Input Button -->
        <form method="GET" action="{{ route('admin.staff.attendance') }}" style="display: flex; margin: 0;">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="hidden" name="department" value="{{ $department }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="hidden" name="search" value="{{ $search }}">
            <div class="input-with-icon-wrap" style="position: relative; display: flex; align-items: center;">
                <i class="fa-regular fa-calendar" style="position: absolute; left: 14px; color: #64748B; font-size: 13px; pointer-events: none; z-index: 2;"></i>
                <input type="date" name="date" class="font-mono" value="{{ $selectedDate }}" onchange="this.form.submit()" style="height: 38px; line-height: 38px; padding-left: 36px !important; padding-right: 12px; border: 1px solid #CBD5E1; border-radius: 9px; background: #FFFFFF; font-size: 13px; font-weight: 700; color: #0F172A; cursor: pointer; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); outline: none;">
            </div>
        </form>

        <!-- Monthly Attendance Report Button (Matching Date Button Size) -->
        <a href="{{ route('admin.staff.attendance.report') }}" style="height: 38px; padding: 0 16px; border: 1px solid #CBD5E1; border-radius: 9px; background: #FFFFFF; color: #1E293B; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-decoration: none; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); transition: all 0.2s ease;">
            <i class="fa-solid fa-calendar-days" style="color: #6366F1; font-size: 14px;"></i>
            <span>Monthly Report</span>
        </a>

        <!-- Salary & Payroll Button (Matching Date Button Size) -->
        <a href="{{ route('admin.salaries.index') }}" style="height: 38px; padding: 0 16px; border: 1px solid #4F46E5; border-radius: 9px; background: #4F46E5; color: #FFFFFF; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-decoration: none; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25); transition: all 0.2s ease;">
            <i class="fa-solid fa-money-check-dollar" style="color: #FFFFFF; font-size: 14px;"></i>
            <span>Salary &amp; Payroll</span>
        </a>
    </div>
</div>

<!-- 3 Clickable KPI Stats Cards for Filtering -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 22px;">
    <!-- Box 1: Punched-In Staff -->
    <a href="{{ route('admin.staff.attendance', array_merge(request()->except(['filter', 'page']), ['filter' => $filter === 'punched_in' ? null : 'punched_in'])) }}"
       class="crm-kpi-card"
       style="text-decoration: none; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); border: 2px solid {{ $filter === 'punched_in' ? '#2563EB' : 'transparent' }}; background: {{ $filter === 'punched_in' ? '#EFF6FF' : '#FFFFFF' }};"
       title="Click to filter Punched-In Staff">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-users"></i>
        </div>
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div class="kpi-info-label">Punched-In Staff</div>
                @if($filter === 'punched_in')
                    <span style="font-size: 10px; font-weight: 800; background: #2563EB; color: #fff; padding: 2px 7px; border-radius: 9999px;">FILTER ACTIVE &times;</span>
                @endif
            </div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $totalPunchedIn }}</div>
            <div class="kpi-info-sub">Active login sessions today &bull; <span style="text-decoration: underline; font-weight: 600;">{{ $filter === 'punched_in' ? 'Click to clear' : 'Click to filter' }}</span></div>
        </div>
    </a>

    <!-- Box 2: Productive Active Hours -->
    <a href="{{ route('admin.staff.attendance', array_merge(request()->except(['filter', 'page']), ['filter' => $filter === 'active' ? null : 'active'])) }}"
       class="crm-kpi-card"
       style="text-decoration: none; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); border: 2px solid {{ $filter === 'active' ? '#10B981' : 'transparent' }}; background: {{ $filter === 'active' ? '#F0FDF4' : '#FFFFFF' }};"
       title="Click to filter staff with Active Hours (> 0 hrs)">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-chart-simple"></i>
        </div>
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div class="kpi-info-label">Productive Active Hours</div>
                @if($filter === 'active')
                    <span style="font-size: 10px; font-weight: 800; background: #10B981; color: #fff; padding: 2px 7px; border-radius: 9999px;">FILTER ACTIVE &times;</span>
                @endif
            </div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $activeHrs }} hrs</div>
            <div class="kpi-info-sub">Aggregated keyboard/mouse &bull; <span style="text-decoration: underline; font-weight: 600;">{{ $filter === 'active' ? 'Click to clear' : 'Click to filter' }}</span></div>
        </div>
    </a>

    <!-- Box 3: Idle / Inactive Time -->
    <a href="{{ route('admin.staff.attendance', array_merge(request()->except(['filter', 'page']), ['filter' => $filter === 'idle' ? null : 'idle'])) }}"
       class="crm-kpi-card"
       style="text-decoration: none; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); border: 2px solid {{ $filter === 'idle' ? '#F59E0B' : 'transparent' }}; background: {{ $filter === 'idle' ? '#FFFBEB' : '#FFFFFF' }};"
       title="Click to filter staff with Idle Time (> 0 hrs)">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-mug-hot"></i>
        </div>
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div class="kpi-info-label">Idle / Inactive Time</div>
                @if($filter === 'idle')
                    <span style="font-size: 10px; font-weight: 800; background: #F59E0B; color: #fff; padding: 2px 7px; border-radius: 9999px;">FILTER ACTIVE &times;</span>
                @endif
            </div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $idleHrs }} hrs</div>
            <div class="kpi-info-sub">Break &amp; away periods &bull; <span style="text-decoration: underline; font-weight: 600;">{{ $filter === 'idle' ? 'Click to clear' : 'Click to filter' }}</span></div>
        </div>
    </a>
</div>

<!-- Table Search, Filter & Toolbar (Matching Staff Directory Design) -->
<form method="GET" action="{{ route('admin.staff.attendance') }}" class="doxa-table-toolbar" style="margin-bottom: 20px;">
    <input type="hidden" name="date" value="{{ $selectedDate }}">
    @if($filter)
        <input type="hidden" name="filter" value="{{ $filter }}">
    @endif

    <div class="table-toolbar-left">
        <!-- Live Search -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="attendanceLiveSearch" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search by name, email, emp code..." autocomplete="off">
        </div>

        <!-- Department Filter -->
        <select name="department" class="table-filter-select" onchange="this.form.submit()">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept }}" {{ (isset($department) && $department === $dept) ? 'selected' : '' }}>
                    {{ $dept }}
                </option>
            @endforeach
        </select>

        <!-- Status Filter -->
        <select name="status" class="table-filter-select" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="PRESENT" {{ $status === 'PRESENT' ? 'selected' : '' }}>🟢 Present</option>
            <option value="HALF_DAY" {{ $status === 'HALF_DAY' ? 'selected' : '' }}>🟡 Half Day</option>
            <option value="ON_LEAVE" {{ $status === 'ON_LEAVE' ? 'selected' : '' }}>🔵 On Leave</option>
            <option value="ABSENT" {{ $status === 'ABSENT' ? 'selected' : '' }}>🔴 Absent</option>
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if($search || $department || $status || $filter)
            <a href="{{ route('admin.staff.attendance', ['date' => $selectedDate]) }}" class="btn-table-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
        @endif
    </div>

    <div class="table-toolbar-right" style="display: flex; gap: 10px; align-items: center;">
        @if($filter)
            <span style="font-size: 11.5px; font-weight: 700; color: #475569; background: #F1F5F9; padding: 5px 11px; border-radius: 7px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #E2E8F0;">
                <span>Filtered: <strong style="color: #0F172A;">{{ $filter === 'active' ? 'Active > 0 hrs' : ($filter === 'idle' ? 'Idle > 0 hrs' : 'Punched-In Staff') }}</strong></span>
                <a href="{{ route('admin.staff.attendance', array_merge(request()->except(['filter', 'page']))) }}" title="Clear card filter" style="color: #EF4444; text-decoration: none; font-size: 14px; font-weight: 900; line-height: 1;">&times;</a>
            </span>
        @endif

        <span style="background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(79, 70, 229, 0.1);">
            <i class="fa-solid fa-users" style="font-size: 11px;"></i>
            <span>{{ $attendances->total() }} Records</span>
        </span>
    </div>
</form>

<!-- Table Container -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #10B981;"></i>
            <span>Attendance Matrix for Date:</span>
            <span class="font-mono" style="color: #059669; font-weight: 800;">{{ $selectedDate }}</span>
        </h3>
    </div>

    <div class="table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
        <table class="doxa-table" id="attendance-matrix-table" style="width: 100%; min-width: 860px; table-layout: auto;">
            <thead>
                <tr>
                    <th style="min-width: 200px; white-space: nowrap;">STAFF MEMBER</th>
                    <th style="min-width: 150px; white-space: nowrap;">DEPT &amp; ROLE</th>
                    <th style="min-width: 95px; white-space: nowrap;">PUNCH IN</th>
                    <th style="min-width: 90px; white-space: nowrap;">ACTIVE</th>
                    <th style="min-width: 90px; white-space: nowrap;">IDLE</th>
                    <th style="min-width: 90px; white-space: nowrap;">TOTAL</th>
                    <th style="min-width: 95px; white-space: nowrap;">STATUS</th>
                    <th style="min-width: 125px; white-space: nowrap; text-align: right;">REPORT GATE</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td style="white-space: nowrap;">
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $att->user->name }}</strong>
                        <div style="font-size: 11.5px; color: #64748B;">{{ $att->user->email }}</div>
                    </td>
                    <td style="white-space: nowrap;">
                        <div style="font-weight: 600; color: #1E293B;">{{ $att->user->staffProfile->department ?? 'Operations' }}</div>
                        <div style="font-size: 11px; color: #6366F1; text-transform: uppercase; font-weight: 600;">{{ $att->user->role }}</div>
                    </td>
                    <td class="font-mono" style="color: #475569; white-space: nowrap;">
                        {{ $att->login_time ? $att->login_time->format('h:i A') : '--:--' }}
                    </td>
                    <td style="white-space: nowrap;">
                        <span class="badge-custom badge-green font-mono" style="font-size: 12px;">
                            {{ round($att->total_active_seconds / 3600, 2) }} hrs
                        </span>
                    </td>
                    <td style="white-space: nowrap;">
                        <span class="badge-custom badge-orange font-mono" style="font-size: 12px;">
                            {{ round($att->total_idle_seconds / 3600, 2) }} hrs
                        </span>
                    </td>
                    <td class="font-mono" style="font-weight: 700; color: #0F172A; white-space: nowrap;">
                        {{ round(($att->total_active_seconds + $att->total_idle_seconds) / 3600, 2) }} hrs
                    </td>
                    <td style="white-space: nowrap;">
                        <span class="badge-custom badge-green">{{ $att->status }}</span>
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        @if($att->is_logout_locked)
                            <span class="badge-custom badge-red" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-lock" style="font-size: 10px;"></i> Locked</span>
                        @else
                            <span class="badge-custom badge-green" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-lock-open" style="font-size: 10px;"></i> Unlocked</span>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('attendanceLiveSearch');
        if (!searchInput) return;

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#attendance-matrix-table tbody tr');

            rows.forEach(function(row) {
                if (row.cells.length <= 1) return;
                const staffCell = row.cells[0];
                const deptCell = row.cells[1];
                const text = ((staffCell ? staffCell.textContent : '') + ' ' + (deptCell ? deptCell.textContent : '')).toLowerCase();
                if (!query || text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
