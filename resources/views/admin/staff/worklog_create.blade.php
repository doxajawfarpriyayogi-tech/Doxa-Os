@extends('layouts.admin')

@section('title', 'Daily Work Submission')

@section('content')
<style>
/* ========================================================
   DAILY WORK SUBMISSIONS - RESPONSIVE LIGHT & DARK THEME ENGINE
   ======================================================== */
.worklog-table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
}
.table-container-header {
    border-bottom: 1px solid #F1F5F9;
    background: #FFFFFF;
}
.table-title-main {
    color: #0F172A;
}
.table-count-badge {
    background: #EEF2FF;
    color: #2563EB;
}

/* Dark Theme Overrides */
html[data-theme="dark"] .worklog-table-card,
html[data-theme="dark"] .doxa-table-container {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
}
html[data-theme="dark"] .table-container-header {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .table-title-main {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .table-header-sub {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .table-count-badge {
    background: rgba(37, 99, 235, 0.2) !important;
    color: #93C5FD !important;
    border: 1px solid rgba(59, 130, 246, 0.35) !important;
}
html[data-theme="dark"] .worklog-header-icon {
    background: rgba(37, 99, 235, 0.2) !important;
    color: #93C5FD !important;
    border: 1px solid rgba(59, 130, 246, 0.35) !important;
}
html[data-theme="dark"] .worklog-table thead tr {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .worklog-table th {
    background: rgba(24, 29, 41, 0.98) !important;
    color: #94A3B8 !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .worklog-table tbody tr {
    background: transparent !important;
    border-bottom: 1px solid #1E293B !important;
}
html[data-theme="dark"] .worklog-table tbody tr:hover td {
    background: rgba(99, 102, 241, 0.08) !important;
}
html[data-theme="dark"] .worklog-table td {
    color: #CBD5E1 !important;
    border-bottom: 1px solid #1E293B !important;
}
html[data-theme="dark"] .worklog-user-avatar {
    background: rgba(37, 99, 235, 0.2) !important;
    color: #93C5FD !important;
    border: 1px solid rgba(59, 130, 246, 0.35) !important;
}
html[data-theme="dark"] .worklog-project-pill {
    background: #1E293B !important;
    color: #CBD5E1 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .worklog-action-btn {
    background: #1E293B !important;
    border: 1px solid #334155 !important;
    color: #93C5FD !important;
}
html[data-theme="dark"] .worklog-action-btn:hover {
    background: rgba(99, 102, 241, 0.25) !important;
    border-color: #6366F1 !important;
    color: #A5B4FC !important;
}

/* Modals in Dark Theme */
html[data-theme="dark"] #submitWorkModal > div,
html[data-theme="dark"] #viewWorkLogModal > div {
    background: #12161F !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7) !important;
}
html[data-theme="dark"] #submitWorkModal [style*="background: #FFFFFF"],
html[data-theme="dark"] #submitWorkModal [style*="background:#FFFFFF"],
html[data-theme="dark"] #viewWorkLogModal [style*="background: #FFFFFF"],
html[data-theme="dark"] #viewWorkLogModal [style*="background:#FFFFFF"] {
    background: #181D29 !important;
}
html[data-theme="dark"] #submitWorkModal [style*="border-bottom: 1px solid #F1F5F9"],
html[data-theme="dark"] #viewWorkLogModal [style*="border-bottom: 1px solid #F1F5F9"],
html[data-theme="dark"] #submitWorkModal [style*="border-top: 1px solid #F1F5F9"],
html[data-theme="dark"] #viewWorkLogModal [style*="border-top: 1px solid #F1F5F9"] {
    border-color: #232938 !important;
}
html[data-theme="dark"] #submitWorkModal [style*="background: #F8FAFC"],
html[data-theme="dark"] #viewWorkLogModal [style*="background: #F8FAFC"] {
    background: #141923 !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] #submitWorkModal h3,
html[data-theme="dark"] #viewWorkLogModal h3 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #submitWorkModal .form-label-custom,
html[data-theme="dark"] #viewWorkLogModal label {
    color: #CBD5E1 !important;
}
html[data-theme="dark"] #submitWorkModal .form-control-custom,
html[data-theme="dark"] #submitWorkModal .form-select-custom,
html[data-theme="dark"] #submitWorkModal .form-textarea-custom {
    background: #181D29 !important;
    border-color: #2D3448 !important;
    color: #E8EAED !important;
}
html[data-theme="dark"] #view_modal_task {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #view_modal_project {
    color: #94A3B8 !important;
}
html[data-theme="dark"] #modal-pct-val {
    background: rgba(37, 99, 235, 0.2) !important;
    border-color: rgba(59, 130, 246, 0.35) !important;
    color: #93C5FD !important;
}
html[data-theme="dark"] #view_modal_completed {
    background: rgba(16, 185, 129, 0.12) !important;
    border: 1px solid rgba(16, 185, 129, 0.3) !important;
    color: #6EE7B7 !important;
}
html[data-theme="dark"] #view_modal_pending {
    background: rgba(245, 158, 11, 0.12) !important;
    border: 1px solid rgba(245, 158, 11, 0.3) !important;
    color: #FCD34D !important;
}
html[data-theme="dark"] #view_modal_tomorrow {
    background: rgba(59, 130, 246, 0.12) !important;
    border: 1px solid rgba(59, 130, 246, 0.3) !important;
    color: #93C5FD !important;
}
</style>

