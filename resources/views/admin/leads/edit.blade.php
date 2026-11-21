@extends('layouts.admin')

@php
    $canEdit = auth()->user()->hasPermission('lead.edit');
    $canDelete = auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.delete');
@endphp

@section('title', ($canEdit ? 'Edit Lead — ' : 'Lead Details — ') . $lead->name)

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon">
            <i class="fa-solid {{ $canEdit ? 'fa-user-pen' : 'fa-id-card' }}"></i>
        </div>
        <div class="form-title-wrap">
            <div class="form-title-row">
                <h1 class="form-main-title">{{ $canEdit ? 'Edit Lead' : 'Lead Details' }}</h1>
                <span class="edit-mode-pill" style="{{ $canEdit ? '' : 'background: #F1F5F9; color: #475569; border-color: #CBD5E1;' }}">
                    <i class="fa-solid {{ $canEdit ? 'fa-pen-to-square' : 'fa-eye' }}"></i> {{ $canEdit ? 'Edit Mode' : 'View Only' }}
                </span>
            </div>
        </div>
    </div>

    <div class="form-header-actions">
        <a href="{{ route('admin.leads.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Back to Leads
        </a>
        
        @if($canDelete)
        <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete lead #{{ $lead->id }} ({{ $lead->name }})?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-form-delete">
                <i class="fa-regular fa-trash-can"></i> Delete Lead
            </button>
        </form>
        @endif

        @if($canEdit)
        <button type="button" class="btn-form-submit" onclick="document.getElementById('leadEditForm').submit()">
            <i class="fa-regular fa-floppy-disk"></i> Update Lead
        </button>
        @endif
    </div>
</div>

@if(!$canEdit)
<div style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 12px; padding: 12px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
    <i class="fa-solid fa-shield-halved" style="color: #2563EB; font-size: 18px;"></i>
    <div>
        <div style="font-weight: 700; font-size: 13px; color: #1E3A8A;">View-Only Mode (Intern Access)</div>
        <div style="font-size: 12px; color: #475569;">You are reviewing prospect details for customer outreach. Lead modifications and reassignment are restricted to Staff & Heads.</div>
    </div>
</div>
@endif

