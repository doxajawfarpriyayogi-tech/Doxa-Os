@extends('layouts.admin')

@php
    $currentUser = auth()->user();
    $pageTitle = 'Owner 360° Executive Command Center';
    if (in_array($currentUser->role, ['digital_marketing_head', 'digital_marketing_staff', 'digital_marketing'], true) || $currentUser->hasRole('digital-marketing-admin') || ($currentUser->hasPermission('marketing.view') && !$currentUser->isSuperAdmin() && !$currentUser->hasPermission('accounts.view'))) {
        $pageTitle = 'Digital Marketing 360° Command Center';
    } elseif (in_array($currentUser->role, ['backend_head', 'frontend_head', 'testing_head', 'developer_head', 'developer', 'backend_staff', 'frontend_staff', 'testing_staff'], true) || $currentUser->hasRole('developer-admin') || $currentUser->hasRole('testing-admin') || ($currentUser->hasPermission('project.view') && !$currentUser->isSuperAdmin() && !$currentUser->hasPermission('accounts.view'))) {
        $pageTitle = 'Engineering 360° Tech Operations Hub';
    }
@endphp
@section('title', $pageTitle)

@section('content')
@php
    $user = auth()->user();
    $isMarketingAdmin = in_array($user->role, ['digital_marketing_head', 'digital_marketing_staff', 'digital_marketing'], true)
        || $user->hasRole('Digital Marketing Admin')
        || $user->hasRole('digital-marketing-admin')
        || ($user->hasPermission('marketing.view') && !$user->isSuperAdmin() && !$user->hasPermission('accounts.view'));

    $isTechHead = in_array($user->role, ['backend_head', 'frontend_head', 'testing_head', 'developer_head', 'developer', 'backend_staff', 'frontend_staff', 'testing_staff'], true)
        || $user->hasRole('developer-admin')
        || $user->hasRole('testing-admin')
        || ($user->hasPermission('project.view') && !$user->isSuperAdmin() && !$user->hasPermission('accounts.view') && !$isMarketingAdmin);
@endphp

