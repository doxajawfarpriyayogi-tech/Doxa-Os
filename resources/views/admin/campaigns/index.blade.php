@extends('layouts.admin')

@section('title', 'Campaign Management & Ad Performance')

@section('content')
@php
    $user = Auth::user();
    $isIntern = $user && ($user->role === 'intern' || $user->hasRole('digital-marketing-intern') || $user->hasRole('telecalling-intern'));
    $canCreateCampaign = $user && $user->hasPermission('campaign.create');
    $canEditCampaign = $user && $user->hasPermission('campaign.edit');
    $canDeleteCampaign = $user && ($user->hasPermission('campaign.delete') || $user->isSuperAdmin());
    $canManageMeta = $user && ($user->isSuperAdmin() || $user->hasPermission('marketing.edit') || $user->hasPermission('campaign.edit'));
@endphp

<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-bullhorn" style="color: #6366F1; margin-right: 8px;"></i> Marketing Campaigns &amp; Ads
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Manage omni-channel campaigns across Meta Ads, Google, Instagram, and track real-time CPL &amp; ROI.
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        @if($canManageMeta)
        <a href="{{ route('admin.meta-integration.index') }}" class="btn-dark-pill" style="background: rgba(0, 129, 251, 0.1); color: #0081FB; border: 1px solid rgba(0, 129, 251, 0.25);">
            <i class="fa-brands fa-meta"></i> Meta Ads Gateway
        </a>
        @endif
        @if($canCreateCampaign)
        <a href="{{ route('admin.campaigns.create') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF;">
            <i class="fa-solid fa-plus"></i> New Campaign
        </a>
        @endif
    </div>
</div>

<!-- 5 Top KPI Metrics -->
<!-- 5 Top KPI Metrics (Clickable Buttons) -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    @php
        $isTotalActive = empty($status) && empty($sort);
        $isActiveStatus = ($status ?? '') === 'Active';
    @endphp
    <a href="{{ $isActiveStatus ? route('admin.campaigns.index') : route('admin.campaigns.index', ['status' => 'Active']) }}" 
       class="crm-kpi-card {{ $isTotalActive || $isActiveStatus ? 'active-kpi-total' : '' }}" 
       style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 16px; padding: 18px; text-decoration: none; color: inherit; cursor: pointer;"
       title="{{ $isActiveStatus ? 'Click to show all campaigns' : 'Click to filter Active Campaigns (' . $activeCampaigns . ')' }}">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-rectangle-ad"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Campaigns</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalCampaigns }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #10B981; font-weight: 600;">{{ $activeCampaigns }} Active Now</div>
        </div>
    </a>

    @if(!$isIntern)
    <a href="{{ ($sort ?? '') === 'budget' ? route('admin.campaigns.index') : route('admin.campaigns.index', ['sort' => 'budget']) }}" 
       class="crm-kpi-card {{ ($sort ?? '') === 'budget' ? 'active-kpi-progress' : '' }}" 
       style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 16px; padding: 18px; text-decoration: none; color: inherit; cursor: pointer;"
       title="Sort campaigns by budget">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Ad Budget</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">₹{{ number_format($totalBudget) }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #64748B;">Spent: ₹{{ number_format($totalCost) }}</div>
        </div>
    </a>
    @else
    <div class="crm-kpi-card" 
       style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 16px; padding: 18px;">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Intern Learning Track</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #4F46E5;">Active</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #64748B;">Campaign Analytics &amp; Leads</div>
        </div>
    </div>
    @endif

    <a href="{{ ($sort ?? '') === 'leads' ? route('admin.campaigns.index') : route('admin.campaigns.index', ['sort' => 'leads']) }}" 
       class="crm-kpi-card {{ ($sort ?? '') === 'leads' ? 'active-kpi-hot' : '' }}" 
       style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 16px; padding: 18px; text-decoration: none; color: inherit; cursor: pointer;"
       title="Sort campaigns by leads generated">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(236, 72, 153, 0.12); color: #EC4899; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-users-viewfinder"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Leads Generated</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalLeads }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #6366F1; font-weight: 600;">Direct Pipeline Ingested</div>
        </div>
    </a>

    <a href="{{ ($sort ?? '') === 'reach' ? route('admin.campaigns.index') : route('admin.campaigns.index', ['sort' => 'reach']) }}" 
       class="crm-kpi-card {{ ($sort ?? '') === 'reach' ? 'active-kpi-new' : '' }}" 
       style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 16px; padding: 18px; text-decoration: none; color: inherit; cursor: pointer;"
       title="Sort campaigns by impressions / reach">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-eye"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Reach</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ number_format($totalReach) }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #64748B;">Impressions across channels</div>
        </div>
    </a>
