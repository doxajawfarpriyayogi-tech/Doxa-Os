@extends('layouts.admin')

@section('title', 'Edit Lead — ' . $lead->name)

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon">
            <i class="fa-solid fa-user-pen"></i>
        </div>
        <div class="form-title-wrap">
            <div class="form-title-row">
                <h1 class="form-main-title">Edit Lead</h1>
                <span class="edit-mode-pill">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Mode
                </span>
            </div>
        </div>
    </div>

    <div class="form-header-actions">
        <a href="{{ route('admin.leads.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        
        <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete lead #{{ $lead->id }} ({{ $lead->name }})?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-form-delete">
                <i class="fa-regular fa-trash-can"></i> Delete Lead
            </button>
        </form>

        <button type="button" class="btn-form-submit" onclick="document.getElementById('leadEditForm').submit()">
            <i class="fa-regular fa-floppy-disk"></i> Update Lead
        </button>
    </div>
</div>

<form action="{{ route('admin.leads.update', $lead->id) }}" method="POST" id="leadEditForm">
    @csrf
    @method('PUT')
    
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
                        <input type="text" name="name" id="lead_name" class="form-control-custom" placeholder="Enter full name" value="{{ old('name', $lead->name) }}" required autofocus>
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
                        <input type="tel" name="phone" id="lead_phone" class="phone-number-input" placeholder="Enter 10 digit mobile number" value="{{ old('phone', $lead->phone) }}" required maxlength="15">
                    </div>
                </div>

                <!-- Email Address -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_email">Email Address</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-envelope input-icon-left"></i>
                        <input type="email" name="email" id="lead_email" class="form-control-custom" placeholder="Enter email address" value="{{ old('email', $lead->email) }}">
                    </div>
                </div>

                <!-- Company Name -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_company">Company Name</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-building input-icon-left"></i>
                        <input type="text" name="company_name" id="lead_company" class="form-control-custom" placeholder="Enter company or enterprise name" value="{{ old('company_name', $lead->company_name) }}">
                    </div>
                </div>

                <!-- City / Location -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_city">City / Location</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-location-dot input-icon-left"></i>
                        <input type="text" name="city" id="lead_city" class="form-control-custom" placeholder="Enter city, location or area" value="{{ old('city', $lead->city) }}">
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
                            <option value="META_ADS" {{ in_array(old('source', $lead->source), ['META_ADS', 'Meta Ads']) ? 'selected' : '' }}>Meta Ads (Facebook &amp; Instagram)</option>
                            <option value="GOOGLE_ADS" {{ in_array(old('source', $lead->source), ['GOOGLE_ADS', 'Google Ads']) ? 'selected' : '' }}>Google Ads / Search</option>
                            <option value="WHATSAPP_BUSINESS" {{ in_array(old('source', $lead->source), ['WHATSAPP_BUSINESS', 'WhatsApp']) ? 'selected' : '' }}>WhatsApp Outreach</option>
                            <option value="WEBSITE_LANDING_PAGE" {{ in_array(old('source', $lead->source), ['WEBSITE_LANDING_PAGE', 'Website Inbound']) ? 'selected' : '' }}>Website Inbound Form</option>
                            <option value="REFERRAL" {{ in_array(old('source', $lead->source), ['REFERRAL', 'Partner Referral']) ? 'selected' : '' }}>Partner Referral Network</option>
                            <option value="FIELD_MANUAL" {{ in_array(old('source', $lead->source), ['FIELD_MANUAL', 'Direct Walk-in / Phone Inquiry', 'MANUAL_LEAD']) ? 'selected' : '' }}>Direct / Manual Entry</option>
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
                            <option value="HOT" {{ old('temperature', $lead->temperature) === 'HOT' ? 'selected' : '' }}>🔥 HOT</option>
                            <option value="WARM" {{ old('temperature', $lead->temperature) === 'WARM' ? 'selected' : '' }}>⚡ WARM</option>
                            <option value="COLD" {{ old('temperature', $lead->temperature) === 'COLD' ? 'selected' : '' }}>❄️ COLD</option>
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
                            <option value="Product Inquiry" selected>Product Inquiry</option>
                            <option value="Custom Software Development">Custom Software Development</option>
                            <option value="Mobile App Development">Mobile App Development</option>
                            <option value="Annual Maintenance / AMC">Annual Maintenance / AMC</option>
                            <option value="Cloud Infrastructure & DevOps">Cloud Infrastructure &amp; DevOps</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Requirement Details & Notes -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="requirement_notes">Requirement Details &amp; Notes</label>
                    <div class="textarea-counter-wrap">
                        <textarea name="requirement_notes" id="requirement_notes" class="form-textarea-custom" placeholder="Enter requirement details, notes or special instructions..." maxlength="500" oninput="document.getElementById('notesCharCount').innerText = this.value.length + ' / 500'">{{ old('requirement_notes', $lead->requirement_notes) }}</textarea>
                        <span class="char-counter-text" id="notesCharCount">{{ strlen($lead->requirement_notes ?? '') }} / 500</span>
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
                    <label class="form-label-custom" for="assigned_to">Assign To Staff</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <select name="assigned_to" id="assigned_to" class="form-select-custom">
                            <option value="">Select staff member</option>
                            @foreach($telecallers as $staff)
                                <option value="{{ $staff->id }}" {{ old('assigned_to', $lead->assigned_to) == $staff->id ? 'selected' : '' }}>{{ $staff->name }} ({{ ucfirst($staff->role) }})</option>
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
                        <input type="number" step="0.01" name="budget_estimate" id="budget_estimate" class="form-control-custom font-mono" placeholder="e.g. 50000" value="{{ old('budget_estimate', $lead->budget_estimate) }}">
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

    @if($lead->meta_leadgen_id || $lead->source === 'META_ADS')
    <!-- Meta Lead Ads Ingestion Metadata & Raw Form Responses -->
    <div class="form-glass-card" style="margin-top: 24px; border: 1px solid rgba(24, 119, 242, 0.3); background: rgba(24, 119, 242, 0.03);">
        <div class="form-card-header" style="border-bottom: 1px solid rgba(24, 119, 242, 0.2);">
            <div class="form-card-icon" style="background: linear-gradient(135deg, #1877f2, #9333ea); color: #fff;">
                <i class="fa-brands fa-meta"></i>
            </div>
            <div>
                <h3 class="form-card-title" style="color: #1877f2; display: flex; align-items: center; gap: 8px; margin: 0;">
                    Meta Lead Ads (Facebook &amp; Instagram) Auto-Import Payload
                    <span style="background: rgba(34, 197, 94, 0.15); color: #16a34a; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 9999px;">Verified Inbound</span>
                </h3>
                <span style="font-size: 0.78rem; color: #94a3b8;">Captured directly via Facebook Leadgen Webhook &amp; Graph API</span>
            </div>
        </div>
        <div class="form-card-body" style="padding: 20px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; padding: 12px;">
                    <div style="font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Meta Leadgen ID</div>
                    <div style="font-size: 0.95rem; font-weight: 700; color: #f8fafc; font-family: monospace; word-break: break-all;">
                        {{ $lead->meta_leadgen_id ?? 'N/A' }}
                    </div>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; padding: 12px;">
                    <div style="font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Campaign Name</div>
                    <div style="font-size: 0.95rem; font-weight: 700; color: #f8fafc;">
                        {{ $lead->campaign?->name ?? 'Direct Instant Form' }}
                    </div>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; padding: 12px;">
                    <div style="font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Ad ID / Adgroup</div>
                    <div style="font-size: 0.95rem; font-weight: 700; color: #f8fafc; font-family: monospace;">
                        {{ $lead->meta_ad_id ?? 'N/A' }}
                    </div>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; padding: 12px;">
                    <div style="font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Lead Created Time (Meta)</div>
                    <div style="font-size: 0.95rem; font-weight: 700; color: #f8fafc;">
                        {{ $lead->lead_created_time ? $lead->lead_created_time->format('d M Y, h:i A') : ($lead->created_at ? $lead->created_at->format('d M Y, h:i A') : 'N/A') }}
                    </div>
                </div>
            </div>

            @if(!empty($lead->raw_field_data) && is_array($lead->raw_field_data))
                <div style="margin-top: 15px;">
                    <h4 style="font-size: 0.85rem; font-weight: 700; margin-bottom: 10px; color: #f8fafc;">
                        <i class="fa-solid fa-clipboard-question"></i> Instant Form Questions &amp; Prospect Answers:
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px;">
                        @foreach($lead->raw_field_data as $field)
                            @php
                                $label = ucwords(str_replace(['_', '-'], ' ', $field['name'] ?? 'Question'));
                                $val = $field['values'][0] ?? 'N/A';
                            @endphp
                            <div style="background: rgba(0,0,0,0.18); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 10px 14px;">
                                <span style="font-size: 0.75rem; color: #94a3b8; display: block; font-weight: 600;">{{ $label }}</span>
                                <strong style="font-size: 0.9rem; color: #f8fafc;">{{ $val }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endif
</form>
@endsection
