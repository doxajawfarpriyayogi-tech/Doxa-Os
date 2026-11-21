@extends('layouts.admin')

@section('title', 'Petty Cash & Net Profit')

@section('content')


<!-- Page Header -->
<div class="form-page-header expenses-page-header">
    <div class="form-header-left">
        <div class="page-title-icon expenses-title-icon">
            <i class="fa-solid fa-coins"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Office Petty Cash &amp; Realized Net Profit</h1>
            <p class="form-subtitle">
                Monitor daily office expenses, tea &amp; refreshments, software licenses, and calculated net margins.
            </p>
        </div>
    </div>
    <div class="form-header-actions">
        <button type="button" onclick="openAddExpenseModal()" class="btn-expense-add">
            <i class="fa-solid fa-plus"></i> Add Expense
        </button>
    </div>
</div>

<!-- 3 Top Metric Cards -->
<div class="crm-kpi-grid expense-kpi-grid">
    <!-- Card 1: Total Realized Revenue -->
    <div class="crm-kpi-card expense-kpi-card">
        <div class="kpi-icon-orb orb-emerald">
            <i class="fa-solid fa-arrow-trend-up"></i>
        </div>
        <div class="kpi-meta-box">
            <div class="kpi-meta-label">Total Realized Revenue</div>
            <div class="kpi-meta-val val-emerald">₹{{ number_format($profitData['total_revenue'], 2) }}</div>
            <div class="kpi-meta-sub">Total payments collected</div>
        </div>
    </div>

    <!-- Card 2: Total Office Expenses -->
    <div class="crm-kpi-card expense-kpi-card">
        <div class="kpi-icon-orb orb-rose">
            <i class="fa-solid fa-arrow-trend-down"></i>
        </div>
        <div class="kpi-meta-box">
            <div class="kpi-meta-label">Total Office Expenses</div>
            <div class="kpi-meta-val val-rose">₹{{ number_format($profitData['total_expenses'], 2) }}</div>
            <div class="kpi-meta-sub">Petty cash &amp; operating costs</div>
        </div>
    </div>

    <!-- Card 3: Real Net Business Profit -->
    <div class="crm-kpi-card expense-kpi-card">
        <div class="kpi-icon-orb orb-indigo">
            <i class="fa-solid fa-sack-dollar"></i>
        </div>
        <div class="kpi-meta-box">
            <div class="kpi-meta-label">Real Net Business Profit</div>
            <div class="kpi-meta-val val-indigo">₹{{ number_format($profitData['net_profit'], 2) }}</div>
            <div class="kpi-meta-sub sub-margin">
                <span class="margin-badge">Margin: {{ $profitData['profit_margin_pct'] }}%</span>
            </div>
        </div>
    </div>
</div>

