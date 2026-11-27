@extends('layouts.admin')

@section('title', 'Follow-up Center & Lead Touchpoints')

@section('content')
<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-clock" style="color: #6366F1; margin-right: 8px;"></i> Follow-up Center &amp; Lead Status
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Monitor marketing and telecalling prospect follow-ups, overdue schedules, and lead disposition trails.
        </p>
    </div>
</div>

<!-- 4 Top KPI Metrics (Clickable Buttons) -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <a href="{{ route('admin.followups.index') }}?status=PENDING" class="crm-kpi-card {{ $status === 'PENDING' ? 'active-kpi-total' : '' }}" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-radius: 16px; border: 1.5px solid rgba(226, 232, 240, 0.8); padding: 18px; text-decoration: none; color: inherit; cursor: pointer; transition: all 0.2s ease;" title="Show All Pending Follow-ups">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Pending Follow-ups</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalPending }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #6366F1; font-weight: 600;">In Pipeline</div>
        </div>
    </a>

    <a href="{{ route('admin.followups.index') }}?status=TODAY" class="crm-kpi-card {{ $status === 'TODAY' ? 'active-kpi-new' : '' }}" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-radius: 16px; border: 1.5px solid rgba(226, 232, 240, 0.8); padding: 18px; text-decoration: none; color: inherit; cursor: pointer; transition: all 0.2s ease;" title="Filter Today's Follow-ups">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Today's Follow-ups</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0EA5E9;">{{ $totalToday }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #0EA5E9; font-weight: 600;">Scheduled for today</div>
        </div>
    </a>

    <a href="{{ route('admin.followups.index') }}?status=OVERDUE" class="crm-kpi-card {{ $status === 'OVERDUE' ? 'active-kpi-hot' : '' }}" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-radius: 16px; border: 1.5px solid rgba(226, 232, 240, 0.8); padding: 18px; text-decoration: none; color: inherit; cursor: pointer; transition: all 0.2s ease;" title="Filter Overdue Follow-ups">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Overdue Follow-ups</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #EF4444;">{{ $totalOverdue }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #EF4444; font-weight: 600;">Immediate attention</div>
        </div>
    </a>

    <a href="{{ route('admin.followups.index') }}?status=COMPLETED" class="crm-kpi-card {{ $status === 'COMPLETED' ? 'active-kpi-won' : '' }}" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-radius: 16px; border: 1.5px solid rgba(226, 232, 240, 0.8); padding: 18px; text-decoration: none; color: inherit; cursor: pointer; transition: all 0.2s ease;" title="Filter Completed Follow-ups">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Completed</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalCompleted }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #10B981; font-weight: 600;">Touchpoint closed</div>
        </div>
    </a>
</div>

<style>
@media (max-width: 768px) {
    .followups-desktop-view {
        display: none !important;
    }
    .followups-mobile-cards {
        display: flex !important;
    }
}
@media (min-width: 769px) {
    .followups-desktop-view {
        display: block !important;
    }
    .followups-mobile-cards {
        display: none !important;
    }
}
</style>

<!-- Tabs for Status Filtering -->
<div class="status-filter-pills" style="display: flex; gap: 8px; margin-bottom: 18px; overflow-x: auto; flex-wrap: nowrap; -webkit-overflow-scrolling: touch; scrollbar-width: none;">
    <a href="{{ route('admin.followups.index') }}?status=PENDING" class="btn-glass-pill {{ $status === 'PENDING' ? 'active' : '' }}" style="padding: 8px 16px; white-space: nowrap; flex-shrink: 0;">
        Pending ({{ $totalPending }})
    </a>
    <a href="{{ route('admin.followups.index') }}?status=TODAY" class="btn-glass-pill {{ $status === 'TODAY' ? 'active' : '' }}" style="padding: 8px 16px; white-space: nowrap; flex-shrink: 0;">
        Today ({{ $totalToday }})
    </a>
    <a href="{{ route('admin.followups.index') }}?status=OVERDUE" class="btn-glass-pill {{ $status === 'OVERDUE' ? 'active' : '' }}" style="padding: 8px 16px; color: #EF4444; white-space: nowrap; flex-shrink: 0;">
        Overdue ({{ $totalOverdue }})
    </a>
    <a href="{{ route('admin.followups.index') }}?status=COMPLETED" class="btn-glass-pill {{ $status === 'COMPLETED' ? 'active' : '' }}" style="padding: 8px 16px; white-space: nowrap; flex-shrink: 0;">
        Completed ({{ $totalCompleted }})
    </a>
</div>

<!-- Table Panel -->
<div class="glass-panel" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
    <!-- Desktop Table View -->
    <div class="followups-desktop-view table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
        <table class="glass-table" style="width: 100%; table-layout: fixed; border-collapse: collapse; text-align: left;">
            <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                <tr>
                    <th style="width: 21%; padding: 12px 14px; font-size: 11.5px; font-weight: 700; color: #64748B;">PROSPECT &amp; SOURCE</th>
                    <th style="width: 15%; padding: 12px 12px; font-size: 11.5px; font-weight: 700; color: #64748B;">SCHEDULED TIME</th>
                    <th style="width: 15%; padding: 12px 12px; font-size: 11.5px; font-weight: 700; color: #64748B;">ASSIGNED STAFF</th>
                    <th style="width: 12%; padding: 12px 12px; font-size: 11.5px; font-weight: 700; color: #64748B;">LEAD STAGE</th>
                    <th style="width: 24%; padding: 12px 12px; font-size: 11.5px; font-weight: 700; color: #64748B;">FOLLOW-UP NOTES</th>
                    <th style="width: 13%; padding: 12px 24px 12px 10px; font-size: 11.5px; font-weight: 700; color: #64748B; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($followUps as $fu)
                @php
                    $lead = $fu->lead;
                    $cleanPhone = $lead ? preg_replace('/[^0-9]/', '', $lead->phone) : '';
                    $fuData = [
                        'prospect' => $lead?->name ?? ('Prospect #' . $fu->lead_id),
                        'company' => $lead?->company_name ?? 'Individual Prospect',
                        'phone' => $lead?->phone ?? '',
                        'clean_phone' => $cleanPhone,
                        'source' => $lead?->source ?? 'Direct',
                        'stage' => $lead?->stage ?? 'NEW',
                        'assigned_staff' => $lead?->assignedUser?->name ?? 'Unassigned',
                        'scheduled_at' => $fu->scheduled_at ? $fu->scheduled_at->format('d M Y, h:i A') : 'N/A',
                        'status' => $fu->status,
                        'notes' => $fu->note ?? 'No follow-up notes recorded.'
                    ];
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 14px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <a href="{{ route('admin.leads.show', $fu->lead) }}" style="font-weight: 700; color: #0F172A; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='#0F172A'" title="Click to view prospect {{ $fu->lead?->name }}">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $fu->lead?->name ?? 'Prospect #' . $fu->lead_id }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; color: #6366F1; opacity: 0.7; flex-shrink: 0;"></i>
                        </a>
                        <div style="font-size: 11px; color: #64748B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            Source: <span style="font-weight: 600; color: #6366F1;">{{ $fu->lead?->source ?? 'Meta Ads' }}</span>
                        </div>
                    </td>
                    <td style="padding: 12px 12px; font-size: 12.5px; white-space: nowrap;">
                        <div style="font-weight: 700; color: #0F172A;">{{ $fu->scheduled_at->format('d M Y') }}</div>
                        <div style="font-size: 11px; color: #64748B;">{{ $fu->scheduled_at->format('h:i A') }}</div>
                    </td>
                    <td style="padding: 12px 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <span style="font-size: 12px; font-weight: 600; color: #334155; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $fu->lead?->assignedUser?->name ?? 'Unassigned' }}">
                            <i class="fa-solid fa-headset" style="color: #6366F1; margin-right: 4px;"></i>
                            {{ $fu->lead?->assignedUser?->name ?? 'Unassigned' }}
                        </span>
                    </td>
                    <td style="padding: 12px 12px; white-space: nowrap;">
                        <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #6366F1; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">
                            {{ $fu->lead?->stage ?? 'NEW' }}
                        </span>
                    </td>
                    <td style="padding: 12px 12px; font-size: 12px; color: #475569; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $fu->note ?? 'No notes recorded' }}">
                        {{ $fu->note ?? 'No notes recorded' }}
                    </td>
                    <td style="padding: 12px 24px 12px 10px; text-align: right; white-space: nowrap;">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 8px; flex-shrink: 0;">
                            <button type="button" class="btn-table-action" onclick="openViewFollowupModal({{ json_encode($fuData) }})" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="View Follow-up Details">
                                <i class="fa-solid fa-eye" style="font-size: 12px;"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 30px; text-align: center; color: #94A3B8;">
                        No follow-ups found under this status.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards View (Smartphones <= 768px: Zero Cut-off, Full Details) -->
    <div class="followups-mobile-cards" style="flex-direction: column; gap: 12px; padding: 12px;">
        @forelse($followUps as $fu)
        @php
            $lead = $fu->lead;
            $cleanPhone = $lead ? preg_replace('/[^0-9]/', '', $lead->phone) : '';
            $isOverdue = $fu->status === 'PENDING' && $fu->scheduled_at->isPast();
        @endphp
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px; box-shadow: 0 2px 6px rgba(15,23,42,0.03);">
            <!-- Top Header: Prospect Name, Status Badge -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 8px;">
                <div style="min-width: 0; flex: 1;">
                    <a href="{{ $lead ? route('admin.leads.show', $lead) : 'javascript:void(0)' }}" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $lead?->name ?? 'Prospect #' . $fu->lead_id }}</span>
                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: #6366F1;"></i>
                    </a>
                    <div style="font-size: 11px; color: #64748B; margin-top: 1px;">
                        Source: <span style="font-weight: 600; color: #6366F1;">{{ $lead?->source ?? 'Meta Ads' }}</span>
                    </div>
                </div>

                <div>
                    @if($fu->status === 'COMPLETED')
                        <span style="background: rgba(16, 185, 129, 0.15); color: #10B981; font-weight: 700; font-size: 10px; padding: 3px 8px; border-radius: 6px;">✔ Completed</span>
                    @elseif($isOverdue)
                        <span style="background: rgba(239, 68, 68, 0.15); color: #EF4444; font-weight: 700; font-size: 10px; padding: 3px 8px; border-radius: 6px;">⚠ Overdue</span>
                    @else
                        <span style="background: rgba(99, 102, 241, 0.12); color: #6366F1; font-weight: 700; font-size: 10px; padding: 3px 8px; border-radius: 6px;">Scheduled</span>
                    @endif
                </div>
            </div>

            <!-- Schedule & Assigned Staff Details -->
            <div style="background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 10px; padding: 10px 12px; margin-bottom: 10px; font-size: 11.5px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                    <span style="font-weight: 700; color: #0F172A;">
                        <i class="fa-regular fa-calendar-check" style="color: #6366F1; margin-right: 5px;"></i>
                        {{ $fu->scheduled_at->format('d M Y, h:i A') }}
                    </span>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #6366F1; font-weight: 700; font-size: 10px; padding: 2px 7px; border-radius: 5px;">
                        {{ $lead?->stage ?? 'NEW' }}
                    </span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; color: #64748B; font-size: 11px;">
                    <span>
                        <i class="fa-solid fa-headset" style="color: #6366F1; margin-right: 4px;"></i>
                        {{ $lead?->assignedUser?->name ?? 'Unassigned Telecaller' }}
                    </span>
                    @if($lead?->phone)
                        <a href="tel:{{ $lead->phone }}" style="color: #2563EB; font-weight: 700; text-decoration: none; font-family: monospace;">
                            <i class="fa-solid fa-phone" style="font-size: 10px;"></i> {{ $lead->phone }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- Follow-up Notes -->
            <div style="font-size: 12px; color: #334155; line-height: 1.4; margin-bottom: 10px; background: #F8FAFC; border-left: 3px solid #6366F1; padding: 6px 10px; border-radius: 4px;">
                <strong style="color: #64748B; font-size: 10.5px; text-transform: uppercase;">Note:</strong> 
                {{ $fu->note ?? 'No follow-up notes recorded' }}
            </div>

            <!-- Action Buttons (Right-Aligned) -->
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 10px;">
                @if($lead?->phone)
                    <button type="button" class="btn-table-action" onclick="window.openDialerModal ? window.openDialerModal('{{ $lead->phone }}', '{{ addslashes($lead->name) }}') : window.location.href='tel:{{ $lead->phone }}'" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE;" title="Call Prospect">
                        <i class="fa-solid fa-phone"></i>
                    </button>
                    <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($lead->name) }}" target="_blank" class="btn-table-wa" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; text-decoration: none;" title="WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                @endif
                <button type="button" class="btn-table-action" onclick="openViewFollowupModal({{ json_encode($fuData) }})" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; cursor: pointer;" title="View Follow-up Details">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        @empty
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 32px 16px; text-align: center; color: #64748B;">
            <i class="fa-regular fa-calendar-check" style="font-size: 24px; color: #10B981; display: block; margin-bottom: 8px;"></i>
            No follow-ups found under this status.
        </div>
        @endforelse
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($followUps, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $followUps->links() }}
</div>
@endif

