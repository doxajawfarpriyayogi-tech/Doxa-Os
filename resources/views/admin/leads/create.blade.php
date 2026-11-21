@extends('layouts.admin')

@section('title', 'Add New Lead')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Add New Lead</h1>
        </div>
    </div>
</div>

<form action="{{ route('admin.leads.store') }}" method="POST" id="leadIngestForm">
    @csrf
    
    <div class="form-3col-grid">
        <!-- Column 1: Prospect Information -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-id-card"></i>
                </div>
                <h3 class="form-card-title">Prospect Information</h3>
            </div>
            <div class="form-card-body">
                <!-- Full Name -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_name">Full Name <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <input type="text" name="name" id="lead_name" class="form-control-custom" placeholder="Enter full name" value="{{ old('name') }}" required autofocus>
                    </div>
                </div>

                <!-- Mobile Phone Number -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_phone">Mobile Phone Number <span class="required-star">*</span></label>
                    <div class="phone-composite-wrap">
                        <div class="phone-country-addon">
                            <i class="fa-solid fa-phone"></i>
                            <span>+91</span>
                            <i class="fa-solid fa-chevron-down" style="font-size: 9px; margin-left: 2px;"></i>
                        </div>
                        <input type="tel" name="phone" id="lead_phone" class="phone-number-input" placeholder="Enter 10 digit mobile number" value="{{ old('phone') }}" required maxlength="15">
                    </div>
                </div>

                <!-- Email Address -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_email">Email Address</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-envelope input-icon-left"></i>
                        <input type="email" name="email" id="lead_email" class="form-control-custom" placeholder="Enter email address" value="{{ old('email') }}">
                    </div>
                </div>

                <!-- Company Name -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_company">Company Name</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-building input-icon-left"></i>
                        <input type="text" name="company_name" id="lead_company" class="form-control-custom" placeholder="Enter company or enterprise name" value="{{ old('company_name') }}">
                    </div>
                </div>

                <!-- City / Location -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_city">City / Location</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-location-dot input-icon-left"></i>
                        <input type="text" name="city" id="lead_city" class="form-control-custom" placeholder="Enter city, location or area" value="{{ old('city') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Lead Details -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <h3 class="form-card-title">Lead Details</h3>
            </div>
            <div class="form-card-body">
                <!-- Lead Source -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_source">Lead Source <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-bezier-curve input-icon-left"></i>
                        <select name="source" id="lead_source" class="form-select-custom" required>
                            <option value="" disabled {{ old('source') ? '' : 'selected' }}>Select lead source</option>
                            <option value="Direct Walk-in / Phone Inquiry" {{ old('source') === 'Direct Walk-in / Phone Inquiry' ? 'selected' : '' }}>Direct Walk-in / Phone Inquiry</option>
                            <option value="Meta Ads" {{ old('source') === 'Meta Ads' ? 'selected' : '' }}>Meta Ads (Facebook &amp; Instagram)</option>
                            <option value="Google Ads" {{ old('source') === 'Google Ads' ? 'selected' : '' }}>Google Ads / Search</option>
                            <option value="WhatsApp" {{ old('source') === 'WhatsApp' ? 'selected' : '' }}>WhatsApp Outreach</option>
                            <option value="Partner Referral" {{ old('source') === 'Partner Referral' ? 'selected' : '' }}>Partner Referral Network</option>
                            <option value="Website Inbound" {{ old('source') === 'Website Inbound' ? 'selected' : '' }}>Website Inbound Form</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Temperature -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_temp">Temperature <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-fire input-icon-left" style="color: #EF4444;"></i>
                        <select name="temperature" id="lead_temp" class="form-select-custom" required>
                            <option value="" disabled {{ old('temperature') ? '' : 'selected' }}>Select temperature</option>
                            <option value="HOT" {{ old('temperature') === 'HOT' ? 'selected' : '' }}>🔥 HOT</option>
                            <option value="WARM" {{ old('temperature') === 'WARM' ? 'selected' : '' }}>⚡ WARM</option>
                            <option value="COLD" {{ old('temperature') === 'COLD' ? 'selected' : '' }}>❄️ COLD</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Lead Type / Inquiry -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_type">Lead Type / Inquiry <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-layer-group input-icon-left"></i>
                        <select name="inquiry_type" id="lead_type" class="form-select-custom">
                            <option value="" disabled {{ old('inquiry_type') ? '' : 'selected' }}>Select inquiry type</option>
                            <option value="Product Inquiry" {{ old('inquiry_type', 'Product Inquiry') === 'Product Inquiry' ? 'selected' : '' }}>Product Inquiry</option>
                            <option value="Custom Software Development" {{ old('inquiry_type') === 'Custom Software Development' ? 'selected' : '' }}>Custom Software Development</option>
                            <option value="Mobile App Development" {{ old('inquiry_type') === 'Mobile App Development' ? 'selected' : '' }}>Mobile App Development</option>
                            <option value="Annual Maintenance / AMC" {{ old('inquiry_type') === 'Annual Maintenance / AMC' ? 'selected' : '' }}>Annual Maintenance / AMC</option>
                            <option value="Cloud Infrastructure & DevOps" {{ old('inquiry_type') === 'Cloud Infrastructure & DevOps' ? 'selected' : '' }}>Cloud Infrastructure &amp; DevOps</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Requirement Details & Notes -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="requirement_notes">Requirement Details &amp; Notes</label>
                    <div class="textarea-counter-wrap">
                        <textarea name="requirement_notes" id="requirement_notes" class="form-textarea-custom" placeholder="Enter requirement details, notes or special instructions..." maxlength="500" oninput="document.getElementById('notesCharCount').innerText = this.value.length + ' / 500'">{{ old('requirement_notes') }}</textarea>
                        <span class="char-counter-text" id="notesCharCount">0 / 500</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Assign & Estimate -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3 class="form-card-title">Assign &amp; Estimate</h3>
            </div>
            <div class="form-card-body">
                <!-- Assign To Staff -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="assigned_to">Assign To Staff / Intern</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <select name="assigned_to" id="assigned_to" class="form-select-custom">
                            <option value="">Select staff / intern</option>
                            @foreach($telecallers as $staff)
                                <option value="{{ $staff->id }}" {{ old('assigned_to') == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }} ({{ $staff->isIntern() ? ($staff->staffProfile?->department ? $staff->staffProfile->department . ' Intern' : 'Intern') : ucwords(str_replace('_', ' ', $staff->role)) }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Budget Estimate (₹) -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="budget_estimate">Budget Estimate (₹)</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                        <input type="number" step="0.01" name="budget_estimate" id="budget_estimate" class="form-control-custom font-mono" placeholder="e.g. 50000" value="{{ old('budget_estimate') }}">
                    </div>
                </div>

                <!-- Auto Assign -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="auto_assign">Auto Assign</label>
                    <div class="select-with-icon-wrap">
                        <select name="auto_assign" id="auto_assign" class="form-select-custom no-icon">
                            <option value="round_robin" selected>Round Robin</option>
                            <option value="manual">Manual Assignment</option>
                            <option value="least_busy">Least Busy Agent</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Auto Assign Helper Box -->
                <div class="form-info-card-blue">
                    <i class="fa-solid fa-circle-info form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        <strong>Auto Assign (Round Robin)</strong><br>
                        Lead will be assigned to next available staff member automatically.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.leads.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="submit" class="btn-form-submit">
            <i class="fa-solid fa-plus"></i> Add Lead &amp; Check Duplicates
        </button>
    </div>
</form>
@endsection