<!-- Primary Hero: Full-Width Expense Table Only -->
<div class="doxa-table-container">
    <div class="expenses-table-header-bar">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-list" style="color: #6366F1;"></i>
            <span>Petty Cash Entries</span>
            <span class="badge-pill badge-pill-slate" style="font-size: 10.5px; padding: 2px 7px;">
                {{ $expenses->total() ?? count($expenses) }} Entries
            </span>
        </h3>

        <!-- Manage Columns Dropdown -->
        <div class="manage-cols-dropdown-wrap" data-table-id="expenses-table">
            <button type="button" class="btn-manage-cols" style="padding: 4px 10px; font-size: 11.5px; min-height: 28px;">
                <i class="fa-solid fa-sliders"></i> Columns <i class="fa-solid fa-chevron-down" style="font-size: 9px; color: #94A3B8;"></i>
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

    <div class="table-responsive-wrapper expenses-desktop-view">
        <table class="doxa-table" id="expenses-table">
            <thead>
                <tr>
                    <th data-col="date" style="width: 13%;">DATE</th>
                    <th data-col="category" style="width: 17%;">CATEGORY</th>
                    <th data-col="amount" style="width: 12%;">AMOUNT (₹)</th>
                    <th data-col="mode" style="width: 9%;">MODE</th>
                    <th data-col="description" style="width: 26%;">DESCRIPTION</th>
                    <th data-col="added_by" style="width: 10%;">ADDED BY</th>
                    <th data-col="actions" style="width: 13%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                @php $receiptPath = $exp->bill_proof_path ?? $exp->bill_proof; @endphp
                <tr>
                    <td data-col="date">
                        <a href="javascript:void(0)" 
                           data-expense="{{ htmlspecialchars(json_encode($exp->load(['category', 'addedByUser'])), ENT_QUOTES, 'UTF-8') }}"
                           onclick="openViewExpenseModalFromElem(this)" 
                           class="expense-date-link" 
                           title="Click to view voucher">
                            <i class="fa-regular fa-calendar-days" style="color: #6366F1; font-size: 11px;"></i>
                            <span>{{ $exp->entry_date ? \Carbon\Carbon::parse($exp->entry_date)->format('d M Y') : 'N/A' }}</span>
                        </a>
                    </td>
                    <td data-col="category">
                        <span class="badge-pill badge-pill-blue" style="font-size: 11px; font-weight: 700; letter-spacing: 0.3px;">
                            {{ $exp->category->name ?? 'General' }}
                        </span>
                    </td>
                    <td data-col="amount">
                        <span style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #EF4444; font-size: 13.5px;">
                            ₹{{ number_format($exp->amount, 2) }}
                        </span>
                    </td>
                    <td data-col="mode">
                        @php $modeUpper = strtoupper($exp->payment_mode ?? 'CASH'); @endphp
                        @if($modeUpper === 'CASH')
                            <span class="badge-pill badge-pill-amber" style="font-size: 10.5px; font-weight: 700;">CASH</span>
                        @elseif($modeUpper === 'UPI')
                            <span class="badge-pill badge-pill-purple" style="font-size: 10.5px; font-weight: 700;">UPI</span>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 10.5px; font-weight: 700;">{{ $exp->payment_mode }}</span>
                        @endif
                    </td>
                    <td data-col="description" style="font-size: 12.5px; color: #334155; line-height: 1.45;">
                        {{ $exp->note }}
                    </td>
                    <td data-col="added_by" style="color: #64748B; font-weight: 600; font-size: 12px;">
                        {{ $exp->addedByUser->name ?? 'Admin' }}
                    </td>
                    <td data-col="actions" style="text-align: right;">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            <button type="button" 
                                    data-expense="{{ htmlspecialchars(json_encode($exp->load(['category', 'addedByUser'])), ENT_QUOTES, 'UTF-8') }}"
                                    onclick="openViewExpenseModalFromElem(this)" 
                                    class="btn-table-action" 
                                    title="View Voucher" 
                                    style="color: #2563EB; border-color: #DBEAFE; background: #EFF6FF;">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            @if($receiptPath)
                            <a href="{{ asset('storage/' . $receiptPath) }}" target="_blank" class="btn-table-action" title="View Bill Proof" style="color: #6366F1; border-color: #E0E7FF; background: #EEF2FF;">
                                <i class="fa-solid fa-paperclip"></i>
                            </a>
                            @endif
                            <form method="POST" action="{{ route('admin.expenses.destroy', $exp) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this expense of ₹{{ number_format($exp->amount, 2) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Expense" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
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

    <!-- Mobile Expense Cards (Zero Overlap & Zero Cut-Off) -->
    <div class="expenses-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px;">
        @forelse($expenses as $exp)
        @php $receiptPath = $exp->bill_proof_path ?? $exp->bill_proof; @endphp
        <div class="lead-mobile-card" style="padding: 14px; border-radius: 12px; background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            <!-- Top: Category, Date & Amount -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                <div>
                    <span class="badge-pill badge-pill-blue" style="font-size: 11px; font-weight: 700;">
                        {{ $exp->category->name ?? 'General' }}
                    </span>
                    <div style="font-size: 11px; color: #64748B; margin-top: 4px; font-family: 'JetBrains Mono', monospace; display: flex; align-items: center; gap: 4px;">
                        <i class="fa-regular fa-calendar-days" style="color: #6366F1; font-size: 10px;"></i>
                        <span>{{ $exp->entry_date ? \Carbon\Carbon::parse($exp->entry_date)->format('d M Y') : 'N/A' }}</span>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #EF4444; font-size: 15px;">
                        ₹{{ number_format($exp->amount, 2) }}
                    </div>
                    @php $modeUpper = strtoupper($exp->payment_mode ?? 'CASH'); @endphp
                    @if($modeUpper === 'CASH')
                        <span class="badge-pill badge-pill-amber" style="font-size: 9.5px; font-weight: 700; padding: 1px 6px; margin-top: 3px; display: inline-block;">CASH</span>
                    @elseif($modeUpper === 'UPI')
                        <span class="badge-pill badge-pill-purple" style="font-size: 9.5px; font-weight: 700; padding: 1px 6px; margin-top: 3px; display: inline-block;">UPI</span>
                    @else
                        <span class="badge-pill badge-pill-slate" style="font-size: 9.5px; font-weight: 700; padding: 1px 6px; margin-top: 3px; display: inline-block;">{{ $exp->payment_mode }}</span>
                    @endif
                </div>
            </div>

            <!-- Description / Note -->
            @if($exp->note)
            <div style="font-size: 12.5px; color: #334155; line-height: 1.4; margin-bottom: 8px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 10px;">
                {{ $exp->note }}
            </div>
            @endif

            <!-- Bottom: Added By & Actions -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #F1F5F9; padding-top: 8px; font-size: 11.5px;">
                <div style="color: #64748B;">
                    By: <strong style="color: #334155;">{{ $exp->addedByUser->name ?? 'Admin' }}</strong>
                </div>
                <div style="display: flex; align-items: center; gap: 6px;">
                    @if($receiptPath)
                    <a href="{{ asset('storage/' . $receiptPath) }}" target="_blank" class="btn-table-action" title="View Bill Proof" style="color: #6366F1; font-size: 11px; padding: 4px 8px; height: 28px; width: auto; gap: 4px; display: inline-flex; align-items: center;">
                        <i class="fa-solid fa-paperclip"></i> Receipt
                    </a>
                    @endif
                    <button type="button" 
                            data-expense="{{ htmlspecialchars(json_encode($exp->load(['category', 'addedByUser'])), ENT_QUOTES, 'UTF-8') }}"
                            onclick="openViewExpenseModalFromElem(this)" 
                            class="btn-table-action" 
                            style="font-size: 11px; padding: 4px 8px; height: 28px; width: auto; gap: 4px; display: inline-flex; align-items: center; color: #2563EB;">
                        <i class="fa-solid fa-eye"></i> View
                    </button>
                    <form method="POST" action="{{ route('admin.expenses.destroy', $exp) }}" style="display: inline;" onsubmit="return confirm('Delete this expense of ₹{{ number_format($exp->amount, 2) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-table-action" style="font-size: 11px; padding: 4px 8px; height: 28px; width: auto; color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Expense">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 30px 16px; color: #64748B;">
            <p style="margin: 0; font-size: 13px;">No expense entries logged yet.</p>
        </div>
        @endforelse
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
window.openAddExpenseModal = function() {
    const modal = document.getElementById('addExpenseModal');
    if (!modal) return;
    modal.style.display = 'flex';
    modal.style.setProperty('display', 'flex', 'important');
    document.body.classList.add('modal-open');
    document.body.style.overflow = 'hidden';
};

