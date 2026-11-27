@extends('layouts.admin')

@section('title', 'Intern Training & Capability Development')

@section('content')


<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <div>
        <h1 class="crm-title" style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-graduation-cap" style="color: #6366F1; margin-right: 8px;"></i>
            @if(auth()->user()->isIntern())
                My Training &amp; Upskilling
            @else
                Intern Training &amp; Upskilling
            @endif
        </h1>
        <p style="color: #64748B; font-size: 12.5px; margin: 3px 0 0 0;">
            @if(auth()->user()->isIntern())
                Track your personal training sessions, learning milestones, and mentor evaluation.
            @else
                Track interns, training topic assignments, learning milestones, and mentor evaluation.
            @endif
        </p>
    </div>
    @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
    <button type="button" onclick="openAssignTrainingModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35); padding: 8px 16px; font-size: 12.5px;">
        <i class="fa-solid fa-plus"></i> Assign Training
    </button>
    @endif
</div>

<!-- 4 Top KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 16px;">
    <!-- Metric 1: Training Modules -->
    <a href="{{ route('admin.trainings.index') }}" class="crm-kpi-card {{ empty($status) ? 'active-kpi-total' : '' }}" style="background: #FFF; border-radius: 14px; padding: 12px 16px; text-decoration: none; color: inherit; cursor: pointer;" title="Show All Modules">
        <div class="kpi-avatar-box" style="width: 38px; height: 38px; border-radius: 10px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 16px;">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Training Modules</div>
            <div class="kpi-info-value" style="font-size: 20px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $totalTrainings }}</div>
            <div class="kpi-info-sub" style="font-size: 10.5px; color: #6366F1;">Curriculum Sessions</div>
        </div>
    </a>

    <!-- Metric 2: Scheduled Modules -->
    <a href="{{ route('admin.trainings.index') }}?status=Scheduled" class="crm-kpi-card {{ ($status ?? '') === 'Scheduled' ? 'active-kpi-new' : '' }}" style="background: #FFF; border-radius: 14px; padding: 12px 16px; text-decoration: none; color: inherit; cursor: pointer;" title="Filter Scheduled">
        <div class="kpi-avatar-box" style="width: 38px; height: 38px; border-radius: 10px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 16px;">
            <i class="fa-solid fa-calendar-check"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">
                Scheduled
            </div>
            <div class="kpi-info-value" style="font-size: 20px; font-weight: 800; color: #0EA5E9; line-height: 1.2;">
                {{ $scheduledCount }}
            </div>
            <div class="kpi-info-sub" style="font-size: 10.5px; color: #0EA5E9;">
                {{ !auth()->user()->isIntern() ? "Across {$totalInterns} Interns" : 'Upcoming Sessions' }}
            </div>
        </div>
    </a>

    <!-- Metric 3: In Progress -->
    <a href="{{ route('admin.trainings.index') }}?status=In Progress" class="crm-kpi-card {{ ($status ?? '') === 'In Progress' ? 'active-kpi-progress' : '' }}" style="background: #FFF; border-radius: 14px; padding: 12px 16px; text-decoration: none; color: inherit; cursor: pointer;" title="Filter In Progress Trainings">
        <div class="kpi-avatar-box" style="width: 38px; height: 38px; border-radius: 10px; background: rgba(245, 158, 11, 0.12); color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 16px;">
            <i class="fa-solid fa-spinner"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">In Progress</div>
            <div class="kpi-info-value" style="font-size: 20px; font-weight: 800; color: #F59E0B; line-height: 1.2;">{{ $inProgressCount }}</div>
            <div class="kpi-info-sub" style="font-size: 10.5px; color: #F59E0B;">Under Review</div>
        </div>
    </a>

    <!-- Metric 4: Completed -->
    <a href="{{ route('admin.trainings.index') }}?status=Completed" class="crm-kpi-card {{ ($status ?? '') === 'Completed' ? 'active-kpi-won' : '' }}" style="background: #FFF; border-radius: 14px; padding: 12px 16px; text-decoration: none; color: inherit; cursor: pointer;" title="Filter Completed Trainings">
        <div class="kpi-avatar-box" style="width: 38px; height: 38px; border-radius: 10px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 16px;">
            <i class="fa-solid fa-award"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Completed</div>
            <div class="kpi-info-value" style="font-size: 20px; font-weight: 800; color: #10B981; line-height: 1.2;">{{ $completedCount }}</div>
            <div class="kpi-info-sub" style="font-size: 10.5px; color: #10B981;">Passed Evaluation</div>
        </div>
    </a>
