@extends('layouts.admin')

@section('title', 'Telecalling Suite & Sales Follow-up Engine')

@section('content')
<!-- Header Area -->
<div class="tele-header" style="margin-bottom: 16px;">
    <div class="tele-header-left">
        <div class="tele-header-icon" style="width: 38px; height: 38px; font-size: 16px;">
            <i class="fa-solid fa-headset"></i>
        </div>
        <div>
            <h1 class="tele-title" style="font-size: 18px; margin-bottom: 2px;">Telecalling &amp; Sales Workspace</h1>
            <p class="tele-subtitle" style="font-size: 12.5px;">Active calling queue, follow-ups, and live call logs</p>
        </div>
    </div>
    <div style="display: flex; align-items: center; gap: 8px;">
        <a href="{{ route('admin.leads.index') }}" class="btn-view-leads" style="padding: 7px 13px; font-size: 12.5px; border-radius: 10px;">
            <i class="fa-solid fa-users-viewfinder"></i> All Leads
        </a>
        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.create'))
        <a href="{{ route('admin.leads.create') }}" class="btn-tele-primary" style="padding: 7px 15px; font-size: 12.5px; border-radius: 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-plus"></i> Add Lead
        </a>
        @endif
    </div>
</div>

<!-- Streamlined Modern Stats Ribbon (Single compact bar) -->
<!-- Streamlined Modern Stats Ribbon (Clickable Buttons) -->
<div class="tele-stats-ribbon">
    <button type="button" class="stat-item active" onclick="switchTeleTab('queue', document.querySelector('.tele-nav-tabs .tele-tab-btn:nth-child(1)')); highlightStatItem(this);" title="View Active Calling Queue">
        <div class="stat-item-icon"><i class="fa-solid fa-headset" style="color: #4F46E5;"></i></div>
        <div class="stat-item-content">
            <span class="stat-item-num">{{ $activeQueueCount ?? $assignedLeads->count() }}</span>
            <span class="stat-item-label">In Calling Queue</span>
        </div>
    </button>
    <div class="stat-divider"></div>
    <button type="button" class="stat-item" onclick="switchTeleTab('history', document.querySelector('.tele-nav-tabs .tele-tab-btn:nth-child(2)')); highlightStatItem(this);" title="View Today's Call Logs">
        <div class="stat-item-icon"><i class="fa-solid fa-phone" style="color: #0EA5E9;"></i></div>
        <div class="stat-item-content">
            <span class="stat-item-num">{{ $callsTodayCount ?? 0 }}</span>
            <span class="stat-item-label">Calls Today</span>
        </div>
    </button>
    <div class="stat-divider"></div>
    <button type="button" class="stat-item" onclick="switchTeleTab('history', document.querySelector('.tele-nav-tabs .tele-tab-btn:nth-child(2)')); filterCallHistoryTable('connected'); highlightStatItem(this);" title="View Connected Calls">
        <div class="stat-item-icon"><i class="fa-solid fa-phone-volume" style="color: #10B981;"></i></div>
        <div class="stat-item-content">
            <span class="stat-item-num">{{ $connectedCount ?? 0 }}</span>
            <span class="stat-item-label">Connected</span>
        </div>
    </button>
    <div class="stat-divider"></div>
    <button type="button" class="stat-item" onclick="switchTeleTab('history', document.querySelector('.tele-nav-tabs .tele-tab-btn:nth-child(2)')); filterCallHistoryTable('discussion'); highlightStatItem(this);" title="View In-Discussion Calls">
        <div class="stat-item-icon"><i class="fa-regular fa-comments" style="color: #F59E0B;"></i></div>
        <div class="stat-item-content">
            <span class="stat-item-num">{{ $conversationsCount ?? 0 }}</span>
            <span class="stat-item-label">In Discussion</span>
        </div>
    </button>
    <div class="stat-divider"></div>
    <button type="button" class="stat-item" onclick="switchTeleTab('followups', document.querySelector('.tele-nav-tabs .tele-tab-btn:nth-child(3)')); highlightStatItem(this);" title="View Scheduled Callbacks">
        <div class="stat-item-icon"><i class="fa-regular fa-calendar-check" style="color: #8B5CF6;"></i></div>
        <div class="stat-item-content">
            <span class="stat-item-num">{{ $followUpsCount ?? $followUps->count() }}</span>
            <span class="stat-item-label">Follow-ups</span>
        </div>
    </button>