window.closeAddExpenseModal = function() {
    const modal = document.getElementById('addExpenseModal');
    if (!modal) return;
    modal.style.display = 'none';
    modal.style.setProperty('display', 'none', 'important');
    const viewModal = document.getElementById('viewExpenseModal');
    if (!viewModal || viewModal.style.display === 'none') {
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
    }
};

window.openViewExpenseModalFromElem = function(el) {
    if (!el) return;
    try {
        const raw = el.getAttribute('data-expense');
        const data = typeof raw === 'string' ? JSON.parse(raw) : raw;
        window.openViewExpenseModal(data);
    } catch (e) {
        console.error('Failed to parse expense JSON', e);
    }
};

window.openViewExpenseModal = function(exp) {
    if (!exp) return;
    if (typeof exp === 'string') {
        try { exp = JSON.parse(exp); } catch (e) { console.error(e); }
    }
    const catEl = document.getElementById('view_exp_category');
    if (catEl) catEl.innerText = (exp.category && exp.category.name) ? exp.category.name : 'General Expense';

    const dateEl = document.getElementById('view_exp_date');
    if (dateEl) {
        let d = exp.entry_date || 'N/A';
        if (typeof d === 'string') {
            if (d.includes('T')) d = d.split('T')[0];
            if (d.includes(' ')) d = d.split(' ')[0];
        }
        dateEl.innerText = d;
    }

    const amtEl = document.getElementById('view_exp_amount');
    if (amtEl) amtEl.innerText = '₹' + Number(exp.amount || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});

    const modeEl = document.getElementById('view_exp_mode');
    if (modeEl) modeEl.innerText = exp.payment_mode || 'CASH';

    const noteEl = document.getElementById('view_exp_note');
    if (noteEl) noteEl.innerText = exp.note || 'No notes added.';

    const addedEl = document.getElementById('view_exp_added_by');
    if (addedEl) {
        const user = exp.added_by_user || exp.addedByUser;
        addedEl.innerText = user && user.name ? user.name : 'Administrator';
    }

    const proofWrap = document.getElementById('view_exp_proof_wrap');
    const proofLink = document.getElementById('view_exp_proof_link');
    const proofFile = exp.bill_proof || exp.bill_proof_path;
    if (proofWrap && proofLink) {
        if (proofFile) {
            proofWrap.style.display = 'block';
            proofLink.href = '{{ asset("storage") }}/' + proofFile;
        } else {
            proofWrap.style.display = 'none';
        }
    }

    const modal = document.getElementById('viewExpenseModal');
    if (modal) {
        modal.style.display = 'flex';
        modal.style.setProperty('display', 'flex', 'important');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
};