<!-- Modal: Follow-up View Details -->
<div id="viewFollowupModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; width: 100%; max-width: 520px; box-shadow: 0 24px 48px rgba(0,0,0,0.18); overflow: hidden; border: 1px solid #E2E8F0;">
        <!-- Modal Header -->
        <div style="padding: 18px 22px; background: linear-gradient(135deg, #F8FAFC, #EEF2FF); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 12px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px; border: 1px solid #C7D2FE;">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <div>
                    <h3 id="fu_modal_prospect" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Prospect Details</h3>
                    <span id="fu_modal_company" style="font-size: 11.5px; color: #64748B;">Company Name</span>
                </div>
            </div>
            <button type="button" onclick="closeViewFollowupModal()" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #64748B; cursor: pointer;">&times;</button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Scheduled Time</div>
                    <div id="fu_modal_time" style="font-size: 13px; font-weight: 700; color: #0F172A; margin-top: 3px;"></div>
                </div>
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Assigned Staff</div>
                    <div id="fu_modal_staff" style="font-size: 13px; font-weight: 700; color: #4F46E5; margin-top: 3px;"></div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Lead Stage / Source</div>
                    <div id="fu_modal_stage_source" style="font-size: 12.5px; font-weight: 600; color: #0F172A; margin-top: 3px;"></div>
                </div>
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase;">Status</div>
                    <div id="fu_modal_status" style="font-size: 12.5px; font-weight: 700; margin-top: 3px;"></div>
                </div>
            </div>

            <!-- Follow-up Notes -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 14px;">
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 5px;">
                    <i class="fa-regular fa-note-sticky" style="color: #6366F1; margin-right: 4px;"></i> Follow-up Discussion Notes
                </div>
                <div id="fu_modal_notes" style="font-size: 12.5px; color: #1E293B; line-height: 1.5; white-space: pre-wrap;"></div>
            </div>

            <!-- Quick Communication Bar -->
            <div id="fu_modal_comm_bar" style="display: flex; gap: 8px;">
                <a id="fu_modal_call_btn" href="#" class="btn btn-primary" style="flex: 1; justify-content: center; height: 36px; font-size: 12px;">
                    <i class="fa-solid fa-phone"></i> Call Prospect
                </a>
                <a id="fu_modal_wa_btn" href="#" target="_blank" class="btn" style="background: #16A34A; color: #FFF; padding: 0 14px; height: 36px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none;">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                </a>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 12px 22px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end;">
            <button type="button" onclick="closeViewFollowupModal()" style="padding: 7px 18px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #475569; font-weight: 700; font-size: 12px; cursor: pointer;">Close</button>
        </div>
    </div>
