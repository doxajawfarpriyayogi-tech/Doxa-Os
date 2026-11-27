@extends('layouts.admin')

@section('title', 'Edit Software Proposal & Quotation #' . $quotation->quotation_number)

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon">
            <i class="fa-solid fa-file-pen"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Edit Proposal &amp; Quotation #{{ $quotation->quotation_number }}</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.quotations.show', $quotation) }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="button" class="btn-form-submit" onclick="document.getElementById('quotationEditForm').submit()">
            <i class="fa-solid fa-check"></i> Update Quotation
        </button>
    </div>
</div>

<form action="{{ route('admin.quotations.update', $quotation) }}" method="POST" id="quotationEditForm">
    @csrf
    @method('PUT')

    <!-- 3-Column Top Grid -->
    <div class="form-3col-grid">
        <!-- Column 1: Lead & Client Selection -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-id-badge"></i>
                </div>
                <h3 class="form-card-title">Prospect / Client</h3>
            </div>
            <div class="form-card-body">
                <!-- Select Lead -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="lead_id">Select Lead / Prospect</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-bullseye input-icon-left"></i>
                        <select name="lead_id" id="lead_id" class="form-select-custom">
                            <option value="">-- Direct Client or Select Lead --</option>
                            @foreach($leads as $l)
                                <option value="{{ $l->id }}" {{ (old('lead_id', $quotation->lead_id) == $l->id) ? 'selected' : '' }}>
                                    {{ $l->name }} ({{ $l->company_name ?? 'Lead #' . $l->id }}) - {{ $l->phone }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Or Select Existing Client -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="client_id">Or Select Registered Client</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-building input-icon-left"></i>
                        <select name="client_id" id="client_id" class="form-select-custom">
                            <option value="">-- Choose Existing Client --</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}" {{ (old('client_id', $quotation->client_id) == $c->id) ? 'selected' : '' }}>
                                    {{ $c->name }} ({{ $c->client_code }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="status">Proposal Status</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-flag input-icon-left"></i>
                        <select name="status" id="status" class="form-select-custom">
                            @foreach(['DRAFT', 'SENT', 'ACCEPTED', 'REJECTED', 'CONVERTED'] as $st)
                                <option value="{{ $st }}" {{ (old('status', $quotation->status) == $st) ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Timeline & Tax Settings -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>
                <h3 class="form-card-title">Timeline &amp; Tax</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom" for="quotation_date">Proposal Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" name="quotation_date" id="quotation_date" class="form-control-custom" value="{{ old('quotation_date', $quotation->quotation_date ? $quotation->quotation_date->format('Y-m-d') : date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="valid_until">Validity Period <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar-check input-icon-left"></i>
                        <input type="date" name="valid_until" id="valid_until" class="form-control-custom" value="{{ old('valid_until', $quotation->valid_until ? $quotation->valid_until->format('Y-m-d') : date('Y-m-d', strtotime('+30 days'))) }}" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="timeline_weeks">Estimated Timeline (Weeks)</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-stopwatch input-icon-left"></i>
                        <input type="number" name="timeline_weeks" id="timeline_weeks" class="form-control-custom font-mono" value="{{ old('timeline_weeks', $quotation->timeline_weeks ?? 6) }}" min="1" max="52" placeholder="e.g., 6">
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Tax Computation & Summary -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <h3 class="form-card-title">Tax &amp; Overview</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom">GST Tax Computation</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-percent input-icon-left"></i>
                        <select id="is_interstate_select" class="form-select-custom" onchange="recalculateTotals()">
                            <option value="0" {{ ($quotation->igst_amount <= 0) ? 'selected' : '' }}>Intra-State GST (CGST 9% + SGST 9%)</option>
                            <option value="1" {{ ($quotation->igst_amount > 0) ? 'selected' : '' }}>Inter-State GST (IGST 18%)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-totals-card" style="padding: 12px 14px; gap: 8px;">
                    <div class="totals-line-row">
                        <span>Commercial Subtotal:</span>
                        <span class="totals-line-val" id="mini-subtotal">₹{{ number_format($quotation->subtotal, 2) }}</span>
                    </div>
                    <div class="totals-line-row">
                        <span>GST Tax Total:</span>
                        <span class="totals-line-val" id="mini-tax">₹{{ number_format($quotation->cgst_amount + $quotation->sgst_amount + $quotation->igst_amount, 2) }}</span>
                    </div>
                    <div class="totals-grand-row" style="padding-top: 8px; margin-top: 2px;">
                        <span class="totals-grand-label" style="font-size: 13px;">Proposal Total:</span>
                        <span class="totals-grand-val" id="mini-grand-total" style="font-size: 15px; padding: 2px 8px;">₹{{ number_format($quotation->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width: Proposed Technology Stack -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header">
            <div class="form-card-icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <h3 class="form-card-title">Proposed Technology Stack &amp; Architecture</h3>
        </div>
        <div class="form-card-body">
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                @php
                    $techs = ['Laravel PHP', 'Flutter (Android & iOS)', 'React.js', 'Vue.js', 'Node.js', 'Python / AI', 'MySQL DB', 'PostgreSQL', 'AWS Cloud Infrastructure', 'Firebase Services', 'Razorpay Payment Gateway', 'Tailwind CSS', 'Docker & CI/CD'];
                    $selectedTechs = (array)($quotation->tech_stack ?? []);
                @endphp
                @foreach($techs as $tech)
                    <input type="checkbox" name="tech_stack[]" id="tech_{{ Str::slug($tech) }}" value="{{ $tech }}" class="tech-tag-checkbox" {{ in_array($tech, $selectedTechs) ? 'checked' : '' }}>
                    <label for="tech_{{ Str::slug($tech) }}" class="tech-tag-label">
                        <i class="fa-solid fa-check" style="font-size: 11px;"></i>
                        <span>{{ $tech }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Full Width: Scope of Work (SOW) Builder -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header" style="justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="form-card-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h3 class="form-card-title">Scope of Work (SOW) Deliverables &amp; Milestones</h3>
            </div>
            <button type="button" class="btn-item-add" onclick="addSowRow()">
                <i class="fa-solid fa-plus"></i> Add Deliverable Module
            </button>
        </div>
        <div class="form-card-body">
            <div id="sow-container" style="display: flex; flex-direction: column; gap: 12px;">
                @php
                    $sowItems = (array)($quotation->scope_of_work ?? []);
                    if (empty($sowItems)) {
                        $sowItems = [
                            ['module_name' => '1. UI/UX & Wireframing', 'features' => 'User flow diagrams, Figma high-fidelity interactive prototype, dark/light theme designs.'],
                            ['module_name' => '2. Core Backend & REST API', 'features' => 'Secure Auth, Sanctum tokens, database architecture, live notifications, payment webhooks.'],
                            ['module_name' => '3. Mobile Application & Testing', 'features' => 'Flutter Android & iOS builds, API integration, QA regression testing & Store Deployment.']
                        ];
                    }
                @endphp
                @foreach($sowItems as $idx => $sow)
                <div class="sow-module-card">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Module / Phase</label>
                        <input type="text" name="scope_of_work[{{ $idx }}][module_name]" class="form-control-custom no-icon" placeholder="e.g. Module Name" value="{{ $sow['module_name'] ?? '' }}" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Deliverables &amp; Features</label>
                        <textarea name="scope_of_work[{{ $idx }}][features]" class="form-textarea-custom" rows="2" style="min-height: 60px;" placeholder="Features & Deliverables details...">{{ $sow['features'] ?? '' }}</textarea>
                    </div>
                    <button type="button" class="btn-item-delete" style="margin-top: 24px;" onclick="this.closest('.sow-module-card').remove()" title="Delete Module">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Full Width: Commercial Pricing & Line Items -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header" style="justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="form-card-icon">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <h3 class="form-card-title">Commercial Pricing &amp; Line Items (SAC 998311)</h3>
            </div>
            <button type="button" class="btn-item-add" onclick="addItemRow()">
                <i class="fa-solid fa-plus"></i> Add Line Item
            </button>
        </div>
        <div class="form-card-body" style="padding: 16px;">
            <div class="form-items-table-wrap">
                <table class="form-items-table" id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width: 42%;">Service Description</th>
                            <th style="width: 14%;">HSN / SAC</th>
                            <th style="width: 10%;">Qty</th>
                            <th style="width: 15%;">Rate (₹)</th>
                            <th style="width: 11%;">GST %</th>
                            <th style="width: 13%;">Total (₹)</th>
                            <th style="width: 40px; text-align: center;"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        @forelse($quotation->items as $iIdx => $item)
                        <tr class="item-row">
                            <td>
                                <div class="input-with-icon-wrap">
                                    <i class="fa-solid fa-pen-nib input-icon-left"></i>
                                    <input type="text" name="items[{{ $iIdx }}][description]" class="form-control-custom" placeholder="Service description..." value="{{ $item->description }}" required>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="items[{{ $iIdx }}][hsn_sac_code]" class="form-control-custom no-icon font-mono" value="{{ $item->hsn_sac_code ?? '998311' }}">
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[{{ $iIdx }}][quantity]" class="form-control-custom no-icon font-mono item-qty" value="{{ $item->quantity }}" min="0.01" oninput="recalculateTotals()" required>
                            </td>
                            <td>
                                <div class="input-with-icon-wrap">
                                    <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                                    <input type="number" step="0.01" name="items[{{ $iIdx }}][unit_price]" class="form-control-custom font-mono item-price" value="{{ $item->unit_price }}" min="0" oninput="recalculateTotals()" required>
                                </div>
                            </td>
                            <td>
                                <div class="select-with-icon-wrap">
                                    <select name="items[{{ $iIdx }}][gst_rate]" class="form-select-custom no-icon item-gst" onchange="recalculateTotals()">
                                        <option value="18" {{ ((int)$item->gst_rate === 18) ? 'selected' : '' }}>18%</option>
                                        <option value="12" {{ ((int)$item->gst_rate === 12) ? 'selected' : '' }}>12%</option>
                                        <option value="5" {{ ((int)$item->gst_rate === 5) ? 'selected' : '' }}>5%</option>
                                        <option value="0" {{ ((int)$item->gst_rate === 0) ? 'selected' : '' }}>0%</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                                </div>
                            </td>
                            <td>
                                <span class="item-total-badge mono item-row-total">₹{{ number_format($item->total, 2) }}</span>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Delete Item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr class="item-row">
                            <td>
                                <div class="input-with-icon-wrap">
                                    <i class="fa-solid fa-pen-nib input-icon-left"></i>
                                    <input type="text" name="items[0][description]" class="form-control-custom" placeholder="Service description..." value="Custom IT Software Development" required>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="items[0][hsn_sac_code]" class="form-control-custom no-icon font-mono" value="998311">
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[0][quantity]" class="form-control-custom no-icon font-mono item-qty" value="1" min="0.01" oninput="recalculateTotals()" required>
                            </td>
                            <td>
                                <div class="input-with-icon-wrap">
                                    <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                                    <input type="number" step="0.01" name="items[0][unit_price]" class="form-control-custom font-mono item-price" value="50000" min="0" oninput="recalculateTotals()" required>
                                </div>
                            </td>
                            <td>
                                <div class="select-with-icon-wrap">
                                    <select name="items[0][gst_rate]" class="form-select-custom no-icon item-gst" onchange="recalculateTotals()">
                                        <option value="18" selected>18%</option>
                                        <option value="12">12%</option>
                                        <option value="5">5%</option>
                                        <option value="0">0%</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                                </div>
                            </td>
                            <td>
                                <span class="item-total-badge mono item-row-total">₹59,000.00</span>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Delete Item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Terms & Milestones + Summary Breakdown -->
    <div class="form-2col-grid">
        <!-- Left: Payment Terms & Conditions -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <h3 class="form-card-title">Payment Milestones &amp; Terms</h3>
            </div>
            <div class="form-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom" for="payment_terms">Payment Terms &amp; Milestones</label>
                    <textarea name="payment_terms" id="payment_terms" class="form-textarea-custom" rows="3" style="min-height: 80px;">{{ old('payment_terms', $quotation->payment_terms) }}</textarea>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom" for="terms_conditions">Terms &amp; Conditions</label>
                    <textarea name="terms_conditions" id="terms_conditions" class="form-textarea-custom" rows="3" style="min-height: 80px;">{{ old('terms_conditions', $quotation->terms_conditions) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right: Proposal Commercials Summary -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="form-card-title">Commercials Summary</h3>
            </div>
            <div class="form-card-body">
                <div class="form-totals-card">
                    <div class="totals-line-row">
                        <span>Taxable Subtotal:</span>
                        <span class="totals-line-val" id="calc-subtotal">₹{{ number_format($quotation->subtotal, 2) }}</span>
                    </div>

                    <div class="totals-line-row" id="cgst-row" style="{{ $quotation->igst_amount > 0 ? 'display: none;' : '' }}">
                        <span>CGST (9%):</span>
                        <span class="totals-line-val" id="calc-cgst">₹{{ number_format($quotation->cgst_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" id="sgst-row" style="{{ $quotation->igst_amount > 0 ? 'display: none;' : '' }}">
                        <span>SGST (9%):</span>
                        <span class="totals-line-val" id="calc-sgst">₹{{ number_format($quotation->sgst_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" id="igst-row" style="{{ $quotation->igst_amount > 0 ? '' : 'display: none;' }}">
                        <span>IGST (18%):</span>
                        <span class="totals-line-val" id="calc-igst">₹{{ number_format($quotation->igst_amount, 2) }}</span>
                    </div>

                    <div class="totals-line-row" style="align-items: center; padding-top: 4px;">
                        <span>Special Discount (₹):</span>
                        <div class="input-with-icon-wrap" style="width: 140px;">
                            <span class="input-icon-left font-mono" style="font-weight: 700; font-size: 11px;">₹</span>
                            <input type="number" step="0.01" name="discount_amount" id="overall_discount" class="form-control-custom font-mono" style="padding: 6px 10px 6px 26px; text-align: right;" value="{{ old('discount_amount', $quotation->discount_amount ?? 0) }}" min="0" oninput="recalculateTotals()">
                        </div>
                    </div>

                    <div class="totals-grand-row">
                        <span class="totals-grand-label">Grand Total (Net):</span>
                        <span class="totals-grand-val" id="calc-grand-total">₹{{ number_format($quotation->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.quotations.show', $quotation) }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Cancel &amp; Back
        </a>
        <button type="submit" class="btn-form-submit">
            <i class="fa-solid fa-check"></i> Update Quotation
        </button>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let sowIndex = {{ count((array)($quotation->scope_of_work ?? [])) + 5 }};
    let itemIndex = {{ $quotation->items->count() + 5 }};

    function addSowRow() {
        const container = document.getElementById('sow-container');
        const div = document.createElement('div');
        div.className = 'sow-module-card';
        div.innerHTML = `
            <div class="form-group-custom">
                <label class="form-label-custom">Module / Phase</label>
                <input type="text" name="scope_of_work[${sowIndex}][module_name]" class="form-control-custom no-icon" placeholder="Module Name..." required>
            </div>
            <div class="form-group-custom">
                <label class="form-label-custom">Deliverables & Features</label>
                <textarea name="scope_of_work[${sowIndex}][features]" class="form-textarea-custom" rows="2" style="min-height: 60px;" placeholder="Features & Deliverables details..."></textarea>
            </div>
            <button type="button" class="btn-item-delete" style="margin-top: 24px;" onclick="this.closest('.sow-module-card').remove()" title="Delete Module">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        container.appendChild(div);
        sowIndex++;
    }

    function addItemRow() {
        const tbody = document.getElementById('itemsBody');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-pen-nib input-icon-left"></i>
                    <input type="text" name="items[${itemIndex}][description]" class="form-control-custom" placeholder="Service description..." required>
                </div>
            </td>
            <td>
                <input type="text" name="items[${itemIndex}][hsn_sac_code]" class="form-control-custom no-icon font-mono" value="998311">
            </td>
            <td>
                <input type="number" step="0.01" name="items[${itemIndex}][quantity]" class="form-control-custom no-icon font-mono item-qty" value="1" min="0.01" oninput="recalculateTotals()" required>
            </td>
            <td>
                <div class="input-with-icon-wrap">
                    <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                    <input type="number" step="0.01" name="items[${itemIndex}][unit_price]" class="form-control-custom font-mono item-price" value="0" min="0" oninput="recalculateTotals()" required>
                </div>
            </td>
            <td>
                <div class="select-with-icon-wrap">
                    <select name="items[${itemIndex}][gst_rate]" class="form-select-custom no-icon item-gst" onchange="recalculateTotals()">
                        <option value="18" selected>18%</option>
                        <option value="12">12%</option>
                        <option value="5">5%</option>
                        <option value="0">0%</option>
                    </select>
                    <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                </div>
            </td>
            <td>
                <span class="item-total-badge mono item-row-total">₹0.00</span>
            </td>
            <td style="text-align: center;">
                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Delete Item">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        itemIndex++;
        recalculateTotals();
    }

    function removeItemRow(btn) {
        const row = btn.closest('.item-row');
        if (document.querySelectorAll('.item-row').length > 1) {
            row.remove();
            recalculateTotals();
        } else {
            alert('Quotation must contain at least 1 line item.');
        }
    }

    function recalculateTotals() {
        let subtotal = 0;
        let totalTax = 0;
        const isInterstate = document.getElementById('is_interstate_select').value === '1';

        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const gstRate = parseFloat(row.querySelector('.item-gst').value) || 0;

            const rowGross = qty * price;
            const rowTax = rowGross * (gstRate / 100);
            const rowTotal = rowGross + rowTax;

            subtotal += rowGross;
            totalTax += rowTax;

            row.querySelector('.item-row-total').textContent = '₹' + rowTotal.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        });

        const overallDiscount = parseFloat(document.getElementById('overall_discount').value) || 0;
        const netTaxable = Math.max(0, subtotal - overallDiscount);
        const grandTotal = Math.max(0, netTaxable + totalTax);

        document.getElementById('calc-subtotal').textContent = '₹' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('mini-subtotal').textContent = '₹' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        if (isInterstate) {
            document.getElementById('cgst-row').style.display = 'none';
            document.getElementById('sgst-row').style.display = 'none';
            document.getElementById('igst-row').style.display = 'flex';
            document.getElementById('calc-igst').textContent = '₹' + totalTax.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            const halfTax = totalTax / 2;
            document.getElementById('cgst-row').style.display = 'flex';
            document.getElementById('sgst-row').style.display = 'flex';
            document.getElementById('igst-row').style.display = 'none';
            document.getElementById('calc-cgst').textContent = '₹' + halfTax.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('calc-sgst').textContent = '₹' + halfTax.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        document.getElementById('mini-tax').textContent = '₹' + totalTax.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('calc-grand-total').textContent = '₹' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('mini-grand-total').textContent = '₹' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    document.addEventListener('DOMContentLoaded', () => {
        recalculateTotals();
    });
</script>
@endsection