window.closeViewExpenseModal = function() {
    const modal = document.getElementById('viewExpenseModal');
    if (modal) {
        modal.style.display = 'none';
        modal.style.setProperty('display', 'none', 'important');
    }
    const addModal = document.getElementById('addExpenseModal');
    if (!addModal || addModal.style.display === 'none') {
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
    }
};

window.addEventListener('click', function(e) {
    const addModal = document.getElementById('addExpenseModal');
    const viewModal = document.getElementById('viewExpenseModal');
    if (e.target === addModal) window.closeAddExpenseModal();
    if (e.target === viewModal) window.closeViewExpenseModal();
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        window.closeAddExpenseModal();
        window.closeViewExpenseModal();
    }
});

// Teleport modals to document.body and attach resilient click handlers
function initExpenseModals() {
    const viewModal = document.getElementById('viewExpenseModal');
    if (viewModal && viewModal.parentNode !== document.body) {
        document.body.appendChild(viewModal);
    }
    const addModal = document.getElementById('addExpenseModal');
    if (addModal && addModal.parentNode !== document.body) {
        document.body.appendChild(addModal);
    }

    const closeBtn = document.getElementById('closeViewExpenseModalBtn');
    if (closeBtn) {
        closeBtn.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            window.closeViewExpenseModal();
        };
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            window.closeViewExpenseModal();
        });
        closeBtn.addEventListener('touchend', function(e) {
            e.preventDefault();
            e.stopPropagation();
            window.closeViewExpenseModal();
        });
    }

    const closeXBtn = document.getElementById('closeViewExpenseModalXBtn');
    if (closeXBtn) {
        closeXBtn.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            window.closeViewExpenseModal();
        };
        closeXBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            window.closeViewExpenseModal();
        });
        closeXBtn.addEventListener('touchend', function(e) {
            e.preventDefault();
            e.stopPropagation();
            window.closeViewExpenseModal();
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initExpenseModals);
} else {
    initExpenseModals();
}
</script>

<!-- MODAL: View Expense Details -->
<div id="viewExpenseModal" onclick="if(event.target === this) closeViewExpenseModal()" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 999999; backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; max-width: 500px; width: 100%; max-height: calc(100vh - 80px); overflow-y: auto; padding: 22px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0; margin-bottom: 25px; position: relative; z-index: 1000000; box-sizing: border-box;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #F1F5F9; padding-bottom: 14px; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Expense Voucher</h3>
                    <span id="view_exp_category" style="font-size: 11px; font-weight: 700; color: #6366F1;">CATEGORY</span>
                </div>
            </div>
            <button type="button" id="closeViewExpenseModalXBtn" onclick="closeViewExpenseModal()" style="background: none; border: none; font-size: 22px; color: #94A3B8; cursor: pointer; padding: 4px 8px; border-radius: 6px; line-height: 1; z-index: 1000002; pointer-events: auto !important;" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 12px; padding: 14px; text-align: center;">
                <div style="font-size: 11px; font-weight: 700; color: #991B1B; text-transform: uppercase;">Amount Paid</div>
                <div id="view_exp_amount" style="font-size: 24px; font-weight: 800; color: #DC2626; font-family: monospace; margin-top: 2px;">₹0.00</div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Date:</span>
                    <strong id="view_exp_date" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
                <div>
                    <span style="font-size: 11px; color: #64748B;">Payment Mode:</span>
                    <strong id="view_exp_mode" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
            </div>

            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Expense Description / Purpose</label>
                <div id="view_exp_note" style="font-size: 13px; color: #334155; line-height: 1.5; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-top: 4px;"></div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5px; color: #64748B; padding-top: 4px;">
                <span>Logged by: <strong id="view_exp_added_by" style="color: #0F172A;"></strong></span>
                <div id="view_exp_proof_wrap" style="display: none;">
                    <a id="view_exp_proof_link" href="#" target="_blank" style="color: #6366F1; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                        <i class="fa-solid fa-paperclip"></i> View Attached Bill
                    </a>
                </div>
            </div>
        </div>

        <div style="margin-top: 18px; display: flex; justify-content: flex-end;">
            <button type="button" id="closeViewExpenseModalBtn" onclick="closeViewExpenseModal()" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF !important; border: 1px solid rgba(255, 255, 255, 0.25); box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35); border-radius: 10px; padding: 8px 24px; font-size: 13px; font-weight: 700; cursor: pointer; pointer-events: auto !important; position: relative; z-index: 1000005;">Close</button>
        </div>
    </div>
