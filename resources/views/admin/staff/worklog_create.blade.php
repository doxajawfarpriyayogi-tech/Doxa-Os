@extends('layouts.admin')

@section('title', 'Daily Work Submission')

@section('content')
<style>
/* Zero Horizontal Scroll Enforcement */
.content-body, .main-wrapper, .app-container {
    overflow-x: hidden !important;
    max-width: 100vw !important;
}
.doxa-table-container {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
    box-sizing: border-box !important;
}
.table-responsive-wrapper {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
    scrollbar-width: none !important;
}
.table-responsive-wrapper::-webkit-scrollbar {
    display: none !important;
}

.worklog-table {
    width: 100% !important;
    table-layout: fixed !important;
    border-collapse: collapse !important;
}
.worklog-table th, .worklog-table td {
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    padding: 12px 14px !important;
    vertical-align: middle !important;
}
.worklog-table th {
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.05em !important;
    color: #64748B !important;
    background: #F8FAFC !important;
    border-bottom: 1px solid #E2E8F0 !important;
    text-transform: uppercase !important;
}
.worklog-table td {
    font-size: 12.5px !important;
    border-bottom: 1px solid #F1F5F9 !important;
    color: #334155 !important;
}
.worklog-table tr:hover td {
    background: rgba(248, 250, 252, 0.8) !important;
}

/* Modal Form Styles */
.form-label-custom {
    font-size: 11.5px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    margin-bottom: 4px !important;
    letter-spacing: 0.02em;
    display: block;
}
.form-select-custom, .form-control-custom, .form-textarea-custom {
    width: 100% !important;
    font-size: 12.5px !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 8px !important;
    padding: 8px 12px !important;
    background: #FFFFFF !important;
    color: #0F172A !important;
    outline: none !important;
    box-sizing: border-box !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
}
.form-select-custom:focus, .form-control-custom:focus, .form-textarea-custom:focus {
    border-color: #2563EB !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
}
.form-textarea-custom {
    resize: vertical;
    font-family: inherit;
    line-height: 1.45;
}
</style>

<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; width: 100%; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12); flex-shrink: 0;">
            <i class="fa-solid fa-cloud-arrow-up"></i>
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                    Daily Work Submission
                </h1>
                @if($submittedToday)
                    <span style="background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-check"></i> Filed Today
                    </span>
                @else
                    <span style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-lock"></i> Sign-Out Gate Locked
                    </span>
                @endif
            </div>
            <p style="color: #64748B; font-size: 12.5px; margin: 3px 0 0 0;">
                Submit and track daily employee work reports, burndown progress, and sign-out gate
            </p>
        </div>
    </div>

    <!-- Submit Daily Work Action Button -->
    <button type="button" onclick="openSubmitWorkModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; padding: 10px 20px; font-size: 13px; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28); transition: all 0.2s ease; flex-shrink: 0; white-space: nowrap;">
        <i class="fa-solid fa-plus"></i> Submit Daily Work
    </button>
</div>

