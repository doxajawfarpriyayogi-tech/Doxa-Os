@extends('layouts.admin')

@section('title', 'Petty Cash & Net Profit')

@section('content')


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
    <button type="button" onclick="openAddExpenseModal()" class="btn-dark-pill expense-header-btn" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35); align-self: flex-end; margin-left: auto; width: auto; padding: 6px 14px; font-size: 12px; min-height: 32px;">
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

    <div class="table-responsive-wrapper expenses-desktop-view">
        <table class="doxa-table" id="expenses-table">
            <thead>
                <tr>
                    <th data-col="date" style="width: 14%;">DATE</th>
                    <th data-col="category" style="width: 18%;">CATEGORY</th>
                    <th data-col="amount" style="width: 15%;">AMOUNT (₹)</th>
                    <th data-col="mode" style="width: 13%;">MODE</th>
                    <th data-col="description" style="width: 20%;">DESCRIPTION</th>
                    <th data-col="added_by" style="width: 10%;">ADDED BY</th>
                    <th data-col="actions" style="width: 10%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                <tr>
                    <td data-col="date" style="font-family: 'JetBrains Mono', monospace; color: #475569; font-size: 12px;">
                        <a href="javascript:void(0)" 
                           data-expense="{{ htmlspecialchars(json_encode($exp->load(['category', 'addedByUser'])), ENT_QUOTES, 'UTF-8') }}"
                           onclick="openViewExpenseModalFromElem(this)" 
                           style="font-weight: 700; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" 
                           title="View Expense Details">
                            <span>{{ $exp->entry_date ? (is_string($exp->entry_date) && str_contains($exp->entry_date, 'T') ? explode('T', $exp->entry_date)[0] : $exp->entry_date) : 'N/A' }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px; opacity: 0.7;"></i>
                        </a>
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
                    <td data-col="added_by" style="color: #64748B; font-weight: 600;">
                        {{ $exp->addedByUser->name }}
                    </td>
                    <td data-col="actions" style="text-align: right;">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            @if($exp->bill_proof)
                            <a href="{{ asset('storage/' . $exp->bill_proof) }}" target="_blank" class="btn-table-action" title="View Bill Proof" style="color: #6366F1;">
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

    <!-- Mobile Expense Cards (Zero Overlap & Zero Cut-Off) -->
    <div class="expenses-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px;">
        @forelse($expenses as $exp)
        <div class="lead-mobile-card" style="padding: 14px; border-radius: 12px; background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            <!-- Top: Category, Date & Amount -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                <div>
                    <span class="badge-pill badge-pill-blue" style="font-size: 11px; font-weight: 700;">
                        {{ $exp->category->name }}
                    </span>
                    <div style="font-size: 11px; color: #64748B; margin-top: 4px; font-family: 'JetBrains Mono', monospace;">
                        {{ $exp->entry_date }}
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #EF4444; font-size: 15px;">
                        ₹{{ number_format($exp->amount, 2) }}
                    </div>
                    <span class="stage-pill-custom" style="font-size: 10px; padding: 2px 7px; margin-top: 3px; display: inline-block;">
                        {{ $exp->payment_mode }}
                    </span>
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
                    By: <strong style="color: #334155;">{{ $exp->addedByUser->name }}</strong>
                </div>
                <div style="display: flex; align-items: center; gap: 6px;">
                    @if($exp->bill_proof)
                    <a href="{{ asset('storage/' . $exp->bill_proof) }}" target="_blank" class="btn-table-action" title="View Bill Proof" style="color: #6366F1; font-size: 11px; padding: 4px 8px; height: 28px; width: auto; gap: 4px; display: inline-flex; align-items: center;">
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
        if (typeof d === 'string' && d.includes('T')) d = d.split('T')[0];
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
            proofLink.href = '/storage/' + proofFile;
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
@endsection