<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; width: 100%; gap: 12px; flex-wrap: wrap;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div class="worklog-header-icon" style="width: 44px; height: 44px; border-radius: 12px; background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12); flex-shrink: 0;">
            <i class="fa-solid fa-cloud-arrow-up"></i>
        </div>
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 19px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Daily Work Submission
            </h1>
            <p style="color: #64748B; font-size: 12.5px; margin: 3px 0 0 0;">
                Submit and track daily employee work reports, burndown progress, and sign-out gate
            </p>
        </div>
    </div>

    <!-- Actions (Badge & Submit Button aligned Right) -->
    <div style="display: flex; align-items: center; gap: 8px; margin-left: auto; justify-content: flex-end; flex-wrap: wrap;">
        @if($submittedToday)
            <span class="badge-pill" style="background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; font-size: 11.5px; font-weight: 700; padding: 6px 12px; border-radius: 999px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; min-height: 32px; box-sizing: border-box;">
                <i class="fa-solid fa-check"></i> Filed Today
            </span>
        @else
            <span class="badge-pill" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-size: 11.5px; font-weight: 700; padding: 6px 12px; border-radius: 999px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; min-height: 32px; box-sizing: border-box;">
                <i class="fa-solid fa-lock"></i> Gate Locked
            </span>
        @endif

        <button type="button" onclick="openSubmitWorkModal()" class="btn-dark-pill worklog-header-btn" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; padding: 6px 14px; font-size: 12px; min-height: 32px; font-weight: 700; border-radius: 999px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28); white-space: nowrap;">
            <i class="fa-solid fa-plus"></i> Submit Work
        </button>
    </div>
</div>

