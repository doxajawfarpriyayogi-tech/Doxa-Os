@extends('layouts.admin')

@section('title', 'Monthly Staff Attendance Matrix Report')

@section('content')
<div class="animate-fade-in">
    <!-- Page Header -->
    <div class="form-page-header" style="margin-bottom: 20px;">
        <div class="form-header-left">
            <div class="page-title-icon" style="background: #ECFDF5; color: #10B981; border-color: #A7F3D0;">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <div class="form-title-wrap">
                <h1 class="form-main-title">Staff Monthly Attendance Matrix &amp; Heatmap</h1>
                <p style="font-size: 12.5px; color: #64748B; margin: 2px 0 0 0;">
                    Complete calendar day-by-day attendance tracking, active hours and monthly attendance percentage.
                </p>
            </div>
        </div>

        <div class="form-header-actions" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <button type="button" class="btn" onclick="openMarkAttendanceModal()" style="height: 38px; display: inline-flex; align-items: center; gap: 7px; font-weight: 700; background: linear-gradient(135deg, #0284C7, #0EA5E9); border: none; padding: 0 16px; border-radius: 8px; color: #fff; box-shadow: 0 2px 8px rgba(14, 165, 233, 0.3); cursor: pointer;">
                <i class="fa-solid fa-user-check"></i> Mark Attendance
            </button>

            <a href="{{ route('admin.staff.attendance') }}" class="btn btn-secondary" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; border-radius: 8px;">
                <i class="fa-solid fa-clock"></i> Today's Live Clock
            </a>

            <!-- Month Filter -->
            <form method="GET" action="{{ route('admin.staff.attendance.report') }}" style="display: flex; gap: 6px; align-items: center;">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="department" value="{{ $department }}">
                <input type="hidden" name="team_id" value="{{ $teamId }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <select name="month" class="form-select-custom font-mono" onchange="this.form.submit()" style="height: 38px; padding: 4px 32px 4px 12px; font-weight: 700; color: #0F172A;">
                    @foreach($monthOptions as $mVal => $mLabel)
                        <option value="{{ $mVal }}" {{ $selectedMonth === $mVal ? 'selected' : '' }}>
                            {{ $mLabel }}
                        </option>
                    @endforeach
                </select>
            </form>

            <button type="button" class="btn btn-dark" onclick="window.print()" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; background: #0F172A; border: none; padding: 0 14px; border-radius: 8px; color: #fff;">
                <i class="fa-solid fa-print"></i> Print Matrix
            </button>
        </div>
    </div>

    <!-- 4 KPI Metrics Grid -->
    <div class="crm-kpi-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 22px;">
        <a href="{{ route('admin.staff.attendance.report', array_merge(request()->except(['status', 'page']), ['status' => $status === 'PRESENT' ? null : 'PRESENT'])) }}" class="crm-kpi-card" style="text-decoration: none; cursor: pointer; transition: all 0.2s ease; border: 1.5px solid {{ $status === 'PRESENT' ? '#10B981' : 'transparent' }}; background: {{ $status === 'PRESENT' ? '#F0FDF4' : '#FFFFFF' }};" title="Click to filter Present Staff">
            <div class="kpi-avatar-box kpi-avatar-green">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div class="kpi-info-box">
                <div class="kpi-info-label">Average Attendance Rate</div>
                <div class="kpi-info-value font-mono" style="color: #10B981;">{{ $overallRate }}%</div>
                <div class="kpi-info-sub">Across all teams for {{ $carbonMonth->format('F Y') }}</div>
            </div>
        </a>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-blue">
                <i class="fa-solid fa-stopwatch"></i>
            </div>
            <div class="kpi-info-box">
                <div class="kpi-info-label">Total Productive Active Hours</div>
                <div class="kpi-info-value font-mono" style="color: #2563EB;">{{ number_format($totalActiveCompanyHrs, 1) }} hrs</div>
                <div class="kpi-info-sub">Verified workstation keyboard/mouse time</div>
            </div>
        </div>

        <a href="{{ route('admin.staff.attendance.report', ['month' => $selectedMonth]) }}" class="crm-kpi-card" style="text-decoration: none; cursor: pointer; transition: all 0.2s ease; border: 1.5px solid {{ empty($status) && empty($department) && empty($teamId) && empty($search) ? '#9333EA' : 'transparent' }}; background: {{ empty($status) && empty($department) && empty($teamId) && empty($search) ? '#FAF5FF' : '#FFFFFF' }};" title="Click to view all staff (reset filters)">
            <div class="kpi-avatar-box" style="background: #F3E8FF; color: #9333EA;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="kpi-info-box">
                <div class="kpi-info-label">Active Staff Covered</div>
                <div class="kpi-info-value font-mono" style="color: #9333EA;">{{ $staffList->count() }} Staff</div>
                <div class="kpi-info-sub">Full-time and intern rosters</div>
            </div>
        </a>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-orange">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div class="kpi-info-box">
                <div class="kpi-info-label">Total Days in Month</div>
                <div class="kpi-info-value font-mono" style="color: #F59E0B;">{{ $daysInMonth }} Days</div>
                <div class="kpi-info-sub">{{ $carbonMonth->format('F Y') }} Calendar</div>
            </div>
        </div>
    </div>

    <!-- Table Search, Filter & Legend Toolbar (Matching Staff Directory Design) -->
    <form method="GET" action="{{ route('admin.staff.attendance.report') }}" id="reportFilterForm" class="doxa-table-toolbar">
        <input type="hidden" name="month" value="{{ $selectedMonth }}">

        <div class="table-toolbar-left">
            <!-- Live Search -->
            <div class="table-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="staffLiveSearch" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search by name, email, emp code..." autocomplete="off">
            </div>

            <!-- Status Filter Dropdown -->
            <select name="status" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="PRESENT" {{ $status === 'PRESENT' ? 'selected' : '' }}>🟢 Present (Attended)</option>
                <option value="HALF_DAY" {{ $status === 'HALF_DAY' ? 'selected' : '' }}>🟡 Half Day</option>
                <option value="ON_LEAVE" {{ $status === 'ON_LEAVE' ? 'selected' : '' }}>🔵 On Leave</option>
                <option value="ABSENT" {{ $status === 'ABSENT' ? 'selected' : '' }}>🔴 Absent</option>
            </select>

            <!-- Department Filter -->
            <select name="department" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ (isset($department) && $department === $dept) ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>

            <!-- Team Filter -->
            <select name="team_id" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Teams</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ $teamId == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if($search || $department || $teamId || $status)
                <a href="{{ route('admin.staff.attendance.report', ['month' => $selectedMonth]) }}" class="btn-table-reset">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </div>

        <!-- Legend & Quick Filter Toolbar Right -->
        <div class="table-toolbar-right" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
            <div style="display: flex; gap: 6px; align-items: center; font-size: 11.5px; color: #475569; background: #F8FAFC; padding: 4px 8px; border-radius: 9px; border: 1px solid #E2E8F0;">
                <a href="{{ route('admin.staff.attendance.report', array_merge(request()->except(['status', 'page']), ['status' => $status === 'PRESENT' ? null : 'PRESENT'])) }}" title="Filter Present Staff" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 4px; padding: 3px 6px; border-radius: 6px; background: {{ $status === 'PRESENT' ? '#DCFCE7' : 'transparent' }}; border: 1px solid {{ $status === 'PRESENT' ? '#10B981' : 'transparent' }}; cursor: pointer;">
                    <span style="display: inline-block; width: 14px; height: 14px; background: #10B981; border-radius: 3px; color: #fff; font-size: 9px; text-align: center; line-height: 14px; font-weight: 800;">P</span> Present
                </a>
                <a href="{{ route('admin.staff.attendance.report', array_merge(request()->except(['status', 'page']), ['status' => $status === 'HALF_DAY' ? null : 'HALF_DAY'])) }}" title="Filter Half Day Staff" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 4px; padding: 3px 6px; border-radius: 6px; background: {{ $status === 'HALF_DAY' ? '#FEF3C7' : 'transparent' }}; border: 1px solid {{ $status === 'HALF_DAY' ? '#F59E0B' : 'transparent' }}; cursor: pointer;">
                    <span style="display: inline-block; width: 14px; height: 14px; background: #F59E0B; border-radius: 3px; color: #fff; font-size: 9px; text-align: center; line-height: 14px; font-weight: 800;">H</span> Half Day
                </a>
                <a href="{{ route('admin.staff.attendance.report', array_merge(request()->except(['status', 'page']), ['status' => $status === 'ON_LEAVE' ? null : 'ON_LEAVE'])) }}" title="Filter On Leave Staff" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 4px; padding: 3px 6px; border-radius: 6px; background: {{ $status === 'ON_LEAVE' ? '#DBEAFE' : 'transparent' }}; border: 1px solid {{ $status === 'ON_LEAVE' ? '#3B82F6' : 'transparent' }}; cursor: pointer;">
                    <span style="display: inline-block; width: 14px; height: 14px; background: #3B82F6; border-radius: 3px; color: #fff; font-size: 9px; text-align: center; line-height: 14px; font-weight: 800;">L</span> Leave
                </a>
                <a href="{{ route('admin.staff.attendance.report', array_merge(request()->except(['status', 'page']), ['status' => $status === 'ABSENT' ? null : 'ABSENT'])) }}" title="Filter Absent Staff" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 4px; padding: 3px 6px; border-radius: 6px; background: {{ $status === 'ABSENT' ? '#FEE2E2' : 'transparent' }}; border: 1px solid {{ $status === 'ABSENT' ? '#EF4444' : 'transparent' }}; cursor: pointer;">
                    <span style="display: inline-block; width: 14px; height: 14px; background: #EF4444; border-radius: 3px; color: #fff; font-size: 9px; text-align: center; line-height: 14px; font-weight: 800;">A</span> Absent
                </a>
                <span style="display: flex; align-items: center; gap: 4px; padding: 3px 4px; color: #94A3B8;">
                    <span style="display: inline-block; width: 14px; height: 14px; background: #CBD5E1; border-radius: 3px; color: #475569; font-size: 9px; text-align: center; line-height: 14px; font-weight: 800;">-</span> Off
                </span>
            </div>

            <a href="{{ route('admin.staff.attendance.report', ['month' => $selectedMonth]) }}" title="View All Staff" style="text-decoration: none; background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(79, 70, 229, 0.1); cursor: pointer;">
                <i class="fa-solid fa-users" style="font-size: 11px;"></i>
                <span>{{ $staffList->count() }} Staff</span>
            </a>
        </div>
    </form>

    <!-- Attendance Heatmap Matrix Table -->
    <div class="doxa-table-container">
        <div style="padding: 14px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
            <h3 style="font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-table-cells" style="color: #10B981;"></i>
                <span>Daily Attendance Grid (1 to {{ $daysInMonth }} {{ $carbonMonth->format('M Y') }})</span>
            </h3>
        </div>

        <div class="table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
            <table class="doxa-table" style="width: 100%; white-space: nowrap; font-size: 12px;">
                <thead>
                    <tr>
                        <th style="min-width: 200px; position: sticky; left: 0; background: #F8FAFC; z-index: 2;">STAFF MEMBER</th>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $dayCarbon = $carbonMonth->copy()->day($d);
                                $isWeekend = $dayCarbon->isWeekend();
                            @endphp
                            <th style="text-align: center; padding: 6px 3px; min-width: 24px; font-size: 10.5px; background: {{ $isWeekend ? '#F1F5F9' : '#F8FAFC' }}; color: {{ $isWeekend ? '#94A3B8' : '#0F172A' }};">
                                <div>{{ $d }}</div>
                                <div style="font-size: 8.5px; font-weight: 600; text-transform: uppercase;">{{ substr($dayCarbon->format('D'), 0, 2) }}</div>
                            </th>
                        @endfor
                        <th style="text-align: center; min-width: 45px; background: #ECFDF5; color: #059669;">P</th>
                        <th style="text-align: center; min-width: 45px; background: #FEF3C7; color: #D97706;">H</th>
                        <th style="text-align: center; min-width: 45px; background: #FEF2F2; color: #DC2626;">A</th>
                        <th style="text-align: right; min-width: 70px;">ACTIVE (HRS)</th>
                        <th style="text-align: right; min-width: 65px; font-weight: 800;">RATE %</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staffList as $staff)
                    @php
                        $stats = $userStats[$staff->id] ?? ['present' => 0, 'half' => 0, 'leave' => 0, 'absent' => 0, 'active_hours' => 0, 'rate' => 0];
                        $profile = $staff->staffProfile;
                        $initials = strtoupper(substr($staff->name, 0, 2));
                        $userDays = $matrix[$staff->id] ?? [];
                    @endphp
                    <tr>
                        <td style="position: sticky; left: 0; background: #FFFFFF; z-index: 1; box-shadow: 2px 0 5px rgba(0,0,0,0.03);">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 28px; height: 28px; border-radius: 6px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #0F172A; font-size: 12px;">{{ $staff->name }}</div>
                                    <div style="font-size: 10.5px; color: #64748B;">
                                        {{ $profile->employee_code ?? 'EMP-' . $staff->id }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $dayCarbon = $carbonMonth->copy()->day($d);
                                $isWeekend = $dayCarbon->isWeekend();
                                $dayInfo = $userDays[$d] ?? null;
                                $dayStatus = $dayInfo ? $dayInfo['status'] : ($isWeekend ? 'WEEKEND' : 'OFF');
                            @endphp
                            <td style="text-align: center; padding: 4px 2px;">
                                @if($dayStatus === 'PRESENT')
                                    <span title="Present ({{ $dayInfo['active_hrs'] }} hrs active)" style="display: inline-block; width: 18px; height: 18px; border-radius: 4px; background: #10B981; color: #FFFFFF; font-size: 9.5px; font-weight: 800; line-height: 18px; cursor: default;">P</span>
                                @elseif($dayStatus === 'HALF_DAY')
                                    <span title="Half Day ({{ $dayInfo['active_hrs'] }} hrs active)" style="display: inline-block; width: 18px; height: 18px; border-radius: 4px; background: #F59E0B; color: #FFFFFF; font-size: 9.5px; font-weight: 800; line-height: 18px; cursor: default;">H</span>
                                @elseif($dayStatus === 'ON_LEAVE')
                                    <span title="Approved Leave" style="display: inline-block; width: 18px; height: 18px; border-radius: 4px; background: #3B82F6; color: #FFFFFF; font-size: 9.5px; font-weight: 800; line-height: 18px; cursor: default;">L</span>
                                @elseif($dayStatus === 'ABSENT')
                                    <span title="Absent / Not Checked In" style="display: inline-block; width: 18px; height: 18px; border-radius: 4px; background: #EF4444; color: #FFFFFF; font-size: 9.5px; font-weight: 800; line-height: 18px; cursor: default;">A</span>
                                @elseif($isWeekend)
                                    <span title="Weekend Off" style="display: inline-block; width: 18px; height: 18px; border-radius: 4px; background: #F1F5F9; color: #94A3B8; font-size: 9px; line-height: 18px;">-</span>
                                @else
                                    <span title="No Record" style="display: inline-block; width: 18px; height: 18px; border-radius: 4px; background: #F8FAFC; color: #CBD5E1; font-size: 9px; line-height: 18px;">&middot;</span>
                                @endif
                            </td>
                        @endfor

                        <td style="text-align: center; font-family: monospace; font-weight: 700; color: #059669; background: #F0FDF4;">
                            {{ $stats['present'] }}
                        </td>
                        <td style="text-align: center; font-family: monospace; font-weight: 700; color: #D97706; background: #FFFBEB;">
                            {{ $stats['half'] }}
                        </td>
                        <td style="text-align: center; font-family: monospace; font-weight: 700; color: #DC2626; background: #FEF2F2;">
                            {{ $stats['absent'] }}
                        </td>

                        <td style="text-align: right; font-family: monospace; color: #334155;">
                            {{ number_format($stats['active_hours'], 1) }}
                        </td>

                        <td style="text-align: right; font-family: monospace; font-weight: 800; color: {{ $stats['rate'] >= 80 ? '#059669' : ($stats['rate'] >= 60 ? '#D97706' : '#DC2626') }};">
                            {{ $stats['rate'] }}%
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $daysInMonth + 6 }}" style="text-align: center; padding: 40px; color: #64748B;">
                            No staff members found matching the filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Mark Attendance Modal -->
