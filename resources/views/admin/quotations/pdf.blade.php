<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Proposal-{{ $quotation->quotation_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        * { box-sizing: border-box; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1E293B; margin: 0; padding: 0; font-size: 13px; line-height: 1.5; background: #F1F5F9; }
        .preview-toolbar { background: #1E293B; color: #fff; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); position: sticky; top: 0; z-index: 100; }
        .a4-container { width: 100%; max-width: 860px; margin: 28px auto 40px auto; background: #FFFFFF; padding: 44px 48px; border-radius: 8px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08); border: 1px solid #E2E8F0; box-sizing: border-box; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #4F46E5; padding-bottom: 15px; margin-bottom: 20px; }
        .company-title { font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 4px 0; }
        .proposal-badge { font-size: 16px; font-weight: 800; color: #4F46E5; text-transform: uppercase; text-align: right; }
        .card-box { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 12px; margin-bottom: 18px; }
        .section-heading { font-size: 12px; font-weight: 800; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; margin: 15px 0 8px 0; border-bottom: 1px solid #E2E8F0; padding-bottom: 4px; }
        .tech-pill { display: inline-block; background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; margin-right: 4px; margin-bottom: 4px; }
        .sow-item { border-left: 3px solid #4F46E5; background: #F8FAFC; padding: 8px 12px; margin-bottom: 8px; border-radius: 0 4px 4px 0; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0 20px 0; }
        th { background: #F1F5F9; border-bottom: 2px solid #CBD5E1; text-align: left; padding: 8px 10px; font-size: 11.5px; font-weight: 700; color: #334155; }
        td { padding: 9px 10px; border-bottom: 1px solid #E2E8F0; font-size: 12px; }
        .totals-table { width: 280px; margin-left: auto; margin-bottom: 20px; }
        .totals-table td { padding: 4px 8px; border: none; }
        .grand-total { border-top: 2px solid #0F172A !important; font-size: 14px; font-weight: 800; color: #059669; }
        .footer { border-top: 1px solid #E2E8F0; padding-top: 15px; margin-top: 25px; display: flex; justify-content: space-between; align-items: flex-end; }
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
</head>
<body>
    <div class="no-print preview-toolbar">
        <span style="font-size: 13px;">Document Preview: <strong>{{ $quotation->quotation_number }}</strong></span>
        <button onclick="window.print()" style="background: #4F46E5; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; cursor: pointer; font-weight: 700; font-size: 13px; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);">Print / Save as PDF</button>
    </div>

    <div class="a4-container">
    <!-- Header -->
    <div class="header">
        <div>
            <div style="font-size: 10px; font-weight: 800; color: #4F46E5; text-transform: uppercase; letter-spacing: 0.1em;">IT Software Services Proposal</div>
            <div class="company-title">{{ $quotation->business->name }}</div>
            <div style="font-size: 11px; color: #64748B;">{{ $quotation->business->address_line1 }}, {{ $quotation->business->city }}, {{ $quotation->business->state }} - {{ $quotation->business->pincode }}</div>
            <div style="font-size: 11px; color: #64748B;">Phone: {{ $quotation->business->phone }} | Email: {{ $quotation->business->email }}</div>
            @if($quotation->business->gstin)
                <div style="font-size: 11px; font-weight: 700; color: #0F172A; margin-top: 2px;">GSTIN: {{ $quotation->business->gstin }}</div>
            @endif
        </div>
        <div style="text-align: right;">
            <div class="proposal-badge">Quotation</div>
            <div style="font-family: monospace; font-size: 15px; font-weight: 800; color: #0F172A;">{{ $quotation->quotation_number }}</div>
            <div style="font-size: 11px; color: #64748B;">Date: {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('d M Y') }}</div>
            <div style="font-size: 11px; color: #64748B;">Valid Until: {{ \Carbon\Carbon::parse($quotation->valid_until)->format('d M Y') }}</div>
            @if($quotation->timeline_weeks)
            <div style="font-size: 11.5px; font-weight: 700; color: #059669; margin-top: 2px;">Timeline: {{ $quotation->timeline_weeks }} Weeks</div>
            @endif
        </div>
    </div>

    <!-- Prepared For -->
    <div class="card-box">
        <div style="font-size: 10px; text-transform: uppercase; font-weight: 800; color: #64748B; margin-bottom: 2px;">Prepared For:</div>
        <div style="font-size: 15px; font-weight: 800; color: #0F172A;">{{ $quotation->client->name ?? $quotation->lead->name ?? 'Valued Client' }}</div>
        @if($quotation->client?->company_name || $quotation->lead?->company_name)
            <div style="font-size: 12px; font-weight: 700; color: #334155;">{{ $quotation->client->company_name ?? $quotation->lead->company_name }}</div>
        @endif
        <div style="font-size: 11.5px; color: #64748B;">Phone: {{ $quotation->client->phone ?? $quotation->lead->phone ?? 'N/A' }} | Email: {{ $quotation->client->email ?? $quotation->lead->email ?? 'N/A' }}</div>
    </div>

    <!-- Proposed Tech Stack -->
    @if(!empty($quotation->tech_stack))
    <div>
        <div class="section-heading">Proposed Technology Architecture</div>
        <div style="margin-top: 6px;">
            @foreach($quotation->tech_stack as $tech)
                <span class="tech-pill">{{ $tech }}</span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Scope of Work (SOW) -->
    @if(!empty($quotation->scope_of_work))
    <div>
        <div class="section-heading">Scope of Work (SOW) &amp; Functional Modules</div>
        @foreach($quotation->scope_of_work as $sow)
        <div class="sow-item">
            <strong style="color: #0F172A; font-size: 12.5px;">{{ $sow['module_name'] ?? '' }}</strong>
            <div style="color: #475569; font-size: 11.5px; margin-top: 2px;">{{ $sow['features'] ?? '' }}</div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Line Items Table -->
    <div class="section-heading">Commercial Estimate (SAC Code: 998311)</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>Description</th>
                <th style="width: 70px;">SAC</th>
                <th style="width: 40px; text-align: center;">Qty</th>
                <th style="width: 90px; text-align: right;">Unit Rate</th>
                <th style="width: 90px; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $idx => $item)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td><strong>{{ $item->description }}</strong></td>
                <td>{{ $item->hsn_sac_code ?? '998311' }}</td>
                <td style="text-align: center;">{{ $item->quantity }}</td>
                <td style="text-align: right; font-family: monospace;">₹{{ number_format($item->unit_price, 2) }}</td>
                <td style="text-align: right; font-family: monospace; font-weight: 700;">₹{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals Table -->
    <table class="totals-table">
        <tr>
            <td style="color: #64748B;">Taxable Subtotal:</td>
            <td style="text-align: right; font-family: monospace;">₹{{ number_format($quotation->subtotal, 2) }}</td>
        </tr>
        @if($quotation->discount_amount > 0)
        <tr>
            <td style="color: #E11D48;">Discount:</td>
            <td style="text-align: right; font-family: monospace; color: #E11D48;">-₹{{ number_format($quotation->discount_amount, 2) }}</td>
        </tr>
        @endif
        @if($quotation->cgst_amount > 0)
        <tr>
            <td style="color: #64748B;">CGST (9%):</td>
            <td style="text-align: right; font-family: monospace;">₹{{ number_format($quotation->cgst_amount, 2) }}</td>
        </tr>
        <tr>
            <td style="color: #64748B;">SGST (9%):</td>
            <td style="text-align: right; font-family: monospace;">₹{{ number_format($quotation->sgst_amount, 2) }}</td>
        </tr>
        @endif
        @if($quotation->igst_amount > 0)
        <tr>
            <td style="color: #64748B;">IGST (18%):</td>
            <td style="text-align: right; font-family: monospace;">₹{{ number_format($quotation->igst_amount, 2) }}</td>
        </tr>
        @endif
        <tr class="grand-total">
            <td>Grand Total:</td>
            <td style="text-align: right; font-family: monospace;">₹{{ number_format($quotation->total_amount, 2) }}</td>
        </tr>
    </table>

    <!-- Terms and Milestones -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 15px; font-size: 11px; color: #475569;">
        @if($quotation->payment_terms)
        <div>
            <strong style="color: #0F172A; text-transform: uppercase;">Payment Milestones:</strong>
            <div style="white-space: pre-line; margin-top: 2px;">{{ $quotation->payment_terms }}</div>
        </div>
        @endif

        <div>
            <strong style="color: #0F172A; text-transform: uppercase;">Terms &amp; Conditions:</strong>
            <div style="white-space: pre-line; margin-top: 2px;">{{ $quotation->terms_conditions ?? 'Standard project terms apply.' }}</div>
        </div>
    </div>

    <!-- Signatures -->
    <div class="footer">
        <div style="font-size: 10px; color: #94A3B8;">
            Generated via Doxa Business OS<br>
            Authorized Quotation
        </div>
        <div style="text-align: center;">
            <div style="font-size: 10px; color: #94A3B8; margin-bottom: 35px;">For {{ $quotation->business->name }}</div>
            <div style="font-size: 11px; font-weight: 700; color: #0F172A; border-top: 1px dashed #94A3B8; padding-top: 4px;">Authorized Signatory &amp; Stamp</div>
        </div>
    </div>
    </div>
</body>
</html>