<!-- Daily Work Submissions Table Card -->
<div class="doxa-table-container worklog-table-card">
    <div class="table-container-header" style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 class="table-title-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-list-check" style="color: #2563EB;"></i> Daily Work Logs
            </h3>
            <span class="badge-pill badge-pill-slate table-count-badge" style="font-size: 11px;">
                {{ $workLogs->total() ?? count($workLogs) }} Submissions
            </span>
        </div>
        <div class="table-header-sub" style="font-size: 12px; color: #64748B;">
            Verified daily employee work reports and deliverables
        </div>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table worklog-table">
            <thead>
                <tr class="staff-thead-tr">
                    <th style="width: 12%;">DATE</th>
                    <th style="width: 17%;">EMPLOYEE</th>
                    <th style="width: 23%;">TASK &amp; PROJECT</th>
                    <th style="width: 12%;">PROGRESS</th>
                    <th style="width: 19%;">DELIVERABLES SUMMARY</th>
                    <th style="width: 8%; text-align: center;">STATUS</th>
                    <th style="width: 105px; min-width: 105px; text-align: right; white-space: nowrap; overflow: visible !important; text-overflow: clip !important;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workLogs as $log)
                <tr>
                    <!-- Date -->
                    <td>
                        <div style="font-weight: 700; color: #0F172A; font-family: 'JetBrains Mono', monospace; font-size: 12px;">
                            {{ \Carbon\Carbon::parse($log->work_date)->format('d M Y') }}
                        </div>
                        <div style="font-size: 11px; color: #64748B;">
                            {{ \Carbon\Carbon::parse($log->work_date)->format('l') }}
                        </div>
                    </td>

                    <!-- Employee -->
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div class="worklog-user-avatar" style="width: 28px; height: 28px; border-radius: 8px; background: #EEF2FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0;">
                                {{ strtoupper(substr($log->user->name ?? 'U', 0, 2)) }}
                            </div>
                            <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <strong style="color: #0F172A; font-size: 12.5px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $log->user->name ?? 'Staff User' }}</strong>
                                <span style="font-size: 11px; color: #64748B; text-transform: capitalize;">{{ str_replace('_', ' ', $log->user->role ?? 'Employee') }}</span>
                            </div>
                        </div>
                    </td>

                    <!-- Task & Project -->
                    <td>
                        <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <strong style="color: #1E293B; font-size: 12.5px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $log->task->title ?? 'General Daily Task' }}">
                                {{ $log->task->title ?? 'General Daily Task' }}
                            </strong>
                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                <span class="worklog-project-pill" style="background: #F1F5F9; color: #475569; font-size: 10.5px; font-weight: 600; padding: 1px 7px; border-radius: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 150px;">
                                    {{ $log->task->project->name ?? 'Doxa System' }}
                                </span>
                                @if($log->media && $log->media->count() > 0)
                                    <span style="color: #2563EB; font-size: 11px;" title="Proof Media Attached">
                                        <i class="fa-solid fa-paperclip"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- Progress -->
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="flex: 1; height: 6px; background: #E2E8F0; border-radius: 9999px; overflow: hidden;">
                                <div style="width: {{ min(100, max(0, $log->completion_pct)) }}%; height: 100%; background: {{ $log->completion_pct >= 100 ? '#10B981' : ($log->completion_pct >= 50 ? '#2563EB' : '#F59E0B') }}; border-radius: 9999px;"></div>
                            </div>
                            <span class="font-mono" style="font-size: 12px; font-weight: 700; color: #0F172A; min-width: 36px; text-align: right;">
                                {{ $log->completion_pct }}%
                            </span>
                        </div>
                    </td>

                    <!-- Completed Work Preview -->
                    <td>
                        <span style="color: #475569; font-size: 12px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $log->completed_summary }}">
                            {{ \Illuminate\Support\Str::limit($log->completed_summary, 45) }}
                        </span>
                    </td>

                    <!-- Status -->
                    <td style="text-align: center;">
                        @if($log->status === 'APPROVED')
                            <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 9999px; display: inline-block;">
                                Approved
                            </span>
                        @elseif($log->status === 'REWORK')
                            <span style="background: #FFE4E6; color: #E11D48; font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 9999px; display: inline-block;">
                                Rework
                            </span>
                        @else
                            <span style="background: #FEF3C7; color: #D97706; font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 9999px; display: inline-block;">
                                Submitted
                            </span>
                        @endif
                    </td>

                    <!-- Action -->
                    <td style="text-align: right; white-space: nowrap;">
                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px;">
                            <button type="button" class="worklog-action-btn" onclick="viewWorkLogDetails({{ json_encode([
                                'id' => $log->id,
                                'date' => \Carbon\Carbon::parse($log->work_date)->format('d M Y (l)'),
                                'employee' => $log->user->name ?? 'Staff',
                                'role' => ucwords(str_replace('_', ' ', $log->user->role ?? 'Employee')),
                                'task' => $log->task->title ?? 'General Task',
                                'project' => $log->task->project->name ?? 'General',
                                'progress' => $log->completion_pct,
                                'completed' => $log->completed_summary,
                                'pending' => $log->pending_summary,
                                'tomorrow' => $log->tomorrow_plan,
                                'status' => $log->status,
                                'delete_url' => route('admin.staff.worklog.destroy', $log->id),
                                'can_delete' => (auth()->id() === $log->user_id || auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead()),
                                'media_url' => ($log->media && $log->media->first()) ? asset('storage/' . $log->media->first()->file_path_or_url) : null,
                                'media_type' => ($log->media && $log->media->first()) ? $log->media->first()->media_type : null,
                                'staging_url' => ($log->media && $log->media->where('media_type', 'STAGING_LINK')->first()) ? $log->media->where('media_type', 'STAGING_LINK')->first()->file_path_or_url : null
                            ]) }})" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #DBEAFE; color: #2563EB; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="View Full Report">
                                <i class="fa-solid fa-file-lines" style="font-size: 12px;"></i>
                            </button>

                            @if(auth()->id() === $log->user_id || auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
                            <form method="POST" action="{{ route('admin.staff.worklog.destroy', $log->id) }}" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this work log submission?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-icon" style="width: 32px; height: 32px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Delete Work Submission">
                                    <i class="fa-solid fa-trash-can" style="font-size: 11.5px;"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row" style="text-align: center; padding: 40px 20px;">
                        <i class="fa-regular fa-folder-open" style="font-size: 32px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        <span style="font-size: 13.5px; font-weight: 600; color: #64748B;">No daily work submissions filed yet.</span>
                        <div style="margin-top: 10px;">
                            <button type="button" onclick="openSubmitWorkModal()" style="font-size: 12px; color: #2563EB; background: none; border: none; font-weight: 700; cursor: pointer; text-decoration: underline;">
                                + Submit your daily work now
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($workLogs, 'links'))
<div class="doxa-table-pagination-outside" style="margin-bottom: 12px;">
    {{ $workLogs->links() }}
