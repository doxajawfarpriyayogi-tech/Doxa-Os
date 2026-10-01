@extends('layouts.admin')

@section('title', 'Marketing Reports & Operational Analytics')

@section('content')
<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-chart-pie" style="color: #6366F1; margin-right: 8px;"></i> Marketing Reports &amp; Analytics
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Full funnel metrics: Lead acquisition, source attribution, ad spend ROI, and social performance.
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.marketing.reports.export') }}?type=leads" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">
            <i class="fa-solid fa-file-csv" style="color: #10B981;"></i> Export Leads CSV
        </a>
        <a href="{{ route('admin.marketing.reports.export') }}?type=campaigns" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF;">
            <i class="fa-solid fa-download"></i> Export Campaign CSV
        </a>
    </div>
</div>

<!-- 5 Top KPI Cards -->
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

<!-- Campaign Performance Summary Table -->
<div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #E2E8F0;">
        <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A;">
            <i class="fa-solid fa-chart-column" style="color: #6366F1;"></i> Campaign Performance &amp; ROI Table
        </h3>
    </div>
    <div style="overflow-x: auto;">
        <table class="glass-table" style="width: 100%; border-collapse: collapse;">
            <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                <tr>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">CAMPAIGN</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">PLATFORM</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">BUDGET</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">COST</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">REACH</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">CLICKS</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">LEADS</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">CPL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                @php
                    $cpl = $camp->leads_count > 0 && $camp->cost > 0 ? round($camp->cost / $camp->leads_count, 2) : 0;
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td style="padding: 14px 18px; font-weight: 700; color: #0F172A;">{{ $camp->name }}</td>
                    <td style="padding: 14px 18px; text-transform: uppercase; font-size: 11px; font-weight: 700;">{{ $camp->platform }}</td>
                    <td style="padding: 14px 18px;">₹{{ number_format($camp->budget, 2) }}</td>
                    <td style="padding: 14px 18px;">₹{{ number_format($camp->cost, 2) }}</td>
                    <td style="padding: 14px 18px;">{{ number_format($camp->reach) }}</td>
                    <td style="padding: 14px 18px;">{{ number_format($camp->clicks) }}</td>
                    <td style="padding: 14px 18px; font-weight: 800; color: #6366F1;">{{ $camp->leads_count }}</td>
                    <td style="padding: 14px 18px; font-weight: 700; color: #10B981;">₹{{ number_format($cpl, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding: 24px; text-align: center; color: #94A3B8;">No campaign data available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
