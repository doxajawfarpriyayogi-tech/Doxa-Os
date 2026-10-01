@extends('layouts.admin')

@section('title', 'Domain, Server & AMC Renewals')

@section('content')
<style>
/* Zero Horizontal Scroll Enforcement */
.content-body, .main-wrapper, .app-container {
    overflow-x: hidden !important;
    max-width: 100vw !important;
}
.doxa-table-container {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
    box-sizing: border-box !important;
}
.table-responsive-wrapper {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
    scrollbar-width: none !important;
}
.table-responsive-wrapper::-webkit-scrollbar {
    display: none !important;
}

.renewals-table {
    width: 100% !important;
    table-layout: fixed !important;
    border-collapse: collapse !important;
}
.renewals-table th, .renewals-table td {
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    padding: 12px 14px !important;
    vertical-align: middle !important;
}
.renewals-table th {
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.05em !important;
    color: #64748B !important;
    background: #F8FAFC !important;
    border-bottom: 1px solid #E2E8F0 !important;
    text-transform: uppercase !important;
}
.renewals-table td {
    font-size: 12.5px !important;
    border-bottom: 1px solid #F1F5F9 !important;
    color: #334155 !important;
}
.renewals-table tr:hover td {
    background: rgba(248, 250, 252, 0.8) !important;
}

/* Modal Form Styles */
.form-label-custom {
    font-size: 11.5px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    margin-bottom: 4px !important;
    letter-spacing: 0.02em;
    display: block;
}
.form-select-custom, .form-control-custom {
    width: 100% !important;
    font-size: 12.5px !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 8px !important;
    padding: 8px 12px !important;
    background: #FFFFFF !important;
    color: #0F172A !important;
    outline: none !important;
    box-sizing: border-box !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
}
.form-select-custom:focus, .form-control-custom:focus {
    border-color: #2563EB !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
}
</style>

<!-- Page Header -->
<div class="form-page-header" style="margin-bottom: 22px;">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12); flex-shrink: 0;">
            <i class="fa-solid fa-server"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Domain, Cloud Server, SSL &amp; AMC Renewal Automation
            </h1>
            <p style="color: #64748B; font-size: 12.5px; margin: 3px 0 0 0;">
                Track domain expirations, cloud servers, SSL certificates, and client AMC subscriptions
            </p>
        </div>
    </div>
    <div class="form-header-actions" style="display: flex; align-items: center; gap: 10px;">
        <!-- Manage Columns Dropdown -->
        <div class="manage-cols-dropdown-wrap" data-table-id="renewals-table">
            <button type="button" class="btn-manage-cols" style="padding: 9px 14px; font-size: 12.5px;">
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

        <!-- Run Scanner Form -->
        <form method="POST" action="{{ route('admin.renewals.scan') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-form-submit" style="background: #FFFFFF; color: #2563EB; border: 1px solid #DBEAFE; padding: 9px 16px; font-size: 12.5px; font-weight: 600; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.08);">
                <i class="fa-solid fa-radar"></i> Run Scanner
            </button>
        </form>

        <!-- Register New Asset Action Button (Opens Modal) -->
        <button type="button" onclick="openRegisterAssetModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; padding: 10px 18px; font-size: 13px; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28); transition: all 0.2s ease; flex-shrink: 0; white-space: nowrap;">
            <i class="fa-solid fa-plus"></i> Register Asset
        </button>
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
            <div class="kpi-info-value" style="color: #2563EB;">{{ $assets->total() ?? count($assets) }}</div>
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

