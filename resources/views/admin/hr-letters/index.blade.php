@extends('layouts.admin')

@section('title', 'HR Letters & Employee Lifecycle Desk')

@section('content')

<!-- Header Area: Title on Left, 3 Action Buttons on Right -->
<div class="crm-header hr-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap;">
    <!-- Left: Title & Subtitle with Icon -->
    <div class="hr-header-title-box" style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 280px;">
        <div class="hr-title-icon-orb" style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #6366F1 0%, #4338CA 100%); color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35); flex-shrink: 0;">
            <i class="fa-solid fa-file-signature"></i>
        </div>
        <div>
            <h1 class="crm-title" style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
                {{ $isSuperAdmin ? 'HR Letters & Lifecycle Desk' : 'My HR Letters & Exit Desk' }}
            </h1>
            <p class="crm-subtitle" style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                {{ $isSuperAdmin ? 'Central repository for Staff Onboarding Offers, Resignations & Relieving, and Intern Course Completion Certificates.' : 'Personal employee portal to view your offer letter, submit exit applications, and track certificates.' }}
            </p>
        </div>
    </div>

    <!-- Right: The Action Buttons -->
    <div class="hr-header-actions" style="display: flex; gap: 10px; align-items: center; margin-left: auto; flex-wrap: wrap;">
        @if($isSuperAdmin)
        <button type="button" onclick="openModal('createOfferModal')" class="hr-btn-primary" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 10px 18px; border-radius: 10px; border: none; cursor: pointer; font-weight: 700; font-size: 13px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3); display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s;">
            <i class="fa-solid fa-file-circle-plus"></i> + New Offer Letter
        </button>
        @endif

        <button type="button" onclick="openModal('fileResignationModal')" class="hr-btn-secondary" style="background: {{ $isSuperAdmin ? '#FFFFFF' : 'linear-gradient(135deg, #EF4444 0%, #DC2626 100%)' }}; border: {{ $isSuperAdmin ? '1px solid #CBD5E1' : 'none' }}; color: {{ $isSuperAdmin ? '#334155' : '#FFFFFF' }}; padding: 10px 18px; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s; box-shadow: {{ $isSuperAdmin ? 'none' : '0 4px 14px rgba(239, 68, 68, 0.3)' }};">
            <i class="fa-solid fa-arrow-right-from-bracket" style="color: {{ $isSuperAdmin ? '#EF4444' : '#FFF' }};"></i> {{ $isSuperAdmin ? 'File Resignation' : 'Apply / File Resignation' }}
        </button>

        @if($isSuperAdmin)
        <button type="button" onclick="openModal('issueCertModal')" class="hr-btn-secondary" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #FFF; padding: 10px 18px; border-radius: 10px; border: none; cursor: pointer; font-weight: 700; font-size: 13px; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3); display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s;">
            <i class="fa-solid fa-award"></i> Issue Certificate
        </button>
        @endif
    </div>
</div>

<!-- 4 Executive KPI Cards (Clickable Filter Boxes) -->
<div class="crm-kpi-grid hr-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <!-- 1. Offer Letters -->
    <div id="kpi-card-offer" class="hr-kpi-filter-box" onclick="setHrTypeFilter('offer')" title="Click to filter by Offer Letters" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); cursor: pointer; transition: all 0.22s ease-in-out; position: relative; user-select: none;">
        <div class="hr-kpi-content-wrap" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="hr-kpi-left-group" style="display: flex; align-items: center; gap: 12px;">
                <div class="kpi-icon-wrap" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(37, 99, 235, 0.12); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div class="hr-kpi-text-box">
                    <div class="hr-kpi-title" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">{{ $isSuperAdmin ? 'Total Offer Letters' : 'My Offer Letters' }}</div>
                    <div class="hr-kpi-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalOffers }}</div>
                    <div class="hr-kpi-sub" style="font-size: 11px; color: #2563EB; font-weight: 600;">{{ $activeOffers }} Active | {{ $joinedOffers }} Joined</div>
                </div>
            </div>
            <div class="kpi-filter-indicator" style="width: 26px; height: 26px; border-radius: 50%; background: #F1F5F9; color: #94A3B8; border: 1px solid #CBD5E1; display: flex; align-items: center; justify-content: center; font-size: 11px; transition: all 0.2s; opacity: 0.5;">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </div>

    <!-- 2. Resignations & Exits -->
    <div id="kpi-card-resignation" class="hr-kpi-filter-box" onclick="setHrTypeFilter('resignation')" title="Click to filter by Resignations & Exits" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); cursor: pointer; transition: all 0.22s ease-in-out; position: relative; user-select: none;">
        <div class="hr-kpi-content-wrap" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="hr-kpi-left-group" style="display: flex; align-items: center; gap: 12px;">
                <div class="kpi-icon-wrap" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                    <i class="fa-solid fa-door-open"></i>
                </div>
                <div class="hr-kpi-text-box">
                    <div class="hr-kpi-title" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">{{ $isSuperAdmin ? 'Resignations & Exits' : 'My Resignation Status' }}</div>
                    <div class="hr-kpi-value" style="font-size: 22px; font-weight: 800; color: #EF4444;">{{ $totalResignations }}</div>
                    <div class="hr-kpi-sub" style="font-size: 11px; color: #EF4444; font-weight: 600;">{{ $pendingResignations }} Pending | {{ $relievedCount }} Relieved</div>
                </div>
            </div>
            <div class="kpi-filter-indicator" style="width: 26px; height: 26px; border-radius: 50%; background: #F1F5F9; color: #94A3B8; border: 1px solid #CBD5E1; display: flex; align-items: center; justify-content: center; font-size: 11px; transition: all 0.2s; opacity: 0.5;">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </div>

    <!-- 3. Intern Certificates -->
    <div id="kpi-card-certificate" class="hr-kpi-filter-box" onclick="setHrTypeFilter('certificate')" title="Click to filter by Intern Certificates" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); cursor: pointer; transition: all 0.22s ease-in-out; position: relative; user-select: none;">
        <div class="hr-kpi-content-wrap" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="hr-kpi-left-group" style="display: flex; align-items: center; gap: 12px;">
                <div class="kpi-icon-wrap" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="hr-kpi-text-box">
                    <div class="hr-kpi-title" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">{{ $isSuperAdmin ? 'Intern Certificates' : 'My Intern Certificates' }}</div>
                    <div class="hr-kpi-value" style="font-size: 22px; font-weight: 800; color: #10B981;">{{ $issuedCertificatesCount }}</div>
                    <div class="hr-kpi-sub" style="font-size: 11px; color: #10B981; font-weight: 600;">{{ $totalInterns }} Active Interns</div>
                </div>
            </div>
            <div class="kpi-filter-indicator" style="width: 26px; height: 26px; border-radius: 50%; background: #F1F5F9; color: #94A3B8; border: 1px solid #CBD5E1; display: flex; align-items: center; justify-content: center; font-size: 11px; transition: all 0.2s; opacity: 0.5;">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </div>

    <!-- 4. Total Letters Registry (All Records) -->
    <div id="kpi-card-all" class="hr-kpi-filter-box active" onclick="setHrTypeFilter('all')" title="Click to show All Records" style="background: #F8FAFF; border: 2px solid #2563EB; border-radius: 16px; padding: 18px; box-shadow: 0 8px 24px rgba(37, 99, 235, 0.22), 0 0 0 1px #2563EB; cursor: pointer; transition: all 0.22s ease-in-out; position: relative; user-select: none;">
        <div class="hr-kpi-content-wrap" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="hr-kpi-left-group" style="display: flex; align-items: center; gap: 12px;">
                <div class="kpi-icon-wrap" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                    <i class="fa-solid fa-stamp"></i>
                </div>
                <div class="hr-kpi-text-box">
                    <div class="hr-kpi-title" style="font-size: 11px; font-weight: 800; color: #2563EB; text-transform: uppercase; letter-spacing: 0.04em;">{{ $isSuperAdmin ? 'All Letters & Records' : 'My Total Documents' }}</div>
                    <div class="hr-kpi-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $unifiedRecords->count() }}</div>
                    <div class="hr-kpi-sub" style="font-size: 11px; color: #64748B;">Showing all records</div>
                </div>
            </div>
            <div class="kpi-filter-indicator" style="width: 26px; height: 26px; border-radius: 50%; background: #2563EB; color: #FFFFFF; border: 1px solid #2563EB; display: flex; align-items: center; justify-content: center; font-size: 11px; transition: all 0.2s; opacity: 1;">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================================= -->
