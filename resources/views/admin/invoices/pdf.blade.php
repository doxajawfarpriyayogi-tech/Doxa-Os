<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tax-Invoice-{{ $invoice->invoice_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #0F172A; margin: 0; padding: 0; font-size: 12px; line-height: 1.4; background: #F1F5F9; }
        .preview-toolbar { background: #0F172A; color: #fff; padding: 10px 24px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.15); flex-wrap: wrap; gap: 8px; }
        .a4-container { width: 100%; max-width: 860px; margin: 28px auto 40px auto; background: #FFFFFF; padding: 44px 48px; border-radius: 8px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08); border: 1px solid #E2E8F0; box-sizing: border-box; }
        .tax-invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #0F172A; padding-bottom: 12px; margin-bottom: 16px; }
        .company-name { font-size: 20px; font-weight: 900; color: #0F172A; margin: 0 0 2px 0; }
        .invoice-title-block { text-align: right; }
        .invoice-title { font-size: 18px; font-weight: 900; color: #0F172A; text-transform: uppercase; }
        .invoice-number { font-family: monospace; font-size: 14px; font-weight: 800; color: #4338CA; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .info-box { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px; font-size: 11.5px; }
        .info-title { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #64748B; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #F1F5F9; border: 1px solid #CBD5E1; padding: 6px 8px; font-size: 11px; font-weight: 800; color: #334155; text-align: left; }
        td { border: 1px solid #E2E8F0; padding: 7px 8px; font-size: 11.5px; }
        .totals-section { display: flex; justify-content: space-between; margin-bottom: 16px; }
        .bank-details { width: 55%; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px; font-size: 11px; }
        .totals-box { width: 40%; }
        .totals-table td { padding: 4px 6px; border: none; font-size: 11.5px; }
        .grand-total { font-weight: 900; font-size: 13.5px; color: #059669; border-top: 2px solid #0F172A !important; }
        .amount-words { background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 4px; padding: 6px 10px; font-weight: 700; color: #3730A3; font-size: 11px; margin-bottom: 16px; }
        .footer { border-top: 1px solid #E2E8F0; padding-top: 12px; margin-top: 16px; display: flex; justify-content: space-between; align-items: flex-end; font-size: 10.5px; color: #64748B; }
        @media print { 
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; margin: 0 !important; padding: 0 !important; }
            .a4-container {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
        }
    </style>

    @php
        $selectedTmpl = request('template', 'modern');
    @endphp
    @if($selectedTmpl === 'corporate')
        <style>
            .tax-invoice-header { border-bottom: 3px solid #1E3A8A; }
            .company-name { color: #1E3A8A; }
            .invoice-title { color: #1E3A8A; }
            .invoice-number { color: #1E3A8A; }
            th { background: #1E3A8A; color: #FFFFFF; border-color: #1E3A8A; }
            .grand-total { color: #1E3A8A; border-top: 2px solid #1E3A8A !important; }
        </style>
    @elseif($selectedTmpl === 'emerald')
        <style>
            .tax-invoice-header { border-bottom: 3px solid #059669; }
            .company-name { color: #064E3B; }
            .invoice-title { color: #059669; }
            .invoice-number { color: #059669; }
            th { background: #ECFDF5; color: #065F46; border-color: #A7F3D0; }
            .grand-total { color: #059669; border-top: 2px solid #059669 !important; }
        </style>
    @elseif($selectedTmpl === 'minimal')
        <style>
            .tax-invoice-header { border-bottom: 1px solid #0F172A; }
            th { background: #FFFFFF; color: #0F172A; border-bottom: 1px solid #0F172A; border-left: none; border-right: none; }
            td { border-left: none; border-right: none; }
            .grand-total { color: #0F172A; border-top: 1px solid #0F172A !important; }
        </style>
    @endif
</head>
<body>
    <div class="no-print preview-toolbar">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <span>GST Tax Invoice: <strong>{{ $invoice->invoice_number }}</strong></span>
            <div style="display: inline-flex; gap: 6px; align-items: center; background: rgba(255,255,255,0.08); padding: 3px 8px; border-radius: 4px;">
                <span style="font-size: 11px; color: #94A3B8;">Model:</span>
                <a href="?template=modern" style="color: {{ $selectedTmpl == 'modern' ? '#818CF8' : '#CBD5E1' }}; font-size: 11px; text-decoration: none; font-weight: 700;">Modern</a> |
                <a href="?template=corporate" style="color: {{ $selectedTmpl == 'corporate' ? '#818CF8' : '#CBD5E1' }}; font-size: 11px; text-decoration: none; font-weight: 700;">Corporate</a> |
                <a href="?template=emerald" style="color: {{ $selectedTmpl == 'emerald' ? '#818CF8' : '#CBD5E1' }}; font-size: 11px; text-decoration: none; font-weight: 700;">Emerald</a> |
                <a href="?template=minimal" style="color: {{ $selectedTmpl == 'minimal' ? '#818CF8' : '#CBD5E1' }}; font-size: 11px; text-decoration: none; font-weight: 700;">Minimal</a>
            </div>
        </div>
        <button onclick="window.print()" style="background: #4F46E5; color: #fff; border: none; padding: 7px 16px; border-radius: 6px; cursor: pointer; font-weight: 700; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);">Print / Save PDF</button>
    </div>

    <div class="a4-container">
    <!-- Header -->
    <div class="tax-invoice-header">
        <div>
            <div class="company-name">{{ $invoice->business->name }}</div>
            <div style="color: #475569; font-size: 11px;">
                {{ $invoice->business->address_line1 }}, {{ $invoice->business->city }}, {{ $invoice->business->state }} - {{ $invoice->business->pincode }}<br>
                Phone: {{ $invoice->business->phone }} | Email: {{ $invoice->business->email }}
            </div>
            @if($invoice->business->gstin)
                <div style="font-weight: 800; margin-top: 2px; color: #0F172A;">GSTIN: {{ $invoice->business->gstin }} | State Code: {{ $invoice->business->state_code ?? '33' }}</div>
            @endif
        </div>
        <div class="invoice-title-block">
            <div class="invoice-title">TAX INVOICE</div>
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            <div style="font-size: 11px; color: #475569; margin-top: 2px;">
                Invoice Date: <strong>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</strong><br>
                Due Date: <strong>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</strong>
            </div>
        </div>
    </div>

    <!-- Bill To / Ship To -->
    <div class="info-grid">
        <div class="info-box">
            <div class="info-title">Billed To (Client):</div>
            <strong style="font-size: 13px; color: #0F172A;">{{ $invoice->client->name }}</strong>
            @if($invoice->client->company_name)
                <div>{{ $invoice->client->company_name }}</div>
            @endif
            <div style="color: #475569;">
                {{ $invoice->client->billing_address ?? 'Office Address' }}<br>
                Phone: {{ $invoice->client->phone }} | Email: {{ $invoice->client->email ?? 'N/A' }}
            </div>
            @if($invoice->client->gstin)
                <div style="font-weight: 700; color: #0F172A; margin-top: 2px;">GSTIN: {{ $invoice->client->gstin }} | State: {{ $invoice->client->state_code ?? '33' }}</div>
            @else
                <div style="color: #64748B; margin-top: 2px;">Consumer / Unregistered Person</div>
            @endif
        </div>

        <div class="info-box">
            <div class="info-title">Invoice Details:</div>
            <div>Place of Supply: <strong>{{ $invoice->client->state ?? $invoice->business->state ?? 'Tamil Nadu' }} ({{ $invoice->client->state_code ?? '33' }})</strong></div>
            <div>Reverse Charge Applicable: <strong>NO</strong></div>
            @if($invoice->quotation)
                <div>Quotation Reference: <strong>{{ $invoice->quotation->quotation_number }}</strong></div>
            @endif
            <div>Payment Status: <strong style="color: {{ $invoice->status === 'PAID' ? '#059669' : ($invoice->status === 'PARTIALLY_PAID' ? '#D97706' : '#DC2626') }};">{{ $invoice->status }}</strong></div>
        </div>
    </div>

    <!-- Line Items Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 25px;">#</th>
                <th>Item / Software Service Description</th>
                <th style="width: 60px;">SAC Code</th>
                <th style="width: 35px; text-align: center;">Qty</th>
                <th style="width: 80px; text-align: right;">Rate (₹)</th>
                <th style="width: 80px; text-align: right;">Taxable (₹)</th>
                <th style="width: 45px; text-align: center;">GST</th>
                <th style="width: 80px; text-align: right;">Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td><strong>{{ $item->description }}</strong></td>
                <td>{{ $item->hsn_sac_code ?? '998311' }}</td>
                <td style="text-align: center;">{{ $item->quantity }}</td>
                <td style="text-align: right; font-family: monospace;">₹{{ number_format($item->unit_price, 2) }}</td>
                <td style="text-align: right; font-family: monospace;">₹{{ number_format($item->taxable_value, 2) }}</td>
                <td style="text-align: center;">{{ $item->gst_rate }}%</td>
                <td style="text-align: right; font-family: monospace; font-weight: 700;">₹{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Amount in Words -->
    @php
        if (class_exists(\NumberFormatter::class)) {
            $formatter = new \NumberFormatter("en_IN", \NumberFormatter::SPELLOUT);
            $amountInWords = ucwords($formatter->format($invoice->total_amount)) . " Rupees Only";
        } else {
            $amountInWords = number_format($invoice->total_amount, 2) . " Rupees Only";
        }
    @endphp
    <div class="amount-words">
        Total in Words: <em>INR {{ $amountInWords }}</em>
    </div>

    <!-- Totals and Bank Section -->
    <div class="totals-section">
        <div class="bank-details">
            <div style="font-weight: 800; text-transform: uppercase; color: #0F172A; margin-bottom: 4px;">Bank Settlement Details:</div>
            <div>Bank Name: <strong>{{ $invoice->business->bank_name ?? 'HDFC Bank' }}</strong></div>
            <div>Account Holder: <strong>{{ $invoice->business->bank_account_name ?? $invoice->business->name }}</strong></div>
            <div>Account Number: <strong style="font-family: monospace;">{{ $invoice->business->bank_account_number ?? '50200012345678' }}</strong></div>
            <div>IFSC Code: <strong style="font-family: monospace;">{{ $invoice->business->bank_ifsc ?? 'HDFC0001234' }}</strong> | Branch: {{ $invoice->business->bank_branch ?? 'Chennai' }}</div>
            @if($invoice->business->upi_id)
                <div style="margin-top: 2px;">UPI ID: <strong style="color: #4338CA;">{{ $invoice->business->upi_id }}</strong></div>
            @endif
        </div>

        <div class="totals-box">
            <table class="totals-table" style="margin: 0; width: 100%;">
                <tr>
                    <td style="color: #64748B;">Taxable Value:</td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($invoice->taxable_amount, 2) }}</td>
                </tr>
                @if($invoice->discount_amount > 0)
                <tr>
                    <td style="color: #DC2626;">Discount:</td>
                    <td style="text-align: right; font-family: monospace; color: #DC2626;">-₹{{ number_format($invoice->discount_amount, 2) }}</td>
                </tr>
                @endif
                @if($invoice->cgst_amount > 0)
                <tr>
                    <td style="color: #64748B;">CGST (9%):</td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($invoice->cgst_amount, 2) }}</td>
                </tr>
                <tr>
                    <td style="color: #64748B;">SGST (9%):</td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($invoice->sgst_amount, 2) }}</td>
                </tr>
                @endif
                @if($invoice->igst_amount > 0)
                <tr>
                    <td style="color: #64748B;">IGST (18%):</td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($invoice->igst_amount, 2) }}</td>
                </tr>
                @endif
                <tr class="grand-total">
                    <td>Total Invoice Value:</td>
                    <td style="text-align: right; font-family: monospace;">₹{{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
                @if($invoice->paid_amount > 0)
                <tr>
                    <td style="color: #059669; font-weight: 700;">Paid Amount:</td>
                    <td style="text-align: right; font-family: monospace; color: #059669; font-weight: 700;">-₹{{ number_format($invoice->paid_amount, 2) }}</td>
                </tr>
                @endif
                <tr style="border-top: 1px dashed #CBD5E1;">
                    <td style="color: #DC2626; font-weight: 800;">This Invoice Balance Due:</td>
                    <td style="text-align: right; font-family: monospace; color: #DC2626; font-weight: 800;">₹{{ number_format($invoice->pending_balance, 2) }}</td>
                </tr>
                @if(($clientPreviousBalance ?? 0) > 0)
                <tr>
                    <td style="color: #B45309; font-weight: 600; font-size: 11px;">Client Previous Outstanding:</td>
                    <td style="text-align: right; font-family: monospace; color: #B45309; font-size: 11px;">₹{{ number_format($clientPreviousBalance, 2) }}</td>
                </tr>
                <tr style="border-top: 2px solid #0F172A; background: #F8FAFC;">
                    <td style="color: #0F172A; font-weight: 800; font-size: 12px; padding: 4px 6px;">Total Client Balance Payable:</td>
                    <td style="text-align: right; font-family: monospace; color: #0F172A; font-weight: 800; font-size: 12px; padding: 4px 6px;">₹{{ number_format($clientTotalBalance ?? ($invoice->pending_balance + $clientPreviousBalance), 2) }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- Footer & Signature -->
    <div class="footer">
        <div>
            Terms: {{ $invoice->terms_conditions ?? 'Payment is due within 7 days. Electronic invoice generated by DoxaOS.' }}
        </div>
        <div style="text-align: center;">
            <div style="margin-bottom: 30px;">For <strong>{{ $invoice->business->name }}</strong></div>
            <div style="font-weight: 800; border-top: 1px dashed #94A3B8; padding-top: 2px;">Authorized Signatory</div>
        </div>
    </div>
    </div>
</body>
</html>
