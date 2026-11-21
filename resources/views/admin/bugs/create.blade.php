@extends('layouts.admin')

@section('title', 'Log New Defect / Bug')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #FEF2F2; color: #EF4444; border-color: #FEE2E2;">
            <i class="fa-solid fa-bug"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Log Defect / Bug Issue</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.bugs.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="button" class="btn-form-submit btn-form-submit-red" onclick="document.getElementById('bugCreateForm').submit()">
            <i class="fa-solid fa-bug"></i> Log Defect
        </button>
    </div>
</div>

<form action="{{ route('admin.bugs.store') }}" method="POST" enctype="multipart/form-data" id="bugCreateForm">
    @csrf

    <!-- 3-Column Top Grid -->
    <div class="form-3col-grid">
        <!-- Column 1: Project & Assignment -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: #FEF2F2; color: #EF4444;">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>
                <h3 class="form-card-title">Project &amp; Developer</h3>
            </div>
            <div class="form-card-body">
                <!-- Select Project -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="project_id">Select Project <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-folder-open input-icon-left"></i>
                        <select name="project_id" id="project_id" class="form-select-custom" required>
                            <option value="">-- Choose Project --</option>
                            @foreach($projects as $p)
                                <option value="{{ $p->id }}" {{ ($selectedProjectId ?? null) == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Assign Developer -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="assigned_to_id">Assign Developer</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user-gear input-icon-left"></i>
                        <select name="assigned_to_id" id="assigned_to_id" class="form-select-custom">
                            <option value="">-- Unassigned (Open Queue) --</option>
                            @foreach($developers as $dev)
                                <option value="{{ $dev->id }}" {{ old('assigned_to_id') == $dev->id ? 'selected' : '' }}>
                                    {{ $dev->name }} ({{ $dev->role_display_name }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-info-card-blue">
                    <i class="fa-solid fa-circle-info form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        Defects assigned to a developer will appear in their active daily sprint board.
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Severity & Environment -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: #FFF7ED; color: #F97316;">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <h3 class="form-card-title">Severity &amp; Target</h3>
            </div>
            <div class="form-card-body">
                <!-- Severity -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="severity">Severity Impact <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-triangle-exclamation input-icon-left" style="color: #EF4444;"></i>
                        <select name="severity" id="severity" class="form-select-custom" required>
                            <option value="critical">🚨 Critical (System Down / Blocker)</option>
                            <option value="major">⚡ Major (Core Feature Broken)</option>
                            <option value="minor" selected>⚠️ Minor (Edge Case / UI Glitch)</option>
                            <option value="cosmetic">🎨 Cosmetic (Alignment / Text)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Priority -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="priority">Priority <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-fire input-icon-left" style="color: #F97316;"></i>
                        <select name="priority" id="priority" class="form-select-custom" required>
                            <option value="urgent">🔥 Urgent (Fix Immediately)</option>
                            <option value="high">High</option>
                            <option value="medium" selected>Medium</option>
                            <option value="low">Low</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Environment -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="environment">Environment Platform</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-laptop-code input-icon-left"></i>
                        <select name="environment" id="environment" class="form-select-custom">
                            <option value="staging" selected>Staging / Test Server</option>
                            <option value="production">Production Live</option>
                            <option value="android">Android App</option>
                            <option value="ios">iOS App</option>
                            <option value="web">Web Browser</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Evidence & Attachments -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-paperclip"></i>
                </div>
                <h3 class="form-card-title">Screenshot / Logs</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom" for="screenshot">Attach Screenshot or Screen Video</label>
                    <input type="file" name="screenshot" id="screenshot" accept="image/*" class="form-control-custom no-icon">
                </div>

                <div class="form-info-card-blue" style="margin-top: 10px;">
                    <i class="fa-solid fa-camera form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        <strong>Visual Evidence</strong><br>
                        Screenshots help developers inspect console errors and reproduce bugs 3x faster.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Card: Bug Details & Steps to Reproduce -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header">
            <div class="form-card-icon" style="background: #FEF2F2; color: #EF4444;">
                <i class="fa-solid fa-bug"></i>
            </div>
            <h3 class="form-card-title">Bug Summary &amp; Steps to Reproduce</h3>
        </div>
        <div class="form-card-body">
            <!-- Bug Title -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="title">Bug Summary / Headline <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-heading input-icon-left"></i>
                    <input type="text" name="title" id="title" class="form-control-custom" placeholder="e.g. Razorpay Payment webhook fails on 404 response in Staging" required>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group-custom" style="margin-top: 12px;">
                <label class="form-label-custom" for="description">Detailed Description (Expected vs Actual) <span class="required-star">*</span></label>
                <div class="textarea-counter-wrap">
                    <textarea name="description" id="description" class="form-textarea-custom" rows="3" placeholder="Explain what happened versus what was expected..." maxlength="1000" oninput="document.getElementById('bugDescCharCount').innerText = this.value.length + ' / 1000'" required></textarea>
                    <span class="char-counter-text" id="bugDescCharCount">0 / 1000</span>
                </div>
            </div>

            <!-- Steps to Reproduce -->
            <div class="form-group-custom" style="margin-top: 12px;">
                <label class="form-label-custom" for="steps_to_reproduce">Steps to Reproduce</label>
                <textarea name="steps_to_reproduce" id="steps_to_reproduce" class="form-textarea-custom" rows="3" placeholder="1. Go to checkout page&#10;2. Select UPI payment mode&#10;3. Click Pay Now button..."></textarea>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.bugs.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Cancel &amp; Back
        </a>
        <button type="submit" class="btn-form-submit btn-form-submit-red">
            <i class="fa-solid fa-bug"></i> Log Defect
        </button>
    </div>
</form>
@endsection
