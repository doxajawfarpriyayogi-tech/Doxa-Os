@extends('layouts.admin')

@section('title', 'Partial Payments & Receipts')

@section('content')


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
    <button type="button" onclick="openCollectPaymentModal()" class="btn-dark-pill payment-header-btn" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35); align-self: flex-end; margin-left: auto; width: auto; padding: 6px 14px; font-size: 12px; min-height: 32px;">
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

    <div class="table-responsive-wrapper payments-desktop-view">
        <table class="doxa-table" id="payments-table">
            <thead>
                <tr>
                    <th data-col="receipt_num" style="width: 22%;">RECEIPT # &amp; DATE</th>
                    <th data-col="client" style="width: 26%;">CLIENT &amp; INVOICE</th>
                    <th data-col="amount" style="width: 18%;">AMOUNT (₹)</th>
                    <th data-col="mode" style="width: 14%;">MODE</th>
                    <th data-col="receiver" style="width: 12%;">RECEIVED BY</th>
                    <th data-col="actions" style="width: 12%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td data-col="receipt_num">
                        <div>
                            <a href="{{ route('admin.payments.receipt', $p) }}" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view payment receipt {{ $p->receipt_number }}">
                                <span>{{ $p->receipt_number }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.7;"></i>
                            </a>
                        </div>
                        <div style="font-size: 11px; color: #64748B;">{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d M Y') : '—' }}</div>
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
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            <a href="{{ route('admin.payments.receipt', $p) }}" target="_blank" class="btn-table-action" title="Print Payment Voucher">
                                <i class="fa-solid fa-file-invoice"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.payments.destroy', $p) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete payment receipt #{{ $p->receipt_number }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Payment" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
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

    <!-- Mobile Payment Cards (Zero Cut-Off) -->
    <div class="payments-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px;">
        @forelse($payments as $p)
        <div class="lead-mobile-card" style="padding: 14px; border-radius: 12px; background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            <!-- Top: Receipt Number & Amount -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                <div>
                    <a href="{{ route('admin.payments.receipt', $p) }}" style="font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 800; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                        <span>{{ $p->receipt_number }}</span>
                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; opacity: 0.7;"></i>
                    </a>
                    <div style="font-size: 11px; color: #64748B; margin-top: 2px;">{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d M Y') : '—' }}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #10B981; font-size: 15px;">
                        ₹{{ number_format($p->amount, 2) }}
                    </div>
                    <span class="stage-pill-custom" style="font-size: 10px; padding: 2px 8px; margin-top: 3px; display: inline-block;">
                        {{ $p->payment_mode }}
                    </span>
                </div>
            </div>

            <!-- Client & Invoice Info -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                <div>
                    <div style="font-weight: 700; color: #0F172A; font-size: 13px;">{{ $p->invoice->client->name ?? 'Client' }}</div>
                    <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">Invoice: <strong>{{ $p->invoice->invoice_number }}</strong></div>
                </div>
                <div style="text-align: right; font-size: 11px; color: #64748B;">
                    <div>Received by:</div>
                    <strong style="color: #475569;">{{ $p->receiver->name }}</strong>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 8px;">
                <a href="{{ route('admin.payments.receipt', $p) }}" target="_blank" class="btn-table-action" style="font-size: 11.5px; padding: 5px 12px; height: 30px; width: auto; gap: 5px; display: inline-flex; align-items: center; color: #2563EB; border-color: #BFDBFE; background: #EFF6FF;" title="Print Voucher">
                    <i class="fa-solid fa-file-invoice"></i> Print Voucher
                </a>
                <form method="POST" action="{{ route('admin.payments.destroy', $p) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete payment receipt #{{ $p->receipt_number }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-table-action" style="font-size: 11.5px; padding: 5px 12px; height: 30px; width: auto; gap: 5px; display: inline-flex; align-items: center; color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Payment">
                        <i class="fa-solid fa-trash-can"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 30px 16px; color: #64748B;">
            <p style="margin: 0; font-size: 13px;">No payments recorded yet.</p>
        </div>
        @endforelse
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
