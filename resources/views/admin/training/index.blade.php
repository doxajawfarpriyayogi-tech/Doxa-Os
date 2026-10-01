@extends('layouts.admin')

@section('title', 'Intern Training & Capability Development')

@section('content')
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
    <button type="button" onclick="document.getElementById('newTrainingCard').scrollIntoView({behavior:'smooth'});" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF;">
        <i class="fa-solid fa-plus"></i> Assign Training
    </button>
</div>

<!-- 5 Top KPI Cards -->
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

<!-- Assign Training Card -->
<div id="newTrainingCard" class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px; margin-bottom: 24px;">
    <h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: #0F172A;">
        <i class="fa-solid fa-chalkboard-user" style="color: #6366F1;"></i> Assign Intern Training Topic
    </h3>
    <form method="POST" action="{{ route('admin.trainings.store') }}" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px;">
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Training Topic <span style="color: #EF4444;">*</span></label>
                <input type="text" name="topic" required placeholder="e.g. Meta Ads Manager Pixel Setup, Event Tracking & CPL Optimization" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Assigned Intern <span style="color: #EF4444;">*</span></label>
                <select name="intern_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    @foreach($interns as $intern)
                        <option value="{{ $intern->id }}">{{ $intern->name }} ({{ $intern->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Trainer / Mentor</label>
                <select name="trainer_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    @foreach($trainers as $tr)
                        <option value="{{ $tr->id }}" {{ $tr->id === Auth::id() ? 'selected' : '' }}>{{ $tr->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Training Date <span style="color: #EF4444;">*</span></label>
                <input type="date" name="training_date" value="{{ date('Y-m-d') }}" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Status <span style="color: #EF4444;">*</span></label>
                <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    @foreach($statuses as $st)
                        <option value="{{ $st }}">{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Progress %</label>
                <input type="number" min="0" max="100" name="progress_percent" value="0" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>
        </div>

        <div>
            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Learning Notes / Deliverables</label>
            <input type="text" name="notes" placeholder="Complete ad copy simulation test, publish sample creatives, configure pixel" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
        </div>

        <div style="display: flex; justify-content: flex-end;">
            <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF; padding: 8px 20px; font-size: 13px;">
                <i class="fa-solid fa-check"></i> Assign Topic
            </button>
        </div>
    </form>
</div>

<!-- Trainings Table -->
<div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A;">
            <i class="fa-solid fa-list" style="color: #6366F1;"></i> Intern Training Work History
        </h3>
    </div>
    <div style="overflow-x: auto;">
        <table class="glass-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                <tr>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">TOPIC &amp; NOTES</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">INTERN</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">TRAINER</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">DATE</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">PROGRESS</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">STATUS</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainings as $tr)
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td style="padding: 14px 18px;">
                        <strong style="color: #0F172A;">{{ $tr->topic }}</strong>
                        <div style="font-size: 11.5px; color: #64748B;">{{ $tr->notes ?? 'No notes added.' }}</div>
                    </td>
                    <td style="padding: 14px 18px;">
                        <strong style="color: #0F172A;">{{ $tr->intern?->name }}</strong>
                        <div style="font-size: 11px; color: #64748B;">{{ $tr->intern?->email }}</div>
                    </td>
                    <td style="padding: 14px 18px; color: #475569;">
                        {{ $tr->trainer?->name ?? 'Head of Marketing' }}
                    </td>
                    <td style="padding: 14px 18px; font-size: 12px; color: #64748B;">
                        {{ $tr->training_date->format('d M Y') }}
                    </td>
                    <td style="padding: 14px 18px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="flex: 1; height: 6px; background: #E2E8F0; border-radius: 999px; overflow: hidden;">
                                <div style="width: {{ $tr->progress_percent }}%; height: 100%; background: #6366F1;"></div>
                            </div>
                            <span style="font-size: 11px; font-weight: 700; color: #334155;">{{ $tr->progress_percent }}%</span>
                        </div>
                    </td>
                    <td style="padding: 14px 18px;">
                        @if($tr->status === 'Completed')
                            <span style="background: rgba(16, 185, 129, 0.15); color: #10B981; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">Completed</span>
                        @elseif($tr->status === 'In Progress')
                            <span style="background: rgba(245, 158, 11, 0.15); color: #F59E0B; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">In Progress</span>
                        @else
                            <span style="background: rgba(99, 102, 241, 0.15); color: #6366F1; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">{{ $tr->status }}</span>
                        @endif
                    </td>
                    <td style="padding: 14px 18px; text-align: right;">
                        <form method="POST" action="{{ route('admin.trainings.destroy', $tr) }}" style="display: inline;" onsubmit="return confirm('Delete training record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #EF4444; cursor: pointer;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 24px; text-align: center; color: #94A3B8;">No intern training sessions recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($trainings, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $trainings->links() }}
</div>
@endif
@endsection
