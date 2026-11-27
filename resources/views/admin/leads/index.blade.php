@extends('layouts.admin')

@section('title', 'Lead & CRM Management')

@section('content')
<!-- CRM Header -->
<div class="crm-header">
    <div>
        <h1 class="crm-title">Lead &amp; CRM Management</h1>
    </div>
    <div class="crm-actions-bar">
        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.create'))
        <a href="{{ route('admin.leads.create') }}" class="btn-ingest-lead">
            <i class="fa-solid fa-plus"></i> Add Lead
        </a>
        @endif
    </div>
</div>

@php
    $reqKpi = request('kpi');
    $reqStage = request('stage');
    $reqTemp = request('temperature');

    // Auto-detect current active KPI filter
    $activeKpi = 'total';
    if ($reqKpi) {
        $activeKpi = strtolower($reqKpi);
    } elseif ($reqStage === 'NEW') {
        $activeKpi = 'new';
    } elseif (in_array($reqStage, ['IN_PROGRESS', 'CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT', 'NEGOTIATION'])) {
        $activeKpi = 'in_progress';
    } elseif ($reqTemp === 'HOT') {
        $activeKpi = 'hot';
    } elseif ($reqStage === 'CONVERTED_WON') {
        $activeKpi = 'won';
    } elseif (request()->hasAny(['search', 'source', 'assigned_to', 'temperature', 'stage'])) {
        $activeKpi = null;
    }
@endphp

<!-- Top 5 KPI Metric Cards (Clickable Filter Buttons) -->
<div class="crm-kpi-grid">
    @php
        $urlTotal = route('admin.leads.index', request()->except(['page', 'kpi', 'stage', 'temperature']));
    @endphp
    <a href="{{ $urlTotal }}" class="crm-kpi-card {{ $activeKpi === 'total' ? 'active-kpi-total' : '' }}" title="Show All Leads (Total: {{ $totalLeads ?? 0 }})">
        <div class="kpi-avatar-box kpi-avatar-purple">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Total Leads</div>
            <div class="kpi-info-value" id="kpi-total-leads">{{ $totalLeads ?? (isset($leads) ? $leads->total() : 0) }}</div>
            <div class="kpi-info-sub">
                @if($activeKpi === 'total')
                    <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
                @else
                    All time leads
                @endif
            </div>
        </div>
    </a>

    @php
        $urlNew = $activeKpi === 'new'
            ? route('admin.leads.index', request()->except(['page', 'kpi', 'stage']))
            : route('admin.leads.index', array_merge(request()->except(['page', 'stage', 'temperature']), ['kpi' => 'new']));
    @endphp
    <a href="{{ $urlNew }}" class="crm-kpi-card {{ $activeKpi === 'new' ? 'active-kpi-new' : '' }}" title="{{ $activeKpi === 'new' ? 'Click to show all leads' : 'Filter New Leads (' . ($newLeads ?? 0) . ')' }}">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-regular fa-clock"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">New Leads</div>
            <div class="kpi-info-value" id="kpi-new-leads">{{ $newLeads ?? 0 }}</div>
            <div class="kpi-info-sub">
                @if($activeKpi === 'new')
                    <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
                @else
                    Leads in new stage
                @endif
            </div>
        </div>
    </a>

    @php
        $urlProgress = $activeKpi === 'in_progress'
            ? route('admin.leads.index', request()->except(['page', 'kpi', 'stage']))
            : route('admin.leads.index', array_merge(request()->except(['page', 'stage', 'temperature']), ['kpi' => 'in_progress']));
    @endphp
    <a href="{{ $urlProgress }}" class="crm-kpi-card {{ $activeKpi === 'in_progress' ? 'active-kpi-progress' : '' }}" title="{{ $activeKpi === 'in_progress' ? 'Click to show all leads' : 'Filter In Progress Leads (' . ($inProgressLeads ?? 0) . ')' }}">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-bolt"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">In Progress</div>
            <div class="kpi-info-value" id="kpi-progress-leads">{{ $inProgressLeads ?? 0 }}</div>
            <div class="kpi-info-sub">
                @if($activeKpi === 'in_progress')
                    <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
                @else
                    Leads in pipeline
                @endif
            </div>
        </div>
    </a>

    @php
        $urlHot = $activeKpi === 'hot'
            ? route('admin.leads.index', request()->except(['page', 'kpi', 'temperature']))
            : route('admin.leads.index', array_merge(request()->except(['page', 'stage']), ['kpi' => 'hot', 'temperature' => 'HOT']));
    @endphp
    <a href="{{ $urlHot }}" class="crm-kpi-card {{ $activeKpi === 'hot' ? 'active-kpi-hot' : '' }}" title="{{ $activeKpi === 'hot' ? 'Click to show all leads' : 'Filter Hot Leads (' . ($hotLeads ?? 0) . ')' }}">
        <div class="kpi-avatar-box kpi-avatar-red">
            <i class="fa-solid fa-fire"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Hot Leads</div>
            <div class="kpi-info-value" id="kpi-hot-leads">{{ $hotLeads ?? 0 }}</div>
            <div class="kpi-info-sub">
                @if($activeKpi === 'hot')
                    <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
                @else
                    High priority leads
                @endif
            </div>
        </div>
    </a>

    @php
        $urlWon = $activeKpi === 'won'
            ? route('admin.leads.index', request()->except(['page', 'kpi', 'stage']))
            : route('admin.leads.index', array_merge(request()->except(['page', 'stage', 'temperature']), ['kpi' => 'won']));
    @endphp
    <a href="{{ $urlWon }}" class="crm-kpi-card {{ $activeKpi === 'won' ? 'active-kpi-won' : '' }}" title="{{ $activeKpi === 'won' ? 'Click to show all leads' : 'Filter Converted Won Leads (' . ($wonLeads ?? 0) . ')' }}">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-regular fa-circle-check"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Converted Won</div>
            <div class="kpi-info-value" id="kpi-won-leads">{{ $wonLeads ?? 0 }}</div>
            <div class="kpi-info-sub">
                @if($activeKpi === 'won')
                    <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
                @else
                    Successfully closed
                @endif
            </div>
        </div>
    </a>
