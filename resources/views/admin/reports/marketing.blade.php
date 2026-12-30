@extends('layouts.admin')

@section('title', 'Marketing Reports & Operational Analytics')

@section('content')


<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-chart-pie" style="color: #6366F1; margin-right: 8px;"></i> Marketing Reports &amp; Analytics
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Full funnel metrics: Lead acquisition, source attribution, ad spend ROI, and social performance.
        </p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('admin.marketing.reports.export') }}?type=leads" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; background: #FFFFFF !important; border: 1px solid #CBD5E1 !important; color: #1E293B !important; box-shadow: 0 1px 2px rgba(15,23,42,0.06);">
            <i class="fa-solid fa-file-csv" style="color: #10B981;"></i> Export Leads CSV
        </a>
        <a href="{{ route('admin.marketing.reports.export') }}?type=campaigns" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; border-radius: 9999px; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; background: #FFFFFF !important; border: 1px solid #CBD5E1 !important; color: #1E293B !important; box-shadow: 0 1px 2px rgba(15,23,42,0.06);">
            <i class="fa-solid fa-download" style="color: #6366F1;"></i> Export Campaign CSV
        </a>
        <button type="button" onclick="openCreateCampaignModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
            <i class="fa-solid fa-plus"></i> New Campaign
        </button>
    </div>
</div>