</div>
@endif

<!-- ============================================================ -->
<!-- SUBMIT WORK LOG MODAL (Form Popup)                          -->
<!-- ============================================================ -->
<div id="submitWorkModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 660px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <!-- Modal Header -->
        <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Submit Daily Work Report</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Record your daily progress, deliverables, and unlock sign-out</p>
                </div>
            </div>
            <button type="button" onclick="closeSubmitWorkModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form method="POST" action="{{ route('admin.staff.worklog.store') }}" enctype="multipart/form-data" id="worklogForm" style="padding: 22px 24px; max-height: 82vh; overflow-y: auto;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 16px;">
                @if($assignedTasks->isEmpty())
                    <div style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; padding: 12px 16px; display: flex; align-items: flex-start; gap: 10px; font-size: 12.5px; color: #92400E;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px; color: #D97706; margin-top: 2px;"></i>
                        <div>
                            <strong>No Active Tasks Assigned:</strong> You do not currently have any active sprint tasks assigned directly to you. Please contact your Team Head or Project Manager to assign you a task before submitting your daily report.
                        </div>
                    </div>
                @endif

                <!-- Row 1: Task Selection & Date -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom" for="task_id">Assigned Task <span style="color: #EF4444;">*</span></label>
                        <select name="task_id" id="task_id" class="form-select-custom" required {{ $assignedTasks->isEmpty() ? 'disabled' : '' }}>
                            <option value="">-- Select Task --</option>
                            @forelse($assignedTasks->groupBy(fn($t) => $t->project->name ?? 'Assigned Sprint Tasks') as $projectName => $tasks)
                                <optgroup label="📁 {{ $projectName }}">
                                    @foreach($tasks as $t)
                                        <option value="{{ $t->id }}" {{ old('task_id') == $t->id ? 'selected' : '' }}>
                                            {{ $t->title }} ({{ $t->status }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @empty
                                <option value="" disabled>⚠️ No active tasks assigned to you</option>
                            @endforelse
                        </select>
                        @error('task_id')
                            <div style="color: #DC2626; font-size: 11.5px; font-weight: 700; margin-top: 4px;">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom" for="work_date">Work Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="work_date" id="work_date" class="form-control-custom font-mono" value="{{ old('work_date', date('Y-m-d')) }}" required>
                        @error('work_date')
                            <div style="color: #DC2626; font-size: 11.5px; font-weight: 700; margin-top: 4px;">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Progress Completion Slider -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label class="form-label-custom" style="margin-bottom: 0;">Task Completion Progress</label>
                        <span id="modal-pct-val" style="font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 800; color: #2563EB; background: #EEF2FF; padding: 2px 10px; border-radius: 6px; border: 1px solid #DBEAFE;">{{ old('completion_pct', '75') }}%</span>
                    </div>
                    <input type="range" name="completion_pct" id="completion_pct" min="0" max="100" value="{{ old('completion_pct', '75') }}" style="width: 100%; accent-color: #2563EB; height: 6px; cursor: pointer;" oninput="document.getElementById('modal-pct-val').innerText = this.value + '%'">
                    <span style="font-size: 11px; color: #64748B; display: block; margin-top: 4px;">Updates project velocity and burndown progress for your team lead.</span>
                </div>

                <!-- Row 3: Proof Upload & Demo URL -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Upload Proof (Screenshot / Video)</label>
                        <select name="media_type" class="form-select-custom" style="margin-bottom: 6px;">
                            <option value="SCREENSHOT" {{ old('media_type') === 'SCREENSHOT' ? 'selected' : '' }}>Screenshot Image</option>
                            <option value="VIDEO_WALKTHROUGH" {{ old('media_type') === 'VIDEO_WALKTHROUGH' ? 'selected' : '' }}>Video Demo Walkthrough</option>
                        </select>
                        <input type="file" name="media_file" class="form-control-custom" style="padding: 5px 8px; font-size: 11.5px;">
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom" for="staging_url">Staging / Demo URL</label>
                        <input type="url" name="staging_url" id="staging_url" class="form-control-custom font-mono" placeholder="https://staging.client.com or Loom link" value="{{ old('staging_url') }}">
                        <span style="font-size: 11px; color: #94A3B8; margin-top: 3px; display: block;">Optional live link to verify deliverables</span>
                    </div>
                </div>

                <!-- Row 4: 1. Completed Work Deliverables -->
                <div class="form-group-custom">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label class="form-label-custom" for="completed_summary" style="margin-bottom: 0;">1. Completed Work Deliverables <span style="color: #EF4444;">*</span></label>
                        <span id="completed_summary_counter" style="font-size: 11px; font-weight: 700; color: #DC2626; background: #FEF2F2; padding: 2px 8px; border-radius: 6px; border: 1px solid #FECACA; display: inline-flex; align-items: center; gap: 4px;">
                            <span id="completed_char_num">0</span> / 10 min chars
                        </span>
                    </div>
                    <textarea name="completed_summary" id="completed_summary" class="form-textarea-custom" rows="3" placeholder="Bullet points of features built, bugs resolved, designs prepared, or documents finished today..." maxlength="1000" required style="transition: border-color 0.2s, box-shadow 0.2s;">{{ old('completed_summary') }}</textarea>
                    
                    <div id="completed_summary_error" style="display: none; color: #DC2626; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px; padding: 7px 12px; font-size: 12px; font-weight: 700; margin-top: 6px; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span id="completed_summary_error_text">Minimum 10 characters required. Please explain your completed work.</span>
                    </div>

                    @error('completed_summary')
                        <div style="color: #DC2626; font-size: 11.5px; font-weight: 700; margin-top: 4px;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Row 5: 2. Blockers / Pending -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="pending_summary">2. Blockers / In-Progress <span style="color: #EF4444;">*</span></label>
                    <textarea name="pending_summary" id="pending_summary" class="form-textarea-custom" rows="2" placeholder="Any blockers, API delays, design clarifications needed from management, or pending code reviews..." maxlength="500" required>{{ old('pending_summary') }}</textarea>
                    @error('pending_summary')
                        <div style="color: #DC2626; font-size: 11.5px; font-weight: 700; margin-top: 4px;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Row 6: 3. Tomorrow's Target -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="tomorrow_plan">3. Tomorrow's Target <span style="color: #EF4444;">*</span></label>
                    <textarea name="tomorrow_plan" id="tomorrow_plan" class="form-textarea-custom" rows="2" placeholder="Action items and priority milestones targeted for the next work day..." maxlength="500" required>{{ old('tomorrow_plan') }}</textarea>
                    @error('tomorrow_plan')
                        <div style="color: #DC2626; font-size: 11.5px; font-weight: 700; margin-top: 4px;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeSubmitWorkModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer; font-size: 12.5px;">
                    Cancel
                </button>
                <button type="submit" class="btn-dark-pill" style="padding: 10px 22px; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28); font-size: 12.5px; {{ $assignedTasks->isEmpty() ? 'opacity: 0.55; cursor: not-allowed;' : '' }}" {{ $assignedTasks->isEmpty() ? 'disabled' : '' }}>
                    <i class="fa-solid fa-lock-open"></i> Submit Work &amp; Unlock Logout
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- VIEW WORK LOG DETAILS MODAL                                  -->
<!-- ============================================================ -->
<div id="viewWorkLogModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 600px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Work Log Deliverables</h3>
                    <p id="view_modal_sub" style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Report Details</p>
                </div>
            </div>
            <button type="button" onclick="closeViewWorkLogModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="padding: 22px 24px; max-height: 80vh; overflow-y: auto; display: flex; flex-direction: column; gap: 16px;">
            <!-- Task & Progress Strip -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px 16px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748B;">Task &amp; Project</span>
                        <div id="view_modal_task" style="font-weight: 800; font-size: 14px; color: #0F172A; margin-top: 2px;"></div>
                        <div id="view_modal_project" style="font-size: 12px; color: #475569; margin-top: 2px;"></div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748B;">Progress</span>
                        <div id="view_modal_pct" style="font-family: 'JetBrains Mono', monospace; font-size: 16px; font-weight: 800; color: #2563EB;"></div>
                    </div>
                </div>
            </div>

            <!-- Completed Work -->
            <div>
                <label style="font-size: 11.5px; font-weight: 700; color: #16A34A; text-transform: uppercase; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                    <i class="fa-solid fa-circle-check"></i> 1. Completed Work
                </label>
                <div id="view_modal_completed" style="background: #F0FDF4; border: 1px solid #DCFCE7; border-radius: 8px; padding: 12px 14px; font-size: 12.5px; color: #15803D; line-height: 1.5; white-space: pre-line;"></div>
            </div>

            <!-- Blockers -->
            <div>
                <label style="font-size: 11.5px; font-weight: 700; color: #D97706; text-transform: uppercase; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> 2. Blockers / In-Progress
                </label>
                <div id="view_modal_pending" style="background: #FFFBEB; border: 1px solid #FEF3C7; border-radius: 8px; padding: 12px 14px; font-size: 12.5px; color: #B45309; line-height: 1.5; white-space: pre-line;"></div>
            </div>

            <!-- Tomorrow's Plan -->
            <div>
                <label style="font-size: 11.5px; font-weight: 700; color: #2563EB; text-transform: uppercase; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                    <i class="fa-solid fa-calendar-arrow-down"></i> 3. Tomorrow's Target
                </label>
                <div id="view_modal_tomorrow" style="background: #EFF6FF; border: 1px solid #DBEAFE; border-radius: 8px; padding: 12px 14px; font-size: 12.5px; color: #1D4ED8; line-height: 1.5; white-space: pre-line;"></div>
            </div>

            <!-- Proof link/media container -->
            <div id="view_modal_proof_wrap" style="display: none; padding-top: 8px; border-top: 1px solid #F1F5F9;">
                <label style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 6px;">
                    Proof &amp; Deliverable Links
                </label>
                <div id="view_modal_proof_content" style="display: flex; gap: 10px; flex-wrap: wrap;"></div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 24px; border-top: 1px solid #F1F5F9; background: #F8FAFC;">
            <div id="view_modal_delete_wrap" style="display: none;">
                <form id="view_modal_delete_form" method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this work log submission?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #FECACA; background: #FEF2F2; color: #DC2626; font-weight: 700; cursor: pointer; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-trash-can"></i> Delete Submission
                    </button>
                </form>
            </div>
            <button type="button" onclick="closeViewWorkLogModal()" style="padding: 8px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer; font-size: 12.5px; margin-left: auto;">
                Close
            </button>
        </div>
    </div>
</div>

<script>
function openSubmitWorkModal() {
    const modal = document.getElementById('submitWorkModal');
    if (modal) modal.style.display = 'flex';
}

function closeSubmitWorkModal() {
    const modal = document.getElementById('submitWorkModal');
    if (modal) modal.style.display = 'none';
}

function viewWorkLogDetails(data) {
    document.getElementById('view_modal_sub').innerText = data.employee + ' • ' + data.date;
    document.getElementById('view_modal_task').innerText = data.task;
    document.getElementById('view_modal_project').innerText = 'Project: ' + data.project;
    document.getElementById('view_modal_pct').innerText = data.progress + '%';
    document.getElementById('view_modal_completed').innerText = data.completed || 'No summary provided.';
    document.getElementById('view_modal_pending').innerText = data.pending || 'None reported.';
    document.getElementById('view_modal_tomorrow').innerText = data.tomorrow || 'None specified.';

    const proofWrap = document.getElementById('view_modal_proof_wrap');
    const proofContent = document.getElementById('view_modal_proof_content');
    proofContent.innerHTML = '';
    let hasProof = false;

    if (data.media_url) {
        hasProof = true;
        const link = document.createElement('a');
        link.href = data.media_url;
        link.target = '_blank';
        link.className = 'btn-dark-pill';
        link.style.cssText = 'background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; padding: 6px 12px; font-size: 12px; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;';
        link.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square"></i> View Uploaded Proof';
        proofContent.appendChild(link);
    }

    if (data.staging_url) {
        hasProof = true;
        const link2 = document.createElement('a');
        link2.href = data.staging_url;
        link2.target = '_blank';
        link2.style.cssText = 'background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; padding: 6px 12px; font-size: 12px; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;';
        link2.innerHTML = '<i class="fa-solid fa-link"></i> Live Staging Demo';
        proofContent.appendChild(link2);
    }

    proofWrap.style.display = hasProof ? 'block' : 'none';

    const delWrap = document.getElementById('view_modal_delete_wrap');
    const delForm = document.getElementById('view_modal_delete_form');
    if (delWrap && delForm) {
        if (data.can_delete && data.delete_url) {
            delForm.action = data.delete_url;
            delWrap.style.display = 'block';
        } else {
            delWrap.style.display = 'none';
        }
    }

    const modal = document.getElementById('viewWorkLogModal');
    if (modal) modal.style.display = 'flex';
}

function closeViewWorkLogModal() {
    const modal = document.getElementById('viewWorkLogModal');
    if (modal) modal.style.display = 'none';
}

// Close modals on outside click
window.addEventListener('click', function(e) {
    const submitModal = document.getElementById('submitWorkModal');
    const viewModal = document.getElementById('viewWorkLogModal');
    if (e.target === submitModal) closeSubmitWorkModal();
    if (e.target === viewModal) closeViewWorkLogModal();
});

// Close modals on Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSubmitWorkModal();
        closeViewWorkLogModal();
    }
});

