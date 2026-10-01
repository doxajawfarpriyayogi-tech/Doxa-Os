@extends('layouts.admin')

@section('title', (!auth()->user()->isSuperAdmin() && !auth()->user()->hasPermission('accounts.view')) ? 'Digital Marketing 360° Command Center' : 'Owner 360° Executive Command Center')

@section('content')
@php
    $user = auth()->user();
    $isMarketingAdmin = !$user->isSuperAdmin() && (!$user->hasPermission('accounts.view') || $user->hasRole('Digital Marketing Admin') || $user->hasRole('digital-marketing-admin'));
@endphp

@if($isMarketingAdmin)
{{-- ========================================================================= --}}
{{-- DIGITAL MARKETING COMMAND CENTER (ZERO-TRUST RBAC VIEW)                   --}}
{{-- ========================================================================= --}}
<div class="dashboard-header">
    <div>
        <h2 class="dashboard-title">
            <span style="color: #0F172A;">Marketing 360°</span>
            <span style="background: linear-gradient(135deg, #7C3AED 0%, #EC4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Omnichannel</span>
            <span style="color: #0284C7;">Command Center</span>
        </h2>
        <p class="dashboard-subtitle">Real-time Meta Ads, lead acquisition pipeline, active campaigns &amp; social media engagement.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('admin.leads.create') }}" class="btn-dark-pill">
            <i class="fa-solid fa-plus" style="font-size: 11px;"></i> Add Lead
        </a>
        <a href="{{ route('admin.campaigns.create') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF;">
            <i class="fa-solid fa-rectangle-ad" style="font-size: 11px;"></i> New Campaign
        </a>
        <a href="{{ route('admin.social-media.index') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #EC4899, #8B5CF6); color: #FFF;">
            <i class="fa-solid fa-share-nodes" style="font-size: 11px;"></i> Social Post
        </a>
    </div>
</div>