</div>

<style>
/* ==========================================================================
   OFFICE PETTY CASH & NET PROFIT — ULTRA-COMPACT NO-SCROLL LAYOUT
   ========================================================================== */

/* Prevent global & container vertical/horizontal overflow on desktop */
@media (min-width: 1024px) {
    .content-body:has(.expenses-page-header) {
        padding: 12px 20px 8px 20px !important;
    }
}

/* Page Header */
.expenses-page-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    margin-bottom: 10px !important;
    flex-wrap: wrap !important;
    gap: 10px !important;
    width: 100% !important;
}

.expenses-page-header .form-header-left {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex: 1 1 auto !important;
    min-width: 240px !important;
}

.expenses-title-icon {
    width: 36px !important;
    height: 36px !important;
    border-radius: 10px !important;
    background: #FFF7ED !important;
    color: #F97316 !important;
    border: 1px solid #FFEDD5 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 16px !important;
    flex-shrink: 0 !important;
    box-shadow: 0 1px 4px rgba(249, 115, 22, 0.12) !important;
}

.expenses-page-header .form-main-title {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 17px !important;
    font-weight: 800 !important;
    color: #0F172A !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}

.expenses-page-header .form-subtitle {
    color: #64748B !important;
    font-size: 11.5px !important;
    margin: 1px 0 0 0 !important;
    line-height: 1.25 !important;
}

.expenses-page-header .form-header-actions {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    flex-shrink: 0 !important;
    margin-left: auto !important;
}

.btn-expense-add {
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%) !important;
    color: #FFFFFF !important;
    border: none !important;
    border-radius: 9px !important;
    padding: 6px 14px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    cursor: pointer !important;
    box-shadow: 0 3px 10px rgba(37, 99, 235, 0.28) !important;
    transition: all 0.2s ease !important;
    min-height: 32px !important;
    text-decoration: none !important;
}

.btn-expense-add:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 5px 14px rgba(37, 99, 235, 0.38) !important;
    background: linear-gradient(135deg, #1D4ED8 0%, #1E40AF 100%) !important;
}

/* 3-Column Top KPI Metric Cards Grid */
.expense-kpi-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 12px !important;
    margin-bottom: 12px !important;
    width: 100% !important;
}

@media (max-width: 900px) {
    .expense-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
}

@media (max-width: 640px) {
    .expense-kpi-grid {
        grid-template-columns: 1fr !important;
    }
}

.expense-kpi-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 12px !important;
    padding: 9px 14px !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03) !important;
    transition: all 0.2s ease-in-out !important;
    min-height: unset !important;
    height: auto !important;
    box-sizing: border-box !important;
}

.expense-kpi-card:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06) !important;
    border-color: #CBD5E1 !important;
}

.kpi-icon-orb {
    width: 36px !important;
    height: 36px !important;
    border-radius: 9px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 15px !important;
    flex-shrink: 0 !important;
}

.orb-emerald {
    background: rgba(16, 185, 129, 0.12) !important;
    color: #10B981 !important;
    border: 1px solid rgba(16, 185, 129, 0.2) !important;
}

.orb-rose {
    background: rgba(239, 68, 68, 0.12) !important;
    color: #EF4444 !important;
    border: 1px solid rgba(239, 68, 68, 0.2) !important;
}

.orb-indigo {
    background: rgba(99, 102, 241, 0.12) !important;
    color: #6366F1 !important;
    border: 1px solid rgba(99, 102, 241, 0.2) !important;
}

.kpi-meta-box {
    flex: 1 !important;
    min-width: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 1px !important;
}

.kpi-meta-label {
    font-size: 10px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    text-transform: uppercase !important;
    letter-spacing: 0.35px !important;
    line-height: 1.1 !important;
}