</div>

<!-- Table Search, Filter & Toolbar (Exact Leads Style) -->
<form method="GET" action="{{ route('admin.campaigns.index') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ $search }}" placeholder="Search campaign by name, audience, ID...">
        </div>

        <select name="platform" class="table-filter-select">
            <option value="">All Platforms</option>
            @foreach($platforms as $plt)
                <option value="{{ $plt }}" {{ $platform === $plt ? 'selected' : '' }}>{{ ucfirst($plt) }}</option>
            @endforeach
        </select>

        <select name="status" class="table-filter-select">
            <option value="">All Statuses</option>
            @foreach($statuses as $st)
                <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if($search || $platform || $status)
        <a href="{{ route('admin.campaigns.index') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>
</form>

<!-- Table Panel -->
<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table">
            <thead>
                <tr>
                    <th>CAMPAIGN NAME</th>
                    <th>PLATFORM</th>
                    @if(!$isIntern)
                    <th>BUDGET / SPENT</th>
                    @endif
                    <th>{{ $isIntern ? 'LEADS GENERATED' : 'LEADS / CPL' }}</th>
                    <th>DATES</th>
                    <th>STATUS</th>
                    <th style="text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                @php
                    $cpl = $camp->leads_count > 0 && $camp->cost > 0 ? round($camp->cost / $camp->leads_count, 2) : 0;
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 14px 18px;">
                        <div>
                            <a href="javascript:void(0)" onclick="showCampaignMetrics({{ $camp->id }})" style="font-weight: 700; color: #0F172A; font-size: 13.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='#0F172A'" title="Click to view campaign details">
                                <span>{{ $camp->name }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; color: #6366F1; opacity: 0.7;"></i>
                            </a>
                        </div>
                        @if($camp->meta_campaign_id)
                            <div style="font-size: 11px; color: #0081FB; font-family: monospace;">Meta ID: {{ $camp->meta_campaign_id }}</div>
                        @endif
                        @if($camp->target_audience)
                            <div style="font-size: 11px; color: #64748B;">Audience: {{ Str::limit($camp->target_audience, 35) }}</div>
                        @endif
                    </td>
                    <td style="padding: 14px 18px;">
                        @if($camp->platform === 'facebook')
                            <span class="badge" style="background: rgba(24, 119, 242, 0.1); color: #1877F2; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                <i class="fa-brands fa-facebook"></i> Facebook
                            </span>
                        @elseif($camp->platform === 'instagram')
                            <span class="badge" style="background: rgba(225, 48, 108, 0.1); color: #E1306C; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                <i class="fa-brands fa-instagram"></i> Instagram
                            </span>
                        @elseif($camp->platform === 'google')
                            <span class="badge" style="background: rgba(234, 67, 53, 0.1); color: #EA4335; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                <i class="fa-brands fa-google"></i> Google
                            </span>
                        @else
                            <span class="badge" style="background: rgba(100, 116, 139, 0.1); color: #64748B; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                <i class="fa-solid fa-bullhorn"></i> Manual
                            </span>
                        @endif
                    </td>
                    @if(!$isIntern)
                    <td style="padding: 14px 18px;">
                        <div style="font-weight: 700; color: #0F172A; font-size: 13px;">₹{{ number_format((float) ($camp->budget ?? 0), 2) }}</div>
                        <div style="font-size: 11.5px; color: #64748B;">Cost: ₹{{ number_format((float) ($camp->cost ?? 0), 2) }}</div>
                    </td>
                    @endif
                    <td style="padding: 14px 18px;">
                        <a href="{{ route('admin.leads.index') }}?campaign_id={{ $camp->id }}" style="font-weight: 800; color: #6366F1; text-decoration: none;">
                            {{ $camp->leads_count }} Leads
                        </a>
                        @if(!$isIntern)
                        <div style="font-size: 11px; color: #10B981;">CPL: ₹{{ number_format($cpl, 2) }}</div>
                        @else
                        <div style="font-size: 11px; color: #10B981;">Pipeline Tracked</div>
                        @endif
                    </td>
                    <td style="padding: 14px 18px; font-size: 12px; color: #475569;">
                        {{ $camp->start_date ? $camp->start_date->format('d M Y') : '—' }} 
                        <span style="color: #94A3B8;">to</span> 
                        {{ $camp->end_date ? $camp->end_date->format('d M Y') : 'Ongoing' }}
                    </td>
                    <td style="padding: 14px 18px;">
                        @if($camp->status === 'Active')
                            <span style="background: rgba(16, 185, 129, 0.15); color: #10B981; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">● Active</span>
                        @elseif($camp->status === 'Paused')
                            <span style="background: rgba(245, 158, 11, 0.15); color: #F59E0B; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">❚❚ Paused</span>
                        @elseif($camp->status === 'Completed')
                            <span style="background: rgba(99, 102, 241, 0.15); color: #6366F1; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">✔ Completed</span>
                        @else
                            <span style="background: rgba(100, 116, 139, 0.15); color: #64748B; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">{{ $camp->status }}</span>
                        @endif
                    </td>
                    <td style="padding: 14px 18px; text-align: right;">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            @if($canEditCampaign)
                            <a href="{{ route('admin.campaigns.edit', $camp) }}" class="btn-table-action" title="Edit Campaign">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            @endif

                            @if($canDeleteCampaign)
                            <form method="POST" action="{{ route('admin.campaigns.destroy', $camp) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete campaign \'{{ addslashes($camp->name) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Campaign" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @endif

                            @if(!$canEditCampaign && !$canDeleteCampaign)
                            <button type="button" onclick="showCampaignMetrics({{ $camp->id }})" class="btn-table-action" style="color: #6366F1; border-color: #E0E7FF; background: #EEF2FF; font-weight: 700; font-size: 11px; gap: 4px; padding: 4px 8px;" title="View Performance Metrics">
                                <i class="fa-solid fa-chart-simple"></i> Metrics
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isIntern ? 6 : 7 }}" style="padding: 32px; text-align: center; color: #94A3B8;">
                        No campaigns found matching criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($campaigns, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $campaigns->links() }}
