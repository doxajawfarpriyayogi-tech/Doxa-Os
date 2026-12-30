@extends('layouts.admin')

@section('title', 'Maintenance Assets & AMC Renewals Report')

@section('content')
<div class="animate-fade-in">
    <!-- Page Header -->
    <div class="form-page-header" style="margin-bottom: 20px;">
        <div class="form-header-left">
            <div class="page-title-icon" style="background: #F0FDF4; color: #16A34A; border-color: #BBF7D0;">
                <i class="fa-solid fa-arrows-rotate"></i>
            </div>
            <div class="form-title-wrap">
                <h1 class="form-main-title">Maintenance Assets &amp; AMC Renewals Report</h1>
                <p style="font-size: 12.5px; color: #64748B; margin: 2px 0 0 0;">
                    Annual maintenance contracts (AMC), domain, server hosting &amp; SSL lifecycle financial portfolio.
                </p>
            </div>
        </div>

        <div class="form-header-actions" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <a href="{{ route('admin.renewals.index') }}" class="btn btn-secondary" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; border-radius: 8px;">
                <i class="fa-solid fa-list-check"></i> Manage Assets
            </a>

            <button type="button" class="btn btn-dark" onclick="window.print()" style="height: 38px; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; background: #0F172A; border: none; padding: 0 14px; border-radius: 8px; color: #fff;">
                <i class="fa-solid fa-print"></i> Print Report
            </button>
        </div>
    </div>

    <!-- 4 KPI Metrics Grid -->
    <div class="crm-kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 22px;">
        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-green">
                <i class="fa-solid fa-sack-dollar"></i>
            </div>
            <div>
                <div class="kpi-info-label">Total Renewal Billing Revenue</div>
                <div class="kpi-info-value font-mono" style="color: #10B981;">₹{{ number_format($totalBillingVolume, 2) }}</div>
                <div class="kpi-info-sub">Total receivable AMC &amp; renewal fees</div>
            </div>
        </div>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box kpi-avatar-blue">
                <i class="fa-solid fa-coins"></i>
            </div>
            <div>
                <div class="kpi-info-label">Cost Outflow (Procurement)</div>
                <div class="kpi-info-value font-mono" style="color: #2563EB;">₹{{ number_format($totalCostOutflow, 2) }}</div>
                <div class="kpi-info-sub">Direct server/vendor provider expenses</div>
            </div>
        </div>

        <div class="crm-kpi-card">
            <div class="kpi-avatar-box" style="background: #F3E8FF; color: #9333EA;">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div>
                <div class="kpi-info-label">Net Maintenance Margin</div>
                <div class="kpi-info-value font-mono" style="color: #9333EA;">₹{{ number_format($netMargin, 2) }}</div>
                <div class="kpi-info-sub">Gross margin on AMC &amp; renewals</div>
            </div>
        </div>

        <a href="{{ route('admin.renewals.report', array_merge(request()->except(['status', 'page']), ['status' => $status === 'EXPIRING_SOON' ? null : 'EXPIRING_SOON'])) }}"
           class="crm-kpi-card"
           style="text-decoration: none; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); border: 2px solid {{ $status === 'EXPIRING_SOON' ? '#F59E0B' : 'transparent' }}; background: {{ $status === 'EXPIRING_SOON' ? '#FFFBEB' : '#FFFFFF' }};"
           title="Click to filter assets expiring within 30 days">
            <div class="kpi-avatar-box kpi-avatar-orange">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <div class="kpi-info-label">Expiring in 30 Days</div>
                <div class="kpi-info-value font-mono" style="color: #F59E0B;">{{ $expiring30Days }} Assets</div>
                <div class="kpi-info-sub">{{ $expiredCount }} already expired &bull; <span style="text-decoration: underline; font-weight: 600;">{{ $status === 'EXPIRING_SOON' ? 'Click to clear' : 'Click to filter' }}</span></div>
            </div>
        </a>
    </div>

    <!-- Table Search, Filter & Toolbar (Matching Leads & CRM Design) -->
    <form method="GET" action="{{ route('admin.renewals.report') }}" class="doxa-table-toolbar" style="margin-bottom: 20px;">
        <div class="table-toolbar-left">
            <!-- Search Box -->
            <div class="table-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="assetLiveSearch" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search asset, client, domain, provider..." autocomplete="off">
            </div>

            <!-- Asset Type Filter -->
            <select name="asset_type" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Asset Types</option>
                <option value="AMC" {{ $assetType === 'AMC' ? 'selected' : '' }}>AMC (Maintenance)</option>
                <option value="DOMAIN" {{ $assetType === 'DOMAIN' ? 'selected' : '' }}>Domain Name</option>
                <option value="HOSTING" {{ $assetType === 'HOSTING' ? 'selected' : '' }}>Cloud Hosting</option>
                <option value="SSL" {{ $assetType === 'SSL' ? 'selected' : '' }}>SSL Certificate</option>
                <option value="SAAS_SUBSCRIPTION" {{ $assetType === 'SAAS_SUBSCRIPTION' ? 'selected' : '' }}>SaaS Subscription</option>
            </select>

            <!-- Status Filter -->
            <select name="status" class="table-filter-select" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="ACTIVE" {{ $status === 'ACTIVE' ? 'selected' : '' }}>🟢 Active</option>
                <option value="EXPIRING_SOON" {{ $status === 'EXPIRING_SOON' ? 'selected' : '' }}>🟡 Expiring Soon</option>
                <option value="EXPIRED" {{ $status === 'EXPIRED' ? 'selected' : '' }}>🔴 Expired</option>
                <option value="RENEWED" {{ $status === 'RENEWED' ? 'selected' : '' }}>🔵 Renewed</option>
            </select>

            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if($search || $assetType || $status)
                <a href="{{ route('admin.renewals.report') }}" class="btn-table-reset" title="Reset all filters">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </div>

        <div class="table-toolbar-right" style="display: flex; gap: 10px; align-items: center;">
            @if($status || $assetType)
                <span style="font-size: 11.5px; font-weight: 700; color: #475569; background: #F1F5F9; padding: 5px 11px; border-radius: 7px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #E2E8F0;">
                    <span>Filtered: <strong style="color: #0F172A;">{{ $status ?: $assetType }}</strong></span>
                    <a href="{{ route('admin.renewals.report', array_merge(request()->except(['status', 'asset_type', 'page']))) }}" title="Clear filter" style="color: #EF4444; text-decoration: none; font-size: 14px; font-weight: 900; line-height: 1;">&times;</a>
                </span>
            @endif

            <span style="background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 3px rgba(79, 70, 229, 0.1);">
                <i class="fa-solid fa-server" style="font-size: 11px;"></i>
                <span>{{ $assets->total() }} Assets</span>
            </span>
        </div>
    </form>

    <!-- Table Container -->
    <div class="doxa-table-container">
        <div style="padding: 14px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
            <h3 style="font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-server" style="color: #10B981;"></i>
                <span>Maintenance &amp; Renewal Assets Portfolio</span>
            </h3>
        </div>

        <div class="table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
            <table class="doxa-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 25%;">ASSET &amp; PROVIDER</th>
                        <th style="width: 20%;">BILLED CLIENT</th>
                        <th style="width: 12%; text-align: center;">TYPE</th>
                        <th style="width: 13%; text-align: center;">EXPIRY TIMELINE</th>
                        <th style="width: 10%; text-align: right;">COST (₹)</th>
                        <th style="width: 10%; text-align: right;">BILLING (₹)</th>
                        <th style="width: 10%; text-align: right;">MARGIN (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $ast)
                    @php
                        $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($ast->expiry_date), false);
                        $isExpired = $daysLeft < 0;
                        $margin = max(0, $ast->renewal_billing_amount - $ast->cost_price);
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: #0F172A;">{{ $ast->name }}</div>
                            <div style="font-size: 11.5px; color: #64748B;">Provider: <strong>{{ $ast->provider }}</strong></div>
                        </td>

                        <td>
                            <div style="font-weight: 600; color: #334155;">{{ $ast->client->name ?? 'N/A' }}</div>
                            @if(isset($ast->client->company_name) && $ast->client->company_name)
                                <div style="font-size: 11px; color: #64748B;">{{ $ast->client->company_name }}</div>
                            @endif
                        </td>

                        <td style="text-align: center;">
                            @if($ast->asset_type === 'AMC')
                                <span style="background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">AMC CONTRACT</span>
                            @elseif($ast->asset_type === 'DOMAIN')
                                <span style="background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">DOMAIN</span>
                            @elseif($ast->asset_type === 'HOSTING')
                                <span style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">HOSTING</span>
                            @elseif($ast->asset_type === 'SSL')
                                <span style="background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">SSL CERT</span>
                            @else
                                <span style="background: #F3E8FF; color: #7E22CE; border: 1px solid #E9D5FF; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">SAAS</span>
                            @endif
                        </td>

                        <td style="text-align: center;">
                            <div style="font-family: monospace; font-weight: 700; color: #0F172A; font-size: 12px;">
                                {{ \Carbon\Carbon::parse($ast->expiry_date)->format('d M Y') }}
                            </div>
                            @if($isExpired)
                                <span style="font-size: 10px; font-weight: 800; color: #DC2626; background: #FEF2F2; padding: 1px 6px; border-radius: 4px;">EXPIRED</span>
                            @elseif($daysLeft <= 30)
                                <span style="font-size: 10px; font-weight: 800; color: #D97706; background: #FFFBEB; padding: 1px 6px; border-radius: 4px;">{{ $daysLeft }} DAYS LEFT</span>
                            @else
                                <span style="font-size: 10px; font-weight: 700; color: #059669; background: #ECFDF5; padding: 1px 6px; border-radius: 4px;">ACTIVE ({{ $daysLeft }}d)</span>
                            @endif
                        </td>

                        <td style="text-align: right; font-family: monospace; color: #64748B;">
                            ₹{{ number_format($ast->cost_price, 2) }}
                        </td>

                        <td style="text-align: right; font-family: monospace; font-weight: 700; color: #0F172A;">
                            ₹{{ number_format($ast->renewal_billing_amount, 2) }}
                        </td>

                        <td style="text-align: right; font-family: monospace; font-weight: 800; color: #16A34A;">
                            +₹{{ number_format($margin, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748B;">
                            No maintenance assets or renewal contracts found matching the filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assets->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end;">
            {{ $assets->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('assetLiveSearch');
        if (!searchInput) return;

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.doxa-table tbody tr');

            rows.forEach(function(row) {
                if (row.cells.length <= 1) return;
                const text = row.textContent.toLowerCase();
                if (!query || text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