<!-- UNIFIED TABLE: SINGLE-ROW FILTER HEADER (Label, Status, Search, Reset) -->
<!-- ======================================================================= -->
<div class="doxa-table-container hr-table-container" style="border-radius: 16px; overflow: hidden; margin-bottom: 30px;">
    
    <!-- Single-Row Unified Filter Bar -->
    <div class="hr-table-filter-bar table-container-header" style="padding: 14px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        
        <!-- Left: Category Label & Count Badge -->
        <div class="hr-filter-title-wrap" style="display: flex; align-items: center; gap: 10px;">
            <div class="hr-filter-icon-orb" style="width: 34px; height: 34px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0;">
                <i class="fa-solid fa-table-list"></i>
            </div>
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px;">
                <span id="currentFilterLabel" class="hr-filter-title-text table-title-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800;">
                    All HR Letters &amp; Lifecycle Records
                </span>
                <span class="badge-pill badge-pill-slate hr-filter-count-badge table-count-badge" style="font-size: 11.5px; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE; font-weight: 700;">
                    <span id="visibleRecordsCount">{{ $unifiedRecords->count() }}</span> Records
                </span>
            </div>
        </div>

        <!-- Right: Status Dropdown, Search Box, and Reset -->
        <div class="hr-filter-controls-wrap" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            
            <!-- Live Search Box -->
            <div class="hr-search-box-wrap" style="position: relative; width: 270px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 12px; color: #94A3B8; font-size: 13px;"></i>
                <input type="text" id="hrTableSearch" onkeyup="filterHrTable()" placeholder="Search name, ref #, role, dept..." class="form-input-styled hr-search-input" style="padding-left: 34px; height: 38px; font-size: 12px; border-radius: 8px; width: 100%;">
            </div>

            <!-- Status Label & Filter + Reset -->
            <div class="hr-filter-subgroup" style="display: flex; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 6px; flex: 1;">
                    <label for="hrStatusFilter" class="hr-status-label" style="font-size: 12px; font-weight: 700; color: #64748B; margin: 0; white-space: nowrap;">
                        <i class="fa-solid fa-filter" style="font-size: 11px;"></i> Status:
                    </label>
                    <select id="hrStatusFilter" onchange="filterHrTable()" class="form-input-styled hr-status-select" style="height: 38px; padding: 6px 12px; font-size: 12px; border-radius: 8px; min-width: 140px; width: 100%;">
                        <option value="ALL">All Statuses</option>
                        <option value="ISSUED">ISSUED (Sent)</option>
                        <option value="ACCEPTED">ACCEPTED (Candidate Accepted)</option>
                        <option value="JOINED">JOINED (Onboarded)</option>
                        <option value="SUBMITTED">SUBMITTED (Resignation)</option>
                        <option value="UNDER_REVIEW">UNDER REVIEW</option>
                        <option value="APPROVED">APPROVED (Exit Approved)</option>
                        <option value="RELIEVED">RELIEVED (Relieving Issued)</option>
                        <option value="CERTIFICATE_ISSUED">CERTIFICATE ISSUED</option>
                        <option value="DECLINED">DECLINED / REJECTED</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <button type="button" onclick="resetHrFilters()" class="btn-table-reset hr-btn-reset" style="height: 38px; padding: 0 14px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;" title="Reset all search and status filters">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>

    </div>

    <!-- The Master Unified Table -->
    <div class="table-responsive-wrapper" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table class="doxa-table hr-letters-table" id="unifiedHrTable" style="width: 100%; min-width: 880px; border-collapse: collapse; table-layout: fixed;">
            <thead>
                <tr class="staff-thead-tr hr-thead-tr" style="border-bottom: 1px solid #E2E8F0; font-size: 11px; text-transform: uppercase;">
                    <th style="padding: 12px 14px; text-align: left; width: 18%; min-width: 180px;">REF / DOCUMENT #</th>
                    <th style="padding: 12px 10px; text-align: left; width: 12%; min-width: 110px;">RECORD TYPE</th>
                    <th style="padding: 12px 12px; text-align: left; width: 20%; min-width: 160px;">CANDIDATE / STAFF</th>
                    <th style="padding: 12px 12px; text-align: left; width: 18%; min-width: 140px;">ROLE / DEPT / TRACK</th>
                    <th style="padding: 12px 10px; text-align: left; width: 10%; min-width: 95px;">KEY DATE</th>
                    <th style="padding: 12px 6px; text-align: center; width: 10%; min-width: 90px;">STATUS</th>
                    <th style="padding: 12px 18px 12px 6px; text-align: right; width: 12%; min-width: 105px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($unifiedRecords as $rec)
                @php
                    // Status style mapping
                    $statusStyles = [
                        'DRAFT'              => ['bg' => '#F1F5F9', 'color' => '#64748B', 'border' => '#CBD5E1'],
                        'ISSUED'             => ['bg' => '#EFF6FF', 'color' => '#2563EB', 'border' => '#BFDBFE'],
                        'ACCEPTED'           => ['bg' => '#F0FDF4', 'color' => '#16A34A', 'border' => '#BBF7D0'],
                        'JOINED'             => ['bg' => '#EEF2FF', 'color' => '#4F46E5', 'border' => '#C7D2FE'],
                        'DECLINED'           => ['bg' => '#FEF2F2', 'color' => '#DC2626', 'border' => '#FECACA'],
                        'SUBMITTED'          => ['bg' => '#FFFBEB', 'color' => '#D97706', 'border' => '#FDE68A'],
                        'UNDER_REVIEW'       => ['bg' => '#EFF6FF', 'color' => '#2563EB', 'border' => '#BFDBFE'],
                        'APPROVED'           => ['bg' => '#F0FDF4', 'color' => '#16A34A', 'border' => '#BBF7D0'],
                        'RELIEVED'           => ['bg' => '#ECFDF5', 'color' => '#059669', 'border' => '#A7F3D0'],
                        'CERTIFICATE_ISSUED' => ['bg' => '#ECFDF5', 'color' => '#059669', 'border' => '#A7F3D0'],
                        'WITHDRAWN'          => ['bg' => '#F1F5F9', 'color' => '#64748B', 'border' => '#CBD5E1'],
                        'REJECTED'           => ['bg' => '#FEF2F2', 'color' => '#DC2626', 'border' => '#FECACA'],
                    ];
                    $st = $statusStyles[$rec->status] ?? ['bg' => '#F1F5F9', 'color' => '#475569', 'border' => '#CBD5E1'];

                    // Search index string for live client-side filtering
                    $searchIndex = strtolower($rec->name . ' ' . $rec->reference_no . ' ' . $rec->email . ' ' . $rec->phone . ' ' . strip_tags($rec->role_or_dept) . ' ' . $rec->status);
                @endphp
                <tr class="hr-record-row" 
                    data-type="{{ $rec->raw_type }}" 
                    data-status="{{ $rec->status }}" 
                    data-search="{{ $searchIndex }}"
                    style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    
                    <!-- 1. Ref # & Date (Never Cut Off) -->
                    <td class="hr-ref-cell" style="padding: 11px 14px;">
                        <div class="hr-ref-code" style="font-weight: 700; color: #4F46E5; font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 11.5px; white-space: nowrap; word-break: keep-all; letter-spacing: 0.1px; overflow: hidden; text-overflow: ellipsis;" title="{{ $rec->reference_no }}">
                            {{ $rec->reference_no }}
                        </div>
                        <div style="font-size: 10.5px; color: #94A3B8; margin-top: 2px; white-space: nowrap;">
                            {{ $rec->created_at ? $rec->created_at->format('d M Y') : 'N/A' }}
                        </div>
                    </td>

                    <!-- 2. Record Type -->
                    <td style="padding: 11px 10px; white-space: nowrap;">
                        @if($rec->raw_type === 'offer')
                            <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; background: {{ $rec->candidate_type === 'intern' ? '#EEF2FF' : '#EFF6FF' }}; color: {{ $rec->candidate_type === 'intern' ? '#4338CA' : '#1D4ED8' }}; border: 1px solid {{ $rec->candidate_type === 'intern' ? '#C7D2FE' : '#BFDBFE' }};">
                                <i class="fa-solid {{ $rec->candidate_type === 'intern' ? 'fa-user-graduate' : 'fa-file-circle-plus' }}"></i>
                                {{ $rec->candidate_type === 'intern' ? 'Offer (Intern)' : 'Offer (Staff)' }}
                            </span>
                        @elseif($rec->raw_type === 'resignation')
                            <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA;">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                Resignation
                            </span>
                        @elseif($rec->raw_type === 'certificate')
                            <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;">
                                <i class="fa-solid fa-award"></i>
                                Certificate
                            </span>
                        @endif
                    </td>

                    <!-- 3. Candidate / Staff / Intern Details -->
                    <td style="padding: 11px 12px; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                            <div class="hr-user-avatar" style="width: 28px; height: 28px; border-radius: 50%; background: #F1F5F9; color: #475569; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px; flex-shrink: 0; border: 1px solid #E2E8F0;">
                                {{ strtoupper(substr($rec->name, 0, 1)) }}
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div class="hr-user-name" style="font-weight: 700; color: #0F172A; font-size: 13px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $rec->name }}">{{ $rec->name }}</div>
                                <div style="font-size: 11px; color: #64748B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $rec->email }}">
                                    @if($rec->email && $rec->email !== 'N/A') {{ $rec->email }} @endif
                                    @if($rec->phone && $rec->phone !== 'N/A') &bull; {{ $rec->phone }} @endif
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- 4. Role / Dept / Track -->
                    <td style="padding: 11px 12px; min-width: 0;">
                        <div class="hr-user-role" style="font-weight: 600; color: #334155; font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ strip_tags($rec->role_or_dept) }}">{!! str_replace('&bull;', '•', $rec->role_or_dept) !!}</div>
                        <div style="font-size: 11px; color: #64748B; margin-top: 1px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $rec->highlight_info }}
                        </div>
                    </td>

                    <!-- 5. Key Date -->
                    <td style="padding: 11px 10px; white-space: nowrap;">
                        <div class="hr-date-val" style="font-weight: 700; color: #0F172A; font-size: 12px;">
                            {{ $rec->key_date ? \Carbon\Carbon::parse($rec->key_date)->format('d M Y') : 'N/A' }}
                        </div>
                        <div class="hr-date-label" style="font-size: 10px; color: #94A3B8;">{{ $rec->key_date_label }}</div>
                    </td>

                    <!-- 6. Status -->
                    <td style="padding: 11px 6px; text-align: center; white-space: nowrap;">
                        <span style="font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; background: {{ $st['bg'] }}; color: {{ $st['color'] }}; border: 1px solid {{ $st['border'] }}; display: inline-flex; align-items: center; gap: 4px;">
                            <span style="width: 5px; height: 5px; border-radius: 50%; background: {{ $st['color'] }};"></span>
                            {{ str_replace('_', ' ', $rec->status) }}
                        </span>
                    </td>

                    <!-- 7. Actions -->
                    <td style="padding: 11px 18px 11px 6px; text-align: right; white-space: nowrap;">
                        <div class="table-actions-cell" style="display: inline-flex; gap: 5px; align-items: center; justify-content: flex-end; flex-shrink: 0;">
                            <!-- Print Letter / Certificate -->
                            @if($rec->raw_type === 'resignation' && $rec->status !== 'RELIEVED' && !$isSuperAdmin)
                                <span class="badge-pill badge-pill-amber" style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 7px;" title="Resignation Pending">
                                    <i class="fa-solid fa-clock" style="font-size: 11px;"></i>
                                </span>
                            @else
                                <a href="{{ $rec->print_url }}" target="_blank" class="btn-table-action" style="width: 28px; height: 28px; border-radius: 7px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.15s ease;" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'" title="Print / PDF Letter">
                                    <i class="fa-solid fa-print" style="font-size: 11px;"></i>
                                </a>
                            @endif

                            @if($isSuperAdmin)
                                <!-- Status / Manage modal for Offers & Resignations -->
                                @if($rec->raw_type === 'offer')
                                    <button type="button" onclick="openOfferStatusModal({{ $rec->id }}, '{{ $rec->status }}')" class="btn-table-action" style="width: 28px; height: 28px; border-radius: 7px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#EEF2FF'; this.style.color='#4F46E5'; this.style.borderColor='#C7D2FE';" onmouseout="this.style.background='#F8FAFC'; this.style.color='#334155'; this.style.borderColor='#CBD5E1';" title="Update Offer Status">
                                        <i class="fa-solid fa-pen-to-square" style="font-size: 11px;"></i>
                                    </button>
                                @elseif($rec->raw_type === 'resignation')
                                    <button type="button" onclick="openResignationStatusModal({{ $rec->id }}, '{{ $rec->status }}')" class="btn-table-action" style="width: 28px; height: 28px; border-radius: 7px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#EEF2FF'; this.style.color='#4F46E5'; this.style.borderColor='#C7D2FE';" onmouseout="this.style.background='#F8FAFC'; this.style.color='#334155'; this.style.borderColor='#CBD5E1';" title="Review Resignation">
                                        <i class="fa-solid fa-clipboard-check" style="font-size: 11px;"></i>
                                    </button>
                                @endif

                                <!-- Delete Form -->
                                <form method="POST" action="{{ $rec->delete_url }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this record ({{ $rec->reference_no }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table-action" style="width: 28px; height: 28px; border-radius: 7px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'" title="Delete Record">
                                        <i class="fa-solid fa-trash-can" style="font-size: 11px;"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>

                </tr>
                @empty
                <tr id="emptyTableRow">
                    <td colspan="7" style="text-align: center; padding: 48px 20px; color: #94A3B8;">
                        <i class="fa-solid fa-folder-open" style="font-size: 36px; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                        No HR records found. Use the buttons on the top right to create offer letters, file resignations, or issue certificates.
                    </td>
                </tr>
                @endforelse

                <!-- Dynamic Empty State when filters yield 0 rows -->
                <tr id="filterNoMatchRow" style="display: none;">
                    <td colspan="7" style="text-align: center; padding: 40px 20px; color: #94A3B8;">
                        <i class="fa-solid fa-filter-circle-xmark" style="font-size: 32px; margin-bottom: 8px; display: block; opacity: 0.4; color: #EF4444;"></i>
                        No HR letters or lifecycle records matched your filter criteria.<br>
                        <button type="button" onclick="resetHrFilters()" style="margin-top: 10px; padding: 6px 14px; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE; border-radius: 6px; font-weight: 700; cursor: pointer;">
                            Clear Filters &amp; Show All
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

