@extends('layouts.admin')

@section('title', 'Quotation Builder')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF;">
            <i class="fa-solid fa-file-signature"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Multi-Business Quotation Engine</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.quotations.create') }}" class="btn-form-submit" style="text-decoration: none !important;">
            <i class="fa-solid fa-plus"></i> New Quotation
        </a>
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.quotations.index') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ request('search') }}" placeholder="Search by quote # or client name...">
        </div>

        <select name="status" class="table-filter-select">
            <option value="">All Statuses</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted to Invoice</option>
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.quotations.index') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>

    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="quotes-table">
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
                        <input type="checkbox" data-col="quote_num" checked>
                        <span>Quote # &amp; Date</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="client" checked>
                        <span>Client / Prospect</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="subtotal" checked>
                        <span>Subtotal (₹)</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="tax" checked>
                        <span>Tax (₹)</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="total" checked>
                        <span>Grand Total (₹)</span>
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
        <table class="doxa-table" id="quotes-table">
            <thead>
                <tr>
                    <th data-col="quote_num">Quote # &amp; Date</th>
                    <th data-col="client">Client / Prospect</th>
                    <th data-col="subtotal">Subtotal (₹)</th>
                    <th data-col="tax">Tax (₹)</th>
                    <th data-col="total">Grand Total (₹)</th>
                    <th data-col="status">Status</th>
                    <th data-col="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotations as $q)
                @php
                    $clientName = $q->client->name ?? $q->lead->name ?? 'Direct Prospect';
                    $initials = strtoupper(substr($clientName, 0, 2));
                @endphp
                <tr>
                    <td data-col="quote_num">
                        <div>
                            <a href="{{ route('admin.quotations.show', $q) }}" style="font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view proposal {{ $q->quotation_number }}">
                                <span>{{ $q->quotation_number }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.7;"></i>
                            </a>
                        </div>
                        <div style="font-size: 11px; color: #64748B; margin-top: 2px;">{{ $q->quotation_date }}</div>
                    </td>
                    <td data-col="client">
                        <div class="table-user-cell">
                            <div class="table-user-avatar avatar-purple-soft">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta">
                                <span class="table-user-name">{{ $clientName }}</span>
                                @if($q->client->company_name ?? $q->lead->company_name ?? false)
                                    <span class="table-user-sub">{{ $q->client->company_name ?? $q->lead->company_name }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td data-col="subtotal" style="font-family: 'JetBrains Mono', monospace; color: #475569;">
                        ₹{{ number_format($q->taxable_amount, 2) }}
                    </td>
                    <td data-col="tax" style="font-family: 'JetBrains Mono', monospace; color: #64748B;">
                        ₹{{ number_format($q->cgst_amount + $q->sgst_amount + $q->igst_amount, 2) }}
                    </td>
                    <td data-col="total" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #10B981;">
                        ₹{{ number_format($q->total_amount, 2) }}
                    </td>
                    <td data-col="status">
                        @if($q->status === 'ACCEPTED' || $q->status === 'CONVERTED_TO_INVOICE')
                            <span class="table-source-pill source-whatsapp"><i class="fa-solid fa-circle-check"></i> {{ $q->status }}</span>
                        @elseif($q->status === 'SENT')
                            <span class="temp-pill-warm"><i class="fa-solid fa-paper-plane"></i> SENT</span>
                        @else
                            <span class="stage-pill-custom">{{ $q->status }}</span>
                        @endif
                    </td>
                    <td data-col="actions">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            <a href="{{ route('admin.quotations.show', $q) }}" class="btn-table-action" title="View Quotation">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.quotations.edit', $q) }}" class="btn-table-action" title="Edit Quotation">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="{{ route('admin.quotations.pdf', $q) }}" target="_blank" class="btn-table-action" title="Download PDF">
                                <i class="fa-solid fa-file-pdf" style="color: #DC2626;"></i>
                            </a>
                            @if($q->status !== 'CONVERTED_TO_INVOICE')
                            <form method="POST" action="{{ route('admin.quotations.convert', $q) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-table-action" title="1-Click Convert to Invoice">
                                    <i class="fa-solid fa-bolt" style="color: #F59E0B;"></i>
                                </button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.quotations.destroy', $q) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete quotation #{{ $q->quotation_number }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Quotation" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No quotations created yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($quotations, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $quotations->links() }}
</div>
@endif
@endsection
