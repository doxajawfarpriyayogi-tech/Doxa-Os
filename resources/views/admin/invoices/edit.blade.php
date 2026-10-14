@extends('layouts.admin')

@section('title', 'Edit Tax Invoice #' . $invoice->invoice_number)

@section('styles')
<style>
/* Template Models Grid */
.template-models-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
}
.template-model-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    padding: 12px 14px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    user-select: none;
}
.template-model-card:hover {
    border-color: #6366F1;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(99, 102, 241, 0.12);
}
.template-model-card.active-model {
    border-color: #4F46E5;
    background: linear-gradient(180deg, #F5F7FF 0%, #EEF2FF 100%);
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.25);
}
.tmpl-card-top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 6px;
}
.tmpl-icon-box {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #F1F5F9;
    color: #4F46E5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.template-model-card.active-model .tmpl-icon-box {
    background: #4F46E5;
    color: #FFFFFF;
}
.tmpl-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.3;
}
.tmpl-desc {
    font-size: 11px;
    color: #64748B;
    line-height: 1.35;
    margin-bottom: 8px;
}
.tmpl-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px dashed #E2E8F0;
    padding-top: 6px;
    margin-top: auto;
}
.tmpl-price-tag {
    font-size: 11px;
    font-weight: 800;
    color: #059669;
    font-family: monospace;
}
.tmpl-apply-btn {
    font-size: 10.5px;
    font-weight: 700;
    color: #4F46E5;
    background: #F1F5F9;
    padding: 3px 8px;
    border-radius: 6px;
    transition: all 0.15s ease;
}
.template-model-card.active-model .tmpl-apply-btn {
    background: #4F46E5;
    color: #FFFFFF;
}
.badge-model-pill {
    background: #EEF2FF;
    color: #4338CA;
    border: 1px solid #C7D2FE;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
}

/* ==========================================================================
   PERFECT HORIZONTAL ALIGNMENT & 40PX ROW NORMALIZATION
   ========================================================================== */
.form-items-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.form-items-table thead th {
    padding: 10px 8px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #475569 !important;
    letter-spacing: 0.04em !important;
    text-transform: uppercase !important;
    background: #F8FAFC !important;
    border-bottom: 1px solid #E2E8F0 !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
}
.form-items-table tbody td {
    padding: 8px 6px !important;
    vertical-align: middle !important;
    border-bottom: 1px solid #F1F5F9 !important;
    height: 56px !important;
    box-sizing: border-box !important;
}

/* Enforce EXACT 40px height for all input wraps and steppers */
.form-items-table .form-control-custom,
.form-items-table .form-select-custom,
.form-items-table .stepper-control-wrap {
    height: 40px !important;
    min-height: 40px !important;
    max-height: 40px !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 8px !important;
    box-sizing: border-box !important;
    margin: 0 !important;
}

.form-items-table .input-with-icon-wrap {
    margin: 0 !important;
}
.form-items-table .input-with-icon-wrap .form-control-custom {
    padding-left: 36px !important;
}

.form-items-table .stepper-control-wrap {
    display: flex !important;
    align-items: center !important;
    background: #FFFFFF !important;
    overflow: hidden !important;
    width: 100% !important;
}
.form-items-table .stepper-control-wrap:focus-within {
    border-color: #6366F1 !important;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.12) !important;
}

.stepper-control-wrap .btn-stepper-btn {
    background: #F8FAFC !important;
    border: none !important;
    color: #475569 !important;
    width: 32px !important;
    height: 38px !important;
    min-height: 38px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 11px !important;
    flex-shrink: 0 !important;
    padding: 0 !important;
    user-select: none !important;
    transition: background 0.15s ease, color 0.15s ease !important;
}
.stepper-control-wrap .btn-stepper-btn:hover {
    background: #EEF2FF !important;
    color: #4F46E5 !important;
}
.stepper-control-wrap .btn-stepper-btn:active {
    background: #E0E7FF !important;
}

.stepper-control-wrap .stepper-input {
    border: none !important;
    outline: none !important;
    text-align: center !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    padding: 0 4px !important;
    height: 38px !important;
    min-height: 38px !important;
    box-shadow: none !important;
    background: transparent !important;
    flex: 1 !important;
    width: 100% !important;
    box-sizing: border-box !important;
}
.stepper-control-wrap .stepper-input::-webkit-inner-spin-button,
.stepper-control-wrap .stepper-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Unit Rate Box with Currency Prefix */
.unit-rate-box {
    display: flex !important;
    align-items: center !important;
    position: relative !important;
    flex: 1 !important;
    height: 38px !important;
    width: 100% !important;
}
.unit-rate-box .currency-tag {
    position: absolute !important;
    left: 8px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    font-family: monospace !important;
    pointer-events: none !important;
}
.unit-rate-box .stepper-input {
    padding-left: 20px !important;
    padding-right: 6px !important;
    text-align: right !important;
    font-family: 'JetBrains Mono', monospace !important;
}

