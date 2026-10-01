@extends('layouts.admin')

@section('title', 'Intern Training & Capability Development')

@section('content')
<style>
@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.training-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    z-index: 9999;
    backdrop-filter: blur(4px);
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.training-modal-dialog {
    background: #FFFFFF;
    border-radius: 18px;
    width: 100%;
    max-width: 650px;
    max-height: 90vh;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalFadeIn 0.22s ease-out;
}
.training-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
}
.training-modal-body {
    padding: 24px;
    overflow-y: auto;
}
.training-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    background: #F8FAFC;
}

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
#trainings-table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}
#trainings-table th {
    padding: 12px 16px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    letter-spacing: 0.03em !important;
    white-space: nowrap !important;
}
#trainings-table td {
    padding: 14px 16px !important;
}
</style>

<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-graduation-cap" style="color: #6366F1; margin-right: 8px;"></i> Intern Training &amp; Upskilling
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Track marketing interns, training topic assignments, learning milestones, and mentor evaluation.
        </p>
    </div>
    <button type="button" onclick="openAssignTrainingModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
        <i class="fa-solid fa-plus"></i> Assign Training
    </button>
</div>

<!-- 4 Top KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Training Modules</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalTrainings }}</div>
                <div style="font-size: 11px; color: #6366F1;">Curriculum Sessions</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Active Interns</div>
                <div style="font-size: 22px; font-weight: 800; color: #0EA5E9;">{{ $totalInterns }}</div>
                <div style="font-size: 11px; color: #0EA5E9;">In Training</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-spinner"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">In Progress</div>
                <div style="font-size: 22px; font-weight: 800; color: #F59E0B;">{{ $inProgressCount }}</div>
                <div style="font-size: 11px; color: #F59E0B;">Under Review</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-award"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Completed</div>
                <div style="font-size: 22px; font-weight: 800; color: #10B981;">{{ $completedCount }}</div>
                <div style="font-size: 11px; color: #10B981;">Passed Evaluation</div>
            </div>
        </div>
    </div>
</div>

<!-- Primary Hero: Full-Width Table View Only -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>Intern Training Work History</span>
                    <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                        {{ $trainings->total() ?? count($trainings) }} Sessions
                    </span>
                </h3>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ route('admin.trainings.index') }}" class="badge-pill {{ empty($status) ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                All ({{ $totalTrainings }})
            </a>
            <a href="{{ route('admin.trainings.index') }}?status=Scheduled" class="badge-pill {{ $status === 'Scheduled' ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Scheduled ({{ $scheduledCount }})
            </a>
            <a href="{{ route('admin.trainings.index') }}?status=In Progress" class="badge-pill {{ $status === 'In Progress' ? 'badge-pill-amber' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                In Progress ({{ $inProgressCount }})
            </a>
            <a href="{{ route('admin.trainings.index') }}?status=Completed" class="badge-pill {{ $status === 'Completed' ? 'badge-pill-green' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Completed ({{ $completedCount }})
            </a>
        </div>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="trainings-table">
            <thead>
                <tr>
                    <th style="width: 28%;">TOPIC &amp; NOTES</th>
                    <th style="width: 18%;">INTERN</th>
                    <th style="width: 16%;">TRAINER</th>
                    <th style="width: 12%;">DATE</th>
                    <th style="width: 12%;">PROGRESS</th>
                    <th style="width: 10%;">STATUS</th>
                    <th style="width: 4%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainings as $tr)
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $tr->topic }}</strong>
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">{{ $tr->notes ?? 'No notes added.' }}</div>
                    </td>
                    <td>
                        <strong style="color: #0F172A;">{{ $tr->intern?->name }}</strong>
                        <div style="font-size: 11px; color: #64748B;">{{ $tr->intern?->email }}</div>
                    </td>
                    <td style="color: #475569;">
                        {{ $tr->trainer?->name ?? 'Head of Marketing' }}
                    </td>
                    <td style="font-size: 12px; color: #64748B;">
                        {{ $tr->training_date->format('d M Y') }}
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="flex: 1; height: 6px; background: #E2E8F0; border-radius: 999px; overflow: hidden;">
                                <div style="width: {{ $tr->progress_percent }}%; height: 100%; background: #2563EB;"></div>
                            </div>
                            <span style="font-size: 11px; font-weight: 700; color: #334155;">{{ $tr->progress_percent }}%</span>
                        </div>
                    </td>
                    <td>
                        @if($tr->status === 'Completed')
                            <span class="badge-pill badge-pill-green" style="font-size: 11px;">Completed</span>
                        @elseif($tr->status === 'In Progress')
                            <span class="badge-pill badge-pill-amber" style="font-size: 11px;">In Progress</span>
                        @else
                            <span class="badge-pill badge-pill-blue" style="font-size: 11px;">{{ $tr->status }}</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <form method="POST" action="{{ route('admin.trainings.destroy', $tr) }}" style="display: inline;" onsubmit="return confirm('Delete training record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #EF4444; border-radius: 6px; padding: 4px 8px; cursor: pointer; font-size: 11.5px;" title="Delete Record">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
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
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($trainings, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 16px;">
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
                                @foreach($interns as $intern)
                                    <option value="{{ $intern->id }}">{{ $intern->name }} ({{ $intern->email }})</option>
                                @endforeach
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
</script>
@endsection
