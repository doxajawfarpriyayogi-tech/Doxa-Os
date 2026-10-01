@extends('layouts.admin')

@section('title', 'Reminders & Marketing Task Queue')

@section('content')
<style>
@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.reminder-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    z-index: 9999;
    backdrop-filter: blur(4px);
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.reminder-modal-dialog {
    background: #FFFFFF;
    border-radius: 18px;
    width: 100%;
    max-width: 650px;
    max-height: 90vh;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalFadeIn 0.22s ease-out;
}
.reminder-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
}
.reminder-modal-body {
    padding: 24px;
    overflow-y: auto;
}
.reminder-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    background: #F8FAFC;
}

.doxa-table-container {
    overflow: hidden !important;
}
.table-responsive-wrapper {
    overflow-x: hidden !important;
    overflow-y: hidden !important;
    width: 100% !important;
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.table-responsive-wrapper::-webkit-scrollbar {
    display: none !important;
    height: 0 !important;
    width: 0 !important;
}
#reminders-table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}
#reminders-table th {
    padding: 12px 16px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    letter-spacing: 0.03em !important;
    white-space: nowrap !important;
}
#reminders-table td {
    padding: 14px 16px !important;
}
</style>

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
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-hourglass-start"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Active Reminders</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalPending }}</div>
                <div style="font-size: 11px; color: #6366F1;">Scheduled Timers</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Due Today</div>
                <div style="font-size: 22px; font-weight: 800; color: #0EA5E9;">{{ $dueToday }}</div>
                <div style="font-size: 11px; color: #0EA5E9;">Expiring today</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-bell-slash"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Overdue Alerts</div>
                <div style="font-size: 22px; font-weight: 800; color: #EF4444;">{{ $overdue }}</div>
                <div style="font-size: 11px; color: #EF4444;">Action required</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Completed</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $completed }}</div>
                <div style="font-size: 11px; color: #10B981;">Resolved</div>
            </div>
        </div>
    </div>
</div>

<!-- Primary Hero: Full-Width Table View Only -->
<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>Reminder Schedule</span>
                    <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                        {{ $reminders->total() ?? count($reminders) }} Reminders
                    </span>
                </h3>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ route('admin.reminders.index') }}?status=pending" class="badge-pill {{ $status === 'pending' ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Active ({{ $totalPending }})
            </a>
            <a href="{{ route('admin.reminders.index') }}?status=completed" class="badge-pill {{ $status === 'completed' ? 'badge-pill-green' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Completed ({{ $completed }})
            </a>
            <a href="{{ route('admin.reminders.index') }}?status=" class="badge-pill {{ empty($status) ? 'badge-pill-purple' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                All
            </a>
        </div>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="reminders-table">
            <thead>
                <tr>
                    <th style="width: 26%;">REMINDER &amp; TYPE</th>
                    <th style="width: 18%;">DUE TIME</th>
                    <th style="width: 20%;">ASSOCIATED PROSPECT</th>
                    <th style="width: 24%;">NOTES</th>
                    <th style="width: 12%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reminders as $rem)
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $rem->title }}</strong>
                        <div style="font-size: 11px; color: #6366F1; text-transform: uppercase; font-weight: 700; margin-top: 2px;">
                            {{ $types[$rem->type] ?? $rem->type }}
                        </div>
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
                    <td style="text-align: right;">
                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                            @if($rem->status === 'pending')
                                <form method="POST" action="{{ route('admin.reminders.update', $rem) }}" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #10B981; border-radius: 6px; padding: 4px 8px; cursor: pointer; font-size: 11px; font-weight: 700;" title="Mark as Completed">
                                        <i class="fa-solid fa-check"></i> Done
                                    </button>
                                </form>
                            @else
                                <span class="badge-pill badge-pill-green" style="font-size: 10px; padding: 3px 8px;">Resolved</span>
                            @endif

                            <form method="POST" action="{{ route('admin.reminders.destroy', $rem) }}" style="display: inline;" onsubmit="return confirm('Delete reminder?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #EF4444; border-radius: 6px; padding: 4px 8px; cursor: pointer; font-size: 11.5px;" title="Delete Reminder">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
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
                        Create Marketing Reminder
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Schedule automated notifications, task checkpoints, and follow-ups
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

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Associate Lead (Optional)
                        </label>
                        <select name="lead_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                            <option value="">None (General Marketing)</option>
                            @foreach($leads as $l)
                                <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                            @endforeach
                        </select>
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
@endsection