// Live Character Counter & Inline Validation
const completedTextarea = document.getElementById('completed_summary');
const counterBadge = document.getElementById('completed_summary_counter');
const errorBox = document.getElementById('completed_summary_error');
const errorText = document.getElementById('completed_summary_error_text');
const worklogForm = document.getElementById('worklogForm');

function updateSummaryValidation() {
    if (!completedTextarea) return;
    const len = completedTextarea.value.trim().length;

    if (len >= 10) {
        if (counterBadge) {
            counterBadge.style.color = '#059669';
            counterBadge.style.background = '#ECFDF5';
            counterBadge.style.borderColor = '#A7F3D0';
            counterBadge.innerHTML = '<i class="fa-solid fa-check"></i> <span>' + len + ' chars (Valid)</span>';
        }
        completedTextarea.style.borderColor = '#10B981';
        completedTextarea.style.boxShadow = 'none';
        if (errorBox) errorBox.style.display = 'none';
        return true;
    } else {
        if (counterBadge) {
            counterBadge.style.color = len > 0 ? '#D97706' : '#DC2626';
            counterBadge.style.background = len > 0 ? '#FFFBEB' : '#FEF2F2';
            counterBadge.style.borderColor = len > 0 ? '#FDE68A' : '#FECACA';
            counterBadge.innerHTML = '<span>' + len + ' / 10 min chars</span>';
        }
        return false;
    }
}

