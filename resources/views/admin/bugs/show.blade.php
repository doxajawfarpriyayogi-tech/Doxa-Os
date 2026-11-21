@extends('layouts.admin')

@section('title', 'Bug #BUG-' . $bug->id . ': ' . $bug->title)

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
        <div>
            <a href="{{ route('admin.bugs.index') }}" class="btn btn-secondary btn-sm" style="margin-bottom: 8px;">
                <i class="fa-solid fa-arrow-left"></i> Back to Bug Tracker
            </a>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="mono" style="font-size: 16px; font-weight: 800; color: #EF4444;">#BUG-{{ $bug->id }}</span>
                <h2 style="font-size: 20px; font-weight: 800; color: var(--text-primary); margin: 0;">{{ $bug->title }}</h2>
            </div>
            <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">
                Project: <strong style="color: #38BDF8;">{{ $bug->project->name ?? 'N/A' }}</strong> • Reported by {{ $bug->reporter->name ?? 'User' }} on {{ $bug->created_at->format('M d, Y h:i A') }}
            </div>
        </div>

        <div style="display: flex; gap: 8px;">
            @if($bug->severity === 'critical') <span class="badge" style="background: #EF4444; color: white; padding: 6px 14px; font-weight: 800;">CRITICAL BLOCKER</span>
            @elseif($bug->severity === 'major') <span class="badge badge-coral" style="padding: 6px 14px; font-weight: 800;">MAJOR SEVERITY</span>
            @else <span class="badge badge-amber" style="padding: 6px 14px; font-weight: 800;">{{ strtoupper($bug->severity) }}</span> @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Left: Bug Content -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Description -->
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 12px 0; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fa-solid fa-align-left mr-2" style="color: #6366F1;"></i> Defect Description
                </h4>
                <div style="font-size: 13.5px; color: var(--text-primary); line-height: 1.6; white-space: pre-line;">
                    {{ $bug->description }}
                </div>
            </div>

            <!-- Reproduction Steps -->
            @if($bug->steps_to_reproduce)
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 12px 0; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fa-solid fa-list-ol mr-2" style="color: #F59E0B;"></i> Steps to Reproduce
                </h4>
                <div style="font-size: 13px; color: var(--text-primary); line-height: 1.6; white-space: pre-line; background: var(--surface-elevated); padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                    {{ $bug->steps_to_reproduce }}
                </div>
            </div>
            @endif

            <!-- Screenshot / Media -->
            @if($bug->screenshot_path)
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 12px 0; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fa-solid fa-image mr-2" style="color: #10B981;"></i> Screenshot / Evidence
                </h4>
                <a href="{{ asset('storage/' . $bug->screenshot_path) }}" target="_blank">
                    <img src="{{ asset('storage/' . $bug->screenshot_path) }}" alt="Bug screenshot" style="max-width: 100%; height: auto; border-radius: var(--radius-md); border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                </a>
            </div>
            @endif
        </div>

        <!-- Right: Status Update Card -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 16px 0; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fa-solid fa-sliders mr-2" style="color: #38BDF8;"></i> Resolution &amp; Workflow
                </h4>

                <form method="POST" action="{{ route('admin.bugs.status', $bug) }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label font-semibold">Workflow Status</label>
                        <select name="status" class="form-control" style="background: var(--surface-elevated); border: 1px solid var(--border); color: var(--text-primary);">
                            <option value="reported" {{ $bug->status === 'reported' ? 'selected' : '' }}>Reported (New)</option>
                            <option value="confirmed" {{ $bug->status === 'confirmed' ? 'selected' : '' }}>Confirmed by QA</option>
                            <option value="in_progress" {{ $bug->status === 'in_progress' ? 'selected' : '' }}>In Progress (Fixing)</option>
                            <option value="resolved" {{ $bug->status === 'resolved' ? 'selected' : '' }}>Resolved (Ready for QA)</option>
                            <option value="qa_verified" {{ $bug->status === 'qa_verified' ? 'selected' : '' }}>QA Verified (Pass)</option>
                            <option value="closed" {{ $bug->status === 'closed' ? 'selected' : '' }}>Closed (Done)</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label font-semibold">Assign / Reassign Developer</label>
                        <select name="assigned_to_id" class="form-control" style="background: var(--surface-elevated); border: 1px solid var(--border); color: var(--text-primary);">
                            <option value="">-- Unassigned --</option>
                            @foreach($developers as $dev)
                                <option value="{{ $dev->id }}" {{ $bug->assigned_to_id == $dev->id ? 'selected' : '' }}>
                                    {{ $dev->name }} ({{ $dev->role_display_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; font-weight: 700; background: linear-gradient(135deg, #6366F1, #4F46E5);">
                        <i class="fa-solid fa-arrows-rotate mr-1"></i> Update Status
                    </button>
                </form>
            </div>

            <!-- Metadata Info -->
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 13px; font-weight: 700; color: var(--text-muted); margin: 0 0 12px 0; text-transform: uppercase;">
                    Defect Metadata
                </h4>
                <div style="font-size: 12.5px; display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Environment:</span>
                        <strong style="color: var(--text-primary);">{{ strtoupper($bug->environment) }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Priority:</span>
                        <strong style="color: var(--text-primary);">{{ strtoupper($bug->priority) }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Fixed At:</span>
                        <strong style="color: var(--text-primary);">{{ $bug->fixed_at ? $bug->fixed_at->format('M d, Y h:i A') : 'Pending' }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Closed At:</span>
                        <strong style="color: var(--text-primary);">{{ $bug->closed_at ? $bug->closed_at->format('M d, Y h:i A') : 'Open' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