<!-- Daily Work Submissions Table Card -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-list-check" style="color: #2563EB;"></i> Daily Work Logs
            </h3>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $workLogs->total() ?? count($workLogs) }} Submissions
            </span>
        </div>
        <div style="font-size: 12px; color: #64748B;">
            Verified daily employee work reports and deliverables
        </div>
    </div>

    <div class="table-responsive-wrapper">
        <table class="worklog-table">
            <thead>
                <tr>
                    <th style="width: 11%;">DATE</th>
                    <th style="width: 17%;">EMPLOYEE</th>
                    <th style="width: 25%;">TASK &amp; PROJECT</th>
                    <th style="width: 13%;">PROGRESS</th>
                    <th style="width: 18%;">DELIVERABLES SUMMARY</th>
                    <th style="width: 9%; text-align: center;">STATUS</th>
                    <th style="width: 7%; text-align: right;">ACTION</th>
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
                            <div style="width: 28px; height: 28px; border-radius: 8px; background: #EEF2FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0;">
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
                                <span style="background: #F1F5F9; color: #475569; font-size: 10.5px; font-weight: 600; padding: 1px 7px; border-radius: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 150px;">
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
                    <td style="text-align: right;">
                        <button type="button" onclick="viewWorkLogDetails({{ json_encode([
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
                            'media_url' => ($log->media && $log->media->first()) ? asset('storage/' . $log->media->first()->file_path_or_url) : null,
                            'media_type' => ($log->media && $log->media->first()) ? $log->media->first()->media_type : null,
                            'staging_url' => ($log->media && $log->media->where('media_type', 'STAGING_LINK')->first()) ? $log->media->where('media_type', 'STAGING_LINK')->first()->file_path_or_url : null
                        ]) }})" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #DBEAFE; color: #2563EB; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="View Full Report" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fa-solid fa-eye" style="font-size: 12px;"></i>
                        </button>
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
<div class="doxa-table-pagination-outside" style="margin-bottom: 24px;">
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
                <!-- Row 1: Task Selection & Date -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom" for="task_id">Assigned Task <span style="color: #EF4444;">*</span></label>
                        <select name="task_id" id="task_id" class="form-select-custom" required>
                            <option value="">-- Select Task --</option>
                            @foreach($assignedTasks as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->title }} ({{ $t->project->name ?? 'General' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom" for="work_date">Work Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="work_date" id="work_date" class="form-control-custom font-mono" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <!-- Row 2: Progress Completion Slider -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label class="form-label-custom" style="margin-bottom: 0;">Task Completion Progress</label>
                        <span id="modal-pct-val" style="font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 800; color: #2563EB; background: #EEF2FF; padding: 2px 10px; border-radius: 6px; border: 1px solid #DBEAFE;">75%</span>
                    </div>
                    <input type="range" name="completion_pct" min="0" max="100" value="75" style="width: 100%; accent-color: #2563EB; height: 6px; cursor: pointer;" oninput="document.getElementById('modal-pct-val').innerText = this.value + '%'">
                    <span style="font-size: 11px; color: #64748B; display: block; margin-top: 4px;">Updates project velocity and burndown progress for your team lead.</span>
                </div>

                <!-- Row 3: Proof Upload & Demo URL -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Upload Proof (Screenshot / Video)</label>
                        <select name="media_type" class="form-select-custom" style="margin-bottom: 6px;">
                            <option value="SCREENSHOT">Screenshot Image</option>
                            <option value="VIDEO_WALKTHROUGH">Video Demo Walkthrough</option>
                        </select>
                        <input type="file" name="media_file" class="form-control-custom" style="padding: 5px 8px; font-size: 11.5px;">
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom" for="staging_url">Staging / Demo URL</label>
                        <input type="url" name="staging_url" id="staging_url" class="form-control-custom font-mono" placeholder="https://staging.client.com or Loom link">
                        <span style="font-size: 11px; color: #94A3B8; margin-top: 3px; display: block;">Optional live link to verify deliverables</span>
                    </div>
                </div>

                <!-- Row 4: 1. Completed Work Deliverables -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="completed_summary">1. Completed Work Deliverables <span style="color: #EF4444;">*</span></label>
                    <textarea name="completed_summary" id="completed_summary" class="form-textarea-custom" rows="3" placeholder="Bullet points of features built, bugs resolved, designs prepared, or documents finished today..." maxlength="1000" required></textarea>
                </div>

                <!-- Row 5: 2. Blockers / Pending -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="pending_summary">2. Blockers / In-Progress <span style="color: #EF4444;">*</span></label>
                    <textarea name="pending_summary" id="pending_summary" class="form-textarea-custom" rows="2" placeholder="Any blockers, API delays, design clarifications needed from management, or pending code reviews..." maxlength="500" required></textarea>
                </div>

                <!-- Row 6: 3. Tomorrow's Target -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="tomorrow_plan">3. Tomorrow's Target <span style="color: #EF4444;">*</span></label>
                    <textarea name="tomorrow_plan" id="tomorrow_plan" class="form-textarea-custom" rows="2" placeholder="Action items and priority milestones targeted for the next work day..." maxlength="500" required></textarea>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeSubmitWorkModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer; font-size: 12.5px;">
                    Cancel
                </button>
                <button type="submit" class="btn-dark-pill" style="padding: 10px 22px; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28); font-size: 12.5px;">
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

        <div style="display: flex; justify-content: flex-end; padding: 14px 24px; border-top: 1px solid #F1F5F9; background: #F8FAFC;">
            <button type="button" onclick="closeViewWorkLogModal()" style="padding: 8px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer; font-size: 12.5px;">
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
</script>
@endsection
