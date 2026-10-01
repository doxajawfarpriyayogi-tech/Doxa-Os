@extends('layouts.admin')

@section('title', 'Petty Cash & Net Profit')

@section('content')
<style>
@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.expense-modal-backdrop {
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
.expense-modal-dialog {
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
.expense-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
}
.expense-modal-body {
    padding: 24px;
    overflow-y: auto;
}
.expense-modal-footer {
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
#expenses-table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}
#expenses-table th {
    padding: 12px 16px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    letter-spacing: 0.03em !important;
    white-space: nowrap !important;
}
#expenses-table td {
    padding: 14px 16px !important;
}
</style>

<!-- Page Header -->
<div class="form-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #FFF7ED; color: #F97316; border-color: #FFEDD5;">
            <i class="fa-solid fa-coins"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Office Petty Cash &amp; Realized Net Profit</h1>
            <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                Monitor daily office expenses, tea &amp; refreshments, software licenses, and calculated net margins.
            </p>
        </div>
    </div>
    <button type="button" onclick="openAddExpenseModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
        <i class="fa-solid fa-plus"></i> Add Expense
    </button>
</div>

<!-- 3 Top Metric Cards -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-arrow-trend-up"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Realized Revenue</div>
                <div style="font-size: 22px; font-weight: 800; color: #10B981;">₹{{ number_format($profitData['total_revenue'], 2) }}</div>
                <div style="font-size: 11px; color: #64748B;">Total payments collected</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-arrow-trend-down"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Office Expenses</div>
                <div style="font-size: 22px; font-weight: 800; color: #EF4444;">₹{{ number_format($profitData['total_expenses'], 2) }}</div>
                <div style="font-size: 11px; color: #64748B;">Petty cash &amp; operating costs</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-sack-dollar"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Real Net Business Profit</div>
                <div style="font-size: 22px; font-weight: 800; color: #6366F1;">₹{{ number_format($profitData['net_profit'], 2) }}</div>
                <div style="font-size: 11px; color: #10B981; font-weight: 600;">Margin: {{ $profitData['profit_margin_pct'] }}%</div>
            </div>
        </div>
    </div>
</div>

<!-- Primary Hero: Full-Width Expense Table Only -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 12px;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-list" style="color: #6366F1;"></i>
            <span>Petty Cash Entries</span>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $expenses->total() ?? count($expenses) }} Entries
            </span>
        </h3>

        <!-- Manage Columns Dropdown -->
        <div class="manage-cols-dropdown-wrap" data-table-id="expenses-table">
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
                        <input type="checkbox" data-col="date" checked>
                        <span>Date</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="category" checked>
                        <span>Category</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="amount" checked>
                        <span>Amount</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="mode" checked>
                        <span>Mode</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="description" checked>
                        <span>Description</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="added_by" checked>
                        <span>Added By</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="expenses-table">
            <thead>
                <tr>
                    <th data-col="date" style="width: 16%;">DATE</th>
                    <th data-col="category" style="width: 20%;">CATEGORY</th>
                    <th data-col="amount" style="width: 16%;">AMOUNT (₹)</th>
                    <th data-col="mode" style="width: 14%;">MODE</th>
                    <th data-col="description" style="width: 22%;">DESCRIPTION</th>
                    <th data-col="added_by" style="width: 12%; text-align: right;">ADDED BY</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                <tr>
                    <td data-col="date" style="font-family: 'JetBrains Mono', monospace; color: #475569; font-size: 12px;">
                        {{ $exp->entry_date }}
                    </td>
                    <td data-col="category">
                        <span class="badge-pill badge-pill-blue" style="font-size: 11px;">
                            {{ $exp->category->name }}
                        </span>
                    </td>
                    <td data-col="amount" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #EF4444; font-size: 14px;">
                        ₹{{ number_format($exp->amount, 2) }}
                    </td>
                    <td data-col="mode">
                        <span class="stage-pill-custom">{{ $exp->payment_mode }}</span>
                    </td>
                    <td data-col="description" style="font-size: 12.5px; color: #334155;">
                        {{ $exp->note }}
                    </td>
                    <td data-col="added_by" style="color: #64748B; font-weight: 600; text-align: right;">
                        {{ $exp->addedByUser->name }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
                        <div style="width: 52px; height: 52px; border-radius: 50%; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px auto;">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Expense Entries Logged Yet
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 420px; margin: 0 auto 16px auto;">
                            Track small office expenditures, snacks, utilities, and daily operations to safeguard gross margins.
                        </p>
                        <button type="button" onclick="openAddExpenseModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 7px 18px; font-size: 12.5px;">
                            <i class="fa-solid fa-plus"></i> Record First Expense
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($expenses, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 16px;">
    {{ $expenses->links() }}
</div>
@endif

<!-- MODAL: Quick Expense Entry -->
<div id="addExpenseModal" class="expense-modal-backdrop">
    <div class="expense-modal-dialog">
        <div class="expense-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Quick Expense Entry
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Log office petty cash, supplies, and operational overheads
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeAddExpenseModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.expenses.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="expense-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Category <span style="color: #EF4444;">*</span>
                        </label>
                        <select name="category_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            <option value="">-- Choose Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Amount (₹) <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="number" step="0.01" name="amount" required placeholder="e.g. 150" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; font-family: 'JetBrains Mono', monospace; font-weight: 700;">
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Entry Date <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="date" name="entry_date" value="{{ date('Y-m-d') }}" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Payment Mode
                        </label>
                        <select name="payment_mode" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            <option value="CASH">Cash</option>
                            <option value="UPI">UPI / GPay / PhonePe</option>
                            <option value="OFFICE_CARD">Office Corporate Card</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Expense Description / Note <span style="color: #EF4444;">*</span>
                        </label>
                        <textarea name="note" rows="2" placeholder="2 Water Cans / Tea for client meeting..." required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; resize: vertical;"></textarea>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Upload Receipt / Bill (Optional)
                        </label>
                        <input type="file" name="bill_proof" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 7px 12px; font-size: 12.5px; background: #F8FAFC;">
                    </div>
                </div>
            </div>

            <div class="expense-modal-footer">
                <button type="button" onclick="closeAddExpenseModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-plus"></i> Record Expense
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddExpenseModal() {
    const modal = document.getElementById('addExpenseModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeAddExpenseModal() {
    const modal = document.getElementById('addExpenseModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}
</script>
@endsection