if (completedTextarea) {
    completedTextarea.addEventListener('input', updateSummaryValidation);
}

if (worklogForm) {
    worklogForm.addEventListener('submit', function(e) {
        if (!completedTextarea) return;
        const len = completedTextarea.value.trim().length;
        if (len < 10) {
            e.preventDefault();
            e.stopPropagation();

            // Highlight with red border and warning shadow
            completedTextarea.style.borderColor = '#EF4444';
            completedTextarea.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.25)';

            // Display inline error right under the field
            if (errorBox) {
                errorBox.style.display = 'flex';
                if (errorText) {
                    errorText.textContent = len === 0
                        ? '1. Completed Work Deliverables is required (minimum 10 characters).'
                        : 'Only ' + len + ' character(s) entered. Minimum 10 characters required in Completed Work Deliverables!';
                }
            }

            // Scroll & focus directly on this textarea
            completedTextarea.focus();
            completedTextarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        }
    });
}

// If modal is opened, refresh the counter
const origOpenSubmitWorkModal = openSubmitWorkModal;
openSubmitWorkModal = function() {
    origOpenSubmitWorkModal();
    setTimeout(updateSummaryValidation, 50);
};

@if($errors->any())
document.addEventListener('DOMContentLoaded', function() {
    openSubmitWorkModal();
    updateSummaryValidation();
    if (completedTextarea && completedTextarea.value.trim().length < 10) {
        completedTextarea.style.borderColor = '#EF4444';
        completedTextarea.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.25)';
        completedTextarea.focus();
    }
});
@endif
</script>
@endsection
