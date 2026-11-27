@extends('layouts.admin')

@section('title', 'Client Support Tickets')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF;">
            <i class="fa-solid fa-headset"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Client Support &amp; Maintenance Tickets</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.tickets.create') }}" class="btn-form-submit" style="text-decoration: none !important;">
            <i class="fa-solid fa-plus"></i> Raise Support Ticket
        </a>
    </div>
</div>

<!-- 3 Top Metric Cards -->
<div class="crm-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 20px;">
    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-blue">
            <i class="fa-solid fa-ticket"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Open Tickets</div>
            <div class="kpi-info-value" style="color: #2563EB;">{{ $openCount }}</div>
            <div class="kpi-info-sub">Active support queue</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-red">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Urgent SLA Tickets</div>
            <div class="kpi-info-value" style="color: #EF4444;">{{ $urgentCount }}</div>
            <div class="kpi-info-sub">High priority response</div>
        </div>
    </div>

    <div class="crm-kpi-card">
        <div class="kpi-avatar-box kpi-avatar-green">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="kpi-info-box">
            <div class="kpi-info-label">Resolved Tickets</div>
            <div class="kpi-info-value" style="color: #10B981;">{{ $resolvedCount }}</div>
            <div class="kpi-info-sub">Client closed</div>
        </div>
    </div>
</div>

<!-- Filter Toolbar -->
<div class="crm-filter-toolbar">
    <form method="GET" action="{{ route('admin.tickets.index') }}" style="display: flex; gap: 10px; width: 100%; align-items: center;">
        <div class="filter-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ticket #, subject...">
        </div>

        <select name="category" class="filter-select">
            <option value="">All Categories</option>
            <option value="bug" {{ request('category') == 'bug' ? 'selected' : '' }}>Bug / Error</option>
            <option value="change_request" {{ request('category') == 'change_request' ? 'selected' : '' }}>Change Request</option>
            <option value="server_issue" {{ request('category') == 'server_issue' ? 'selected' : '' }}>Server / Cloud Issue</option>
            <option value="payment" {{ request('category') == 'payment' ? 'selected' : '' }}>Payment Inquiry</option>
            <option value="question" {{ request('category') == 'question' ? 'selected' : '' }}>General Question</option>
        </select>

        <select name="priority" class="filter-select">
            <option value="">All Priorities</option>
            <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
        </select>

        <select name="status" class="filter-select">
            <option value="">All Statuses</option>
            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="waiting_client" {{ request('status') == 'waiting_client' ? 'selected' : '' }}>Waiting Client</option>
            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
        </select>

        <button type="submit" class="btn-form-cancel">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'category', 'priority', 'status']))
        <a href="{{ route('admin.tickets.index') }}" class="btn-table-reset" style="text-decoration: none;" title="Reset filters">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif

        <!-- Manage Columns Dropdown -->
        <div class="manage-cols-dropdown-wrap" data-table-id="tickets-table" style="flex-shrink: 0;">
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
                        <input type="checkbox" data-col="ticket_num" checked>
                        <span>Ticket #</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="subject" checked>
                        <span>Subject &amp; Client</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="category" checked>
                        <span>Category</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="priority" checked>
                        <span>Priority</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="sla" checked>
                        <span>SLA Due</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="assignee" checked>
                        <span>Assignee</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="status" checked>
                        <span>Status</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="actions" checked>
                        <span>Action</span>
                    </label>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Tickets Table -->
<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="tickets-table">
            <thead>
                <tr>
                    <th data-col="ticket_num">Ticket #</th>
                    <th data-col="subject">Subject &amp; Client</th>
                    <th data-col="category">Category</th>
                    <th data-col="priority">Priority</th>
                    <th data-col="sla">SLA Due</th>
                    <th data-col="assignee">Assignee</th>
                    <th data-col="status">Status</th>
                    <th data-col="actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $t)
                @php
                    $isSlaOverdue = $t->sla_due_at && $t->sla_due_at->isPast() && !in_array($t->status, ['resolved', 'closed']);
                @endphp
                <tr>
                    <td data-col="ticket_num" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #4F46E5;">
                        <a href="{{ route('admin.tickets.show', $t) }}" style="color: inherit; text-decoration: none;">
                            #{{ $t->ticket_number }}
                        </a>
                    </td>
                    <td data-col="subject">
                        <a href="{{ route('admin.tickets.show', $t) }}" class="table-user-name">
                            {{ $t->subject }}
                        </a>
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">
                            Client: <strong style="color: #2563EB;">{{ $t->client->name ?? 'Direct' }}</strong>
                            @if($t->project) • Project: {{ $t->project->name }} @endif
                        </div>
                    </td>
                    <td data-col="category">
                        <span class="stage-pill-custom">{{ strtoupper(str_replace('_', ' ', $t->category)) }}</span>
                    </td>
                    <td data-col="priority">
                        @if($t->priority === 'urgent') <span class="temp-pill-hot">URGENT</span>
                        @elseif($t->priority === 'high') <span class="temp-pill-warm">HIGH</span>
                        @else <span class="stage-pill-custom">{{ strtoupper($t->priority) }}</span> @endif
                    </td>
                    <td data-col="sla" style="font-family: 'JetBrains Mono', monospace; font-size: 12px;">
                        @if($t->sla_due_at)
                            <span style="color: {{ $isSlaOverdue ? '#EF4444; font-weight: 800;' : '#64748B;' }}">
                                <i class="fa-regular fa-clock mr-1"></i> {{ $t->sla_due_at->diffForHumans() }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td data-col="assignee" style="color: #10B981; font-weight: 600;">
                        <i class="fa-solid fa-user-tie mr-1"></i> {{ $t->assignee->name ?? 'Unassigned' }}
                    </td>
                    <td data-col="status">
                        @if($t->status === 'resolved' || $t->status === 'closed')
                            <span class="table-source-pill source-whatsapp">{{ strtoupper($t->status) }}</span>
                        @elseif($t->status === 'in_progress')
                            <span class="stage-pill-custom">IN PROGRESS</span>
                        @else
                            <span class="temp-pill-warm">OPEN</span>
                        @endif
                    </td>
                    <td data-col="actions" style="text-align: right;">
                        <div class="table-actions-cell" style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px;">
                            <!-- Edit/Manage Button -->
                            <a href="{{ route('admin.tickets.show', $t) }}" class="btn-table-action" title="Manage / Reply Ticket">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <!-- Delete Button -->
                            <form method="POST" action="{{ route('admin.tickets.destroy', $t) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete ticket #{{ $t->ticket_number }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Ticket" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No support tickets in queue.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($tickets, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $tickets->links() }}
</div>
@endif
@endsection
