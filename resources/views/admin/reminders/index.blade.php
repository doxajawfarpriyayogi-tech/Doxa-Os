@extends('layouts.admin')

@section('title', 'Reminders & Marketing Task Queue')

@section('content')

@php
    $canManageReminder = auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead() || auth()->user()->hasPermission('reminder.edit');
@endphp

<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-bell" style="color: #6366F1; margin-right: 8px;"></i> Reminders &amp; Deadlines
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Never miss an ad campaign deadline, prospect follow-up, or scheduled social post.
        </p>
    </div>
    <button type="button" onclick="openCreateReminderModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
        <i class="fa-solid fa-plus"></i> Set Reminder
    </button>
</div>

<!-- 4 Top KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="border-radius: 16px; padding: 18px;">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-hourglass-start"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Active Reminders</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800;">{{ $totalPending }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #6366F1;">Scheduled Timers</div>
        </div>
    </div>

    <div class="crm-kpi-card" style="border-radius: 16px; padding: 18px;">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Due Today</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #0EA5E9;">{{ $dueToday }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #0EA5E9;">Expiring today</div>
        </div>
    </div>

    <div class="crm-kpi-card" style="border-radius: 16px; padding: 18px;">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-bell-slash"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Overdue Alerts</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800; color: #EF4444;">{{ $overdue }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #EF4444;">Action required</div>
        </div>
    </div>

    <div class="crm-kpi-card" style="border-radius: 16px; padding: 18px;">
        <div class="kpi-avatar-box" style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label" style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Completed</div>
            <div class="kpi-info-value" style="font-size: 22px; font-weight: 800;">{{ $completed }}</div>
            <div class="kpi-info-sub" style="font-size: 11px; color: #10B981;">Resolved</div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .reminders-desktop-view {
        display: none !important;
    }
    .reminders-mobile-cards {
        display: flex !important;
    }
}
@media (min-width: 769px) {
    .reminders-desktop-view {
        display: block !important;
    }
    .reminders-mobile-cards {
        display: none !important;
    }
}

/* Dark Theme Overrides for Reminders */
html[data-theme="dark"] .crm-kpi-card {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
}
html[data-theme="dark"] .crm-kpi-card .kpi-info-value {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .crm-kpi-card .kpi-info-label {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .doxa-table-container > div:first-child {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .doxa-table-container h3 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] select[name="user_id"] {
    background: #181D29 !important;
    border-color: #2D3448 !important;
    color: #F1F5F9 !important;
}
html[data-theme="dark"] select[name="user_id"] option,
html[data-theme="dark"] select[name="user_id"] optgroup {
    background: #181D29 !important;
    color: #F8FAFC !important;
}
</style>

<!-- Primary Hero: Full-Width Table View Only -->
<div class="doxa-table-container">
    <div class="table-container-header" style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <h3 class="table-title-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>Reminder Schedule</span>
                    <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                        {{ $reminders->total() ?? count($reminders) }} Reminders
                    </span>
                </h3>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; overflow-x: auto; flex-wrap: nowrap; -webkit-overflow-scrolling: touch; scrollbar-width: none;">
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
                <form method="GET" action="{{ route('admin.reminders.index') }}" style="margin: 0; display: inline-flex; align-items: center; margin-right: 4px;">
                    @if(!empty($status))
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <select name="user_id" onchange="this.form.submit()" style="font-size: 11px; padding: 4px 10px; border-radius: 6px; border: 1px solid #CBD5E1; background: #fff; color: #1E293B; font-weight: 600; cursor: pointer; outline: none;">
                        <option value="">{{ auth()->user()->isSuperAdmin() ? '👥 All Reminders (Company-Wide)' : '👥 All Department Reminders' }}</option>
                        <option value="{{ auth()->id() }}" {{ request('user_id') == auth()->id() ? 'selected' : '' }}>👤 My Reminders Only</option>
                        @if($heads->isNotEmpty())
                        <optgroup label="👑 Department Heads">
                            @foreach($heads as $h)
                                <option value="{{ $h->id }}" {{ request('user_id') == $h->id ? 'selected' : '' }}>{{ $h->name }} ({{ ucwords(str_replace('_', ' ', $h->role)) }})</option>
                            @endforeach
                        </optgroup>
                        @endif
                        @if($staffList->isNotEmpty())
                        <optgroup label="💼 Staff Members">
                            @foreach($staffList as $st)
                                <option value="{{ $st->id }}" {{ request('user_id') == $st->id ? 'selected' : '' }}>{{ $st->name }} ({{ ucwords(str_replace('_', ' ', $st->role)) }})</option>
                            @endforeach
                        </optgroup>
                        @endif
                        @if($internList->isNotEmpty())
                        <optgroup label="🎓 Interns">
                            @foreach($internList as $in)
                                <option value="{{ $in->id }}" {{ request('user_id') == $in->id ? 'selected' : '' }}>{{ $in->name }} (Intern)</option>
                            @endforeach
                        </optgroup>
                        @endif
                    </select>
                </form>
            @endif
            <a href="{{ route('admin.reminders.index', array_filter(['status' => 'pending', 'user_id' => request('user_id'), 'type' => request('type')])) }}" class="badge-pill {{ $status === 'pending' ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px; white-space: nowrap; flex-shrink: 0;">
                Active ({{ $totalPending }})
            </a>
            <a href="{{ route('admin.reminders.index', array_filter(['status' => 'completed', 'user_id' => request('user_id'), 'type' => request('type')])) }}" class="badge-pill {{ $status === 'completed' ? 'badge-pill-green' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px; white-space: nowrap; flex-shrink: 0;">
                Completed ({{ $completed }})
            </a>
            <a href="{{ route('admin.reminders.index', array_filter(['status' => 'all', 'user_id' => request('user_id'), 'type' => request('type')])) }}" class="badge-pill {{ $status === 'all' ? 'badge-pill-purple' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px; white-space: nowrap; flex-shrink: 0;">
                All ({{ $totalAll ?? ($totalPending + $completed) }})
            </a>
        </div>
    </div>

    <!-- Desktop Table View -->
    <div class="reminders-desktop-view table-responsive-wrapper" style="overflow-x: auto !important; width: 100%;">
        <table class="doxa-table" id="reminders-table" style="width: 100%; table-layout: fixed !important; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 25%; padding: 12px 14px;">REMINDER &amp; TYPE</th>
                    <th style="width: 16%; padding: 12px 12px;">DUE TIME</th>
                    <th style="width: 18%; padding: 12px 12px;">ASSOCIATED PROSPECT</th>
                    <th style="width: 25%; padding: 12px 12px;">NOTES</th>
                    <th style="width: 16%; padding: 12px 20px 12px 10px; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reminders as $rem)
                @php
                    $remViewData = [
                        'id'         => $rem->id,
                        'title'      => $rem->title,
                        'type_label' => $types[$rem->type] ?? $rem->type,
                        'type_key'   => $rem->type,
                        'remind_at'  => $rem->remind_at ? $rem->remind_at->format('d M Y, h:i A') : 'N/A',
                        'remind_at_raw' => $rem->remind_at ? $rem->remind_at->format('Y-m-d\TH:i') : '',
                        'status'     => $rem->status,
                        'user_id'    => $rem->user_id,
                        'user_name'  => $rem->user ? $rem->user->name : 'Unassigned',
                        'user_role'  => $rem->user ? ucwords(str_replace('_', ' ', $rem->user->role)) : '',
                        'lead_name'  => $rem->lead ? $rem->lead->name : 'General Marketing',
                        'lead_phone' => $rem->lead ? $rem->lead->phone : '',
                        'lead_id'    => $rem->lead_id ?? '',
                        'notes'      => $rem->notes ?? 'No notes provided.',
                        'created_at' => $rem->created_at ? $rem->created_at->format('M d, Y') : 'N/A',
                        'creator_name' => $rem->creator ? $rem->creator->name : null,
                        'creator_role' => $rem->creator ? ucwords(str_replace('_', ' ', $rem->creator->role)) : null,
                        'is_assigned_by_other' => ($rem->creator && (int)$rem->created_by !== (int)$rem->user_id),
                    ];
                    $remEditData = [
                        'id'         => $rem->id,
                        'title'      => $rem->title,
                        'type'       => $rem->type,
                        'remind_at'  => $rem->remind_at ? $rem->remind_at->format('Y-m-d\TH:i') : '',
                        'user_id'    => $rem->user_id ?? auth()->id(),
                        'lead_id'    => $rem->lead_id ?? '',
                        'notes'      => $rem->notes ?? '',
                        'status'     => $rem->status,
                        'update_url' => route('admin.reminders.update', $rem)
                    ];
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td>
                        <a href="javascript:void(0)" onclick="openViewReminderModal({{ json_encode($remViewData) }})" style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#2563EB'; this.style.textDecoration='underline';" onmouseout="this.style.color='#0F172A'; this.style.textDecoration='none';" title="Click to view reminder details">
                            <span>{{ $rem->title }}</span>
                        </a>
                        <div style="font-size: 11px; color: #6366F1; text-transform: uppercase; font-weight: 700; margin-top: 2px;">
                            {{ $types[$rem->type] ?? $rem->type }}
                        </div>
                        <div style="font-size: 11.5px; color: #475569; display: flex; align-items: center; gap: 5px; margin-top: 4px;">
                            <i class="fa-solid fa-user-check" style="color: #6366F1; font-size: 11px;"></i>
                            <span style="font-weight: 600; color: #1E293B;">{{ $rem->user ? $rem->user->name : 'Staff' }}</span>
                            <span style="font-size: 9.5px; background: #EEF2FF; color: #4F46E5; padding: 1.5px 6px; border-radius: 4px; font-weight: 700; text-transform: uppercase;">
                                {{ $rem->user ? ucwords(str_replace('_', ' ', $rem->user->role)) : '' }}
                            </span>
                        </div>
                        @if($rem->creator && (int)$rem->created_by !== (int)$rem->user_id)
                        <div style="font-size: 11px; color: #64748B; margin-top: 3px; display: flex; align-items: center; gap: 4px;">
                            <i class="fa-solid fa-user-shield" style="color: #6366F1; font-size: 10px;"></i>
                            <span>Assigned by: <strong style="color: #334155;">{{ $rem->creator->name }}</strong></span>
                        </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 700; color: {{ $rem->status === 'pending' && $rem->remind_at < now() ? '#EF4444' : '#0F172A' }};">
                            {{ $rem->remind_at->format('d M Y') }}
                        </div>
                        <div style="font-size: 11px; color: #64748B;">{{ $rem->remind_at->format('h:i A') }}</div>
                    </td>
                    <td>
                        @if($rem->lead)
                            <strong style="color: #0F172A;">{{ $rem->lead->name }}</strong>
                            <div style="font-size: 11px; color: #64748B;">{{ $rem->lead->phone ?? '' }}</div>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">General Marketing</span>
                        @endif
                    </td>
                    <td style="color: #475569; font-size: 12px;">
                        {{ $rem->notes ?? '—' }}
                    </td>
                    <td style="padding: 12px 20px 12px 10px; text-align: right; white-space: nowrap;">
                        <div class="table-actions-cell" style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px;">
                            @php
                                $canManageThisReminder = $rem->canUserManage(auth()->user());
                            @endphp

                            <!-- View Details Button (Available to all) -->
                            <button type="button" onclick="openViewReminderModal({{ json_encode($remViewData) }})" class="btn-table-action" style="background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE;" title="View Details">
                                <i class="fa-solid fa-eye"></i>
                            </button>

                            <!-- Edit Button (Available if user created it or has management authority) -->
                            @if($canManageThisReminder)
                            <button type="button" onclick="openEditReminderModal({{ json_encode($remEditData) }})" class="btn-table-action" title="Edit Reminder">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            @endif

                            @if($rem->status === 'pending')
                                <form method="POST" action="{{ route('admin.reminders.update', $rem) }}" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn-table-action" title="Mark as Completed">
                                        <i class="fa-solid fa-check" style="color: #10B981;"></i>
                                    </button>
                                </form>
                            @endif

                            <!-- Delete Button (Available if user created it or has management authority) -->
                            @if($canManageThisReminder)
                            <form method="POST" action="{{ route('admin.reminders.destroy', $rem) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete reminder \'{{ addslashes($rem->title) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Reminder" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="table-empty-row" style="text-align: center; padding: 40px 20px; color: #64748B;">
                        <div style="width: 52px; height: 52px; border-radius: 50%; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px auto;">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Reminders Found Under This Status
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 420px; margin: 0 auto 16px auto;">
                            Set marketing timers, ad review checkpoints, and client follow-up alerts to maintain real-time SLA.
                        </p>
                        <button type="button" onclick="openCreateReminderModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 7px 18px; font-size: 12.5px;">
                            <i class="fa-solid fa-plus"></i> Set First Reminder
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards View (Smartphones <= 768px: Zero Cut-off, Full Details) -->
    <div class="reminders-mobile-cards" style="flex-direction: column; gap: 12px; padding: 12px;">
        @forelse($reminders as $rem)
        @php
            $isOverdue = $rem->status === 'pending' && $rem->remind_at < now();
            $remViewData = [
                'id'         => $rem->id,
                'title'      => $rem->title,
                'type_label' => $types[$rem->type] ?? $rem->type,
                'type_key'   => $rem->type,
                'remind_at'  => $rem->remind_at ? $rem->remind_at->format('d M Y, h:i A') : 'N/A',
                'remind_at_raw' => $rem->remind_at ? $rem->remind_at->format('Y-m-d\TH:i') : '',
                'status'     => $rem->status,
                'user_id'    => $rem->user_id,
                'user_name'  => $rem->user ? $rem->user->name : 'Unassigned',
                'user_role'  => $rem->user ? ucwords(str_replace('_', ' ', $rem->user->role)) : '',
                'lead_name'  => $rem->lead ? $rem->lead->name : 'General Marketing',
                'lead_phone' => $rem->lead ? $rem->lead->phone : '',
                'lead_id'    => $rem->lead_id ?? '',
                'notes'      => $rem->notes ?? 'No notes provided.',
                'created_at' => $rem->created_at ? $rem->created_at->format('M d, Y') : 'N/A',
                'creator_name' => $rem->creator ? $rem->creator->name : null,
                'creator_role' => $rem->creator ? ucwords(str_replace('_', ' ', $rem->creator->role)) : null,
                'is_assigned_by_other' => ($rem->creator && (int)$rem->created_by !== (int)$rem->user_id),
            ];
            $remEditData = [
                'id'         => $rem->id,
                'title'      => $rem->title,
                'type'       => $rem->type,
                'remind_at'  => $rem->remind_at ? $rem->remind_at->format('Y-m-d\TH:i') : '',
                'user_id'    => $rem->user_id ?? auth()->id(),
                'lead_id'    => $rem->lead_id ?? '',
                'notes'      => $rem->notes ?? '',
                'status'     => $rem->status,
                'update_url' => route('admin.reminders.update', $rem)
            ];
        @endphp
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px; box-shadow: 0 2px 6px rgba(15,23,42,0.03);">
            <!-- Header: Title + Type/Status Badge -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 8px;">
                <div style="min-width: 0; flex: 1;">
                    <a href="javascript:void(0)" onclick="openViewReminderModal({{ json_encode($remViewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $rem->title }}</span>
                    </a>
                    <div style="font-size: 11px; color: #6366F1; font-weight: 700; text-transform: uppercase; margin-top: 2px;">
                        {{ $types[$rem->type] ?? $rem->type }}
                    </div>
                    <div style="font-size: 11px; color: #475569; display: flex; align-items: center; gap: 4px; margin-top: 3px;">
                        <i class="fa-solid fa-user-check" style="color: #6366F1; font-size: 10px;"></i>
                        <span style="font-weight: 600;">{{ $rem->user ? $rem->user->name : 'Staff' }}</span>
                        <span style="font-size: 9px; background: #EEF2FF; color: #4F46E5; padding: 1px 5px; border-radius: 4px; font-weight: 700; text-transform: uppercase;">
                            {{ $rem->user ? ucwords(str_replace('_', ' ', $rem->user->role)) : '' }}
                        </span>
                    </div>
                    @if($rem->creator && (int)$rem->created_by !== (int)$rem->user_id)
                    <div style="font-size: 10.5px; color: #64748B; display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                        <i class="fa-solid fa-user-shield" style="color: #6366F1; font-size: 9.5px;"></i>
                        <span>Assigned by: <strong style="color: #334155;">{{ $rem->creator->name }}</strong></span>
                    </div>
                    @endif
                </div>
                <div style="flex-shrink: 0;">
                    @if($rem->status === 'completed')
                        <span class="badge-pill badge-pill-green" style="font-size: 10px; padding: 3px 8px;">✔ Completed</span>
                    @elseif($isOverdue)
                        <span class="badge-pill badge-pill-amber" style="font-size: 10px; padding: 3px 8px; background: rgba(239, 68, 68, 0.12); color: #EF4444; border-color: rgba(239, 68, 68, 0.2);">⚠ Overdue</span>
                    @else
                        <span class="badge-pill badge-pill-blue" style="font-size: 10px; padding: 3px 8px;">Active</span>
                    @endif
                </div>
            </div>

            <!-- Details: Due Time & Associated Prospect -->
            <div style="background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 10px; padding: 10px 12px; margin-bottom: 10px; font-size: 11.5px; display: flex; flex-direction: column; gap: 6px;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-weight: 700; color: {{ $isOverdue ? '#EF4444' : '#0F172A' }};">
                        <i class="fa-regular fa-clock" style="color: {{ $isOverdue ? '#EF4444' : '#6366F1' }}; margin-right: 5px;"></i>
                        {{ $rem->remind_at->format('d M Y, h:i A') }}
                    </span>
                    @if($rem->lead)
                        <span style="font-size: 11px; color: #64748B;">
                            <i class="fa-solid fa-user" style="color: #6366F1; margin-right: 4px;"></i>
                            {{ $rem->lead->name }}
                        </span>
                    @else
                        <span class="badge-pill badge-pill-slate" style="font-size: 10px; padding: 2px 7px;">General Marketing</span>
                    @endif
                </div>
                @if($rem->lead?->phone)
                    <div style="font-size: 11px; color: #64748B;">
                        <a href="tel:{{ $rem->lead->phone }}" style="color: #2563EB; font-weight: 700; text-decoration: none; font-family: monospace;">
                            <i class="fa-solid fa-phone" style="font-size: 10px;"></i> {{ $rem->lead->phone }}
                        </a>
                    </div>
                @endif
            </div>

            <!-- Notes -->
            @if($rem->notes)
            <div style="font-size: 12px; color: #334155; line-height: 1.4; margin-bottom: 10px; background: #F8FAFC; border-left: 3px solid #6366F1; padding: 6px 10px; border-radius: 4px;">
                <strong style="color: #64748B; font-size: 10.5px; text-transform: uppercase;">Note:</strong> 
                {{ $rem->notes }}
            </div>
            @endif

            <!-- Action Buttons -->
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 10px;">
                @php
                    $canManageThisReminder = $rem->canUserManage(auth()->user());
                @endphp
                <button type="button" onclick="openViewReminderModal({{ json_encode($remViewData) }})" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE;" title="View Details">
                    <i class="fa-solid fa-eye"></i>
                </button>
                @if($canManageThisReminder)
                <button type="button" onclick="openEditReminderModal({{ json_encode($remEditData) }})" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px;" title="Edit Reminder">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
                @endif
                @if($rem->status === 'pending')
                    <form method="POST" action="{{ route('admin.reminders.update', $rem) }}" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #ECFDF5; border: 1px solid #A7F3D0; color: #10B981;" title="Mark as Completed">
                            <i class="fa-solid fa-check"></i>
                        </button>
                    </form>
                @endif
                @if($canManageThisReminder)
                <form method="POST" action="{{ route('admin.reminders.destroy', $rem) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete reminder \'{{ addslashes($rem->title) }}\'?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-table-action" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px; color: #DC2626; border: 1px solid #FECACA; background: #FEF2F2;" title="Delete Reminder">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 32px 16px; text-align: center; color: #64748B;">
            <i class="fa-solid fa-bell" style="font-size: 24px; color: #6366F1; display: block; margin-bottom: 8px;"></i>
            No reminders found under this status.
        </div>
        @endforelse
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($reminders, 'links'))
<div class="doxa-table-pagination-outside" style="margin-top: 16px;">
    {{ $reminders->links() }}
</div>
@endif

<!-- MODAL: Create Marketing Reminder -->
<div id="createReminderModal" class="reminder-modal-backdrop">
    <div class="reminder-modal-dialog">
        <div class="reminder-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Create Reminder
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Schedule daily work reminders, deadlines, task checkpoints, and follow-ups
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeCreateReminderModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.reminders.store') }}">
            @csrf
            <div class="reminder-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Reminder Title <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" name="title" required placeholder="e.g. Audit Meta Ads CPL & Pause High-Cost Ad Sets" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Category / Type <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="type" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                @foreach($types as $k => $label)
                                    <option value="{{ $k }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Remind At <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="datetime-local" name="remind_at" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                <i class="fa-solid fa-user-tag" style="color: #4F46E5; margin-right: 4px;"></i> Assigned Staff / Head / Intern <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="user_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="{{ auth()->id() }}">Assigned to Me ({{ auth()->user()->name }})</option>
                                @if(isset($heads) && $heads->count() > 0)
                                    <optgroup label="👑 Department Heads">
                                        @foreach($heads as $u)
                                            <option value="{{ $u->id }}" {{ $u->id === auth()->id() ? 'selected' : '' }}>{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($staffList) && $staffList->count() > 0)
                                    <optgroup label="💼 Staff Members">
                                        @foreach($staffList as $u)
                                            <option value="{{ $u->id }}" {{ $u->id === auth()->id() ? 'selected' : '' }}>{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($internList) && $internList->count() > 0)
                                    <optgroup label="🎓 Interns">
                                        @foreach($internList as $u)
                                            <option value="{{ $u->id }}" {{ $u->id === auth()->id() ? 'selected' : '' }}>{{ $u->name }} (Intern)</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($adminList) && $adminList->count() > 0)
                                    <optgroup label="⚡ Management / Admin">
                                        @foreach($adminList as $u)
                                            <option value="{{ $u->id }}" {{ $u->id === auth()->id() ? 'selected' : '' }}>{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Associate Lead (Optional)
                            </label>
                            <select name="lead_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="">None (Internal Company Task)</option>
                                @foreach($leads as $l)
                                    <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Notes / Action Checklist
                        </label>
                        <textarea name="notes" rows="3" placeholder="Check cost per lead, verify pixel events, confirm follow-up status..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; resize: vertical;"></textarea>
                    </div>
                </div>
            </div>

            <div class="reminder-modal-footer">
                <button type="button" onclick="closeCreateReminderModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-check"></i> Set Reminder
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateReminderModal() {
    const modal = document.getElementById('createReminderModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCreateReminderModal() {
    const modal = document.getElementById('createReminderModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}
</script>

<!-- MODAL: View Single Reminder Details -->
<div id="viewReminderModal" class="reminder-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div class="reminder-modal-dialog" style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden;">
        <div class="reminder-modal-header" style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <h3 id="view_rem_title" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Reminder Details
                    </h3>
                    <p id="view_rem_type" style="font-size: 12px; color: #6366F1; font-weight: 700; margin: 2px 0 0 0; text-transform: uppercase;">
                        Daily Work Report
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeViewReminderModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="padding: 20px 24px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px;">
                <div>
                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Remind At / Due</span>
                    <strong id="view_rem_time" style="font-size: 13.5px; color: #0F172A; display: block; margin-top: 2px;">—</strong>
                </div>
                <div>
                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Status</span>
                    <span id="view_rem_status" style="font-size: 12px; font-weight: 800; display: inline-block; margin-top: 4px; padding: 2px 8px; border-radius: 999px;">—</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px;">
                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Assigned Staff / Head / Intern</span>
                    <strong id="view_rem_user" style="font-size: 13.5px; color: #0F172A; display: block; margin-top: 2px;">—</strong>
                    <div id="view_rem_user_role" style="font-size: 11.5px; color: #4F46E5; font-weight: 700; margin-top: 2px;"></div>
                </div>

                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px;">
                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Associated Prospect / Lead</span>
                    <strong id="view_rem_lead" style="font-size: 13.5px; color: #0F172A; display: block; margin-top: 2px;">—</strong>
                    <div id="view_rem_lead_phone" style="font-size: 11.5px; color: #64748B; margin-top: 2px;"></div>
                </div>
            </div>

            <div id="view_rem_creator_box" style="display: none; background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 12px; padding: 12px 14px;">
                <span style="font-size: 11px; font-weight: 700; color: #4338CA; text-transform: uppercase; display: block;"><i class="fa-solid fa-user-shield" style="margin-right: 4px;"></i> Assigned By (Manager / Head)</span>
                <strong id="view_rem_creator" style="font-size: 13.5px; color: #1E1B4B; display: block; margin-top: 2px;">—</strong>
                <div id="view_rem_creator_role" style="font-size: 11.5px; color: #4F46E5; font-weight: 700; margin-top: 2px;"></div>
            </div>

            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px;">
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 6px;">Notes &amp; Checklist</span>
                <div id="view_rem_notes" style="font-size: 13px; color: #334155; line-height: 1.5; white-space: pre-wrap;">—</div>
            </div>
        </div>

        <div style="padding: 14px 24px; border-top: 1px solid #F1F5F9; display: flex; justify-content: flex-end; background: #F8FAFC;">
            <button type="button" onclick="closeViewReminderModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 7px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">Close</button>
        </div>
    </div>
</div>

<!-- MODAL: Edit Reminder -->
<div id="editReminderModal" class="reminder-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div class="reminder-modal-dialog" style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 540px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden;">
        <div class="reminder-modal-header" style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Edit Reminder
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Modify reminder schedule, prospect association, or status
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeEditReminderModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editReminderForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="reminder-modal-body" style="padding: 20px 24px; display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                        Reminder Title <span style="color: #EF4444;">*</span>
                    </label>
                    <input type="text" id="edit_rem_title" name="title" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Category / Type <span style="color: #EF4444;">*</span>
                        </label>
                        <select id="edit_rem_type" name="type" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            @foreach($types as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Remind At <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="datetime-local" id="edit_rem_remind_at" name="remind_at" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            <i class="fa-solid fa-user-tag" style="color: #4F46E5; margin-right: 4px;"></i> Assigned Staff / Head / Intern <span style="color: #EF4444;">*</span>
                        </label>
                        <select id="edit_rem_user_id" name="user_id" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            <option value="{{ auth()->id() }}">Assigned to Me ({{ auth()->user()->name }})</option>
                            @if(isset($heads) && $heads->count() > 0)
                                <optgroup label="👑 Department Heads">
                                    @foreach($heads as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($staffList) && $staffList->count() > 0)
                                <optgroup label="💼 Staff Members">
                                    @foreach($staffList as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($internList) && $internList->count() > 0)
                                <optgroup label="🎓 Interns">
                                    @foreach($internList as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} (Intern)</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($adminList) && $adminList->count() > 0)
                                <optgroup label="⚡ Management / Admin">
                                    @foreach($adminList as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ ucwords(str_replace('_', ' ', $u->role)) }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Status
                        </label>
                        <select id="edit_rem_status" name="status" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            <option value="pending">Pending / Active</option>
                            <option value="completed">Completed / Resolved</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                        Associate Lead (Optional)
                    </label>
                    <select id="edit_rem_lead_id" name="lead_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                        <option value="">None (Internal Company Task)</option>
                        @foreach($leads as $l)
                            <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                        Notes / Action Checklist
                    </label>
                    <textarea id="edit_rem_notes" name="notes" rows="3" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; resize: vertical;"></textarea>
                </div>
            </div>

            <div class="reminder-modal-footer" style="padding: 14px 24px; border-top: 1px solid #F1F5F9; display: flex; justify-content: flex-end; gap: 10px; background: #F8FAFC;">
                <button type="button" onclick="closeEditReminderModal()" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 7px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFF; padding: 7px 18px; border-radius: 8px; font-weight: 700; cursor: pointer; border: none; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openViewReminderModal(data) {
    const modal = document.getElementById('viewReminderModal');
    if (!modal) return;
    document.getElementById('view_rem_title').textContent = data.title || 'Reminder Details';
    document.getElementById('view_rem_type').textContent = data.type_label || 'General Reminder';
    document.getElementById('view_rem_time').textContent = data.remind_at || '—';
    
    const statusEl = document.getElementById('view_rem_status');
    if (data.status === 'completed') {
        statusEl.textContent = 'Completed';
        statusEl.style.background = '#DCFCE7';
        statusEl.style.color = '#15803D';
    } else {
        statusEl.textContent = 'Active / Pending';
        statusEl.style.background = '#EEF2FF';
        statusEl.style.color = '#4F46E5';
    }

    document.getElementById('view_rem_user').textContent = data.user_name || 'Unassigned';
    document.getElementById('view_rem_user_role').textContent = data.user_role ? ('Role: ' + data.user_role) : '';
    
    const creatorBox = document.getElementById('view_rem_creator_box');
    if (data.is_assigned_by_other && data.creator_name) {
        if (creatorBox) creatorBox.style.display = 'block';
        document.getElementById('view_rem_creator').textContent = data.creator_name;
        document.getElementById('view_rem_creator_role').textContent = data.creator_role ? ('Role: ' + data.creator_role) : '';
    } else {
        if (creatorBox) creatorBox.style.display = 'none';
    }

    document.getElementById('view_rem_lead').textContent = data.lead_name || 'General Marketing';
    document.getElementById('view_rem_lead_phone').textContent = data.lead_phone ? ('Phone: ' + data.lead_phone) : '';
    document.getElementById('view_rem_notes').textContent = data.notes || 'No notes provided.';

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeViewReminderModal() {
    const modal = document.getElementById('viewReminderModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openEditReminderModal(data) {
    const modal = document.getElementById('editReminderModal');
    if (!modal) return;
    document.getElementById('editReminderForm').action = data.update_url;
    document.getElementById('edit_rem_title').value = data.title || '';
    document.getElementById('edit_rem_type').value = data.type || 'daily_report';
    document.getElementById('edit_rem_remind_at').value = data.remind_at || '';
    document.getElementById('edit_rem_user_id').value = data.user_id || '{{ auth()->id() }}';
    document.getElementById('edit_rem_lead_id').value = data.lead_id || '';
    document.getElementById('edit_rem_status').value = data.status || 'pending';
    document.getElementById('edit_rem_notes').value = data.notes || '';

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditReminderModal() {
    const modal = document.getElementById('editReminderModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}
</script>
@endsection
