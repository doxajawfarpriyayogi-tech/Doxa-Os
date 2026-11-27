@extends('layouts.admin')

@section('title', 'Meta Lead Ads Integration Hub')

@section('content')


<!-- ============================================================ -->
<!-- 1. PAGE HEADER WITH PRIMARY ACTION BUTTONS                   -->
<!-- ============================================================ -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0081FB, #0064E0); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 14px rgba(0, 129, 251, 0.28);">
            <i class="fa-brands fa-meta"></i>
        </div>
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Meta Lead Ads Integration Hub
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                Live incoming Facebook &amp; Instagram leads, automated round-robin telecaller allocation &amp; API synchronization
            </p>
        </div>
    </div>

</div>

<!-- ============================================================ -->
<!-- 2. TOP KPI OVERVIEW METRICS                                 -->
<!-- ============================================================ -->
<div class="meta-kpi-grid">
    <!-- Metric 1: Total Leads -->
    <a href="{{ route('admin.meta-integration.index') }}" class="meta-kpi-card {{ empty($filter) ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer;" title="Show All Ingested Meta Leads">
        <div class="kpi-avatar-box" style="background: rgba(0, 129, 251, 0.1); color: #0081FB; border: 1px solid rgba(0, 129, 251, 0.15);">
            <i class="fa-brands fa-meta"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Meta Leads Ingested</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #0F172A; line-height: 1.1; margin: 2px 0;">
                {{ number_format($totalMetaLeads) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Total FB &amp; IG enquiries</div>
        </div>
    </a>

    <!-- Metric 2: Today's Inbound -->
    <a href="{{ route('admin.meta-integration.index', ['filter' => 'today']) }}" class="meta-kpi-card {{ ($filter ?? '') === 'today' ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer;" title="Filter Leads Ingested Today">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Today's Inbound</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #10B981; line-height: 1.1; margin: 2px 0;">
                {{ number_format($todayMetaLeads) }}
            </div>
            <div style="font-size: 11.5px; color: #10B981; font-weight: 600;">Ingested today</div>
        </div>
    </a>

    <!-- Metric 3: Auto-Assigned Staff -->
    <a href="{{ route('admin.meta-integration.index', ['filter' => 'assigned']) }}" class="meta-kpi-card {{ ($filter ?? '') === 'assigned' ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer;" title="Filter Assigned Meta Leads">
        <div class="kpi-avatar-box kpi-avatar-purple">
            <i class="fa-solid fa-arrows-spin"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Auto-Assigned Staff</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #6366F1; line-height: 1.1; margin: 2px 0;">
                {{ number_format($assignedMetaLeads) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Round-robin distributed</div>
        </div>
    </a>

    <!-- Metric 4: Webhook Gateway -->
    <div class="meta-kpi-card" style="cursor: pointer;" onclick="openMetaConfigModal()" title="Click to view Webhook URL & Verify Token">
        <div class="kpi-avatar-box" style="background: rgba(16, 185, 129, 0.1); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.15);">
            <i class="fa-solid fa-tower-broadcast"></i>
        </div>
        <div style="flex-grow: 1;">
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em; display: flex; align-items: center; justify-content: space-between;">
                <span>Webhook Gateway</span>
                <i class="fa-solid fa-gear" style="font-size: 10px; color: #94A3B8;"></i>
            </div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 800; color: #059669; line-height: 1.2; margin: 2px 0; display: flex; align-items: center; gap: 8px;">
                <span class="meta-status-pulse"></span>
                <span>Active &amp; Ready</span>
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Listening on port 80/443</div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- 3. TABLE SEARCH, FILTER & TOOLBAR (STAFF DIRECTORY STYLE)     -->
<!-- ============================================================ -->
<form method="GET" action="{{ route('admin.meta-integration.index') }}" class="doxa-table-toolbar" style="margin-bottom: 20px;">
    <div class="table-toolbar-left">
        <!-- Search Box -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search lead, phone, email, ID..." class="table-search-input">
        </div>

        <!-- Filter: Campaign -->
        <select name="campaign_id" class="table-filter-select" onchange="this.form.submit()" style="max-width: 160px;">
            <option value="">All Meta Campaigns</option>
            @foreach($campaigns as $camp)
                <option value="{{ $camp->id }}" {{ ($campaignFilter ?? '') == $camp->id ? 'selected' : '' }}>
                    {{ Str::limit($camp->name, 22) }}
                </option>
            @endforeach
        </select>

        <!-- Filter: Staff Assignment -->
        <select name="staff_id" class="table-filter-select" onchange="this.form.submit()" style="max-width: 140px;">
            <option value="">All Telecallers</option>
            <option value="unassigned" {{ ($staffFilter ?? '') === 'unassigned' ? 'selected' : '' }}>⚠️ Unassigned Leads</option>
            @foreach($staffMembers as $staff)
                <option value="{{ $staff->id }}" {{ ($staffFilter ?? '') == $staff->id ? 'selected' : '' }}>
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>

        <!-- Apply Button -->
        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(!empty($search) || !empty($campaignFilter) || !empty($staffFilter))
            <a href="{{ route('admin.meta-integration.index') }}" class="btn-table-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
        @endif
    </div>

    <!-- Right Toolbar Actions -->
    <div class="table-toolbar-right">
        <!-- Settings Button -->
        <button type="button" onclick="openMetaConfigModal()" class="btn-manage-cols" title="API & Webhook Configuration">
            <i class="fa-solid fa-sliders"></i> Settings
        </button>

        <!-- Upload CSV Button -->
        <button type="button" onclick="openAddLeadModal('csv')" class="btn-manage-cols" style="color: #059669; border-color: rgba(5, 150, 105, 0.3);">
            <i class="fa-solid fa-file-csv" style="color: #059669;"></i> Upload CSV
        </button>
    </div>
</form>

<style>
@media (max-width: 768px) {
    .meta-desktop-view {
        display: none !important;
    }
    .meta-mobile-cards {
        display: flex !important;
    }
}
@media (min-width: 769px) {
    .meta-desktop-view {
        display: block !important;
    }
    .meta-mobile-cards {
        display: none !important;
    }
}
</style>

<!-- ============================================================ -->
<!-- 4. PRIMARY HERO: FULL-WIDTH TABLE CARD                       -->
<!-- ============================================================ -->
<div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); overflow: hidden; margin-bottom: 24px;">
    <!-- Table Title Header -->
    <div style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(0, 129, 251, 0.1); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                <i class="fa-brands fa-meta"></i>
            </div>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <span>Live Ingested Meta Leads Stream</span>
            </h3>
            <span style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                {{ $recentLeads->total() ?? count($recentLeads) }} Leads
            </span>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <button type="button" onclick="openAddLeadModal('single')" style="background: linear-gradient(135deg, #0081FB, #0064E0); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12.5px; font-weight: 700; border: none; border-radius: 9px; padding: 8px 16px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 3px 10px rgba(0, 129, 251, 0.25); transition: all 0.2s ease;">
                <i class="fa-solid fa-user-plus"></i> Add Lead
            </button>
            <a href="{{ route('admin.leads.index') }}?source=META_ADS" style="color: #0081FB; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 9px; background: #EFF6FF; border: 1px solid rgba(0, 129, 251, 0.2); transition: all 0.15s ease;">
                <span>Open in Full CRM</span> <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
            </a>
        </div>
    </div>

    <!-- Main Table Desktop View (Wide Screens) -->
    <div class="meta-desktop-view table-responsive-wrapper" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table class="doxa-table" id="meta-leads-table" style="width: 100%; min-width: 960px; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                    <th style="padding: 12px 14px 12px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 24%;">LEAD PROSPECT &amp; CONTACT</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 19%;">META CAMPAIGN &amp; IDS</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 23%;">QUESTIONS &amp; REQUIREMENTS</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 16%;">TELECALLER ALLOCATION</th>
                    <th style="padding: 12px 20px 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; width: 18%;">INGESTED / ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLeads as $lead)
                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                    
                    $customAnswers = [];
                    if (!empty($lead->raw_field_data) && is_array($lead->raw_field_data)) {
                        foreach($lead->raw_field_data as $fld) {
                            $fName = strtolower($fld['name'] ?? '');
                            if (!in_array($fName, ['full_name', 'name', 'phone_number', 'phone', 'email', 'city'])) {
                                $val = is_array($fld['values'] ?? null) ? ($fld['values'][0] ?? '') : ($fld['values'] ?? '');
                                if (!empty($val)) {
                                    $customAnswers[] = [
                                        'label' => ucwords(str_replace(['_', '-'], ' ', $fName)),
                                        'val'   => $val
                                    ];
                                }
                            }
                        }
                    }

                    $metaLeadViewData = [
                        'id'             => $lead->id,
                        'name'           => $lead->name,
                        'phone'          => $lead->phone,
                        'clean_phone'    => $cleanPhone,
                        'email'          => $lead->email ?? 'No email',
                        'city'           => $lead->city ?? 'N/A',
                        'campaign_name'  => $lead->campaign?->name ?? 'Meta Lead Ad Campaign',
                        'meta_leadgen_id'=> $lead->meta_leadgen_id ?? 'N/A',
                        'temperature'    => $lead->temperature ?? 'HOT',
                        'questions'      => $customAnswers,
                        'requirement_notes' => $lead->requirement_notes ?? '',
                        'assigned_staff' => $lead->assignedUser ? ($lead->assignedUser->name . ' (' . ucwords(str_replace('_', ' ', $lead->assignedUser->role)) . ')') : 'Unassigned',
                        'created_at'     => $lead->created_at->format('d M Y, h:i A'),
                        'edit_url'       => route('admin.leads.edit', $lead),
                        'delete_url'     => route('admin.leads.destroy', $lead),
                    ];
                @endphp
                <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Lead Name & Contact Details -->
                    <td style="padding: 11px 14px 11px 20px; overflow: hidden;">
                        <div style="display: flex; align-items: flex-start; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 9px; background: rgba(0, 129, 251, 0.08); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; flex-shrink: 0;">
                                {{ strtoupper(substr($lead->name, 0, 2)) }}
                            </div>
                            <div style="overflow: hidden;">
                                <a href="javascript:void(0)" onclick="openViewMetaLeadModal({{ json_encode($metaLeadViewData) }})" style="color: #2563EB; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 800; display: inline-flex; align-items: center; gap: 4px; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view Meta lead details for {{ $lead->name }}">
                                    <span>{{ $lead->name }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px; opacity: 0.65;"></i>
                                </a>
                                <div style="font-size: 12px; color: #475569; margin-top: 2px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-phone" style="font-size: 10px; color: #64748B;"></i>
                                    <span class="font-mono">{{ $lead->phone }}</span>
                                    @if(function_exists('openDialer') || true)
                                        <button type="button" onclick="window.openDialerModal ? window.openDialerModal('{{ $lead->phone }}', '{{ addslashes($lead->name) }}') : window.location.href='tel:{{ $lead->phone }}'" style="border: none; background: #ECFDF5; color: #059669; padding: 2px 6px; border-radius: 5px; font-size: 10px; cursor: pointer;" title="Instant Call">
                                             <i class="fa-solid fa-phone-flip"></i>
                                        </button>
                                    @endif
                                </div>
                                @if($lead->email)
                                    <div style="font-size: 11.5px; color: #64748B; margin-top: 1px; display: flex; align-items: center; gap: 5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <i class="fa-regular fa-envelope" style="font-size: 10px;"></i>
                                        <span>{{ $lead->email }}</span>
                                    </div>
                                @endif
                                @if($lead->city)
                                    <div style="font-size: 11px; color: #94A3B8; margin-top: 1px; display: flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-location-dot" style="font-size: 9px;"></i>
                                        <span>{{ $lead->city }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- Meta Campaign & IDs -->
                    <td style="padding: 11px 10px;">
                        <div style="font-weight: 700; color: #1E293B; font-size: 12.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $lead->campaign?->name ?? 'Meta Lead Ad Campaign' }}">
                            {{ $lead->campaign?->name ?? 'Meta Lead Ad Campaign' }}
                        </div>
                        <div style="font-size: 11px; color: #0081FB; font-family: 'JetBrains Mono', monospace; margin: 3px 0; display: flex; align-items: center; gap: 4px;">
                            <span>ID: {{ Str::limit($lead->meta_leadgen_id ?? 'N/A', 14) }}</span>
                            @if(!empty($lead->meta_leadgen_id))
                                <i class="fa-regular fa-copy" onclick="copyDirectText('{{ $lead->meta_leadgen_id }}', this)" style="cursor: pointer; color: #94A3B8;" title="Copy Leadgen ID"></i>
                            @endif
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <span class="badge-pill badge-pill-blue" style="font-size: 10px; padding: 2px 7px;">
                                <i class="fa-brands fa-meta"></i> META_ADS
                            </span>
                            @if($lead->temperature)
                                @if($lead->temperature === 'HOT')
                                    <span class="badge-pill badge-pill-red" style="font-size: 9.5px; padding: 1px 6px;">🔥 HOT</span>
                                @elseif($lead->temperature === 'WARM')
                                    <span class="badge-pill badge-pill-amber" style="font-size: 9.5px; padding: 1px 6px;">☀️ WARM</span>
                                @else
                                    <span class="badge-pill badge-pill-slate" style="font-size: 9.5px; padding: 1px 6px;">❄️ COLD</span>
                                @endif
                            @endif
                        </div>
                    </td>

                    <!-- Form Answers & Requirements -->
                    <td style="padding: 11px 10px;">
                        @if(!empty($customAnswers))
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                @foreach(array_slice($customAnswers, 0, 2) as $ca)
                                    <div style="font-size: 11.5px; line-height: 1.35; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <span style="color: #64748B; font-weight: 600;">{{ $ca['label'] }}:</span>
                                        <strong style="color: #0F172A;">{{ Str::limit($ca['val'], 32) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        @elseif(!empty($lead->requirement_notes))
                            <div style="font-size: 11.5px; color: #334155; line-height: 1.35; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $lead->requirement_notes }}">
                                {{ Str::limit($lead->requirement_notes, 48) }}
                            </div>
                        @else
                            <span style="font-size: 11px; color: #94A3B8;">Standard Meta Lead Ad Form</span>
                        @endif
                    </td>

                    <!-- Telecaller / Assigned Staff -->
                    <td style="padding: 11px 10px;">
                        @if($lead->assignedUser)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 30px; height: 30px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; flex-shrink: 0;">
                                    {{ strtoupper(substr($lead->assignedUser->name, 0, 2)) }}
                                </div>
                                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <div style="font-weight: 700; font-size: 12px; color: #0F172A;">{{ $lead->assignedUser->name }}</div>
                                    <span style="font-size: 10.5px; color: #64748B;">{{ ucwords(str_replace('_', ' ', $lead->assignedUser->role)) }}</span>
                                </div>
                            </div>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                                <i class="fa-solid fa-clock"></i> Unassigned
                            </span>
                        @endif
                    </td>

                    <!-- Ingested Time & Actions -->
                    <td style="padding: 11px 20px 11px 10px; text-align: right;">
                        <div style="font-size: 11.5px; color: #1E293B; font-weight: 700;">{{ $lead->created_at->format('d M Y') }}</div>
                        <div style="font-size: 10.5px; color: #64748B; font-family: 'JetBrains Mono', monospace; margin-bottom: 6px;">{{ $lead->created_at->format('h:i A') }}</div>
                        
                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 5px;">

                            @if(!empty($lead->phone))
                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello ' . $lead->name . ', thank you for contacting us via our Meta Ad inquiry!') }}" target="_blank" class="btn-table-wa" style="width: 30px; height: 30px; min-width: 30px; min-height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; text-decoration: none;" title="Send WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            @endif

                            <a href="{{ route('admin.leads.edit', $lead) }}" class="btn-table-action" style="width: 30px; height: 30px; min-width: 30px; min-height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; text-decoration: none;" title="Edit Lead">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete Meta Lead \'{{ addslashes($lead->name) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="width: 30px; height: 30px; min-width: 30px; min-height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; color: #DC2626; border: 1px solid #FECACA; background: #FEF2F2; cursor: pointer; transition: all 0.15s ease;" title="Delete Lead" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="table-empty-row" style="text-align: center; padding: 50px 20px; color: #64748B;">
                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #EFF6FF; color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 14px auto;">
                            <i class="fa-brands fa-meta"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Meta Leads Found
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 440px; margin: 0 auto 16px auto;">
                            Start collecting enquiries by connecting your Meta Webhook or use the button below to add or import leads manually.
                        </p>
                        <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <button type="button" onclick="openAddLeadModal('single')" class="meta-btn meta-btn-primary" style="padding: 8px 18px; font-size: 12.5px;">
                                <i class="fa-solid fa-plus"></i> Add First Lead
                            </button>
                            <button type="button" onclick="openMetaConfigModal()" class="meta-btn meta-btn-secondary" style="padding: 8px 16px; font-size: 12.5px;">
                                <i class="fa-solid fa-sliders"></i> View Webhook URL
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards View (Smartphones & Tablets <= 768px: Zero overlap, native card view) -->
    <div class="meta-mobile-cards" style="display: none; flex-direction: column; gap: 12px; padding: 12px;">
        @forelse($recentLeads as $lead)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $lead->phone);
                
                $customAnswers = [];
                if (!empty($lead->raw_field_data) && is_array($lead->raw_field_data)) {
                    foreach($lead->raw_field_data as $fld) {
                        $fName = strtolower($fld['name'] ?? '');
                        if (!in_array($fName, ['full_name', 'name', 'phone_number', 'phone', 'email', 'city'])) {
                            $val = is_array($fld['values'] ?? null) ? ($fld['values'][0] ?? '') : ($fld['values'] ?? '');
                            if (!empty($val)) {
                                $customAnswers[] = [
                                    'label' => ucwords(str_replace(['_', '-'], ' ', $fName)),
                                    'val'   => $val
                                ];
                            }
                        }
                    }
                }

                $metaLeadViewData = [
                    'id'             => $lead->id,
                    'name'           => $lead->name,
                    'phone'          => $lead->phone,
                    'clean_phone'    => $cleanPhone,
                    'email'          => $lead->email ?? 'No email',
                    'city'           => $lead->city ?? 'N/A',
                    'campaign_name'  => $lead->campaign?->name ?? 'Meta Lead Ad Campaign',
                    'meta_leadgen_id'=> $lead->meta_leadgen_id ?? 'N/A',
                    'temperature'    => $lead->temperature ?? 'HOT',
                    'questions'      => $customAnswers,
                    'requirement_notes' => $lead->requirement_notes ?? '',
                    'assigned_staff' => $lead->assignedUser ? ($lead->assignedUser->name . ' (' . ucwords(str_replace('_', ' ', $lead->assignedUser->role)) . ')') : 'Unassigned',
                    'created_at'     => $lead->created_at->format('d M Y, h:i A'),
                    'edit_url'       => route('admin.leads.edit', $lead),
                    'delete_url'     => route('admin.leads.destroy', $lead),
                ];
            @endphp
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px; box-shadow: 0 2px 6px rgba(15,23,42,0.03);">
                <!-- Card Header: Avatar, Name, Temp Badge -->
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(0, 129, 251, 0.1); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; flex-shrink: 0;">
                            {{ strtoupper(substr($lead->name, 0, 2)) }}
                        </div>
                        <div style="min-width: 0; flex: 1;">
                            <a href="javascript:void(0)" onclick="openViewMetaLeadModal({{ json_encode($metaLeadViewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #1E293B; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $lead->name }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: #0081FB;"></i>
                            </a>
                            <div style="font-size: 10.5px; color: #64748B; font-family: 'JetBrains Mono', monospace; margin-top: 1px;">
                                <i class="fa-regular fa-clock" style="font-size: 9.5px;"></i> {{ $lead->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    </div>

                    <div>
                        @if($lead->temperature === 'HOT')
                            <span class="badge-pill badge-pill-red" style="font-size: 9.5px; padding: 2px 7px;">🔥 HOT</span>
                        @elseif($lead->temperature === 'WARM')
                            <span class="badge-pill badge-pill-amber" style="font-size: 9.5px; padding: 2px 7px;">☀️ WARM</span>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 9.5px; padding: 2px 7px;">❄️ COLD</span>
                        @endif
                    </div>
                </div>

                <!-- Contact Block -->
                <div style="background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 10px; padding: 10px 12px; margin-bottom: 10px; font-size: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                        <a href="tel:{{ $lead->phone }}" style="font-family: 'JetBrains Mono', monospace; font-size: 12.5px; font-weight: 700; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                            <i class="fa-solid fa-phone" style="font-size: 10.5px; color: #64748B;"></i> {{ $lead->phone }}
                        </a>
                        @if(!empty($lead->city))
                            <span style="font-size: 11px; color: #64748B;"><i class="fa-solid fa-location-dot" style="font-size: 9.5px; color: #94A3B8;"></i> {{ $lead->city }}</span>
                        @endif
                    </div>
                    @if($lead->email)
                        <div style="font-size: 11.5px; color: #64748B; display: flex; align-items: center; gap: 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <i class="fa-regular fa-envelope" style="font-size: 10.5px; color: #94A3B8;"></i>
                            <span>{{ $lead->email }}</span>
                        </div>
                    @endif
                </div>

                <!-- Meta Campaign & Leadgen Info -->
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; font-size: 11.5px;">
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <span class="badge-pill badge-pill-blue" style="font-size: 9.5px; padding: 2px 6px;">
                            <i class="fa-brands fa-meta"></i> META_ADS
                        </span>
                        <span style="font-weight: 700; color: #1E293B; font-size: 11.5px;">{{ Str::limit($lead->campaign?->name ?? 'Meta Lead Ad Campaign', 24) }}</span>
                    </div>
                    <div style="font-size: 11px; color: #0081FB; font-family: 'JetBrains Mono', monospace;">
                        <span>ID: {{ Str::limit($lead->meta_leadgen_id ?? 'N/A', 14) }}</span>
                    </div>
                </div>

                <!-- Custom Answers / Requirements (if any) -->
                @if(!empty($customAnswers))
                    <div style="background: #F1F5F9; border-radius: 8px; padding: 8px 10px; margin-bottom: 10px; font-size: 11.5px; display: flex; flex-direction: column; gap: 3px;">
                        @foreach(array_slice($customAnswers, 0, 2) as $ca)
                            <div>
                                <span style="color: #64748B; font-weight: 600;">{{ $ca['label'] }}:</span>
                                <strong style="color: #0F172A;">{{ Str::limit($ca['val'], 36) }}</strong>
                            </div>
                        @endforeach
                    </div>
                @elseif(!empty($lead->requirement_notes))
                    <div style="background: #F1F5F9; border-radius: 8px; padding: 8px 10px; margin-bottom: 10px; font-size: 11.5px; color: #334155;">
                        <span style="color: #64748B; font-weight: 600;">Notes:</span> {{ Str::limit($lead->requirement_notes, 60) }}
                    </div>
                @endif

                <!-- Telecaller Assignment & Actions -->
                <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #F1F5F9; padding-top: 10px; gap: 10px;">
                    <div>
                        @if($lead->assignedUser)
                            <span style="font-size: 11px; font-weight: 700; color: #4F46E5; background: #EEF2FF; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-regular fa-user" style="font-size: 10px;"></i> {{ $lead->assignedUser->name }}
                            </span>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 10.5px; padding: 2px 7px;">
                                <i class="fa-solid fa-clock"></i> Unassigned
                            </span>
                        @endif
                    </div>

                    <!-- Action Buttons (Right-Aligned) -->
                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                        @if(!empty($lead->phone))
                            <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello ' . $lead->name . ', thank you for contacting us via our Meta Ad inquiry!') }}" target="_blank" class="btn-table-wa" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; text-decoration: none;" title="Send WhatsApp">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                        @endif

                        <a href="{{ route('admin.leads.edit', $lead) }}" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px; text-decoration: none;" title="Edit Lead">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <button type="button" class="btn-table-action" onclick="openViewMetaLeadModal({{ json_encode($metaLeadViewData) }})" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px;" title="View Details">
                            <i class="fa-solid fa-eye" style="color: #0081FB;"></i>
                        </button>

                        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete Meta Lead \'{{ addslashes($lead->name) }}\'?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px; color: #DC2626; border: 1px solid #FECACA; background: #FEF2F2;" title="Delete Lead">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 36px 16px; text-align: center; color: #64748B;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: #EFF6FF; color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 20px; margin: 0 auto 12px auto;">
                    <i class="fa-brands fa-meta"></i>
                </div>
                <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14.5px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                    No Meta Leads Found
                </h4>
                <p style="font-size: 12px; color: #64748B; margin: 0 auto 14px auto;">
                    Start collecting enquiries by connecting your Meta Webhook or add leads manually.
                </p>
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <button type="button" onclick="openAddLeadModal('single')" class="meta-btn meta-btn-primary" style="padding: 7px 14px; font-size: 12px;">
                        <i class="fa-solid fa-plus"></i> Add Lead
                    </button>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(isset($recentLeads) && method_exists($recentLeads, 'links'))
<div class="doxa-table-pagination-outside" style="margin-bottom: 30px;">
    {{ $recentLeads->links() }}
</div>
@endif


<!-- ============================================================ -->
<!-- 4. MODAL: ADD / IMPORT META LEADS (MULTI-TAB FORM)           -->
<!-- ============================================================ -->
<div id="addLeadModal" class="meta-modal-backdrop">
    <div class="meta-modal-dialog" style="max-width: 740px;">
        <!-- Modal Header -->
        <div class="meta-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #0081FB, #0064E0); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 3px 10px rgba(0, 129, 251, 0.25);">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Add &amp; Ingest Meta Leads
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Add single enquiry, upload Meta Ads CSV, paste rows, or live fetch via Graph API
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeAddLeadModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="meta-modal-body">
            <!-- Navigation Tabs -->
            <div class="meta-modal-tabs">
                <button type="button" onclick="switchAddLeadTab('single')" id="tabBtnSingle" class="meta-modal-tab-btn active">
                    <i class="fa-solid fa-bolt"></i> Single Lead Form
                </button>
                <button type="button" onclick="switchAddLeadTab('csv')" id="tabBtnCsv" class="meta-modal-tab-btn">
                    <i class="fa-solid fa-file-arrow-up"></i> Upload Meta CSV
                </button>
                <button type="button" onclick="switchAddLeadTab('paste')" id="tabBtnPaste" class="meta-modal-tab-btn">
                    <i class="fa-solid fa-clipboard-list"></i> Paste CSV Rows
                </button>
                <button type="button" onclick="switchAddLeadTab('sync')" id="tabBtnSync" class="meta-modal-tab-btn">
                    <i class="fa-solid fa-arrows-rotate"></i> Live Graph API Sync
                </button>
            </div>

            <!-- TAB 1: SINGLE LEAD / SIMULATOR FORM -->
            <div id="tabContentSingle" style="display: block;">
                <form method="POST" action="{{ route('admin.meta-integration.test') }}">
                    @csrf
                    
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px; font-size: 12px; color: #475569; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-circle-info" style="color: #0081FB; font-size: 14px;"></i>
                        <span>This lead will be created instantly and passed through the <strong>Round-Robin Telecaller Allocation Engine</strong>.</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="meta-input-label">Lead Prospect Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="name" placeholder="e.g. Vignesh Sundaram" required class="meta-form-control">
                        </div>
                        <div>
                            <label class="meta-input-label">Mobile Phone Number <span style="color: #ef4444;">*</span></label>
                            <input type="tel" name="phone" placeholder="e.g. +91 98401 55678" required class="meta-form-control font-mono">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="meta-input-label">Email Address</label>
                            <input type="email" name="email" placeholder="e.g. vignesh.leads@gmail.com" class="meta-form-control">
                        </div>
                        <div>
                            <label class="meta-input-label">City / State</label>
                            <input type="text" name="city" placeholder="e.g. Chennai, Tamil Nadu" class="meta-form-control">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="meta-input-label">Meta Ad Campaign Name</label>
                            <input type="text" name="campaign_name" placeholder="e.g. DoxaOS Software Ads - Tamil Nadu" value="DoxaOS FB Ads" class="meta-form-control">
                        </div>
                        <div>
                            <label class="meta-input-label">Company / Business Name</label>
                            <input type="text" name="company_name" placeholder="e.g. Raja Tech Solutions" class="meta-form-control">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                        <div>
                            <label class="meta-input-label">Custom Field: "Service Required"</label>
                            <input type="text" name="service_required" placeholder="e.g. ERP &amp; Billing Software" class="meta-form-control">
                        </div>
                        <div>
                            <label class="meta-input-label">Custom Field: "Budget"</label>
                            <input type="text" name="budget" placeholder="e.g. ₹50,000 - ₹1,00,000" class="meta-form-control">
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                        <button type="button" onclick="closeAddLeadModal()" class="meta-btn meta-btn-secondary">Cancel</button>
                        <button type="submit" class="meta-btn meta-btn-primary">
                            <i class="fa-solid fa-paper-plane"></i> Save &amp; Ingest Lead
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAB 2: UPLOAD CSV FILE FORM -->
            <div id="tabContentCsv" style="display: none;">
                <form method="POST" action="{{ route('admin.meta-integration.import') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div id="dropZone" onclick="document.getElementById('csvFileInput').click()" style="border: 2px dashed #CBD5E1; border-radius: 12px; padding: 26px 20px; text-align: center; background: #F8FAFC; cursor: pointer; transition: all 0.2s ease; margin-bottom: 18px;">
                        <div style="width: 44px; height: 44px; border-radius: 50%; background: rgba(0, 129, 251, 0.08); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto 10px auto;">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">
                            Click to browse or drop your Meta Ads CSV export here
                        </div>
                        <p style="font-size: 12px; color: #64748B; margin: 0 0 10px 0;">
                            Supports CSV exports from Facebook Ads Manager or Meta Business Suite
                        </p>
                        <input type="file" id="csvFileInput" name="csv_file" accept=".csv,.txt" style="display: none;" onchange="handleFileSelected(this)">
                        
                        <div id="fileSelectedDisplay" style="display: none; margin-top: 8px;">
                            <span style="display: inline-flex; align-items: center; gap: 8px; background: #ECFDF5; border: 1px solid #10B981; color: #065F46; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                                <i class="fa-solid fa-circle-check" style="color: #10B981;"></i>
                                <span id="fileNameText">filename.csv</span>
                                <i class="fa-solid fa-xmark" onclick="clearSelectedFile(event)" style="cursor: pointer; margin-left: 6px;" title="Remove file"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Ingestion Rules Row -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 18px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                            <div>
                                <label class="meta-input-label">Meta Ad Campaign</label>
                                <select name="campaign_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600;">
                                    <option value="">-- Auto-detect from CSV 'campaign_name' --</option>
                                    @foreach($campaigns as $camp)
                                        <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="meta-input-label">Telecaller Assignment</label>
                                <select name="assigned_to" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600;">
                                    <option value="round_robin">⚡ Auto-Assign: Round-Robin (Active Telecallers)</option>
                                    <option value="unassigned">Leave Unassigned</option>
                                    <optgroup label="Direct Staff Member:">
                                        @foreach($staffMembers as $staff)
                                            <option value="{{ $staff->id }}">{{ $staff->name }} ({{ ucwords(str_replace('_', ' ', $staff->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label class="meta-input-label">Duplicate Prevention</label>
                                <select name="duplicate_action" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600;">
                                    <option value="skip">Skip duplicates (Recommended)</option>
                                    <option value="update">Update existing lead records</option>
                                    <option value="create">Import anyway &amp; mark duplicate</option>
                                </select>
                            </div>

                            <div>
                                <label class="meta-input-label">Initial Lead Temperature</label>
                                <select name="temperature" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600;">
                                    <option value="HOT" selected>🔥 HOT (Immediate call required)</option>
                                    <option value="WARM">☀️ WARM (Standard follow-up)</option>
                                    <option value="COLD">❄️ COLD (Nurture)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                        <a href="{{ route('admin.meta-integration.sample-csv') }}" class="meta-btn meta-btn-secondary" style="font-size: 12px; padding: 7px 12px;">
                            <i class="fa-solid fa-download"></i> Download Sample CSV
                        </a>
                        <div style="display: flex; gap: 10px;">
                            <button type="button" onclick="closeAddLeadModal()" class="meta-btn meta-btn-secondary">Cancel</button>
                            <button type="submit" class="meta-btn meta-btn-primary">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Import CSV Leads
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- TAB 3: PASTE CSV DATA -->
            <div id="tabContentPaste" style="display: none;">
                <form method="POST" action="{{ route('admin.meta-integration.import') }}">
                    @csrf
                    <div style="margin-bottom: 14px;">
                        <label class="meta-input-label">
                            Paste CSV Data (Include Header Row):
                        </label>
                        <textarea name="csv_text" rows="7" placeholder="full_name,phone_number,email,city,campaign_name,service_required,budget&#10;Arun Prakash,+919840123456,arun@gmail.com,Chennai,DoxaOS FB Ads,Cloud ERP,100000&#10;Divya Bharathi,+919789012345,divya@gmail.com,Coimbatore,DoxaOS FB Ads,Billing Software,50000" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 12px; font-size: 12px; font-family: 'JetBrains Mono', monospace; color: #0F172A; resize: vertical; line-height: 1.5; background: #F8FAFC;"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="meta-input-label">Telecaller Assignment</label>
                            <select name="assigned_to" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600;">
                                <option value="round_robin">⚡ Auto-Assign: Round-Robin</option>
                                <option value="unassigned">Leave Unassigned</option>
                                @foreach($staffMembers as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="meta-input-label">Duplicate Prevention</label>
                            <select name="duplicate_action" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 12.5px; background: #FFFFFF; font-weight: 600;">
                                <option value="skip">Skip duplicates</option>
                                <option value="update">Update existing records</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                        <button type="button" onclick="closeAddLeadModal()" class="meta-btn meta-btn-secondary">Cancel</button>
                        <button type="submit" class="meta-btn meta-btn-primary">
                            <i class="fa-solid fa-clipboard-check"></i> Parse &amp; Ingest Pasted Rows
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAB 4: LIVE GRAPH API SYNC -->
            <div id="tabContentSync" style="display: none;">
                <form method="POST" action="{{ route('admin.meta-integration.sync-api') }}">
                    @csrf
                    <div style="background: rgba(0, 129, 251, 0.04); border: 1px solid rgba(0, 129, 251, 0.2); border-radius: 12px; padding: 16px; margin-bottom: 16px;">
                        <div style="font-weight: 800; color: #0081FB; font-size: 13.5px; margin-bottom: 4px; display: flex; align-items: center; gap: 7px;">
                            <i class="fa-solid fa-bolt"></i> Direct Live Fetch via Form ID
                        </div>
                        <p style="font-size: 12px; color: #475569; margin: 0 0 12px 0;">
                            Connects directly to Meta Graph API using your saved Page Access Token to retrieve recent leads.
                        </p>

                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 12px; margin-bottom: 14px;">
                            <div>
                                <label class="meta-input-label">Meta Lead Form ID (form_id) <span style="color: #ef4444;">*</span></label>
                                <input type="text" name="meta_form_id" placeholder="e.g. 102938475619283" required class="meta-code-input">
                            </div>
                            <div>
                                <label class="meta-input-label">Max Leads to Pull</label>
                                <input type="number" name="lead_limit" value="50" min="1" max="200" class="meta-code-input">
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                        <button type="button" onclick="closeAddLeadModal()" class="meta-btn meta-btn-secondary">Cancel</button>
                        <button type="submit" class="meta-btn meta-btn-primary">
                            <i class="fa-solid fa-arrows-rotate"></i> Pull Live Leads
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================ -->
<!-- 5. MODAL: META API & WEBHOOK CONFIGURATION                   -->
<!-- ============================================================ -->
<div id="metaConfigModal" class="meta-modal-backdrop">
    <div class="meta-modal-dialog" style="max-width: 680px;">
        <!-- Modal Header -->
        <div class="meta-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(99, 102, 241, 0.1); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Meta API &amp; Webhook Credentials
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Configure endpoints and Page Access Token for automatic lead ingestion
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeMetaConfigModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="meta-modal-body">
            <!-- STEP 1: WEBHOOK ENDPOINTS -->
            <div style="margin-bottom: 22px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="font-size: 13px; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 7px;">
                        <span style="width: 22px; height: 22px; border-radius: 50%; background: #0081FB; color: #FFFFFF; font-size: 11px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800;">1</span>
                        <span>Webhook Endpoint Setup</span>
                    </div>
                    <span class="badge-pill badge-pill-blue" style="font-size: 10px;">Step 1: Webhook</span>
                </div>

                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; font-size: 12px; color: #475569; line-height: 1.5; display: flex; align-items: flex-start; gap: 8px;">
                    <i class="fa-solid fa-circle-info" style="color: #0081FB; font-size: 14px; margin-top: 2px;"></i>
                    <div>
                        In <strong>developers.facebook.com</strong> &rarr; Your App &rarr; <strong>Webhooks</strong> &rarr; Select <strong>Page</strong> &rarr; Subscribe to <strong>leadgen</strong> field.
                    </div>
                </div>

                <div style="margin-bottom: 12px;">
                    <label class="meta-input-label">Callback URL</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="webhookUrlModalInput" value="{{ $webhookUrl }}" readonly class="meta-code-input">
                        <button type="button" onclick="copyToClipboard('webhookUrlModalInput', this)" class="meta-copy-btn">
                            <i class="fa-regular fa-copy"></i> Copy
                        </button>
                    </div>
                </div>

                <div>
                    <label class="meta-input-label">Verify Token (hub.verify_token)</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="verifyTokenModalInput" value="{{ $verifyToken }}" readonly class="meta-code-input">
                        <button type="button" onclick="copyToClipboard('verifyTokenModalInput', this)" class="meta-copy-btn">
                            <i class="fa-regular fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
            </div>

            <hr style="border: none; border-top: 1px solid #F1F5F9; margin: 20px 0;">

            <!-- STEP 2: GRAPH API CREDENTIALS FORM -->
            <form method="POST" action="{{ route('admin.meta-integration.credentials') }}">
                @csrf
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="font-size: 13px; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 7px;">
                        <span style="width: 22px; height: 22px; border-radius: 50%; background: #6366F1; color: #FFFFFF; font-size: 11px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800;">2</span>
                        <span>Meta Graph API Credentials</span>
                    </div>
                    <span class="badge-pill badge-pill-purple" style="font-size: 10px;">Step 2: Auth</span>
                </div>

                <div style="margin-bottom: 14px;">
                    <label class="meta-input-label">Page Access Token (EAAG...)</label>
                    <div style="position: relative;">
                        <input type="password" id="modalPageAccessTokenInput" name="page_access_token" value="{{ $pageAccessToken }}" placeholder="Paste your Long-Lived Meta Page Access Token" class="meta-code-input" style="padding-right: 38px;">
                        <button type="button" onclick="togglePasswordVisibility('modalPageAccessTokenInput', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94A3B8; cursor: pointer; padding: 0;" title="Toggle Visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div style="margin-bottom: 14px;">
                    <label class="meta-input-label">App Secret <span style="font-weight: 500; color: #94A3B8; text-transform: none;">(Optional for SHA256 appsecret_proof)</span></label>
                    <div style="position: relative;">
                        <input type="password" id="modalAppSecretInput" name="app_secret" value="{{ $appSecret }}" placeholder="Facebook App Secret" class="meta-code-input" style="padding-right: 38px;">
                        <button type="button" onclick="togglePasswordVisibility('modalAppSecretInput', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94A3B8; cursor: pointer; padding: 0;" title="Toggle Visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px;">
                    <div>
                        <label class="meta-input-label">Verify Token Sync</label>
                        <input type="text" name="verify_token" value="{{ $verifyToken }}" required class="meta-code-input">
                    </div>
                    <div>
                        <label class="meta-input-label">Graph API Version</label>
                        <input type="text" name="graph_version" value="{{ $graphVersion }}" required class="meta-code-input">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                    <button type="button" onclick="closeMetaConfigModal()" class="meta-btn meta-btn-secondary">Cancel</button>
                    <button type="submit" class="meta-btn meta-btn-primary" style="background: #4F46E5;">
                        <i class="fa-solid fa-floppy-disk"></i> Save &amp; Sync Credentials
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: SINGLE META LEAD VIEW (DETAILS)                       -->
<!-- ============================================================ -->
<div id="viewMetaLeadModal" class="meta-modal-backdrop">
    <div class="meta-modal-dialog" style="max-width: 620px;">
        <!-- Modal Header -->
        <div class="meta-modal-header" style="background: linear-gradient(135deg, #F8FAFC, #EFF6FF);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0081FB, #0064E0); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 4px 12px rgba(0, 129, 251, 0.25);">
                    <i class="fa-brands fa-meta"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="meta_modal_lead_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0F172A; margin: 0;">Lead Details</h3>
                        <span id="meta_modal_temp_badge" class="badge-pill badge-pill-red" style="font-size: 10px; padding: 2px 8px;">🔥 HOT</span>
                        <span class="badge-pill badge-pill-blue" style="font-size: 10px; padding: 2px 8px;"><i class="fa-brands fa-meta"></i> META_ADS</span>
                    </div>
                    <span id="meta_modal_lead_created" style="font-size: 11.5px; color: #64748B;">Ingested Recently</span>
                </div>
            </div>
            <button type="button" onclick="closeViewMetaLeadModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="meta-modal-body" style="padding: 24px; max-height: 70vh; overflow-y: auto;">
            <!-- Contact Card -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Mobile Number</div>
                    <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px;">
                        <i class="fa-solid fa-phone" style="font-size: 11px; color: #64748B;"></i>
                        <span id="meta_modal_phone" class="font-mono" style="font-size: 13.5px; font-weight: 700; color: #0F172A;">-</span>
                    </div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Email Address</div>
                    <div id="meta_modal_email" style="font-size: 12.5px; color: #334155; margin-top: 3px; word-break: break-all;">-</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">City / Location</div>
                    <div id="meta_modal_city" style="font-size: 12.5px; font-weight: 600; color: #1E293B; margin-top: 3px;">-</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Telecaller Assigned</div>
                    <div id="meta_modal_staff" style="font-size: 12.5px; font-weight: 700; color: #4F46E5; margin-top: 3px;">Unassigned</div>
                </div>
            </div>

            <!-- Campaign & ID Card -->
            <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                <div style="font-size: 11px; font-weight: 800; color: #1E40AF; text-transform: uppercase; margin-bottom: 4px;">Associated Meta Ad Campaign</div>
                <div id="meta_modal_campaign" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #1D4ED8; margin-bottom: 6px;">
                    Meta Lead Ad Campaign
                </div>
                <div style="font-size: 11px; color: #0081FB; font-family: monospace; display: flex; align-items: center; gap: 6px;">
                    <span>Meta Leadgen ID: <strong id="meta_modal_leadgen_id">-</strong></span>
                    <i class="fa-regular fa-copy" id="meta_modal_copy_btn" style="cursor: pointer; color: #64748B;" title="Copy ID"></i>
                </div>
            </div>

            <!-- Form Questions & Responses -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px;">
                <div style="font-size: 11.5px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                    Meta Ad Form Answers &amp; Requirements
                </div>
                <div id="meta_modal_qa_container" style="display: flex; flex-direction: column; gap: 8px;">
                    <!-- Dynamically populated -->
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <form id="meta_modal_delete_form" method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this Meta Lead?');">
                @csrf
                @method('DELETE')
                <button type="submit" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;" onmouseover="this.style.background='#FCA5A5'" onmouseout="this.style.background='#FEE2E2'">
                    <i class="fa-solid fa-trash-can"></i> Delete Lead
                </button>
            </form>

            <div style="display: flex; align-items: center; gap: 8px;">
                <a id="meta_modal_wa_btn" href="#" target="_blank" class="meta-btn" style="background: #25D366; color: #FFFFFF; padding: 8px 14px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                </a>
                <a id="meta_modal_edit_btn" href="#" class="meta-btn meta-btn-primary" style="padding: 8px 16px; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Lead
                </a>
                <button type="button" onclick="closeViewMetaLeadModal()" class="meta-btn meta-btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- 6. JAVASCRIPT FOR MODALS & ACTIONS                           -->
<!-- ============================================================ -->
<script>
// Open / Close Single Meta Lead View Modal
function openViewMetaLeadModal(data) {
    const modal = document.getElementById('viewMetaLeadModal');
    if (!modal) return;

    document.getElementById('meta_modal_lead_name').innerText = data.name || 'Lead Details';
    document.getElementById('meta_modal_lead_created').innerText = 'Ingested on ' + (data.created_at || 'Recently');
    document.getElementById('meta_modal_phone').innerText = data.phone || 'N/A';
    document.getElementById('meta_modal_email').innerText = data.email || 'No email';
    document.getElementById('meta_modal_city').innerText = data.city || 'N/A';
    document.getElementById('meta_modal_staff').innerText = data.assigned_staff || 'Unassigned';
    document.getElementById('meta_modal_campaign').innerText = data.campaign_name || 'Meta Lead Ad Campaign';
    document.getElementById('meta_modal_leadgen_id').innerText = data.meta_leadgen_id || 'N/A';

    // Temp badge
    const tempBadge = document.getElementById('meta_modal_temp_badge');
    tempBadge.innerText = (data.temperature === 'HOT' ? '🔥 HOT' : (data.temperature === 'WARM' ? '☀️ WARM' : '❄️ COLD'));
    if (data.temperature === 'HOT') {
        tempBadge.className = 'badge-pill badge-pill-red';
    } else if (data.temperature === 'WARM') {
        tempBadge.className = 'badge-pill badge-pill-amber';
    } else {
        tempBadge.className = 'badge-pill badge-pill-slate';
    }

    // QA Container
    const qaContainer = document.getElementById('meta_modal_qa_container');
    qaContainer.innerHTML = '';
    if (data.questions && data.questions.length > 0) {
        data.questions.forEach(function(q) {
            const row = document.createElement('div');
            row.style.cssText = 'background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 12px; font-size: 12.5px;';
            row.innerHTML = '<span style="color: #64748B; font-weight: 600; display: block; margin-bottom: 2px;">' + (q.label || 'Question') + ':</span><strong style="color: #0F172A;">' + (q.val || 'N/A') + '</strong>';
            qaContainer.appendChild(row);
        });
    }
    if (data.requirement_notes) {
        const row = document.createElement('div');
        row.style.cssText = 'background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 12px; font-size: 12.5px;';
        row.innerHTML = '<span style="color: #64748B; font-weight: 600; display: block; margin-bottom: 2px;">Requirement Notes:</span><span style="color: #334155;">' + data.requirement_notes + '</span>';
        qaContainer.appendChild(row);
    }
    if (!data.requirement_notes && (!data.questions || data.questions.length === 0)) {
        qaContainer.innerHTML = '<span style="font-size: 12px; color: #94A3B8; font-style: italic;">Standard Meta Lead Ad Form (no custom question fields).</span>';
    }

    // Copy Leadgen ID button
    const copyBtn = document.getElementById('meta_modal_copy_btn');
    if (copyBtn) {
        copyBtn.onclick = function() {
            copyDirectText(data.meta_leadgen_id, copyBtn);
        };
    }

    // Buttons
    document.getElementById('meta_modal_edit_btn').href = data.edit_url || '#';
    document.getElementById('meta_modal_wa_btn').href = 'https://wa.me/' + (data.clean_phone || '') + '?text=' + encodeURIComponent('Hello ' + (data.name || '') + ', thank you for contacting us via our Meta Ad inquiry!');

    const delForm = document.getElementById('meta_modal_delete_form');
    if (delForm && data.delete_url) {
        delForm.action = data.delete_url;
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeViewMetaLeadModal() {
    const modal = document.getElementById('viewMetaLeadModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Open / Close Add Lead Modal
function openAddLeadModal(defaultTab = 'single') {
    const modal = document.getElementById('addLeadModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    switchAddLeadTab(defaultTab);
}

function closeAddLeadModal() {
    const modal = document.getElementById('addLeadModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Open / Close Meta Config Modal
function openMetaConfigModal() {
    const modal = document.getElementById('metaConfigModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeMetaConfigModal() {
    const modal = document.getElementById('metaConfigModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Switch Tabs inside Add Lead Modal
function switchAddLeadTab(tabName) {
    const tabSingle = document.getElementById('tabContentSingle');
    const tabCsv = document.getElementById('tabContentCsv');
    const tabPaste = document.getElementById('tabContentPaste');
    const tabSync = document.getElementById('tabContentSync');

    const btnSingle = document.getElementById('tabBtnSingle');
    const btnCsv = document.getElementById('tabBtnCsv');
    const btnPaste = document.getElementById('tabBtnPaste');
    const btnSync = document.getElementById('tabBtnSync');

    [btnSingle, btnCsv, btnPaste, btnSync].forEach(b => { if(b) b.classList.remove('active'); });
    [tabSingle, tabCsv, tabPaste, tabSync].forEach(t => { if(t) t.style.display = 'none'; });

    if (tabName === 'csv') {
        if (tabCsv) tabCsv.style.display = 'block';
        if (btnCsv) btnCsv.classList.add('active');
    } else if (tabName === 'paste') {
        if (tabPaste) tabPaste.style.display = 'block';
        if (btnPaste) btnPaste.classList.add('active');
    } else if (tabName === 'sync') {
        if (tabSync) tabSync.style.display = 'block';
        if (btnSync) btnSync.classList.add('active');
    } else {
        if (tabSingle) tabSingle.style.display = 'block';
        if (btnSingle) btnSingle.classList.add('active');
    }
}

// Handle Drag & Drop / File Selection
function handleFileSelected(input) {
    const display = document.getElementById('fileSelectedDisplay');
    const text = document.getElementById('fileNameText');
    if (input.files && input.files[0]) {
        if (text) text.innerText = input.files[0].name;
        if (display) display.style.display = 'inline-block';
    }
}

function clearSelectedFile(e) {
    e.stopPropagation();
    const input = document.getElementById('csvFileInput');
    const display = document.getElementById('fileSelectedDisplay');
    if (input) input.value = '';
    if (display) display.style.display = 'none';
}

// Copy to Clipboard Helpers
function copyToClipboard(elementId, btnElement) {
    const input = document.getElementById(elementId);
    if (!input) return;
    
    input.select();
    input.setSelectionRange(0, 99999);
    
    const showSuccess = () => {
        if (!btnElement) return;
        const originalHtml = btnElement.innerHTML;
        btnElement.style.background = '#ECFDF5';
        btnElement.style.borderColor = '#10B981';
        btnElement.style.color = '#059669';
        btnElement.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
        
        setTimeout(() => {
            btnElement.style.background = '';
            btnElement.style.borderColor = '';
            btnElement.style.color = '';
            btnElement.innerHTML = originalHtml;
        }, 2000);
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value).then(showSuccess).catch(() => {
            document.execCommand('copy');
            showSuccess();
        });
    } else {
        document.execCommand('copy');
        showSuccess();
    }
}

function copyDirectText(text, iconElement) {
    if (!text) return;
    navigator.clipboard.writeText(text).then(() => {
        if (iconElement) {
            iconElement.classList.remove('fa-copy', 'fa-regular');
            iconElement.classList.add('fa-check', 'fa-solid');
            iconElement.style.color = '#10B981';
            setTimeout(() => {
                iconElement.classList.remove('fa-check', 'fa-solid');
                iconElement.classList.add('fa-copy', 'fa-regular');
                iconElement.style.color = '#94A3B8';
            }, 2000);
        }
    });
}

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
}

// Close Modals on backdrop click or ESC
window.addEventListener('click', function(e) {
    const addLeadModal = document.getElementById('addLeadModal');
    const metaConfigModal = document.getElementById('metaConfigModal');
    const viewMetaLeadModal = document.getElementById('viewMetaLeadModal');
    if (e.target === addLeadModal) closeAddLeadModal();
    if (e.target === metaConfigModal) closeMetaConfigModal();
    if (e.target === viewMetaLeadModal) closeViewMetaLeadModal();
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddLeadModal();
        closeMetaConfigModal();
        closeViewMetaLeadModal();
    }
});
</script>
@endsection