</div>

<!-- Active Filter Notice Banner -->
@if($activeKpi && $activeKpi !== 'total')
<div class="active-filter-banner">
    <div class="active-filter-left">
        <span class="active-filter-label"><i class="fa-solid fa-filter"></i> Active Filter:</span>
        <span class="active-filter-tag">
            @if($activeKpi === 'new')
                <i class="fa-regular fa-clock" style="color: #2563EB;"></i> New Leads ({{ $newLeads ?? 0 }})
            @elseif($activeKpi === 'in_progress')
                <i class="fa-solid fa-bolt" style="color: #F97316;"></i> In Progress Leads ({{ $inProgressLeads ?? 0 }})
            @elseif($activeKpi === 'hot')
                <i class="fa-solid fa-fire" style="color: #EF4444;"></i> Hot Leads ({{ $hotLeads ?? 0 }})
            @elseif($activeKpi === 'won')
                <i class="fa-regular fa-circle-check" style="color: #10B981;"></i> Converted Won ({{ $wonLeads ?? 0 }})
            @endif
            <a href="{{ route('admin.leads.index', request()->except(['page', 'kpi', 'stage', 'temperature'])) }}" class="btn-clear-tag" title="Remove filter"><i class="fa-solid fa-xmark"></i></a>
        </span>
    </div>
    <a href="{{ route('admin.leads.index') }}" class="btn-banner-clear-all" title="View all leads">
        <i class="fa-solid fa-rotate-left"></i> View All Leads
    </a>