.kpi-meta-val {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    line-height: 1.15 !important;
}

.val-emerald { color: #10B981 !important; }
.val-rose { color: #EF4444 !important; }
.val-indigo { color: #6366F1 !important; }

.kpi-meta-sub {
    font-size: 10.5px !important;
    color: #64748B !important;
    margin-top: 1px !important;
    line-height: 1.1 !important;
}

.margin-badge {
    background: #ECFDF5 !important;
    color: #059669 !important;
    border: 1px solid #A7F3D0 !important;
    border-radius: 999px !important;
    padding: 1px 6px !important;
    font-size: 9.5px !important;
    font-weight: 700 !important;
    display: inline-block !important;
}

/* Full-Width Table Container */
.doxa-table-container {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 14px !important;
    box-shadow: 0 1px 6px rgba(15, 23, 42, 0.03) !important;
    overflow: hidden !important;
    margin-bottom: 8px !important;
    width: 100% !important;
    max-width: 100% !important;
}

.expenses-table-header-bar {
    padding: 8px 14px !important;
    border-bottom: 1px solid rgba(226, 232, 240, 0.7) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    background: rgba(248, 250, 252, 0.6) !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
}

.expenses-desktop-view {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
}

@media (max-width: 899px) {
    .expenses-desktop-view {
        overflow-x: auto !important;
    }
}

#expenses-table {
    width: 100% !important;
    table-layout: fixed !important;
    border-collapse: collapse !important;
}

#expenses-table thead th {
    background: #F8FAFC !important;
    color: #475569 !important;
    font-size: 10.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.4px !important;
    padding: 8px 12px !important;
    border-bottom: 1px solid #E2E8F0 !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
    box-sizing: border-box !important;
}

#expenses-table tbody td {
    padding: 8px 12px !important;
    vertical-align: middle !important;
    border-bottom: 1px solid #F1F5F9 !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}

#expenses-table thead th:last-child,
#expenses-table tbody td:last-child {
    padding-right: 12px !important;
    padding-left: 4px !important;
    text-align: right !important;
    overflow: visible !important;
}

#expenses-table tbody tr:hover {
    background-color: #F8FAFC !important;
}

.expense-date-link {
    font-family: 'JetBrains Mono', monospace !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    color: #2563EB !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    transition: color 0.15s ease !important;
    white-space: nowrap !important;
}

.expense-date-link:hover {
    color: #1D4ED8 !important;
    text-decoration: underline !important;
}

/* Compact Table Action Buttons */
.table-actions-cell {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 4px !important;
    white-space: nowrap !important;
}

.table-actions-cell .btn-table-action {
    width: 28px !important;
    height: 28px !important;
    min-width: 28px !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 7px !important;
    font-size: 11px !important;
    border: 1px solid #E2E8F0 !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
    box-sizing: border-box !important;
}

/* Compact Pagination */
.doxa-table-pagination-outside {
    margin-top: 6px !important;
    margin-bottom: 6px !important;
}

.doxa-table-pagination-outside .pagination,
.doxa-table-pagination-outside ul {
    margin: 0 !important;
    padding: 0 !important;
}

.doxa-table-pagination-outside .page-link {
    padding: 3px 9px !important;
    font-size: 11.5px !important;
    height: 26px !important;
    min-width: 26px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Dark Theme Overrides */
html[data-theme="dark"] .expenses-page-header .form-main-title {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .expenses-page-header .form-subtitle {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .expense-kpi-card {
    background: #1E293B !important;
    border-color: #334155 !important;
}

html[data-theme="dark"] .kpi-meta-label,
html[data-theme="dark"] .kpi-meta-sub {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .doxa-table-container {
    background: #1E293B !important;
    border-color: #334155 !important;
}

html[data-theme="dark"] .expenses-table-header-bar {
    background: rgba(15, 23, 42, 0.6) !important;
    border-bottom-color: #334155 !important;
}

html[data-theme="dark"] #expenses-table thead th {
    background: #0F172A !important;
    color: #94A3B8 !important;
    border-bottom-color: #334155 !important;
}

html[data-theme="dark"] #expenses-table tbody td {
    border-bottom-color: #334155 !important;
    color: #CBD5E1 !important;
}

html[data-theme="dark"] #expenses-table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.03) !important;
}

html[data-theme="dark"] .lead-mobile-card {
    background: #1E293B !important;
    border-color: #334155 !important;
}
</style>
@endsection
