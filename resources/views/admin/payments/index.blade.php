@extends('layouts.admin')

@section('title', 'Partial Payments & Receipts')

@section('content')
<style>
@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.payment-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    z-index: 9999;
    backdrop-filter: blur(4px);
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.payment-modal-dialog {
    background: #FFFFFF;
    border-radius: 18px;
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalFadeIn 0.22s ease-out;
}
.payment-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
}
.payment-modal-body {
    padding: 24px;
    overflow-y: auto;
}
.payment-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    background: #F8FAFC;
}

.doxa-table-container {
    overflow: hidden !important;
}
.table-responsive-wrapper {
    overflow-x: hidden !important;
    overflow-y: hidden !important;
    width: 100% !important;
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.table-responsive-wrapper::-webkit-scrollbar {
    display: none !important;
    height: 0 !important;
    width: 0 !important;
}
#payments-table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}
#payments-table th {
    padding: 12px 16px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    letter-spacing: 0.03em !important;
    white-space: nowrap !important;
}
#payments-table td {
    padding: 14px 16px !important;
}
</style>

<!-- Page Header -->
<div class="form-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #ECFDF5; color: #10B981; border-color: #D1FAE5;">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Partial Payment Ledger &amp; Vouchers</h1>
            <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                Track customer payment receipts, partial advances, pending invoice balances and generated vouchers.
            </p>
        </div>
    </div>
    <button type="button" onclick="openCollectPaymentModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
        <i class="fa-solid fa-plus"></i> Collect Payment
    </button>
</div>

<!-- Primary Hero: Full-Width Payments Table Only -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 12px;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-list-check" style="color: #6366F1;"></i>
            <span>Payment Transaction Ledger</span>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $payments->total() ?? count($payments) }} Entries
            </span>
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
                    <th data-col="receipt_num" style="width: 22%;">RECEIPT # &amp; DATE</th>
                    <th data-col="client" style="width: 26%;">CLIENT &amp; INVOICE</th>
                    <th data-col="amount" style="width: 18%;">AMOUNT (₹)</th>
                    <th data-col="mode" style="width: 14%;">MODE</th>
                    <th data-col="receiver" style="width: 12%;">RECEIVED BY</th>
                    <th data-col="actions" style="width: 8%; text-align: right;">VOUCHER</th>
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
                        <div class="table-user-name" style="font-weight: 700; color: #0F172A;">{{ $p->invoice->client->name ?? 'Client' }}</div>
                        <div style="font-size: 11.5px; color: #64748B;">Inv: {{ $p->invoice->invoice_number }}</div>
                    </td>
                    <td data-col="amount" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #10B981; font-size: 14px;">
                        ₹{{ number_format($p->amount, 2) }}
                    </td>
                    <td data-col="mode">
                        <span class="stage-pill-custom">{{ $p->payment_mode }}</span>
                    </td>
                    <td data-col="receiver" style="color: #475569; font-weight: 600;">
                        {{ $p->receiver->name }}
                    </td>
                    <td data-col="actions" style="text-align: right;">
                        <a href="{{ route('admin.payments.receipt', $p) }}" class="btn-table-action" title="View Receipt">
                            <i class="fa-solid fa-file-invoice"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
                        <div style="width: 52px; height: 52px; border-radius: 50%; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px auto;">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Payments Recorded Yet
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 420px; margin: 0 auto 16px auto;">
                            Log customer payments, advances, and settle pending invoice balances with instant receipts.
                        </p>
                        <button type="button" onclick="openCollectPaymentModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 7px 18px; font-size: 12.5px;">
                            <i class="fa-solid fa-plus"></i> Collect First Payment
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($payments, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 16px;">
    {{ $payments->links() }}
</div>
@endif

<!-- MODAL: Collect Payment -->
<div id="collectPaymentModal" class="payment-modal-backdrop">
    <div class="payment-modal-dialog">
        <div class="payment-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Collect Client Payment
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Record payment receipt against outstanding client tax invoice
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeCollectPaymentModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.payments.store') }}">
            @csrf
            <div class="payment-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Select Pending Invoice <span style="color: #EF4444;">*</span>
                        </label>
                        <select name="invoice_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            <option value="">-- Choose Invoice --</option>
                            @foreach($unpaidInvoices as $inv)
                                <option value="{{ $inv->id }}">
                                    {{ $inv->invoice_number }} — {{ $inv->client->name }} (Pending: ₹{{ number_format($inv->pending_balance, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Payment Amount (₹) <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="number" step="0.01" name="amount" required placeholder="e.g. 25000" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; font-family: 'JetBrains Mono', monospace; font-weight: 700;">
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Payment Mode <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="payment_mode" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="UPI">UPI / QR Code / GPay</option>
                                <option value="NEFT_IMPS">NEFT / IMPS Bank Transfer</option>
                                <option value="CHEQUE">Cheque</option>
                                <option value="CASH">Cash</option>
                                <option value="ONLINE_GATEWAY">Online Payment Gateway</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Transaction Reference #
                        </label>
                        <input type="text" name="transaction_reference" placeholder="UPI Ref / Bank UTR / Cheque No" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Notes / Remarks
                        </label>
                        <textarea name="notes" rows="2" placeholder="Milestone 1 Advance..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; resize: vertical;"></textarea>
                    </div>
                </div>
            </div>

            <div class="payment-modal-footer">
                <button type="button" onclick="closeCollectPaymentModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-receipt"></i> Save &amp; Generate Receipt
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCollectPaymentModal() {
    const modal = document.getElementById('collectPaymentModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCollectPaymentModal() {
    const modal = document.getElementById('collectPaymentModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}
</script>
@endsection