@if($isSuperAdmin)
<!-- ======================================================================= -->
<!-- MODAL 1: CREATE OFFER LETTER -->
<!-- ======================================================================= -->
<div class="edit-profile-modal-overlay" id="createOfferModal" style="display: none;" onclick="closeModalOnBackdrop(event, 'createOfferModal')">
    <div class="edit-profile-modal-card" style="max-width: 620px;" onclick="event.stopPropagation()">
        <div class="modal-card-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="modal-header-icon" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);">
                    <i class="fa-solid fa-file-circle-plus"></i>
                </div>
                <div>
                    <h3 class="modal-card-title">Issue Official Offer Letter</h3>
                    <p class="modal-card-subtitle">Generate onboarding employment offer for new candidate or intern</p>
                </div>
            </div>
            <button type="button" class="modal-close-button" onclick="closeModal('createOfferModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form method="POST" action="{{ route('admin.hr-letters.offers.store') }}">
            @csrf
            <div class="modal-card-body">
                <div class="form-grid-2">
                    <div>
                        <label class="form-label-bold">Candidate Name <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="candidate_name" class="form-input-styled" required placeholder="Full candidate name">
                    </div>
                    <div>
                        <label class="form-label-bold">Candidate Email <span style="color: #EF4444;">*</span></label>
                        <input type="email" name="candidate_email" class="form-input-styled" required placeholder="candidate@email.com">
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Phone Number <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="candidate_phone" class="form-input-styled" required placeholder="+91 9876543210">
                    </div>
                    <div>
                        <label class="form-label-bold">Candidate Type <span style="color: #EF4444;">*</span></label>
                        <select name="candidate_type" class="form-input-styled" required>
                            <option value="staff">Staff Member</option>
                            <option value="intern">Intern</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Designation / Role <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="designation" class="form-input-styled" required placeholder="e.g. Junior Web Developer">
                    </div>
                    <div>
                        <label class="form-label-bold">Department <span style="color: #EF4444;">*</span></label>
                        <select name="department" class="form-input-styled" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Date of Joining <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="joining_date" class="form-input-styled" required value="{{ date('Y-m-d', strtotime('+3 days')) }}">
                    </div>
                    <div>
                        <label class="form-label-bold">Work Location</label>
                        <input type="text" name="work_location" class="form-input-styled" value="Coimbatore Main HQ / Hybrid">
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Salary / Stipend (₹) <span style="color: #EF4444;">*</span></label>
                        <input type="number" step="0.01" name="salary_or_stipend" class="form-input-styled" required placeholder="e.g. 25000">
                    </div>
                    <div>
                        <label class="form-label-bold">Salary Period <span style="color: #EF4444;">*</span></label>
                        <select name="salary_period" class="form-input-styled" required>
                            <option value="per_month">Per Month (Monthly Salary)</option>
                            <option value="per_annum">Per Annum (Annual CTC)</option>
                            <option value="fixed_stipend">Fixed Stipend (Internship)</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <label class="form-label-bold">Terms &amp; Special Conditions</label>
                    <textarea name="terms_conditions" class="form-input-styled" rows="2" style="height: auto; padding: 10px;" placeholder="Optional custom clauses, notice period during probation, etc."></textarea>
                </div>
            </div>

            <div class="modal-card-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('createOfferModal')">Cancel</button>
                <button type="submit" class="btn-modal-save" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);">
                    <i class="fa-solid fa-check"></i> Generate Offer Letter
                </button>
            </div>
        </form>
    </div>
