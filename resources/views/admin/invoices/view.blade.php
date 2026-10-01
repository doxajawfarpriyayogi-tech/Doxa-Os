@extends('layouts.admin')

@section('title', 'Tax Invoice ' . $invoice->invoice_number)

@section('content')
<div class="animate-fade-in" style="max-width: 960px; margin: 0 auto;">
    <!-- Top Action Bar -->
    <div class="page-top-action-bar">
        <div class="action-bar-left">
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Invoices
            </a>
        </div>
        <div class="action-bar-right">
            <a href="{{ route('admin.invoices.pdf', $invoice) }}" target="_blank" class="btn btn-dark">
                <i class="fa-solid fa-file-pdf"></i> Clean PDF View
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fa-solid fa-print"></i> Print Invoice
            </button>
            <form method="POST" action="{{ route('admin.invoices.dispatch', $invoice) }}" style="display: inline;">
                @csrf
                <input type="hidden" name="channel" value="WHATSAPP">
                <button type="submit" class="btn btn-whatsapp">
                    <i class="fa-brands fa-whatsapp"></i> Dispatch WhatsApp
                </button>
            </form>
        </div>
    </div>

    <!-- Printable Invoice Sheet -->
    <div style="background: #FFFFFF; color: #1A202C; border-radius: var(--radius-lg); padding: 48px; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
        <!-- Invoice Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #E2E8F0; padding-bottom: 24px; margin-bottom: 24px;">
            <div>
                <h1 style="color: #0F172A; font-size: 24px; margin-bottom: 4px; font-weight: 800;">{{ $invoice->business->name }}</h1>
                <div style="font-size: 12.5px; color: #64748B;">{{ $invoice->business->address_line1 }}, {{ $invoice->business->city }}, {{ $invoice->business->state }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Phone: {{ $invoice->business->phone }} | Email: {{ $invoice->business->email }}</div>
                @if($invoice->business->gstin)
                    <div style="font-size: 12px; font-weight: 700; color: #0F172A; margin-top: 4px;">GSTIN: {{ $invoice->business->gstin }}</div>
                @endif
            </div>

            <div style="text-align: right;">
                <h2 style="color: #4F46E5; font-size: 22px; text-transform: uppercase; font-weight: 900; margin: 0 0 4px 0;">TAX INVOICE</h2>
                <div style="font-family: monospace; font-size: 15px; font-weight: 800; color: #0F172A;">{{ $invoice->invoice_number }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</div>
                <div style="font-size: 12.5px; color: #64748B;">Due Date: {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</div>
            </div>
        </div>

        <!-- Bill To -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 28px;">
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

            <div style="text-align: right; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 18px; border-radius: 8px;">
                <div style="font-size: 11px; text-transform: uppercase; color: #64748B;">Payment Status:</div>
                <div style="font-size: 16px; font-weight: 800; color: {{ $invoice->status === 'PAID' ? '#10B981' : ($invoice->status === 'PARTIALLY_PAID' ? '#D97706' : '#EF4444') }};">
                    {{ $invoice->status }}
                </div>
                <div style="font-size: 12px; font-family: monospace; color: #64748B; margin-top: 2px;">Pending: ₹{{ number_format($invoice->pending_balance, 2) }}</div>
            </div>
        </div>

        <!-- Itemized Table -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 2px solid #E2E8F0; text-align: left;">
                    <th style="padding: 10px; font-size: 12px; color: #475569;">#</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569;">Item Description</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569;">HSN/SAC</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569; text-align: center;">Qty</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569; text-align: right;">Rate</th>
                    <th style="padding: 10px; font-size: 12px; color: #475569; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $idx => $item)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 10px; font-size: 13px;">{{ $idx + 1 }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; font-weight: 600;">{{ $item->description }}</td>
                    <td style="padding: 12px 10px; font-size: 12px; color: #64748B;">{{ $item->hsn_sac_code ?? '998311' }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: center;">{{ $item->quantity }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: right; font-family: monospace;">₹{{ number_format($item->unit_price, 2) }}</td>
                    <td style="padding: 12px 10px; font-size: 13px; text-align: right; font-family: monospace; font-weight: 700;">₹{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Breakdown -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 32px;">
            <div style="width: 300px;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">Taxable Subtotal:</span>
                    <span style="font-family: monospace; font-weight: 600;">₹{{ number_format($invoice->taxable_amount, 2) }}</span>
                </div>
                @if($invoice->cgst_amount > 0)
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">CGST (9%):</span>
                    <span style="font-family: monospace;">₹{{ number_format($invoice->cgst_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span style="color: #64748B;">SGST (9%):</span>
                    <span style="font-family: monospace;">₹{{ number_format($invoice->sgst_amount, 2) }}</span>
                </div>
                @endif
                <div style="display: flex; justify-content: space-between; font-size: 17px; font-weight: 800; border-top: 2px solid #0F172A; padding-top: 8px; margin-top: 8px;">
                    <span>Total Amount:</span>
                    <span style="font-family: monospace; color: #10B981;">₹{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 600; color: #16A34A; margin-top: 4px;">
                    <span>Paid Amount:</span>
                    <span style="font-family: monospace;">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 700; color: #DC2626; margin-top: 4px;">
                    <span>Balance Due:</span>
                    <span style="font-family: monospace;">₹{{ number_format($invoice->pending_balance, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Banking Information & Seal -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #E2E8F0; padding-top: 24px;">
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
