@extends('layouts.admin')

@section('title', 'Telecalling Reports & Operational Analytics')

@section('content')

<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0EA5E9 0%, #2563EB 100%); color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35);">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h1 class="crm-title" style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
                    Telecalling Reports &amp; Analytics
                </h1>
                <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                    Outbound call volume, connect ratios, handle times, outcome conversion funnel &amp; agent productivity.
                </p>
            </div>
        </div>
    </div>
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('admin.telecalling.reports.export', request()->query()) }}" class="btn-dark-pill" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 8px 16px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-file-csv" style="color: #10B981; font-size: 15px;"></i> Export Call Logs CSV
        </a>
        <a href="{{ route('admin.telecalling.index') }}" class="btn-dark-pill" style="background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%); color: #FFF; padding: 8px 18px; font-weight: 700; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35); display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-phone"></i> Launch Dialer
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 16px 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
    <form method="GET" action="{{ route('admin.telecalling.reports.index') }}" id="telecallingFilterForm" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin: 0;">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 1;">
            <!-- Range Selector -->
            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Period:</label>
                <select name="range" class="form-control-custom" style="padding: 6px 12px; font-size: 12.5px; border-radius: 8px; border: 1px solid #CBD5E1; background: #F8FAFC; color: #0F172A; font-weight: 600; outline: none;" onchange="handleRangeChange(this.value)">
                    <option value="all" {{ $range === 'all' ? 'selected' : '' }}>All Time</option>
                    <option value="today" {{ $range === 'today' ? 'selected' : '' }}>Today</option>
                    <option value="yesterday" {{ $range === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                    <option value="this_week" {{ $range === 'this_week' ? 'selected' : '' }}>This Week</option>
                    <option value="this_month" {{ $range === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="last_month" {{ $range === 'last_month' ? 'selected' : '' }}>Last Month</option>
                    <option value="custom" {{ $range === 'custom' ? 'selected' : '' }}>Custom Date Range</option>
                </select>
            </div>

            <!-- Custom Dates (hidden by default unless custom) -->
            <div id="customDateRangeInputs" style="display: {{ $range === 'custom' ? 'flex' : 'none' }}; align-items: center; gap: 6px;">
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control-custom" style="padding: 5px 10px; font-size: 12px; border-radius: 8px; border: 1px solid #CBD5E1;">
                <span style="color: #94A3B8; font-size: 12px;">to</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control-custom" style="padding: 5px 10px; font-size: 12px; border-radius: 8px; border: 1px solid #CBD5E1;">
            </div>

            <!-- Agent Filter -->
            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Agent:</label>
                <select name="user_id" class="form-control-custom" style="padding: 6px 12px; font-size: 12.5px; border-radius: 8px; border: 1px solid #CBD5E1; background: #F8FAFC; color: #0F172A; font-weight: 600; outline: none;" onchange="this.form.submit()">
                    <option value="all">All Agents</option>
                    @foreach($agents as $ag)
                        <option value="{{ $ag->id }}" {{ (string)$selectedUserId === (string)$ag->id ? 'selected' : '' }}>
                            {{ $ag->name }} ({{ ucwords(str_replace('_', ' ', $ag->role)) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Outcome Filter -->
            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Outcome:</label>
                <select name="outcome" class="form-control-custom" style="padding: 6px 12px; font-size: 12.5px; border-radius: 8px; border: 1px solid #CBD5E1; background: #F8FAFC; color: #0F172A; font-weight: 600; outline: none;" onchange="this.form.submit()">
                    <option value="all">All Outcomes</option>
                    @foreach($outcomeConfig as $code => $cfg)
                        <option value="{{ $code }}" {{ $selectedOutcome === $code ? 'selected' : '' }}>
                            {{ $cfg['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="submit" class="btn-dark-pill" style="background: #0F172A; color: #FFF; padding: 7px 16px; font-size: 12.5px; border-radius: 8px;">
                <i class="fa-solid fa-filter" style="margin-right: 4px;"></i> Filter
            </button>
            @if(request()->hasAny(['range', 'user_id', 'outcome', 'start_date', 'end_date']))
            <a href="{{ route('admin.telecalling.reports.index') }}" class="btn-dark-pill" style="background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; padding: 7px 14px; font-size: 12.5px; border-radius: 8px;">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- 5 High-Impact KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <!-- 1. Total Calls Attempted -->
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-phone-volume"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Calls Made</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ number_format($totalCalls) }}</div>
                <div style="font-size: 11px; color: #6366F1; font-weight: 600;">Outbound Call Volume</div>
            </div>
        </div>
    </div>

    <!-- 2. Connected & Engaged -->
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Connected Calls</div>
                <div style="font-size: 22px; font-weight: 800; color: #10B981;">{{ number_format($connectedCalls) }}</div>
                <div style="font-size: 11px; color: #10B981; font-weight: 700;">{{ $connectRate }}% Connect Rate</div>
            </div>
        </div>
    </div>

    <!-- 3. Interested & Conversions -->
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Hot &amp; Conversions</div>
                <div style="font-size: 22px; font-weight: 800; color: #D97706;">{{ number_format($interestedCalls) }}</div>
                <div style="font-size: 11px; color: #D97706; font-weight: 700;">{{ $conversionRate }}% Conversion Rate</div>
            </div>
        </div>
    </div>

    <!-- 4. Total Talk Time -->
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-stopwatch"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Talk Time</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalTalkFormatted }}</div>
                <div style="font-size: 11px; color: #64748B;">AHT: {{ $avgTalkFormatted }} / call</div>
            </div>
        </div>
    </div>

    <!-- 5. Scheduled Follow-ups -->
    <div class="crm-kpi-card" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(139, 92, 246, 0.12); color: #8B5CF6; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-regular fa-calendar-check"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Follow-ups Booked</div>
                <div style="font-size: 22px; font-weight: 800; color: #8B5CF6;">{{ number_format($scheduledFollowUps) }}</div>
                <div style="font-size: 11px; color: #8B5CF6;">Scheduled Pipeline</div>
            </div>
        </div>
    </div>
</div>

<!-- 2-Column Analytics Grid: Outcome Share & Agent Leaderboard -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
    <!-- Left: Call Outcome Breakdown -->
    <div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-chart-pie" style="color: #6366F1;"></i> Call Outcome Share Distribution
            </h3>
            <span style="font-size: 11px; font-weight: 700; color: #64748B; background: #F1F5F9; padding: 3px 8px; border-radius: 9999px;">
                {{ count($outcomeStats) }} Categories
            </span>
        </div>

        @if(empty($outcomeStats))
            <div style="text-align: center; padding: 36px 20px; color: #94A3B8;">
                <i class="fa-solid fa-phone-slash" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                No call log records found for the selected filter.
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach($outcomeStats as $out)
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px; font-size: 12.5px;">
                        <span style="font-weight: 700; color: #334155; display: flex; align-items: center; gap: 7px;">
                            <i class="{{ $out['icon'] }}" style="color: {{ $out['color'] }}; font-size: 13px; width: 14px;"></i>
                            <span>{{ $out['label'] }}</span>
                        </span>
                        <span style="font-weight: 800; color: #0F172A;">
                            {{ $out['count'] }} <span style="font-weight: 600; color: #64748B; font-size: 11px;">({{ $out['percent'] }}%)</span>
                        </span>
                    </div>
                    <div style="height: 7px; background: #F1F5F9; border-radius: 9999px; overflow: hidden;">
                        <div style="width: {{ $out['percent'] }}%; height: 100%; background: {{ $out['color'] }}; border-radius: 9999px; transition: width 0.4s ease;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Right: Agent Performance Leaderboard -->
    <div class="glass-panel" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-trophy" style="color: #F59E0B;"></i> Agent Calling Leaderboard
            </h3>
            <span style="font-size: 11px; font-weight: 700; color: #64748B; background: #F1F5F9; padding: 3px 8px; border-radius: 9999px;">
                {{ count($agentStats) }} Active Callers
            </span>
        </div>

        @if($agentStats->isEmpty())
            <div style="text-align: center; padding: 36px 20px; color: #94A3B8;">
                <i class="fa-solid fa-user-xmark" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                No caller activity recorded for this period.
            </div>
        @else
            <div class="table-responsive-wrapper">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #E2E8F0; color: #64748B; font-size: 11px; text-transform: uppercase;">
                            <th style="padding: 8px 0; text-align: left;">Agent / Caller</th>
                            <th style="padding: 8px 0; text-align: center;">Calls</th>
                            <th style="padding: 8px 0; text-align: center;">Connected</th>
                            <th style="padding: 8px 0; text-align: center;">Interested</th>
                            <th style="padding: 8px 0; text-align: right;">Conv. Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agentStats as $astat)
                        <tr style="border-bottom: 1px solid #F8FAFC; font-size: 12.5px;">
                            <td style="padding: 10px 0; font-weight: 700; color: #0F172A;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 28px; height: 28px; border-radius: 50%; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px;">
                                        {{ strtoupper(substr($astat['user']?->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="line-height: 1.2;">{{ $astat['user']?->name ?? 'Unknown Agent' }}</div>
                                        <span style="font-size: 10px; color: #64748B;">{{ $astat['talk_time_formatted'] }} talk</span>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 10px 0; text-align: center; font-weight: 800; color: #0F172A;">
                                {{ $astat['calls_count'] }}
                            </td>
                            <td style="padding: 10px 0; text-align: center; font-weight: 700; color: #10B981;">
                                {{ $astat['connected_count'] }}
                            </td>
                            <td style="padding: 10px 0; text-align: center; font-weight: 800; color: #D97706;">
                                {{ $astat['interested_count'] }}
                            </td>
                            <td style="padding: 10px 0; text-align: right; font-weight: 800; color: #6366F1;">
                                {{ $astat['conversion_rate'] }}%
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Primary Call Logs Activity Table -->
<div class="doxa-table-container" style="background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; justify-content: space-between; align-items: center; background: rgba(248, 250, 252, 0.7); flex-wrap: wrap; gap: 12px;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-list-check" style="color: #6366F1;"></i>
            <span>Detailed Call Activity Ledger</span>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE;">
                {{ $callLogs->total() }} Logged Calls
            </span>
        </h3>
        <span style="font-size: 12px; color: #64748B;">Showing page {{ $callLogs->currentPage() }} of {{ $callLogs->lastPage() }}</span>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #E2E8F0; background: #F8FAFC; color: #64748B; font-size: 11px; text-transform: uppercase;">
                    <th style="padding: 12px 16px; text-align: left;">DATE &amp; TIME</th>
                    <th style="padding: 12px 16px; text-align: left;">LEAD / PROSPECT</th>
                    <th style="padding: 12px 16px; text-align: left;">AGENT</th>
                    <th style="padding: 12px 16px; text-align: center;">DURATION</th>
                    <th style="padding: 12px 16px; text-align: left;">OUTCOME</th>
                    <th style="padding: 12px 16px; text-align: left;">CALL NOTES</th>
                    <th style="padding: 12px 16px; text-align: center;">AUDIO</th>
                </tr>
            </thead>
            <tbody>
                @forelse($callLogs as $call)
                @php
                    $mins = floor(($call->duration_seconds ?? 0) / 60);
                    $secs = ($call->duration_seconds ?? 0) % 60;
                    $durationFmt = sprintf('%02d:%02d', $mins, $secs);

                    $cfg = $outcomeConfig[$call->outcome] ?? [
                        'label' => ucwords(str_replace('_', ' ', strtolower($call->outcome))),
                        'color' => '#64748B',
                        'bg'    => '#F8FAFC',
                        'icon'  => 'fa-solid fa-phone'
                    ];
                @endphp
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                    <!-- Date & Time -->
                    <td style="padding: 12px 16px; white-space: nowrap;">
                        <div style="font-weight: 700; color: #0F172A;">
                            {{ $call->start_time ? $call->start_time->format('d M Y') : ($call->created_at ? $call->created_at->format('d M Y') : 'N/A') }}
                        </div>
                        <div style="font-size: 11px; color: #64748B;">
                            {{ $call->start_time ? $call->start_time->format('h:i A') : ($call->created_at ? $call->created_at->format('h:i A') : '') }}
                        </div>
                    </td>

                    <!-- Lead / Prospect -->
                    <td style="padding: 12px 16px;">
                        @if($call->lead)
                            <div style="font-weight: 700; color: #0F172A;">
                                <a href="{{ route('admin.leads.show', $call->lead_id) }}" style="color: #0F172A; text-decoration: none;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='#0F172A'">
                                    {{ $call->lead->name }}
                                </a>
                            </div>
                            <div style="font-size: 11.5px; color: #64748B; display: flex; align-items: center; gap: 8px;">
                                <span><i class="fa-solid fa-phone" style="font-size: 10px;"></i> {{ $call->lead->phone }}</span>
                                @if(!empty($call->lead->source))
                                    <span style="font-size: 9.5px; background: #F1F5F9; color: #475569; padding: 1px 6px; border-radius: 4px; font-weight: 600;">{{ $call->lead->source }}</span>
                                @endif
                            </div>
                        @else
                            <span style="color: #94A3B8;">Lead #{{ $call->lead_id }}</span>
                        @endif
                    </td>

                    <!-- Agent -->
                    <td style="padding: 12px 16px; white-space: nowrap;">
                        <div style="font-weight: 600; color: #334155;">{{ $call->user?->name ?? 'Unknown Agent' }}</div>
                        <div style="font-size: 11px; color: #94A3B8;">{{ ucwords(str_replace('_', ' ', $call->user?->role ?? 'Agent')) }}</div>
                    </td>

                    <!-- Duration -->
                    <td style="padding: 12px 16px; text-align: center; white-space: nowrap;">
                        <span class="font-mono" style="font-weight: 700; color: {{ ($call->duration_seconds ?? 0) > 60 ? '#10B981' : '#475569' }};">
                            {{ $durationFmt }}
                        </span>
                    </td>

                    <!-- Outcome Badge -->
                    <td style="padding: 12px 16px; white-space: nowrap;">
                        <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; background: {{ $cfg['bg'] }}; color: {{ $cfg['color'] }}; border: 1px solid {{ $cfg['color'] }}30;">
                            <i class="{{ $cfg['icon'] }}" style="font-size: 11px;"></i>
                            {{ $cfg['label'] }}
                        </span>
                    </td>

                    <!-- Call Notes -->
                    <td style="padding: 12px 16px; max-width: 260px;">
                        @if(!empty($call->call_notes))
                            <div style="font-size: 12px; color: #475569; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $call->call_notes }}">
                                {{ $call->call_notes }}
                            </div>
                        @else
                            <span style="color: #CBD5E1; font-size: 11px; font-style: italic;">No notes recorded</span>
                        @endif
                    </td>

                    <!-- Audio Recording -->
                    <td style="padding: 12px 16px; text-align: center; white-space: nowrap;">
                        @if(!empty($call->recording_file_path))
                            <a href="{{ $call->recording_url }}" target="_blank" class="btn-dark-pill" style="padding: 4px 10px; font-size: 11px; background: #EEF2FF; color: #4F46E5; border: 1px solid #C7D2FE;" title="Listen to Call Audio">
                                <i class="fa-solid fa-play"></i> Play
                            </a>
                        @else
                            <span style="color: #CBD5E1; font-size: 11px;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px 20px; color: #94A3B8;">
                        <i class="fa-solid fa-headset" style="font-size: 32px; display: block; margin-bottom: 10px; opacity: 0.4;"></i>
                        No call activity logs matched your current filters.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($callLogs->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end;">
        {{ $callLogs->links() }}
    </div>
    @endif
</div>

<script>
function handleRangeChange(val) {
    var customInputs = document.getElementById('customDateRangeInputs');
    if (customInputs) {
        if (val === 'custom') {
            customInputs.style.display = 'flex';
        } else {
            customInputs.style.display = 'none';
            document.getElementById('telecallingFilterForm').submit();
        }
    }
}
</script>

<style>
/* Responsive overrides */
@media (max-width: 900px) {
    [style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
html[data-theme="dark"] .glass-panel {
    background: #12161F !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] .crm-kpi-card {
    background: #12161F !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] .doxa-table-container {
    background: #12161F !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] .doxa-table thead tr {
    background: #181D29 !important;
    border-color: #232938 !important;
    color: #94A3B8 !important;
}
html[data-theme="dark"] .doxa-table tbody tr {
    border-color: #232938 !important;
}
html[data-theme="dark"] .doxa-table tbody td {
    color: #E2E8F0 !important;
}
html[data-theme="dark"] .form-control-custom {
    background: #181D29 !important;
    border-color: #2D3448 !important;
    color: #E2E8F0 !important;
}
</style>

@endsection
