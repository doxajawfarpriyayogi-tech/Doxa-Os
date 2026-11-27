@extends('layouts.admin')

@section('title', 'Staff Operations & Project Hub — DoxaOS')

@section('content')
<style>
/* ========================================================
   STAFF DASHBOARD - LIGHT & DARK THEME ENGINE
   ======================================================== */
.staff-team-member-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 10px;
    background: rgba(248, 250, 252, 0.8);
    border-radius: 10px;
    border: 1px solid rgba(226, 232, 240, 0.6);
    transition: all 0.15s ease;
}

.staff-report-card {
    padding: 12px 14px;
    background: rgba(248, 250, 252, 0.85);
    border-radius: 10px;
    border: 1px solid rgba(226, 232, 240, 0.7);
}

.staff-reminder-card {
    padding: 12px 14px;
    background: rgba(248, 250, 252, 0.85);
    border-radius: 10px;
    border-left: 3px solid #6366F1;
    border: 1px solid rgba(226, 232, 240, 0.7);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.staff-status-banner {
    background: linear-gradient(135deg, rgba(248, 250, 252, 0.95), rgba(241, 245, 249, 0.95));
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 16px;
    padding: 18px 20px;
}

/* Dark Theme Engine */
html[data-theme="dark"] .staff-dashboard-wrapper .kpi-glass-card,
html[data-theme="dark"] .staff-dashboard-wrapper .glass-panel {
    background: rgba(18, 22, 31, 0.95) !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
}

html[data-theme="dark"] .staff-dashboard-wrapper .glass-panel-header {
    border-bottom: 1px solid #232938 !important;
}

html[data-theme="dark"] .staff-dashboard-wrapper .glass-panel-title,
html[data-theme="dark"] .staff-dashboard-wrapper .kpi-card-val {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .staff-team-member-card,
html[data-theme="dark"] .staff-report-card,
html[data-theme="dark"] .staff-reminder-card {
    background: #181D29 !important;
    border-color: #2D3448 !important;
}

html[data-theme="dark"] .staff-member-name,
html[data-theme="dark"] .staff-item-title {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .staff-member-designation,
html[data-theme="dark"] .staff-item-meta {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .staff-status-banner {
    background: linear-gradient(135deg, rgba(24, 29, 41, 0.98), rgba(18, 22, 31, 0.98)) !important;
    border-color: #2D3448 !important;
}

html[data-theme="dark"] .staff-status-title {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .staff-quick-tool-btn {
    background: #181D29 !important;
    border: 1px solid #2D3448 !important;
}
html[data-theme="dark"] .staff-quick-tool-btn:hover {
    background: #232938 !important;
}
</style>

<div class="staff-dashboard-wrapper">
    <!-- Top Hero Welcome & Team Identity Banner -->
    <div class="momentum-cosmic-card" style="margin-bottom: 24px; padding: 24px 28px; position: relative; overflow: hidden; border-radius: 16px; background: linear-gradient(135deg, #0F172A 0%, #0369A1 60%, #0284C7 100%); box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.4);">
        <div style="position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, rgba(0, 0, 0, 0) 70%); border-radius: 50%; pointer-events: none;"></div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; position: relative; z-index: 2;">
            <!-- Left Info -->
            <div style="display: flex; align-items: center; gap: 18px;">
                <div style="width: 58px; height: 58px; border-radius: 14px; background: linear-gradient(135deg, #0284C7 0%, #38BDF8 100%); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; color: #FFF; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.5); border: 2px solid rgba(255, 255, 255, 0.2);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                        <h2 style="margin: 0; font-size: 22px; font-weight: 800; color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif;">
                            Welcome back, {{ $user->name }}!
                        </h2>
                        <span style="background: rgba(56, 189, 248, 0.25); color: #BAE6FD; border: 1px solid rgba(186, 230, 253, 0.3); font-size: 11px; font-weight: 700; padding: 2px 10px; border-radius: 9999px; letter-spacing: 0.05em; text-transform: uppercase;">
                            💼 STAFF
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; font-size: 13px; color: #CBD5E1; flex-wrap: wrap;">
                        <span>
                            <strong style="color: #38BDF8;">Team:</strong> 
                            <span style="background: rgba(56, 189, 248, 0.15); color: #38BDF8; padding: 2px 8px; border-radius: 6px; font-weight: 700;">
                                <i class="fa-solid fa-users" style="font-size: 11px;"></i> {{ $primaryTeam->name ?? 'Operations' }} Team
                            </span>
                        </span>
                        <span style="color: #64748B;">•</span>
                        <span>
                            <strong style="color: #94A3B8;">Employee ID:</strong> 
                            <span class="mono" style="color: #FFF; font-weight: 600;">{{ $profile->employee_code ?? 'EMP-' . str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </span>
                        <span style="color: #64748B;">•</span>
                        <span>
                            <strong style="color: #94A3B8;">Role:</strong> 
                            <span style="color: #F8FAFC;">{{ $profile->designation ?? ucwords(str_replace('_', ' ', $user->role)) }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Team Head / Manager Badge -->
            @if($teamHead)
            <div style="background: rgba(255, 255, 255, 0.06); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.12); padding: 12px 18px; border-radius: 12px; display: flex; align-items: center; gap: 14px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.4); display: flex; align-items: center; justify-content: center; font-size: 16px; color: #38BDF8; font-weight: 700;">
                    {{ strtoupper(substr($teamHead->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.08em;">
                        Your Team Head (Manager)
                    </div>
                    <div style="font-size: 13.5px; font-weight: 700; color: #FFFFFF;">
                        {{ $teamHead->name }}
                    </div>
                    <div style="font-size: 11px; color: #38BDF8;">
                        <i class="fa-regular fa-envelope" style="font-size: 10px;"></i> {{ $teamHead->email }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- 4 Key Staff Metric Glass Cards -->
    <div class="kpi-grid-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- Card 1: Shift & Clock Attendance -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px;">
            <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-fingerprint"></i>
                    </div>
                    <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">SHIFT ATTENDANCE</span>
                </div>
                @if($todayAttendance && $todayAttendance->punch_in)
                    <span style="font-size: 10px; font-weight: 800; background: rgba(16, 185, 129, 0.15); color: #059669; padding: 2px 8px; border-radius: 9999px;">
                        ACTIVE
                    </span>
                @else
                    <span style="font-size: 10px; font-weight: 800; background: rgba(245, 158, 11, 0.15); color: #D97706; padding: 2px 8px; border-radius: 9999px;">
                        ONLINE
                    </span>
                @endif
            </div>
            <div class="kpi-card-val mono" style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">
                @if($todayAttendance && $todayAttendance->punch_in)
                    {{ \Carbon\Carbon::parse($todayAttendance->punch_in)->format('h:i A') }}
                @else
                    09:00 AM Shift
                @endif
            </div>
            <div class="kpi-card-meta" style="font-size: 11.5px; color: #64748B;">
                Shift Date: <strong style="color: #10B981;">{{ now()->format('l, d M Y') }}</strong>
            </div>
        </div>

        <!-- Card 2: Assigned Deliverables -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px;">
            <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(59, 130, 246, 0.12); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">ACTIVE TASKS</span>
                </div>
                <span class="mono" style="font-size: 12px; font-weight: 800; color: #2563EB;">
                    {{ $myTasks->count() }} Total
                </span>
            </div>
            <div class="kpi-card-val mono" style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">
                {{ $myTasks->whereIn('status', ['TODO', 'IN_PROGRESS'])->count() }} <span style="font-size: 13px; font-weight: 600; color: #64748B;">Pending</span>
            </div>
            <div class="kpi-card-meta" style="font-size: 11.5px; color: #64748B;">
                Completed: <strong style="color: #10B981;">{{ $myTasks->where('status', 'DONE')->count() }}</strong>
            </div>
        </div>

        <!-- Card 3: Department Work Hours -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px;">
            <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-business-time"></i>
                    </div>
                    <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">RECENT WORKLOGS</span>
                </div>
            </div>
            <div class="kpi-card-val mono" style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">
                {{ $myWorkLogs->count() }} <span style="font-size: 13px; font-weight: 600; color: #64748B;">Submissions</span>
            </div>
            <div class="kpi-card-meta" style="font-size: 11.5px; color: #64748B;">
                Verified by Team Lead
            </div>
        </div>

        <!-- Card 4: Daily Work Report Action -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(245, 158, 11, 0.12); color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <i class="fa-solid fa-file-pen"></i>
                        </div>
                        <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">DAILY WORKLOG</span>
                    </div>
                </div>
                <div style="font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;">
                    End of Day Signoff
                </div>
            </div>
            <a href="{{ route('admin.staff.worklog.create') }}" class="btn-dark-pill" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; font-size: 12px; font-weight: 700; background: linear-gradient(135deg, #0284C7, #38BDF8); color: #FFF; text-decoration: none; border-radius: 8px;">
                <i class="fa-solid fa-pen-to-square"></i> Submit Worklog
            </a>
        </div>
    </div>

    <!-- Main 2-Column Grid Layout -->
    <div class="dashboard-main-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
        <!-- LEFT COLUMN: Tasks & Worklogs -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Assigned Tasks Table -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); padding-bottom: 12px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 10px; font-size: 16px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-solid fa-list-check" style="color: #0284C7;"></i>
                        <span>My Assigned Sprint Tasks</span>
                    </div>
                    <span style="font-size: 11px; font-weight: 700; color: #0284C7;">
                        {{ $myTasks->count() }} Tasks
                    </span>
                </div>

                <div style="overflow-x: auto;">
                    <table class="glass-table" style="width: 100%; border-collapse: collapse;">
                        <thead class="chromatic-thead" style="background: rgba(248, 250, 252, 0.85); text-align: left;">
                            <tr>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">TASK &amp; PROJECT</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">PRIORITY</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">DUE DATE</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">STATUS</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myTasks as $task)
                            <tr style="border-bottom: 1px solid rgba(241, 245, 249, 0.9);">
                                <td style="padding: 14px;">
                                    <div style="font-weight: 700; font-size: 13px; color: var(--text-dark);">
                                        {{ $task->title }}
                                    </div>
                                    <div style="font-size: 11px; color: #64748B;">
                                        Project: <strong style="color: #0284C7;">{{ $task->project->name ?? $task->project->title ?? 'Internal' }}</strong>
                                    </div>
                                </td>
                                <td style="padding: 14px;">
                                    <span style="font-size: 10px; font-weight: 800; background: rgba(239, 68, 68, 0.12); color: #DC2626; padding: 2px 8px; border-radius: 9999px;">
                                        {{ $task->priority }}
                                    </span>
                                </td>
                                <td style="padding: 14px; font-size: 12px; color: #475569;">
                                    <span class="mono">{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'Ongoing' }}</span>
                                </td>
                                <td style="padding: 14px;">
                                    @if($task->status === 'DONE')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(16, 185, 129, 0.15); color: #059669; padding: 2px 8px; border-radius: 9999px;">DONE</span>
                                    @elseif($task->status === 'IN_PROGRESS')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(59, 130, 246, 0.15); color: #2563EB; padding: 2px 8px; border-radius: 9999px;">IN PROGRESS</span>
                                    @else
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(100, 116, 139, 0.15); color: #475569; padding: 2px 8px; border-radius: 9999px;">TODO</span>
                                    @endif
                                </td>
                                <td style="padding: 14px;">
                                    <a href="{{ route('admin.staff.worklog.create') }}" class="btn-dark-pill" style="padding: 4px 10px; font-size: 11px; text-decoration: none;">
                                        Log Work
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 24px; color: #64748B; font-size: 13px;">
                                    No tasks assigned yet. Contact your Team Head {{ $teamHead->name ?? '' }}.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Work Logs -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); padding-bottom: 12px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 10px; font-size: 16px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-solid fa-clock-rotate-left" style="color: #6366F1;"></i>
                        <span>Recent Submitted Work Reports</span>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @forelse($myWorkLogs as $wl)
                    <div class="staff-report-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span class="staff-item-title" style="font-weight: 700; font-size: 13px; color: var(--text-dark);">{{ !empty($wl->work_description) ? $wl->work_description : ($wl->task->title ?? 'Daily Operational Task Worklog') }}</span>
                            <span class="mono" style="font-weight: 800; color: #6366F1; font-size: 12px;">{{ $wl->hours_spent ? $wl->hours_spent . ' hrs' : '1 hr' }}</span>
                        </div>
                        <div style="font-size: 11px; color: #64748B;">
                            Logged on: {{ \Carbon\Carbon::parse($wl->created_at)->format('M d, Y h:i A') }}
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; color: #64748B; font-size: 12px; padding: 18px;">
                        No previous work logs submitted yet.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Reminders & Task Deadlines -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); padding-bottom: 12px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 10px; font-size: 16px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-solid fa-bell" style="color: #F59E0B;"></i>
                        <span>Upcoming Reminders &amp; Deadlines</span>
                    </div>
                    <a href="{{ route('admin.reminders.index') }}" style="font-size: 11.5px; font-weight: 700; color: #6366F1; text-decoration: none;">
                        View All <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                    </a>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @forelse($myReminders as $rem)
                    <div class="staff-reminder-card">
                        <div>
                            <div class="staff-item-title" style="font-weight: 700; font-size: 13px; color: var(--text-dark);">{{ $rem->title }}</div>
                            <div style="font-size: 11px; color: #64748B; margin-top: 2px;">
                                <i class="fa-regular fa-clock"></i> {{ $rem->remind_at ? \Carbon\Carbon::parse($rem->remind_at)->format('M d, Y h:i A') : 'No due date' }}
                            </div>
                        </div>
                        <span style="font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 9999px; {{ $rem->status === 'completed' ? 'background: rgba(16, 185, 129, 0.15); color: #059669;' : 'background: rgba(99, 102, 241, 0.12); color: #6366F1;' }}">
                            {{ strtoupper($rem->status) }}
                        </span>
                    </div>
                    @empty
                    <div style="text-align: center; color: #64748B; font-size: 12px; padding: 18px;">
                        No pending reminders scheduled.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Operational Shift Status & Quick Action Card -->
            <div class="glass-panel staff-status-banner">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="staff-status-title" style="font-size: 13.5px; font-weight: 800; color: var(--text-dark);">Operational Shift Status: Normal</div>
                            <div style="font-size: 11px; color: #64748B;">All internal deliverables &amp; workflows active</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.staff.worklog.create') }}" class="btn-dark-pill" style="padding: 7px 14px; font-size: 11.5px; text-decoration: none; background: #0284C7; color: #FFF; border-radius: 8px;">
                        <i class="fa-solid fa-plus"></i> New Worklog
                    </a>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Team Peers & Tooling -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Team Colleagues Widget -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-title" style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: var(--text-dark); margin-bottom: 14px;">
                    <i class="fa-solid fa-users" style="color: #0284C7;"></i>
                    <span>{{ $primaryTeam->name ?? 'Department' }} Team</span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @forelse($teamMembers as $member)
                    <div class="staff-team-member-card">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(2, 132, 199, 0.15); color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="staff-member-name" style="font-size: 12.5px; font-weight: 700; color: var(--text-dark);">
                                    {{ $member->name }}
                                </div>
                                <div class="staff-member-designation" style="font-size: 10.5px; color: #64748B;">
                                    {{ $member->staffProfile->designation ?? ucwords(str_replace('_', ' ', $member->role)) }}
                                </div>
                            </div>
                        </div>
                        <span style="font-size: 9.5px; font-weight: 800; padding: 2px 6px; border-radius: 9999px; background: rgba(16, 185, 129, 0.12); color: #059669;">
                            {{ strtoupper($member->role) }}
                        </span>
                    </div>
                    @empty
                    <div style="text-align: center; color: #64748B; font-size: 12px; padding: 12px;">
                        No other team members assigned.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-title" style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: var(--text-dark); margin-bottom: 14px;">
                    <i class="fa-solid fa-bolt" style="color: #F59E0B;"></i>
                    <span>Quick Tools</span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('admin.staff.worklog.create') }}" class="staff-quick-tool-btn" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(2, 132, 199, 0.08); border: 1px solid rgba(2, 132, 199, 0.2); border-radius: 10px; color: #0284C7; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-clock"></i> Submit Daily Worklog
                    </a>

                    <a href="{{ route('admin.reminders.index') }}" class="staff-quick-tool-btn" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 10px; color: #059669; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-bell"></i> Set Reminder
                    </a>

                    <a href="{{ route('admin.bugs.create') }}" class="staff-quick-tool-btn" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(236, 72, 153, 0.08); border: 1px solid rgba(236, 72, 153, 0.2); border-radius: 10px; color: #DB2777; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-bug"></i> Log Defect / Bug
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