<div id="markAttendanceModal" class="doxa-modal-overlay" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); overflow: hidden;">
        <!-- Modal Header -->
        <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #F8FAFC, #FFFFFF);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #E0F2FE; color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Mark Staff Attendance</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Record Present, Absent, Half Day or Leave status</p>
                </div>
            </div>
            <button type="button" onclick="closeMarkAttendanceModal()" style="border: none; background: transparent; font-size: 18px; color: #94A3B8; cursor: pointer; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form method="POST" action="{{ route('admin.staff.attendance.mark') }}" style="padding: 22px 24px;">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Attendance Date <span style="color: #EF4444;">*</span></label>
                <input type="date" name="date" class="form-control-custom" value="{{ date('Y-m-d') }}" required style="width: 100%; height: 40px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">Select Staff Member <span style="color: #EF4444;">*</span></label>
                <select name="user_id" class="form-select-custom" required style="width: 100%; height: 40px; font-weight: 600;">
                    <option value="all">🌟 All Active Staff (Bulk Mark)</option>
                    <optgroup label="Individual Staff Members">
                        @foreach($staffList as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->name }} ({{ $u->staffProfile->employee_code ?? 'EMP-'.$u->id }}) - {{ $u->staffProfile->department ?? 'General' }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 8px;">Attendance Status <span style="color: #EF4444;">*</span></label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer;">
                        <input type="radio" name="status" value="PRESENT" checked style="accent-color: #10B981;">
                        <div>
                            <div style="font-weight: 700; color: #10B981; font-size: 13px;">🟢 Present (P)</div>
                            <div style="font-size: 11px; color: #64748B;">Full Day (8 hrs active)</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer;">
                        <input type="radio" name="status" value="ABSENT" style="accent-color: #EF4444;">
                        <div>
                            <div style="font-weight: 700; color: #EF4444; font-size: 13px;">🔴 Absent (A)</div>
                            <div style="font-size: 11px; color: #64748B;">Loss of Pay deduction</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer;">
                        <input type="radio" name="status" value="HALF_DAY" style="accent-color: #F59E0B;">
                        <div>
                            <div style="font-weight: 700; color: #F59E0B; font-size: 13px;">🟡 Half Day (H)</div>
                            <div style="font-size: 11px; color: #64748B;">0.5 Day (4 hrs active)</div>
                        </div>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; cursor: pointer;">
                        <input type="radio" name="status" value="ON_LEAVE" style="accent-color: #3B82F6;">
                        <div>
                            <div style="font-weight: 700; color: #3B82F6; font-size: 13px;">🔵 On Leave (L)</div>
                            <div style="font-size: 11px; color: #64748B;">Approved Leave</div>
                        </div>
                    </label>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 18px;">
                <button type="button" onclick="closeMarkAttendanceModal()" class="btn btn-secondary" style="height: 38px; border-radius: 8px; padding: 0 16px; font-weight: 600;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="height: 38px; border-radius: 8px; padding: 0 20px; font-weight: 700; background: linear-gradient(135deg, #0284C7, #0EA5E9); border: none; color: #fff; box-shadow: 0 2px 8px rgba(14, 165, 233, 0.3);">
                    <i class="fa-solid fa-check"></i> Save Attendance
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openMarkAttendanceModal() {
        document.getElementById('markAttendanceModal').style.display = 'flex';
    }

    function closeMarkAttendanceModal() {
        document.getElementById('markAttendanceModal').style.display = 'none';
    }

    // Instant client-side search across table rows
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('staffLiveSearch');
        if (!searchInput) return;

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.doxa-table tbody tr');

            rows.forEach(function(row) {
                // If it's the empty placeholder row, skip
                if (row.cells.length <= 1) return;
                const staffNameEl = row.querySelector('div[style*="font-weight: 700"]');
                const empCodeEl = row.querySelector('div[style*="font-size: 10.5px"]');
                const text = ((staffNameEl ? staffNameEl.textContent : '') + ' ' + (empCodeEl ? empCodeEl.textContent : '')).toLowerCase();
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
