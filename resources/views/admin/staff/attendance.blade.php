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
        <div class="kpi-info-box" style="flex: 1; width: 100%; min-width: 0;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div class="kpi-info-label">Punched In</div>
                @if($filter === 'punched_in')
                    <span style="font-size: 10px; font-weight: 800; background: #2563EB; color: #fff; padding: 2px 7px; border-radius: 9999px;">ACTIVE &times;</span>
                @endif
            </div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $totalPunchedIn }}</div>
            <div class="kpi-info-sub">Active login sessions</div>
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
        <div class="kpi-info-box" style="flex: 1; width: 100%; min-width: 0;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div class="kpi-info-label">Active Hours</div>
                @if($filter === 'active')
                    <span style="font-size: 10px; font-weight: 800; background: #10B981; color: #fff; padding: 2px 7px; border-radius: 9999px;">ACTIVE &times;</span>
                @endif
            </div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $activeHrs }} hrs</div>
            <div class="kpi-info-sub">Aggregated keyboard/mouse</div>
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
        <div class="kpi-info-box" style="flex: 1; width: 100%; min-width: 0;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div class="kpi-info-label">Idle Hours</div>
                @if($filter === 'idle')
                    <span style="font-size: 10px; font-weight: 800; background: #F59E0B; color: #fff; padding: 2px 7px; border-radius: 9999px;">ACTIVE &times;</span>
                @endif
            </div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $idleHrs }} hrs</div>
            <div class="kpi-info-sub">Break &amp; away periods</div>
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
                    <th style="min-width: 125px; white-space: nowrap; text-align: center;">REPORT GATE</th>
                    <th style="min-width: 90px; white-space: nowrap; text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                @php
                    $activeHrsRow = round($att->total_active_seconds / 3600, 2);
                    $idleHrsRow = round($att->total_idle_seconds / 3600, 2);
                    $totalHrsRow = round(($att->total_active_seconds + $att->total_idle_seconds) / 3600, 2);
                    $viewData = [
                        'id'            => $att->id,
                        'name'          => $att->user->name ?? 'Staff Member',
                        'email'         => $att->user->email ?? 'N/A',
                        'department'    => $att->user->staffProfile->department ?? 'Operations',
                        'role'          => $att->user->role ?? 'N/A',
                        'employee_code' => $att->user->staffProfile->employee_code ?? ('EMP-' . $att->user->id),
                        'date'          => $selectedDate,
                        'punch_in'      => $att->login_time ? $att->login_time->format('h:i A') : '--:--',
                        'punch_out'     => $att->logout_time ? $att->logout_time->format('h:i A') : '--:--',
                        'active_hours'  => $activeHrsRow . ' hrs',
                        'idle_hours'    => $idleHrsRow . ' hrs',
                        'total_hours'   => $totalHrsRow . ' hrs',
                        'status'        => $att->status,
                        'is_locked'     => (bool)$att->is_logout_locked,
                        'delete_url'    => route('admin.staff.attendance.destroy', $att->id),
                    ];
                @endphp
                <tr>
                    <td style="white-space: nowrap;">
                        <a href="javascript:void(0)" onclick="openViewAttendanceModal({{ json_encode($viewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 800; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view attendance details for {{ $att->user->name }}">
                            <span>{{ $att->user->name }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.7;"></i>
                        </a>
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
                            {{ $activeHrsRow }} hrs
                        </span>
                    </td>
                    <td style="white-space: nowrap;">
                        <span class="badge-custom badge-orange font-mono" style="font-size: 12px;">
                            {{ $idleHrsRow }} hrs
                        </span>
                    </td>
                    <td class="font-mono" style="font-weight: 700; color: #0F172A; white-space: nowrap;">
                        {{ $totalHrsRow }} hrs
                    </td>
                    <td style="white-space: nowrap;">
                        <span class="badge-custom badge-green">{{ $att->status }}</span>
                    </td>
                    <td style="text-align: center; white-space: nowrap;">
                        @if($att->is_logout_locked)
                            <span class="badge-custom badge-red" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-lock" style="font-size: 10px;"></i> Locked</span>
                        @else
                            <span class="badge-custom badge-green" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-lock-open" style="font-size: 10px;"></i> Unlocked</span>
                        @endif
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px;">
                            @if(Auth::user()?->isSuperAdmin())
                                <button type="button" onclick="openActivityTimelineModal('{{ route('admin.staff.attendance.activity-logs', $att->id) }}')" style="width: 30px; height: 30px; border-radius: 7px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Super Admin: View Laptop ON-to-OFF Activity Logs" onmouseover="this.style.background='#C7D2FE'; this.style.color='#3730A3'" onmouseout="this.style.background='#EEF2FF'; this.style.color='#4F46E5'">
                                    <i class="fa-solid fa-laptop-code" style="font-size: 11.5px;"></i>
                                </button>
                            @endif
                            <form method="POST" action="{{ route('admin.staff.attendance.destroy', $att->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete attendance record for {{ addslashes($att->user->name) }} on {{ $selectedDate }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="width: 30px; height: 30px; border-radius: 7px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Delete Attendance Record" onmouseover="this.style.background='#FCA5A5'; this.style.color='#991B1B'" onmouseout="this.style.background='#FEE2E2'; this.style.color='#DC2626'">
                                    <i class="fa-solid fa-trash-can" style="font-size: 11.5px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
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

<!-- Modal: Single Attendance View -->
<div id="viewAttendanceModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; width: 100%; max-width: 520px; box-shadow: 0 24px 48px rgba(0,0,0,0.18); overflow: hidden; border: 1px solid #E2E8F0;">
        <!-- Modal Header -->
        <div style="padding: 20px 24px; background: linear-gradient(135deg, #F8FAFC, #ECFDF5); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #10B981, #059669); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                    <i class="fa-solid fa-user-clock"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="att_modal_staff_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0F172A; margin: 0;">Staff Attendance</h3>
                        <span id="att_modal_status_badge" style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px;">PRESENT</span>
                    </div>
                    <span id="att_modal_staff_email" style="font-size: 11.5px; color: #64748B;">email@example.com</span>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('viewAttendanceModal').style.display='none'" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #64748B; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#F1F5F9'; this.style.color='#0F172A'" onmouseout="this.style.background='#FFFFFF'; this.style.color='#64748B'">&times;</button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 24px; max-height: 70vh; overflow-y: auto;">
            <!-- Profile Info Box -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Department</div>
                    <div id="att_modal_dept" style="font-size: 13px; font-weight: 700; color: #1E293B; margin-top: 2px;">Operations</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Role / Designation</div>
                    <div id="att_modal_role" style="font-size: 13px; font-weight: 700; color: #4F46E5; margin-top: 2px;">STAFF</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Date</div>
                    <div id="att_modal_date" style="font-size: 13px; font-weight: 700; color: #0F172A; font-family: monospace; margin-top: 2px;">2026-10-15</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Report Gate Status</div>
                    <div id="att_modal_lock_status" style="margin-top: 2px;">
                        <span style="font-size: 11px; font-weight: 700; color: #15803D;">Unlocked</span>
                    </div>
                </div>
            </div>

            <!-- Timings Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; padding: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #1E40AF; text-transform: uppercase; margin-bottom: 4px;">Punch In Time</div>
                    <div id="att_modal_punch_in" style="font-family: monospace; font-size: 18px; font-weight: 800; color: #1D4ED8;">09:58 AM</div>
                </div>
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; margin-bottom: 4px;">Punch Out Time</div>
                    <div id="att_modal_punch_out" style="font-family: monospace; font-size: 18px; font-weight: 800; color: #334155;">--:--</div>
                </div>
            </div>

            <!-- Hours Stats Grid (Active, Idle, Total) -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 16px;">
                <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 10px; padding: 12px; text-align: center;">
                    <div style="font-size: 10.5px; font-weight: 800; color: #065F46; text-transform: uppercase;">Active Time</div>
                    <div id="att_modal_active" style="font-family: monospace; font-size: 16px; font-weight: 800; color: #059669; margin-top: 4px;">0 hrs</div>
                </div>
                <div style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; padding: 12px; text-align: center;">
                    <div style="font-size: 10.5px; font-weight: 800; color: #92400E; text-transform: uppercase;">Idle Time</div>
                    <div id="att_modal_idle" style="font-family: monospace; font-size: 16px; font-weight: 800; color: #D97706; margin-top: 4px;">0 hrs</div>
                </div>
                <div style="background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 10px; padding: 12px; text-align: center;">
                    <div style="font-size: 10.5px; font-weight: 800; color: #3730A3; text-transform: uppercase;">Total Time</div>
                    <div id="att_modal_total" style="font-family: monospace; font-size: 16px; font-weight: 800; color: #4F46E5; margin-top: 4px;">0 hrs</div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <form id="att_modal_delete_form" method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this attendance record?');">
                @csrf
                @method('DELETE')
                <button type="submit" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;" onmouseover="this.style.background='#FCA5A5'" onmouseout="this.style.background='#FEE2E2'">
                    <i class="fa-solid fa-trash-can"></i> Delete Record
                </button>
            </form>

            <button type="button" onclick="document.getElementById('viewAttendanceModal').style.display='none'" style="background: #FFFFFF; color: #475569; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 18px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                Close
            </button>
        </div>
    </div>
</div>

@if(Auth::user()?->isSuperAdmin())
<!-- Modal: Super Admin Laptop ON-to-OFF Activity Timeline -->
<div id="activityTimelineModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); z-index: 1050; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; width: 100%; max-width: 820px; max-height: 88vh; display: flex; flex-direction: column; box-shadow: 0 24px 48px rgba(0,0,0,0.22); overflow: hidden; border: 1px solid #E2E8F0;">
        <!-- Header -->
        <div style="padding: 18px 24px; background: linear-gradient(135deg, #EEF2FF, #F8FAFC); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <h3 id="act_staff_name" style="font-size: 16.5px; font-weight: 800; color: #0F172A; margin: 0;">Laptop Activity</h3>
                        <span id="act_device_badge" style="font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px; background: #DCFCE7; color: #15803D;">ONLINE</span>
                    </div>
                    <div id="act_meta_sub" style="font-size: 12px; color: #64748B; margin-top: 2px;">Loading session...</div>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('activityTimelineModal').style.display='none'" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 8px; width: 32px; height: 32px; font-size: 18px; color: #64748B; cursor: pointer;">&times;</button>
        </div>

        <!-- Session Stats Strip -->
        <div style="padding: 12px 24px; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px;">
            <div>
                <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Laptop ON</div>
                <div id="act_laptop_on" class="font-mono" style="font-size: 13.5px; font-weight: 800; color: #1D4ED8;">--:--</div>
            </div>
            <div>
                <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Last Ping / OFF</div>
                <div id="act_laptop_off" class="font-mono" style="font-size: 13.5px; font-weight: 800; color: #334155;">--:--</div>
            </div>
            <div>
                <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Active Time</div>
                <div id="act_active_hrs" class="font-mono" style="font-size: 13.5px; font-weight: 800; color: #059669;">0 hrs</div>
            </div>
            <div>
                <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Idle Time</div>
                <div id="act_idle_hrs" class="font-mono" style="font-size: 13.5px; font-weight: 800; color: #D97706;">0 hrs</div>
            </div>
            <div>
                <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Source</div>
                <div id="act_source" style="font-size: 12.5px; font-weight: 700; color: #4F46E5;">--</div>
            </div>
        </div>

        <!-- Tabs & Filter -->
        <div style="padding: 12px 24px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
            <div style="display: flex; gap: 8px;">
                <button type="button" id="act_tab_summary" onclick="switchActivityTab('summary')" style="padding: 7px 14px; border-radius: 8px; border: 1px solid #4F46E5; background: #4F46E5; color: #FFF; font-size: 12px; font-weight: 700; cursor: pointer;">Apps &amp; Tabs Summary</button>
                <button type="button" id="act_tab_timeline" onclick="switchActivityTab('timeline')" style="padding: 7px 14px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFF; color: #475569; font-size: 12px; font-weight: 700; cursor: pointer;">Full ON-to-OFF Timeline</button>
            </div>
            <input type="text" id="act_search_input" oninput="renderActivityViews()" placeholder="Filter window / tab title..." style="padding: 7px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12px; min-width: 220px; outline: none;">
        </div>

        <!-- Scrollable Body -->
        <div id="act_body" style="padding: 16px 24px; overflow-y: auto; flex: 1;">
            <div style="text-align: center; padding: 30px; color: #64748B; font-size: 13px;">Loading laptop activity logs...</div>
        </div>
    </div>
</div>
@endif

<script>
    let currentActivityData = null;
    let currentActivityTab = 'summary';

    function openActivityTimelineModal(url) {
        const modal = document.getElementById('activityTimelineModal');
        const body = document.getElementById('act_body');
        if (!modal || !body) return;

        modal.style.display = 'flex';
        body.innerHTML = '<div style="text-align:center;padding:30px;color:#64748B;font-size:13px;">Loading laptop ON-to-OFF activity logs...</div>';
        document.getElementById('act_search_input').value = '';

        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(res => {
                if (!res.ok) throw new Error('Access denied or failed to load logs.');
                return res.json();
            })
            .then(data => {
                currentActivityData = data;
                document.getElementById('act_staff_name').textContent = data.staff_name + ' — Laptop Activity';
                document.getElementById('act_meta_sub').textContent = (data.department || 'Operations') + ' • ' + data.date + ' • ' + data.total_logs + ' activity pings';
                document.getElementById('act_laptop_on').textContent = data.laptop_on;
                document.getElementById('act_laptop_off').textContent = data.laptop_off;
                document.getElementById('act_active_hrs').textContent = data.active_hours;
                document.getElementById('act_idle_hrs').textContent = data.idle_hours;
                document.getElementById('act_source').textContent = data.last_source;

                const badge = document.getElementById('act_device_badge');
                badge.textContent = data.device_status;
                if (data.device_status === 'ONLINE') {
                    badge.style.background = '#DCFCE7'; badge.style.color = '#15803D';
                } else if (data.device_status === 'IDLE') {
                    badge.style.background = '#FEF3C7'; badge.style.color = '#B45309';
                } else {
                    badge.style.background = '#F1F5F9'; badge.style.color = '#475569';
                }

                switchActivityTab('summary');
            })
            .catch(err => {
                body.innerHTML = '';
                const p = document.createElement('div');
                p.style.cssText = 'text-align:center;padding:30px;color:#DC2626;font-weight:700;font-size:13px;';
                p.textContent = err.message;
                body.appendChild(p);
            });
    }

    function switchActivityTab(tab) {
        currentActivityTab = tab;
        const sumBtn = document.getElementById('act_tab_summary');
        const timeBtn = document.getElementById('act_tab_timeline');
        if (tab === 'summary') {
            sumBtn.style.background = '#4F46E5'; sumBtn.style.color = '#FFF'; sumBtn.style.borderColor = '#4F46E5';
            timeBtn.style.background = '#FFF'; timeBtn.style.color = '#475569'; timeBtn.style.borderColor = '#CBD5E1';
        } else {
            timeBtn.style.background = '#4F46E5'; timeBtn.style.color = '#FFF'; timeBtn.style.borderColor = '#4F46E5';
            sumBtn.style.background = '#FFF'; sumBtn.style.color = '#475569'; sumBtn.style.borderColor = '#CBD5E1';
        }
        renderActivityViews();
    }

    function renderActivityViews() {
        const body = document.getElementById('act_body');
        if (!currentActivityData || !body) return;

        const q = (document.getElementById('act_search_input').value || '').toLowerCase().trim();
        body.innerHTML = '';

        const table = document.createElement('table');
        table.style.cssText = 'width:100%;border-collapse:collapse;font-size:12.5px;';

        if (currentActivityTab === 'summary') {
            const rows = (currentActivityData.summary || []).filter(r => !q || r.window_title.toLowerCase().includes(q));
            if (rows.length === 0) {
                body.innerHTML = '<div style="text-align:center;padding:32px;color:#64748B;">No window/tab activity recorded for this session.</div>';
                return;
            }
            table.innerHTML = '<thead><tr style="border-bottom:1.5px solid #E2E8F0;text-align:left;color:#64748B;font-size:11px;text-transform:uppercase;"><th style="padding:8px;">Window / Browser Tab</th><th style="padding:8px;">Est. Time</th><th style="padding:8px;">Active / Idle</th><th style="padding:8px;">First → Last Seen</th></tr></thead>';
            const tbody = document.createElement('tbody');
            rows.forEach(r => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid #F1F5F9';

                const tdTitle = document.createElement('td');
                tdTitle.style.cssText = 'padding:9px 8px;font-weight:700;color:#0F172A;word-break:break-word;';
                tdTitle.textContent = r.window_title;

                const tdEst = document.createElement('td');
                tdEst.style.cssText = 'padding:9px 8px;font-family:monospace;font-weight:700;color:#4F46E5;white-space:nowrap;';
                tdEst.textContent = '~' + r.estimated_mins + ' min (' + r.total_pings + ' pings)';

                const tdCounts = document.createElement('td');
                tdCounts.style.cssText = 'padding:9px 8px;white-space:nowrap;';
                tdCounts.textContent = r.active_pings + ' active / ' + r.idle_pings + ' idle';

                const tdSeen = document.createElement('td');
                tdSeen.style.cssText = 'padding:9px 8px;font-family:monospace;color:#475569;white-space:nowrap;';
                tdSeen.textContent = r.first_seen + ' → ' + r.last_seen;

                tr.append(tdTitle, tdEst, tdCounts, tdSeen);
                tbody.appendChild(tr);
            });
            table.appendChild(tbody);
        } else {
            const logs = (currentActivityData.logs || []).filter(l => !q || l.window_title.toLowerCase().includes(q));
            if (logs.length === 0) {
                body.innerHTML = '<div style="text-align:center;padding:32px;color:#64748B;">No timeline logs found for this filter.</div>';
                return;
            }
            table.innerHTML = '<thead><tr style="border-bottom:1.5px solid #E2E8F0;text-align:left;color:#64748B;font-size:11px;text-transform:uppercase;"><th style="padding:8px;">Time</th><th style="padding:8px;">State</th><th style="padding:8px;">Window / Browser Tab</th><th style="padding:8px;">IP</th></tr></thead>';
            const tbody = document.createElement('tbody');
            logs.forEach(l => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid #F1F5F9';

                const tdTime = document.createElement('td');
                tdTime.style.cssText = 'padding:8px;font-family:monospace;color:#334155;white-space:nowrap;';
                tdTime.textContent = l.time;

                const tdState = document.createElement('td');
                tdState.style.cssText = 'padding:8px;white-space:nowrap;';
                const pill = document.createElement('span');
                pill.style.cssText = l.is_active
                    ? 'background:#DCFCE7;color:#15803D;padding:2px 8px;border-radius:9999px;font-size:10.5px;font-weight:800;'
                    : 'background:#FEF3C7;color:#B45309;padding:2px 8px;border-radius:9999px;font-size:10.5px;font-weight:800;';
                pill.textContent = l.is_active ? 'ACTIVE' : 'IDLE';
                tdState.appendChild(pill);

                const tdTitle = document.createElement('td');
                tdTitle.style.cssText = 'padding:8px;font-weight:600;color:#0F172A;word-break:break-word;';
                tdTitle.textContent = l.window_title;

                const tdIp = document.createElement('td');
                tdIp.style.cssText = 'padding:8px;font-family:monospace;color:#64748B;white-space:nowrap;';
                tdIp.textContent = l.ip_address;

                tr.append(tdTime, tdState, tdTitle, tdIp);
                tbody.appendChild(tr);
            });
            table.appendChild(tbody);
        }

        body.appendChild(table);
    }

    function openViewAttendanceModal(data) {
        document.getElementById('att_modal_staff_name').innerText = data.name || 'Staff Attendance';
        document.getElementById('att_modal_staff_email').innerText = data.email || '';
        document.getElementById('att_modal_dept').innerText = data.department || 'Operations';
        document.getElementById('att_modal_role').innerText = data.role || 'STAFF';
        document.getElementById('att_modal_date').innerText = data.date || '';
        document.getElementById('att_modal_punch_in').innerText = data.punch_in || '--:--';
        document.getElementById('att_modal_punch_out').innerText = data.punch_out || '--:--';
        document.getElementById('att_modal_active').innerText = data.active_hours || '0 hrs';
        document.getElementById('att_modal_idle').innerText = data.idle_hours || '0 hrs';
        document.getElementById('att_modal_total').innerText = data.total_hours || '0 hrs';

        const statusBadge = document.getElementById('att_modal_status_badge');
        statusBadge.innerText = data.status || 'PRESENT';
        if (data.status === 'PRESENT') {
            statusBadge.style.background = '#DCFCE7';
            statusBadge.style.color = '#15803D';
        } else if (data.status === 'HALF_DAY') {
            statusBadge.style.background = '#FEF3C7';
            statusBadge.style.color = '#B45309';
        } else {
            statusBadge.style.background = '#FEE2E2';
            statusBadge.style.color = '#DC2626';
        }

        const lockWrap = document.getElementById('att_modal_lock_status');
        if (data.is_locked) {
            lockWrap.innerHTML = '<span style="font-size: 11px; font-weight: 700; color: #DC2626; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-lock"></i> Locked</span>';
        } else {
            lockWrap.innerHTML = '<span style="font-size: 11px; font-weight: 700; color: #16A34A; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-lock-open"></i> Unlocked</span>';
        }

        const delForm = document.getElementById('att_modal_delete_form');
        if (delForm && data.delete_url) {
            delForm.action = data.delete_url;
        }

        document.getElementById('viewAttendanceModal').style.display = 'flex';
    }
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
