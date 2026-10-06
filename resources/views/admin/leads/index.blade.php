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

<!-- Top 5 KPI Metric Cards -->
<div class="crm-kpi-grid">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-purple">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Total Leads</div>
            <div class="kpi-info-value" id="kpi-total-leads">{{ $totalLeads ?? (isset($leads) ? $leads->total() : 0) }}</div>
            <div class="kpi-info-sub">All time leads</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-regular fa-clock"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">New Leads</div>
            <div class="kpi-info-value" id="kpi-new-leads">{{ $newLeads ?? 0 }}</div>
            <div class="kpi-info-sub">Leads in new stage</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-orange">
            <i class="fa-solid fa-bolt"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">In Progress</div>
            <div class="kpi-info-value" id="kpi-progress-leads">{{ $inProgressLeads ?? 0 }}</div>
            <div class="kpi-info-sub">Leads in pipeline</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-red">
            <i class="fa-solid fa-fire"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Hot Leads</div>
            <div class="kpi-info-value" id="kpi-hot-leads">{{ $hotLeads ?? 0 }}</div>
            <div class="kpi-info-sub">High priority leads</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-regular fa-circle-check"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Converted Won</div>
            <div class="kpi-info-value" id="kpi-won-leads">{{ $wonLeads ?? 0 }}</div>
            <div class="kpi-info-sub">Successfully closed</div>
        </div>
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar (Exact Quotations Style) -->
<form method="GET" action="{{ route('admin.leads.index') }}" class="doxa-table-toolbar">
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

        @if(request()->hasAny(['search', 'source', 'assigned_to', 'temperature']))
        <a href="{{ route('admin.leads.index') }}" class="btn-table-reset">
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
                <tr>
                    <td data-col="name">
                        <div class="table-user-cell">
                            <div class="table-user-avatar {{ $colorClass }}">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta">
                                <a href="{{ route('admin.leads.edit', $lead->id) }}" class="table-user-name">{{ $lead->name ?: ($lead->company_name ?: 'Lead #' . $lead->id) }}</a>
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
                        <span class="table-source-pill {{ $sourceClass }}">
                            @if($sourceClass === 'source-meta') <i class="fa-brands fa-meta"></i>
                            @elseif($sourceClass === 'source-whatsapp') <i class="fa-brands fa-whatsapp"></i>
                            @elseif($sourceClass === 'source-google') <i class="fa-brands fa-google"></i>
                            @elseif($sourceClass === 'source-partner') <i class="fa-solid fa-handshake"></i>
                            @else <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            @endif
                            {{ $lead->source ?? 'Direct' }}
                        </span>
                    </td>
                    <td data-col="contact">
                        <div class="table-phone-cell">
                            <a href="tel:{{ $lead->phone }}" class="table-mono-phone">{{ $lead->phone }}</a>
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
                            <span class="stage-pill-custom">{{ str_replace('_', ' ', $lead->stage) }}</span>
                            @if($lead->temperature === 'HOT')
                                <span class="temp-pill-hot">🔥 HOT</span>
                            @elseif($lead->temperature === 'WARM')
                                <span class="temp-pill-warm">⚡ WARM</span>
                            @else
                                <span class="temp-pill-cold">❄️ COLD</span>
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
                            <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($lead->name) }}" target="_blank" class="btn-table-wa" title="WhatsApp Message">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <button type="button" class="btn-table-call" onclick="openDialer('{{ $lead->phone }}', '{{ $lead->name }}', '{{ $lead->id }}')" title="Call {{ $lead->name }}">
                                <i class="fa-solid fa-phone"></i>
                            </button>
                            <a href="{{ route('admin.leads.edit', $lead->id) }}" class="btn-table-action" title="Edit Lead">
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
@endsection