</div>

<style>
@media (max-width: 768px) {
    .trainings-desktop-view {
        display: none !important;
    }
    .trainings-mobile-cards {
        display: flex !important;
    }
    .training-filter-pills {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        width: 100% !important;
        gap: 8px !important;
        margin-top: 8px !important;
    }
    .training-filter-pills .badge-pill {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 7px 10px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        box-sizing: border-box !important;
        width: 100% !important;
    }
}
@media (min-width: 769px) {
    .trainings-desktop-view {
        display: block !important;
    }
    .trainings-mobile-cards {
        display: none !important;
    }
    .training-filter-pills {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .training-filter-pills .badge-pill {
        text-decoration: none;
        padding: 4px 10px;
        font-size: 12px;
        white-space: nowrap;
        flex-shrink: 0;
    }
}
html[data-theme="dark"] .table-search-box {
    background: #1E293B !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .table-search-box input {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .table-search-box input::placeholder {
    color: #64748B !important;
}
html[data-theme="dark"] .btn-table-reset {
    background: #1E293B !important;
    border-color: #334155 !important;
    color: #94A3B8 !important;
}
</style>

<!-- Primary Hero: Full-Width Table View Only -->
<div class="doxa-table-container">
    <div style="padding: 12px 18px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <div style="width: 28px; height: 28px; border-radius: 8px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 13px;">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>{{ auth()->user()->isIntern() ? 'My Training Work History' : 'Intern Training Work History' }}</span>
                    <span class="badge-pill badge-pill-slate" style="font-size: 10.5px; padding: 2px 7px;">
                        {{ $trainings->total() ?? count($trainings) }} Sessions
                    </span>
                </h3>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <!-- Instant Live & Server-Side Search Box -->
            <form method="GET" action="{{ route('admin.trainings.index') }}" style="display: inline-flex; align-items: center; margin: 0;">
                @if(!empty($status))
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div class="table-search-box" style="min-width: 190px; max-width: 260px; height: 30px; background: #FFF; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0 10px; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); transition: all 0.2s;">
                    <i class="fa-solid fa-magnifying-glass" style="font-size: 11px; color: #94A3B8;"></i>
                    <input type="text" name="search" class="table-search-input" value="{{ request('search', $search ?? '') }}" placeholder="Search topic, intern, trainer..." autocomplete="off" spellcheck="false" style="border: none; outline: none; background: transparent; font-size: 11.5px; color: #0F172A; width: 100%; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500;">
                    @if(request('search'))
                        <a href="{{ route('admin.trainings.index', array_filter(['status' => $status])) }}" style="color: #94A3B8; text-decoration: none; font-size: 11px; display: inline-flex; align-items: center;" title="Clear search">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="training-filter-pills" style="display: inline-flex; align-items: center; gap: 4px;">
                <a href="{{ route('admin.trainings.index', array_filter(['search' => request('search')])) }}" class="badge-pill {{ empty($status) ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="padding: 3px 8px; font-size: 11px;">
                    All ({{ $totalTrainings }})
                </a>
                <a href="{{ route('admin.trainings.index', array_filter(['status' => 'Scheduled', 'search' => request('search')])) }}" class="badge-pill {{ $status === 'Scheduled' ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="padding: 3px 8px; font-size: 11px;">
                    Scheduled ({{ $scheduledCount }})
                </a>
                <a href="{{ route('admin.trainings.index', array_filter(['status' => 'In Progress', 'search' => request('search')])) }}" class="badge-pill {{ $status === 'In Progress' ? 'badge-pill-amber' : 'badge-pill-slate' }}" style="padding: 3px 8px; font-size: 11px;">
                    In Progress ({{ $inProgressCount }})
                </a>
                <a href="{{ route('admin.trainings.index', array_filter(['status' => 'Completed', 'search' => request('search')])) }}" class="badge-pill {{ $status === 'Completed' ? 'badge-pill-green' : 'badge-pill-slate' }}" style="padding: 3px 8px; font-size: 11px;">
                    Completed ({{ $completedCount }})
                </a>
            </div>

            @if(request('search') || !empty($status))
            <a href="{{ route('admin.trainings.index') }}" class="btn-table-reset" style="padding: 3px 8px; font-size: 11px; display: inline-flex; align-items: center; gap: 4px; text-decoration: none; border-radius: 6px; background: #F1F5F9; color: #64748B; font-weight: 600; border: 1px solid #E2E8F0;" title="Reset all filters">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
            @endif
        </div>
    </div>

    <!-- Desktop Table View (Wide Screens) -->
    <div class="trainings-desktop-view table-responsive-wrapper" style="overflow-x: auto !important; width: 100%;">
        <table class="doxa-table training-table" id="trainings-table" style="width: 100% !important; table-layout: fixed !important; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 25%; padding: 8px 12px; font-size: 11px;">TOPIC &amp; NOTES</th>
                    <th style="width: 16%; padding: 8px 12px; font-size: 11px;">INTERN</th>
                    <th style="width: 13%; padding: 8px 12px; font-size: 11px;">TRAINER</th>
                    <th style="width: 11%; padding: 8px 12px; font-size: 11px;">DATE</th>
                    <th style="width: 11%; padding: 8px 12px; font-size: 11px;">PROGRESS</th>
                    <th style="width: 11%; padding: 8px 12px; font-size: 11px;">STATUS</th>
                    <th style="width: 13%; padding: 8px 20px 8px 10px; text-align: right; font-size: 11px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainings as $tr)
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 12px;">
                    <td style="padding: 7px 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <a href="javascript:void(0)" onclick="openViewTrainingModal({{ json_encode($tr->load(['intern', 'trainer'])) }})" style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 12.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='#0F172A'" title="Click to view training session details">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $tr->topic }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: #6366F1; opacity: 0.7; flex-shrink: 0;"></i>
                        </a>
                        <div style="font-size: 11px; color: #64748B; margin-top: 1px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $tr->notes ?? 'No notes added.' }}</div>
                    </td>
                    <td style="padding: 7px 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <strong style="color: #0F172A; font-size: 12px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $tr->intern?->name }}</strong>
                        <div style="font-size: 10.5px; color: #64748B; margin-top: 1px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $tr->intern?->email }}</div>
                    </td>
                    <td style="padding: 7px 12px; font-size: 12px; color: #475569; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ $tr->trainer?->name ?? 'Head of Marketing' }}
                    </td>
                    <td style="padding: 7px 12px; font-size: 11.5px; color: #64748B; white-space: nowrap;">
                        {{ $tr->training_date->format('d M Y') }}
                    </td>
                    <td style="padding: 7px 12px;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <div style="flex: 1; height: 5px; background: #E2E8F0; border-radius: 999px; overflow: hidden;">
                                <div style="width: {{ $tr->progress_percent }}%; height: 100%; background: #2563EB;"></div>
                            </div>
                            <span style="font-size: 10.5px; font-weight: 700; color: #334155;">{{ $tr->progress_percent }}%</span>
                        </div>
                    </td>
                    <td style="padding: 7px 12px; white-space: nowrap;">
                        @if($tr->status === 'Completed')
                            <span class="badge-pill badge-pill-green" style="font-size: 10px; padding: 2px 7px;">Completed</span>
                        @elseif($tr->status === 'In Progress')
                            <span class="badge-pill badge-pill-amber" style="font-size: 10px; padding: 2px 7px;">In Progress</span>
                        @else
                            <span class="badge-pill badge-pill-blue" style="font-size: 10px; padding: 2px 7px;">{{ $tr->status }}</span>
                        @endif
                    </td>
                    <td style="padding: 7px 20px 7px 10px; text-align: right; white-space: nowrap;">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
                                <button type="button" onclick="openEditTrainingModal({{ json_encode($tr) }})" class="btn-table-action" style="width: 28px; height: 28px; font-size: 11.5px;" title="Edit Training Session">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.trainings.destroy', $tr) }}" style="display: inline;" onsubmit="return confirm('Delete training record \'{{ addslashes($tr->topic) }}\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table-action" style="width: 28px; height: 28px; font-size: 11.5px; color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Record" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @else
                                <button type="button" onclick="openViewTrainingModal({{ json_encode($tr->load(['intern', 'trainer'])) }})" class="btn-table-action" style="width: 28px; height: 28px; font-size: 11.5px;" title="View Training Details">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
                        <div style="width: 52px; height: 52px; border-radius: 50%; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px auto;">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Intern Training Sessions Recorded Yet
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 420px; margin: 0 auto 16px auto;">
                            Assign curriculum topics, set mentor expectations, and track milestone evaluation progress.
                        </p>
                        <button type="button" onclick="openAssignTrainingModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 7px 18px; font-size: 12.5px;">
                            <i class="fa-solid fa-plus"></i> Assign First Topic
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards View (Smartphones <= 768px: Zero Cut-off, Full Details) -->
    <div class="trainings-mobile-cards" style="flex-direction: column; gap: 12px; padding: 12px;">
        @forelse($trainings as $tr)
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px; box-shadow: 0 2px 6px rgba(15,23,42,0.03);">
            <!-- Top Header: Topic title + Status Badge -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 8px;">
                <div style="min-width: 0; flex: 1;">
                    <a href="javascript:void(0)" onclick="openViewTrainingModal({{ json_encode($tr->load(['intern', 'trainer'])) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $tr->topic }}</span>
                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: #6366F1; flex-shrink: 0;"></i>
                    </a>
                    @if($tr->notes)
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px; line-height: 1.3;">{{ $tr->notes }}</div>
                    @endif
                </div>
                <div style="flex-shrink: 0;">
                    @if($tr->status === 'Completed')
                        <span class="badge-pill badge-pill-green" style="font-size: 10.5px; padding: 3px 8px;">✔ Completed</span>
                    @elseif($tr->status === 'In Progress')
                        <span class="badge-pill badge-pill-amber" style="font-size: 10.5px; padding: 3px 8px;">In Progress</span>
                    @else
                        <span class="badge-pill badge-pill-blue" style="font-size: 10.5px; padding: 3px 8px;">{{ $tr->status }}</span>
                    @endif
                </div>
            </div>

            <!-- Details Block: Intern, Trainer, Date -->
            <div style="background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 10px; padding: 10px 12px; margin-bottom: 10px; font-size: 11.5px; display: flex; flex-direction: column; gap: 6px;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="color: #64748B;">
                        <i class="fa-solid fa-user-graduate" style="color: #6366F1; margin-right: 5px;"></i>
                        <strong style="color: #0F172A;">{{ $tr->intern?->name ?? 'Unassigned Intern' }}</strong>
                    </span>
                    <span style="font-size: 11px; color: #64748B;">
                        <i class="fa-regular fa-calendar" style="color: #6366F1; margin-right: 4px;"></i>
                        {{ $tr->training_date->format('d M Y') }}
                    </span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: #64748B;">
                    <span>
                        <i class="fa-solid fa-chalkboard-user" style="color: #10B981; margin-right: 5px;"></i>
                        Trainer: <strong style="color: #334155;">{{ $tr->trainer?->name ?? 'Head of Marketing' }}</strong>
                    </span>
                    @if($tr->intern?->email)
                        <span style="font-family: monospace; color: #6366F1; font-size: 10.5px;">{{ Str::limit($tr->intern->email, 22) }}</span>
                    @endif
                </div>
            </div>

            <!-- Progress Bar -->
            <div style="margin-bottom: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; font-size: 11px; font-weight: 700; color: #475569;">
                    <span>Milestone Progress</span>
                    <span style="color: #2563EB;">{{ $tr->progress_percent }}%</span>
                </div>
                <div style="height: 6px; background: #E2E8F0; border-radius: 999px; overflow: hidden;">
                    <div style="width: {{ $tr->progress_percent }}%; height: 100%; background: linear-gradient(90deg, #2563EB, #06B6D4); border-radius: 999px;"></div>
                </div>
            </div>

            <!-- Action Buttons Footer -->
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 10px;">
                <button type="button" onclick="openViewTrainingModal({{ json_encode($tr->load(['intern', 'trainer'])) }})" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE;" title="View Details">
                    <i class="fa-solid fa-eye"></i>
                </button>
                <button type="button" onclick="openEditTrainingModal({{ json_encode($tr) }})" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px;" title="Edit Training Session">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <form method="POST" action="{{ route('admin.trainings.destroy', $tr) }}" style="display: inline;" onsubmit="return confirm('Delete training record \'{{ addslashes($tr->topic) }}\'?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px; color: #DC2626; border: 1px solid #FECACA; background: #FEF2F2;" title="Delete Record">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 32px 16px; text-align: center; color: #64748B;">
            <i class="fa-solid fa-graduation-cap" style="font-size: 24px; color: #6366F1; display: block; margin-bottom: 8px;"></i>
            No training sessions found under this status.
        </div>
        @endforelse
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($trainings, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 10px; margin-bottom: 16px;">
    {{ $trainings->links() }}
</div>
@endif

<!-- MODAL: Assign Intern Training Topic -->
<div id="assignTrainingModal" class="training-modal-backdrop">
    <div class="training-modal-dialog">
        <div class="training-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Assign Intern Training Topic
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Assign new capability sessions, mentors, and target deliverables
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeAssignTrainingModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.trainings.store') }}">
            @csrf
            <div class="training-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Training Topic <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" name="topic" required placeholder="e.g. Meta Ads Manager Pixel Setup, Event Tracking & CPL Optimization" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Assigned Intern <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="intern_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                @if(isset($departmentInterns) && $departmentInterns->isNotEmpty() && isset($otherInterns) && $otherInterns->isNotEmpty())
                                    <optgroup label="My Department Interns ({{ $departmentInterns->count() }})">
                                        @foreach($departmentInterns as $intern)
                                            <option value="{{ $intern->id }}">{{ $intern->name }} ({{ $intern->email }})</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Other Department Interns ({{ $otherInterns->count() }})">
                                        @foreach($otherInterns as $intern)
                                            <option value="{{ $intern->id }}">{{ $intern->name }} ({{ $intern->email }})</option>
                                        @endforeach
                                    </optgroup>
                                @else
                                    @foreach($interns as $intern)
                                        <option value="{{ $intern->id }}">{{ $intern->name }} ({{ $intern->email }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Trainer / Mentor
                            </label>
                            <select name="trainer_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                @foreach($trainers as $tr)
                                    <option value="{{ $tr->id }}" {{ $tr->id === Auth::id() ? 'selected' : '' }}>{{ $tr->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Training Date <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="date" name="training_date" value="{{ date('Y-m-d') }}" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Status <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                @foreach($statuses as $st)
                                    <option value="{{ $st }}">{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Initial Progress %
                        </label>
                        <input type="number" min="0" max="100" name="progress_percent" value="0" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Learning Notes / Deliverables
                        </label>
                        <input type="text" name="notes" placeholder="Complete ad copy simulation test, publish sample creatives, configure pixel" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                    </div>
                </div>
            </div>

            <div class="training-modal-footer">
                <button type="button" onclick="closeAssignTrainingModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-check"></i> Assign Topic
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAssignTrainingModal() {
    const modal = document.getElementById('assignTrainingModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeAssignTrainingModal() {
    const modal = document.getElementById('assignTrainingModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openViewTrainingModal(tr) {
    if (!tr) return;
    document.getElementById('view_tr_topic').innerText = tr.topic || 'Training Topic';
    document.getElementById('view_tr_intern').innerText = (tr.intern ? tr.intern.name : 'Intern') + (tr.intern && tr.intern.email ? ' (' + tr.intern.email + ')' : '');
    document.getElementById('view_tr_trainer').innerText = tr.trainer ? tr.trainer.name : 'Head of Department';
    document.getElementById('view_tr_date').innerText = tr.training_date ? tr.training_date.split('T')[0] : 'N/A';
    document.getElementById('view_tr_status').innerText = tr.status || 'Scheduled';
    document.getElementById('view_tr_progress').innerText = (tr.progress_percent || 0) + '%';
    document.getElementById('view_tr_progress_bar').style.width = (tr.progress_percent || 0) + '%';
    document.getElementById('view_tr_notes').innerText = tr.notes || 'No learning notes added.';
    document.getElementById('view_tr_feedback').innerText = tr.feedback || 'No mentor feedback recorded yet.';

    const modal = document.getElementById('viewTrainingModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeViewTrainingModal() {
    const modal = document.getElementById('viewTrainingModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openEditTrainingModal(tr) {
    if (!tr) return;
    document.getElementById('editTrainingForm').action = `/admin/trainings/${tr.id}`;
    document.getElementById('edit_tr_topic').value = tr.topic || '';
    document.getElementById('edit_tr_trainer_id').value = tr.trainer_id || '';
    document.getElementById('edit_tr_date').value = tr.training_date ? tr.training_date.split('T')[0] : '';
    document.getElementById('edit_tr_status').value = tr.status || 'Scheduled';
    document.getElementById('edit_tr_progress').value = tr.progress_percent || 0;
    document.getElementById('edit_tr_notes').value = tr.notes || '';
    document.getElementById('edit_tr_feedback').value = tr.feedback || '';

    const modal = document.getElementById('editTrainingModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeEditTrainingModal() {
    const modal = document.getElementById('editTrainingModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

window.addEventListener('click', function(e) {
    const assignModal = document.getElementById('assignTrainingModal');
    const viewModal = document.getElementById('viewTrainingModal');
    const editModal = document.getElementById('editTrainingModal');
    if (e.target === assignModal) closeAssignTrainingModal();
    if (e.target === viewModal) closeViewTrainingModal();
    if (e.target === editModal) closeEditTrainingModal();
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAssignTrainingModal();
        closeViewTrainingModal();
        closeEditTrainingModal();
    }
});
</script>

<!-- MODAL: View Training Details -->
<div id="viewTrainingModal" class="training-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; max-width: 580px; width: 100%; padding: 24px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #F1F5F9; padding-bottom: 14px; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(37, 99, 235, 0.1); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Intern Training Details</h3>
                    <span id="view_tr_status" style="font-size: 11px; font-weight: 700; color: #2563EB;">STATUS</span>
                </div>
            </div>
            <button type="button" onclick="closeViewTrainingModal()" style="background: none; border: none; font-size: 20px; color: #94A3B8; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 14px;">
            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Curriculum / Topic</label>
                <div id="view_tr_topic" style="font-size: 15px; font-weight: 700; color: #0F172A; margin-top: 2px;"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Intern:</span>
                    <strong id="view_tr_intern" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
                <div>
                    <span style="font-size: 11px; color: #64748B;">Trainer / Mentor:</span>
                    <strong id="view_tr_trainer" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Training Date:</span>
                    <strong id="view_tr_date" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <span style="font-size: 11px; color: #64748B;">Progress:</span>
                        <strong id="view_tr_progress" style="font-size: 11px; color: #2563EB;">0%</strong>
                    </div>
                    <div style="height: 6px; background: #E2E8F0; border-radius: 999px; overflow: hidden;">
                        <div id="view_tr_progress_bar" style="width: 0%; height: 100%; background: #2563EB;"></div>
                    </div>
                </div>
            </div>

            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Learning Notes &amp; Objectives</label>
                <div id="view_tr_notes" style="font-size: 12.5px; color: #334155; line-height: 1.5; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-top: 4px;"></div>
            </div>

            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Evaluation Feedback</label>
                <div id="view_tr_feedback" style="font-size: 12.5px; color: #334155; line-height: 1.5; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-top: 4px;"></div>
            </div>
        </div>

        <div style="margin-top: 18px; display: flex; justify-content: flex-end;">
            <button type="button" onclick="closeViewTrainingModal()" class="btn-dark-pill" style="background: #F1F5F9; color: #334155; border: 1px solid #CBD5E1; cursor: pointer; padding: 7px 18px; border-radius: 8px; font-weight: 700; font-size: 12.5px;">Close</button>
        </div>
    </div>
</div>

<!-- MODAL: Edit Intern Training Topic -->
<div id="editTrainingModal" class="training-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div class="training-modal-dialog">
        <div class="training-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Edit Intern Training
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Update training session status, milestone progress, and mentor notes
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeEditTrainingModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editTrainingForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="training-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Training Topic <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" id="edit_tr_topic" name="topic" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Trainer / Mentor
                            </label>
                            <select id="edit_tr_trainer_id" name="trainer_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                @foreach($trainers as $tr)
                                    <option value="{{ $tr->id }}">{{ $tr->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Training Date <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="date" id="edit_tr_date" name="training_date" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Status <span style="color: #EF4444;">*</span>
                            </label>
                            <select id="edit_tr_status" name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                @foreach($statuses as $st)
                                    <option value="{{ $st }}">{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Progress %
                            </label>
                            <input type="number" min="0" max="100" id="edit_tr_progress" name="progress_percent" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Learning Notes / Deliverables
                        </label>
                        <input type="text" id="edit_tr_notes" name="notes" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Mentor Evaluation Feedback
                        </label>
                        <input type="text" id="edit_tr_feedback" name="feedback" placeholder="Strengths, focus areas, code review notes..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                    </div>
                </div>
            </div>

            <div class="training-modal-footer">
                <button type="button" onclick="closeEditTrainingModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
