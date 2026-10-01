@extends('layouts.admin')

@section('title', 'Petty Cash & Net Profit')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #FFF7ED; color: #F97316; border-color: #FFEDD5;">
            <i class="fa-solid fa-coins"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Office Petty Cash &amp; Realized Net Profit</h1>
        </div>
    </div>
</div>

<!-- 3 Top Metric Cards -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 22px;">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-arrow-trend-up"></i>
        </div>
        <div>
            <div class="kpi-info-label">Total Realized Revenue</div>
            <div class="kpi-info-value" style="color: #10B981;">₹{{ number_format($profitData['total_revenue'], 2) }}</div>
            <div class="kpi-info-sub">Total payments collected</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-red">
            <i class="fa-solid fa-arrow-trend-down"></i>
        </div>
        <div>
            <div class="kpi-info-label">Total Office Expenses</div>
            <div class="kpi-info-value" style="color: #EF4444;">₹{{ number_format($profitData['total_expenses'], 2) }}</div>
            <div class="kpi-info-sub">Petty cash &amp; operating costs</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-purple">
            <i class="fa-solid fa-sack-dollar"></i>
        </div>
        <div>
            <div class="kpi-info-label">Real Net Business Profit</div>
            <div class="kpi-info-value" style="color: #6366F1;">₹{{ number_format($profitData['net_profit'], 2) }}</div>
            <div class="kpi-info-sub">Margin: {{ $profitData['profit_margin_pct'] }}%</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: flex-start;">
    <!-- Log Petty Cash Form -->
    <div class="form-glass-card">
        <div class="form-card-header">
            <div class="form-card-icon" style="background: #FFF7ED; color: #F97316;">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="form-card-title">Quick Expense Entry</h3>
        </div>
        <div class="form-card-body">
            <form method="POST" action="{{ route('admin.expenses.store') }}" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf

                <div class="form-group-custom">
                    <label class="form-label-custom">Category <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select name="category_id" class="form-select-custom no-icon" required>
                            <option value="">-- Choose Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Amount (₹) <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                        <input type="number" step="0.01" name="amount" class="form-control-custom font-mono" placeholder="e.g. 150" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Entry Date</label>
                    <input type="date" name="entry_date" class="form-control-custom no-icon" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Payment Mode</label>
                    <div class="select-with-icon-wrap">
                        <select name="payment_mode" class="form-select-custom no-icon">
                            <option value="CASH">Cash</option>
                            <option value="UPI">UPI / GPay / PhonePe</option>
                            <option value="OFFICE_CARD">Office Corporate Card</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Expense Description / Note <span class="required-star">*</span></label>
                    <textarea name="note" class="form-textarea-custom" rows="2" placeholder="2 Water Cans / Tea for client meeting..." required style="min-height: 70px;"></textarea>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Upload Receipt / Bill (Optional)</label>
                    <input type="file" name="bill_proof" class="form-control-custom no-icon">
                </div>

                <button type="submit" class="btn-form-submit" style="width: 100%; justify-content: center;">
                    <i class="fa-solid fa-plus"></i> Record Expense
                </button>
            </form>
        </div>
    </div>

    <!-- Expense Entries Table -->
    <div class="doxa-table-container">
        <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-list" style="color: #6366F1;"></i> Petty Cash Entries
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
                        <th data-col="date">Date</th>
                        <th data-col="category">Category</th>
                        <th data-col="amount">Amount</th>
                        <th data-col="mode">Mode</th>
                        <th data-col="description">Description</th>
                        <th data-col="added_by">Added By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $exp)
                    <tr>
                        <td data-col="date" style="font-family: 'JetBrains Mono', monospace; color: #475569;">
                            {{ $exp->entry_date }}
                        </td>
                        <td data-col="category">
                            <span class="table-source-pill source-meta">{{ $exp->category->name }}</span>
                        </td>
                        <td data-col="amount" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #EF4444;">
                            ₹{{ number_format($exp->amount, 2) }}
                        </td>
                        <td data-col="mode">
                            <span class="stage-pill-custom">{{ $exp->payment_mode }}</span>
                        </td>
                        <td data-col="description" style="font-size: 12.5px; color: #334155;">
                            {{ $exp->note }}
                        </td>
                        <td data-col="added_by" style="color: #64748B; font-weight: 500;">
                            {{ $exp->addedByUser->name }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="table-empty-row">
                            <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                            No expense entries logged yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($expenses, 'links'))
    <div class="doxa-table-pagination-outside">
        {{ $expenses->links() }}
    </div>
    @endif
</div>
@endsection
