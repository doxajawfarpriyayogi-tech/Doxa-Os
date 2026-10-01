@extends('layouts.admin')

@section('title', 'Reminders & Marketing Task Queue')

@section('content')
<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-bell" style="color: #F59E0B; margin-right: 8px;"></i> Reminders &amp; Deadlines
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Never miss an ad campaign deadline, prospect follow-up, or scheduled social post.
        </p>
    </div>
    <button type="button" onclick="document.getElementById('newReminderCard').scrollIntoView({behavior:'smooth'});" class="btn-dark-pill" style="background: linear-gradient(135deg, #F59E0B, #EF4444); color: #FFF;">
        <i class="fa-solid fa-plus"></i> Set Reminder
    </button>
</div>

<!-- 4 Top KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-hourglass-start"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Active Reminders</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalPending }}</div>
                <div style="font-size: 11px; color: #F59E0B;">Scheduled Timers</div>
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

<!-- Add Reminder Card -->
<div id="newReminderCard" class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px; margin-bottom: 24px;">
    <h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 800; color: #0F172A;">
        <i class="fa-solid fa-clock" style="color: #F59E0B;"></i> Create Marketing Reminder
    </h3>
    <form method="POST" action="{{ route('admin.reminders.store') }}" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px;">
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Reminder Title <span style="color: #EF4444;">*</span></label>
                <input type="text" name="title" required placeholder="e.g. Audit Meta Ads CPL & Pause High-Cost Ad Sets" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Category / Type <span style="color: #EF4444;">*</span></label>
                <select name="type" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    @foreach($types as $k => $label)
                        <option value="{{ $k }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Remind At <span style="color: #EF4444;">*</span></label>
                <input type="datetime-local" name="remind_at" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px;">
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Associate Lead (Optional)</label>
                <select name="lead_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    <option value="">None (General Marketing)</option>
                    @foreach($leads as $l)
                        <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Notes / Action Checklist</label>
                <input type="text" name="notes" placeholder="Check cost per lead, verify pixel events, confirm follow-up status..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end;">
            <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #F59E0B, #EF4444); color: #FFF; padding: 8px 20px; font-size: 13px;">
                <i class="fa-solid fa-check"></i> Set Reminder
            </button>
        </div>
    </form>
</div>

<!-- Reminders Table -->
<div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A;">
            <i class="fa-solid fa-list-check" style="color: #6366F1;"></i> Reminder Schedule
        </h3>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('admin.reminders.index') }}?status=pending" class="btn-glass-pill {{ $status === 'pending' ? 'active' : '' }}" style="font-size: 12px; padding: 5px 12px;">Active</a>
            <a href="{{ route('admin.reminders.index') }}?status=completed" class="btn-glass-pill {{ $status === 'completed' ? 'active' : '' }}" style="font-size: 12px; padding: 5px 12px;">Completed</a>
        </div>
    </div>
    <div style="overflow-x: auto;">
        <table class="glass-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                <tr>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">REMINDER &amp; TYPE</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">DUE TIME</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">ASSOCIATED PROSPECT</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">NOTES</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reminders as $rem)
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <td style="padding: 14px 18px;">
                        <strong style="color: #0F172A;">{{ $rem->title }}</strong>
                        <div style="font-size: 11px; color: #64748B; text-transform: uppercase; font-weight: 600;">
                            {{ $types[$rem->type] ?? $rem->type }}
                        </div>
                    </td>
                    <td style="padding: 14px 18px;">
                        <div style="font-weight: 700; color: {{ $rem->status === 'pending' && $rem->remind_at < now() ? '#EF4444' : '#0F172A' }};">
                            {{ $rem->remind_at->format('d M Y') }}
                        </div>
                        <div style="font-size: 11px; color: #64748B;">{{ $rem->remind_at->format('h:i A') }}</div>
                    </td>
                    <td style="padding: 14px 18px;">
                        {{ $rem->lead?->name ?? 'General Marketing' }}
                    </td>
                    <td style="padding: 14px 18px; color: #475569; font-size: 12px;">
                        {{ $rem->notes ?? '—' }}
                    </td>
                    <td style="padding: 14px 18px; text-align: right;">
                        @if($rem->status === 'pending')
                            <form method="POST" action="{{ route('admin.reminders.update', $rem) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn-inspect-pill" style="color: #10B981; border-color: rgba(16, 185, 129, 0.4); cursor: pointer;">
                                    <i class="fa-solid fa-check"></i> Done
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.reminders.destroy', $rem) }}" style="display: inline;" onsubmit="return confirm('Delete reminder?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #EF4444; cursor: pointer; margin-left: 6px;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 24px; text-align: center; color: #94A3B8;">No reminders found under this status.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($reminders, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $reminders->links() }}
</div>
@endif
@endsection
