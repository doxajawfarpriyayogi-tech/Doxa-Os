@extends('layouts.admin')

@section('title', 'Domain, Server & AMC Renewals')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EFF6FF; color: #2563EB; border-color: #DBEAFE;">
            <i class="fa-solid fa-server"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Domain, Cloud Server, SSL &amp; AMC Renewal Automation</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <!-- Manage Columns Dropdown -->
        <div class="manage-cols-dropdown-wrap" data-table-id="renewals-table">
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
                        <input type="checkbox" data-col="asset" checked>
                        <span>Asset Name &amp; Provider</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="client" checked>
                        <span>Client</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="type" checked>
                        <span>Type</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="expiry" checked>
                        <span>Expiry Date &amp; Status</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="price" checked>
                        <span>Renewal Price (₹)</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="actions" checked>
                        <span>Action</span>
                    </label>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.renewals.scan') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-form-submit" style="background: #2563EB; border-color: #1D4ED8;">
                <i class="fa-solid fa-radar"></i> Run Renewal Scanner
            </button>
        </form>
    </div>
</div>

<!-- 3 Top KPI Cards -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 22px;">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <div>
            <div class="kpi-info-label">Total Tracked Assets</div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $assets->count() }}</div>
            <div class="kpi-info-sub">Active subscriptions</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div>
            <div class="kpi-info-label">Expiring within 30 Days</div>
            <div class="kpi-info-value" style="color: #F59E0B;">{{ $expiring30Days }}</div>
            <div class="kpi-info-sub">Upcoming renewals</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-red">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <div class="kpi-info-label">Expired / Overdue</div>
            <div class="kpi-info-value" style="color: #EF4444;">{{ $expiredCount }}</div>
            <div class="kpi-info-sub">Needs immediate action</div>
        </div>
    </div>
</div>

<!-- Register New Asset Form Card -->
<div class="form-glass-card" style="margin-bottom: 24px;">
    <div class="form-card-header">
        <div class="form-card-icon" style="background: #ECFDF5; color: #10B981;">
            <i class="fa-solid fa-plus"></i>
        </div>
        <h3 class="form-card-title">Register New Maintenance Asset / Client Subscription</h3>
    </div>
    <div class="form-card-body">
        <form method="POST" action="{{ route('admin.renewals.store') }}">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Client <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select name="client_id" class="form-select-custom no-icon" required>
                            <option value="">-- Select Client --</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? $c->client_code }})</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Asset Type <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select name="asset_type" class="form-select-custom no-icon" required>
                            <option value="DOMAIN">🌐 Domain Name</option>
                            <option value="HOSTING">☁️ Cloud / VPS Server (AWS/DO)</option>
                            <option value="SSL">🔒 SSL Certificate</option>
                            <option value="AMC">🛠️ Annual Maintenance (AMC)</option>
                            <option value="SAAS_SUBSCRIPTION">📦 Third-Party SaaS / API</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Asset Name / URL <span class="required-star">*</span></label>
                    <input type="text" name="name" class="form-control-custom no-icon" placeholder="e.g. clientdomain.com or AWS EC2" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Provider <span class="required-star">*</span></label>
                    <input type="text" name="provider" class="form-control-custom no-icon" placeholder="AWS, GoDaddy, Namecheap..." required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control-custom no-icon" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Expiry Date <span class="required-star">*</span></label>
                    <input type="date" name="expiry_date" class="form-control-custom no-icon" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Cost Price (₹)</label>
                    <input type="number" step="0.01" name="cost_price" class="form-control-custom no-icon font-mono" value="0">
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Renewal Billing Amount (₹) <span class="required-star">*</span></label>
                    <input type="number" step="0.01" name="renewal_billing_amount" class="form-control-custom no-icon font-mono" placeholder="e.g. 15000" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-form-submit" style="background: #10B981; border-color: #059669;">
                    <i class="fa-solid fa-plus"></i> Register Asset
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Assets Inventory Table -->
<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="renewals-table">
            <thead>
                <tr>
                    <th data-col="asset">Asset Name &amp; Provider</th>
                    <th data-col="client">Client</th>
                    <th data-col="type">Type</th>
                    <th data-col="expiry">Expiry Date &amp; Status</th>
                    <th data-col="price">Renewal Price (₹)</th>
                    <th data-col="actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                @php
                    $daysLeft = $asset->expiry_date ? \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($asset->expiry_date), false) : 999;
                    $isPast = $asset->expiry_date && \Carbon\Carbon::parse($asset->expiry_date)->isPast();
                @endphp
                <tr>
                    <td data-col="asset">
                        <strong style="color: #0F172A; font-size: 13.5px;">{{ $asset->name }}</strong>
                        <div style="font-size: 11.5px; color: #64748B;">Provider: {{ $asset->provider }}</div>
                    </td>
                    <td data-col="client">
                        <span style="color: #2563EB; font-weight: 600;">{{ $asset->client->name ?? 'N/A' }}</span>
                    </td>
                    <td data-col="type">
                        <span class="stage-pill-custom">{{ $asset->asset_type }}</span>
                    </td>
                    <td data-col="expiry">
                        <div style="font-family: 'JetBrains Mono', monospace; font-size: 12.5px; font-weight: 700; color: {{ $isPast ? '#EF4444' : ($daysLeft <= 15 ? '#F59E0B' : '#10B981') }};">
                            {{ \Carbon\Carbon::parse($asset->expiry_date)->format('M d, Y') }}
                        </div>
                        <div style="font-size: 11px; margin-top: 2px;">
                            @if($isPast)
                                <span class="temp-pill-hot">EXPIRED</span>
                            @elseif($daysLeft <= 15)
                                <span class="temp-pill-warm">Expires in {{ $daysLeft }} days</span>
                            @else
                                <span style="color: #64748B;">{{ $daysLeft }} days remaining</span>
                            @endif
                        </div>
                    </td>
                    <td data-col="price" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #10B981;">
                        ₹{{ number_format($asset->renewal_billing_amount, 2) }}
                    </td>
                    <td data-col="actions">
                        <form method="POST" action="{{ route('admin.renewals.invoice', $asset) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-table-dial" title="Generate Tax Invoice">
                                <i class="fa-solid fa-file-invoice-dollar" style="color: #6366F1;"></i> Invoice Client
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No maintenance assets registered yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($assets, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $assets->links() }}
</div>
@endif
@endsection