</div>
@endif

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.leads.index') }}" class="doxa-table-toolbar">
    @if(request('kpi') && request('kpi') !== 'total')
        <input type="hidden" name="kpi" value="{{ request('kpi') }}">
    @endif

    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ request('search') }}" placeholder="Search by name, email, phone, company...">
        </div>

        <select name="source" class="table-filter-select" style="max-width: 130px;">
            <option value="">All Sources</option>
            @if(isset($sources))
                @foreach($sources as $src)
                    <option value="{{ $src }}" {{ request('source') == $src ? 'selected' : '' }}>{{ $src }}</option>
                @endforeach
            @else
                <option value="META_ADS" {{ request('source') == 'META_ADS' ? 'selected' : '' }}>Meta Ads</option>
                <option value="GOOGLE_ADS" {{ request('source') == 'GOOGLE_ADS' ? 'selected' : '' }}>Google Ads</option>
                <option value="WHATSAPP" {{ request('source') == 'WHATSAPP' ? 'selected' : '' }}>WhatsApp</option>
                <option value="PARTNER" {{ request('source') == 'PARTNER' ? 'selected' : '' }}>Partner</option>
                <option value="MANUAL" {{ request('source') == 'MANUAL' ? 'selected' : '' }}>Manual</option>
            @endif
        </select>

        <select name="assigned_to" class="table-filter-select" style="max-width: 140px;">
            <option value="">All Assignees</option>
            @if(isset($telecallers))
                @foreach($telecallers as $staff)
                    <option value="{{ $staff->id }}" {{ request('assigned_to') == $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                @endforeach
            @endif
        </select>

        <select name="temperature" class="table-filter-select" style="max-width: 145px;">
            <option value="">Lead Temperature</option>
            <option value="HOT" {{ request('temperature') == 'HOT' ? 'selected' : '' }}>🔥 Hot</option>
            <option value="WARM" {{ request('temperature') == 'WARM' ? 'selected' : '' }}>⚡ Warm</option>
            <option value="COLD" {{ request('temperature') == 'COLD' ? 'selected' : '' }}>❄️ Cold</option>
        </select>

        <div class="table-toolbar-actions" style="display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if(($activeKpi && $activeKpi !== 'total') || request()->hasAny(['search', 'source', 'assigned_to', 'temperature', 'stage', 'kpi']))
            <a href="{{ route('admin.leads.index') }}" class="btn-table-reset" title="Reset all filters">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
            @endif
        </div>
    </div>

    <!-- Manage Columns Dropdown Component -->
    <div class="manage-cols-dropdown-wrap" data-table-id="leads-table">
        <button type="button" class="btn-manage-cols">
            <i class="fa-solid fa-sliders"></i> Columns <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94A3B8;"></i>
        </button>
        <div class="manage-cols-popover">
            <div class="manage-cols-header">
                <span class="manage-cols-title">Manage Columns</span>
                <button type="button" class="btn-reset-cols">Reset</button>
            </div>
            <div class="manage-cols-list">
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="name" checked>
                    <span>Lead Name &amp; Company</span>
                </label>
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="source" checked>
                    <span>Source</span>
                </label>
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="contact" checked>
                    <span>Phone / Email</span>
                </label>
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="location" checked>
                    <span>City / State</span>
                </label>
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="stage_temp" checked>
                    <span>Stage &amp; Temperature</span>
                </label>
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="staff" checked>
                    <span>Assigned Staff</span>
                </label>
                <label class="col-checkbox-label">
                    <input type="checkbox" data-col="actions" checked>
                    <span>Actions</span>
                </label>
            </div>
        </div>
    </div>
</form>

<!-- Data Table View -->
<div class="doxa-table-container">
    <!-- Desktop Table View (Wide Screens) -->
    <div class="leads-desktop-view table-responsive-wrapper" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
        <table class="doxa-table" id="leads-table" style="width: 100%;">
            <thead>
                <tr>
                    <th data-col="name">Lead Name &amp; Company</th>
                    <th data-col="source">Source</th>
                    <th data-col="contact">Phone / Email</th>
                    <th data-col="location">City / State</th>
                    <th data-col="stage_temp">Stage &amp; Temp</th>
                    <th data-col="staff">Assigned Staff</th>
                    <th data-col="actions" style="text-align: right; padding-right: 20px; width: 180px; min-width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                @php
                    $initials = strtoupper(substr($lead->name ?: 'LD', 0, 2));
                    $avatarColors = ['avatar-purple-soft', 'avatar-blue-soft', 'avatar-green-soft', 'avatar-orange-soft'];
                    $colorClass = $avatarColors[$lead->id % 4];
                    $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);

                    $leadViewData = [
                        'id'                => $lead->id,
                        'name'              => $lead->name ?: ($lead->company_name ?: 'Lead #' . $lead->id),
                        'company_name'      => $lead->company_name ?? '',
                        'phone'             => $lead->phone,
                        'clean_phone'       => $cleanPhone,
                        'email'             => $lead->email ?? 'No email',
                        'city'              => $lead->city ?? 'N/A',
                        'state'             => $lead->state ?? 'Tamil Nadu',
                        'source'            => $lead->source ?? 'Direct',
                        'stage'             => str_replace('_', ' ', $lead->stage),
                        'temperature'       => $lead->temperature ?? 'WARM',
                        'inquiry_type'      => $lead->inquiry_type ?? 'General Inquiry',
                        'requirement_notes' => $lead->requirement_notes ?? 'No additional notes provided.',
                        'budget_estimate'   => $lead->budget_estimate ? '₹' . number_format($lead->budget_estimate, 2) : 'Not Specified',
                        'assigned_staff'    => $lead->assignedUser->name ?? 'Unassigned',
                        'created_at'        => $lead->created_at ? $lead->created_at->format('d M Y, h:i A') : 'N/A',
                        'edit_url'          => route('admin.leads.edit', $lead->id),
                        'delete_url'        => route('admin.leads.destroy', $lead->id),
                    ];
                @endphp
                <tr class="table-clickable-row" data-href="{{ route('admin.leads.edit', $lead->id) }}" title="Click to view &amp; edit lead details">
                    <td data-col="name">
                        <div class="table-user-cell">
                            <div class="table-user-avatar {{ $colorClass }}">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta">
                                <a href="javascript:void(0)" onclick="event.stopPropagation(); openViewLeadModal({{ json_encode($leadViewData) }})" class="table-user-name" title="Click to view details for {{ $lead->name }}">
                                    <span>{{ $lead->name ?: ($lead->company_name ?: 'Lead #' . $lead->id) }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px; opacity: 0.65; margin-left: 3px;"></i>
                                </a>
                                @if($lead->company_name)
                                    <span class="table-user-sub">{{ $lead->company_name }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td data-col="source">
                        @php
                            $sourceLower = strtolower($lead->source ?? '');
                            $sourceClass = 'source-direct';
                            if (str_contains($sourceLower, 'meta')) $sourceClass = 'source-meta';
                            elseif (str_contains($sourceLower, 'whatsapp')) $sourceClass = 'source-whatsapp';
                            elseif (str_contains($sourceLower, 'google')) $sourceClass = 'source-google';
                            elseif (str_contains($sourceLower, 'partner')) $sourceClass = 'source-partner';
                        @endphp
                        <a href="{{ route('admin.leads.index', ['source' => $lead->source]) }}" class="table-source-pill {{ $sourceClass }}" title="Filter by source: {{ $lead->source ?? 'Direct' }}" onclick="event.stopPropagation();">
                            @if($sourceClass === 'source-meta') <i class="fa-brands fa-meta"></i>
                            @elseif($sourceClass === 'source-whatsapp') <i class="fa-brands fa-whatsapp"></i>
                            @elseif($sourceClass === 'source-google') <i class="fa-brands fa-google"></i>
                            @elseif($sourceClass === 'source-partner') <i class="fa-solid fa-handshake"></i>
                            @else <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            @endif
                            {{ $lead->source ?? 'Direct' }}
                        </a>
                    </td>
                    <td data-col="contact">
                        <div class="table-phone-cell">
                            <a href="tel:{{ $lead->phone }}" class="table-mono-phone" onclick="event.stopPropagation();">{{ $lead->phone }}</a>
                            <span class="table-sub-email">{{ $lead->email ?? 'No email' }}</span>
                        </div>
                    </td>
                    <td data-col="location">
                        <div class="table-location-text">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $lead->city ?? 'N/A' }}, {{ $lead->state ?? 'Tamil Nadu' }}</span>
                        </div>
                    </td>
                    <td data-col="stage_temp">
                        <div class="table-stage-temp-cell">
                            <a href="{{ route('admin.leads.index', ['stage' => $lead->stage]) }}" class="stage-pill-custom" title="Filter by stage: {{ str_replace('_', ' ', $lead->stage) }}" onclick="event.stopPropagation();">
                                {{ str_replace('_', ' ', $lead->stage) }}
                            </a>
                            @if($lead->temperature === 'HOT')
                                <a href="{{ route('admin.leads.index', ['temperature' => 'HOT', 'kpi' => 'hot']) }}" class="temp-pill-hot" title="Filter Hot leads" onclick="event.stopPropagation();">🔥 HOT</a>
                            @elseif($lead->temperature === 'WARM')
                                <a href="{{ route('admin.leads.index', ['temperature' => 'WARM']) }}" class="temp-pill-warm" title="Filter Warm leads" onclick="event.stopPropagation();">⚡ WARM</a>
                            @else
                                <a href="{{ route('admin.leads.index', ['temperature' => 'COLD']) }}" class="temp-pill-cold" title="Filter Cold leads" onclick="event.stopPropagation();">❄️ COLD</a>
                            @endif
                        </div>
                    </td>
                    <td data-col="staff">
                        <div class="table-staff-cell">
                            <i class="fa-regular fa-user"></i>
                            <span>{{ $lead->assignedUser->name ?? 'Unassigned' }}</span>
                        </div>
                    </td>
                    <td data-col="actions" style="text-align: right; padding-right: 20px; width: 180px; min-width: 180px;">
                        <div class="table-actions-cell" style="justify-content: flex-end; min-width: 160px; flex-shrink: 0; gap: 5px;">
                            <!-- WhatsApp Button -->
                            <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($lead->name) }}" target="_blank" class="btn-table-wa" title="WhatsApp Message" onclick="event.stopPropagation();">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <!-- Call Button -->
                            <button type="button" class="btn-table-call" onclick="event.stopPropagation(); openDialer('{{ $lead->phone }}', '{{ $lead->name }}', '{{ $lead->id }}')" title="Call {{ $lead->name }}">
                                <i class="fa-solid fa-phone"></i>
                            </button>
                            <!-- Edit Button -->
                            <a href="{{ route('admin.leads.edit', $lead->id) }}" class="btn-table-action" title="Edit Lead" onclick="event.stopPropagation();">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <!-- Delete Button -->
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.delete'))
                            <form method="POST" action="{{ route('admin.leads.destroy', $lead->id) }}" style="display: inline;" onclick="event.stopPropagation();" onsubmit="return confirm('Are you sure you want to permanently delete lead \'{{ addslashes($lead->name) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Lead" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No leads found in this view.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards View for Leads (Visible on Screens <= 768px) -->
    <div class="leads-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px; background: #F8FAFC;">
        @forelse($leads as $lead)
        @php
            $initials = strtoupper(substr($lead->name ?: 'LD', 0, 2));
            $avatarColors = ['avatar-purple-soft', 'avatar-blue-soft', 'avatar-green-soft', 'avatar-orange-soft'];
            $colorClass = $avatarColors[$lead->id % 4];
            $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);

            $leadViewData = [
                'id'                => $lead->id,
                'name'              => $lead->name ?: ($lead->company_name ?: 'Lead #' . $lead->id),
                'company_name'      => $lead->company_name ?? '',
                'phone'             => $lead->phone,
                'clean_phone'       => $cleanPhone,
                'email'             => $lead->email ?? 'No email',
                'city'              => $lead->city ?? 'N/A',
                'state'             => $lead->state ?? 'Tamil Nadu',
                'source'            => $lead->source ?? 'Direct',
                'stage'             => str_replace('_', ' ', $lead->stage),
                'temperature'       => $lead->temperature ?? 'WARM',
                'inquiry_type'      => $lead->inquiry_type ?? 'General Inquiry',
                'requirement_notes' => $lead->requirement_notes ?? 'No additional notes provided.',
                'budget_estimate'   => $lead->budget_estimate ? '₹' . number_format($lead->budget_estimate, 2) : 'Not Specified',
                'assigned_staff'    => $lead->assignedUser->name ?? 'Unassigned',
                'created_at'        => $lead->created_at ? $lead->created_at->format('d M Y, h:i A') : 'N/A',
                'edit_url'          => route('admin.leads.edit', $lead->id),
                'delete_url'        => route('admin.leads.destroy', $lead->id),
            ];

            $sourceLower = strtolower($lead->source ?? '');
            $sourceClass = 'source-direct';
            if (str_contains($sourceLower, 'meta')) $sourceClass = 'source-meta';
            elseif (str_contains($sourceLower, 'whatsapp')) $sourceClass = 'source-whatsapp';
            elseif (str_contains($sourceLower, 'google')) $sourceClass = 'source-google';
            elseif (str_contains($sourceLower, 'partner')) $sourceClass = 'source-partner';
        @endphp
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px; box-shadow: 0 2px 6px rgba(15,23,42,0.03);">
            <!-- Card Header: Avatar, Name, Company, Temp Badge -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 10px;">
                <div style="display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1;">
                    <div class="table-user-avatar {{ $colorClass }}" style="width: 36px; height: 36px; border-radius: 10px; font-size: 13px; flex-shrink: 0;">
                        {{ $initials }}
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <a href="javascript:void(0)" onclick="openViewLeadModal({{ json_encode($leadViewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #1E293B; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $lead->name ?: ($lead->company_name ?: 'Lead #' . $lead->id) }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: #4F46E5;"></i>
                        </a>
                        @if($lead->company_name)
                            <div style="font-size: 11px; color: #64748B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $lead->company_name }}</div>
                        @endif
                    </div>
                </div>

                <!-- Temperature Badge -->
                <div>
                    @if($lead->temperature === 'HOT')
                        <span class="temp-pill-hot" style="font-size: 9.5px; padding: 2px 7px;">🔥 HOT</span>
                    @elseif($lead->temperature === 'WARM')
                        <span class="temp-pill-warm" style="font-size: 9.5px; padding: 2px 7px;">⚡ WARM</span>
                    @else
                        <span class="temp-pill-cold" style="font-size: 9.5px; padding: 2px 7px;">❄️ COLD</span>
                    @endif
                </div>
            </div>

            <!-- Details Block -->
            <div style="background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 10px; padding: 9px 12px; margin-bottom: 10px; font-size: 11.5px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                    <a href="tel:{{ $lead->phone }}" style="font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 700; color: #2563EB; text-decoration: none;">
                        <i class="fa-solid fa-phone" style="font-size: 10px; margin-right: 4px;"></i> {{ $lead->phone }}
                    </a>
                    <span class="table-source-pill {{ $sourceClass }}" style="font-size: 9.5px; padding: 2px 6px;">
                        @if($sourceClass === 'source-meta') <i class="fa-brands fa-meta"></i>
                        @elseif($sourceClass === 'source-whatsapp') <i class="fa-brands fa-whatsapp"></i>
                        @elseif($sourceClass === 'source-google') <i class="fa-brands fa-google"></i>
                        @else <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        @endif
                        {{ $lead->source ?? 'Direct' }}
                    </span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; color: #64748B; font-size: 10.5px;">
                    <span><i class="fa-solid fa-location-dot" style="margin-right: 4px;"></i> {{ $lead->city ?? 'N/A' }}</span>
                    <span><i class="fa-regular fa-user" style="margin-right: 4px;"></i> {{ $lead->assignedUser->name ?? 'Unassigned' }}</span>
                </div>
            </div>

            <!-- Actions Bar -->
            <div style="display: flex; align-items: center; gap: 7px; border-top: 1px solid #F1F5F9; padding-top: 10px;">
                <button type="button" class="btn-table-call" onclick="openDialer('{{ $lead->phone }}', '{{ addslashes($lead->name) }}', '{{ $lead->id }}')" style="flex: 1; padding: 7px 10px; border-radius: 8px; justify-content: center; gap: 6px; font-size: 11.5px; font-weight: 700;" title="Call Lead">
                    <i class="fa-solid fa-phone"></i> Call
                </button>
                <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($lead->name) }}" target="_blank" class="btn-table-wa" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;" title="WhatsApp">
                    <i class="fa-brands fa-whatsapp" style="font-size: 14px;"></i>
                </a>
                <a href="{{ route('admin.leads.edit', $lead->id) }}" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;" title="Edit Lead">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <button type="button" class="btn-table-action" onclick="openViewLeadModal({{ json_encode($leadViewData) }})" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;" title="View Details">
                    <i class="fa-solid fa-eye" style="color: #4F46E5;"></i>
                </button>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.delete'))
                <form method="POST" action="{{ route('admin.leads.destroy', $lead->id) }}" style="display: inline;" onsubmit="return confirm('Delete lead \'{{ addslashes($lead->name) }}\'?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #DC2626; border-color: #FECACA; background: #FEF2F2; flex-shrink: 0;" title="Delete Lead">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div style="padding: 30px; text-align: center; color: #94A3B8; background: #FFFFFF; border-radius: 12px;">
            No leads found.
        </div>
        @endforelse
    </div>
