@extends('layouts.admin')

@section('title', 'Intern Workspace & Learning Hub — DoxaOS')

@section('content')
<div class="intern-dashboard-wrapper">
    <!-- Top Hero Welcome & Team Identity Banner -->
    <div class="momentum-cosmic-card" style="margin-bottom: 24px; padding: 24px 28px; position: relative; overflow: hidden; border-radius: 16px; background: linear-gradient(135deg, #0F172A 0%, #1E1B4B 60%, #312E81 100%); box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.4);">
        <div style="position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(0, 0, 0, 0) 70%); border-radius: 50%; pointer-events: none;"></div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; position: relative; z-index: 2;">
            <!-- Left Info -->
            <div style="display: flex; align-items: center; gap: 18px;">
                <div style="width: 58px; height: 58px; border-radius: 14px; background: linear-gradient(135deg, #6366F1 0%, #A855F7 100%); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; color: #FFF; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.5); border: 2px solid rgba(255, 255, 255, 0.2);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                        <h2 style="margin: 0; font-size: 22px; font-weight: 800; color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif;">
                            Welcome back, {{ $user->name }}!
                        </h2>
                        <span style="background: rgba(99, 102, 241, 0.25); color: #A5B4FC; border: 1px solid rgba(165, 180, 252, 0.3); font-size: 11px; font-weight: 700; padding: 2px 10px; border-radius: 9999px; letter-spacing: 0.05em; text-transform: uppercase;">
                            🎓 INTERN
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; font-size: 13px; color: #CBD5E1; flex-wrap: wrap;">
                        <span>
                            <strong style="color: #38BDF8;">Team:</strong> 
                            <span style="background: rgba(56, 189, 248, 0.15); color: #38BDF8; padding: 2px 8px; border-radius: 6px; font-weight: 700;">
                                <i class="fa-solid fa-users" style="font-size: 11px;"></i> {{ $primaryTeam->name ?? 'General' }} Team
                            </span>
                        </span>
                        <span style="color: #64748B;">•</span>
                        <span>
                            <strong style="color: #94A3B8;">Code:</strong> 
                            <span class="mono" style="color: #FFF; font-weight: 600;">{{ $profile->employee_code ?? 'EMP-INT-' . str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </span>
                        <span style="color: #64748B;">•</span>
                        <span>
                            <strong style="color: #94A3B8;">Track:</strong> 
                            <span style="color: #F8FAFC;">{{ $profile->department ?? ($primaryTeam->name ?? 'Internship') }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Team Head / Mentor Badge -->
            @if($teamHead)
            <div style="background: rgba(255, 255, 255, 0.06); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.12); padding: 12px 18px; border-radius: 12px; display: flex; align-items: center; gap: 14px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.4); display: flex; align-items: center; justify-content: center; font-size: 16px; color: #38BDF8; font-weight: 700;">
                    {{ strtoupper(substr($teamHead->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.08em;">
                        Reporting Team Head &amp; Mentor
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

    <!-- 4 Key Intern Metric Glass Cards -->
    <div class="kpi-grid-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- Card 1: Attendance Today -->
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
                        <i class="fa-solid fa-circle-check"></i> PUNCHED IN
                    </span>
                @else
                    <span style="font-size: 10px; font-weight: 800; background: rgba(245, 158, 11, 0.15); color: #D97706; padding: 2px 8px; border-radius: 9999px;">
                        READY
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
                Today: <strong style="color: #10B981;">{{ now()->format('l, d M Y') }}</strong>
            </div>
        </div>

        <!-- Card 2: Training Progress -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px;">
            <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">TRAINING MODULES</span>
                </div>
                <span class="mono" style="font-size: 12px; font-weight: 800; color: #6366F1;">
                    {{ $avgProgress }}% Avg
                </span>
            </div>
            <div class="kpi-card-val mono" style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">
                {{ $completedModules }} / {{ $totalModules }} <span style="font-size: 13px; font-weight: 600; color: #64748B;">Completed</span>
            </div>
            <!-- Progress Bar -->
            <div style="width: 100%; height: 6px; background: #E2E8F0; border-radius: 9999px; overflow: hidden; margin-top: 8px;">
                <div style="width: {{ $avgProgress }}%; height: 100%; background: linear-gradient(90deg, #6366F1, #38BDF8); border-radius: 9999px; transition: width 0.5s ease;"></div>
            </div>
        </div>

        <!-- Card 3: Assigned Deliverables -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px;">
            <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(236, 72, 153, 0.12); color: #EC4899; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">SPRINT DELIVERABLES</span>
                </div>
                <span style="font-size: 10px; font-weight: 800; background: rgba(236, 72, 153, 0.12); color: #EC4899; padding: 2px 8px; border-radius: 9999px;">
                    {{ $myTasks->count() }} Total
                </span>
            </div>
            <div class="kpi-card-val mono" style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">
                {{ $pendingTasks }} <span style="font-size: 13px; font-weight: 600; color: #64748B;">Pending Tasks</span>
            </div>
            <div class="kpi-card-meta" style="font-size: 11.5px; color: #64748B;">
                In Progress: <strong style="color: #3B82F6;">{{ $myTasks->where('status', 'IN_PROGRESS')->count() }}</strong> | Review: <strong style="color: #F59E0B;">{{ $myTasks->where('status', 'REVIEW')->count() }}</strong>
            </div>
        </div>

        <!-- Card 4: Daily Work Report Status -->
        <div class="kpi-glass-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 14px; padding: 18px 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="kpi-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="kpi-icon-squircle" style="width: 34px; height: 34px; border-radius: 8px; background: rgba(59, 130, 246, 0.12); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>
                        <span class="kpi-card-title" style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">DAILY WORK REPORT</span>
                    </div>
                </div>
                <div style="font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;">
                    Mandatory EOD Report
                </div>
                <div style="font-size: 11.5px; color: #64748B; margin-bottom: 12px;">
                    Record your tasks &amp; code links before evening checkout.
                </div>
            </div>
            <a href="{{ route('admin.staff.worklog.create') }}" class="btn-dark-pill" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; font-size: 12px; font-weight: 700; background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF; text-decoration: none; border-radius: 8px;">
                <i class="fa-solid fa-pen-to-square"></i> Submit Today's Worklog
            </a>
        </div>
    </div>

    <!-- Main 2-Column Grid Layout -->
    <div class="dashboard-main-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
        <!-- LEFT COLUMN (70%): Trainings & Tasks -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Section 1: Active Intern Learning & Upskilling Modules -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); padding-bottom: 12px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 10px; font-size: 16px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-solid fa-book-open-reader" style="color: #6366F1;"></i>
                        <span>My Assigned Training &amp; Upskilling Modules</span>
                    </div>
                    <span style="font-size: 11px; color: #64748B; font-weight: 600;">
                        {{ $primaryTeam->name ?? 'Department' }} Curriculum
                    </span>
                </div>

                <div style="overflow-x: auto;">
                    <table class="glass-table" style="width: 100%; border-collapse: collapse;">
                        <thead class="chromatic-thead" style="background: rgba(248, 250, 252, 0.85); text-align: left;">
                            <tr>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">TRAINING TOPIC</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">TRAINER / LEAD</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">PROGRESS</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">STATUS</th>
                                <th style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase;">FEEDBACK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myTrainings as $t)
                            <tr style="border-bottom: 1px solid rgba(241, 245, 249, 0.9);">
                                <td style="padding: 14px;">
                                    <div style="font-weight: 700; font-size: 13px; color: var(--text-dark);">
                                        {{ $t->topic }}
                                    </div>
                                    <div style="font-size: 11px; color: #64748B;">
                                        Date: {{ \Carbon\Carbon::parse($t->training_date)->format('M d, Y') }}
                                    </div>
                                </td>
                                <td style="padding: 14px; font-size: 12px; color: var(--text-body);">
                                    <span style="font-weight: 600; color: #4338CA;">
                                        {{ $t->trainer_name ?? ($teamHead->name ?? 'Team Lead') }}
                                    </span>
                                </td>
                                <td style="padding: 14px; width: 140px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">
                                        <span>{{ $t->progress_percent }}%</span>
                                    </div>
                                    <div style="width: 100%; height: 5px; background: #E2E8F0; border-radius: 9999px; overflow: hidden;">
                                        <div style="width: {{ $t->progress_percent }}%; height: 100%; background: {{ $t->progress_percent == 100 ? '#10B981' : '#6366F1' }}; border-radius: 9999px;"></div>
                                    </div>
                                </td>
                                <td style="padding: 14px;">
                                    @if($t->status === 'Completed' || $t->progress_percent == 100)
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(16, 185, 129, 0.15); color: #059669; padding: 3px 8px; border-radius: 9999px;">
                                            COMPLETED
                                        </span>
                                    @elseif($t->status === 'In Progress')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(59, 130, 246, 0.15); color: #2563EB; padding: 3px 8px; border-radius: 9999px;">
                                            IN PROGRESS
                                        </span>
                                    @else
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(100, 116, 139, 0.15); color: #475569; padding: 3px 8px; border-radius: 9999px;">
                                            SCHEDULED
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px; font-size: 11.5px; color: #475569; max-width: 220px;">
                                    {{ $t->feedback ?? 'No feedback recorded yet.' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 24px; color: #64748B; font-size: 13px;">
                                    No training modules assigned yet. Please contact your Team Head {{ $teamHead->name ?? '' }}.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section 2: My Assigned Sprint Tasks & Deliverables -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); padding-bottom: 12px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 10px; font-size: 16px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-solid fa-list-check" style="color: #EC4899;"></i>
                        <span>My Assigned Sprint Deliverables</span>
                    </div>
                    <span style="font-size: 11px; font-weight: 700; color: #EC4899;">
                        {{ $myTasks->count() }} Deliverables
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
                                        Project: <strong style="color: #4F46E5;">{{ $task->project->name ?? $task->project->title ?? 'Internal Track' }}</strong>
                                    </div>
                                </td>
                                <td style="padding: 14px;">
                                    @if($task->priority === 'URGENT' || $task->priority === 'HIGH')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(239, 68, 68, 0.12); color: #DC2626; padding: 2px 8px; border-radius: 9999px;">
                                            {{ $task->priority }}
                                        </span>
                                    @else
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(245, 158, 11, 0.12); color: #D97706; padding: 2px 8px; border-radius: 9999px;">
                                            {{ $task->priority }}
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px; font-size: 12px; color: #475569;">
                                    <span class="mono">{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'Ongoing' }}</span>
                                </td>
                                <td style="padding: 14px;">
                                    @if($task->status === 'DONE')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(16, 185, 129, 0.15); color: #059669; padding: 2px 8px; border-radius: 9999px;">DONE</span>
                                    @elseif($task->status === 'IN_PROGRESS')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(59, 130, 246, 0.15); color: #2563EB; padding: 2px 8px; border-radius: 9999px;">IN PROGRESS</span>
                                    @elseif($task->status === 'REVIEW')
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(245, 158, 11, 0.15); color: #D97706; padding: 2px 8px; border-radius: 9999px;">UNDER REVIEW</span>
                                    @else
                                        <span style="font-size: 10px; font-weight: 800; background: rgba(100, 116, 139, 0.15); color: #475569; padding: 2px 8px; border-radius: 9999px;">TODO</span>
                                    @endif
                                </td>
                                <td style="padding: 14px;">
                                    <a href="{{ route('admin.staff.worklog.create') }}" class="btn-dark-pill" style="padding: 4px 10px; font-size: 11px; text-decoration: none;">
                                        Log Hours
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 24px; color: #64748B; font-size: 13px;">
                                    No sprint deliverables assigned yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (30%): My Team Peers & Quick Tooling -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Team Colleagues Widget -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-solid fa-users" style="color: #38BDF8;"></i>
                        <span>{{ $primaryTeam->name ?? 'Department' }} Members</span>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @forelse($teamMembers as $member)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; background: rgba(248, 250, 252, 0.8); border-radius: 10px; border: 1px solid rgba(226, 232, 240, 0.6);">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: {{ $member->role === 'intern' ? 'rgba(99, 102, 241, 0.15)' : 'rgba(56, 189, 248, 0.15)' }}; color: {{ $member->role === 'intern' ? '#6366F1' : '#0284C7' }}; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-size: 12.5px; font-weight: 700; color: var(--text-dark);">
                                    {{ $member->name }}
                                </div>
                                <div style="font-size: 10.5px; color: #64748B;">
                                    {{ $member->staffProfile->designation ?? ($member->role === 'intern' ? 'Intern' : 'Senior Staff') }}
                                </div>
                            </div>
                        </div>
                        <span style="font-size: 9.5px; font-weight: 800; padding: 2px 6px; border-radius: 9999px; background: {{ $member->role === 'intern' ? 'rgba(99, 102, 241, 0.12)' : 'rgba(16, 185, 129, 0.12)' }}; color: {{ $member->role === 'intern' ? '#4F46E5' : '#059669' }};">
                            {{ $member->role === 'intern' ? 'INTERN' : 'STAFF' }}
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
                    <span>Intern Quick Actions</span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('admin.staff.worklog.create') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(79, 70, 229, 0.08); border: 1px solid rgba(79, 70, 229, 0.2); border-radius: 10px; color: #4F46E5; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-clock"></i> Submit Daily Worklog
                    </a>

                    <a href="{{ route('admin.trainings.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 10px; color: #0284C7; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-graduation-cap"></i> Browse Training Center
                    </a>

                    <a href="{{ route('admin.reminders.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 10px; color: #059669; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-bell"></i> Set Personal Reminder
                    </a>

                    <a href="{{ route('admin.bugs.create') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(236, 72, 153, 0.08); border: 1px solid rgba(236, 72, 153, 0.2); border-radius: 10px; color: #DB2777; text-decoration: none; font-size: 12.5px; font-weight: 700;">
                        <i class="fa-solid fa-bug"></i> Report Defect / Ask QA
                    </a>
                </div>
            </div>

            <!-- Personal Reminders & Follow-ups -->
            <div class="glass-panel" style="background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 20px;">
                <div class="glass-panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <div class="glass-panel-title" style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: var(--text-dark);">
                        <i class="fa-regular fa-bell" style="color: #6366F1;"></i>
                        <span>My Reminders</span>
                    </div>
                    <a href="{{ route('admin.reminders.index') }}" class="btn-glass-pill" style="font-size: 10px; padding: 2px 8px;">
                        + New
                    </a>
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @forelse($myReminders as $rem)
                    <div style="padding: 8px 12px; background: rgba(248, 250, 252, 0.9); border-radius: 8px; border-left: 3px solid #6366F1; font-size: 12px;">
                        <div style="font-weight: 700; color: var(--text-dark);">{{ $rem->title }}</div>
                        <div style="font-size: 10.5px; color: #64748B;">
                            {{ $rem->remind_at ? \Carbon\Carbon::parse($rem->remind_at)->format('M d, h:i A') : '' }}
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; color: #94A3B8; font-size: 11.5px; padding: 12px;">
                        No pending reminders.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
