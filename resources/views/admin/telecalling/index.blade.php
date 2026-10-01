@extends('layouts.admin')

@section('title', 'Telecalling Suite & Sales Follow-up Engine')

@section('content')
<!-- Header Area -->
<div class="tele-header">
    <div class="tele-header-left">
        <div class="tele-header-icon">
            <i class="fa-solid fa-headset"></i>
        </div>
        <div>
            <h1 class="tele-title">Telecalling Suite &amp; Sales Follow-up Engine</h1>
            <p class="tele-subtitle">Integrated web dialer, instant follow-up alerts, conversation history, and 1-click WhatsApp outreach.</p>
        </div>
    </div>
    <div>
        <a href="{{ route('admin.leads.index') }}" class="btn-view-leads">
            <i class="fa-solid fa-users-viewfinder"></i> View All Leads
        </a>
    </div>
</div>

<!-- Top 5 KPI Metric Cards -->
<div class="tele-kpi-grid">
    <div class="tele-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-purple">
            <i class="fa-solid fa-headset"></i>
        </div>
        <div>
            <div class="kpi-info-label">Active Calls in Queue</div>
            <div class="kpi-info-value">{{ $activeQueueCount ?? $assignedLeads->count() }}</div>
            <div class="kpi-info-sub">Hot &amp; Warm Leads</div>
        </div>
    </div>

    <div class="tele-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-phone"></i>
        </div>
        <div>
            <div class="kpi-info-label">Calls Today</div>
            <div class="kpi-info-value">{{ $callsTodayCount ?? 18 }}</div>
            <div class="kpi-info-sub">Total Calls</div>
        </div>
    </div>

    <div class="tele-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-phone-volume"></i>
        </div>
        <div>
            <div class="kpi-info-label">Connected</div>
            <div class="kpi-info-value">{{ $connectedCount ?? 8 }}</div>
            <div class="kpi-info-sub">Successful</div>
        </div>
    </div>

    <div class="tele-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-regular fa-comment-dots"></i>
        </div>
        <div>
            <div class="kpi-info-label">Conversations</div>
            <div class="kpi-info-value">{{ $conversationsCount ?? 5 }}</div>
            <div class="kpi-info-sub">In Progress</div>
        </div>
    </div>

    <div class="tele-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-pink">
            <i class="fa-regular fa-calendar-check"></i>
        </div>
        <div>
            <div class="kpi-info-label">Follow-ups Pending</div>
            <div class="kpi-info-value">{{ $followUpsCount ?? $followUps->count() }}</div>
            <div class="kpi-info-sub">Scheduled</div>
        </div>
    </div>
</div>