</div>

<script>
function openViewFollowupModal(data) {
    document.getElementById('fu_modal_prospect').innerText = data.prospect;
    document.getElementById('fu_modal_company').innerText = data.company || 'Individual Prospect';
    document.getElementById('fu_modal_time').innerText = data.scheduled_at;
    document.getElementById('fu_modal_staff').innerText = data.assigned_staff;
    document.getElementById('fu_modal_stage_source').innerText = data.stage + ' • ' + data.source;
    
    const statusEl = document.getElementById('fu_modal_status');
    statusEl.innerText = data.status;
    statusEl.style.color = (data.status === 'COMPLETED') ? '#10B981' : '#6366F1';

    document.getElementById('fu_modal_notes').innerText = data.notes || 'No notes recorded.';

    const callBtn = document.getElementById('fu_modal_call_btn');
    const waBtn = document.getElementById('fu_modal_wa_btn');
    const commBar = document.getElementById('fu_modal_comm_bar');

    if (data.phone) {
        commBar.style.display = 'flex';
        callBtn.href = 'tel:' + data.phone;
        waBtn.href = 'https://wa.me/91' + data.clean_phone + '?text=Hello%20' + encodeURIComponent(data.prospect);
    } else {
        commBar.style.display = 'none';
    }

    const modal = document.getElementById('viewFollowupModal');
    if (modal) modal.style.display = 'flex';
}

function closeViewFollowupModal() {
    const modal = document.getElementById('viewFollowupModal');
    if (modal) modal.style.display = 'none';
}

window.addEventListener('click', function(e) {
    const modal = document.getElementById('viewFollowupModal');
    if (e.target === modal) closeViewFollowupModal();
});
</script>
@endsection
