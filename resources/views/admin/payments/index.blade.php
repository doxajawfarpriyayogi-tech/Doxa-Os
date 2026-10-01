@extends('layouts.admin')

@section('title', 'Partial Payments & Receipts')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #ECFDF5; color: #10B981; border-color: #D1FAE5;">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Partial Payment Ledger &amp; Vouchers</h1>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: flex-start;">
    <!-- Record Payment Form -->
    <div class="form-glass-card">
        <div class="form-card-header">
            <div class="form-card-icon" style="background: #ECFDF5; color: #10B981;">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <h3 class="form-card-title">Collect Payment</h3>
        </div>
        <div class="form-card-body">
            <form method="POST" action="{{ route('admin.payments.store') }}" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf

                <div class="form-group-custom">
                    <label class="form-label-custom">Select Pending Invoice <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select name="invoice_id" class="form-select-custom no-icon" required>
                            <option value="">-- Choose Invoice --</option>
                            @foreach($unpaidInvoices as $inv)
                                <option value="{{ $inv->id }}">
                                    {{ $inv->invoice_number }} — {{ $inv->client->name }} (Pending: ₹{{ number_format($inv->pending_balance, 2) }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Payment Amount (₹) <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                        <input type="number" step="0.01" name="amount" class="form-control-custom font-mono" placeholder="e.g. 25000" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Payment Mode <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select name="payment_mode" class="form-select-custom no-icon" required>
                            <option value="UPI">UPI / QR Code / GPay</option>
                            <option value="NEFT_IMPS">NEFT / IMPS Bank Transfer</option>
                            <option value="CHEQUE">Cheque</option>
                            <option value="CASH">Cash</option>
                            <option value="ONLINE_GATEWAY">Online Payment Gateway</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Transaction Reference #</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-hashtag input-icon-left"></i>
                        <input type="text" name="transaction_reference" class="form-control-custom" placeholder="UPI Ref / Bank UTR / Cheque No">
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Notes / Remarks</label>
                    <textarea name="notes" class="form-textarea-custom" rows="2" placeholder="Milestone 1 Advance..." style="min-height: 70px;"></textarea>
                </div>

                <button type="submit" class="btn-form-submit" style="width: 100%; justify-content: center;">
                    <i class="fa-solid fa-receipt"></i> Save &amp; Generate Receipt
                </button>
            </form>
        </div>
    </div>

    <!-- Payments Ledger -->
    <div class="doxa-table-container">
        <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-list-check" style="color: #6366F1;"></i> Payment Transaction Ledger
            </h3>

            <!-- Manage Columns Dropdown -->
            <div class="manage-cols-dropdown-wrap" data-table-id="payments-table">
                <button type="button" class="btn-manage-cols">
                    <i class="fa-solid fa-sliders"></i> Columns <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94A3B8;"></i>
                </button>
                <div class="manage-cols-popover">
                    <div class="manage-cols-header">
                        <span class="manage-cols-title">Manage Columns</span>
                        <button type="button" class="btn-reset-cols">Reset</button>
                    </div>
                    <div class="manage-cols-list">
                        <label class="col-checkbox-label">
                            <input type="checkbox" data-col="receipt_num" checked>
                            <span>Receipt # &amp; Date</span>
                        </label>
                        <label class="col-checkbox-label">
                            <input type="checkbox" data-col="client" checked>
                            <span>Client &amp; Invoice</span>
                        </label>
                        <label class="col-checkbox-label">
                            <input type="checkbox" data-col="amount" checked>
                            <span>Amount (₹)</span>
                        </label>
                        <label class="col-checkbox-label">
                            <input type="checkbox" data-col="mode" checked>
                            <span>Mode</span>
                        </label>
                        <label class="col-checkbox-label">
                            <input type="checkbox" data-col="receiver" checked>
                            <span>Received By</span>
                        </label>
                        <label class="col-checkbox-label">
                            <input type="checkbox" data-col="actions" checked>
                            <span>Actions</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive-wrapper">
            <table class="doxa-table" id="payments-table">
                <thead>
                    <tr>
                        <th data-col="receipt_num">Receipt # &amp; Date</th>
                        <th data-col="client">Client &amp; Invoice</th>
                        <th data-col="amount">Amount (₹)</th>
                        <th data-col="mode">Mode</th>
                        <th data-col="receiver">Received By</th>
                        <th data-col="actions">Voucher</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                    <tr>
                        <td data-col="receipt_num">
                            <div style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0F172A;">{{ $p->receipt_number }}</div>
                            <div style="font-size: 11px; color: #64748B;">{{ $p->payment_date }}</div>
                        </td>
                        <td data-col="client">
                            <div class="table-user-name">{{ $p->invoice->client->name ?? 'Client' }}</div>
                            <div style="font-size: 11.5px; color: #64748B;">Inv: {{ $p->invoice->invoice_number }}</div>
                        </td>
                        <td data-col="amount" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #10B981;">
                            ₹{{ number_format($p->amount, 2) }}
                        </td>
                        <td data-col="mode">
                            <span class="stage-pill-custom">{{ $p->payment_mode }}</span>
                        </td>
                        <td data-col="receiver" style="color: #475569; font-weight: 500;">
                            {{ $p->receiver->name }}
                        </td>
                        <td data-col="actions">
                            <a href="{{ route('admin.payments.receipt', $p) }}" class="btn-table-action" title="View Receipt">
                                <i class="fa-solid fa-file-invoice"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="table-empty-row">
                            <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                            No payments recorded yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($payments, 'links'))
    <div class="doxa-table-pagination-outside">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection
