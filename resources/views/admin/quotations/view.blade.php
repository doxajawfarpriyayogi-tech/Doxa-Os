@extends('layouts.admin')

@section('title', 'Quotation / Proposal #' . $quotation->quotation_number)

@section('content')
<div class="animate-fade-in" style="max-width: 960px; margin: 0 auto;">
    <!-- Top Action Bar -->
    <div class="page-top-action-bar">
        <div class="action-bar-left">
            <a href="{{ route('admin.quotations.index') }}" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Quotations
            </a>
        </div>
        <div class="action-bar-right">
            <a href="{{ route('admin.quotations.pdf', $quotation) }}" target="_blank" class="btn btn-dark">
                <i class="fa-solid fa-file-pdf"></i> View Clean PDF
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fa-solid fa-print"></i> Print Proposal
            </button>
            @if($quotation->status !== 'CONVERTED_TO_INVOICE')
            <form method="POST" action="{{ route('admin.quotations.convert', $quotation) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-bolt"></i> Convert to Invoice
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Printable Quotation Document Shell -->
    <div style="background: #FFFFFF; color: #1A202C; border-radius: var(--radius-lg); padding: 48px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); max-width: 960px; margin: 0 auto;">
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #E2E8F0; padding-bottom: 24px; margin-bottom: 24px;">
            <div>
                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #6366F1; letter-spacing: 0.1em; margin-bottom: 4px;">Software Project Proposal &amp; Quotation</div>
                <h1 style="color: #0F172A; font-size: 24px; margin: 0 0 6px 0; font-weight: 800;">{{ $quotation->business->name }}</h1>
                <div style="font-size: 12.5px; color: #64748B;">{{ $quotation->business->address_line1 }}, {{ $quotation->business->city }}, {{ $quotation->business->state }} - {{ $quotation->business->pincode }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Phone: {{ $quotation->business->phone }} | Email: {{ $quotation->business->email }}</div>
                @if($quotation->business->gstin)
                    <div style="font-size: 12px; font-weight: 700; color: #0F172A; margin-top: 4px;">GSTIN: {{ $quotation->business->gstin }}</div>
                @endif
            </div>

            <div style="text-align: right;">
                <div style="background: #EEF2FF; border: 1px solid #C7D2FE; color: #4338CA; font-weight: 800; font-size: 12px; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 8px;">
                    {{ $quotation->status }}
                </div>
                <div style="font-family: monospace; font-size: 16px; font-weight: 800; color: #0F172A;">{{ $quotation->quotation_number }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Date: {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('M d, Y') }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Valid Until: {{ \Carbon\Carbon::parse($quotation->valid_until)->format('M d, Y') }}</div>
                @if($quotation->timeline_weeks)
                <div style="font-size: 12.5px; font-weight: 700; color: #10B981; margin-top: 4px;">
                    <i class="fa-solid fa-clock"></i> Timeline: {{ $quotation->timeline_weeks }} Weeks
                </div>
                @endif
            </div>
        </div>

        <!-- Bill To -->
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; margin-bottom: 28px;">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #94A3B8; margin-bottom: 4px;">Prepared For:</div>
            <h3 style="color: #0F172A; font-size: 17px; margin: 0 0 4px 0; font-weight: 700;">{{ $quotation->client->name ?? $quotation->lead->name ?? 'Valued Customer' }}</h3>
            @if($quotation->client?->company_name || $quotation->lead?->company_name)
                <div style="font-size: 13px; font-weight: 600; color: #334155;">{{ $quotation->client->company_name ?? $quotation->lead->company_name }}</div>
            @endif
            <div style="font-size: 12.5px; color: #64748B;">Phone: {{ $quotation->client->phone ?? $quotation->lead->phone ?? 'N/A' }} | Email: {{ $quotation->client->email ?? $quotation->lead->email ?? 'N/A' }}</div>
        </div>

        <!-- Tech Stack Display -->
        @if(!empty($quotation->tech_stack))
        <div style="margin-bottom: 28px;">
            <h4 style="font-size: 13px; font-weight: 800; text-transform: uppercase; color: #475569; margin: 0 0 10px 0; letter-spacing: 0.05em;">
                <i class="fa-solid fa-layer-group text-indigo-600 mr-1"></i> Proposed Technology Stack
            </h4>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                @foreach($quotation->tech_stack as $tech)
                <span style="background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 6px;">
                    {{ $tech }}
                </span>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Scope of Work (SOW) -->
        @if(!empty($quotation->scope_of_work))
        <div style="margin-bottom: 28px;">
            <h4 style="font-size: 13px; font-weight: 800; text-transform: uppercase; color: #475569; margin: 0 0 10px 0; letter-spacing: 0.05em;">
                <i class="fa-solid fa-list-check text-green-600 mr-1"></i> Scope of Work (SOW) &amp; Deliverables
            </h4>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($quotation->scope_of_work as $sow)
                <div style="border-left: 3px solid #6366F1; background: #F8FAFC; padding: 10px 14px; border-radius: 0 6px 6px 0;">
                    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px;">{{ $sow['module_name'] ?? '' }}</div>
                    <div style="color: #475569; font-size: 12.5px; margin-top: 2px; line-height: 1.4;">{{ $sow['features'] ?? '' }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Items Table -->
        <h4 style="font-size: 13px; font-weight: 800; text-transform: uppercase; color: #475569; margin: 0 0 10px 0; letter-spacing: 0.05em;">
            <i class="fa-solid fa-calculator text-blue-600 mr-1"></i> Commercial Quotation &amp; Pricing
        </h4>
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 2px solid #E2E8F0; text-align: left;">
                    <th style="padding: 10px; font-size: 12px; color: #475569;">#</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569;">Service Description</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569;">SAC Code</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569; text-align: center;">Qty</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569; text-align: right;">Unit Rate (₹)</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569; text-align: right;">Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->items as $idx => $item)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 10px; font-size: 13px;">{{ $idx + 1 }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; font-weight: 600;">{{ $item->description }}</td>
                    <td style="padding: 12px 10px; font-size: 12px; color: #64748B;">{{ $item->hsn_sac_code ?? '998311' }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: center;">{{ $item->quantity }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: right; font-family: monospace;">₹{{ number_format($item->unit_price, 2) }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: right; font-family: monospace; font-weight: 700; color: #0F172A;">₹{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Breakdown -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 32px;">
            <div style="width: 300px;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">Taxable Subtotal:</span>
                    <span style="font-family: monospace; font-weight: 600;">₹{{ number_format($quotation->subtotal, 2) }}</span>
                </div>
                @if($quotation->discount_amount > 0)
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px; color: #E11D48;">
                    <span>Discount:</span>
                    <span style="font-family: monospace;">-₹{{ number_format($quotation->discount_amount, 2) }}</span>
                </div>
                @endif
                @if($quotation->cgst_amount > 0)
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">CGST (9%):</span>
                    <span style="font-family: monospace;">₹{{ number_format($quotation->cgst_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">SGST (9%):</span>
                    <span style="font-family: monospace;">₹{{ number_format($quotation->sgst_amount, 2) }}</span>
                </div>
                @endif
                @if($quotation->igst_amount > 0)
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">IGST (18%):</span>
                    <span style="font-family: monospace;">₹{{ number_format($quotation->igst_amount, 2) }}</span>
                </div>
                @endif
                <div style="display: flex; justify-content: space-between; font-size: 17px; font-weight: 800; border-top: 2px solid #0F172A; padding-top: 8px; margin-top: 8px;">
                    <span>Grand Total:</span>
                    <span style="font-family: monospace; color: #10B981;">₹{{ number_format($quotation->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Terms & Footer -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; border-top: 1px solid #E2E8F0; padding-top: 20px; margin-bottom: 24px;">
            @if($quotation->payment_terms)
            <div style="font-size: 12px; color: #475569;">
                <div style="font-weight: 700; color: #0F172A; margin-bottom: 4px; text-transform: uppercase;">Payment Milestones:</div>
                <div style="white-space: pre-line; line-height: 1.5;">{{ $quotation->payment_terms }}</div>
            </div>
            @endif

            <div style="font-size: 12px; color: #475569;">
                <div style="font-weight: 700; color: #0F172A; margin-bottom: 4px; text-transform: uppercase;">Terms &amp; Conditions:</div>
                <div style="white-space: pre-line; line-height: 1.5;">{{ $quotation->terms_conditions ?? 'Payment terms as per agreed milestones.' }}</div>
            </div>
        </div>

        <!-- Signatures -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; padding-top: 20px;">
            <div style="font-size: 11px; color: #94A3B8;">
                Prepared by: <strong>{{ $quotation->creator->name ?? 'Doxa Systems' }}</strong><br>
                Generated via Doxa Business OS
            </div>

            <div style="text-align: center;">
                <div style="font-size: 11px; color: #94A3B8; margin-bottom: 40px;">For {{ $quotation->business->name }}</div>
                <div style="font-weight: 700; font-size: 13px; color: #0F172A; border-top: 1px dashed #CBD5E1; padding-top: 6px;">Authorized Signatory &amp; Seal</div>
            </div>
        </div>
    </div>
</div>
@endsection
