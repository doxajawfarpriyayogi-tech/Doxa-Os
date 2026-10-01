@extends('layouts.admin')

@section('title', 'Payment Receipt ' . $payment->receipt_number)

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="page-top-action-bar">
        <div class="action-bar-left">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Payments
            </a>
        </div>
        <div class="action-bar-right">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fa-solid fa-print"></i> Print Receipt Voucher
            </button>
        </div>
    </div>

    <div style="background: #FFFFFF; color: #1A202C; border-radius: var(--radius-lg); padding: 48px; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #E2E8F0; padding-bottom: 20px; margin-bottom: 24px;">
            <div>
                <h1 style="color: #0F172A; font-size: 22px; margin-bottom: 4px;">{{ $payment->business->name }}</h1>
                <div style="font-size: 12.5px; color: #64748B;">{{ $payment->business->address_line1 }}, {{ $payment->business->city }}</div>
            </div>
            <div style="text-align: right;">
                <h2 style="color: #008F75; font-size: 18px; text-transform: uppercase;">PAYMENT RECEIPT</h2>
                <div style="font-family: monospace; font-size: 14px; font-weight: 700; color: #0F172A;">{{ $payment->receipt_number }}</div>
                <div style="font-size: 12px; color: #64748B;">Date: {{ $payment->payment_date }}</div>
            </div>
        </div>

        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 20px; margin-bottom: 28px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #64748B; font-size: 13px;">Received With Thanks From:</span>
                <strong style="color: #0F172A; font-size: 14px;">{{ $payment->invoice->client->name }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #64748B; font-size: 13px;">Against Invoice Number:</span>
                <span style="font-family: monospace; font-weight: 600; color: #0F172A;">{{ $payment->invoice->invoice_number }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #64748B; font-size: 13px;">Payment Mode / Reference:</span>
                <span style="color: #0F172A; font-size: 13px;">{{ $payment->payment_mode }} (Ref: {{ $payment->transaction_reference ?? 'Direct' }})</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-top: 1px solid #E2E8F0; padding-top: 12px;">
                <span style="color: #0F172A; font-weight: 700; font-size: 15px;">Amount Received:</span>
                <span style="font-family: monospace; font-weight: 800; font-size: 20px; color: #008F75;">₹{{ number_format($payment->amount, 2) }}</span>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #E2E8F0; padding-top: 24px;">
            <div style="font-size: 12px; color: #64748B;">
                <div>Cashier / Received By: <strong>{{ $payment->receiver->name }}</strong></div>
                <div style="margin-top: 4px; font-style: italic;">* This is a computer generated digital receipt.</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 11px; color: #94A3B8; margin-bottom: 30px;">For {{ $payment->business->name }}</div>
                <div style="font-weight: 700; font-size: 12px; color: #0F172A; border-top: 1px dashed #CBD5E1; padding-top: 4px;">Authorized Seal & Signatory</div>
            </div>
        </div>
    </div>
</div>
@endsection
