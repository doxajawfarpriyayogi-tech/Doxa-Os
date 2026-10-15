@extends('layouts.admin')

@section('title', 'GST Tax Invoices')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #ECFDF5; color: #10B981; border-color: #D1FAE5;">
            <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">GST Tax Invoices &amp; Partial Billing</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.invoices.create') }}" class="btn-form-submit" style="text-decoration: none !important;">
            <i class="fa-solid fa-plus"></i> New Tax Invoice
        </a>
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.invoices.index') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ request('search') }}" placeholder="Search by invoice # or client name...">
        </div>

        <select name="status" class="table-filter-select">
            <option value="">All Statuses</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.invoices.index') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>

    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="invoices-table">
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
                        <input type="checkbox" data-col="inv_number" checked>
                        <span>Invoice # &amp; Date</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="client" checked>
                        <span>Client</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="due_date" checked>
                        <span>Due Date</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="total" checked>
                        <span>Total (₹)</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="paid" checked>
                        <span>Paid (₹)</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="balance" checked>
                        <span>Balance (₹)</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="status" checked>
                        <span>Status</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="actions" checked>
                        <span>Actions</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="invoices-table">
            <thead>
                <tr>
                    <th data-col="inv_number">Invoice # &amp; Date</th>
                    <th data-col="client">Client</th>
                    <th data-col="due_date">Due Date</th>
                    <th data-col="total">Total (₹)</th>
                    <th data-col="paid">Paid (₹)</th>
                    <th data-col="balance">Balance (₹)</th>
                    <th data-col="status">Status</th>
                    <th data-col="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                @php
                    $initials = strtoupper(substr($inv->client->name ?? 'CL', 0, 2));
                @endphp
                <tr>
                    <td data-col="inv_number">
                        <div>
                            <a href="{{ route('admin.invoices.show', $inv) }}" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view invoice {{ $inv->invoice_number }}">
                                <span>{{ $inv->invoice_number }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.7;"></i>
                            </a>
                        </div>
                        <div style="font-size: 11px; color: #64748B;">{{ $inv->invoice_date }}</div>
                    </td>
                    <td data-col="client">
                        <div class="table-user-cell">
                            <div class="table-user-avatar avatar-blue-soft">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta">
                                <span class="table-user-name">{{ $inv->client->name ?? 'Client' }}</span>
                                @if(isset($inv->client->company_name))
                                    <span class="table-user-sub">{{ $inv->client->company_name }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td data-col="due_date" style="font-family: 'JetBrains Mono', monospace; color: #475569;">
                        {{ $inv->due_date }}
                    </td>
                    <td data-col="total" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0F172A;">
                        ₹{{ number_format($inv->total_amount, 2) }}
                    </td>
                    <td data-col="paid" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #10B981;">
                        ₹{{ number_format($inv->paid_amount, 2) }}
                    </td>
                    <td data-col="balance" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #EF4444;">
                        ₹{{ number_format($inv->pending_balance, 2) }}
                    </td>
                    <td data-col="status">
                        @if($inv->status === 'PAID')
                            <span class="table-source-pill source-whatsapp"><i class="fa-solid fa-circle-check"></i> PAID</span>
                        @elseif($inv->status === 'PARTIALLY_PAID')
                            <span class="temp-pill-warm"><i class="fa-solid fa-hourglass-half"></i> PARTIAL</span>
                        @else
                            <span class="temp-pill-hot"><i class="fa-solid fa-circle-exclamation"></i> UNPAID</span>
                        @endif
                    </td>
                    <td data-col="actions">
                        <div class="table-actions-cell">
                            <a href="{{ route('admin.invoices.show', $inv) }}" class="btn-table-action" title="View Invoice">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.invoices.edit', $inv) }}" class="btn-table-action" title="Edit & Adjust Invoice">
                                <i class="fa-solid fa-pen-to-square" style="color: #4F46E5;"></i>
                            </a>
                            <a href="{{ route('admin.invoices.pdf', $inv) }}" target="_blank" class="btn-table-action" title="Download PDF">
                                <i class="fa-solid fa-file-pdf" style="color: #DC2626;"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.invoices.destroy', $inv) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete invoice #{{ $inv->invoice_number }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Invoice" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No invoices found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($invoices, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $invoices->links() }}
</div>
@endif
@endsection