</div>

<!-- Main 2-Column Workspace Grid -->
<div class="tele-main-grid">
    <!-- Left Column: Master Workspace with Clean Tabs -->
    <div style="display: flex; flex-direction: column;">
        <div class="tele-panel" style="margin-bottom: 0; flex: 1; display: flex; flex-direction: column;">
            <!-- Tabs Navigation Bar -->
            <div class="tele-tabs-bar">
                <div class="tele-nav-tabs">
                    <button type="button" class="tele-tab-btn active" onclick="switchTeleTab('queue', this)">
                        <i class="fa-solid fa-fire-flame-curved" style="color: #EF4444;"></i>
                        <span>Active Queue</span>
                        <span class="tele-tab-badge" id="queueBadgeCount">{{ $assignedLeads->count() }}</span>
                    </button>
                    <button type="button" class="tele-tab-btn" onclick="switchTeleTab('history', this)">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Recent History</span>
                        <span class="tele-tab-badge">{{ $recentCalls->count() }}</span>
                    </button>
                    <button type="button" class="tele-tab-btn" onclick="switchTeleTab('recordings', this)">
                        <i class="fa-solid fa-microphone-lines" style="color: #6366F1;"></i>
                        <span>Call Recordings</span>
                        <span class="tele-tab-badge" style="background: rgba(99, 102, 241, 0.15); color: #6366F1;">{{ $recordingsCount ?? $recentCalls->whereNotNull('recording_file_path')->count() }}</span>
                    </button>
                    <button type="button" class="tele-tab-btn" onclick="switchTeleTab('followups', this)">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Scheduled Callbacks</span>
                        <span class="tele-tab-badge">{{ $followUps->count() }}</span>
                    </button>
                </div>

                <div class="tele-tab-tools">
                    <div class="tele-search-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="teleFilterInput" class="tele-search-input" placeholder="Search queue..." onkeyup="filterTeleQueue(this.value)">
                    </div>
                    <button class="btn-panel-action" onclick="window.location.reload()" title="Refresh">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                </div>
            </div>

            <!-- Tab 1: Active Calling Queue -->
            <div id="tab-pane-queue" class="tele-tab-pane active" style="flex: 1;">
                <div class="table-responsive" style="overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; width: 100%; min-height: 280px;">
                    <table class="tele-table" id="queueTable" style="min-width: 650px !important; width: 100%;">
                        <thead>
                            <tr>
                                <th>Prospect</th>
                                <th>Phone Number</th>
                                <th>Temp</th>
                                <th>Stage</th>
                                <th style="text-align: right;">Quick Action</th>
                            </tr>
                        </thead>
                        <tbody id="queueTableBody">
                            @forelse($assignedLeads as $index => $lead)
                            @php
                                $initials = collect(explode(' ', $lead->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                $stageFormatted = ucwords(strtolower(str_replace(['_', '-'], ' ', $lead->stage ?? 'New Lead')));
                            @endphp
                            <tr class="queue-row" data-name="{{ strtolower($lead->name) }}" data-phone="{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" data-company="{{ strtolower($lead->company_name ?? '') }}">
                                <td>
                                    <div class="prospect-info">
                                        <div class="avatar-initials">{{ $initials ?: 'PR' }}</div>
                                        <div>
                                            <div class="prospect-name">{{ $lead->name }}</div>
                                            <div class="prospect-company">{{ $lead->company_name ?? 'Individual Prospect' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="javascript:void(0)" class="phone-link" onclick="openDialer('{{ $lead->phone }}', '{{ addslashes($lead->name) }}', '{{ $lead->id }}')">
                                        {{ $lead->phone }}
                                    </a>
                                </td>
                                <td>
                                    @if(strtoupper($lead->temperature) === 'HOT')
                                        <span class="badge-temp badge-temp-hot"><span class="temp-dot"></span>Hot</span>
                                    @elseif(strtoupper($lead->temperature) === 'WARM')
                                        <span class="badge-temp badge-temp-warm"><span class="temp-dot"></span>Warm</span>
                                    @else
                                        <span class="badge-temp badge-temp-cold"><span class="temp-dot"></span>Cold</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-stage-pill">{{ $stageFormatted }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <div class="tele-action-group" style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 5px;">
                                        <!-- Edit Lead Button -->
                                        <a href="{{ route('admin.leads.edit', $lead->id) }}" class="btn-action-icon" style="width: 30px; height: 30px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer; transition: all 0.15s ease;" title="Edit Lead">
                                            <i class="fa-solid fa-pen-to-square" style="font-size: 11.5px;"></i>
                                        </a>
                                        <!-- Call Button -->
                                        <button type="button" class="btn-action-icon" style="width: 30px; height: 30px; border-radius: 8px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #2563EB; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" onclick="openDialer('{{ $lead->phone }}', '{{ addslashes($lead->name) }}', '{{ $lead->id }}')" title="Start Voice Call">
                                            <i class="fa-solid fa-phone" style="font-size: 11.5px;"></i>
                                        </button>
                                        <!-- WhatsApp Button -->
                                        <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $lead->phone) }}?text=Hi%20{{ urlencode($lead->name) }},%20I%20am%20calling%20from%20{{ urlencode(Auth::user()->business->name ?? 'Doxa') }}%20regarding%20your%20software%20requirement." target="_blank" class="btn-action-icon btn-wa-action" style="width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;" title="Open WhatsApp Chat">
                                            <i class="fa-brands fa-whatsapp" style="font-size: 12.5px;"></i>
                                        </a>
                                        <!-- More Options Dropdown -->
                                        <div class="tele-dropdown-wrap">
                                            <button type="button" class="btn-action-icon btn-more-dots" style="width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;" onclick="toggleTeleDropdown(event, 'tele-menu-{{ $lead->id }}')" title="More Options">
                                                <i class="fa-solid fa-ellipsis-vertical" style="font-size: 11.5px;"></i>
                                            </button>
                                            <div class="tele-dropdown-menu" id="tele-menu-{{ $lead->id }}">
                                                <a href="{{ route('admin.leads.edit', $lead->id) }}" class="tele-dropdown-item">
                                                    <i class="fa-solid {{ auth()->user()->hasPermission('lead.edit') ? 'fa-pen-to-square' : 'fa-eye' }}"></i>
                                                    <span>{{ auth()->user()->hasPermission('lead.edit') ? 'Edit Lead Details' : 'View Lead Details' }}</span>
                                                </a>
                                                <button type="button" class="tele-dropdown-item" onclick="openFollowupModal('{{ $lead->id }}', '{{ addslashes($lead->name) }}')">
                                                    <i class="fa-regular fa-calendar-plus" style="color: #4F46E5;"></i>
                                                    <span>Schedule Follow-up</span>
                                                </button>
                                                <a href="{{ route('admin.quotations.create', ['lead_id' => $lead->id]) }}" class="tele-dropdown-item">
                                                    <i class="fa-solid fa-file-invoice-dollar" style="color: #0EA5E9;"></i>
                                                    <span>Create Quotation</span>
                                                </a>
                                                <button type="button" class="tele-dropdown-item" onclick="openDialer('{{ $lead->phone }}', '{{ addslashes($lead->name) }}', '{{ $lead->id }}')">
                                                    <i class="fa-solid fa-phone" style="color: #2563EB;"></i>
                                                    <span>Open Web Dialer</span>
                                                </button>
                                                <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $lead->phone) }}?text=Hi%20{{ urlencode($lead->name) }},%20I%20am%20calling%20from%20{{ urlencode(Auth::user()->business->name ?? 'Doxa') }}%20regarding%20your%20software%20requirement." target="_blank" class="tele-dropdown-item">
                                                    <i class="fa-brands fa-whatsapp" style="color: #16A34A;"></i>
                                                    <span>WhatsApp Chat</span>
                                                </a>
                                                <div class="tele-dropdown-divider"></div>
                                                <button type="button" class="tele-dropdown-item" onclick="copyLeadPhone('{{ $lead->phone }}')">
                                                    <i class="fa-regular fa-copy"></i>
                                                    <span>Copy Phone Number</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr id="emptyQueueRow">
                                <td colspan="5" style="text-align: center; color: #94A3B8; padding: 36px 18px;">
                                    <i class="fa-regular fa-circle-check" style="font-size: 26px; color: #10B981; display: block; margin-bottom: 8px;"></i>
                                    No pending hot or warm leads in your queue.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Recent Call History -->
            <div id="tab-pane-history" class="tele-tab-pane">
                <div class="table-responsive" style="overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; width: 100%; scrollbar-width: none; -ms-overflow-style: none;">
                    <table class="tele-table" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Prospect</th>
                                <th>Call Recording &amp; Audio</th>
                                <th>Recorder (Staff)</th>
                                <th>Call Time &amp; Duration</th>
                                <th>Outcome</th>
                                <th>Discussion Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCalls as $index => $call)
                            @php
                                $name = $call->lead->name ?? 'Prospect #' . $call->lead_id;
                                $initials = collect(explode(' ', $name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                $agentName = $call->user->name ?? 'Telecalling Agent';
                                $agentInitials = collect(explode(' ', $agentName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            @endphp
                            <tr>
                                <td>
                                    <div class="prospect-info">
                                        <div class="avatar-initials">{{ $initials ?: 'PR' }}</div>
                                        <div>
                                            <div class="prospect-name">{{ $name }}</div>
                                            <div class="prospect-company">{{ $call->lead->company_name ?? 'Individual Prospect' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($call->recording_url)
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <audio controls preload="none" src="{{ $call->recording_url }}" style="height: 30px; max-width: 190px; outline: none; border-radius: 20px;"></audio>
                                            <a href="{{ $call->recording_url }}" download class="btn-action-icon" style="width: 28px; height: 28px; border-radius: 50%; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; text-decoration: none;" title="Download Call Recording">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        </div>
                                    @else
                                        <span style="font-size: 11px; color: #94A3B8; display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fa-solid fa-microphone-slash"></i> Live Session Only
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 26px; height: 26px; border-radius: 50%; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; border: 1px solid rgba(99, 102, 241, 0.2);">
                                            {{ $agentInitials ?: 'AG' }}
                                        </div>
                                        <div>
                                            <div style="font-size: 12px; font-weight: 700; color: #0F172A;">{{ $agentName }}</div>
                                            <div style="font-size: 10.5px; color: #64748B;">{{ ucfirst(str_replace('_', ' ', $call->user->role ?? 'Telecaller')) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 700; color: #0F172A;">
                                        {{ $call->created_at ? $call->created_at->format('d M Y, h:i A') : 'Today' }}
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                        <span class="font-mono" style="font-size: 10.5px; font-weight: 700; color: #2563EB; background: #EFF6FF; padding: 1px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px;">
                                            <i class="fa-regular fa-clock" style="font-size: 9.5px;"></i>
                                            {{ sprintf('%02d:%02d', floor($call->duration_seconds / 60), $call->duration_seconds % 60) }}
                                        </span>
                                        <span style="font-size: 10.5px; color: #94A3B8;">{{ $call->created_at ? $call->created_at->diffForHumans() : '' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if(in_array($call->outcome, ['INTERESTED', 'CONVERTED']))
                                        <span class="badge-outcome badge-outcome-interested">Interested</span>
                                    @elseif(in_array($call->outcome, ['FOLLOW_UP_SCHEDULED', 'BUSY_CALL_LATER']))
                                        <span class="badge-outcome badge-outcome-callback">Callback</span>
                                    @else
                                        <span class="badge-outcome badge-outcome-not-interested">{{ ucwords(strtolower(str_replace('_', ' ', $call->outcome))) }}</span>
                                    @endif
                                </td>
                                <td style="font-size: 12px; color: #334155; max-width: 200px; line-height: 1.4;">
                                    {{ $call->call_notes ?? 'No discussion notes logged.' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: #94A3B8; padding: 32px 18px;">
                                    <i class="fa-regular fa-clock" style="font-size: 24px; color: #94A3B8; display: block; margin-bottom: 8px;"></i>
                                    No calls logged yet today.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 3: Dedicated Call Recordings Archive -->
            <div id="tab-pane-recordings" class="tele-tab-pane">
                <div class="table-responsive" style="overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; width: 100%; scrollbar-width: none; -ms-overflow-style: none;">
                    <table class="tele-table" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Prospect &amp; Contact</th>
                                <th>Call Recording Playback</th>
                                <th>Recorder (Staff)</th>
                                <th>Recorded Date &amp; Time</th>
                                <th>Duration</th>
                                <th>Outcome</th>
                                <th style="text-align: right;">Quick Redial</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recordings as $rec)
                            @php
                                $rName = $rec->lead->name ?? 'Prospect #' . $rec->lead_id;
                                $rInitials = collect(explode(' ', $rName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                $rAgent = $rec->user->name ?? 'Telecalling Agent';
                                $rAgentInit = collect(explode(' ', $rAgent))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            @endphp
                            <tr>
                                <td>
                                    <div class="prospect-info">
                                        <div class="avatar-initials">{{ $rInitials ?: 'PR' }}</div>
                                        <div>
                                            <div class="prospect-name">{{ $rName }}</div>
                                            <div class="prospect-company">{{ $rec->lead->phone ?? 'No Phone' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <audio controls preload="none" src="{{ $rec->recording_url }}" style="height: 32px; max-width: 210px; outline: none; border-radius: 20px;"></audio>
                                        <a href="{{ $rec->recording_url }}" download class="btn-action-icon" style="width: 30px; height: 30px; border-radius: 50%; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; text-decoration: none;" title="Download Recording">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 28px; height: 28px; border-radius: 50%; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 10.5px; font-weight: 700; border: 1px solid rgba(99, 102, 241, 0.2);">
                                            {{ $rAgentInit ?: 'AG' }}
                                        </div>
                                        <div>
                                            <div style="font-size: 12.5px; font-weight: 700; color: #0F172A;">{{ $rAgent }}</div>
                                            <div style="font-size: 10.5px; color: #64748B;">{{ ucfirst(str_replace('_', ' ', $rec->user->role ?? 'Telecaller')) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 700; color: #0F172A;">
                                        {{ $rec->created_at ? $rec->created_at->format('d M Y, h:i A') : 'Today' }}
                                    </div>
                                    <div style="font-size: 10.5px; color: #64748B;">
                                        {{ $rec->created_at ? $rec->created_at->diffForHumans() : '' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="font-mono" style="font-size: 11px; font-weight: 700; color: #047857; background: #ECFDF5; padding: 2px 7px; border-radius: 5px; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ sprintf('%02d:%02d', floor($rec->duration_seconds / 60), $rec->duration_seconds % 60) }}
                                    </span>
                                </td>
                                <td>
                                    @if(in_array($rec->outcome, ['INTERESTED', 'CONVERTED']))
                                        <span class="badge-outcome badge-outcome-interested">Interested</span>
                                    @elseif(in_array($rec->outcome, ['FOLLOW_UP_SCHEDULED', 'BUSY_CALL_LATER']))
                                        <span class="badge-outcome badge-outcome-callback">Callback</span>
                                    @else
                                        <span class="badge-outcome badge-outcome-not-interested">{{ ucwords(strtolower(str_replace('_', ' ', $rec->outcome))) }}</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <button class="btn-call-action" onclick="openDialer('{{ $rec->lead?->phone }}', '{{ addslashes($rec->lead?->name ?? 'Lead') }}', '{{ $rec->lead_id }}')" title="Redial Lead">
                                        <i class="fa-solid fa-phone"></i> Redial
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" style="text-align: center; color: #94A3B8; padding: 36px 18px;">
                                    <i class="fa-solid fa-microphone-slash" style="font-size: 26px; color: #94A3B8; display: block; margin-bottom: 8px;"></i>
                                    No recorded calls available yet. Use the Web Dialer to make recorded calls.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 4: Scheduled Follow-ups -->
            <div id="tab-pane-followups" class="tele-tab-pane">
                <div class="table-responsive" style="overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; width: 100%;">
                    <table class="tele-table" style="min-width: 650px !important; width: 100%;">
                        <thead>
                            <tr>
                                <th>Prospect</th>
                                <th>Scheduled Time</th>
                                <th>Agenda / Notes</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($followUps as $fu)
                            <tr>
                                <td>
                                    <div class="prospect-info">
                                        <div class="avatar-initials">{{ strtoupper(substr($fu->lead->name ?? 'P', 0, 2)) }}</div>
                                        <div>
                                            <div class="prospect-name">{{ $fu->lead->name ?? 'Prospect #' . $fu->lead_id }}</div>
                                            <div class="prospect-company">{{ $fu->lead->phone ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size: 12px; color: #0F172A; font-weight: 600;">
                                    <i class="fa-regular fa-clock" style="color: #64748B; margin-right: 4px;"></i>
                                    {{ \Carbon\Carbon::parse($fu->scheduled_at)->format('M d, h:i A') }}
                                </td>
                                <td style="font-size: 12px; color: #475569; max-width: 250px;">
                                    {{ $fu->note ?? 'Callback scheduled' }}
                                </td>
                                <td style="text-align: right;">
                                    @if($fu->lead)
                                    <button class="btn-call-action" onclick="openDialer('{{ $fu->lead->phone }}', '{{ addslashes($fu->lead->name) }}', '{{ $fu->lead->id }}')">
                                        <i class="fa-solid fa-phone"></i> Call
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #94A3B8; padding: 36px 18px;">
                                    <i class="fa-regular fa-calendar-check" style="font-size: 24px; color: #10B981; display: block; margin-bottom: 8px;"></i>
                                    No pending callbacks scheduled.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination Placed Outside / Below Container & Left-Aligned -->
        @if(isset($assignedLeads) && method_exists($assignedLeads, 'links'))
        <div id="teleQueuePagination" class="doxa-table-pagination-outside" style="margin-top: 8px; margin-bottom: 8px;">
            {{ $assignedLeads->links() }}
        </div>
        @endif
    </div>

    <!-- Right Column: Quick Dialer Companion & Shortcuts -->
    <div>
        <!-- Quick Direct Dialer Box -->
        <div class="tele-quick-dial-box">
            <div class="tele-agent-pill">
                <div class="tele-agent-pill-info">
                    <i class="fa-solid fa-user-check" style="color: #4F46E5;"></i>
                    <span>{{ Auth::user()->name ?? 'Yogeshwari' }}</span>
                </div>
                <div class="tele-agent-pill-status">
                    <span class="dialer-online-dot"></span> Online
                </div>
            </div>

            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 8px;">
                Direct Web Dialer
            </div>
            
            <div class="tele-quick-dial-input-group">
                <input type="tel" id="quickDialInput" class="tele-quick-dial-input" placeholder="Type phone number..." onkeydown="if(event.key === 'Enter') handleQuickDial()">
                <button type="button" class="btn-quick-call" onclick="handleQuickDial()">
                    <i class="fa-solid fa-phone"></i> Dial
                </button>
            </div>

            <button type="button" onclick="openDialer('', 'Manual Dialpad', '')" style="margin-top: 10px; width: 100%; padding: 7px 12px; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 8px; font-size: 11.5px; font-weight: 600; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; font-family: 'Plus Jakarta Sans', sans-serif;">
                <i class="fa-solid fa-calculator"></i> Open Full Dialpad
            </button>
        </div>

        <!-- Today's Callbacks Box (Compact) -->
        <div class="tele-panel" style="margin-bottom: 18px;">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-regular fa-calendar-check"></i> Upcoming Callbacks
                </div>
                <span class="panel-header-badge">{{ $followUps->count() }}</span>
            </div>

            @if($followUps->count() > 0)
                <div>
                    @foreach($followUps->take(4) as $fu)
                    <div class="tele-compact-callback">
                        <div>
                            <div class="tele-cc-lead">{{ $fu->lead->name ?? 'Prospect #' . $fu->lead_id }}</div>
                            <div class="tele-cc-time">
                                <i class="fa-regular fa-clock"></i>
                                {{ \Carbon\Carbon::parse($fu->scheduled_at)->format('h:i A') }}
                            </div>
                        </div>
                        <div class="tele-cc-actions">
                            @if($fu->lead)
                            <button type="button" class="btn-cc-call" title="Call Now" onclick="openDialer('{{ $fu->lead->phone }}', '{{ addslashes($fu->lead->name) }}', '{{ $fu->lead->id }}')">
                                <i class="fa-solid fa-phone"></i>
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div style="padding: 18px 16px; text-align: center; color: #94A3B8; font-size: 12px;">
                    <i class="fa-regular fa-circle-check" style="color: #10B981; font-size: 16px; margin-bottom: 4px; display: block;"></i>
                    No callbacks pending for today.
                    <div style="margin-top: 8px;">
                        <button type="button" class="btn-schedule-followup" style="padding: 5px 12px; font-size: 11.5px;" onclick="openFollowupModal('{{ $assignedLeads->first()->id ?? '' }}', '{{ addslashes($assignedLeads->first()->name ?? 'Prospect') }}')">
                            + Schedule Follow-up
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Quick Shortcuts List -->
        <div class="tele-panel">
            <div class="tele-panel-header">
                <div class="tele-panel-title">
                    <i class="fa-solid fa-bolt"></i> Quick Shortcuts
                </div>
            </div>
            <div class="quick-actions-list">
                <a href="https://web.whatsapp.com" target="_blank" class="quick-action-row">
                    <div class="qa-icon-wrap"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="qa-content">
                        <span class="qa-name">WhatsApp Web</span>
                        <span class="qa-desc">Open chat interface</span>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square qa-arrow" style="font-size: 10px;"></i>
                </a>

                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.create'))
                <a href="{{ route('admin.leads.create') }}" class="quick-action-row">
                    <div class="qa-icon-wrap"><i class="fa-solid fa-user-plus"></i></div>
                    <div class="qa-content">
                        <span class="qa-name">Add Prospect Lead</span>
                        <span class="qa-desc">Create lead record</span>
                    </div>
                    <i class="fa-solid fa-chevron-right qa-arrow"></i>
                </a>
                @endif

                <a href="{{ route('admin.leads.index') }}" class="quick-action-row">
                    <div class="qa-icon-wrap"><i class="fa-solid fa-file-import"></i></div>
                    <div class="qa-content">
                        <span class="qa-name">All Leads Pipeline</span>
                        <span class="qa-desc">View entire CRM database</span>
                    </div>
                    <i class="fa-solid fa-chevron-right qa-arrow"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Schedule Follow-up Modal -->
<div id="teleFollowupModal" class="tele-modal-backdrop" style="display: none;">
    <div class="tele-modal-dialog">
        <div class="tele-modal-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-regular fa-calendar-plus"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif;">Schedule Follow-up Call</h3>
                    <p id="followupLeadName" style="margin: 2px 0 0 0; font-size: 12px; color: #64748B;">For lead</p>
                </div>
            </div>
            <button type="button" class="btn-tele-modal-close" onclick="closeFollowupModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.followups.store') }}">
            @csrf
            <input type="hidden" name="lead_id" id="modal_lead_id" value="">
            <div style="padding: 18px 22px;">
                <div style="margin-bottom: 14px;">
                    <label class="form-label-custom">Follow-up Date &amp; Time <span style="color: #EF4444;">*</span></label>
                    <input type="datetime-local" name="scheduled_at" id="modal_scheduled_at" class="form-control-custom" required>
                </div>
                <div style="margin-bottom: 14px;">
                    <label class="form-label-custom">Reminder Alert Before</label>
                    <select name="remind_before_minutes" class="form-select-custom">
                        <option value="5">5 Minutes Before</option>
                        <option value="15" selected>15 Minutes Before</option>
                        <option value="30">30 Minutes Before</option>
                        <option value="60">1 Hour Before</option>
                        <option value="1440">1 Day Before</option>
                    </select>
                </div>
                <div style="margin-bottom: 4px;">
                    <label class="form-label-custom">Discussion Agenda / Notes <span style="color: #EF4444;">*</span></label>
                    <textarea name="note" class="form-textarea-custom" rows="3" placeholder="e.g., Client requested quotation discussion and demo call..." required></textarea>
                </div>
            </div>
            <div style="padding: 14px 22px; display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; background: #F8FAFC;">
                <button type="button" class="btn-tele-cancel" onclick="closeFollowupModal()">Cancel</button>
                <button type="submit" class="btn-tele-primary">Save Schedule</button>
            </div>
        </form>
    </div>
</div>

<script>
// Toggle Telecalling Three-Dots Dropdown (Positions above button & div box so it never clips)
function toggleTeleDropdown(e, menuId) {
    e.stopPropagation();
    const btn = e.currentTarget;
    const targetMenu = document.getElementById(menuId);
    if (!targetMenu) return;
    
    const isOpen = targetMenu.classList.contains('show');
    
    // Close all open dropdowns first
    document.querySelectorAll('.tele-dropdown-menu').forEach(m => {
        m.classList.remove('show');
        m.style.position = '';
        m.style.top = '';
        m.style.bottom = '';
        m.style.left = '';
        m.style.right = '';
        m.style.zIndex = '';
    });
    
    if (!isOpen) {
        const rect = btn.getBoundingClientRect();
        
        // Floating fixed position - escapes table-responsive and div card clipping
        targetMenu.style.position = 'fixed';
        targetMenu.style.zIndex = '999999';
        targetMenu.style.right = (window.innerWidth - rect.right) + 'px';
        targetMenu.style.left = 'auto';
        
        // Position UPWARDS (Above the 3-dot button & div box)
        targetMenu.style.bottom = (window.innerHeight - rect.top + 6) + 'px';
        targetMenu.style.top = 'auto';
        
        targetMenu.classList.add('show');
    }
}

// Close dropdown on window scroll
window.addEventListener('scroll', function() {
    document.querySelectorAll('.tele-dropdown-menu.show').forEach(m => m.classList.remove('show'));
}, { passive: true });

// Close dropdown on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.tele-dropdown-wrap')) {
        document.querySelectorAll('.tele-dropdown-menu').forEach(m => m.classList.remove('show'));
    }
});

// Close dropdown on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.tele-dropdown-menu').forEach(m => m.classList.remove('show'));
        closeFollowupModal();
    }
});

// Copy Phone Number
function copyLeadPhone(phone) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(phone).then(() => {
            alert('Copied phone number to clipboard: ' + phone);
        });
    } else {
        const temp = document.createElement('input');
        temp.value = phone;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        alert('Copied phone number: ' + phone);
    }
}

// Open Follow-up Modal
function openFollowupModal(leadId, leadName) {
    if (!leadId) {
        alert('Please select a lead first.');
        return;
    }
    document.getElementById('modal_lead_id').value = leadId;
    document.getElementById('followupLeadName').innerText = 'For lead: ' + leadName;
    
    // Set default date to tomorrow at 11:00 AM
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    tomorrow.setHours(11, 0, 0, 0);
    const tzOffset = tomorrow.getTimezoneOffset() * 60000;
    const localISOTime = (new Date(tomorrow.getTime() - tzOffset)).toISOString().slice(0, 16);
    document.getElementById('modal_scheduled_at').value = localISOTime;
    document.getElementById('modal_scheduled_at').min = (new Date(Date.now() - tzOffset)).toISOString().slice(0, 16);
    
    document.getElementById('teleFollowupModal').style.display = 'flex';
}

function closeFollowupModal() {
    const modal = document.getElementById('teleFollowupModal');
    if (modal) modal.style.display = 'none';
}

// Switch Master Tabs
function switchTeleTab(tabName, btn) {
    document.querySelectorAll('.tele-tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tele-tab-pane').forEach(p => p.classList.remove('active'));
    
    if (btn) btn.classList.add('active');
    const targetPane = document.getElementById('tab-pane-' + tabName);
    if (targetPane) targetPane.classList.add('active');

    const queuePagination = document.getElementById('teleQueuePagination');
    if (queuePagination) {
        queuePagination.style.display = (tabName === 'queue') ? 'flex' : 'none';
    }
}

// Live Queue Filter (by name, phone, or company)
function filterTeleQueue(keyword) {
    const filter = keyword.toLowerCase().trim();
    const rows = document.querySelectorAll('.queue-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const phone = row.getAttribute('data-phone') || '';
        const company = row.getAttribute('data-company') || '';
        
        if (!filter || name.includes(filter) || phone.includes(filter) || company.includes(filter)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const emptyRow = document.getElementById('emptyQueueRow');
    if (emptyRow) {
        emptyRow.style.display = visibleCount === 0 ? '' : 'none';
    }
}

// Highlight active stat item in ribbon
function highlightStatItem(btn) {
    document.querySelectorAll('.tele-stats-ribbon .stat-item').forEach(item => item.classList.remove('active'));
    if (btn) btn.classList.add('active');
}

// Filter Call History rows by outcome or discussion
function filterCallHistoryTable(type) {
    const historyRows = document.querySelectorAll('#tab-pane-history tr');
    historyRows.forEach(row => {
        if (row.closest('thead')) return;
        const text = row.innerText.toLowerCase();
        if (type === 'connected') {
            if (text.includes('interested') || text.includes('quotation') || text.includes('scheduled') || text.includes('connected')) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        } else if (type === 'discussion') {
            if (text.includes('discussion') || text.includes('interested') || text.includes('quotation')) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        } else {
            row.style.display = '';
        }
    });
}
</script>
@endsection
