@extends('layouts.admin')

@section('title', 'Zero-Trust Immutable Audit Trail')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #FEF2F2; color: #EF4444; border-color: #FEE2E2;">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Zero-Trust Immutable Audit Trail</h1>
        </div>
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.audit-trails.index') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" placeholder="Search by staff user, action, IP..." value="{{ request('search') }}">
        </div>

        @if(isset($availableActions) && count($availableActions) > 0)
        <select name="action" class="table-filter-select">
            <option value="">All Actions</option>
            @foreach($availableActions as $key => $label)
                <option value="{{ $key }}" {{ request('action') == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @endif

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'action']))
        <a href="{{ route('admin.audit-trails.index') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>

    <!-- Column Visibility / Adjust Button -->
    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="audit-table">
            <button type="button" class="btn-manage-cols">
                <i class="fa-solid fa-sliders"></i> Columns <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94A3B8;"></i>
            </button>
            <div class="manage-cols-popover">
                <div class="manage-cols-header">
                    <span class="manage-cols-title">Adjust Columns</span>
                    <button type="button" class="btn-reset-cols">Reset</button>
                </div>
                <div class="manage-cols-list">
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="timestamp" checked>
                        <span>Timestamp</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="user" checked>
                        <span>Staff User</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="action" checked>
                        <span>Action</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="target" checked>
                        <span>Target Model / ID</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="ip" checked>
                        <span>IP Address &amp; Client</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="diff" checked>
                        <span>Changes Diff</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="doxa-table-container">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-list-timeline" style="color: #EF4444;"></i> System Event Stream &amp; State Diffs
        </h3>
    </div>

    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="audit-table">
            <thead>
                <tr>
                    <th data-col="timestamp">Timestamp</th>
                    <th data-col="user">Staff User</th>
                    <th data-col="action">Action</th>
                    <th data-col="target">Target Model / ID</th>
                    <th data-col="ip">IP Address &amp; Client</th>
                    <th data-col="diff">Changes Diff (JSON)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditTrails as $audit)
                <tr>
                    <td data-col="timestamp" class="font-mono" style="font-size: 12px; color: #475569;">
                        {{ $audit->created_at }}
                    </td>
                    <td data-col="user">
                        <strong style="color: #0F172A;">{{ $audit->user->name ?? 'System Automated' }}</strong>
                        <div style="font-size: 11px; color: #64748B;">{{ $audit->user->email ?? 'Cron Job / Webhook' }}</div>
                    </td>
                    <td data-col="action">
                        <span class="badge-pill {{ $audit->formatted_action['class'] }}">
                            {{ $audit->formatted_action['label'] }}
                        </span>
                    </td>
                    <td data-col="target">
                        <div class="font-mono" style="font-size: 12px; font-weight: 600; color: #1E293B;">
                            {{ $audit->formatted_target['model'] }}
                            @if(!empty($audit->formatted_target['id']))
                                <span style="color: #6366F1;">{{ $audit->formatted_target['id'] }}</span>
                            @endif
                        </div>
                    </td>
                    <td data-col="ip">
                        <div class="font-mono" style="font-size: 12px; color: #475569;">{{ $audit->ip_address ?? '127.0.0.1' }}</div>
                        <div style="font-size: 10.5px; color: #94A3B8; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $audit->user_agent }}
                        </div>
                    </td>
                    <td data-col="diff">
                        @if($audit->new_values || $audit->old_values)
                        <details style="font-size: 11px; font-family: 'JetBrains Mono', monospace;">
                            <summary style="cursor: pointer; color: #4F46E5; font-weight: 600;">Inspect Payload</summary>
                            <pre style="background: #0F172A; color: #10B981; padding: 10px; border-radius: 8px; max-width: 320px; overflow-x: auto; margin-top: 6px; font-size: 11px; line-height: 1.4;">{{ json_encode(['old' => $audit->old_values, 'new' => $audit->new_values], JSON_PRETTY_PRINT) }}</pre>
                        </details>
                        @else
                        <span style="color: #94A3B8; font-size: 11.5px;">No payload delta</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No audit records found in stream.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside Table Container & Left-Aligned -->
@if(method_exists($auditTrails, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $auditTrails->links() }}
</div>
@endif
@endsection