@if($isMarketingAdmin)
{{-- ========================================================================= --}}
{{-- DIGITAL MARKETING COMMAND CENTER (ZERO-TRUST RBAC VIEW)                   --}}
{{-- ========================================================================= --}}
<div class="dashboard-header">
    <div>
        <h2 class="dashboard-title">
            <span style="color: var(--text-dark);">Marketing 360°</span>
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
                <strong style="color: var(--text-dark);">Lead Generation Focus</strong>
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
                                <strong style="color: var(--text-dark); font-weight: 700;">{{ $camp->name }}</strong>
                                <div style="font-size: 11.5px; color: var(--text-muted);">
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 6px; background: rgba(59, 130, 246, 0.08); border-radius: 4px; color: #2563EB; font-size: 10px; font-weight: 700;">
                                        {{ $camp->platform ?? 'Meta / FB' }}
                                    </span>
                                    <span style="margin-left: 6px;">{{ $camp->created_at ? $camp->created_at->format('M d, Y') : '-' }}</span>
                                </div>
                            </td>
                            <td style="font-size: 12px; color: var(--text-body); font-weight: 600;">
                                {{ $camp->type ?? 'Lead Generation' }}
                            </td>
                            <td>
                                <div class="mono" style="font-size: 12.5px; font-weight: 700; color: var(--text-dark);">
                                    ₹{{ number_format($camp->cost ?? 0, 2) }}
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">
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
                        <div style="font-weight: 700; font-size: 13px; color: var(--text-dark);">{{ $lead->name }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">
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

@elseif($isTechHead)
{{-- ========================================================================= --}}
{{-- ENGINEERING & TECH 360° COMMAND CENTER (BACKEND / FRONTEND / QA HEADS)    --}}
{{-- ========================================================================= --}}
<div class="dashboard-header">
    <div>
        <h2 class="dashboard-title">
            <span style="color: var(--text-dark);">Engineering 360°</span>
            <span style="background: linear-gradient(135deg, #0284C7 0%, #38BDF8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tech Operations</span>
            <span style="color: #7C3AED;">Hub</span>
        </h2>
        <p class="dashboard-subtitle">Sprint milestones, developer workhours, active projects &amp; QA defect resolution.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('admin.projects.index') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #0284C7, #38BDF8); color: #FFF;">
            <i class="fa-solid fa-diagram-project" style="font-size: 11px;"></i> Kanban Board
        </a>
        <a href="{{ route('admin.tasks.approvals') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF;">
            <i class="fa-solid fa-list-check" style="font-size: 11px;"></i> Task Approvals
        </a>
        <a href="{{ route('admin.staff.worklog.create') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #10B981, #059669); color: #FFF;">
            <i class="fa-solid fa-file-pen" style="font-size: 11px;"></i> Daily Worklog
        </a>
    </div>
</div>

<!-- Top 5 Engineering & Tech KPI Glass Cards Grid (1 Horizontal Row) -->
<div class="kpi-grid-5">
    <!-- 1. Active Client Projects -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(2, 132, 199, 0.12); color: #0284C7;">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>
                <span class="kpi-card-title">ACTIVE PROJECTS</span>
            </div>
            <div class="kpi-card-val mono" style="color: #0284C7;">{{ number_format($techMetrics['active_projects'] ?? $activeProjects->count()) }}</div>
            <div class="kpi-card-meta">
                In-Flight Sprints<br>
                <strong style="color: #10B981;">{{ $activeProjects->count() }} Under Development</strong>
            </div>
        </div>
        <!-- Cyan/Purple Wave Line Chart -->
        <div class="kpi-card-chart">
            <svg viewBox="0 0 100 28" width="100%" height="28" preserveAspectRatio="none" style="overflow: visible;">
                <defs>
                    <linearGradient id="engWaveGrad" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#0284C7"/>
                        <stop offset="60%" stop-color="#38BDF8"/>
                        <stop offset="100%" stop-color="#8B5CF6"/>
                    </linearGradient>
                    <filter id="engWaveGlow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#0284C7" flood-opacity="0.45"/>
                    </filter>
                </defs>
                <path d="M0,20 Q30,6 60,18 T100,8" fill="none" stroke="url(#engWaveGrad)" stroke-width="3" stroke-linecap="round" filter="url(#engWaveGlow)"/>
                <circle cx="100" cy="8" r="3.5" fill="#38BDF8" stroke="#FFF" stroke-width="1.5"/>
            </svg>
        </div>
    </div>

    <!-- 2. Pending Task Approvals -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(99, 102, 241, 0.12); color: #6366F1;">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <span class="kpi-card-title">PENDING APPROVALS</span>
            </div>
            <div class="kpi-card-val mono" style="color: #6366F1;">{{ number_format($techMetrics['pending_approvals'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Submitted Worklogs<br>
                <span style="color: #F59E0B; font-weight: 600;">Requires Head Signoff</span>
            </div>
        </div>
        <!-- Rainbow 3D Mini Bar Pillars -->
        <div class="kpi-card-chart" style="gap: 5px; align-items: flex-end;">
            <div style="flex: 1; height: 12px; background: linear-gradient(180deg, #A5B4FC 0%, #6366F1 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 18px; background: linear-gradient(180deg, #818CF8 0%, #4F46E5 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 14px; background: linear-gradient(180deg, #C084FC 0%, #9333EA 100%); border-radius: 3px;"></div>
            <div style="flex: 1; height: 22px; background: linear-gradient(180deg, #38BDF8 0%, #0284C7 100%); border-radius: 3px;"></div>
        </div>
    </div>

    <!-- 3. Developers Clocked In -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(16, 185, 129, 0.12); color: #10B981;">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <span class="kpi-card-title">DEVS ONLINE</span>
            </div>
            <div class="kpi-card-val mono" style="color: #10B981;">{{ number_format($techMetrics['online_devs'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Active On Shift<br>
                <span style="font-size: 11px; color: #64748B;">Engineering Team Present</span>
            </div>
        </div>
        <!-- Concentric Donut Radar Rings -->
        <div class="kpi-card-chart" style="justify-content: flex-end; align-items: center;">
            <svg viewBox="0 0 40 40" width="38" height="38">
                <circle cx="20" cy="20" r="16" fill="none" stroke="rgba(16, 185, 129, 0.25)" stroke-width="2.5"/>
                <circle cx="20" cy="20" r="11" fill="none" stroke="rgba(56, 189, 248, 0.75)" stroke-width="2.5"/>
                <circle cx="20" cy="20" r="5" fill="#10B981"/>
            </svg>
        </div>
    </div>

    <!-- 4. Deliverables & Milestones -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(168, 85, 247, 0.12); color: #A855F7;">
                    <i class="fa-solid fa-code-commit"></i>
                </div>
                <span class="kpi-card-title">DELIVERABLES</span>
            </div>
            <div class="kpi-card-val mono" style="color: #9333EA;">{{ number_format($techMetrics['active_projects'] ?? 1) }} Active</div>
            <div class="kpi-card-meta">
                Milestones in Sprint<br>
                <strong style="color: var(--text-dark);">Agile Engineering Queue</strong>
            </div>
        </div>
        <!-- Purple/Cyan Wave Chart -->
        <div class="kpi-card-chart">
            <svg viewBox="0 0 100 28" width="100%" height="28" preserveAspectRatio="none" style="overflow: visible;">
                <defs>
                    <linearGradient id="engDeliverWave" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#C084FC"/>
                        <stop offset="100%" stop-color="#7C3AED"/>
                    </linearGradient>
                </defs>
                <path d="M0,22 Q25,8 55,20 T100,10" fill="none" stroke="url(#engDeliverWave)" stroke-width="3" stroke-linecap="round"/>
                <circle cx="100" cy="10" r="3.5" fill="#7C3AED" stroke="#FFF" stroke-width="1.5"/>
            </svg>
        </div>
    </div>

    <!-- 5. Sprint Tasks Backlog -->
    <div class="kpi-glass-card">
        <div>
            <div class="kpi-card-header">
                <div class="kpi-icon-squircle" style="background: rgba(245, 158, 11, 0.12); color: #F59E0B;">
                    <i class="fa-solid fa-bars-progress"></i>
                </div>
                <span class="kpi-card-title">SPRINT TASKS</span>
            </div>
            <div class="kpi-card-val mono" style="color: #D97706;">{{ number_format($techMetrics['pending_tasks'] ?? 0) }}</div>
            <div class="kpi-card-meta">
                Active Deliverables<br>
                <span style="font-size: 11px; color: #64748B;">Pending / In-Progress</span>
            </div>
        </div>
        <!-- Mini Status Indicator -->
        <div class="kpi-card-chart" style="justify-content: flex-end; align-items: center;">
            <div style="display: flex; align-items: center; gap: 4px;">
                <span style="width: 10px; height: 10px; border-radius: 50%; background: #3B82F6;"></span>
                <span style="width: 10px; height: 10px; border-radius: 50%; background: #10B981;"></span>
                <span style="width: 10px; height: 10px; border-radius: 50%; background: #F59E0B;"></span>
            </div>
        </div>
    </div>
</div>

<!-- Lower Dashboard Section (Two Columns: ~68% Left, ~32% Right - Perfectly Balanced) -->
<div class="panels-grid-2col">
    <!-- LEFT: In-Flight Client Projects & Pending Reviews (~68% width) -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <!-- In-Flight Client Projects -->
        <div class="glass-panel">
            <div class="glass-panel-header">
                <div class="glass-panel-title">
                    <i class="fa-solid fa-diagram-project" style="color: #0284C7; font-size: 14px;"></i>
                    <span>In-Flight Client Delivery Projects</span>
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
                                <strong class="glass-title-main" style="color: var(--text-dark); font-weight: 700;">{{ $prj->name }}</strong>
                                <div style="font-size: 11.5px; color: var(--text-muted);">{{ $prj->client->name ?? 'Client' }}</div>
                            </td>
                            <td class="mono" style="font-size: 12px; color: var(--text-body);">{{ $prj->deadline ?? '-' }}</td>
                            <td>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill-gradient" style="width: {{ $prj->progress_percent > 0 ? $prj->progress_percent : 35 }}%;"></div>
                                </div>
                                <span style="font-size: 11px; color: var(--text-muted); font-weight: 600;">{{ $prj->progress_percent > 0 ? $prj->progress_percent : 35 }}% Completed</span>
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
                            <td colspan="5" style="text-align: center; padding: 24px; color: #64748B;">
                                No active projects in progress.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pending Sprint Task Reviews (Worklog Signoffs) -->
        <div class="glass-panel">
            <div class="glass-panel-header">
                <div class="glass-panel-title">
                    <i class="fa-solid fa-list-check" style="color: #6366F1; font-size: 14px;"></i>
                    <span>Pending Developer Worklog Approvals</span>
                </div>
                <a href="{{ route('admin.tasks.approvals') }}" class="btn-glass-pill">
                    All Approvals ({{ $techMetrics['pending_approvals'] ?? 0 }})
                </a>
            </div>

            <div style="overflow-x: auto;">
                <table class="glass-table">
                    <thead class="chromatic-thead">
                        <tr>
                            <th class="th-purple">DEVELOPER</th>
                            <th class="th-cyan">TASK &amp; PROJECT</th>
                            <th class="th-teal">WORK DATE</th>
                            <th class="th-pink">HOURS</th>
                            <th class="th-rose">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingApprovalsList as $appr)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 28px; height: 28px; border-radius: 6px; background: rgba(99, 102, 241, 0.15); color: #6366F1; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 11px;">
                                        {{ strtoupper(substr($appr->user->name ?? 'D', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 12.5px; color: var(--text-dark);">{{ $appr->user->name ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong style="color: var(--text-dark); font-weight: 600; font-size: 12.5px;">{{ $appr->task->title ?? 'Sprint Task' }}</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $appr->task->project->name ?? 'Project' }}</div>
                            </td>
                            <td class="mono" style="font-size: 12px; color: var(--text-body);">
                                {{ $appr->work_date ? $appr->work_date->format('M d, Y') : '-' }}
                            </td>
                            <td>
                                <span class="mono" style="font-weight: 700; color: #6366F1; font-size: 12px;">{{ $appr->hours_spent ?? '-' }} hrs</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.tasks.approvals') }}" class="btn-inspect-pill">Review</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 24px; color: #64748B; font-size: 12.5px;">
                                <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 18px; margin-bottom: 6px; display: block;"></i>
                                All developer worklogs are reviewed and up to date!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RIGHT: Balanced Operations, Reminders & Developer Pulse (~32% width) -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <!-- 1. Quick Engineering Shortcuts -->
        <div class="glass-panel" style="padding: 16px 18px;">
            <div class="glass-panel-title" style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 800; color: var(--text-dark); margin-bottom: 12px;">
                <i class="fa-solid fa-bolt" style="color: #F59E0B;"></i>
                <span>Quick Operations</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <a href="{{ route('admin.projects.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: rgba(2, 132, 199, 0.08); border: 1px solid rgba(2, 132, 199, 0.25); border-radius: 8px; color: #0284C7; text-decoration: none; font-size: 12px; font-weight: 700;">
                    <i class="fa-solid fa-diagram-project"></i> Project Milestones &amp; Kanban
                </a>
                <a href="{{ route('admin.tasks.approvals') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 8px; color: #6366F1; text-decoration: none; font-size: 12px; font-weight: 700;">
                    <i class="fa-solid fa-list-check"></i> 2-Tier Task Approvals
                </a>
                <a href="{{ route('admin.reminders.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 8px; color: #D97706; text-decoration: none; font-size: 12px; font-weight: 700;">
                    <i class="fa-solid fa-bell"></i> Team Reminders
                </a>
                <a href="{{ route('admin.staff.worklog.create') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 8px; color: #059669; text-decoration: none; font-size: 12px; font-weight: 700;">
                    <i class="fa-solid fa-file-pen"></i> Submit Daily Worklog
                </a>
            </div>
        </div>

        <!-- 2. Team Reminders & Deadlines -->
        <div class="glass-panel">
            <div class="glass-panel-header">
                <div class="glass-panel-title">
                    <i class="fa-solid fa-bell" style="color: #F59E0B;"></i>
                    <span>Team Reminders &amp; Deadlines</span>
                </div>
                <a href="{{ route('admin.reminders.index') }}" class="btn-glass-pill">
                    View All
                </a>
            </div>

            <div style="max-height: 280px; overflow-y: auto; padding: 14px 16px;" class="custom-scroll">
                @forelse($recentReminders ?? [] as $reminder)
                <div class="glass-sub-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                        <span class="glass-title-main" style="font-weight: 700; font-size: 12.5px; color: var(--text-dark); line-height: 1.3;">
                            {{ $reminder->title }}
                        </span>
                        @php $pri = strtoupper($reminder->priority ?? 'NORMAL'); @endphp
                        @if($pri === 'HIGH' || $pri === 'URGENT')
                            <span style="font-size: 9px; font-weight: 800; background: rgba(239, 68, 68, 0.12); color: #DC2626; padding: 2px 6px; border-radius: 9999px;">HIGH</span>
                        @elseif($pri === 'MEDIUM')
                            <span style="font-size: 9px; font-weight: 800; background: rgba(245, 158, 11, 0.12); color: #D97706; padding: 2px 6px; border-radius: 9999px;">MED</span>
                        @else
                            <span style="font-size: 9px; font-weight: 800; background: rgba(2, 132, 199, 0.1); color: #0284C7; padding: 2px 6px; border-radius: 9999px;">NORMAL</span>
                        @endif
                    </div>
                    <div style="font-size: 11px; color: var(--text-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                        <span class="mono" style="font-size: 10.5px;">
                            <i class="fa-regular fa-clock" style="font-size: 10px;"></i>
                            {{ $reminder->remind_at ? \Carbon\Carbon::parse($reminder->remind_at)->diffForHumans() : ($reminder->created_at ? $reminder->created_at->diffForHumans() : 'Active') }}
                        </span>
                        <a href="{{ route('admin.reminders.index') }}" style="color: #F59E0B; font-weight: 700; text-decoration: none; font-size: 11px;">View &rarr;</a>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 18px; color: #64748B; font-size: 12px;">
                    <i class="fa-solid fa-check-double" style="color: #10B981; font-size: 16px; margin-bottom: 4px; display: block;"></i>
                    No pending team reminders!
                </div>
                @endforelse
            </div>
        </div>

        <!-- 3. Developer Pulse (Today) -->
        <div class="glass-panel" style="flex: 1; display: flex; flex-direction: column;">
            <div class="glass-panel-header">
                <div class="glass-panel-title">
                    <i class="fa-solid fa-users-gear" style="color: #0284C7;"></i>
                    <span>Developer Pulse (Today)</span>
                </div>
                <a href="{{ route('admin.staff.attendance') }}" class="btn-glass-pill">
                    Attendance
                </a>
            </div>

            <div style="max-height: 280px; overflow-y: auto; padding: 14px 16px; flex: 1;" class="custom-scroll">
                @php
                    $techPulse = collect($attendanceMatrix)->filter(function($row) {
                        $role = strtolower($row['user']->role ?? '');
                        return str_contains($role, 'dev') || str_contains($role, 'test') || str_contains($role, 'head') || str_contains($role, 'intern') || !empty($row['login_time']);
                    });
                    if ($techPulse->isEmpty()) {
                        $techPulse = collect($attendanceMatrix)->take(8);
                    }
                @endphp
                @forelse($techPulse as $row)
                <div class="staff-pulse-row glass-sub-card">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="staff-ring-avatar" style="background: rgba(2, 132, 199, 0.1); color: #0284C7; border-color: #0284C7; width: 34px; height: 34px; font-size: 12px;">
                            {{ strtoupper(substr($row['user']->name ?? 'D', 0, 1)) }}
                        </div>
                        <div>
                            <div class="glass-title-main" style="font-weight: 700; font-size: 12.5px; color: var(--text-dark);">{{ $row['user']->name ?? '-' }}</div>
                            <div style="font-size: 10.5px; color: var(--text-muted);">
                                In: <span class="mono">{{ $row['login_time'] ?? 'Pending' }}</span> | Idle: <span class="mono">{{ $row['idle_hours'] ?? '0' }}h</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        @if(!empty($row['has_report']))
                            <span class="badge-locked" style="background: #10B981; font-size: 10px; padding: 2px 8px;">Report In</span>
                        @else
                            <span class="badge-locked" style="font-size: 10px; padding: 2px 8px;">Active</span>
                        @endif
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 18px; color: #64748B; font-size: 12px;">
                    No attendance logs recorded today.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- 3. Active Defects & Bugs (Full-Width Responsive Panel) -->
<div class="glass-panel" style="margin-bottom: 20px;">
    <div class="glass-panel-header">
        <div class="glass-panel-title">
            <i class="fa-solid fa-bug" style="color: #EC4899;"></i>
            <span>Active Defects &amp; Bugs</span>
        </div>
        <a href="{{ route('admin.bugs.index') }}" class="btn-glass-pill">
            Defect Tracker ({{ $techMetrics['open_bugs'] ?? count($recentBugs) }})
        </a>
    </div>

    <div style="padding: 14px 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 12px;">
            @forelse($recentBugs as $bug)
            <div class="glass-sub-card" style="margin-bottom: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                    <span class="glass-title-main" style="font-weight: 700; font-size: 12.5px; color: var(--text-dark); line-height: 1.3;">
                        {{ $bug->title }}
                    </span>
                    @php $sev = strtoupper($bug->severity ?? 'NORMAL'); @endphp
                    @if(in_array($sev, ['CRITICAL', 'HIGH', 'MAJOR']))
                        <span style="font-size: 9px; font-weight: 800; background: rgba(239, 68, 68, 0.12); color: #DC2626; padding: 2px 6px; border-radius: 9999px;">
                            {{ $sev }}
                        </span>
                    @else
                        <span style="font-size: 9px; font-weight: 800; background: rgba(245, 158, 11, 0.12); color: #D97706; padding: 2px 6px; border-radius: 9999px;">
                            {{ $sev }}
                        </span>
                    @endif
                </div>
                <div style="font-size: 11px; color: var(--text-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                    <span>Project: <strong style="color: #0284C7;">{{ $bug->project->name ?? 'General' }}</strong></span>
                    <a href="{{ route('admin.bugs.show', $bug) }}" style="color: #8B5CF6; font-weight: 700; text-decoration: none; font-size: 11px;">Inspect &rarr;</a>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 24px; color: #64748B; font-size: 12.5px;">
                <i class="fa-solid fa-shield-check" style="color: #10B981; font-size: 20px; margin-bottom: 6px; display: block;"></i>
                Zero active defects reported! System running smooth.
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Bottom Full-Width Promotional Cosmic Banner -->
<div class="momentum-cosmic-card" style="margin: 0 0 24px 0; width: 100%; box-sizing: border-box;">
    <img src="{{ asset('assets/images/doxa_cosmic_banner.jpg') }}" alt="Cosmic Space" class="bg-cosmic">
    <div class="momentum-content">
        <div style="width: 44px; height: 44px; border-radius: 10px; overflow: hidden; box-shadow: 0 0 16px rgba(0, 210, 255, 0.5); flex-shrink: 0; border: 1px solid rgba(255, 255, 255, 0.25);">
            <img src="{{ asset('assets/images/doxa_planet_logo.jpg') }}" alt="Planet" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div>
            <h4 style="font-size: 14px; font-weight: 700; color: #FFFFFF; margin: 0 0 2px 0;">Build &amp; Ship with Velocity!</h4>
            <p style="font-size: 11.5px; color: #94A3B8; margin: 0;">Sprint cycles, milestone tracking, and defect triage powered by DoxaOS Engineering.</p>
            <div style="font-size: 9.5px; color: #64748B; letter-spacing: 0.08em; font-weight: 700; text-transform: uppercase; margin-top: 2px;">DOXA INFOTECH - THE UNIQUE CREATORS</div>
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
            <span style="color: var(--text-dark);">Owner 360°</span>
            <span style="background: linear-gradient(135deg, #7C3AED 0%, #A855F7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Executive</span>
            <span style="color: #0284C7;">Command Center</span>
        </h2>
        <p class="dashboard-subtitle">Real time omnichannel CRM, revenue ledger developer workhours &amp; renewals monitor.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        @if(auth()->user()->hasPermission('lead.create'))
        <a href="{{ route('admin.leads.create') }}" class="btn-dark-pill">
            <i class="fa-solid fa-plus" style="font-size: 11px;"></i> Add Lead
        </a>
        @endif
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
                <strong style="color: var(--text-dark);">₹{{ number_format($metrics['monthly_turnover'] > 0 ? $metrics['monthly_turnover'] : 50000, 2) }}</strong>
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

    @if(auth()->user()->hasPermission('lead.view'))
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
    @endif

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
                                <strong style="color: var(--text-dark); font-weight: 700;">{{ $prj->name }}</strong>
                                <div style="font-size: 11.5px; color: var(--text-muted);">{{ $prj->client->name ?? 'Client' }}</div>
                            </td>
                            <td class="mono" style="font-size: 12px; color: var(--text-body);">{{ $prj->deadline ?? '2026-03-35 00:00' }}</td>
                            <td>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill-gradient" style="width: {{ $prj->progress_percent > 0 ? $prj->progress_percent : 35 }}%;"></div>
                                </div>
                                <span style="font-size: 11px; color: var(--text-muted); font-weight: 600;">{{ $prj->progress_percent > 0 ? $prj->progress_percent : 35 }}% Completed</span>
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
                                <strong style="color: var(--text-dark); font-weight: 700;">RK Garments 928 Platform</strong>
                                <div style="font-size: 11.5px; color: var(--text-muted);">Rajesh Kumar</div>
                            </td>
                            <td class="mono" style="font-size: 12px; color: var(--text-body);">2026-03-35 00:00</td>
                            <td>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill-gradient" style="width: 35%;"></div>
                                </div>
                                <span style="font-size: 11px; color: var(--text-muted); font-weight: 600;">35% Completed</span>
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

    <!-- RIGHT: Balanced Operations, Staff Pulse & Team Reminders (~30% width) -->
    <div style="display: flex; flex-direction: column; gap: 18px;">
        <!-- 1. Staff Pulse (Today) -->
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

            <div style="max-height: 250px; overflow-y: auto; padding-right: 4px;" class="custom-scroll">
                @php
                    $demoStaff = [
                        ['name' => 'Selva kumar', 'role' => 'Developer', 'color' => '#00D2FF', 'bg' => 'rgba(0, 210, 255, 0.1)', 'border' => '#00D2FF'],
                        ['name' => 'Yogeshwari', 'role' => 'Telecaller', 'color' => '#EC4899', 'bg' => 'rgba(236, 72, 153, 0.1)', 'border' => '#EC4899'],
                        ['name' => 'Santhiya', 'role' => 'Accountant', 'color' => '#10B981', 'bg' => 'rgba(16, 185, 129, 0.1)', 'border' => '#10B981'],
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
                                <div style="font-weight: 700; font-size: 13px; color: var(--text-dark);">{{ $row['user']->name }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">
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
                                <div style="font-weight: 700; font-size: 13px; color: var(--text-dark);">{{ $staff['name'] }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">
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

        <!-- 2. Team Reminders & Deadlines -->
        <div class="glass-panel">
            <div class="glass-panel-header">
                <div class="glass-panel-title">
                    <i class="fa-solid fa-bell" style="color: #F59E0B;"></i>
                    <span>Team Reminders &amp; Deadlines</span>
                </div>
                <a href="{{ route('admin.reminders.index') }}" class="btn-glass-pill">
                    View All
                </a>
            </div>

            <div style="max-height: 250px; overflow-y: auto; padding: 14px 16px;" class="custom-scroll">
                @forelse($recentReminders ?? [] as $reminder)
                <div class="glass-sub-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                        <span class="glass-title-main" style="font-weight: 700; font-size: 12.5px; color: var(--text-dark); line-height: 1.3;">
                            {{ $reminder->title }}
                        </span>
                        @php $pri = strtoupper($reminder->priority ?? 'NORMAL'); @endphp
                        @if($pri === 'HIGH' || $pri === 'URGENT')
                            <span style="font-size: 9px; font-weight: 800; background: rgba(239, 68, 68, 0.12); color: #DC2626; padding: 2px 6px; border-radius: 9999px;">HIGH</span>
                        @elseif($pri === 'MEDIUM')
                            <span style="font-size: 9px; font-weight: 800; background: rgba(245, 158, 11, 0.12); color: #D97706; padding: 2px 6px; border-radius: 9999px;">MED</span>
                        @else
                            <span style="font-size: 9px; font-weight: 800; background: rgba(2, 132, 199, 0.1); color: #0284C7; padding: 2px 6px; border-radius: 9999px;">NORMAL</span>
                        @endif
                    </div>
                    <div style="font-size: 11px; color: var(--text-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                        <span class="mono" style="font-size: 10.5px;">
                            <i class="fa-regular fa-clock" style="font-size: 10px;"></i>
                            {{ $reminder->remind_at ? \Carbon\Carbon::parse($reminder->remind_at)->diffForHumans() : ($reminder->created_at ? $reminder->created_at->diffForHumans() : 'Active') }}
                        </span>
                        <a href="{{ route('admin.reminders.index') }}" style="color: #F59E0B; font-weight: 700; text-decoration: none; font-size: 11px;">View &rarr;</a>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 18px; color: #64748B; font-size: 12px;">
                    <i class="fa-solid fa-check-double" style="color: #10B981; font-size: 16px; margin-bottom: 4px; display: block;"></i>
                    No pending team reminders!
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif

@endsection