<!-- 4 Top KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Leads Ingested</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalLeads }}</div>
                <div style="font-size: 11px; color: #6366F1;">All Source Funnels</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-fire"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Hot &amp; Warm Leads</div>
                <div style="font-size: 22px; font-weight: 800; color: #EF4444;">{{ $hotLeads + $warmLeads }}</div>
                <div style="font-size: 11px; color: #EF4444;">{{ $hotLeads }} Hot | {{ $warmLeads }} Warm</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Won &amp; Converted</div>
                <div style="font-size: 22px; font-weight: 800; color: #10B981;">{{ $convertedLeads }}</div>
                <div style="font-size: 11px; color: #10B981;">Closed Clients</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-bullhorn"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Active Campaigns</div>
                <div style="font-size: 22px; font-weight: 800; color: #0EA5E9;">{{ $campaigns->where('status', 'Active')->count() }}</div>
                <div style="font-size: 11px; color: #64748B;">Across FB &amp; IG</div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Grid: Source Breakdown + Staff Allocation -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
    <!-- Left: Source-wise Breakdown -->
    <div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px;">
        <h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: #0F172A;">
            <i class="fa-solid fa-filter" style="color: #6366F1;"></i> Lead Source Acquisition Share
        </h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #E2E8F0; color: #64748B; font-size: 11.5px;">
                    <th style="padding: 10px 0; text-align: left;">SOURCE CHANNEL</th>
                    <th style="padding: 10px 0; text-align: right;">LEADS COUNT</th>
                    <th style="padding: 10px 0; text-align: right;">SHARE</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sourceStats as $src)
                @php
                    $pct = $totalLeads > 0 ? round(($src->count / $totalLeads) * 100, 1) : 0;
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td style="padding: 12px 0; font-weight: 700; color: #334155;">
                        <i class="fa-solid fa-circle" style="font-size: 8px; color: #6366F1; margin-right: 6px;"></i>
                        {{ $src->source ?? 'Unknown' }}
                    </td>
                    <td style="padding: 12px 0; text-align: right; font-weight: 800; color: #0F172A;">{{ $src->count }}</td>
                    <td style="padding: 12px 0; text-align: right; color: #10B981; font-weight: 600;">{{ $pct }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Right: Telecalling & Staff Lead Load -->
    <div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px;">
        <h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: #0F172A;">
            <i class="fa-solid fa-headset" style="color: #0EA5E9;"></i> Staff Lead Distribution (Handoff)
        </h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #E2E8F0; color: #64748B; font-size: 11.5px;">
                    <th style="padding: 10px 0; text-align: left;">ASSIGNED CALLER / STAFF</th>
                    <th style="padding: 10px 0; text-align: right;">ASSIGNED LEADS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffStats as $staff)
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td style="padding: 12px 0; font-weight: 700; color: #334155;">
                        <i class="fa-solid fa-user" style="font-size: 11px; color: #0EA5E9; margin-right: 6px;"></i>
                        {{ $staff->name }} ({{ $staff->role }})
                    </td>
                    <td style="padding: 12px 0; text-align: right; font-weight: 800; color: #0F172A;">
                        {{ $staff->assigned_leads_count }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="padding: 20px; text-align: center; color: #94A3B8;">No staff lead distributions recorded.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Primary Hero: Campaign Performance & ROI Table -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 12px;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-chart-column" style="color: #6366F1;"></i>
            <span>Campaign Performance &amp; ROI Table</span>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ count($campaigns) }} Campaigns
            </span>
        </h3>
        <button type="button" onclick="openCreateCampaignModal()" class="btn-dark-pill campaign-header-btn" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 6px 14px; font-size: 12px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35); margin-left: auto !important; align-self: flex-end;">
            <i class="fa-solid fa-plus"></i> New Campaign
        </button>
    </div>
    <div class="table-responsive-wrapper campaigns-desktop-view">
        <table class="doxa-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>CAMPAIGN</th>
                    <th>PLATFORM</th>
                    <th>BUDGET</th>
                    <th>COST</th>
                    <th>REACH</th>
                    <th>CLICKS</th>
                    <th>LEADS</th>
                    <th style="text-align: right;">CPL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                @php
                    $cpl = $camp->leads_count > 0 && $camp->cost > 0 ? round($camp->cost / $camp->leads_count, 2) : 0;
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td style="font-weight: 700; color: #0F172A;">{{ $camp->name }}</td>
                    <td style="text-transform: uppercase; font-size: 11px; font-weight: 700;">{{ $camp->platform }}</td>
                    <td>₹{{ number_format($camp->budget, 2) }}</td>
                    <td>₹{{ number_format($camp->cost, 2) }}</td>
                    <td>{{ number_format($camp->reach) }}</td>
                    <td>{{ number_format($camp->clicks) }}</td>
                    <td style="font-weight: 800; color: #6366F1;">{{ $camp->leads_count }}</td>
                    <td style="font-weight: 700; color: #10B981; text-align: right;">₹{{ number_format($cpl, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row" style="text-align: center; padding: 30px; color: #94A3B8;">No campaign data available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Campaign Cards (Zero Cut-Off) -->
    <div class="campaigns-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px;">
        @forelse($campaigns as $camp)
        @php
            $cpl = $camp->leads_count > 0 && $camp->cost > 0 ? round($camp->cost / $camp->leads_count, 2) : 0;
            $platLower = strtolower($camp->platform);
        @endphp
        <div class="lead-mobile-card" style="padding: 14px; border-radius: 12px; background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 10px;">
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; line-height: 1.3;">
                    {{ $camp->name }}
                </div>
                <span class="badge-pill" style="font-size: 10.5px; font-weight: 700; text-transform: uppercase; padding: 3px 8px; flex-shrink: 0;
                    @if(str_contains($platLower, 'instagram')) background: rgba(225, 48, 108, 0.12); color: #E1306C;
                    @elseif(str_contains($platLower, 'facebook') || str_contains($platLower, 'meta')) background: rgba(24, 119, 242, 0.12); color: #1877F2;
                    @elseif(str_contains($platLower, 'google')) background: rgba(234, 67, 53, 0.12); color: #EA4335;
                    @else background: #F1F5F9; color: #475569;
                    @endif">
                    {{ $camp->platform }}
                </span>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-bottom: 10px;">
                <div>
                    <div style="font-size: 10.5px; color: #64748B; font-weight: 600;">BUDGET</div>
                    <div style="font-size: 13px; font-weight: 800; color: #0F172A;" class="font-mono">₹{{ number_format($camp->budget, 2) }}</div>
                </div>
                <div>
                    <div style="font-size: 10.5px; color: #64748B; font-weight: 600;">SPENT / COST</div>
                    <div style="font-size: 13px; font-weight: 800; color: #D97706;" class="font-mono">₹{{ number_format($camp->cost, 2) }}</div>
                </div>
                <div>
                    <div style="font-size: 10.5px; color: #64748B; font-weight: 600;">LEADS</div>
                    <div style="font-size: 13px; font-weight: 800; color: #6366F1;" class="font-mono">{{ $camp->leads_count }} Leads</div>
                </div>
                <div>
                    <div style="font-size: 10.5px; color: #64748B; font-weight: 600;">COST PER LEAD</div>
                    <div style="font-size: 13px; font-weight: 800; color: #10B981;" class="font-mono">₹{{ number_format($cpl, 2) }}</div>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5px; color: #64748B; border-top: 1px solid #F1F5F9; padding-top: 8px;">
                <span><i class="fa-solid fa-users" style="color: #0EA5E9;"></i> Reach: <strong style="color: #0F172A;">{{ number_format($camp->reach) }}</strong></span>
                <span><i class="fa-solid fa-arrow-pointer" style="color: #8B5CF6;"></i> Clicks: <strong style="color: #0F172A;">{{ number_format($camp->clicks) }}</strong></span>
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 24px; color: #94A3B8; font-size: 13px;">
            No campaign data available.
        </div>
        @endforelse
    </div>
</div>

<!-- MODAL: Create New Campaign -->
<div id="createCampaignModal" class="report-modal-backdrop">
    <div class="report-modal-dialog">
        <div class="report-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Launch New Ad Campaign
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Configure omni-channel marketing campaigns across Meta, Google &amp; Instagram
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeCreateCampaignModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.campaigns.store') }}">
            @csrf
            <div class="report-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Campaign Name <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" name="name" required placeholder="e.g. Q4 Real Estate Lead Generation" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Platform <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="platform" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="facebook">Meta / Facebook</option>
                                <option value="instagram">Instagram</option>
                                <option value="google">Google Ads</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Budget (₹) <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="number" step="0.01" name="budget" required placeholder="25000" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Start Date
                            </label>
                            <input type="date" name="start_date" value="{{ date('Y-m-d') }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Status <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="Active">Active</option>
                                <option value="Draft">Draft</option>
                                <option value="Paused">Paused</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Target Audience &amp; Objectives
                        </label>
                        <input type="text" name="target_audience" placeholder="e.g. Home buyers aged 28-45 in Bangalore metro" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px;">
                    </div>
                </div>
            </div>

            <div class="report-modal-footer">
                <button type="button" onclick="closeCreateCampaignModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-check"></i> Launch Campaign
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateCampaignModal() {
    const modal = document.getElementById('createCampaignModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCreateCampaignModal() {
    const modal = document.getElementById('createCampaignModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}
</script>
@endsection