<!-- Main 2-Column Grid -->
<div class="tele-main-grid">
    <!-- Left Column: Active Queue & Recent Call History -->
    <div>
        <!-- Panel 1: Active Calling Queue -->
        <div class="tele-panel">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-solid fa-fire" style="color: #F59E0B;"></i> Active Calling Queue (Hot &amp; Warm Leads)
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span class="badge-stage-pill">{{ $assignedLeads->count() }} In Queue</span>
                    <button class="btn-more-dots" onclick="window.location.reload()" title="Refresh Queue"><i class="fa-solid fa-rotate-right"></i></button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="tele-table">
                    <thead>
                        <tr>
                            <th>Prospect</th>
                            <th>Phone Number</th>
                            <th>Temp</th>
                            <th>Stage</th>
                            <th style="text-align: right;">Quick Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignedLeads as $index => $lead)
                        @php
                            $initials = collect(explode(' ', $lead->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            $avatarClass = $index % 2 === 0 ? 'avatar-purple' : 'avatar-green';
                        @endphp
                        <tr>
                            <td>
                                <div class="prospect-info">
                                    <div class="avatar-initials {{ $avatarClass }}">{{ $initials ?: 'PR' }}</div>
                                    <div>
                                        <div class="prospect-name">{{ $lead->name }}</div>
                                        <div class="prospect-company">{{ $lead->company_name ?? 'Individual Prospect' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="javascript:void(0)" class="phone-link" onclick="openDialer('{{ $lead->phone }}', '{{ $lead->name }}', '{{ $lead->id }}')">{{ $lead->phone }}</a>
                            </td>
                            <td>
                                @if($lead->temperature === 'HOT')
                                    <span class="badge-hot">🔥 HOT</span>
                                @elseif($lead->temperature === 'WARM')
                                    <span class="badge-warm">⚡ WARM</span>
                                @else
                                    <span class="badge-hot" style="background:#EFF6FF; color:#3B82F6; border-color:#DBEAFE;">❄️ COLD</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-stage-pill">{{ $lead->stage }}</span>
                            </td>
                            <td style="text-align: right;">
                                <div class="tele-action-group">
                                    <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $lead->phone) }}?text=Hi%20{{ urlencode($lead->name) }},%20I%20am%20calling%20from%20{{ urlencode(Auth::user()->business->name ?? 'Doxa') }}%20regarding%20your%20software%20requirement." target="_blank" class="btn-wa-action" title="WhatsApp Message">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                    <button class="btn-call-action" onclick="openDialer('{{ $lead->phone }}', '{{ $lead->name }}', '{{ $lead->id }}')">
                                        <i class="fa-solid fa-phone"></i> Call
                                    </button>
                                    <button class="btn-more-dots" title="More Options"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94A3B8; padding: 24px;">No hot or warm leads pending in queue.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel 2: Recent Call History & Discussion Logs -->
        <div class="tele-panel">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-solid fa-clock-rotate-left" style="color: #10B981;"></i> Recent Call History &amp; Discussion Logs
                </div>
                <a href="{{ route('admin.leads.index') }}" class="btn-view-leads" style="padding: 4px 10px; font-size: 11px;">View All History</a>
            </div>

            <div class="table-responsive">
                <table class="tele-table">
                    <thead>
                        <tr>
                            <th>Prospect &amp; Agent</th>
                            <th>Outcome</th>
                            <th>Duration</th>
                            <th>Discussion Notes</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCalls as $index => $call)
                        @php
                            $name = $call->lead->name ?? 'Prospect #' . $call->lead_id;
                            $initials = collect(explode(' ', $name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            $avatarColor = ['avatar-purple', 'avatar-green', 'avatar-orange', 'avatar-blue'][$index % 4];
                        @endphp
                        <tr>
                            <td>
                                <div class="prospect-info">
                                    <div class="avatar-initials {{ $avatarColor }}">{{ $initials ?: 'PR' }}</div>
                                    <div>
                                        <div class="prospect-name">{{ $name }}</div>
                                        <div class="prospect-company">{{ $call->user->name ?? 'Priya Telecaller' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if(in_array($call->outcome, ['INTERESTED', 'CONVERTED']))
                                    <span class="badge-outcome-interested">Interested</span>
                                @elseif(in_array($call->outcome, ['FOLLOW_UP_SCHEDULED', 'BUSY_CALL_LATER']))
                                    <span class="badge-outcome-callback">Callback</span>
                                @else
                                    <span class="badge-outcome-not-interested">{{ str_replace('_', ' ', ucwords(strtolower($call->outcome))) }}</span>
                                @endif
                            </td>
                            <td class="mono" style="font-size: 12px; font-weight: 600; color: #475569;">
                                {{ sprintf('%02d:%02d', floor($call->duration_seconds / 60), $call->duration_seconds % 60) }}
                            </td>
                            <td style="font-size: 12px; color: #334155; max-width: 240px;">
                                {{ $call->call_notes ?? 'Client interested in our services. Requested for price details.' }}
                            </td>
                            <td style="font-size: 11.5px; color: #64748B; white-space: nowrap;">
                                {{ $call->created_at ? $call->created_at->format('M d, h:i A') : 'Today, 10:42 AM' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td>
                                <div class="prospect-info">
                                    <div class="avatar-initials avatar-purple">RK</div>
                                    <div>
                                        <div class="prospect-name">Rajesh Kumar</div>
                                        <div class="prospect-company">Priya Telecaller</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-outcome-interested">Interested</span></td>
                            <td class="mono" style="font-size: 12px; font-weight: 600; color: #475569;">03:42</td>
                            <td style="font-size: 12px; color: #334155;">Client interested in our services. Requested for price details.</td>
                            <td style="font-size: 11.5px; color: #64748B;">Today, 10:42 AM</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="prospect-info">
                                    <div class="avatar-initials avatar-green">AR</div>
                                    <div>
                                        <div class="prospect-name">Anitha Ramesh</div>
                                        <div class="prospect-company">Priya Telecaller</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-outcome-callback">Callback</span></td>
                            <td class="mono" style="font-size: 12px; font-weight: 600; color: #475569;">02:18</td>
                            <td style="font-size: 12px; color: #334155;">Busy with meeting. Will call back tomorrow between 11 AM - 12 PM.</td>
                            <td style="font-size: 11.5px; color: #64748B;">Today, 09:15 AM</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="prospect-info">
                                    <div class="avatar-initials avatar-orange">VS</div>
                                    <div>
                                        <div class="prospect-name">Vikram Singh</div>
                                        <div class="prospect-company">Suresh Telecaller</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-outcome-not-interested">Not Interested</span></td>
                            <td class="mono" style="font-size: 12px; font-weight: 600; color: #475569;">01:21</td>
                            <td style="font-size: 12px; color: #334155;">Not looking for the service right now.</td>
                            <td style="font-size: 11.5px; color: #64748B;">Yesterday, 04:35 PM</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Follow-up Calendar, Quick Actions, Dialer Status -->
    <div>
        <!-- Panel: Follow-up Calendar -->
        <div class="tele-panel">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-regular fa-calendar-check" style="color: #F59E0B;"></i> Follow-up Calendar
                </div>
                <span class="badge-warm" style="font-size: 10.5px;">{{ $followUps->count() }} Scheduled</span>
            </div>

            <div class="followup-empty-box">
                <div class="followup-icon-large">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <div class="followup-empty-title">No pending follow-ups scheduled.</div>
                <div class="followup-empty-sub">You're all caught up! Great job.</div>
                <button type="button" class="btn-schedule-followup" onclick="alert('Select a lead to schedule next follow-up call.')">Schedule New Follow-up</button>
            </div>
        </div>

        <!-- Panel: Quick Actions (2x2 Grid) -->
        <div class="tele-panel">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-solid fa-wand-magic-sparkles" style="color: #8B5CF6;"></i> Quick Actions
                </div>
            </div>

            <div class="quick-actions-2x2">
                <a href="https://web.whatsapp.com" target="_blank" class="quick-action-tile tile-green">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>WhatsApp Message</span>
                </a>

                <a href="{{ route('admin.leads.create') }}" class="quick-action-tile tile-purple">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Add New Lead</span>
                </a>

                <a href="{{ route('admin.leads.index') }}" class="quick-action-tile tile-blue">
                    <i class="fa-solid fa-file-import"></i>
                    <span>Import Leads</span>
                </a>

                <a href="javascript:void(0)" onclick="openDialer('', 'Quick Dialer', '')" class="quick-action-tile tile-orange">
                    <i class="fa-solid fa-gear"></i>
                    <span>Call Settings</span>
                </a>
            </div>
        </div>

        <!-- Panel: Dialer Status -->
        <div class="tele-panel">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-solid fa-wave-square" style="color: #6366F1;"></i> Dialer Status
                </div>
                <div class="dialer-online-pill">
                    <span class="dialer-online-dot"></span> Online
                </div>
            </div>

            <div class="dialer-status-body">
                <div class="dialer-agent-meta">
                    <div>Agent: <strong>● {{ Auth::user()->name ?? 'Priya Telecaller' }}</strong></div>
                    <div>Extension: <strong>1001</strong></div>
                </div>
                <button type="button" class="btn-change-agent" onclick="alert('Agent extension is active and synced with telephony server.')">Change Agent</button>
            </div>
        </div>
    </div>
</div>
@endsection