</div>

<style>
@media (max-width: 768px) {
    .leads-desktop-view {
        display: none !important;
    }
    .leads-mobile-cards {
        display: flex !important;
    }
    .crm-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .crm-actions-bar {
        width: 100% !important;
        display: flex !important;
        justify-content: flex-end !important;
    }
    .btn-ingest-lead {
        width: auto !important;
        align-self: flex-end !important;
        margin-left: auto !important;
    }
}
@media (min-width: 769px) {
    .leads-desktop-view {
        display: block !important;
    }
    .leads-mobile-cards {
        display: none !important;
    }
}
</style>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(isset($leads) && method_exists($leads, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 8px; margin-bottom: 10px;">
    {{ $leads->links() }}
</div>
@endif

<!-- Modal: Single Lead View (Details) -->
<div id="viewLeadModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; width: 100%; max-width: 580px; box-shadow: 0 24px 48px rgba(0,0,0,0.18); overflow: hidden; border: 1px solid #E2E8F0;">
        <!-- Modal Header -->
        <div style="padding: 20px 24px; background: linear-gradient(135deg, #F8FAFC, #EFF6FF); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #2563EB, #1D4ED8); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="lead_modal_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0F172A; margin: 0;">Lead Details</h3>
                        <span id="lead_modal_temp_badge" style="font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px;">HOT</span>
                    </div>
                    <span id="lead_modal_company" style="font-size: 12px; color: #64748B;">Company Name</span>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('viewLeadModal').style.display='none'" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #64748B; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#F1F5F9'; this.style.color='#0F172A'" onmouseout="this.style.background='#FFFFFF'; this.style.color='#64748B'">&times;</button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 24px; max-height: 70vh; overflow-y: auto;">
            <!-- Contact & Overview Grid -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Phone Number</div>
                    <div id="lead_modal_phone" style="font-family: monospace; font-size: 13.5px; font-weight: 700; color: #0F172A; margin-top: 2px;">+91 0000000000</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Email Address</div>
                    <div id="lead_modal_email" style="font-size: 12.5px; color: #334155; margin-top: 2px; word-break: break-all;">email@example.com</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">City &amp; State</div>
                    <div id="lead_modal_location" style="font-size: 12.5px; font-weight: 600; color: #1E293B; margin-top: 2px;">Chennai, Tamil Nadu</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Lead Source</div>
                    <div id="lead_modal_source" style="font-size: 12.5px; font-weight: 700; color: #4F46E5; margin-top: 2px;">META_ADS</div>
                </div>
            </div>

            <!-- Pipeline Status Box -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; margin-bottom: 4px;">CRM Stage</div>
                    <div id="lead_modal_stage" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #2563EB;">NEW</div>
                </div>
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; margin-bottom: 4px;">Assigned Staff</div>
                    <div id="lead_modal_staff" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-regular fa-user" style="color: #6366F1;"></i> Unassigned
                    </div>
                </div>
            </div>

            <!-- Budget & Inquiry Type -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 12px; padding: 12px 14px;">
                    <div style="font-size: 10.5px; font-weight: 800; color: #166534; text-transform: uppercase;">Budget Estimate</div>
                    <div id="lead_modal_budget" style="font-family: monospace; font-size: 15px; font-weight: 800; color: #15803D; margin-top: 3px;">₹0.00</div>
                </div>
                <div style="background: #FAF5FF; border: 1px solid #E9D5FF; border-radius: 12px; padding: 12px 14px;">
                    <div style="font-size: 10.5px; font-weight: 800; color: #6B21A8; text-transform: uppercase;">Inquiry Type</div>
                    <div id="lead_modal_inquiry" style="font-size: 13px; font-weight: 700; color: #7E22CE; margin-top: 3px;">General</div>
                </div>
            </div>

            <!-- Requirement Notes -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 14px;">
                <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                    Requirement &amp; Discussion Notes
                </div>
                <p id="lead_modal_notes" style="font-size: 13px; color: #334155; margin: 0; line-height: 1.5; white-space: pre-wrap;">
                    No notes provided.
                </p>
            </div>

            <div style="font-size: 11.5px; color: #94A3B8; text-align: right;">
                Ingested / Created: <strong id="lead_modal_created" style="color: #64748B;">-</strong>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <form id="lead_modal_delete_form" method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this lead?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;" onmouseover="this.style.background='#FCA5A5'" onmouseout="this.style.background='#FEE2E2'">
                        <i class="fa-solid fa-trash-can"></i> Delete Lead
                    </button>
                </form>
            </div>

            <div style="display: flex; align-items: center; gap: 8px;">
                <a id="lead_modal_wa_btn" href="#" target="_blank" style="background: #25D366; color: #FFFFFF; border-radius: 8px; padding: 8px 13px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                </a>
                <button type="button" id="lead_modal_call_btn" style="background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; border-radius: 8px; padding: 8px 13px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-phone"></i> Call
                </button>
                <a id="lead_modal_edit_btn" href="#" style="background: linear-gradient(135deg, #2563EB, #1D4ED8); color: #FFFFFF; border-radius: 8px; padding: 8px 15px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <button type="button" onclick="document.getElementById('viewLeadModal').style.display='none'" style="background: #FFFFFF; color: #475569; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 700; cursor: pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openViewLeadModal(data) {
    document.getElementById('lead_modal_name').innerText = data.name || 'Lead Details';
    document.getElementById('lead_modal_company').innerText = data.company_name ? data.company_name : ('Lead #' + data.id);
    document.getElementById('lead_modal_phone').innerText = data.phone || 'N/A';
    document.getElementById('lead_modal_email').innerText = data.email || 'No email';
    document.getElementById('lead_modal_location').innerText = (data.city || 'N/A') + ', ' + (data.state || 'Tamil Nadu');
    document.getElementById('lead_modal_source').innerText = data.source || 'Direct';
    document.getElementById('lead_modal_stage').innerText = data.stage || 'NEW';
    document.getElementById('lead_modal_staff').innerHTML = '<i class="fa-regular fa-user" style="color: #6366F1;"></i> ' + (data.assigned_staff || 'Unassigned');
    document.getElementById('lead_modal_budget').innerText = data.budget_estimate || 'Not Specified';
    document.getElementById('lead_modal_inquiry').innerText = data.inquiry_type || 'General Inquiry';
    document.getElementById('lead_modal_notes').innerText = data.requirement_notes || 'No notes provided.';
    document.getElementById('lead_modal_created').innerText = data.created_at || 'Recently';

    // Temperature Badge
    const tempBadge = document.getElementById('lead_modal_temp_badge');
    tempBadge.innerText = data.temperature || 'WARM';
    if (data.temperature === 'HOT') {
        tempBadge.style.background = '#FEE2E2';
        tempBadge.style.color = '#DC2626';
    } else if (data.temperature === 'WARM') {
        tempBadge.style.background = '#FEF3C7';
        tempBadge.style.color = '#D97706';
    } else {
        tempBadge.style.background = '#EFF6FF';
        tempBadge.style.color = '#2563EB';
    }

    // Buttons
    document.getElementById('lead_modal_edit_btn').href = data.edit_url || '#';
    document.getElementById('lead_modal_wa_btn').href = 'https://wa.me/91' + (data.clean_phone || '') + '?text=Hello%20' + encodeURIComponent(data.name || '');

    const callBtn = document.getElementById('lead_modal_call_btn');
    callBtn.onclick = function() {
        if (typeof openDialer === 'function') {
            openDialer(data.phone, data.name, data.id);
        } else {
            window.location.href = 'tel:' + data.phone;
        }
    };

    const delForm = document.getElementById('lead_modal_delete_form');
    if (delForm && data.delete_url) {
        delForm.action = data.delete_url;
    }

    document.getElementById('viewLeadModal').style.display = 'flex';
}

document.addEventListener('DOMContentLoaded', function () {
    const clickableRows = document.querySelectorAll('.table-clickable-row');
    clickableRows.forEach(function (row) {
        row.addEventListener('click', function (e) {
            // Prevent triggering if clicked directly on an interactive link, button, or input
            if (e.target.closest('a') || e.target.closest('button') || e.target.closest('input')) {
                return;
            }
            if (this.dataset.href) {
                window.location.href = this.dataset.href;
            }
        });
    });
});
</script>
@endpush
@endsection
