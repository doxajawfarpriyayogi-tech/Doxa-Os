@extends('layouts.admin')

@section('title', 'Daily Work Approvals')

@section('content')
<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; border: 1px solid #E0E7FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 17px;">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Daily Work Approvals
            </h1>
        </div>
    </div>

    <!-- Actions -->
    <div style="display: flex; align-items: center; gap: 8px;">
        <button type="button" onclick="openQuickAssignModal()" style="background: #4F46E5; color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12.5px; font-weight: 600; border: none; border-radius: 8px; padding: 8px 16px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(79, 70, 229, 0.2);">
            <i class="fa-solid fa-plus" style="font-size: 11px;"></i> Assign Task
        </button>

        <a href="{{ route('admin.staff.worklog.create') }}" style="background: #FFFFFF; color: #0F172A; border: 1px solid #E2E8F0; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12.5px; font-weight: 600; border-radius: 8px; padding: 8px 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-cloud-arrow-up" style="color: #6366F1; font-size: 11px;"></i> Submit Work
        </a>

        <a href="{{ route('admin.projects.index') }}" style="background: transparent; color: #64748B; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12.5px; font-weight: 600; border-radius: 8px; padding: 8px 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
            <i class="fa-solid fa-folder-tree" style="font-size: 11px;"></i> Projects
        </a>
    </div>
</div>

<!-- Subtle Stat Pills Bar -->
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
    <div style="display: inline-flex; align-items: center; gap: 6px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 20px; padding: 4px 12px; font-size: 12px; color: #475569;">
        <span style="width: 7px; height: 7px; border-radius: 50%; background: #F59E0B;"></span>
        <span>Pending Review: <strong style="color: #0F172A;">{{ method_exists($pendingApprovals, 'total') ? $pendingApprovals->total() : count($pendingApprovals) }}</strong></span>
    </div>
    <div style="display: inline-flex; align-items: center; gap: 6px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 20px; padding: 4px 12px; font-size: 12px; color: #475569;">
        <span style="width: 7px; height: 7px; border-radius: 50%; background: #10B981;"></span>
        <span>Reviewed Today: <strong style="color: #0F172A;">{{ count($recentReviews) }}</strong></span>
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.tasks.approvals') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ request('search') }}" placeholder="Search by staff name, task title, project...">
        </div>

        <select name="project_id" class="table-filter-select">
            <option value="">All Projects</option>
            @foreach($projects as $p)
                <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(request()->hasAny(['search', 'project_id']))
        <a href="{{ route('admin.tasks.approvals') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>

    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="approvals-table">
            <button type="button" class="btn-manage-cols">
                <i class="fa-solid fa-sliders"></i> Columns <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94A3B8;"></i>
            </button>
            <div class="manage-cols-popover">
                <div class="manage-cols-header">
                    <span class="manage-cols-title">Adjust Columns</span>
                    <button type="button" class="btn-reset-cols">Reset</button>
                </div>
                <div class="manage-cols-list">
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="developer" checked>
                        <span>Staff Developer</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="task" checked>
                        <span>Task &amp; Project</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="progress" checked>
                        <span>Completion %</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="deliverable" checked>
                        <span>Work Summary</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="proof" checked>
                        <span>Proof / Attachments</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="date" checked>
                        <span>Submitted Date</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="decision" checked>
                        <span>Review &amp; Action</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Master Task Approvals Table -->
