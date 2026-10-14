@extends('layouts.admin')

@section('title', 'Tax Invoice ' . $invoice->invoice_number)

@section('styles')
<style>
/* ==========================================================================
   INVOICE TEMPLATE MODELS & QUICK ADJUST STYLES
   ========================================================================== */

/* Template Switcher Bar */
.invoice-toolbar-strip {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: var(--radius-md, 10px);
    padding: 10px 16px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.theme-selector-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.theme-selector-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 6px;
}
.theme-pills-list {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.btn-theme-pill {
    background: #F1F5F9;
    border: 1.5px solid #E2E8F0;
    color: #334155;
    font-size: 11.5px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-theme-pill:hover {
    background: #E2E8F0;
    color: #0F172A;
}
.btn-theme-pill.active {
    background: #4F46E5;
    border-color: #4F46E5;
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
}

/* Base Invoice Sheet */
.invoice-sheet-container {
    background: #FFFFFF;
    color: #1A202C;
    border-radius: var(--radius-lg, 12px);
    padding: 44px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    border: 1px solid #E2E8F0;
    position: relative;
    transition: all 0.25s ease;
}

/* ==========================================================================
   TEMPLATE 1: MODERN INDIGO (Default)
   ========================================================================== */
.tmpl-modern .invoice-brand-title { color: #0F172A; font-size: 24px; font-weight: 800; }
.tmpl-modern .invoice-watermark-tag { color: #4F46E5; }
.tmpl-modern .invoice-table th { background: #F8FAFC; color: #475569; border-bottom: 2px solid #E2E8F0; }
.tmpl-modern .invoice-total-highlight { color: #10B981; }

/* ==========================================================================
   TEMPLATE 2: CLASSIC CORPORATE (Navy Blue & Formal Grid)
   ========================================================================== */
.tmpl-corporate {
    border-top: 6px solid #1E3A8A;
}
.tmpl-corporate .invoice-header-row {
    background: #F0F4F8;
    padding: 20px;
    border-radius: 8px;
    border-bottom: 2px solid #CBD5E1;
}
.tmpl-corporate .invoice-brand-title { color: #1E3A8A; font-family: serif; font-size: 26px; }
.tmpl-corporate .invoice-watermark-tag { color: #1E3A8A; }
.tmpl-corporate .invoice-table { border: 1px solid #CBD5E1; }
.tmpl-corporate .invoice-table th { background: #1E3A8A; color: #FFFFFF; border: 1px solid #1E3A8A; }
.tmpl-corporate .invoice-table td { border: 1px solid #E2E8F0; }
.tmpl-corporate .invoice-total-highlight { color: #1E3A8A; }

/* ==========================================================================
   TEMPLATE 3: EXECUTIVE EMERALD (Green & Dark Accents)
   ========================================================================== */
.tmpl-emerald {
    border-top: 6px solid #059669;
}
.tmpl-emerald .invoice-brand-title { color: #064E3B; font-weight: 900; }
.tmpl-emerald .invoice-watermark-tag { color: #059669; }
.tmpl-emerald .invoice-table th { background: #ECFDF5; color: #065F46; border-bottom: 2px solid #A7F3D0; }
.tmpl-emerald .invoice-total-highlight { color: #059669; }

/* ==========================================================================
   TEMPLATE 4: MINIMALIST CLEAN (Stark Slate Monochrome)
   ========================================================================== */
.tmpl-minimal {
    padding: 32px;
    border: 1px solid #CBD5E1;
}
.tmpl-minimal .invoice-brand-title { color: #0F172A; font-size: 20px; font-weight: 700; }
.tmpl-minimal .invoice-watermark-tag { color: #475569; letter-spacing: 0.15em; }
.tmpl-minimal .invoice-table th { background: transparent; border-bottom: 1px solid #0F172A; color: #0F172A; font-weight: 700; }
.tmpl-minimal .invoice-table td { border-bottom: 1px solid #F1F5F9; }
.tmpl-minimal .invoice-total-highlight { color: #0F172A; }

/* Quick Adjust Mode Controls */
.adjust-mode-banner {
    background: linear-gradient(135deg, #FEF3C7, #FDE68A);
    border: 1px solid #F59E0B;
    border-radius: 8px;
    padding: 10px 16px;
    margin-bottom: 16px;
    display: none;
    align-items: center;
    justify-content: space-between;
    animation: fadeIn 0.2s ease;
}
.adjust-mode-banner.show {
    display: flex;
}
.adjust-stepper-wrap {
    display: inline-flex;
    align-items: center;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    overflow: hidden;
}
.adjust-btn {
    background: #F8FAFC;
    border: none;
    color: #334155;
    width: 26px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
}
.adjust-btn:hover {
    background: #EEF2FF;
    color: #4F46E5;
}
.adjust-input {
    width: 55px;
    border: none;
    outline: none;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    padding: 2px;
    height: 30px;
}
.adjust-input.rate-input {
    width: 80px;
    text-align: right;
    padding-right: 6px;
}

@media print {
    .page-top-action-bar,
    .invoice-toolbar-strip,
    .adjust-mode-banner,
    .no-print {
        display: none !important;
    }
    .invoice-sheet-container {
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection

@section('content')
<div class="animate-fade-in" style="max-width: 960px; margin: 0 auto;">

    <!-- Top Action Bar -->
    <div class="page-top-action-bar">
        <div class="action-bar-left">
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Invoices
            </a>
        </div>
        <div class="action-bar-right" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button type="button" class="btn btn-warning" id="btnToggleAdjust" onclick="toggleQuickAdjust()" style="background: #F59E0B; color: #fff; border: none; font-weight: 700;">
                <i class="fa-solid fa-sliders"></i> Adjust Amounts (+ / -)
            </button>
            <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square"></i> Full Edit
            </a>
            <a href="{{ route('admin.invoices.pdf', $invoice) }}" target="_blank" class="btn btn-dark">
                <i class="fa-solid fa-file-pdf"></i> Clean PDF
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fa-solid fa-print"></i> Print Invoice
            </button>
            <form method="POST" action="{{ route('admin.invoices.dispatch', $invoice) }}" style="display: inline;">
                @csrf
                <input type="hidden" name="channel" value="WHATSAPP">
                <button type="submit" class="btn btn-whatsapp">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                </button>
            </form>
        </div>
    </div>

    <!-- Template Switcher Strip -->
    <div class="invoice-toolbar-strip">
        <div class="theme-selector-wrap">
            <span class="theme-selector-label">
                <i class="fa-solid fa-wand-magic-sparkles" style="color: #6366F1;"></i> Invoice Template Model:
            </span>
            <div class="theme-pills-list">
                <button type="button" class="btn-theme-pill active" onclick="setInvoiceTheme('modern', this)">
                    <i class="fa-solid fa-layer-group"></i> Modern Indigo
                </button>
                <button type="button" class="btn-theme-pill" onclick="setInvoiceTheme('corporate', this)">
                    <i class="fa-solid fa-building-columns"></i> Classic Corporate
                </button>
                <button type="button" class="btn-theme-pill" onclick="setInvoiceTheme('emerald', this)">
                    <i class="fa-solid fa-gem"></i> Executive Emerald
                </button>
                <button type="button" class="btn-theme-pill" onclick="setInvoiceTheme('minimal', this)">
                    <i class="fa-solid fa-file-lines"></i> Minimalist Clean
                </button>
            </div>
        </div>
        <div style="font-size: 12px; color: #64748B;">
            Printed layout adapts to selected model
        </div>
    </div>

    <!-- Interactive Adjust Alert Banner -->
    <div class="adjust-mode-banner" id="adjustModeBanner">
        <div style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-exclamation" style="color: #B45309; font-size: 16px;"></i>
            <span style="font-size: 12.5px; font-weight: 700; color: #92400E;">
                Quick Adjust Mode Active: Click <strong>+</strong> and <strong>-</strong> to adjust quantities or rates.
            </span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <button type="button" class="btn btn-success btn-sm" onclick="saveAdjustedInvoice()" id="btnSaveAdjusted" style="font-weight: 700; padding: 4px 12px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Adjusted Invoice
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="cancelQuickAdjust()" style="padding: 4px 10px;">
                Cancel
            </button>
        </div>
    </div>

    <!-- Printable Invoice Sheet -->
    <div class="invoice-sheet-container tmpl-modern" id="invoiceSheet">
        <!-- Invoice Header -->
        <div class="invoice-header-row" style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #E2E8F0; padding-bottom: 24px; margin-bottom: 24px;">
            <div>
                <h1 class="invoice-brand-title" style="margin-bottom: 4px; font-weight: 800;">{{ $invoice->business->name }}</h1>
                <div style="font-size: 12.5px; color: #64748B;">{{ $invoice->business->address_line1 }}, {{ $invoice->business->city }}, {{ $invoice->business->state }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Phone: {{ $invoice->business->phone }} | Email: {{ $invoice->business->email }}</div>
                @if($invoice->business->gstin)
                    <div style="font-size: 12px; font-weight: 700; color: #0F172A; margin-top: 4px;">GSTIN: {{ $invoice->business->gstin }}</div>
                @endif
            </div>

            <div style="text-align: right;">
                <h2 class="invoice-watermark-tag" style="font-size: 22px; text-transform: uppercase; font-weight: 900; margin: 0 0 4px 0;">TAX INVOICE</h2>
                <div style="font-family: monospace; font-size: 15px; font-weight: 800; color: #0F172A;">{{ $invoice->invoice_number }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Due Date: {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</div>
            </div>
        </div>

        <!-- Bill To & Payment Status -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #94A3B8; margin-bottom: 4px;">Billed To:</div>
                <h3 style="color: #0F172A; font-size: 17px; font-weight: 700; margin: 0 0 2px 0;">{{ $invoice->client->name }}</h3>
                @if($invoice->client->company_name)
                    <div style="font-size: 13px; font-weight: 600; color: #334155;">{{ $invoice->client->company_name }}</div>
                @endif
                <div style="font-size: 12.5px; color: #64748B;">{{ $invoice->client->billing_address ?? $invoice->client->address ?? 'Tamil Nadu, India' }}</div>
                @if($invoice->client->gstin)
                    <div style="font-size: 12px; font-weight: 700; color: #0F172A; margin-top: 2px;">GSTIN: {{ $invoice->client->gstin }}</div>
                @endif
            </div>

            <div style="text-align: right; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; min-width: 200px;">
                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748B;">Invoice Status:</div>
                <div id="liveStatusBadge" style="font-size: 16px; font-weight: 800; color: {{ $invoice->status === 'PAID' ? '#10B981' : ($invoice->status === 'PARTIALLY_PAID' ? '#D97706' : '#EF4444') }};">
                    {{ $invoice->status }}
                </div>
                <div style="font-size: 12px; font-family: monospace; color: #64748B; margin-top: 3px;">
                    This Invoice Due: <strong id="livePendingBalance" style="color: #EF4444;">₹{{ number_format($invoice->pending_balance, 2) }}</strong>
                </div>
                @if(($clientPreviousBalance ?? 0) > 0)
                <div style="font-size: 11.5px; font-family: monospace; color: #B45309; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #CBD5E1;">
                    Client Prev Dues: <strong>₹{{ number_format($clientPreviousBalance, 2) }}</strong>
                </div>
                <div style="font-size: 11.5px; font-family: monospace; color: #0F172A; font-weight: 700; margin-top: 2px;">
                    Total Outstanding: <strong>₹{{ number_format($clientTotalBalance ?? ($invoice->pending_balance + $clientPreviousBalance), 2) }}</strong>
                </div>
                @endif
            </div>
        </div>

        <!-- Itemized Table -->
        <table class="invoice-table" style="width: 100%; border-collapse: collapse; margin-bottom: 24px;" id="viewItemsTable">
            <thead>
                <tr style="text-align: left;">
                    <th style="padding: 10px; font-size: 12px; width: 35px;">#</th>
                    <th style="padding: 10px; font-size: 12px;">Item Description</th>
                    <th style="padding: 10px; font-size: 12px; width: 75px;">HSN/SAC</th>
                    <th style="padding: 10px; font-size: 12px; width: 110px; text-align: center;">Qty</th>
                    <th style="padding: 10px; font-size: 12px; width: 150px; text-align: right;">Rate (₹)</th>
                    <th style="padding: 10px; font-size: 12px; width: 120px; text-align: right;">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $idx => $item)
                <tr class="view-item-row" data-gst="{{ $item->gst_rate }}" style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 10px; font-size: 13px;">{{ $idx + 1 }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; font-weight: 600;">
                        <span class="static-desc">{{ $item->description }}</span>
                        <input type="text" class="form-control-custom edit-desc-input" value="{{ $item->description }}" style="display: none; height: 32px; font-size: 12px;">
                    </td>
                    <td style="padding: 12px 10px; font-size: 12px; color: #64748B;">
                        <span class="static-hsn">{{ $item->hsn_sac_code ?? '998314' }}</span>
                        <input type="text" class="form-control-custom edit-hsn-input font-mono" value="{{ $item->hsn_sac_code ?? '998314' }}" style="display: none; height: 32px; font-size: 11.5px; width: 75px;">
                    </td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: center;">
                        <span class="static-qty font-mono">{{ $item->quantity }}</span>
                        <div class="adjust-stepper-wrap edit-qty-stepper" style="display: none; margin: 0 auto;">
                            <button type="button" class="adjust-btn" onclick="stepLiveQty(this, -1)">-</button>
                            <input type="number" step="0.01" class="adjust-input live-qty-val font-mono" value="{{ $item->quantity }}" min="0.01" oninput="recalcLiveView()">
                            <button type="button" class="adjust-btn" onclick="stepLiveQty(this, 1)">+</button>
                        </div>
                    </td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: right; font-family: monospace;">
                        <span class="static-price">₹{{ number_format($item->unit_price, 2) }}</span>
                        <div class="adjust-stepper-wrap edit-price-stepper" style="display: none; margin-left: auto;">
                            <button type="button" class="adjust-btn" onclick="stepLivePrice(this, -500)">-</button>
                            <input type="number" step="1" class="adjust-input rate-input live-price-val font-mono" value="{{ (int)$item->unit_price }}" min="0" oninput="recalcLiveView()">
                            <button type="button" class="adjust-btn" onclick="stepLivePrice(this, 500)">+</button>
                        </div>
                    </td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: right; font-family: monospace; font-weight: 700;">
                        <span class="live-row-total">₹{{ number_format($item->total, 2) }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Breakdown -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 32px;">
            <div style="width: 340px;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">Taxable Subtotal:</span>
                    <span style="font-family: monospace; font-weight: 600;" id="liveSubtotal">₹{{ number_format($invoice->taxable_amount, 2) }}</span>
                </div>

                @php
                    $hasCgst = $invoice->cgst_amount > 0 || $invoice->igst_amount == 0;
                @endphp
                <div id="liveCgstRow" style="display: {{ $hasCgst ? 'flex' : 'none' }}; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">CGST (9%):</span>
                    <span style="font-family: monospace;" id="liveCgst">₹{{ number_format($invoice->cgst_amount, 2) }}</span>
                </div>
                <div id="liveSgstRow" style="display: {{ $hasCgst ? 'flex' : 'none' }}; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">SGST (9%):</span>
                    <span style="font-family: monospace;" id="liveSgst">₹{{ number_format($invoice->sgst_amount, 2) }}</span>
                </div>
                <div id="liveIgstRow" style="display: {{ !$hasCgst ? 'flex' : 'none' }}; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">IGST (18%):</span>
                    <span style="font-family: monospace;" id="liveIgst">₹{{ number_format($invoice->igst_amount, 2) }}</span>
                </div>

                <!-- Live Discount Adjust Row -->
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">Discount:</span>
                    <span class="static-discount" style="font-family: monospace; color: #DC2626;" id="staticDiscountVal">₹{{ number_format($invoice->discount_amount, 2) }}</span>
                    <div class="adjust-stepper-wrap edit-discount-stepper" style="display: none;">
                        <button type="button" class="adjust-btn" onclick="stepLiveDiscount(-500)">-</button>
                        <input type="number" step="1" id="liveDiscountVal" class="adjust-input rate-input font-mono" value="{{ (int)$invoice->discount_amount }}" min="0" oninput="recalcLiveView()">
                        <button type="button" class="adjust-btn" onclick="stepLiveDiscount(500)">+</button>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 17px; font-weight: 800; border-top: 2px solid #0F172A; padding-top: 8px; margin-top: 8px;">
                    <span>Total Amount:</span>
                    <span class="invoice-total-highlight" style="font-family: monospace;" id="liveGrandTotal">₹{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 600; color: #16A34A; margin-top: 4px;">
                    <span>Paid Amount:</span>
                    <span style="font-family: monospace;" id="livePaidAmount">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 700; color: #DC2626; margin-top: 4px;">
                    <span>Invoice Balance Due:</span>
                    <span style="font-family: monospace;" id="liveBalanceDue">₹{{ number_format($invoice->pending_balance, 2) }}</span>
                </div>

                @if(($clientPreviousBalance ?? 0) > 0)
                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: #B45309; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #CBD5E1;">
                    <span>Client Previous Balance:</span>
                    <span style="font-family: monospace;" id="livePrevBalance">₹{{ number_format($clientPreviousBalance, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 800; color: #92400E; margin-top: 6px; padding: 6px 10px; background: #FEF3C7; border: 1px solid #FDE68A; border-radius: 6px;">
                    <span>Client Total Outstanding:</span>
                    <span style="font-family: monospace;" id="liveClientTotalBalance">₹{{ number_format($clientTotalBalance ?? ($invoice->pending_balance + $clientPreviousBalance), 2) }}</span>
                </div>
                @endif
            </div>
        </div>
            </div>
        </div>

        <!-- Banking Information & Seal -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #E2E8F0; padding-top: 24px; flex-wrap: wrap; gap: 16px;">
            <div style="font-size: 12px; color: #64748B;">
                <div style="font-weight: 700; color: #0F172A; margin-bottom: 4px;">Bank &amp; Payment Details:</div>
                <div>Bank: <strong>{{ $invoice->business->bank_name ?? 'HDFC Bank' }}</strong></div>
                <div>A/C No: <strong style="font-family: monospace;">{{ $invoice->business->bank_account_number ?? $invoice->business->bank_account_no ?? '50200012345678' }}</strong></div>
                <div>IFSC: <strong style="font-family: monospace;">{{ $invoice->business->bank_ifsc ?? 'HDFC0000123' }}</strong></div>
                <div>UPI ID: <strong>{{ $invoice->business->upi_id ?? 'doxainfotech@hdfcbank' }}</strong></div>
            </div>

            <div style="text-align: center;">
                <div style="font-size: 11px; color: #94A3B8; margin-bottom: 40px;">For {{ $invoice->business->name }}</div>
                <div style="font-weight: 700; font-size: 13px; color: #0F172A; border-top: 1px dashed #CBD5E1; padding-top: 6px;">Authorized Signatory</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isAdjustMode = false;
    const paidAmount = {{ (float)$invoice->paid_amount }};
    const isInterstate = {{ $invoice->igst_amount > 0 ? 'true' : 'false' }};
    const clientPreviousBalance = {{ (float)($clientPreviousBalance ?? 0) }};

    function setInvoiceTheme(theme, btn) {
        const sheet = document.getElementById('invoiceSheet');
        sheet.className = 'invoice-sheet-container tmpl-' + theme;

        document.querySelectorAll('.btn-theme-pill').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
    }

    function toggleQuickAdjust() {
        isAdjustMode = !isAdjustMode;
        const banner = document.getElementById('adjustModeBanner');
        const btnToggle = document.getElementById('btnToggleAdjust');

        if (isAdjustMode) {
            banner.classList.add('show');
            btnToggle.innerHTML = '<i class="fa-solid fa-xmark"></i> Exit Adjust Mode';
            btnToggle.style.background = '#64748B';

            // Show edit inputs and hide static
            document.querySelectorAll('.static-desc').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.edit-desc-input').forEach(el => el.style.display = 'block');

            document.querySelectorAll('.static-hsn').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.edit-hsn-input').forEach(el => el.style.display = 'block');

            document.querySelectorAll('.static-qty').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.edit-qty-stepper').forEach(el => el.style.display = 'inline-flex');

            document.querySelectorAll('.static-price').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.edit-price-stepper').forEach(el => el.style.display = 'inline-flex');

            document.querySelectorAll('.static-discount').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.edit-discount-stepper').forEach(el => el.style.display = 'inline-flex');
        } else {
            cancelQuickAdjust();
        }
    }

    function cancelQuickAdjust() {
        isAdjustMode = false;
        document.getElementById('adjustModeBanner').classList.remove('show');
        const btnToggle = document.getElementById('btnToggleAdjust');
        btnToggle.innerHTML = '<i class="fa-solid fa-sliders"></i> Adjust Amounts (+ / -)';
        btnToggle.style.background = '#F59E0B';

        document.querySelectorAll('.static-desc').forEach(el => el.style.display = 'inline');
        document.querySelectorAll('.edit-desc-input').forEach(el => el.style.display = 'none');

        document.querySelectorAll('.static-hsn').forEach(el => el.style.display = 'inline');
        document.querySelectorAll('.edit-hsn-input').forEach(el => el.style.display = 'none');

        document.querySelectorAll('.static-qty').forEach(el => el.style.display = 'inline');
        document.querySelectorAll('.edit-qty-stepper').forEach(el => el.style.display = 'none');

        document.querySelectorAll('.static-price').forEach(el => el.style.display = 'inline');
        document.querySelectorAll('.edit-price-stepper').forEach(el => el.style.display = 'none');

        document.querySelectorAll('.static-discount').forEach(el => el.style.display = 'inline');
        document.querySelectorAll('.edit-discount-stepper').forEach(el => el.style.display = 'none');
    }

    function stepLiveQty(btn, delta) {
        const input = btn.parentElement.querySelector('.live-qty-val');
        if (!input) return;
        let val = parseFloat(input.value || 0) + delta;
        if (val < 0.01) val = 0.01;
        input.value = (val % 1 === 0) ? val : parseFloat(val.toFixed(2));
        recalcLiveView();
    }

    function stepLivePrice(btn, delta) {
        const input = btn.parentElement.querySelector('.live-price-val');
        if (!input) return;
        let val = parseFloat(input.value || 0) + delta;
        if (val < 0) val = 0;
        input.value = Math.round(val);
        recalcLiveView();
    }

    function stepLiveDiscount(delta) {
        const input = document.getElementById('liveDiscountVal');
        if (!input) return;
        let val = parseFloat(input.value || 0) + delta;
        if (val < 0) val = 0;
        input.value = Math.round(val);
        recalcLiveView();
    }

    function recalcLiveView() {
        let subtotal = 0;
        let totalTax = 0;
        let cgst = 0;
        let sgst = 0;
        let igst = 0;

        const rows = document.querySelectorAll('.view-item-row');
        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('.live-qty-val')?.value || 0);
            const price = parseFloat(row.querySelector('.live-price-val')?.value || 0);
            const gstRate = parseFloat(row.getAttribute('data-gst') || 18);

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

            const totalEl = row.querySelector('.live-row-total');
            if (totalEl) {
                totalEl.innerText = '₹' + rowTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        });

        const discount = parseFloat(document.getElementById('liveDiscountVal')?.value || 0);
        const grandTotal = Math.max(0, subtotal - discount + totalTax);
        const pending = Math.max(0, grandTotal - paidAmount);
        const clientTotalDue = pending + clientPreviousBalance;

        document.getElementById('liveSubtotal').innerText = '₹' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('liveCgst').innerText = '₹' + cgst.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('liveSgst').innerText = '₹' + sgst.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('liveIgst').innerText = '₹' + igst.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('liveGrandTotal').innerText = '₹' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('liveBalanceDue').innerText = '₹' + pending.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (document.getElementById('livePendingBalance')) {
            document.getElementById('livePendingBalance').innerText = '₹' + pending.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        if (document.getElementById('liveClientTotalBalance')) {
            document.getElementById('liveClientTotalBalance').innerText = '₹' + clientTotalDue.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        document.getElementById('staticDiscountVal').innerText = '₹' + discount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        const statusBadge = document.getElementById('liveStatusBadge');
        if (pending <= 0) {
            statusBadge.innerText = 'PAID';
            statusBadge.style.color = '#10B981';
        } else if (paidAmount > 0) {
            statusBadge.innerText = 'PARTIALLY_PAID';
            statusBadge.style.color = '#D97706';
        } else {
            statusBadge.innerText = 'UNPAID';
            statusBadge.style.color = '#EF4444';
        }
    }

    async function saveAdjustedInvoice() {
        const btnSave = document.getElementById('btnSaveAdjusted');
        btnSave.disabled = true;
        btnSave.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

        const rows = document.querySelectorAll('.view-item-row');
        const items = [];

        rows.forEach(row => {
            items.push({
                description: row.querySelector('.edit-desc-input')?.value || row.querySelector('.static-desc')?.innerText,
                hsn_sac_code: row.querySelector('.edit-hsn-input')?.value || row.querySelector('.static-hsn')?.innerText,
                quantity: parseFloat(row.querySelector('.live-qty-val')?.value || 1),
                unit_price: parseFloat(row.querySelector('.live-price-val')?.value || 0),
                gst_rate: parseFloat(row.getAttribute('data-gst') || 18)
            });
        });

        const discount = parseFloat(document.getElementById('liveDiscountVal')?.value || 0);

        try {
            const response = await fetch("{{ route('admin.invoices.update', $invoice) }}", {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: items,
                    discount_amount: discount
                })
            });

            const data = await response.json();
            if (response.ok && data.success) {
                alert("Invoice updated successfully with adjusted amounts!");
                window.location.reload();
            } else {
                alert(data.message || "Failed to update invoice.");
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save Adjusted Invoice';
            }
        } catch (err) {
            console.error(err);
            alert("Error saving adjusted invoice. Please try again.");
            btnSave.disabled = false;
            btnSave.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save Adjusted Invoice';
        }
    }
</script>
@endsection
