@extends('layouts.admin')

@section('title', 'Submit Daily Work Report')

@section('content')
<style>
.form-label-custom {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    margin-bottom: 3px !important;
    letter-spacing: 0.02em;
}
.form-card-title {
    font-size: 13px !important;
    font-weight: 700 !important;
}
.form-main-title {
    font-size: 17px !important;
    font-weight: 800 !important;
}
.form-select-custom, .form-control-custom, .form-textarea-custom {
    font-size: 12px !important;
}
.form-select-custom option {
    font-size: 11.5px !important;
    padding: 4px 8px;
}
</style>

<!-- Page Header -->
<div class="form-page-header" style="margin-bottom: 18px;">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #FFFBEB; color: #D97706; border-color: #FDE68A; width: 42px; height: 42px; font-size: 18px;">
            <i class="fa-solid fa-cloud-arrow-up"></i>
        </div>
        <div class="form-title-wrap">
            <div class="form-title-row">
                <h1 class="form-main-title">Daily Work Report</h1>
                @if($submittedToday)
                    <span class="edit-mode-pill" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; font-size: 11px;">
                        <i class="fa-solid fa-check"></i> Filed Today
                    </span>
                @else
                    <span class="edit-mode-pill" style="background: #FEF2F2; color: #DC2626; border-color: #FECACA; font-size: 11px;">
                        <i class="fa-solid fa-lock"></i> Sign-Out Gate Locked
                    </span>
                @endif
            </div>
            <span class="form-sub-link" style="color: #64748B; font-size: 11.5px; text-decoration: none !important;">Submit your daily work summary before logging out.</span>
        </div>
    </div>
    <div class="form-header-actions">
        <button type="button" class="btn-form-submit" onclick="document.getElementById('worklogForm').submit()" style="font-size: 12.5px; padding: 9px 18px;">
            <i class="fa-solid fa-lock-open"></i> Submit Work &amp; Unlock Logout
        </button>
    </div>
</div>

<form method="POST" action="{{ route('admin.staff.worklog.store') }}" enctype="multipart/form-data" id="worklogForm">
    @csrf

    <!-- 3-Column Top Grid -->
    <div class="form-3col-grid">
        <!-- Column 1: Active Task & Date -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h3 class="form-card-title">Task &amp; Date</h3>
            </div>
            <div class="form-card-body">
                <!-- Task Selection -->
                <div class="form-group-custom">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <label class="form-label-custom" for="task_id">Task <span class="required-star">*</span></label>
                        <a href="{{ route('admin.tasks.approvals') }}" style="font-size: 10.5px; color: #4F46E5; font-weight: 700; text-decoration: none;">
                            + Assign
                        </a>
                    </div>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-tasks input-icon-left"></i>
                        <select name="task_id" id="task_id" class="form-select-custom" required style="font-size: 12px;">
                            <option value="">-- Select Task --</option>
                            @foreach($assignedTasks as $t)
                                <option value="{{ $t->id }}" title="{{ $t->title }} ({{ $t->project->name ?? 'General' }})">
                                    {{ \Illuminate\Support\Str::limit($t->title, 24) }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Work Date -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="work_date">Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" name="work_date" id="work_date" class="form-control-custom" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Completion Progress -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h3 class="form-card-title">Task Progress</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <label class="form-label-custom">Estimated Progress</label>
                        <span id="pct-val" style="font-family: 'JetBrains Mono', monospace; font-size: 13.5px; font-weight: 800; color: #4F46E5; background: #EEF2FF; padding: 2px 8px; border-radius: 6px;">75%</span>
                    </div>
                    <input type="range" name="completion_pct" min="0" max="100" value="75" style="width: 100%; accent-color: #4F46E5; height: 6px; cursor: pointer; margin-top: 10px;" oninput="document.getElementById('pct-val').innerText = this.value + '%'">
                </div>

                <div class="form-info-card-blue" style="margin-top: 12px; font-size: 11.5px; padding: 8px 12px;">
                    <i class="fa-solid fa-circle-info form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        Progress percentage updates your team lead's real-time burndown chart.
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Proof Media & URL -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-paperclip"></i>
                </div>
                <h3 class="form-card-title">Proof &amp; Staging</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom">Upload Proof</label>
                    <div class="select-with-icon-wrap" style="margin-bottom: 8px;">
                        <select name="media_type" class="form-select-custom no-icon">
                            <option value="SCREENSHOT">Screenshot Image</option>
                            <option value="VIDEO_WALKTHROUGH">Video Demo Walkthrough</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                    <input type="file" name="media_file" class="form-control-custom no-icon">
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="staging_url">Staging / Demo URL</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-link input-icon-left"></i>
                        <input type="url" name="staging_url" id="staging_url" class="form-control-custom" placeholder="https://staging.client.com or Loom video">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Card: Daily Summary Breakdown -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header">
            <div class="form-card-icon">
                <i class="fa-solid fa-file-pen"></i>
            </div>
            <h3 class="form-card-title">Work Summary Deliverables</h3>
        </div>
        <div class="form-card-body" style="gap: 16px;">
            <!-- Question 1 -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="completed_summary">1. Completed Work *</label>
                <div class="textarea-counter-wrap">
                    <textarea name="completed_summary" id="completed_summary" class="form-textarea-custom" rows="3" placeholder="Bullet points of what you built, fixed, reviewed or designed today..." maxlength="1000" oninput="document.getElementById('q1Count').innerText = this.value.length + ' / 1000'" required></textarea>
                    <span class="char-counter-text" id="q1Count" style="font-size: 11px;">0 / 1000</span>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="pending_summary">2. Blockers / Pending *</label>
                <div class="textarea-counter-wrap">
                    <textarea name="pending_summary" id="pending_summary" class="form-textarea-custom" rows="2" placeholder="Any blockers, external API errors, design clarifications needed from PM..." maxlength="500" oninput="document.getElementById('q2Count').innerText = this.value.length + ' / 500'" required></textarea>
                    <span class="char-counter-text" id="q2Count" style="font-size: 11px;">0 / 500</span>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="tomorrow_plan">3. Tomorrow's Target *</label>
                <div class="textarea-counter-wrap">
                    <textarea name="tomorrow_plan" id="tomorrow_plan" class="form-textarea-custom" rows="2" placeholder="Action items & deliverables targeted for tomorrow..." maxlength="500" oninput="document.getElementById('q3Count').innerText = this.value.length + ' / 500'" required></textarea>
                    <span class="char-counter-text" id="q3Count" style="font-size: 11px;">0 / 500</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.dashboard') }}" class="btn-form-cancel" style="font-size: 12.5px; padding: 9px 18px;">
            <i class="fa-solid fa-arrow-left"></i> Cancel &amp; Back
        </a>
        <button type="submit" class="btn-form-submit" style="font-size: 12.5px; padding: 9px 18px;">
            <i class="fa-solid fa-lock-open"></i> Submit Work &amp; Unlock Logout
        </button>
    </div>
</form>
@endsection
