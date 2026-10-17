@extends('layouts.admin')

@section('title', 'Create New Project — Doxa Business OS')

@push('styles')
<style>
    .form-group-custom {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-bottom: 14px;
    }
    .form-label-custom {
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #475569 !important;
        margin-bottom: 2px !important;
        letter-spacing: 0.01em;
    }
    .form-control-custom,
    .form-select-custom {
        height: 40px !important;
        min-height: 40px !important;
        font-size: 13px !important;
        border-radius: 8px !important;
    }
    .select-with-icon-wrap .form-select-custom,
    .input-with-icon-wrap .form-control-custom {
        padding-left: 38px !important;
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF;">
            <i class="fa-solid fa-folder-plus"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Create New Project</h1>
            <p class="form-subtitle">Initialize project scope, client assignment, and delivery timeline</p>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.projects.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="submit" form="projectCreateForm" class="btn-form-submit">
            <i class="fa-solid fa-check"></i> Create Project
        </button>
    </div>
</div>

@if($errors->any())
<div style="background: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; color: #991B1B;">
    <div style="font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-triangle-exclamation"></i> Please fix the following errors:
    </div>
    <ul style="margin: 0; padding-left: 20px; font-size: 13px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.projects.store') }}" method="POST" id="projectCreateForm">
    @csrf

    <div class="form-3col-grid">
        <!-- Column 1: Client & Basic Info -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: #EEF2FF; color: #6366F1;">
                    <i class="fa-solid fa-building-user"></i>
                </div>
                <h3 class="form-card-title">Client &amp; Identification</h3>
            </div>
            <div class="form-card-body">
                <!-- Project Category (Product vs Service) -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="project_type">Project Category <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-layer-group input-icon-left"></i>
                        <select name="project_type" id="project_type" class="form-select-custom" required onchange="handleTypeChange(this.value)">
                            <option value="service" {{ old('project_type', request('type')) == 'service' ? 'selected' : '' }}>💼 Service-Based (Client Project)</option>
                            <option value="product" {{ old('project_type', request('type')) == 'product' ? 'selected' : '' }}>🚀 Product-Based (In-House Company Product)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Project Name -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="project_name">Project Name <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-folder-open input-icon-left"></i>
                        <input type="text" name="name" id="project_name" class="form-control-custom"
                            placeholder="e.g. Synzo Ecosystem or Chennai Angadi App" value="{{ old('name') }}" required>
                    </div>
                </div>

                <!-- Select Client -->
                <div class="form-group-custom" id="client_select_wrapper">
                    <label class="form-label-custom" for="client_id">Client / Entity <span id="client_star" class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-building input-icon-left"></i>
                        <select name="client_id" id="client_id" class="form-select-custom">
                            <option value="">-- Choose Client (or In-House) --</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }}{{ $client->company_name && trim(strtolower($client->company_name)) !== trim(strtolower($client->name)) ? " ({$client->company_name})" : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                    <small id="client_hint" style="font-size: 11px; color: #64748B; margin-top: 2px;">Required for Service-Based client projects.</small>
                </div>

                <!-- Platform Type -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="platform_type">Platform / Delivery Type <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-laptop-code input-icon-left"></i>
                        <select name="platform_type" id="platform_type" class="form-select-custom" required>
                            <option value="web" {{ old('platform_type') == 'web' ? 'selected' : '' }}>🌐 Web Application / Website Portal</option>
                            <option value="mobile_app" {{ old('platform_type') == 'mobile_app' ? 'selected' : '' }}>📱 Mobile App (Android / iOS)</option>
                            <option value="ecosystem" {{ old('platform_type') == 'ecosystem' ? 'selected' : '' }}>🔄 Full Ecosystem (Customer, Vendor & Admin Apps)</option>
                            <option value="saas" {{ old('platform_type') == 'saas' ? 'selected' : '' }}>☁️ SaaS / Cloud Enterprise Platform</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Live URL -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="live_url">Live URL / Web Address (Optional)</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-arrow-up-right-from-square input-icon-left"></i>
                        <input type="url" name="live_url" id="live_url" class="form-control-custom"
                            placeholder="https://example.com" value="{{ old('live_url') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Timeline & Schedule -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: #ECFDF5; color: #10B981;">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>
                <h3 class="form-card-title">Timeline &amp; Schedule</h3>
            </div>
            <div class="form-card-body">
                <!-- Start Date -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="start_date">Start Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" name="start_date" id="start_date" class="form-control-custom font-mono"
                            value="{{ old('start_date', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <!-- Delivery Deadline -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="deadline">Deadline <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar-check input-icon-left"></i>
                        <input type="date" name="deadline" id="deadline" class="form-control-custom font-mono"
                            value="{{ old('deadline', date('Y-m-d', strtotime('+30 days'))) }}" required>
                    </div>
                </div>

                <!-- Automated Milestone Notice -->
                <div style="margin-top: 10px; padding: 12px 14px; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px;">
                    <div style="font-size: 11px; font-weight: 700; color: #475569; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-wand-magic-sparkles" style="color: #6366F1;"></i> Auto Milestones Initialized
                    </div>
                    <p style="font-size: 11px; color: #64748B; margin: 4px 0 0 0; line-height: 1.4;">
                        5 standard delivery milestones (UI/UX, Backend, Frontend, QA, Deployment) will be automatically created.
                    </p>
                </div>
            </div>
        </div>

        <!-- Column 3: Description & Scope -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background: #FDF4FF; color: #C026D3;">
                    <i class="fa-solid fa-align-left"></i>
                </div>
                <h3 class="form-card-title">Scope &amp; Description</h3>
            </div>
            <div class="form-card-body">
                <!-- Description -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="description">Scope &amp; Description</label>
                    <textarea name="description" id="description" class="form-textarea-custom" rows="6"
                        placeholder="Detail technical specifications, requirements, objectives, deliverables, or client notes...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function handleTypeChange(val) {
    var clientStar = document.getElementById('client_star');
    var clientHint = document.getElementById('client_hint');
    var clientSelect = document.getElementById('client_id');
    if (val === 'product') {
        if (clientStar) clientStar.style.display = 'none';
        if (clientHint) clientHint.innerText = 'Optional for In-House Products (Defaults to Doxa In-House Products).';
        if (clientSelect) clientSelect.required = false;
    } else {
        if (clientStar) clientStar.style.display = 'inline';
        if (clientHint) clientHint.innerText = 'Required for Service-Based client projects.';
        if (clientSelect) clientSelect.required = true;
    }
}
document.addEventListener('DOMContentLoaded', function() {
    var typeSelect = document.getElementById('project_type');
    if (typeSelect) handleTypeChange(typeSelect.value);
});
</script>
@endpush
@endsection
