@extends('layouts.admin')

@section('title', 'Projects & Milestones')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF;">
            <i class="fa-solid fa-folder-tree"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Project Lifecycle &amp; Milestones</h1>
        </div>
    </div>
    @if(!Auth::user()->isStaff() && !Auth::user()->isIntern())
    <div class="form-header-actions">
        <a href="{{ route('admin.projects.create') }}" class="btn-form-submit" style="text-decoration: none !important;">
            <i class="fa-solid fa-plus"></i> New Project
        </a>
    </div>
    @endif
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.projects.index') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ request('search') }}" placeholder="Search by project name or client...">
        </div>

        <select name="status" class="table-filter-select">
            <option value="">All Statuses</option>
            <option value="NOT_STARTED" {{ request('status') == 'NOT_STARTED' ? 'selected' : '' }}>Not Started</option>
            <option value="IN_PROGRESS" {{ request('status') == 'IN_PROGRESS' ? 'selected' : '' }}>In Progress</option>
            <option value="ON_HOLD" {{ request('status') == 'ON_HOLD' ? 'selected' : '' }}>On Hold</option>
            <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>Completed</option>
            <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.projects.index') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>

    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="projects-table">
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
                        <input type="checkbox" data-col="project" checked>
                        <span>Project Name</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="client" checked>
                        <span>Client</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="start_date" checked>
                        <span>Start Date</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="deadline" checked>
                        <span>Deadline</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="progress" checked>
                        <span>Progress</span>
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
    </div>
</form>

<div class="doxa-table-container">
    <div class="table-responsive-wrapper">
        <table class="doxa-table" id="projects-table">
            <thead>
                <tr>
                    <th data-col="project">Project Name</th>
                    <th data-col="client">Client</th>
                    <th data-col="start_date">Start Date</th>
                    <th data-col="deadline">Delivery Deadline</th>
                    <th data-col="progress">Progress</th>
                    <th data-col="status">Status</th>
                    <th data-col="actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $prj)
                @php
                    $initials = strtoupper(substr($prj->name, 0, 2));
                @endphp
                <tr>
                    <td data-col="project">
                        <div class="table-user-cell">
                            <div class="table-user-avatar avatar-purple-soft">
                                {{ $initials }}
                            </div>
                            <div class="table-user-meta">
                                <a href="{{ route('admin.projects.show', $prj) }}" class="table-user-name">{{ $prj->name }}</a>
                            </div>
                        </div>
                    </td>
                    <td data-col="client" style="font-weight: 600; color: #334155;">
                        {{ $prj->client->name }}
                    </td>
                    <td data-col="start_date" style="font-family: 'JetBrains Mono', monospace; color: #475569;">
                        {{ $prj->start_date }}
                    </td>
                    <td data-col="deadline" style="font-family: 'JetBrains Mono', monospace; color: #475569;">
                        {{ $prj->deadline }}
                    </td>
                    <td data-col="progress">
                        <div style="background: #F1F5F9; border-radius: 999px; height: 8px; width: 140px; overflow: hidden; margin-bottom: 4px;">
                            <div style="background: linear-gradient(90deg, #6366F1, #8B5CF6); width: {{ $prj->progress_percent }}%; height: 100%; border-radius: 999px;"></div>
                        </div>
                        <span style="font-size: 11.5px; font-weight: 600; color: #64748B;">{{ $prj->progress_percent }}% Completed</span>
                    </td>
                    <td data-col="status">
                        <span class="stage-pill-custom">{{ $prj->status }}</span>
                    </td>
                    <td data-col="actions">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 6px;">
                            <a href="{{ route('admin.projects.show', $prj) }}" class="btn-table-action" title="View Project &amp; Kanban Board">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.projects.show', $prj) }}" class="btn-table-action" title="Edit Project">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $prj) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete project \'{{ addslashes($prj->name) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Project" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No projects created yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($projects, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $projects->links() }}
</div>
@endif
@endsection