<!-- Assets Inventory Table -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-server" style="color: #2563EB;"></i> Maintenance &amp; Renewal Assets
            </h3>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $assets->total() ?? count($assets) }} Assets
            </span>
        </div>
        <div style="font-size: 12px; color: #64748B;">
            Live tracking of domain, hosting, and client AMC contracts
        </div>
    </div>

    <div class="table-responsive-wrapper">
        <table class="renewals-table" id="renewals-table">
            <thead>
                <tr>
                    <th data-col="asset" style="width: 27%;">Asset Name &amp; Provider</th>
                    <th data-col="client" style="width: 18%;">Client</th>
                    <th data-col="type" style="width: 13%;">Type</th>
                    <th data-col="expiry" style="width: 18%;">Expiry Date &amp; Status</th>
                    <th data-col="price" style="width: 12%;">Renewal Price (₹)</th>
                    <th data-col="actions" style="width: 12%; text-align: right;">Action</th>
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
                        <strong style="color: #0F172A; font-size: 13px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $asset->name }}</strong>
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">Provider: {{ $asset->provider }}</div>
                    </td>
                    <td data-col="client">
                        <span style="color: #2563EB; font-weight: 600; font-size: 12.5px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $asset->client->name ?? 'N/A' }}</span>
                    </td>
                    <td data-col="type">
                        <span class="stage-pill-custom" style="font-size: 11px;">{{ $asset->asset_type }}</span>
                    </td>
                    <td data-col="expiry">
                        <div style="font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 700; color: {{ $isPast ? '#EF4444' : ($daysLeft <= 15 ? '#F59E0B' : '#10B981') }};">
                            {{ \Carbon\Carbon::parse($asset->expiry_date)->format('M d, Y') }}
                        </div>
                        <div style="font-size: 11px; margin-top: 2px;">
                            @if($isPast)
                                <span class="temp-pill-hot" style="font-size: 10px; padding: 2px 7px;">EXPIRED</span>
                            @elseif($daysLeft <= 15)
                                <span class="temp-pill-warm" style="font-size: 10px; padding: 2px 7px;">Expires in {{ $daysLeft }} days</span>
                            @else
                                <span style="color: #64748B;">{{ $daysLeft }} days remaining</span>
                            @endif
                        </div>
                    </td>
                    <td data-col="price" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #10B981; font-size: 13px;">
                        ₹{{ number_format($asset->renewal_billing_amount, 2) }}
                    </td>
                    <td data-col="actions" style="text-align: right;">
                        <form method="POST" action="{{ route('admin.renewals.invoice', $asset) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-table-dial" title="Generate Tax Invoice" style="padding: 5px 10px; font-size: 11.5px;">
                                <i class="fa-solid fa-file-invoice-dollar" style="color: #2563EB;"></i> Invoice
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row" style="text-align: center; padding: 40px 20px;">
                        <i class="fa-regular fa-folder-open" style="font-size: 32px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        <span style="font-size: 13.5px; font-weight: 600; color: #64748B;">No maintenance assets registered yet.</span>
                        <div style="margin-top: 10px;">
                            <button type="button" onclick="openRegisterAssetModal()" style="font-size: 12px; color: #2563EB; background: none; border: none; font-weight: 700; cursor: pointer; text-decoration: underline;">
                                + Register your first asset now
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($assets, 'links'))
<div class="doxa-table-pagination-outside" style="margin-bottom: 24px;">
    {{ $assets->links() }}
</div>
@endif

<!-- ============================================================ -->
<!-- REGISTER ASSET MODAL (Popup Form)                           -->
<!-- ============================================================ -->
<div id="registerAssetModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 620px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <!-- Modal Header -->
        <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #2563EB; border: 1px solid #DBEAFE; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-server"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Register New Maintenance Asset</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Add domain, cloud server, SSL or client AMC subscription</p>
                </div>
            </div>
            <button type="button" onclick="closeRegisterAssetModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form method="POST" action="{{ route('admin.renewals.store') }}" style="padding: 22px 24px; max-height: 80vh; overflow-y: auto;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <!-- Row 1: Client & Asset Type -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Client <span style="color: #EF4444;">*</span></label>
                        <select name="client_id" class="form-select-custom" required>
                            <option value="">-- Select Client --</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? $c->client_code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Asset Type <span style="color: #EF4444;">*</span></label>
                        <select name="asset_type" class="form-select-custom" required>
                            <option value="DOMAIN">🌐 Domain Name</option>
                            <option value="HOSTING">☁️ Cloud / VPS Server (AWS/DO)</option>
                            <option value="SSL">🔒 SSL Certificate</option>
                            <option value="AMC">🛠️ Annual Maintenance (AMC)</option>
                            <option value="SAAS_SUBSCRIPTION">📦 Third-Party SaaS / API</option>
                        </select>
                    </div>
                </div>

                <!-- Row 2: Asset Name / URL & Provider -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Asset Name / URL <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="name" class="form-control-custom" placeholder="e.g. clientdomain.com or AWS EC2" required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Provider <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="provider" class="form-control-custom" placeholder="AWS, GoDaddy, Namecheap..." required>
                    </div>
                </div>

                <!-- Row 3: Purchase Date & Expiry Date -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Purchase Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="purchase_date" class="form-control-custom font-mono" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Expiry Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="expiry_date" class="form-control-custom font-mono" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                    </div>
                </div>

                <!-- Row 4: Cost Price & Renewal Billing Amount -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Cost Price (₹)</label>
                        <input type="number" step="0.01" name="cost_price" class="form-control-custom font-mono" value="0">
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Renewal Billing Amount (₹) <span style="color: #EF4444;">*</span></label>
                        <input type="number" step="0.01" name="renewal_billing_amount" class="form-control-custom font-mono" placeholder="e.g. 15000" required>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeRegisterAssetModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer; font-size: 12.5px;">
                    Cancel
                </button>
                <button type="submit" class="btn-dark-pill" style="padding: 10px 22px; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28); font-size: 12.5px;">
                    <i class="fa-solid fa-plus"></i> Register Asset
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRegisterAssetModal() {
    const modal = document.getElementById('registerAssetModal');
    if (modal) modal.style.display = 'flex';
}

function closeRegisterAssetModal() {
    const modal = document.getElementById('registerAssetModal');
    if (modal) modal.style.display = 'none';
}

// Close modal on outside click
window.addEventListener('click', function(e) {
    const modal = document.getElementById('registerAssetModal');
    if (e.target === modal) closeRegisterAssetModal();
});

// Close modal on Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeRegisterAssetModal();
});
</script>
@endsection