<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="approvals-table">
            <thead>
                <tr>
                    <th data-col="developer">STAFF DEVELOPER</th>
                    <th data-col="task">TASK &amp; PROJECT</th>
                    <th data-col="progress" style="text-align: center;">PROGRESS</th>
                    <th data-col="deliverable">WORK DELIVERABLE</th>
                    <th data-col="proof" style="text-align: center;">PROOF</th>
                    <th data-col="date">WORK DATE</th>
                    <th data-col="decision" style="text-align: right; min-width: 260px;">REVIEW &amp; ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingApprovals as $log)
                @php
                    $devName = $log->user->name ?? 'Developer';
                    $initials = strtoupper(substr($devName, 0, 2));
                    $devRole = ucwords(str_replace('_', ' ', $log->user->role ?? 'Staff'));
                @endphp
                <tr>
                    <!-- Developer -->
                    <td data-col="developer">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 36px; height: 36px; border-radius: 9px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 800; flex-shrink: 0;">
                                {{ $initials }}
                            </div>
                            <div>
                                <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px;">{{ $devName }}</strong>
                                <div style="font-size: 11px; color: #64748B;">{{ $devRole }}</div>
                            </div>
                        </div>
                    </td>

                    <!-- Task & Project -->
                    <td data-col="task">
                        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; color: #0F172A; max-width: 260px; line-height: 1.35;">
                            {{ $log->task->title ?? 'Sprint Deliverable' }}
                        </div>
                        <div style="display: inline-flex; align-items: center; gap: 6px; margin-top: 4px;">
                            <span class="badge-pill badge-pill-blue" style="font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-solid fa-folder-tree"></i> {{ $log->task->project->name ?? 'General' }}
                            </span>
                        </div>
                    </td>

                    <!-- Progress -->
                    <td data-col="progress" style="text-align: center;">
                        <div style="display: inline-flex; flex-direction: column; align-items: center; gap: 4px;">
                            <span style="font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 800; color: #4F46E5;">
                                {{ $log->completion_pct }}%
                            </span>
                            <div style="width: 60px; height: 5px; background: #E2E8F0; border-radius: 999px; overflow: hidden;">
                                <div style="width: {{ $log->completion_pct }}%; height: 100%; background: #4F46E5; border-radius: 999px;"></div>
                            </div>
                        </div>
                    </td>

                    <!-- Work Deliverable -->
                    <td data-col="deliverable" style="max-width: 320px;">
                        <div style="font-size: 12px; color: #1E293B; line-height: 1.45;">
                            <strong style="color: #15803D;"><i class="fa-solid fa-circle-check"></i> Done:</strong> 
                            {{ Str::limit($log->completed_summary, 85) }}
                        </div>
                        @if($log->pending_summary)
                        <div style="font-size: 11.5px; color: #B91C1C; margin-top: 3px; line-height: 1.35;">
                            <strong><i class="fa-solid fa-triangle-exclamation"></i> Blockers:</strong> 
                            {{ Str::limit($log->pending_summary, 65) }}
                        </div>
                        @endif
                        @if($log->tomorrow_plan)
                        <div style="font-size: 11px; color: #64748B; margin-top: 2px;">
                            <strong style="color: #4F46E5;">Next:</strong> 
                            {{ Str::limit($log->tomorrow_plan, 65) }}
                        </div>
                        @endif
                    </td>

                    <!-- Proof / Attachments -->
                    <td data-col="proof" style="text-align: center;">
                        @if($log->media->isNotEmpty())
                            <div style="display: inline-flex; flex-direction: column; gap: 4px; align-items: center;">
                            @foreach($log->media as $m)
                                @if($m->media_type === 'STAGING_LINK')
                                    <a href="{{ $m->file_path_or_url }}" target="_blank" class="badge-pill badge-pill-blue" style="text-decoration: none; padding: 3px 8px; font-size: 10.5px;" title="Live Demo">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Demo
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $m->file_path_or_url) }}" target="_blank" class="badge-pill badge-pill-purple" style="text-decoration: none; padding: 3px 8px; font-size: 10.5px;" title="View Attachment">
                                        <i class="fa-solid fa-paperclip"></i> Proof
                                    </a>
                                @endif
                            @endforeach
                            </div>
                        @else
                            <span style="color: #CBD5E1; font-size: 12px;">—</span>
                        @endif
                    </td>

                    <!-- Date -->
                    <td data-col="date" style="font-family: 'JetBrains Mono', monospace; font-size: 11.5px; color: #475569; white-space: nowrap;">
                        {{ \Carbon\Carbon::parse($log->work_date)->format('M d, Y') }}
                    </td>

                    <!-- Review Decision Actions -->
                    <td data-col="decision" style="text-align: right;">
                        <form method="POST" action="{{ route('admin.tasks.worklogs.decide', $log) }}" style="display: flex; gap: 6px; align-items: center; justify-content: flex-end; flex-wrap: nowrap;">
                            @csrf
                            <input type="text" name="rework_notes" placeholder="Optional note..." style="width: 110px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 8px; font-size: 11px; background: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif;">
                            <button type="submit" name="decision" value="APPROVED" style="background: #10B981; color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11.5px; font-weight: 700; border: none; border-radius: 7px; padding: 6px 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; box-shadow: 0 1px 3px rgba(16, 185, 129, 0.2);">
                                <i class="fa-solid fa-check"></i> Approve
                            </button>
                            <button type="submit" name="decision" value="REWORK_REQUESTED" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11.5px; font-weight: 700; border-radius: 7px; padding: 6px 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                <i class="fa-solid fa-rotate-left"></i> Rework
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row" style="padding: 44px 20px; text-align: center;">
                        <div style="width: 44px; height: 44px; border-radius: 50%; background: #ECFDF5; color: #10B981; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 10px;">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14.5px; font-weight: 700; color: #0F172A; margin: 0 0 4px 0;">All Work Submissions Reviewed</h3>
                        <p style="color: #64748B; font-size: 12px; margin: 0;">No developer deliverables pending review right now.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Outside Left-Aligned Pagination -->