</div>
@endif
<!-- ======================================================================= -->
<div class="edit-profile-modal-overlay" id="fileResignationModal" style="display: none;" onclick="closeModalOnBackdrop(event, 'fileResignationModal')">
    <div class="edit-profile-modal-card" style="max-width: 580px;" onclick="event.stopPropagation()">
        <div class="modal-card-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="modal-header-icon" style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </div>
                <div>
                    <h3 class="modal-card-title">File Employee Resignation</h3>
                    <p class="modal-card-subtitle">Log staff or intern resignation for notice tracking &amp; relieving</p>
                </div>
            </div>
            <button type="button" class="modal-close-button" onclick="closeModal('fileResignationModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form method="POST" action="{{ route('admin.hr-letters.resignations.store') }}">
            @csrf
            <div class="modal-card-body">
                @if($isSuperAdmin)
                <div>
                    <label class="form-label-bold">Select Staff / Intern <span style="color: #EF4444;">*</span></label>
                    <select name="user_id" class="form-input-styled" required>
                        <option value="">-- Choose employee --</option>
                        @foreach($staffUsers as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }}) - {{ $u->email }}</option>
                        @endforeach
                    </select>
                </div>
                @else
                <div>
                    <label class="form-label-bold">Applying Employee</label>
                    <input type="text" class="form-input-styled" value="{{ auth()->user()->name }} ({{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}) - {{ auth()->user()->email }}" readonly style="background: #F8FAFC; color: #475569; cursor: not-allowed; font-weight: 700;">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                </div>
                @endif

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Resignation Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="resignation_date" class="form-input-styled" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div>
                        <label class="form-label-bold">Requested Last Working Day <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="requested_last_working_date" class="form-input-styled" required value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Notice Period (Days)</label>
                        <input type="number" name="notice_period_days" class="form-input-styled" value="30">
                    </div>
                    <div>
                        <label class="form-label-bold">Reason Category <span style="color: #EF4444;">*</span></label>
                        <select name="reason_category" class="form-input-styled" required>
                            <option value="BETTER_OFFER">Better Career Opportunity</option>
                            <option value="HIGHER_STUDIES">Higher Studies / Academic</option>
                            <option value="PERSONAL_REASONS">Personal / Family Reasons</option>
                            <option value="RELOCATION">Relocation / Distance</option>
                            <option value="COURSE_COMPLETION">Internship Period Finished</option>
                            <option value="OTHER">Other Reason</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <label class="form-label-bold">Reason Details / Exit Statement</label>
                    <textarea name="reason_details" class="form-input-styled" rows="2" style="height: auto; padding: 10px;" placeholder="Details given by employee..."></textarea>
                </div>

                <div style="margin-top: 12px;">
                    <label class="form-label-bold">Handover &amp; Knowledge Transfer Notes</label>
                    <textarea name="handover_notes" class="form-input-styled" rows="2" style="height: auto; padding: 10px;" placeholder="Pending tasks, assets to collect, KT assignee..."></textarea>
                </div>
            </div>

            <div class="modal-card-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('fileResignationModal')">Cancel</button>
                <button type="submit" class="btn-modal-save" style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);">
                    <i class="fa-solid fa-check"></i> Register Resignation
                </button>
            </div>
        </form>
    </div>
