@extends('layouts.admin')

@section('title', 'Generate GST Tax Invoice')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon">
            <i class="fa-solid fa-file-invoice"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Generate GST Tax Invoice</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.invoices.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="button" class="btn-form-submit" onclick="document.getElementById('invoiceForm').submit()">
            <i class="fa-solid fa-file-arrow-up"></i> Issue Tax Invoice
        </button>
    </div>
</div>

<form action="{{ route('admin.invoices.store') }}" method="POST" id="invoiceForm">
    @csrf

    <!-- 3-Column Top Grid Cards -->
    <div class="form-3col-grid">
        <!-- Column 1: Client & Recipient Info -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-building"></i>
                </div>
                <h3 class="form-card-title">Client & Recipient</h3>
            </div>
            <div class="form-card-body">
                <!-- Select Client -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="client_id">Client / Company <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <select name="client_id" id="client_id" class="form-select-custom" required>
                            <option value="" disabled selected>-- Select Billed Client --</option>
                            @foreach($clients as $c)
                                @php
                                    $hasDifferentCompany = !empty($c->company_name) && strtolower(trim($c->company_name)) !== strtolower(trim($c->name));
                                    $clientLabel = $hasDifferentCompany ? "{$c->name} ({$c->company_name})" : ($c->company_name ?: $c->name);
                                @endphp
                                <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }} title="{{ $clientLabel }}">
                                    {{ \Illuminate\Support\Str::limit($clientLabel, 38) }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Invoice Date -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="invoice_date">Invoice Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" name="invoice_date" id="invoice_date" class="form-control-custom" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <!-- Payment Due Date -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="due_date">Payment Due Date <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar-check input-icon-left"></i>
                        <input type="date" name="due_date" id="due_date" class="form-control-custom" value="{{ old('due_date', date('Y-m-d', strtotime('+15 days'))) }}" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Tax & Dispatch Setup -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <h3 class="form-card-title">Tax & Dispatch Setup</h3>
            </div>
            <div class="form-card-body">
                <!-- Tax Mode Indicator -->
                <div class="form-group-custom">
                    <label class="form-label-custom">GST Tax Computation</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-calculator input-icon-left"></i>
                        <select id="tax_type" class="form-select-custom" onchange="recalculateTotals()">
                            <option value="INTRA" selected>Intra-State GST (CGST + SGST Split)</option>
                            <option value="INTER">Inter-State GST (IGST Single 18%)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Currency -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Billing Currency</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                        <input type="text" class="form-control-custom" value="INR (Indian Rupee - ₹)" readonly style="background: #F8FAFC; color: #475569;">
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="form-info-card-blue">
                    <i class="fa-solid fa-circle-info form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        <strong>HSN / SAC Code 998314</strong><br>
                        Information technology software development &amp; infrastructure maintenance services.
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Summary & Quick Controls -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="form-card-title">Invoice Summary</h3>
            </div>
            <div class="form-card-body">
                <div class="form-totals-card" style="padding: 12px 14px; gap: 8px;">
                    <div class="totals-line-row">
                        <span>Items Count:</span>
                        <span class="totals-line-val" id="itemsCountBadge">1 item</span>
                    </div>
                    <div class="totals-line-row">
                        <span>Taxable Amount:</span>
                        <span class="totals-line-val" id="mini-subtotal">₹40,000.00</span>
                    </div>
                    <div class="totals-line-row">
                        <span>Total Tax (GST):</span>
                        <span class="totals-line-val" id="mini-tax">₹7,200.00</span>
                    </div>
                    <div class="totals-grand-row" style="padding-top: 8px; margin-top: 2px;">
                        <span class="totals-grand-label" style="font-size: 13px;">Total Due:</span>
                        <span class="totals-grand-val" id="mini-grand-total" style="font-size: 15px; padding: 2px 8px;">₹47,200.00</span>
                    </div>
                </div>

                <div class="form-group-custom" style="margin-top: 4px;">
                    <label class="form-label-custom">Direct Dispatch After Issue</label>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: #334155; cursor: pointer; margin-top: 4px;">
                        <input type="checkbox" name="auto_dispatch" value="1" checked style="accent-color: #4F46E5; width: 16px; height: 16px;">
                        <span>Notify client instantly via WhatsApp &amp; Email</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Card: Invoice Line Items Builder -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header" style="justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="form-card-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3 class="form-card-title">Invoice Line Items &amp; Services</h3>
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
                            <th style="width: 42%;">Description / Service Details</th>
                            <th style="width: 14%;">HSN / SAC</th>
                            <th style="width: 10%;">Qty</th>
                            <th style="width: 15%;">Unit Rate (₹)</th>
                            <th style="width: 11%;">GST %</th>
                            <th style="width: 13%;">Row Total</th>
                            <th style="width: 40px; text-align: center;"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsTableBody">
                        <tr class="item-row">
                            <td>
                                <div class="input-with-icon-wrap">
                                    <i class="fa-solid fa-pen-nib input-icon-left"></i>
                                    <input type="text" name="items[0][description]" class="form-control-custom" placeholder="e.g. Mobile App Development Milestone 1" value="Mobile App Development Milestone 1" required>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="items[0][hsn_sac_code]" class="form-control-custom no-icon font-mono" value="998314">
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[0][quantity]" class="form-control-custom no-icon font-mono item-qty" value="1" min="0.01" oninput="recalculateTotals()" required>
                            </td>
                            <td>
                                <div class="input-with-icon-wrap">
                                    <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                                    <input type="number" step="0.01" name="items[0][unit_price]" class="form-control-custom font-mono item-price" value="40000" min="0" oninput="recalculateTotals()" required>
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
                                <span class="item-total-badge mono item-row-total">₹47,200.00</span>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Remove Item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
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
                        <textarea name="notes" id="notes" class="form-textarea-custom" rows="4" maxlength="500" placeholder="Please make payment via UPI QR code or NEFT to our HDFC bank account listed below." oninput="document.getElementById('termsCharCount').innerText = this.value.length + ' / 500'">Please make payment via UPI QR code or NEFT to our HDFC bank account listed below.</textarea>
                        <span class="char-counter-text" id="termsCharCount">77 / 500</span>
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
                        <span class="totals-line-val" id="calc-subtotal">₹40,000.00</span>
                    </div>

                    <div class="totals-line-row" id="cgst-row">
                        <span>CGST (9%):</span>
                        <span class="totals-line-val" id="calc-cgst">₹3,600.00</span>
                    </div>

                    <div class="totals-line-row" id="sgst-row">
                        <span>SGST (9%):</span>
                        <span class="totals-line-val" id="calc-sgst">₹3,600.00</span>
                    </div>

                    <div class="totals-line-row" id="igst-row" style="display: none;">
                        <span>IGST (18%):</span>
                        <span class="totals-line-val" id="calc-igst">₹0.00</span>
                    </div>

                    <div class="totals-line-row" style="align-items: center; padding-top: 4px;">
                        <span>Special Discount (₹):</span>
                        <div class="input-with-icon-wrap" style="width: 140px;">
                            <span class="input-icon-left font-mono" style="font-weight: 700; font-size: 11px;">₹</span>
                            <input type="number" step="0.01" name="discount_amount" id="overall_discount" class="form-control-custom font-mono" style="padding: 6px 10px 6px 26px; text-align: right;" value="0" min="0" oninput="recalculateTotals()">
                        </div>
                    </div>

                    <div class="totals-grand-row">
                        <span class="totals-grand-label">Total Amount Due:</span>
                        <span class="totals-grand-val" id="calc-grand-total">₹47,200.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.invoices.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Cancel &amp; Back
        </a>
        <button type="submit" class="btn-form-submit">
            <i class="fa-solid fa-file-arrow-up"></i> Issue Tax Invoice
        </button>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let itemIndex = 1;

    function addItemRow() {
        const tbody = document.getElementById('itemsTableBody');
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
                <input type="text" name="items[${itemIndex}][hsn_sac_code]" class="form-control-custom no-icon font-mono" value="998314">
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
                <button type="button" class="btn-item-delete" onclick="removeItemRow(this)" title="Remove Item">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;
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

        // Mini card widgets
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