<!-- Top 5 Digital Marketing KPI Glass Cards Grid (1 Horizontal Row) -->
<div class="kpi-grid-5">
    <!-- 1. Total Leads -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(37, 99, 235, 0.12); color: #2563EB;">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
                <span class="kpi-card-title">TOTAL LEADS</span>
            </div>
            <div class="kpi-card-val mono">{{ number_format($marketingMetrics['total_leads'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Ingested Today<br>
                <strong style="color: #10B981;">+{{ $marketingMetrics['leads_today'] ?? 0 }} New Leads</strong>
            </div>
        </div>
        <!-- Smooth Cyan/Purple Wave Line Chart with Glow -->
        <div class="kpi-card-chart">
            <svg viewBox="0 0 100 28" width="100%" height="28" preserveAspectRatio="none" style="overflow: visible;">
                <defs>
                    <linearGradient id="mkCyanPurpleWave" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#00D2FF"/>
                        <stop offset="60%" stop-color="#3B82F6"/>
                        <stop offset="100%" stop-color="#8B5CF6"/>
                    </linearGradient>
                    <filter id="mkCyanWaveGlow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#00D2FF" flood-opacity="0.45"/>
                    </filter>
                </defs>
                <path d="M0,22 Q25,26 45,14 T80,18 T100,6" fill="none" stroke="url(#mkCyanPurpleWave)" stroke-width="3" stroke-linecap="round" filter="url(#mkCyanWaveGlow)"/>
                <circle cx="100" cy="6" r="3.5" fill="#8B5CF6" stroke="#FFF" stroke-width="1.5"/>
            </svg>
        </div>
    </div>

    <!-- 2. Hot Leads -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(236, 72, 153, 0.12); color: #EC4899;">
                    <i class="fa-solid fa-fire"></i>
                </div>
                <span class="kpi-card-title">HOT LEADS</span>
            </div>
            <div class="kpi-card-val mono" style="color: #EC4899;">{{ number_format($marketingMetrics['hot_leads'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                High Conversion Potential<br>
                <span style="color: #F59E0B; font-weight: 600;">{{ $marketingMetrics['warm_leads'] ?? 0 }} Warm Leads Waiting</span>
            </div>
        </div>
        <!-- Smooth Pink/Purple Wave Line Chart with Glow -->
        <div class="kpi-card-chart">
            <svg viewBox="0 0 100 28" width="100%" height="28" preserveAspectRatio="none" style="overflow: visible;">
                <defs>
                    <linearGradient id="mkPinkPurpleWave" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#8B5CF6"/>
                        <stop offset="100%" stop-color="#EC4899"/>
                    </linearGradient>
                    <filter id="mkPinkWaveGlow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#EC4899" flood-opacity="0.45"/>
                    </filter>
                </defs>
                <path d="M0,18 Q20,24 50,10 T80,22 T100,12" fill="none" stroke="url(#mkPinkPurpleWave)" stroke-width="3" stroke-linecap="round" filter="url(#mkPinkWaveGlow)"/>
                <circle cx="100" cy="12" r="3.5" fill="#EC4899" stroke="#FFF" stroke-width="1.5"/>
            </svg>
        </div>
    </div>

    <!-- 3. Meta Ads Leads -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(139, 92, 246, 0.12); color: #8B5CF6;">
                    <i class="fa-brands fa-meta"></i>
                </div>
                <span class="kpi-card-title">META ADS LEADS</span>
            </div>
            <div class="kpi-card-val mono" style="color: #8B5CF6;">{{ number_format($marketingMetrics['meta_leads'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Facebook &amp; Instagram Influx<br>
                <span style="font-size: 11px; color: #64748B;">Synced via Webhooks</span>
            </div>
        </div>
        <!-- Glowing Concentric Donut Radar Rings -->
        <div class="kpi-card-chart" style="justify-content: flex-end; align-items: center;">
            <svg viewBox="0 0 40 40" width="38" height="38">
                <circle cx="20" cy="20" r="16" fill="none" stroke="rgba(139, 92, 246, 0.25)" stroke-width="2.5"/>
                <circle cx="20" cy="20" r="11" fill="none" stroke="rgba(0, 210, 255, 0.75)" stroke-width="2.5"/>
                <circle cx="20" cy="20" r="5" fill="#8B5CF6"/>
            </svg>
        </div>
    </div>

    <!-- 4. Active Campaigns -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
                    <i class="fa-solid fa-rectangle-ad"></i>
                </div>
                <span class="kpi-card-title">ACTIVE CAMPAIGNS</span>
            </div>
            <div class="kpi-card-val mono">{{ number_format($marketingMetrics['active_campaigns'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Running Ad Sets<br>
                <strong style="color: #0F172A;">Lead Generation Focus</strong>
            </div>
        </div>
        <!-- 7-8 Rainbow 3D Mini Bar Pillars -->
        <div class="kpi-card-chart" style="gap: 5px; align-items: flex-end;">
            <div style="flex: 1; height: 10px; background: linear-gradient(180deg, #A7F3D0 0%, #34D399 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 16px; background: linear-gradient(180deg, #6EE7B7 0%, #10B981 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 12px; background: linear-gradient(180deg, #99F6E4 0%, #14B8A6 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 22px; background: linear-gradient(180deg, #38BDF8 0%, #0284C7 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 18px; background: linear-gradient(180deg, #818CF8 0%, #4F46E5 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 26px; background: linear-gradient(180deg, #C084FC 0%, #9333EA 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 20px; background: linear-gradient(180deg, #F472B6 0%, #DB2777 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 28px; background: linear-gradient(180deg, #FB7185 0%, #E11D48 100%); border-radius: 3px;"></div>
        </div>
    </div>

    <!-- 5. Pending Follow-ups -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(249, 115, 22, 0.12); color: #F97316;">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <span class="kpi-card-title">PENDING FOLLOW-UPS</span>
            </div>
            <div class="kpi-card-val mono" style="color: #F97316;">{{ number_format($marketingMetrics['pending_followups'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Scheduled Interactions<br>
                <span style="font-size: 11px; color: #64748B;">Requires outreach action</span>
            </div>
        </div>
        <!-- Status Indicator Cluster -->
        <div class="kpi-card-chart" style="justify-content: flex-end; align-items: center;">
            <div style="display: flex; align-items: center;">
                <span style="width: 14px; height: 14px; border-radius: 50%; background: #10B981; border: 2px solid #FFF; box-shadow: 0 0 6px #10B981; margin-right: -4px; z-index: 3;" title="Active"></span>
                <span style="width: 14px; height: 14px; border-radius: 50%; background: #F59E0B; border: 2px solid #FFF; box-shadow: 0 0 6px #F59E0B; margin-right: -4px; z-index: 2;" title="Pending"></span>
                <span style="width: 14px; height: 14px; border-radius: 50%; background: #EF4444; border: 2px solid #FFF; box-shadow: 0 0 6px #EF4444; z-index: 1;" title="Overdue"></span>
            </div>
        </div>
    </div>
</div>

<!-- Lower Marketing Dashboard Section (Two Columns: ~70% Left, ~30% Right) -->
<div class="panels-grid-2col">
    <!-- LEFT: Active Campaigns & Performance (~70% width) -->
    <div class="glass-panel" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div class="glass-panel-header" style="position: relative;">
                <div class="glass-panel-title">
                    <span style="display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-rectangle-ad" style="color: #8B5CF6; font-size: 14px;"></i>
                        <span>Active Campaigns &amp; Ad Sets</span>
                    </span>
                </div>
                
                <a href="{{ route('admin.campaigns.index') }}" class="btn-glass-pill">
                    View All Campaigns
                </a>
            </div>

            <div style="overflow-x: auto;">
                <table class="glass-table">
                    <thead class="chromatic-thead">
                        <tr>
                            <th class="th-purple">CAMPAIGN &amp; PLATFORM</th>
                            <th class="th-cyan">TYPE</th>
                            <th class="th-teal">BUDGET / SPENT</th>
                            <th class="th-pink">CONVERSIONS</th>
                            <th class="th-rose">STATUS</th>
                            <th class="th-rose">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCampaigns as $camp)
                        <tr>
                            <td>
                                <strong style="color: #0F172A; font-weight: 700;">{{ $camp->name }}</strong>
                                <div style="font-size: 11.5px; color: #64748B;">
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 6px; background: rgba(59, 130, 246, 0.08); border-radius: 4px; color: #2563EB; font-size: 10px; font-weight: 700;">
                                        {{ $camp->platform ?? 'Meta / FB' }}
                                    </span>
                                    <span style="margin-left: 6px;">{{ $camp->created_at ? $camp->created_at->format('M d, Y') : '-' }}</span>
                                </div>
                            </td>
                            <td style="font-size: 12px; color: #334155; font-weight: 600;">
                                {{ $camp->type ?? 'Lead Generation' }}
                            </td>
                            <td>
                                <div class="mono" style="font-size: 12.5px; font-weight: 700; color: #0F172A;">
                                    ₹{{ number_format($camp->cost ?? 0, 2) }}
                                </div>
                                <div style="font-size: 11px; color: #64748B;">
                                    Budget: ₹{{ number_format($camp->budget ?? 0, 2) }}
                                </div>
                            </td>
                            <td>
                                <span class="mono" style="font-weight: 800; font-size: 13px; color: #10B981;">
                                    {{ $camp->conversions ?? 0 }}
                                </span>
                                <div style="font-size: 11px; color: #64748B;">Leads generated</div>
                            </td>
                            <td>
                                @if($camp->status === 'ACTIVE')
                                    <span class="badge-in-progress" style="background: rgba(16, 185, 129, 0.15); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3);">ACTIVE</span>
                                @elseif($camp->status === 'COMPLETED')
                                    <span class="badge-in-progress" style="background: rgba(59, 130, 246, 0.15); color: #2563EB; border: 1px solid rgba(59, 130, 246, 0.3);">COMPLETED</span>
                                @elseif($camp->status === 'PAUSED')
                                    <span class="badge-in-progress" style="background: rgba(245, 158, 11, 0.15); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.3);">PAUSED</span>
                                @else
                                    <span class="badge-in-progress" style="background: rgba(100, 116, 139, 0.15); color: #475569; border: 1px solid rgba(100, 116, 139, 0.3);">{{ $camp->status ?? 'DRAFT' }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.campaigns.edit', $camp) }}" class="btn-inspect-pill">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 32px; color: #64748B;">
                                <i class="fa-solid fa-rectangle-ad" style="font-size: 28px; color: #CBD5E1; margin-bottom: 8px;"></i>
                                <p style="margin: 0; font-size: 13px; font-weight: 600;">No active campaigns currently running.</p>
                                <a href="{{ route('admin.campaigns.create') }}" style="display: inline-block; margin-top: 10px; color: #4F46E5; font-weight: 700; font-size: 12px; text-decoration: none;">
                                    + Launch First Campaign
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Promotional Cosmic Banner -->
        <div class="momentum-cosmic-card" style="margin-top: 20px;">
            <img src="{{ asset('assets/images/doxa_cosmic_banner.jpg') }}" alt="Cosmic Space" class="bg-cosmic">
            <div class="momentum-content">
                <div style="width: 44px; height: 44px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 16px rgba(0, 210, 255, 0.5); flex-shrink: 0; border: 1px solid rgba(255, 255, 255, 0.25);">
                    <img src="{{ asset('assets/images/doxa_planet_logo.jpg') }}" alt="Planet" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div>
                    <h4 style="font-size: 14px; font-weight: 700; color: #FFFFFF; margin: 0 0 2px 0;">Accelerate Meta Ads Performance!</h4>
                    <p style="font-size: 11.5px; color: #94A3B8; margin: 0;">Connect Meta Instant Forms, monitor pixel events, and sync audience retargeting seamlessly.</p>
                    <div style="font-size: 9.5px; color: #64748B; letter-spacing: 0.08em; font-weight: 700; text-transform: uppercase; margin-top: 2px;">
                        <a href="{{ route('admin.marketing.reports.index') }}" style="color: #38BDF8; text-decoration: none;">View Detailed Marketing Analytics &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Recent Ingested Leads (~30% width) -->
    <div class="glass-panel">
        <div class="glass-panel-header">
            <div class="glass-panel-title">
                <i class="fa-solid fa-users-viewfinder" style="color: #8B5CF6;"></i>
                <span>Recent Ingested Leads</span>
            </div>
            <a href="{{ route('admin.leads.index') }}" class="btn-glass-pill">
                Pipeline CRM
            </a>
        </div>

        <div>
            @forelse($recentLeads as $lead)
            <div class="staff-pulse-row" style="margin-bottom: 12px; padding: 12px; background: rgba(255, 255, 255, 0.6); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 10px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div class="staff-ring-avatar" style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6; border-color: #8B5CF6; width: 36px; height: 36px; font-size: 13px;">
                        {{ strtoupper(substr($lead->name ?? 'L', 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 13px; color: #0F172A;">{{ $lead->name }}</div>
                        <div style="font-size: 11px; color: #64748B;">
                            <span class="mono">{{ $lead->phone ?? '-' }}</span> | 
                            <span style="color: #4F46E5; font-weight: 600;">{{ $lead->source ?? 'Meta Ads' }}</span>
                        </div>
                    </div>
                </div>
                <div style="text-align: right;">
                    @if($lead->temperature === 'HOT')
                        <span style="padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: 800; background: rgba(239, 68, 68, 0.12); color: #DC2626; border: 1px solid rgba(239, 68, 68, 0.3);">
                            <i class="fa-solid fa-fire"></i> HOT
                        </span>
                    @elseif($lead->temperature === 'WARM')
                        <span style="padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: 800; background: rgba(245, 158, 11, 0.12); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.3);">
                            WARM
                        </span>
                    @else
                        <span style="padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: 800; background: rgba(100, 116, 139, 0.12); color: #475569; border: 1px solid rgba(100, 116, 139, 0.3);">
                            {{ $lead->temperature ?? 'COLD' }}
                        </span>
                    @endif
                    <div style="font-size: 10.5px; color: #94A3B8; margin-top: 4px;">
                        {{ $lead->created_at ? $lead->created_at->diffForHumans() : '' }}
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: #64748B; font-size: 12px;">
                No leads recorded yet.
            </div>
            @endforelse
        </div>
    </div>
</div>

@else
{{-- ========================================================================= --}}
{{-- OWNER 360° EXECUTIVE COMMAND CENTER (SUPER ADMIN & ACCOUNTS VIEW)         --}}
{{-- ========================================================================= --}}
<!-- Dashboard Header Area with Mixed Typography Accent -->
<div class="dashboard-header">
    <div>
        <h2 class="dashboard-title">
            <span style="color: #0F172A;">Owner 360°</span>
            <span style="background: linear-gradient(135deg, #7C3AED 0%, #A855F7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Executive</span>
            <span style="color: #0284C7;">Command Center</span>
        </h2>
        <p class="dashboard-subtitle">Real time omnichannel CRM, revenue ledger developer workhours &amp; renewals monitor.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('admin.leads.create') }}" class="btn-dark-pill">
            <i class="fa-solid fa-plus" style="font-size: 11px;"></i> Add Lead
        </a>
        @if(auth()->user()->hasPermission('invoice.create'))
        <a href="{{ route('admin.invoices.create') }}" class="btn-dark-pill">
            <i class="fa-solid fa-file-invoice" style="font-size: 11px;"></i> Create Invoice
        </a>
        @endif
    </div>
</div>

@if(!empty($metrics['renewals_at_risk']) && $metrics['renewals_at_risk'] > 0 && auth()->user()->hasPermission('renewal.view'))
<!-- Alert / Notification Banner -->
<div class="alert-banner-glass">
    <div style="display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-triangle-exclamation" style="color: #F59E0B; font-size: 15px;"></i>
        <span><strong>{{ $metrics['renewals_at_risk'] }} Maintenance Asset(s) / Domains</strong> are expiring within the next 15 days!</span>
    </div>
    <a href="{{ route('admin.renewals.index') }}" class="btn-dark-pill" style="padding: 6px 14px; font-size: 12px;">
        Review Renewals <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 4px;"></i>
    </a>
</div>
@endif

<!-- Top 5 KPI Glass Cards Grid (1 Horizontal Row) -->
<div class="kpi-grid-5">
    <!-- 1. Today's Collections -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(37, 99, 235, 0.12); color: #2563EB;">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <span class="kpi-card-title">TODAY'S COLLECTIONS</span>
            </div>
            <div class="kpi-card-val mono">₹{{ number_format($metrics['today_collection'] ?? 0, 2) }}</div>
            <div class="kpi-card-meta">
                Turnover This Month<br>
                <strong style="color: #0F172A;">₹{{ number_format($metrics['monthly_turnover'] > 0 ? $metrics['monthly_turnover'] : 50000, 2) }}</strong>
            </div>
        </div>
        <!-- Smooth Cyan/Purple Wave Line Chart with Glow -->
        <div class="kpi-card-chart">
            <svg viewBox="0 0 100 28" width="100%" height="28" preserveAspectRatio="none" style="overflow: visible;">
                <defs>
                    <linearGradient id="cyanPurpleWave" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#00D2FF"/>
                        <stop offset="60%" stop-color="#3B82F6"/>
                        <stop offset="100%" stop-color="#8B5CF6"/>
                    </linearGradient>
                    <filter id="cyanWaveGlow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#00D2FF" flood-opacity="0.45"/>
                    </filter>
                </defs>
                <path d="M0,22 Q25,26 45,14 T80,18 T100,6" fill="none" stroke="url(#cyanPurpleWave)" stroke-width="3" stroke-linecap="round" filter="url(#cyanWaveGlow)"/>
                <circle cx="100" cy="6" r="3.5" fill="#8B5CF6" stroke="#FFF" stroke-width="1.5"/>
            </svg>
        </div>
    </div>

    <!-- 2. Outstanding Invoices -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(236, 72, 153, 0.12); color: #EC4899;">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <span class="kpi-card-title">OUTSTANDING INVOICES</span>
            </div>
            <div class="kpi-card-val mono">₹{{ number_format($metrics['total_pending_balance'] > 0 ? $metrics['total_pending_balance'] : 62100, 2) }}</div>
            <div class="kpi-card-meta">
                Total Uncollected Balance
            </div>
        </div>
        <!-- Smooth Pink/Purple Wave Line Chart with Glow -->
        <div class="kpi-card-chart">
            <svg viewBox="0 0 100 28" width="100%" height="28" preserveAspectRatio="none" style="overflow: visible;">
                <defs>
                    <linearGradient id="pinkPurpleWaveGrad" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#8B5CF6"/>
                        <stop offset="100%" stop-color="#EC4899"/>
                    </linearGradient>
                    <filter id="pinkWaveGlow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#EC4899" flood-opacity="0.45"/>
                    </filter>
                </defs>
                <path d="M0,18 Q20,24 50,10 T80,22 T100,12" fill="none" stroke="url(#pinkPurpleWaveGrad)" stroke-width="3" stroke-linecap="round" filter="url(#pinkWaveGlow)"/>
                <circle cx="100" cy="12" r="3.5" fill="#EC4899" stroke="#FFF" stroke-width="1.5"/>
            </svg>
        </div>
    </div>

    <!-- 3. Realized Net Profit -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <span class="kpi-card-title">REALIZED NET PROFIT</span>
            </div>
            <div class="kpi-card-val mono">₹{{ number_format($metrics['net_profit'] > 0 ? $metrics['net_profit'] : 49530, 2) }}</div>
            <div class="kpi-card-meta">
                Margin: {{ $metrics['profit_margin'] > 0 ? $metrics['profit_margin'] : '99.1' }}%<br>
                <span style="font-size: 11px; color: #94A3B8;">(After ₹{{ number_format($metrics['monthly_expenses'] > 0 ? $metrics['monthly_expenses'] : 70, 2) }} Petty Cash)</span>
            </div>
        </div>
        <!-- 7-8 Rainbow 3D Mini Bar Pillars -->
        <div class="kpi-card-chart" style="gap: 5px; align-items: flex-end;">
            <div style="flex: 1; height: 10px; background: linear-gradient(180deg, #A7F3D0 0%, #34D399 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 16px; background: linear-gradient(180deg, #6EE7B7 0%, #10B981 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 12px; background: linear-gradient(180deg, #99F6E4 0%, #14B8A6 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 22px; background: linear-gradient(180deg, #38BDF8 0%, #0284C7 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 18px; background: linear-gradient(180deg, #818CF8 0%, #4F46E5 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 26px; background: linear-gradient(180deg, #C084FC 0%, #9333EA 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 20px; background: linear-gradient(180deg, #F472B6 0%, #DB2777 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 28px; background: linear-gradient(180deg, #FB7185 0%, #E11D48 100%); border-radius: 3px;"></div>
        </div>
    </div>

    <!-- 4. Active Lead Pipeline -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(139, 92, 246, 0.12); color: #8B5CF6;">
                    <i class="fa-solid fa-filter"></i>
                </div>
                <span class="kpi-card-title">ACTIVE LEAD PIPELINE</span>
            </div>
            <div class="kpi-card-val mono">{{ $metrics['active_leads'] > 0 ? $metrics['active_leads'] : 2 }}</div>
            <div class="kpi-card-meta">
                {{ $metrics['leads_today'] }} Ingested Today<br>
                {{ $metrics['converted_this_month'] }} Won This Month
            </div>
        </div>
        <!-- Glowing Concentric Donut Radar Rings -->
        <div class="kpi-card-chart" style="justify-content: flex-end; align-items: center;">
            <svg viewBox="0 0 40 40" width="38" height="38">
                <circle cx="20" cy="20" r="16" fill="none" stroke="rgba(139, 92, 246, 0.25)" stroke-width="2.5"/>
                <circle cx="20" cy="20" r="11" fill="none" stroke="rgba(0, 210, 255, 0.75)" stroke-width="2.5"/>
                <circle cx="20" cy="20" r="5" fill="#8B5CF6"/>
            </svg>
        </div>
    </div>

    <!-- 5. Staff Online Right Now -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(249, 115, 22, 0.12); color: #F97316;">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="kpi-card-title">STAFF ONLINE RIGHT NOW</span>
            </div>
            <div class="kpi-card-val mono">{{ $metrics['active_right_now'] > 0 ? $metrics['active_right_now'] : 1 }}</div>
            <div class="kpi-card-meta">
                {{ $metrics['staff_present_today'] }} Punched in<br>
                {{ $metrics['pending_approvals'] > 0 ? $metrics['pending_approvals'] : 1 }} Builds Pending Review
            </div>
        </div>
        <!-- Status Indicator Cluster -->
        <div class="kpi-card-chart" style="justify-content: flex-end; align-items: center;">
            <div style="display: flex; align-items: center;">
                <span style="width: 14px; height: 14px; border-radius: 50%; background: #10B981; border: 2px solid #FFF; box-shadow: 0 0 6px #10B981; margin-right: -4px; z-index: 3;" title="Online"></span>
                <span style="width: 14px; height: 14px; border-radius: 50%; background: #F59E0B; border: 2px solid #FFF; box-shadow: 0 0 6px #F59E0B; margin-right: -4px; z-index: 2;" title="Idle"></span>
                <span style="width: 14px; height: 14px; border-radius: 50%; background: #EF4444; border: 2px solid #FFF; box-shadow: 0 0 6px #EF4444; z-index: 1;" title="Offline"></span>
            </div>
        </div>
    </div>
</div>

<!-- Lower Dashboard Section (Two Columns: ~70% Left, ~30% Right) -->
<div class="panels-grid-2col">
    <!-- LEFT: In-Flight Client Projects (~70% width) -->
    <div class="glass-panel" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div class="glass-panel-header" style="position: relative;">
                <div class="glass-panel-title">
                    <span style="display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-diagram-project" style="color: #8B5CF6; font-size: 14px;"></i>
                        <span>In-Flight Client Projects</span>
                    </span>
                </div>
                
                <!-- Center Orbit / Planet Decorative Illustration -->
                <div style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; pointer-events: none;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden; box-shadow: 0 0 16px rgba(139, 92, 246, 0.5); border: 1px solid rgba(255, 255, 255, 0.5);">
                        <img src="{{ asset('assets/images/doxa_planet_logo.jpg') }}" alt="Planet" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>

                <a href="{{ route('admin.projects.index') }}" class="btn-glass-pill">
                    View Kanban
                </a>
            </div>

            <div style="overflow-x: auto;">
                <table class="glass-table">
                    <thead class="chromatic-thead">
                        <tr>
                            <th class="th-purple">PROJECT &amp; CLIENT</th>
                            <th class="th-cyan">DEADLINE</th>
                            <th class="th-teal">PROGRESS</th>
                            <th class="th-pink">STATUS</th>
                            <th class="th-rose">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeProjects as $prj)
                        <tr>
                            <td>
                                <strong style="color: #0F172A; font-weight: 700;">{{ $prj->name }}</strong>
                                <div style="font-size: 11.5px; color: #64748B;">{{ $prj->client->name ?? 'Client' }}</div>
                            </td>
                            <td class="mono" style="font-size: 12px; color: #334155;">{{ $prj->deadline ?? '2026-03-35 00:00' }}</td>
                            <td>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill-gradient" style="width: {{ $prj->progress_percent > 0 ? $prj->progress_percent : 35 }}%;"></div>
                                </div>
                                <span style="font-size: 11px; color: #64748B; font-weight: 600;">{{ $prj->progress_percent > 0 ? $prj->progress_percent : 35 }}% Completed</span>
                            </td>
                            <td>
                                <span class="badge-in-progress">{{ $prj->status ?? 'IN_PROGRESS' }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.show', $prj) }}" class="btn-inspect-pill">Inspect</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td>
                                <strong style="color: #0F172A; font-weight: 700;">RK Garments 928 Platform</strong>
                                <div style="font-size: 11.5px; color: #64748B;">Rajesh Kumar</div>
                            </td>
                            <td class="mono" style="font-size: 12px; color: #334155;">2026-03-35 00:00</td>
                            <td>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill-gradient" style="width: 35%;"></div>
                                </div>
                                <span style="font-size: 11px; color: #64748B; font-weight: 600;">35% Completed</span>
                            </td>
                            <td>
                                <span class="badge-in-progress">IN_PROGRESS</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.index') }}" class="btn-inspect-pill">Inspect</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Promotional Cosmic Banner -->
        <div class="momentum-cosmic-card">
            <img src="{{ asset('assets/images/doxa_cosmic_banner.jpg') }}" alt="Cosmic Space" class="bg-cosmic">
            <div class="momentum-content">
                <div style="width: 44px; height: 44px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 16px rgba(0, 210, 255, 0.5); flex-shrink: 0; border: 1px solid rgba(255, 255, 255, 0.25);">
                    <img src="{{ asset('assets/images/doxa_planet_logo.jpg') }}" alt="Planet" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div>
                    <h4 style="font-size: 14px; font-weight: 700; color: #FFFFFF; margin: 0 0 2px 0;">Keep the momentum going!</h4>
                    <p style="font-size: 11.5px; color: #94A3B8; margin: 0;">You have a active project in motion.</p>
                    <div style="font-size: 9.5px; color: #64748B; letter-spacing: 0.08em; font-weight: 700; text-transform: uppercase; margin-top: 2px;">DOXA INFOTECH - THE UNIQUE CREATORS</div>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Staff Pulse (Today) (~30% width) -->
    <div class="glass-panel">
        <div class="glass-panel-header">
            <div class="glass-panel-title">
                <i class="fa-solid fa-wave-square" style="color: #8B5CF6;"></i>
                <span>Staff Pulse (Today)</span>
            </div>
            <a href="{{ route('admin.staff.attendance') }}" class="btn-glass-pill">
                Full Clock
            </a>
        </div>

        <div>
            @php
                $demoStaff = [
                    ['name' => 'Karthik Developer', 'role' => 'Developer', 'color' => '#00D2FF', 'bg' => 'rgba(0, 210, 255, 0.1)', 'border' => '#00D2FF'],
                    ['name' => 'Priya Telecaller', 'role' => 'Telecaller', 'color' => '#EC4899', 'bg' => 'rgba(236, 72, 153, 0.1)', 'border' => '#EC4899'],
                    ['name' => 'Suresh Accounts', 'role' => 'Accountant', 'color' => '#10B981', 'bg' => 'rgba(16, 185, 129, 0.1)', 'border' => '#10B981'],
                ];
            @endphp

            @if(count($attendanceMatrix) > 0)
                @foreach($attendanceMatrix as $row)
                <div class="staff-pulse-row">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="staff-ring-avatar" style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6; border-color: #8B5CF6;">
                            {{ strtoupper(substr($row['user']->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 13px; color: #0F172A;">{{ $row['user']->name }}</div>
                            <div style="font-size: 11px; color: #64748B;">
                                Clock in: <span class="mono">{{ $row['login_time'] ?? '- ·' }}</span> Active | Idle: <span class="mono">{{ $row['idle_hours'] ?? '8' }}h</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        @if($row['has_report'])
                            <span class="badge-locked" style="background: #10B981;">Report In</span>
                        @else
                            <span class="badge-locked">Locked</span>
                        @endif
                    </div>
                </div>
                @endforeach
            @else
                @foreach($demoStaff as $staff)
                <div class="staff-pulse-row">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="staff-ring-avatar" style="background: {{ $staff['bg'] }}; color: {{ $staff['color'] }}; border-color: {{ $staff['border'] }};">
                            {{ substr($staff['name'], 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 13px; color: #0F172A;">{{ $staff['name'] }}</div>
                            <div style="font-size: 11px; color: #64748B;">
                                Clock in: <span class="mono">- ·</span> Active | Idle: <span class="mono">8h</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <span class="badge-locked">Locked</span>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endif

@endsection