<form action="{{ route('admin.leads.update', $lead->id) }}" method="POST" id="leadEditForm">
    @csrf
    @method('PUT')
    
    <fieldset {{ $canEdit ? '' : 'disabled' }} style="border: none; padding: 0; margin: 0; min-width: 0;">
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
                    <label class="form-label-custom" for="assigned_to">Assign To Staff / Intern</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <select name="assigned_to" id="assigned_to" class="form-select-custom">
                            <option value="">Select staff / intern</option>
                            @foreach($telecallers as $staff)
                                <option value="{{ $staff->id }}" {{ old('assigned_to', $lead->assigned_to) == $staff->id ? 'selected' : '' }}>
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
    <div class="form-glass-card meta-payload-card" style="margin-top: 24px;">
        <div class="form-card-header meta-payload-header">
            <div class="form-card-icon" style="background: linear-gradient(135deg, #1877f2, #9333ea); color: #fff;">
                <i class="fa-brands fa-meta"></i>
            </div>
            <div>
                <h3 class="form-card-title meta-title-text">
                    Meta Lead Ads (Facebook &amp; Instagram) Auto-Import Payload
                    <span class="meta-verified-badge">Verified Inbound</span>
                </h3>
                <span class="meta-subtitle-text">Captured directly via Facebook Leadgen Webhook &amp; Graph API</span>
            </div>
        </div>
        <div class="form-card-body" style="padding: 20px;">
            <div class="meta-grid-4col">
                <div class="meta-info-box">
                    <div class="meta-info-label">Meta Leadgen ID</div>
                    <div class="meta-info-val meta-val-mono">
                        <span>{{ $lead->meta_leadgen_id ?? 'N/A' }}</span>
                        @if(!empty($lead->meta_leadgen_id))
                            <button type="button" class="btn-meta-copy" onclick="copyMetaValue('{{ $lead->meta_leadgen_id }}', this)" title="Copy ID">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="meta-info-box">
                    <div class="meta-info-label">Campaign Name</div>
                    <div class="meta-info-val">
                        <span>{{ $lead->campaign?->name ?? 'Direct Instant Form' }}</span>
                    </div>
                </div>
                <div class="meta-info-box">
                    <div class="meta-info-label">Ad ID / Adgroup</div>
                    <div class="meta-info-val meta-val-mono">
                        <span>{{ $lead->meta_ad_id ?? 'N/A' }}</span>
                        @if(!empty($lead->meta_ad_id))
                            <button type="button" class="btn-meta-copy" onclick="copyMetaValue('{{ $lead->meta_ad_id }}', this)" title="Copy Ad ID">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="meta-info-box">
                    <div class="meta-info-label">Lead Created Time (Meta)</div>
                    <div class="meta-info-val">
                        <span>{{ $lead->lead_created_time ? $lead->lead_created_time->format('d M Y, h:i A') : ($lead->created_at ? $lead->created_at->format('d M Y, h:i A') : 'N/A') }}</span>
                    </div>
                </div>
            </div>

            @if(!empty($lead->raw_field_data) && is_array($lead->raw_field_data))
                <div class="meta-form-answers-section">
                    <h4 class="meta-answers-title">
                        <i class="fa-solid fa-clipboard-question"></i> Instant Form Questions &amp; Prospect Answers:
                    </h4>
                    <div class="meta-answers-grid">
                        @foreach($lead->raw_field_data as $field)
                            @php
                                $label = ucwords(str_replace(['_', '-'], ' ', $field['name'] ?? 'Question'));
                                $val = $field['values'][0] ?? 'N/A';
                            @endphp
                            <div class="meta-answer-card">
                                <span class="meta-answer-label">{{ $label }}</span>
                                <strong class="meta-answer-value">{{ $val }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        .meta-payload-card {
            border: 1px solid rgba(24, 119, 242, 0.28) !important;
            background: #FFFFFF !important;
            box-shadow: 0 4px 16px rgba(24, 119, 242, 0.05) !important;
            border-radius: 16px !important;
        }
        .meta-payload-header {
            border-bottom: 1px solid rgba(24, 119, 242, 0.15) !important;
            background: rgba(24, 119, 242, 0.04) !important;
        }
        .meta-title-text {
            color: #1877F2 !important;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }
        .meta-verified-badge {
            background: rgba(34, 197, 94, 0.15);
            color: #16A34A;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        .meta-subtitle-text {
            font-size: 0.8rem;
            color: #64748B !important;
            font-weight: 500;
        }
        .meta-grid-4col {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .meta-info-box {
            background: #F8FAFC !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            transition: all 0.2s ease;
        }
        .meta-info-box:hover {
            border-color: rgba(24, 119, 242, 0.4) !important;
            box-shadow: 0 2px 8px rgba(24, 119, 242, 0.08);
        }
        .meta-info-label {
            font-size: 0.72rem;
            color: #475569 !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .meta-info-val {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0F172A !important;
            word-break: break-all;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .meta-val-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        .btn-meta-copy {
            background: none;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            padding: 4px 6px;
            font-size: 13px;
            border-radius: 4px;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
        }
        .btn-meta-copy:hover {
            color: #1877F2;
            background: rgba(24, 119, 242, 0.1);
        }
        .meta-form-answers-section {
            margin-top: 10px;
            padding-top: 16px;
            border-top: 1px dashed rgba(24, 119, 242, 0.25);
        }
        .meta-answers-title {
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #0F172A !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .meta-answers-title i {
            color: #1877F2;
        }
        .meta-answers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 12px;
        }
        .meta-answer-card {
            background: #FFFFFF !important;
            border: 1px solid #E2E8F0 !important;
            border-left: 4px solid #1877F2 !important;
            border-radius: 8px;
            padding: 10px 14px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
        }
        .meta-answer-label {
            font-size: 0.74rem;
            color: #64748B !important;
            display: block;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: 3px;
        }
        .meta-answer-value {
            font-size: 0.95rem;
            color: #0F172A !important;
            font-weight: 700;
            display: block;
            word-break: break-word;
        }

        /* Dark Theme Support */
        html[data-theme="dark"] .meta-payload-card {
            background: #181D29 !important;
            border-color: rgba(24, 119, 242, 0.35) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3) !important;
        }
        html[data-theme="dark"] .meta-payload-header {
            background: rgba(24, 119, 242, 0.12) !important;
            border-bottom-color: rgba(24, 119, 242, 0.25) !important;
        }
        html[data-theme="dark"] .meta-subtitle-text {
            color: #94A3B8 !important;
        }
        html[data-theme="dark"] .meta-info-box {
            background: rgba(255, 255, 255, 0.04) !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-theme="dark"] .meta-info-label {
            color: #94A3B8 !important;
        }
        html[data-theme="dark"] .meta-info-val {
            color: #F8FAFC !important;
        }
        html[data-theme="dark"] .meta-answers-title {
            color: #F8FAFC !important;
        }
        html[data-theme="dark"] .meta-answer-card {
            background: rgba(255, 255, 255, 0.04) !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            border-left-color: #1877F2 !important;
        }
        html[data-theme="dark"] .meta-answer-label {
            color: #94A3B8 !important;
        }
        html[data-theme="dark"] .meta-answer-value {
            color: #F8FAFC !important;
        }
    </style>

    <script>
    function copyMetaValue(text, btn) {
        if (!navigator.clipboard) {
            var temp = document.createElement('textarea');
            temp.value = text;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
        } else {
            navigator.clipboard.writeText(text);
        }
        var origHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check" style="color: #16A34A;"></i>';
        setTimeout(function() {
            btn.innerHTML = origHtml;
        }, 1500);
    }
    </script>
    @endif
    </fieldset>
</form>
@endsection