</div>

@if($isSuperAdmin)
<!-- ======================================================================= -->
<!-- MODAL 3: ISSUE INTERN COURSE COMPLETION CERTIFICATE -->
<!-- ======================================================================= -->
<div class="edit-profile-modal-overlay" id="issueCertModal" style="display: none;" onclick="closeModalOnBackdrop(event, 'issueCertModal')">
    <div class="edit-profile-modal-card" style="max-width: 600px;" onclick="event.stopPropagation()">
        <div class="modal-card-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="modal-header-icon" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div>
                    <h3 class="modal-card-title">Issue Course Completion Certificate</h3>
                    <p class="modal-card-subtitle">Generate official internship completion certificate &amp; exit letter</p>
                </div>
            </div>
            <button type="button" class="modal-close-button" onclick="closeModal('issueCertModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form method="POST" action="{{ route('admin.hr-letters.intern-certificates.store') }}">
            @csrf
            <div class="modal-card-body">
                <div>
                    <label class="form-label-bold">Select Active Intern (or enter custom name below)</label>
                    <select name="intern_user_id" id="internUserSelect" class="form-input-styled" onchange="populateInternDetails(this)">
                        <option value="">-- Custom Candidate / Enter Manually --</option>
                        @foreach($internUsers as $iu)
                            <option value="{{ $iu->id }}" data-name="{{ $iu->name }}" data-email="{{ $iu->email }}" data-phone="{{ $iu->phone }}">
                                {{ $iu->name }} ({{ $iu->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Intern Full Name <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="intern_name" id="certInternName" class="form-input-styled" required placeholder="e.g. K. Vignesh">
                    </div>
                    <div>
                        <label class="form-label-bold">Email Address</label>
                        <input type="email" name="intern_email" id="certInternEmail" class="form-input-styled" placeholder="intern@email.com">
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Course / Internship Track <span style="color: #EF4444;">*</span></label>
                        <input type="text" name="course_or_track" class="form-input-styled" required placeholder="e.g. Full Stack Web Development (Laravel & Vue)">
                    </div>
                    <div>
                        <label class="form-label-bold">Performance Grade <span style="color: #EF4444;">*</span></label>
                        <select name="performance_grade" class="form-input-styled" required>
                            <option value="A+ (Outstanding)">A+ (Outstanding)</option>
                            <option value="A (Excellent)" selected>A (Excellent)</option>
                            <option value="B+ (Very Good)">B+ (Very Good)</option>
                            <option value="B (Good)">B (Good)</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Start Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="start_date" class="form-input-styled" required value="{{ date('Y-m-d', strtotime('-3 months')) }}">
                    </div>
                    <div>
                        <label class="form-label-bold">Completion Date <span style="color: #EF4444;">*</span></label>
                        <input type="date" name="end_date" class="form-input-styled" required value="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 12px;">
                    <div>
                        <label class="form-label-bold">Duration (Weeks)</label>
                        <input type="number" name="duration_weeks" class="form-input-styled" value="12">
                    </div>
                    <div>
                        <label class="form-label-bold">Capstone Project Title</label>
                        <input type="text" name="project_title" class="form-input-styled" placeholder="e.g. Multi-Tenant E-Commerce Platform">
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <label class="form-label-bold">Special Remarks / Commendation</label>
                    <textarea name="remarks" class="form-input-styled" rows="2" style="height: auto; padding: 10px;" placeholder="Optional recommendation text appearing on official certificate..."></textarea>
                </div>
            </div>

            <div class="modal-card-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('issueCertModal')">Cancel</button>
                <button type="submit" class="btn-modal-save" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
                    <i class="fa-solid fa-award"></i> Generate &amp; Issue Certificate
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================================= -->
<!-- STATUS MODALS (Offer & Resignation) -->
<!-- ======================================================================= -->
<!-- Offer Status Modal -->
<div class="edit-profile-modal-overlay" id="offerStatusModal" style="display: none;" onclick="closeModalOnBackdrop(event, 'offerStatusModal')">
    <div class="edit-profile-modal-card" style="max-width: 440px;" onclick="event.stopPropagation()">
        <div class="modal-card-header">
            <h3 class="modal-card-title">Update Offer Status</h3>
            <button type="button" class="modal-close-button" onclick="closeModal('offerStatusModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="offerStatusForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="modal-card-body">
                <label class="form-label-bold">New Offer Status</label>
                <select name="status" id="offerStatusSelect" class="form-input-styled" required>
                    <option value="DRAFT">DRAFT</option>
                    <option value="ISSUED">ISSUED (Sent to Candidate)</option>
                    <option value="ACCEPTED">ACCEPTED (Candidate Accepted)</option>
                    <option value="JOINED">JOINED (Successfully Onboarded)</option>
                    <option value="DECLINED">DECLINED (Candidate Rejected)</option>
                </select>
            </div>
            <div class="modal-card-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('offerStatusModal')">Cancel</button>
                <button type="submit" class="btn-modal-save">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Resignation Status Modal -->
<div class="edit-profile-modal-overlay" id="resignationStatusModal" style="display: none;" onclick="closeModalOnBackdrop(event, 'resignationStatusModal')">
    <div class="edit-profile-modal-card" style="max-width: 480px;" onclick="event.stopPropagation()">
        <div class="modal-card-header">
            <h3 class="modal-card-title">Review Resignation Status</h3>
            <button type="button" class="modal-close-button" onclick="closeModal('resignationStatusModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="resignationStatusForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="modal-card-body">
                <div>
                    <label class="form-label-bold">Decision / Status</label>
                    <select name="status" id="resignationStatusSelect" class="form-input-styled" required>
                        <option value="SUBMITTED">SUBMITTED</option>
                        <option value="UNDER_REVIEW">UNDER REVIEW</option>
                        <option value="APPROVED">APPROVED (Notice Period Active)</option>
                        <option value="RELIEVED">RELIEVED (Relieving Letter Unlocked)</option>
                        <option value="WITHDRAWN">WITHDRAWN (Resignation Cancelled)</option>
                        <option value="REJECTED">REJECTED</option>
                    </select>
                </div>
                <div style="margin-top: 12px;">
                    <label class="form-label-bold">Approved Last Working Date</label>
                    <input type="date" name="approved_last_working_date" class="form-input-styled">
                </div>
                <div style="margin-top: 12px;">
                    <label class="form-label-bold">Admin Remarks</label>
                    <textarea name="admin_remarks" class="form-input-styled" rows="2" style="height: auto; padding: 10px;" placeholder="Exit clearance notes, handover approval..."></textarea>
                </div>
                <div style="margin-top: 12px; display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="deactivate_user" value="1" id="deactivateUserCheck">
                    <label for="deactivateUserCheck" style="font-size: 12px; color: #475569; cursor: pointer;">
                        If marking as Relieved, also deactivate employee login account
                    </label>
                </div>
            </div>
            <div class="modal-card-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('resignationStatusModal')">Cancel</button>
                <button type="submit" class="btn-modal-save">Save Decision</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// Active Type Filter State
var currentTypeFilter = 'all';

var filterLabels = {
    'all': 'All HR Letters &amp; Lifecycle Records',
    'offer': 'Offer Letters Register (Staff &amp; Intern Joinees)',
    'resignation': 'Staff &amp; Intern Resignations &amp; Exit Register',
    'certificate': 'Intern Course Completion Certificates Register'
};

function setHrTypeFilter(type) {
    currentTypeFilter = type;
    
    // Update active KPI filter box UI
    document.querySelectorAll('.hr-kpi-filter-box').forEach(function(box) {
        box.classList.remove('active');
        box.style.border = '1.5px solid #E2E8F0';
        box.style.background = '#FFFFFF';
        box.style.boxShadow = '0 1px 3px rgba(15, 23, 42, 0.04)';
        var ind = box.querySelector('.kpi-filter-indicator');
        if (ind) {
            ind.style.background = '#F1F5F9';
            ind.style.color = '#94A3B8';
            ind.style.border = '1px solid #CBD5E1';
            ind.style.opacity = '0.5';
        }
        var title = box.querySelector('.hr-kpi-title');
        if (title) {
            title.style.color = '#64748B';
            title.style.fontWeight = '700';
        }
    });

    var activeBox = document.getElementById('kpi-card-' + type);
    if (activeBox) {
        activeBox.classList.add('active');
        activeBox.style.border = '2px solid #2563EB';
        activeBox.style.background = '#F8FAFF';
        activeBox.style.boxShadow = '0 8px 24px rgba(37, 99, 235, 0.22), 0 0 0 1px #2563EB';
        var activeInd = activeBox.querySelector('.kpi-filter-indicator');
        if (activeInd) {
            activeInd.style.background = '#2563EB';
            activeInd.style.color = '#FFFFFF';
            activeInd.style.border = '1px solid #2563EB';
            activeInd.style.opacity = '1';
        }
        var activeTitle = activeBox.querySelector('.hr-kpi-title');
        if (activeTitle) {
            activeTitle.style.color = '#2563EB';
            activeTitle.style.fontWeight = '800';
        }
    }

    // Update Category Label on the single row
    var labelEl = document.getElementById('currentFilterLabel');
    if (labelEl && filterLabels[type]) {
        labelEl.innerHTML = filterLabels[type];
    }

    // Run table filtering
    filterHrTable();
}

function filterHrTable() {
    var searchVal = (document.getElementById('hrTableSearch').value || '').toLowerCase().trim();
    var statusVal = (document.getElementById('hrStatusFilter').value || 'ALL').toUpperCase();

    var rows = document.querySelectorAll('#unifiedHrTable tbody tr.hr-record-row');
    var visibleCount = 0;

    rows.forEach(function(row) {
        var rowType = row.getAttribute('data-type');
        var rowStatus = row.getAttribute('data-status');
        var rowSearch = row.getAttribute('data-search') || '';

        var matchesType = (currentTypeFilter === 'all' || rowType === currentTypeFilter);
        var matchesStatus = (statusVal === 'ALL' || rowStatus === statusVal);
        var matchesSearch = (searchVal === '' || rowSearch.indexOf(searchVal) !== -1);

        if (matchesType && matchesStatus && matchesSearch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // Update visible records counter badge
    var counterEl = document.getElementById('visibleRecordsCount');
    if (counterEl) {
        counterEl.textContent = visibleCount;
    }

    // Toggle No Matches notice
    var noMatchRow = document.getElementById('filterNoMatchRow');
    if (noMatchRow) {
        if (visibleCount === 0 && rows.length > 0) {
            noMatchRow.style.display = '';
        } else {
            noMatchRow.style.display = 'none';
        }
    }
}

function resetHrFilters() {
    document.getElementById('hrTableSearch').value = '';
    document.getElementById('hrStatusFilter').value = 'ALL';
    setHrTypeFilter('all');
}

// Modal control functions
function openModal(id) {
    var el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}

function closeModal(id) {
    var el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

function closeModalOnBackdrop(e, id) {
    if (e.target.id === id) {
        closeModal(id);
    }
}

function openOfferStatusModal(id, currentStatus) {
    var form = document.getElementById('offerStatusForm');
    form.action = '{{ url('admin/hr-letters/offers') }}/' + id + '/status';
    document.getElementById('offerStatusSelect').value = currentStatus;
    openModal('offerStatusModal');
}

function openResignationStatusModal(id, currentStatus) {
    var form = document.getElementById('resignationStatusForm');
    form.action = '{{ url('admin/hr-letters/resignations') }}/' + id + '/status';
    document.getElementById('resignationStatusSelect').value = currentStatus;
    openModal('resignationStatusModal');
}

function populateInternDetails(select) {
    var opt = select.options[select.selectedIndex];
    if (opt && opt.value) {
        document.getElementById('certInternName').value = opt.getAttribute('data-name') || '';
        document.getElementById('certInternEmail').value = opt.getAttribute('data-email') || '';
    }
}

// Initialize on page load (check query params)
document.addEventListener('DOMContentLoaded', function() {
    var urlParams = new URLSearchParams(window.location.search);
    var requestedTab = urlParams.get('tab');

    if (requestedTab === 'offers') {
        setHrTypeFilter('offer');
    } else if (requestedTab === 'resignations') {
        setHrTypeFilter('resignation');
    } else if (requestedTab === 'certificates') {
        setHrTypeFilter('certificate');
    } else {
        setHrTypeFilter('all');
    }
});
</script>
@endpush

@push('styles')
<style>
/* Prevent Reference Number from ever cutting or wrapping across multiple lines */
#unifiedHrTable th:first-child,
#unifiedHrTable td:first-child,
.hr-ref-cell {
    white-space: nowrap !important;
    min-width: 180px !important;
    width: 18% !important;
}

.hr-ref-code {
    font-family: 'JetBrains Mono', 'Courier New', monospace !important;
    font-weight: 700 !important;
    font-size: 11.5px !important;
    color: #4F46E5 !important;
    white-space: nowrap !important;
    word-break: keep-all !important;
    overflow-wrap: normal !important;
    display: inline-block !important;
    letter-spacing: 0.1px !important;
}

/* Ensure Actions column never clips or cuts off buttons on smaller screens/laptops */
#unifiedHrTable th:last-child,
#unifiedHrTable td:last-child {
    min-width: 105px !important;
    width: 12% !important;
    padding-right: 18px !important;
    text-align: right !important;
}

.table-actions-cell {
    display: inline-flex !important;
    gap: 5px !important;
    align-items: center !important;
    justify-content: flex-end !important;
    flex-shrink: 0 !important;
}

/* Table container & scroll wrapper responsiveness */
.hr-table-container {
    overflow: hidden !important;
    border-radius: 16px !important;
    box-sizing: border-box !important;
    width: 100% !important;
}

.hr-table-container .table-responsive-wrapper {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    box-sizing: border-box !important;
}

/* Visible, clean subtle scrollbar when viewing on very small screens / mobile */
.hr-table-container .table-responsive-wrapper::-webkit-scrollbar {
    display: block !important;
    height: 5px !important;
}
.hr-table-container .table-responsive-wrapper::-webkit-scrollbar-track {
    background: #F8FAFC !important;
}
.hr-table-container .table-responsive-wrapper::-webkit-scrollbar-thumb {
    background: #CBD5E1 !important;
    border-radius: 4px !important;
}
.hr-table-container .table-responsive-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94A3B8 !important;
}

/* Clickable KPI Filter Boxes */
.hr-kpi-filter-box {
    background: #FFFFFF !important;
    border: 1.5px solid #E2E8F0 !important;
    border-radius: 16px !important;
    padding: 18px !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
    cursor: pointer !important;
    transition: all 0.22s ease-in-out !important;
    position: relative !important;
    user-select: none !important;
    outline: none !important;
}

.hr-kpi-filter-box:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08) !important;
    border-color: #94A3B8 !important;
}

.hr-kpi-filter-box .kpi-filter-indicator {
    width: 26px !important;
    height: 26px !important;
    border-radius: 50% !important;
    background: #F1F5F9 !important;
    color: #94A3B8 !important;
    border: 1px solid #CBD5E1 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 11px !important;
    transition: all 0.2s !important;
    opacity: 0.5 !important;
}

/* Active State for Filter Boxes — Unified Vibrant Royal Blue Highlight */
.hr-kpi-filter-box.active,
#kpi-card-offer.active,
#kpi-card-resignation.active,
#kpi-card-certificate.active,
#kpi-card-all.active {
    border: 2px solid #2563EB !important;
    background: #F8FAFF !important;
    box-shadow: 0 8px 24px rgba(37, 99, 235, 0.22), 0 0 0 1px #2563EB !important;
    transform: translateY(-2px) !important;
}

.hr-kpi-filter-box.active .kpi-filter-indicator,
#kpi-card-offer.active .kpi-filter-indicator,
#kpi-card-resignation.active .kpi-filter-indicator,
#kpi-card-certificate.active .kpi-filter-indicator,
#kpi-card-all.active .kpi-filter-indicator {
    background: #2563EB !important;
    color: #FFFFFF !important;
    opacity: 1 !important;
    border: 1px solid #2563EB !important;
}

.hr-kpi-filter-box.active .hr-kpi-title {
    color: #2563EB !important;
    font-weight: 800 !important;
}

.hr-kpi-filter-box.active .hr-kpi-value {
    color: #0F172A !important;
}

/* Dark mode compatibility */
html[data-theme="dark"] .hr-kpi-filter-box {
    background: rgba(18, 22, 31, 0.98) !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] .hr-kpi-filter-box .hr-kpi-title {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .hr-kpi-filter-box .hr-kpi-value {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .hr-kpi-filter-box .kpi-filter-indicator {
    background: #1E293B !important;
    color: #64748B !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .hr-kpi-filter-box.active,
html[data-theme="dark"] #kpi-card-offer.active,
html[data-theme="dark"] #kpi-card-resignation.active,
html[data-theme="dark"] #kpi-card-certificate.active,
html[data-theme="dark"] #kpi-card-all.active {
    background: rgba(37, 99, 235, 0.18) !important;
    border-color: #3B82F6 !important;
    box-shadow: 0 6px 22px rgba(37, 99, 235, 0.35) !important;
}
html[data-theme="dark"] .hr-kpi-filter-box.active .kpi-filter-indicator,
html[data-theme="dark"] #kpi-card-offer.active .kpi-filter-indicator,
html[data-theme="dark"] #kpi-card-resignation.active .kpi-filter-indicator,
html[data-theme="dark"] #kpi-card-certificate.active .kpi-filter-indicator,
html[data-theme="dark"] #kpi-card-all.active .kpi-filter-indicator {
    background: #3B82F6 !important;
    color: #FFFFFF !important;
    border-color: #3B82F6 !important;
    opacity: 1 !important;
}
html[data-theme="dark"] .hr-kpi-filter-box.active .hr-kpi-title {
    color: #93C5FD !important;
}
html[data-theme="dark"] .hr-kpi-filter-box.active .hr-kpi-value {
    color: #FFFFFF !important;
}

/* Filter Bar & Table Container in Dark Theme */
html[data-theme="dark"] .hr-table-container,
html[data-theme="dark"] .doxa-table-container {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
}

html[data-theme="dark"] .hr-table-filter-bar {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}

html[data-theme="dark"] #currentFilterLabel,
html[data-theme="dark"] .hr-filter-title-text {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .hr-filter-icon-orb {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
}

html[data-theme="dark"] .hr-filter-count-badge {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
}

html[data-theme="dark"] #hrTableSearch,
html[data-theme="dark"] .hr-search-input {
    background: #181D29 !important;
    border: 1px solid #2D3448 !important;
    color: #F1F5F9 !important;
}

html[data-theme="dark"] #hrTableSearch::placeholder,
html[data-theme="dark"] .hr-search-input::placeholder {
    color: #64748B !important;
}

html[data-theme="dark"] .hr-status-label,
html[data-theme="dark"] label[for="hrStatusFilter"] {
    color: #94A3B8 !important;
}

html[data-theme="dark"] #hrStatusFilter,
html[data-theme="dark"] .hr-status-select {
    background: #181D29 !important;
    border: 1px solid #2D3448 !important;
    color: #F1F5F9 !important;
}

html[data-theme="dark"] #hrStatusFilter option,
html[data-theme="dark"] .hr-status-select option {
    background: #181D29 !important;
    color: #F8FAFC !important;
}

html[data-theme="dark"] .hr-btn-reset {
    background: #1E293B !important;
    border: 1px solid #334155 !important;
    color: #CBD5E1 !important;
}

html[data-theme="dark"] .hr-btn-reset:hover {
    background: rgba(99, 102, 241, 0.25) !important;
    border-color: #6366F1 !important;
    color: #A5B4FC !important;
}

html[data-theme="dark"] .doxa-table thead tr {
    background: rgba(24, 29, 41, 0.98) !important;
    border-color: #232938 !important;
    color: #94A3B8 !important;
}

html[data-theme="dark"] .doxa-table th {
    background: rgba(24, 29, 41, 0.98) !important;
    color: #94A3B8 !important;
    border-bottom: 1px solid #232938 !important;
}

html[data-theme="dark"] .doxa-table tbody tr {
    border-color: #1E293B !important;
    background: transparent !important;
}

html[data-theme="dark"] .doxa-table tbody tr:hover td {
    background: rgba(99, 102, 241, 0.08) !important;
}

html[data-theme="dark"] .doxa-table tbody td {
    color: #CBD5E1 !important;
    border-color: #1E293B !important;
}

html[data-theme="dark"] .hr-user-avatar {
    background: #1E293B !important;
    color: #A5B4FC !important;
    border: 1px solid #334155 !important;
}

html[data-theme="dark"] .hr-user-name {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .hr-user-role {
    color: #CBD5E1 !important;
}

html[data-theme="dark"] .hr-date-val {
    color: #F8FAFC !important;
}

html[data-theme="dark"] .hr-date-label {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .hr-ref-code {
    color: #818CF8 !important;
}

/* Responsive Mobile Optimization (Zero Text Cut-off & Clean Button Layout) */
@media (max-width: 768px) {
    /* 1. Header Layout */
    .hr-page-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
        margin-bottom: 16px !important;
    }
    .hr-header-title-box {
        min-width: 0 !important;
        width: 100% !important;
        gap: 10px !important;
    }
    .hr-title-icon-orb {
        width: 40px !important;
        height: 40px !important;
        font-size: 18px !important;
        border-radius: 12px !important;
    }
    .hr-header-title-box .crm-title {
        font-size: 18px !important;
    }
    .hr-header-title-box .crm-subtitle {
        font-size: 11.5px !important;
        line-height: 1.35 !important;
    }

    /* 2. Action Buttons: 2-Row Balanced Layout */
    .hr-header-actions {
        width: 100% !important;
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
        margin-left: 0 !important;
        justify-content: stretch !important;
    }
    .hr-header-actions .hr-btn-primary {
        width: 100% !important;
        flex: 1 1 100% !important;
        justify-content: center !important;
        text-align: center !important;
        margin: 0 !important;
        padding: 10px 16px !important;
        font-size: 13px !important;
        border-radius: 10px !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25) !important;
    }
    .hr-header-actions .hr-btn-secondary {
        flex: 1 1 calc(50% - 4px) !important;
        width: calc(50% - 4px) !important;
        min-width: 0 !important;
        justify-content: center !important;
        text-align: center !important;
        margin: 0 !important;
        padding: 9px 8px !important;
        font-size: 11.5px !important;
        border-radius: 10px !important;
        white-space: nowrap !important;
        box-sizing: border-box !important;
    }

    /* 3. KPI Filter Cards: 2x2 Grid with Zero Text Squishing or Awkward Line Returns */
    .hr-kpi-grid {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
        margin-bottom: 16px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .hr-kpi-filter-box {
        padding: 12px 10px !important;
        border-radius: 12px !important;
        position: relative !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .hr-kpi-content-wrap {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        width: 100% !important;
        position: static !important;
    }
    .hr-kpi-left-group {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 6px !important;
        width: 100% !important;
    }
    .hr-kpi-filter-box .kpi-icon-wrap {
        width: 32px !important;
        height: 32px !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        flex-shrink: 0 !important;
    }
    .hr-kpi-text-box {
        width: 100% !important;
        min-width: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
    }
    .hr-kpi-title {
        font-size: 10px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.02em !important;
        color: #64748B !important;
        line-height: 1.25 !important;
        white-space: normal !important;
        word-break: normal !important;
        margin-bottom: 2px !important;
    }
    .hr-kpi-value {
        font-size: 19px !important;
        font-weight: 800 !important;
        line-height: 1.15 !important;
        margin: 1px 0 !important;
    }
    .hr-kpi-sub {
        font-size: 9.5px !important;
        font-weight: 600 !important;
        line-height: 1.25 !important;
        white-space: normal !important;
        word-break: break-word !important;
    }
    /* Indicator in top-right corner so it never overlaps or squishes text */
    .hr-kpi-filter-box .kpi-filter-indicator {
        position: absolute !important;
        top: 10px !important;
        right: 10px !important;
        width: 22px !important;
        height: 22px !important;
        font-size: 10px !important;
    }

    /* 4. Table Filter Controls */
    .hr-table-filter-bar {
        padding: 12px 14px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .hr-filter-title-wrap {
        width: 100% !important;
        justify-content: space-between !important;
    }
    .hr-filter-title-wrap #currentFilterLabel {
        font-size: 13.5px !important;
    }
    .hr-filter-controls-wrap {
        width: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        margin: 0 !important;
    }
    .hr-search-box-wrap {
        width: 100% !important;
    }
    .hr-filter-subgroup {
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
    }
    .hr-filter-subgroup select {
        flex: 1 !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .hr-btn-reset {
        flex: 0 0 auto !important;
        margin: 0 !important;
    }
}
</style>
@endpush
