@extends('layouts.admin')

@section('title', 'Lead & CRM Management')

@section('content')
<!-- CRM Header -->
<div class="crm-header">
    <div>
        <h1 class="crm-title">Lead &amp; CRM Management</h1>
    </div>
    <div class="crm-actions-bar">
        <a href="{{ route('admin.leads.create') }}" class="btn-ingest-lead">
            <i class="fa-solid fa-plus"></i> Add Lead
        </a>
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
            <div class="kpi-info-sub">All time leads</div>
        </div>
        @if($activeKpi === 'total')
            <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
        @endif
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
            <div class="kpi-info-sub">Leads in new stage</div>
        </div>
        @if($activeKpi === 'new')
            <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
        @endif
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
            <div class="kpi-info-sub">Leads in pipeline</div>
        </div>
        @if($activeKpi === 'in_progress')
            <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
        @endif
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
            <div class="kpi-info-sub">High priority leads</div>
        </div>
        @if($activeKpi === 'hot')
            <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
        @endif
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
            <div class="kpi-info-sub">Successfully closed</div>
        </div>
        @if($activeKpi === 'won')
            <span class="kpi-active-badge"><i class="fa-solid fa-check"></i> Active</span>
        @endif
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

        <select name="source" class="table-filter-select">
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

        <select name="assigned_to" class="table-filter-select">
            <option value="">All Assignees</option>
            @if(isset($telecallers))
                @foreach($telecallers as $staff)
                    <option value="{{ $staff->id }}" {{ request('assigned_to') == $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                @endforeach
            @endif
        </select>

        <select name="temperature" class="table-filter-select">
            <option value="">Lead Temperature</option>
            <option value="HOT" {{ request('temperature') == 'HOT' ? 'selected' : '' }}>🔥 Hot</option>
            <option value="WARM" {{ request('temperature') == 'WARM' ? 'selected' : '' }}>⚡ Warm</option>
            <option value="COLD" {{ request('temperature') == 'COLD' ? 'selected' : '' }}>❄️ Cold</option>
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(($activeKpi && $activeKpi !== 'total') || request()->hasAny(['search', 'source', 'assigned_to', 'temperature', 'stage', 'kpi']))
        <a href="{{ route('admin.leads.index') }}" class="btn-table-reset" title="Reset all filters">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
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
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="leads-table">
            <thead>
                <tr>
                    <th data-col="name">Lead Name &amp; Company</th>
                    <th data-col="source">Source</th>
                    <th data-col="contact">Phone / Email</th>
                    <th data-col="location">City / State</th>
                    <th data-col="stage_temp">Stage &amp; Temp</th>
                    <th data-col="staff">Assigned Staff</th>
                    <th data-col="actions" style="text-align: right; padding-right: 20px; width: 120px; min-width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                @php
                    $initials = strtoupper(substr($lead->name ?: 'LD', 0, 2));
                    $avatarColors = ['avatar-purple-soft', 'avatar-blue-soft', 'avatar-green-soft', 'avatar-orange-soft'];
                    $colorClass = $avatarColors[$lead->id % 4];
                    $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                @endphp
                <tr class="table-clickable-row" data-href="{{ route('admin.leads.edit', $lead->id) }}" title="Click to view &amp; edit lead details">
                    <td data-col="name">
                        <div class="table-user-cell">
                            <div class="table-user-avatar {{ $colorClass }}">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta">
                                <a href="{{ route('admin.leads.edit', $lead->id) }}" class="table-user-name" onclick="event.stopPropagation();">{{ $lead->name ?: ($lead->company_name ?: 'Lead #' . $lead->id) }}</a>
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
                    <td data-col="actions" style="text-align: right; padding-right: 20px; width: 120px; min-width: 120px;">
                        <div class="table-actions-cell" style="justify-content: flex-end; min-width: 104px; flex-shrink: 0;">
                            <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($lead->name) }}" target="_blank" class="btn-table-wa" title="WhatsApp Message" onclick="event.stopPropagation();">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <button type="button" class="btn-table-call" onclick="event.stopPropagation(); openDialer('{{ $lead->phone }}', '{{ $lead->name }}', '{{ $lead->id }}')" title="Call {{ $lead->name }}">
                                <i class="fa-solid fa-phone"></i>
                            </button>
                            <a href="{{ route('admin.leads.edit', $lead->id) }}" class="btn-table-action" title="Edit Lead" onclick="event.stopPropagation();">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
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
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(isset($leads) && method_exists($leads, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $leads->links() }}
</div>
@endif

@push('scripts')
<script>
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