@if(method_exists($pendingApprovals, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $pendingApprovals->links() }}
</div>
@endif

<!-- Modal 1: Quick Assign Task -->
<div id="quickAssignModal" style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 14px; max-width: 580px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);">
        <div style="padding: 16px 20px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #FAFAFA; border-radius: 14px 14px 0 0;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 34px; height: 34px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700; color: #0F172A; margin: 0;">Assign Sprint Task</h3>
                    <span style="font-size: 11.5px; color: #64748B;">Assign deliverables to Backend, Frontend, or QA team</span>
                </div>
            </div>
            <button type="button" onclick="closeQuickAssignModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.tasks.quickAssign') }}" style="padding: 20px;">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">
                        Project <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="project_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF;">
                        @foreach($projects as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->client->name ?? 'Direct' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                        <label style="font-size: 11.5px; font-weight: 600; color: #334155; margin: 0;">
                            Assign Developer <span style="color: #EF4444;">*</span>
                        </label>
                        <button type="button" onclick="openInlineAddDevModal()" style="background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 5px; color: #4F46E5; font-size: 10.5px; font-weight: 700; padding: 1px 6px; cursor: pointer;">
                            + New Staff
                        </button>
                    </div>
                    <select name="assigned_to" id="task_assigned_to_select" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF;">
                        @foreach($developers as $d)
                            <option value="{{ $d->id }}">
                                {{ $d->name }} ({{ ucwords(str_replace('_', ' ', $d->role)) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">
                    Task Title <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="title" placeholder="e.g. Build Payment Gateway Webhook verification" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">
                    Requirements / Notes
                </label>
                <textarea name="description" rows="2" placeholder="Implementation details or endpoint specifications..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px;"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Priority</label>
                    <select name="priority" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF;">
                        <option value="LOW">Low</option>
                        <option value="MEDIUM" selected>Medium</option>
                        <option value="HIGH">High</option>
                        <option value="URGENT">Urgent</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Est. Hours</label>
                    <input type="number" step="0.5" name="estimated_hours" value="8" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px;">
                </div>

                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Due Date <span style="color: #EF4444;">*</span></label>
                    <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+5 days')) }}" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 10px; font-size: 12.5px;">
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; border-top: 1px solid #E2E8F0; padding-top: 14px;">
                <button type="button" onclick="closeQuickAssignModal()" style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; border-radius: 7px; padding: 8px 14px; font-size: 12px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #4F46E5; color: #FFFFFF; border: none; border-radius: 7px; padding: 8px 18px; font-size: 12px; font-weight: 700; cursor: pointer;">
                    Assign Task Now
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Inline Add Developer Staff -->
<div id="inlineAddDevModal" style="display: none; position: fixed; inset: 0; z-index: 100000; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 14px; max-width: 480px; width: 100%; box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2); overflow: hidden;">
        <div style="padding: 14px 18px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #FAFAFA;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <div style="width: 30px; height: 30px; border-radius: 7px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0;">Add Developer Staff</h3>
                    <span style="font-size: 11px; color: #64748B;">Instantly create and select for task</span>
                </div>
            </div>
            <button type="button" onclick="closeInlineAddDevModal()" style="background: none; border: none; font-size: 16px; color: #94A3B8; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="inlineDevForm" onsubmit="submitInlineDev(event)" style="padding: 18px;">
            <div id="inlineDevError" style="display: none; margin-bottom: 12px; padding: 8px 12px; background: #FEF2F2; border: 1px solid #FCA5A5; color: #DC2626; border-radius: 7px; font-size: 11.5px;"></div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Name <span style="color: #EF4444;">*</span></label>
                <input type="text" id="inline_dev_name" required placeholder="e.g. Aravind Kumar" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 12px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Email <span style="color: #EF4444;">*</span></label>
                    <input type="email" id="inline_dev_email" required placeholder="e.g. aravind@doxaos.local" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 12px;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Phone <span style="color: #EF4444;">*</span></label>
                    <input type="tel" id="inline_dev_phone" required placeholder="e.g. +91 98401 98765" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 12px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Role <span style="color: #EF4444;">*</span></label>
                    <select id="inline_dev_role" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 12px; background: #FFFFFF;">
                        <option value="backend_staff">Backend Developer Staff</option>
                        <option value="frontend_staff">Frontend Developer Staff</option>
                        <option value="testing_staff">Testing / QA Staff</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">Password</label>
                    <input type="text" id="inline_dev_password" value="Admin123" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 12px;">
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; border-top: 1px solid #E2E8F0; padding-top: 12px;">
                <button type="button" onclick="closeInlineAddDevModal()" style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 14px; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" id="inlineDevSubmitBtn" style="background: #4F46E5; color: #FFFFFF; border: none; border-radius: 7px; padding: 7px 16px; font-size: 11.5px; font-weight: 700; cursor: pointer;">
                    Create &amp; Select
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openQuickAssignModal() {
    const modal = document.getElementById('quickAssignModal');
    if (modal) modal.style.display = 'flex';
}

function closeQuickAssignModal() {
    const modal = document.getElementById('quickAssignModal');
    if (modal) modal.style.display = 'none';
}

function openInlineAddDevModal() {
    const modal = document.getElementById('inlineAddDevModal');
    if (modal) modal.style.display = 'flex';
}

function closeInlineAddDevModal() {
    const modal = document.getElementById('inlineAddDevModal');
    if (modal) modal.style.display = 'none';
}

function submitInlineDev(e) {
    e.preventDefault();
    const btn = document.getElementById('inlineDevSubmitBtn');
    const errDiv = document.getElementById('inlineDevError');
    btn.disabled = true;
    btn.innerText = 'Creating...';
    errDiv.style.display = 'none';

    const roleVal = document.getElementById('inline_dev_role').value;
    let deptVal = 'Backend Development';
    if (roleVal.includes('frontend')) deptVal = 'Frontend Development';
    if (roleVal.includes('testing')) deptVal = 'QA & Testing';

    fetch("{{ route('admin.roles.storeStaff') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            name: document.getElementById('inline_dev_name').value,
            email: document.getElementById('inline_dev_email').value,
            phone: document.getElementById('inline_dev_phone').value,
            role: roleVal,
            password: document.getElementById('inline_dev_password').value,
            department: deptVal
        })
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        btn.innerText = 'Create & Select';
        if (data.status === 'success' && data.user) {
            const select = document.getElementById('task_assigned_to_select');
            const opt = document.createElement('option');
            opt.value = data.user.id;
            opt.textContent = `${data.user.name} (${data.user.role_label})`;
            opt.selected = true;
            select.appendChild(opt);
            closeInlineAddDevModal();
            if (window.showToast) {
                window.showToast(`Staff ${data.user.name} added!`, 'success', 3000);
            }
        } else {
            errDiv.style.display = 'block';
            errDiv.innerText = data.message || 'Failed to create staff. Check email/phone uniqueness.';
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerText = 'Create & Select';
        errDiv.style.display = 'block';
        errDiv.innerText = 'Error connecting to server.';
    });
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeInlineAddDevModal();
        closeQuickAssignModal();
    }
});
</script>
@endsection
