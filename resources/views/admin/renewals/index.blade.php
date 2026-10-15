@extends('layouts.admin')

@section('title', 'Domain, Server & AMC Renewals')

@section('content')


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
                        <div>
                            <a href="javascript:void(0)" onclick="openViewAssetModal({{ json_encode($asset->load('client')) }})" style="color: #0F172A; font-size: 13.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%;" onmouseover="this.style.color='#2563EB'" onmouseout="this.style.color='#0F172A'" title="Click to view asset details">
                                <span>{{ $asset->name }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: #2563EB; opacity: 0.7; flex-shrink: 0;"></i>
                            </a>
                        </div>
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
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            <button type="button" onclick="openViewAssetModal({{ json_encode($asset->load('client')) }})" class="btn-table-action" title="View Asset Details">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button type="button" onclick="openEditAssetModal({{ json_encode($asset) }})" class="btn-table-action" title="Edit Asset">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.renewals.invoice', $asset) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-table-action" title="Generate Tax Invoice" style="color: #2563EB;">
                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.renewals.destroy', $asset) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete asset \'{{ addslashes($asset->name) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Asset" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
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

function openViewAssetModal(asset) {
    if (!asset) return;
    document.getElementById('view_asset_name').innerText = asset.name || 'Maintenance Asset';
    document.getElementById('view_asset_provider').innerText = asset.provider || 'N/A';
    document.getElementById('view_asset_type').innerText = asset.asset_type || 'N/A';
    document.getElementById('view_asset_client').innerText = asset.client ? asset.client.name : 'Internal / System';
    document.getElementById('view_asset_expiry').innerText = asset.expiry_date ? asset.expiry_date.split('T')[0] : 'No Expiry';
    document.getElementById('view_asset_status').innerText = asset.status || 'ACTIVE';
    document.getElementById('view_asset_billing').innerText = '₹' + Number(asset.renewal_billing_amount || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('view_asset_cost').innerText = '₹' + Number(asset.cost_price || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});

    const modal = document.getElementById('viewAssetModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeViewAssetModal() {
    const modal = document.getElementById('viewAssetModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openEditAssetModal(asset) {
    if (!asset) return;
    document.getElementById('editAssetForm').action = `/admin/renewals/${asset.id}`;
    document.getElementById('edit_asset_name').value = asset.name || '';
    document.getElementById('edit_asset_provider').value = asset.provider || '';
    document.getElementById('edit_asset_type').value = asset.asset_type || 'DOMAIN';
    document.getElementById('edit_asset_expiry').value = asset.expiry_date ? asset.expiry_date.split('T')[0] : '';
    document.getElementById('edit_asset_status').value = asset.status || 'ACTIVE';
    document.getElementById('edit_asset_billing').value = asset.renewal_billing_amount || 0;
    document.getElementById('edit_asset_cost').value = asset.cost_price || 0;

    const modal = document.getElementById('editAssetModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeEditAssetModal() {
    const modal = document.getElementById('editAssetModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Close modal on outside click
window.addEventListener('click', function(e) {
    const regModal = document.getElementById('registerAssetModal');
    const viewModal = document.getElementById('viewAssetModal');
    const editModal = document.getElementById('editAssetModal');
    if (e.target === regModal) closeRegisterAssetModal();
    if (e.target === viewModal) closeViewAssetModal();
    if (e.target === editModal) closeEditAssetModal();
});

// Close modal on Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRegisterAssetModal();
        closeViewAssetModal();
        closeEditAssetModal();
    }
});
</script>

<!-- MODAL: View Asset Details -->
<div id="viewAssetModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; max-width: 580px; width: 100%; padding: 24px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #F1F5F9; padding-bottom: 14px; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(37, 99, 235, 0.1); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-server"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Maintenance Asset Overview</h3>
                    <span id="view_asset_status" style="font-size: 11px; font-weight: 700; color: #10B981;">STATUS</span>
                </div>
            </div>
            <button type="button" onclick="closeViewAssetModal()" style="background: none; border: none; font-size: 20px; color: #94A3B8; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 14px;">
            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Asset Name</label>
                <div id="view_asset_name" style="font-size: 15px; font-weight: 700; color: #0F172A; margin-top: 2px;"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Client:</span>
                    <strong id="view_asset_client" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
                <div>
                    <span style="font-size: 11px; color: #64748B;">Provider:</span>
                    <strong id="view_asset_provider" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;"></strong>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Type:</span>
                    <strong id="view_asset_type" style="font-size: 12.5px; color: #6366F1; display: block; margin-top: 2px;"></strong>
                </div>
                <div>
                    <span style="font-size: 11px; color: #64748B;">Expiry Date:</span>
                    <strong id="view_asset_expiry" style="font-size: 12.5px; color: #EF4444; display: block; margin-top: 2px;"></strong>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Renewal Billing:</span>
                    <strong id="view_asset_billing" style="font-size: 14px; color: #10B981; font-family: monospace; display: block; margin-top: 2px;"></strong>
                </div>
                <div>
                    <span style="font-size: 11px; color: #64748B;">Cost Price:</span>
                    <strong id="view_asset_cost" style="font-size: 14px; color: #64748B; font-family: monospace; display: block; margin-top: 2px;"></strong>
                </div>
            </div>
        </div>

        <div style="margin-top: 18px; display: flex; justify-content: flex-end;">
            <button type="button" onclick="closeViewAssetModal()" class="btn-dark-pill" style="background: #F1F5F9; color: #334155; border: 1px solid #CBD5E1; cursor: pointer; padding: 7px 18px; border-radius: 8px; font-weight: 700; font-size: 12.5px;">Close</button>
        </div>
    </div>
</div>

<!-- MODAL: Edit Asset Details -->
<div id="editAssetModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 600px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden;">
        <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Edit Maintenance Asset</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Update asset credentials, renewal timeline and rates</p>
                </div>
            </div>
            <button type="button" onclick="closeEditAssetModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editAssetForm" method="POST" action="" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Asset Name / Domain <span style="color: #EF4444;">*</span></label>
                    <input type="text" id="edit_asset_name" name="name" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Type <span style="color: #EF4444;">*</span></label>
                        <select id="edit_asset_type" name="asset_type" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px; background: #FFF;">
                            <option value="DOMAIN">Domain Name</option>
                            <option value="HOSTING">Web Hosting</option>
                            <option value="SSL">SSL Certificate</option>
                            <option value="AMC">Annual Maintenance Contract (AMC)</option>
                            <option value="SAAS_SUBSCRIPTION">SaaS Subscription</option>
                            <option value="OTHER">Other Cloud Asset</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Provider</label>
                        <input type="text" id="edit_asset_provider" name="provider" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Expiry Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" id="edit_asset_expiry" name="expiry_date" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                    </div>
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Status <span style="color: #EF4444;">*</span></label>
                        <select id="edit_asset_status" name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px; background: #FFF;">
                            <option value="ACTIVE">ACTIVE</option>
                            <option value="EXPIRING_SOON">EXPIRING_SOON</option>
                            <option value="EXPIRED">EXPIRED</option>
                            <option value="CANCELLED">CANCELLED</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Renewal Billing (₹) <span style="color: #EF4444;">*</span></label>
                        <input type="number" step="0.01" id="edit_asset_billing" name="renewal_billing_amount" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                    </div>
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">Cost Price (₹)</label>
                        <input type="number" step="0.01" id="edit_asset_cost" name="cost_price" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeEditAssetModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer; font-size: 12.5px;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="padding: 10px 22px; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; font-weight: 700; border-radius: 10px; cursor: pointer; font-size: 12.5px;">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