/* Row Total Badge: 40px flex centered */
.form-items-table .item-total-badge {
    height: 40px !important;
    min-height: 40px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    box-sizing: border-box !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    border-radius: 8px !important;
    padding: 0 8px !important;
    margin: 0 !important;
}

/* Delete Trash Button: 40px flex centered */
.form-items-table .btn-item-delete {
    width: 36px !important;
    height: 40px !important;
    min-height: 40px !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: #FEF2F2 !important;
    color: #EF4444 !important;
    border: 1px solid #FECACA !important;
    cursor: pointer !important;
    margin: 0 !important;
    transition: all 0.15s ease !important;
}
.form-items-table .btn-item-delete:hover {
    background: #EF4444 !important;
    color: #FFFFFF !important;
    border-color: #EF4444 !important;
}
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: linear-gradient(135deg, #F59E0B, #EA580C); color: #fff;">
            <i class="fa-solid fa-file-pen"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Edit &amp; Adjust Tax Invoice #{{ $invoice->invoice_number }}</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Back to View
        </a>
        <button type="button" class="btn-form-submit" onclick="document.getElementById('invoiceEditForm').submit()">
            <i class="fa-solid fa-check"></i> Save Invoice Updates
        </button>
    </div>
</div>

<form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" id="invoiceEditForm">
    @csrf
    @method('PUT')

    <!-- 3-Column Top Grid Cards -->
    <div class="form-3col-grid">
        <!-- Column 1: Client & Recipient Info -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-building"></i>
                </div>
                <h3 class="form-card-title">Client Details</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom">Billed Client</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <input type="text" class="form-control-custom" value="{{ $invoice->client->name }} ({{ $invoice->client->company_name ?: 'Client' }})" readonly style="background: #F8FAFC; color: #334155;">
                    </div>

                    <!-- Client Outstanding Balance Card -->
                    <div style="margin-top: 10px; padding: 10px 14px; border-radius: 8px; border: 1px solid #E2E8F0; background: #F8FAFC;">
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px;">
                            <span style="color: #64748B;"><i class="fa-solid fa-wallet" style="color: #6366F1;"></i> Other Pending Invoices:</span>
                            <span class="font-mono" style="font-weight: 700; color: {{ ($clientPreviousBalance ?? 0) > 0 ? '#B45309' : '#10B981' }};">
                                ₹{{ number_format($clientPreviousBalance ?? 0, 2) }}
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; margin-top: 4px; padding-top: 4px; border-top: 1px dashed #CBD5E1;">
                            <span style="font-weight: 600; color: #0F172A;">Total Client Outstanding:</span>
                            <span class="font-mono" id="editClientTotalBalBadge" style="font-weight: 800; color: #DC2626;">
                                ₹{{ number_format(($invoice->pending_balance + ($clientPreviousBalance ?? 0)), 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="invoice_date">Invoice Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" name="invoice_date" id="invoice_date" class="form-control-custom" value="{{ old('invoice_date', \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="due_date">Payment Due Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar-check input-icon-left"></i>
                        <input type="date" name="due_date" id="due_date" class="form-control-custom" value="{{ old('due_date', \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d')) }}" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Tax & Mode -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <h3 class="form-card-title">Tax Computation</h3>
            </div>
            <div class="form-card-body">
                @php
                    $isIgst = $invoice->igst_amount > 0;
                @endphp
                <div class="form-group-custom">
                    <label class="form-label-custom">GST Computation Mode</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-calculator input-icon-left"></i>
                        <select id="tax_type" class="form-select-custom" onchange="recalculateTotals()">
                            <option value="INTRA" {{ !$isIgst ? 'selected' : '' }}>Intra-State GST (CGST + SGST Split)</option>
                            <option value="INTER" {{ $isIgst ? 'selected' : '' }}>Inter-State GST (IGST Single 18%)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Invoice Number</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-hashtag input-icon-left"></i>
                        <input type="text" class="form-control-custom font-mono" value="{{ $invoice->invoice_number }}" readonly style="background: #F8FAFC; color: #4338CA; font-weight: 700;">
                    </div>
                </div>

                <div class="form-info-card-blue">
                    <i class="fa-solid fa-circle-info form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        Current Status: <strong>{{ $invoice->status }}</strong><br>
                        Already Paid: ₹{{ number_format($invoice->paid_amount, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Summary -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="form-card-title">Real-Time Totals</h3>
            </div>
            <div class="form-card-body">
                <div class="form-totals-card" style="padding: 12px 14px; gap: 8px;">
                    <div class="totals-line-row">
                        <span>Items Count:</span>
                        <span class="totals-line-val" id="itemsCountBadge">{{ count($invoice->items) }} items</span>
                    </div>
                    <div class="totals-line-row">
                        <span>Taxable Amount:</span>
                        <span class="totals-line-val" id="mini-subtotal">₹{{ number_format($invoice->taxable_amount, 2) }}</span>
                    </div>
                    <div class="totals-line-row">
                        <span>Total Tax (GST):</span>
                        <span class="totals-line-val" id="mini-tax">₹{{ number_format($invoice->cgst_amount + $invoice->sgst_amount + $invoice->igst_amount, 2) }}</span>
                    </div>
                    <div class="totals-grand-row" style="padding-top: 8px; margin-top: 2px;">
                        <span class="totals-grand-label" style="font-size: 13px;">Total Due:</span>
                        <span class="totals-grand-val" id="mini-grand-total" style="font-size: 15px; padding: 2px 8px;">₹{{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Card: Invoice Template Models & Presets -->
    <div class="form-glass-card form-full-card" style="margin-bottom: 20px;">
        <div class="form-card-header" style="justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="form-card-icon" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #fff;">
                    <i class="fa-solid fa-shapes"></i>
                </div>
                <div>
                    <h3 class="form-card-title">Choose / Switch Template Model</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">You can replace items with a pre-configured template package or adjust existing items using <strong>+</strong> and <strong>-</strong>.</p>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 12px; font-weight: 700; color: #475569;">Selected Model:</span>
                <span id="activeModelBadge" class="badge-model-pill">Current Invoice Items</span>
            </div>
        </div>

        <div class="form-card-body" style="padding: 16px;">
            <div class="template-models-grid">
                <!-- Template 1: Web App Development -->
                <div class="template-model-card" onclick="applyTemplateModel('web_dev')" id="tmpl-web_dev">
                    <div>
                        <div class="tmpl-card-top">
                            <div class="tmpl-icon-box"><i class="fa-solid fa-code"></i></div>
                            <div class="tmpl-title">Web &amp; SaaS Application</div>
                        </div>
                        <div class="tmpl-desc">UI/UX, Fullstack Core App, API Integration &amp; Cloud Deployment (4 items).</div>
                    </div>
                    <div class="tmpl-card-footer">
                        <span class="tmpl-price-tag">₹75,000 + GST</span>
                        <span class="tmpl-apply-btn">Load Model</span>
                    </div>
                </div>

                <!-- Template 2: Mobile App Development -->
                <div class="template-model-card" onclick="applyTemplateModel('mobile_app')" id="tmpl-mobile_app">
                    <div>
                        <div class="tmpl-card-top">
                            <div class="tmpl-icon-box"><i class="fa-solid fa-mobile-screen-button"></i></div>
                            <div class="tmpl-title">Mobile App (iOS &amp; Android)</div>
                        </div>
                        <div class="tmpl-desc">Flutter/Native mobile app, REST API backend &amp; App Store deployment (3 items).</div>
                    </div>
                    <div class="tmpl-card-footer">
                        <span class="tmpl-price-tag">₹1,00,000 + GST</span>
                        <span class="tmpl-apply-btn">Load Model</span>
                    </div>
                </div>

                <!-- Template 3: Digital Marketing & SEO -->
                <div class="template-model-card" onclick="applyTemplateModel('marketing_seo')" id="tmpl-marketing_seo">
                    <div>
                        <div class="tmpl-card-top">
                            <div class="tmpl-icon-box"><i class="fa-solid fa-chart-line"></i></div>
                            <div class="tmpl-title">Digital Marketing &amp; SEO</div>
                        </div>
                        <div class="tmpl-desc">On-page SEO retainer, Meta/Google ads setup &amp; social creative posts (3 items).</div>
                    </div>
                    <div class="tmpl-card-footer">
                        <span class="tmpl-price-tag">₹45,000 + GST</span>
                        <span class="tmpl-apply-btn">Load Model</span>
                    </div>
                </div>

                <!-- Template 4: Software AMC & Cloud Server -->
                <div class="template-model-card" onclick="applyTemplateModel('cloud_amc')" id="tmpl-cloud_amc">
                    <div>
                        <div class="tmpl-card-top">
                            <div class="tmpl-icon-box"><i class="fa-solid fa-server"></i></div>
                            <div class="tmpl-title">Software AMC &amp; Server Care</div>
                        </div>
                        <div class="tmpl-desc">Annual maintenance contract, cloud monitoring &amp; backup maintenance (3 items).</div>
                    </div>
                    <div class="tmpl-card-footer">
                        <span class="tmpl-price-tag">₹45,000 + GST</span>
                        <span class="tmpl-apply-btn">Load Model</span>
                    </div>
                </div>

                <!-- Template 5: Branding & UI Design -->
                <div class="template-model-card" onclick="applyTemplateModel('branding_design')" id="tmpl-branding_design">
                    <div>
                        <div class="tmpl-card-top">
                            <div class="tmpl-icon-box"><i class="fa-solid fa-palette"></i></div>
                            <div class="tmpl-title">UI/UX &amp; Corporate Identity</div>
                        </div>
                        <div class="tmpl-desc">Vector logo identity guidelines &amp; stationery social branding kit (2 items).</div>
                    </div>
                    <div class="tmpl-card-footer">
                        <span class="tmpl-price-tag">₹20,000 + GST</span>
                        <span class="tmpl-apply-btn">Load Model</span>
                    </div>
                </div>

                <!-- Template 6: Blank / Single Service -->
                <div class="template-model-card" onclick="applyTemplateModel('custom_blank')" id="tmpl-custom_blank">
                    <div>
                        <div class="tmpl-card-top">
                            <div class="tmpl-icon-box"><i class="fa-solid fa-pen-ruler"></i></div>
                            <div class="tmpl-title">Custom / Blank Invoice</div>
                        </div>
                        <div class="tmpl-desc">Clear items and start with a blank line item.</div>
                    </div>
                    <div class="tmpl-card-footer">
                        <span class="tmpl-price-tag">Custom Amount</span>
                        <span class="tmpl-apply-btn">Load Model</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Card: Invoice Line Items Builder -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header" style="justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="form-card-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3 class="form-card-title">Invoice Line Items &amp; Services</h3>
                    <p style="font-size: 11.5px; color: #64748B; margin: 2px 0 0 0;">Adjust any quantity or rate with the <strong>+</strong> / <strong>-</strong> steppers.</p>
                </div>
            </div>
            <button type="button" class="btn-item-add" onclick="addItemRow()">
                <i class="fa-solid fa-plus"></i> Add Item Line
            </button>
        </div>

        <div class="form-card-body" style="padding: 16px;">
            <div class="form-items-table-wrap">
                <table class="form-items-table" id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width: 38%; text-align: left;">Description / Service Details</th>
                            <th style="width: 12%; text-align: center;">HSN / SAC</th>
                            <th style="width: 13%; text-align: center;">Qty (+ / -)</th>
                            <th style="width: 17%; text-align: center;">Unit Rate (₹) (+ / -)</th>
                            <th style="width: 8%; text-align: center;">GST %</th>
                            <th style="width: 12%; text-align: center;">Row Total</th>
                            <th style="width: 40px; text-align: center;"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsTableBody">
                        @foreach($invoice->items as $idx => $item)
                        <tr class="item-row">
                            <td>
                                <div class="input-with-icon-wrap">
                                    <i class="fa-solid fa-pen-nib input-icon-left"></i>
                                    <input type="text" name="items[{{ $idx }}][description]" class="form-control-custom" placeholder="Service description..." value="{{ $item->description }}" required>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="items[{{ $idx }}][hsn_sac_code]" class="form-control-custom no-icon font-mono" style="text-align: center;" value="{{ $item->hsn_sac_code ?? '998314' }}">
                            </td>
                            <td>
                                <div class="stepper-control-wrap">
                                    <button type="button" class="btn-stepper-btn" onclick="stepQty(this, -1)" title="Minus 1 Qty">
                                        <i class="fa-solid fa-minus"></i>
                                    </button>
                                    <input type="number" step="0.01" name="items[{{ $idx }}][quantity]" class="stepper-input font-mono item-qty" value="{{ $item->quantity }}" min="0.01" oninput="recalculateTotals()" required>
                                    <button type="button" class="btn-stepper-btn" onclick="stepQty(this, 1)" title="Plus 1 Qty">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="stepper-control-wrap">
                                    <button type="button" class="btn-stepper-btn" onclick="stepPrice(this, -500)" title="Minus ₹500">
                                        <i class="fa-solid fa-minus"></i>
                                    </button>
                                    <div class="unit-rate-box">
                                        <span class="currency-tag">₹</span>
                                        <input type="number" step="1" name="items[{{ $idx }}][unit_price]" class="stepper-input font-mono item-price" value="{{ (int)$item->unit_price }}" min="0" oninput="recalculateTotals()" required>
                                    </div>
                                    <button type="button" class="btn-stepper-btn" onclick="stepPrice(this, 500)" title="Plus ₹500">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="select-with-icon-wrap">
                                    <select name="items[{{ $idx }}][gst_rate]" class="form-select-custom no-icon item-gst" style="text-align: center; padding-left: 8px !important; padding-right: 22px !important;" onchange="recalculateTotals()">
                                        <option value="18" {{ (int)$item->gst_rate == 18 ? 'selected' : '' }}>18%</option>
                                        <option value="12" {{ (int)$item->gst_rate == 12 ? 'selected' : '' }}>12%</option>
                                        <option value="5" {{ (int)$item->gst_rate == 5 ? 'selected' : '' }}>5%</option>
                                        <option value="0" {{ (int)$item->gst_rate == 0 ? 'selected' : '' }}>0%</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down select-chevron-right" style="right: 8px;"></i>
                                </div>
                            </td>
                            <td>
                                <span class="item-total-badge mono item-row-total">₹{{ number_format($item->total, 2) }}</span>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Remove Item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Terms & Notes + Breakdown Summary Cards -->
    <div class="form-2col-grid">
        <!-- Left: Payment Terms / Notes -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-comment-dots"></i>
                </div>
                <h3 class="form-card-title">Payment Terms &amp; Bank Notes</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom" for="notes">Notes / Instructions printed on Invoice</label>
                    <div class="textarea-counter-wrap">
                        <textarea name="notes" id="notes" class="form-textarea-custom" rows="4" maxlength="500" placeholder="Please make payment via UPI QR code or NEFT to our HDFC bank account listed below." oninput="document.getElementById('termsCharCount').innerText = this.value.length + ' / 500'">{{ old('notes', $invoice->notes) }}</textarea>
                        <span class="char-counter-text" id="termsCharCount">{{ strlen($invoice->notes ?? '') }} / 500</span>
                    </div>
                </div>

                <div class="form-info-card-blue" style="margin-top: 6px;">
                    <i class="fa-solid fa-building-columns form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        <strong>Official Banking Details</strong><br>
                        Company bank credentials and official QR payment code will be stamped automatically on the generated PDF.
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Real-time Calculation Summary -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <h3 class="form-card-title">Financial Breakdown</h3>
            </div>
            <div class="form-card-body">
                <div class="form-totals-card">
                    <div class="totals-line-row">
                        <span>Taxable Amount (Subtotal):</span>
                        <span class="totals-line-val" id="calc-subtotal">₹{{ number_format($invoice->taxable_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" id="cgst-row">
                        <span>CGST (9%):</span>
                        <span class="totals-line-val" id="calc-cgst">₹{{ number_format($invoice->cgst_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" id="sgst-row">
                        <span>SGST (9%):</span>
                        <span class="totals-line-val" id="calc-sgst">₹{{ number_format($invoice->sgst_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" id="igst-row" style="display: none;">
                        <span>IGST (18%):</span>
                        <span class="totals-line-val" id="calc-igst">₹{{ number_format($invoice->igst_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" style="align-items: center; padding-top: 4px;">
                        <span>Special Discount (₹):</span>
                        <div class="stepper-control-wrap" style="width: 170px;">
                            <button type="button" class="btn-stepper-btn" onclick="stepDiscount(-500)" title="Minus ₹500 Discount">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <div class="unit-rate-box">
                                <span class="currency-tag">₹</span>
                                <input type="number" step="1" name="discount_amount" id="overall_discount" class="stepper-input font-mono" value="{{ (int)$invoice->discount_amount }}" min="0" oninput="recalculateTotals()">
                            </div>
                            <button type="button" class="btn-stepper-btn" onclick="stepDiscount(500)" title="Plus ₹500 Discount">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="totals-grand-row">
                        <span class="totals-grand-label">This Invoice Total:</span>
                        <span class="totals-grand-val" id="calc-grand-total">₹{{ number_format($invoice->total_amount, 2) }}</span>
                    </div>

                    @if($invoice->paid_amount > 0)
                    <div class="totals-line-row" style="font-size: 13px; color: #16A34A; margin-top: 4px;">
                        <span>Paid for this Invoice:</span>
                        <span class="totals-line-val font-mono">-₹{{ number_format($invoice->paid_amount, 2) }}</span>
                    </div>
                    @endif

                    <div class="totals-line-row" style="font-size: 13px; color: #DC2626; margin-top: 4px; font-weight: 700;">
                        <span>Invoice Balance Due:</span>
                        <span class="totals-line-val font-mono" id="calc-invoice-balance">₹{{ number_format($invoice->pending_balance, 2) }}</span>
                    </div>

                    @if(($clientPreviousBalance ?? 0) > 0)
                    <div class="totals-line-row" style="padding-top: 6px; margin-top: 6px; border-top: 1px dashed #E2E8F0; font-size: 13px; color: #B45309;">
                        <span><i class="fa-solid fa-clock-rotate-left"></i> Client Other Pending Dues:</span>
                        <span class="totals-line-val font-mono" style="font-weight: 700; color: #B45309;">₹{{ number_format($clientPreviousBalance, 2) }}</span>
                    </div>

                    <div class="totals-grand-row" style="background: #FEF3C7; border: 1px solid #FDE68A; border-radius: 8px; padding: 10px 14px; margin-top: 8px;">
                        <span class="totals-grand-label" style="color: #92400E; font-size: 13.5px;"><i class="fa-solid fa-calculator"></i> Total Client Balance Due:</span>
                        <span class="totals-grand-val font-mono" id="calc-client-net-total" style="color: #B45309; font-size: 17px;">₹{{ number_format(($invoice->pending_balance + $clientPreviousBalance), 2) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Cancel &amp; Back
        </a>
        <button type="submit" class="btn-form-submit">
            <i class="fa-solid fa-check"></i> Save Invoice Updates
        </button>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let itemIndex = {{ count($invoice->items) }};
    const paidAmount = {{ (float)$invoice->paid_amount }};
    const clientPreviousBalance = {{ (float)($clientPreviousBalance ?? 0) }};

    const INVOICE_TEMPLATES = {
        web_dev: {
            name: "Web & SaaS Application",
            items: [
                { description: "UI/UX Design, Wireframing & Responsive Prototypes", hsn_sac_code: "998314", quantity: 1, unit_price: 15000, gst_rate: 18 },
                { description: "Core Web Application & Backend Architecture (Laravel / React)", hsn_sac_code: "998314", quantity: 1, unit_price: 45000, gst_rate: 18 },
                { description: "Payment Gateway Integration & Third-Party APIs Setup", hsn_sac_code: "998314", quantity: 1, unit_price: 10000, gst_rate: 18 },
                { description: "Production Server Deployment, SSL Security & Domain Config", hsn_sac_code: "998315", quantity: 1, unit_price: 5000, gst_rate: 18 }
            ],
            notes: "Payment Terms: 50% advance on signoff, 50% upon milestone completion and UAT acceptance."
        },
        mobile_app: {
            name: "Mobile App Development",
            items: [
                { description: "Cross-Platform Mobile App (iOS & Android - Flutter/React Native)", hsn_sac_code: "998314", quantity: 1, unit_price: 65000, gst_rate: 18 },
                { description: "Scalable RESTful API Backend & Cloud Database Architecture", hsn_sac_code: "998314", quantity: 1, unit_price: 25000, gst_rate: 18 },
                { description: "Google Play Store & Apple App Store Publishing & Verification", hsn_sac_code: "998315", quantity: 1, unit_price: 10000, gst_rate: 18 }
            ],
            notes: "Complete source code transferred upon final settlement. Includes 30 days post-launch warranty bug support."
        },
        marketing_seo: {
            name: "Digital Marketing & SEO",
            items: [
                { description: "Search Engine Optimization (SEO) & Technical Audit Retainer", hsn_sac_code: "998313", quantity: 1, unit_price: 15000, gst_rate: 18 },
                { description: "Meta & Google Ads Campaign Strategy, Setup & Conversion Optimization", hsn_sac_code: "998313", quantity: 1, unit_price: 12000, gst_rate: 18 },
                { description: "Creative Social Media Graphics & Content Marketing (15 Monthly Posts)", hsn_sac_code: "998313", quantity: 1, unit_price: 18000, gst_rate: 18 }
            ],
            notes: "Ad spend budgets to be billed directly via client Meta & Google billing accounts. Retainer invoiced monthly in advance."
        },
        cloud_amc: {
            name: "Software AMC & Server Care",
            items: [
                { description: "Annual Software Maintenance Contract (AMC) & Security Patching", hsn_sac_code: "998316", quantity: 1, unit_price: 24000, gst_rate: 18 },
                { description: "Cloud Infrastructure 24/7 Monitoring & Performance Optimization", hsn_sac_code: "998315", quantity: 1, unit_price: 12000, gst_rate: 18 },
                { description: "Weekly Cloud Database Backups & Disaster Recovery Standby", hsn_sac_code: "998315", quantity: 1, unit_price: 9000, gst_rate: 18 }
            ],
            notes: "Includes up to 10 hours of priority technical incident response per month during regular operating hours."
        },
        branding_design: {
            name: "UI/UX & Brand Identity",
            items: [
                { description: "Vector Logo Design & Official Brand Identity Guidelines Kit", hsn_sac_code: "998314", quantity: 1, unit_price: 12000, gst_rate: 18 },
                { description: "Corporate Stationery & Social Media Branding Media Kit", hsn_sac_code: "998314", quantity: 1, unit_price: 8000, gst_rate: 18 }
            ],
            notes: "All high-resolution SVG, PDF, and source design files will be handed over upon full invoice settlement."
        },
        custom_blank: {
            name: "Custom Blank Invoice",
            items: [
                { description: "Custom Software Engineering Services", hsn_sac_code: "998314", quantity: 1, unit_price: 10000, gst_rate: 18 }
            ],
            notes: "Please make payment via UPI QR code or NEFT to our HDFC bank account listed below."
        }
    };

    function applyTemplateModel(key) {
        const tmpl = INVOICE_TEMPLATES[key];
        if (!tmpl) return;

        document.querySelectorAll('.template-model-card').forEach(c => c.classList.remove('active-model'));
        const selectedCard = document.getElementById('tmpl-' + key);
        if (selectedCard) selectedCard.classList.add('active-model');

        document.getElementById('activeModelBadge').innerText = tmpl.name;

        const tbody = document.getElementById('itemsTableBody');
        tbody.innerHTML = '';
        itemIndex = 0;

        tmpl.items.forEach(it => {
            addItemRowWithData(it.description, it.hsn_sac_code, it.quantity, it.unit_price, it.gst_rate);
        });

        if (tmpl.notes && document.getElementById('notes')) {
            document.getElementById('notes').value = tmpl.notes;
            const counter = document.getElementById('termsCharCount');
            if (counter) counter.innerText = tmpl.notes.length + ' / 500';
        }

        recalculateTotals();
    }

    function createRowHtml(idx, desc = '', hsn = '998314', qty = 1, price = 0, gst = 18) {
        return `
            <td>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-pen-nib input-icon-left"></i>
                    <input type="text" name="items[${idx}][description]" class="form-control-custom" placeholder="Service description..." value="${escapeHtml(desc)}" required>
                </div>
            </td>
            <td>
                <input type="text" name="items[${idx}][hsn_sac_code]" class="form-control-custom no-icon font-mono" style="text-align: center;" value="${escapeHtml(hsn)}">
            </td>
            <td>
                <div class="stepper-control-wrap">
                    <button type="button" class="btn-stepper-btn" onclick="stepQty(this, -1)" title="Minus 1 Qty">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <input type="number" step="0.01" name="items[${idx}][quantity]" class="stepper-input font-mono item-qty" value="${qty}" min="0.01" oninput="recalculateTotals()" required>
                    <button type="button" class="btn-stepper-btn" onclick="stepQty(this, 1)" title="Plus 1 Qty">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </td>
            <td>
                <div class="stepper-control-wrap">
                    <button type="button" class="btn-stepper-btn" onclick="stepPrice(this, -500)" title="Minus ₹500">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <div class="unit-rate-box">
                        <span class="currency-tag">₹</span>
                        <input type="number" step="1" name="items[${idx}][unit_price]" class="stepper-input font-mono item-price" value="${price}" min="0" oninput="recalculateTotals()" required>
                    </div>
                    <button type="button" class="btn-stepper-btn" onclick="stepPrice(this, 500)" title="Plus ₹500">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </td>
            <td>
                <div class="select-with-icon-wrap">
                    <select name="items[${idx}][gst_rate]" class="form-select-custom no-icon item-gst" style="text-align: center; padding-left: 8px !important; padding-right: 22px !important;" onchange="recalculateTotals()">
                        <option value="18" ${gst == 18 ? 'selected' : ''}>18%</option>
                        <option value="12" ${gst == 12 ? 'selected' : ''}>12%</option>
                        <option value="5" ${gst == 5 ? 'selected' : ''}>5%</option>
                        <option value="0" ${gst == 0 ? 'selected' : ''}>0%</option>
                    </select>
                    <i class="fa-solid fa-chevron-down select-chevron-right" style="right: 8px;"></i>
                </div>
            </td>
            <td>
                <span class="item-total-badge mono item-row-total">₹0.00</span>
            </td>
            <td style="text-align: center;">
                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Remove Item">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;
    }

    function addItemRowWithData(desc, hsn, qty, price, gst) {
        const tbody = document.getElementById('itemsTableBody');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = createRowHtml(itemIndex, desc, hsn, qty, price, gst);
        tbody.appendChild(tr);
        itemIndex++;
    }

    function addItemRow() {
        const tbody = document.getElementById('itemsTableBody');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = createRowHtml(itemIndex, '', '998314', 1, 0, 18);
        tbody.appendChild(tr);
        itemIndex++;
        recalculateTotals();
    }

    function removeItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
            recalculateTotals();
        } else {
            alert('At least one invoice line item is required.');
        }
    }

    function stepQty(btn, delta) {
        const row = btn.closest('.item-row');
        if (!row) return;
        const input = row.querySelector('.item-qty');
        if (!input) return;
        let val = parseFloat(input.value || 0) + delta;
        if (val < 0.01) val = 0.01;
        input.value = (val % 1 === 0) ? val : parseFloat(val.toFixed(2));
        recalculateTotals();
    }

    function stepPrice(btn, delta) {
        const row = btn.closest('.item-row');
        if (!row) return;
        const input = row.querySelector('.item-price');
        if (!input) return;
        let val = parseFloat(input.value || 0) + delta;
        if (val < 0) val = 0;
        input.value = Math.round(val);
        recalculateTotals();
    }

    function stepDiscount(delta) {
        const input = document.getElementById('overall_discount');
        if (!input) return;
        let val = parseFloat(input.value || 0) + delta;
        if (val < 0) val = 0;
        input.value = Math.round(val);
        recalculateTotals();
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, m => map[m]);
    }

    function recalculateTotals() {
        let subtotal = 0;
        let totalTax = 0;
        let cgst = 0;
        let sgst = 0;
        let igst = 0;
        const isInterstate = document.getElementById('tax_type').value === 'INTER';
        const rows = document.querySelectorAll('.item-row');

        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('.item-qty')?.value || 0);
            const price = parseFloat(row.querySelector('.item-price')?.value || 0);
            const gstRate = parseFloat(row.querySelector('.item-gst')?.value || 0);

            const rowTaxable = qty * price;
            const rowTax = rowTaxable * (gstRate / 100);
            const rowTotal = rowTaxable + rowTax;

            subtotal += rowTaxable;
            totalTax += rowTax;

            if (isInterstate) {
                igst += rowTax;
            } else {
                cgst += rowTax / 2;
                sgst += rowTax / 2;
            }

            const totalEl = row.querySelector('.item-row-total');
            if (totalEl) {
                totalEl.innerText = '₹' + rowTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        });

        if (isInterstate) {
            document.getElementById('cgst-row').style.display = 'none';
            document.getElementById('sgst-row').style.display = 'none';
            document.getElementById('igst-row').style.display = 'flex';
        } else {
            document.getElementById('cgst-row').style.display = 'flex';
            document.getElementById('sgst-row').style.display = 'flex';
            document.getElementById('igst-row').style.display = 'none';
        }

        const discount = parseFloat(document.getElementById('overall_discount')?.value || 0);
        const grandTotal = Math.max(0, subtotal - discount + totalTax);

        const formattedSubtotal = '₹' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const formattedCgst = '₹' + cgst.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const formattedSgst = '₹' + sgst.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const formattedIgst = '₹' + igst.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const formattedGrand = '₹' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const formattedTax = '₹' + totalTax.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('calc-subtotal').innerText = formattedSubtotal;
        document.getElementById('calc-cgst').innerText = formattedCgst;
        document.getElementById('calc-sgst').innerText = formattedSgst;
        document.getElementById('calc-igst').innerText = formattedIgst;
        document.getElementById('calc-grand-total').innerText = formattedGrand;

        const invoiceBalance = Math.max(0, grandTotal - paidAmount);
        const clientTotalDue = invoiceBalance + clientPreviousBalance;

        const elInvBal = document.getElementById('calc-invoice-balance');
        if (elInvBal) elInvBal.innerText = '₹' + invoiceBalance.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        const elClientNet = document.getElementById('calc-client-net-total');
        if (elClientNet) elClientNet.innerText = '₹' + clientTotalDue.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        const elBadge = document.getElementById('editClientTotalBalBadge');
        if (elBadge) elBadge.innerText = '₹' + clientTotalDue.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('mini-subtotal').innerText = formattedSubtotal;
        document.getElementById('mini-tax').innerText = formattedTax;
        document.getElementById('mini-grand-total').innerText = formattedGrand;
        document.getElementById('itemsCountBadge').innerText = rows.length + (rows.length === 1 ? ' item' : ' items');
    }

    document.addEventListener('DOMContentLoaded', () => {
        recalculateTotals();
    });
</script>
@endsection
