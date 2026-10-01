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

<!-- 5 Top KPI Metrics -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Pending Follow-ups</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalPending }}</div>
                <div style="font-size: 11px; color: #6366F1;">In Pipeline</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Today's Follow-ups</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalToday }}</div>
                <div style="font-size: 11px; color: #0EA5E9;">Scheduled for today</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Overdue Follow-ups</div>
                <div style="font-size: 22px; font-weight: 800; color: #EF4444;">{{ $totalOverdue }}</div>
                <div style="font-size: 11px; color: #EF4444;">Immediate attention</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Completed</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalCompleted }}</div>
                <div style="font-size: 11px; color: #10B981;">Touchpoint closed</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs for Status Filtering -->
<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a href="{{ route('admin.followups.index') }}?status=PENDING" class="btn-glass-pill {{ $status === 'PENDING' ? 'active' : '' }}" style="padding: 8px 16px;">
        Upcoming ({{ $totalPending }})
    </a>
    <a href="{{ route('admin.followups.index') }}?status=TODAY" class="btn-glass-pill {{ $status === 'TODAY' ? 'active' : '' }}" style="padding: 8px 16px;">
        Today ({{ $totalToday }})
    </a>
    <a href="{{ route('admin.followups.index') }}?status=OVERDUE" class="btn-glass-pill {{ $status === 'OVERDUE' ? 'active' : '' }}" style="padding: 8px 16px; color: #EF4444;">
        Overdue ({{ $totalOverdue }})
    </a>
    <a href="{{ route('admin.followups.index') }}?status=COMPLETED" class="btn-glass-pill {{ $status === 'COMPLETED' ? 'active' : '' }}" style="padding: 8px 16px;">
        Completed ({{ $totalCompleted }})
    </a>
</div>

<!-- Table Panel -->
<div class="glass-panel" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
    <div style="overflow-x: auto;">
        <table class="glass-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                <tr>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">PROSPECT &amp; SOURCE</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">SCHEDULED TIME</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">ASSIGNED STAFF</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">LEAD STAGE</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">FOLLOW-UP NOTES</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($followUps as $fu)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 14px 18px;">
                        <a href="{{ route('admin.leads.show', $fu->lead) }}" style="font-weight: 700; color: #0F172A; text-decoration: none;">
                            {{ $fu->lead?->name ?? 'Prospect #' . $fu->lead_id }}
                        </a>
                        <div style="font-size: 11px; color: #64748B;">
                            Source: <span style="font-weight: 600; color: #6366F1;">{{ $fu->lead?->source ?? 'Meta Ads' }}</span>
                        </div>
                    </td>
                    <td style="padding: 14px 18px; font-size: 12.5px;">
                        <div style="font-weight: 700; color: #0F172A;">{{ $fu->scheduled_at->format('d M Y') }}</div>
                        <div style="font-size: 11px; color: #64748B;">{{ $fu->scheduled_at->format('h:i A') }}</div>
                    </td>
                    <td style="padding: 14px 18px;">
                        <span style="font-size: 12px; font-weight: 600; color: #334155;">
                            <i class="fa-solid fa-headset" style="color: #6366F1; margin-right: 4px;"></i>
                            {{ $fu->lead?->assignedUser?->name ?? 'Unassigned' }}
                        </span>
                    </td>
                    <td style="padding: 14px 18px;">
                        <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #6366F1; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">
                            {{ $fu->lead?->stage ?? 'NEW' }}
                        </span>
                    </td>
                    <td style="padding: 14px 18px; font-size: 12px; color: #475569; max-width: 250px;">
                        {{ Str::limit($fu->note, 70) }}
                    </td>
                    <td style="padding: 14px 18px; text-align: right;">
                        <a href="{{ route('admin.leads.edit', $fu->lead) }}" class="btn-inspect-pill">
                            Inspect Lead
                        </a>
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
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($followUps, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $followUps->links() }}
</div>
@endif
@endsection