</div>
@endif

<!-- Metrics Modal -->
<div id="metricsModal" onclick="if(event.target === this) this.style.display='none'" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; max-width: 520px; width: 100%; padding: 24px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0; animation: modalFadeIn 0.2s ease-out;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #F1F5F9; padding-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(14, 165, 233, 0.1); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div>
                    <h3 id="modalCampaignTitle" style="margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A;">Campaign Analytics</h3>
                    <span style="font-size: 11.5px; color: #64748B;">Live marketing performance breakdown</span>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('metricsModal').style.display = 'none'" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #94A3B8; padding: 2px 6px; line-height: 1;" onmouseover="this.style.color='#0F172A'" onmouseout="this.style.color='#94A3B8'">&times;</button>
        </div>
        <div id="modalContent" style="font-size: 13px; color: #334155; line-height: 1.6;">
            Loading metrics...
        </div>
    </div>
</div>

<script>
function showCampaignMetrics(campaignId) {
    const modal = document.getElementById('metricsModal');
    const content = document.getElementById('modalContent');
    const title = document.getElementById('modalCampaignTitle');
    title.innerText = 'Campaign Analytics';
    modal.style.display = 'flex';
    content.innerHTML = `
        <div style="text-align: center; padding: 30px 20px;">
            <i class="fa-solid fa-circle-notch fa-spin" style="font-size: 26px; color: #0EA5E9; margin-bottom: 10px; display: block;"></i>
            <span style="color: #64748B; font-size: 13px; font-weight: 600;">Fetching live campaign metrics...</span>
        </div>
    `;

    const endpoint = "{{ route('admin.campaigns.performance', ':id') }}".replace(':id', campaignId);

    const isInternUser = {{ $isIntern ? 'true' : 'false' }};

    fetch(endpoint, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(async res => {
        if (!res.ok) {
            let errorMsg = 'HTTP ' + res.status;
            try {
                const errData = await res.json();
                if (errData && errData.message) errorMsg = errData.message;
            } catch (e) {}
            throw new Error(errorMsg);
        }
        return res.json();
    })
    .then(data => {
        title.innerText = data.campaign + ' (' + data.platform + ')';
        
        const leadsCard = isInternUser ? `
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Leads Generated</span>
                    <i class="fa-solid fa-users-viewfinder" style="color: #10B981; font-size: 13px;"></i>
                </div>
                <div style="font-size: 18px; font-weight: 800; color: #10B981;">${data.leads || 0} <span style="font-size: 12px; color: #475569; font-weight: 600;">Leads</span></div>
            </div>
        ` : `
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Leads / CPL</span>
                    <i class="fa-solid fa-users-viewfinder" style="color: #10B981; font-size: 13px;"></i>
                </div>
                <div style="font-size: 18px; font-weight: 800; color: #10B981;">${data.leads || 0} <span style="font-size: 12px; color: #475569; font-weight: 600;">(₹${Number(data.cpl || 0).toFixed(2)})</span></div>
            </div>
        `;

        const budgetCard = isInternUser ? `
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Track Status</span>
                    <i class="fa-solid fa-circle-check" style="color: #6366F1; font-size: 13px;"></i>
                </div>
                <div style="font-size: 15px; font-weight: 800; color: #4F46E5;">● ${data.status}</div>
            </div>
        ` : `
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Budget / Spent</span>
                    <i class="fa-solid fa-wallet" style="color: #8B5CF6; font-size: 13px;"></i>
                </div>
                <div style="font-size: 15px; font-weight: 800; color: #0F172A;">₹${Number(data.cost || 0).toLocaleString()} <small style="font-size: 11px; color: #64748B; font-weight: 600;">/ ₹${Number(data.budget || 0).toLocaleString()}</small></div>
            </div>
        `;

        content.innerHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 4px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Reach</span>
                        <i class="fa-solid fa-eye" style="color: #0EA5E9; font-size: 13px;"></i>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #0F172A;">${Number(data.reach || 0).toLocaleString()}</div>
                </div>

                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Impressions</span>
                        <i class="fa-solid fa-bullhorn" style="color: #6366F1; font-size: 13px;"></i>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #0F172A;">${Number(data.impressions || 0).toLocaleString()}</div>
                </div>

                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Clicks (CTR)</span>
                        <i class="fa-solid fa-arrow-pointer" style="color: #F59E0B; font-size: 13px;"></i>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #0F172A;">${Number(data.clicks || 0).toLocaleString()} <span style="font-size: 12px; color: #6366F1; font-weight: 700;">(${data.ctr || 0}%)</span></div>
                </div>

                ${leadsCard}

                ${budgetCard}

                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: #64748B; font-size: 11px; font-weight: 700; text-transform: uppercase;">Conversions</span>
                        <i class="fa-solid fa-trophy" style="color: #EC4899; font-size: 13px;"></i>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #0F172A;">${data.conversions || 0} <span style="font-size: 12px; color: #EC4899; font-weight: 700;">(${data.conversion_rate || 0}%)</span></div>
                </div>
            </div>

            <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 12px; color: #64748B;">Campaign Status: <strong style="color: #10B981;">● ${data.status}</strong></span>
                <button type="button" onclick="document.getElementById('metricsModal').style.display='none'" style="background: #F1F5F9; color: #334155; border: 1px solid #E2E8F0; border-radius: 8px; padding: 6px 14px; font-size: 12px; font-weight: 700; cursor: pointer;">Close</button>
            </div>
        `;
    })
    .catch(err => {
        content.innerHTML = `
            <div style="background: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 10px; padding: 14px; text-align: center; color: #B91C1C;">
                <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; margin-bottom: 6px; display: block;"></i>
                <strong style="display: block; font-size: 13px;">Unable to load campaign performance metrics</strong>
                <span style="font-size: 12px; color: #7F1D1D;">${err.message || 'Please check your connection and try again.'}</span>
            </div>
        `;
    });
}
</script>
@endsection
