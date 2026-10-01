@extends('layouts.admin')

@section('title', 'Role Management & RBAC')

@section('content')
<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Role &amp; Permission Management</h1>
                <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px; letter-spacing: 0.5px;">RBAC MATRIX</span>
            </div>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 10px;">
        @if(auth()->user()->hasPermission('team.assign-head') || auth()->user()->isSuperAdmin())
        <a href="{{ route('admin.team-heads.index') }}" style="background: #FFFFFF; color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s ease;">
            <i class="fa-solid fa-user-tie" style="color: #6366F1;"></i> Team Heads
        </a>
        @endif

        @if(auth()->user()->hasPermission('role.create'))
        <a href="{{ route('admin.roles.create') }}" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3); transition: all 0.2s ease;">
            <i class="fa-solid fa-plus"></i> Create Role
        </a>
        @endif
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.roles.index') }}" class="doxa-table-toolbar">
    <div class="table-toolbar-left">
        <!-- Search Input -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ $search ?? '' }}" placeholder="Search by role name or slug...">
        </div>

        <!-- Team Filter -->
        <select name="team_id" class="table-filter-select">
            <option value="">All Teams ({{ $teams->count() }})</option>
            @foreach($teams as $t)
                <option value="{{ $t->id }}" {{ (isset($teamId) && $teamId == $t->id) ? 'selected' : '' }}>
                    {{ $t->name }}
                </option>
            @endforeach
        </select>

        <!-- Status Filter -->
        <select name="status" class="table-filter-select">
            <option value="">All Statuses</option>
            <option value="active" {{ (isset($status) && $status === 'active') ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ (isset($status) && $status === 'inactive') ? 'selected' : '' }}>Inactive</option>
        </select>

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if($search || $teamId || $status)
        <a href="{{ route('admin.roles.index') }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
    </div>

    <!-- Column Visibility / Adjust Button -->
    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="roles-table">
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
                        <input type="checkbox" data-col="role" checked>
                        <span>Role Name</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="team" checked>
                        <span>Team</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="permissions" checked>
                        <span>Permissions</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="users" checked>
                        <span>Users</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="type" checked>
                        <span>Role Type</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="status" checked>
                        <span>Status</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="actions" checked>
                        <span>Actions</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Roles Table Card -->
<div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); overflow: hidden; margin-bottom: 24px;">
    <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-user-shield" style="color: #6366F1; font-size: 16px;"></i>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                Configured System Roles
            </h3>
        </div>
        <span style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
            {{ $roles->total() }} Roles Registered
        </span>
    </div>

    <div style="overflow-x: auto;">
        <table class="doxa-table" id="roles-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                    <th data-col="role" style="padding: 14px 24px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">ROLE NAME &amp; SLUG</th>
                    <th data-col="team" style="padding: 14px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">ASSIGNED TEAM</th>
                    <th data-col="permissions" style="padding: 14px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">PERMISSIONS</th>
                    <th data-col="users" style="padding: 14px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">USERS</th>
                    <th data-col="type" style="padding: 14px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">ROLE TYPE</th>
                    <th data-col="status" style="padding: 14px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">STATUS</th>
                    <th data-col="actions" style="padding: 14px 24px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Role Name & Slug -->
                    <td data-col="role" style="padding: 16px 24px;">
                        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A;">
                            {{ $role->name }}
                        </div>
                        <div style="font-family: monospace; font-size: 11.5px; color: #64748B; margin-top: 2px;">
                            {{ $role->slug }}
                        </div>
                        @if($role->description)
                        <div style="font-size: 12px; color: #94A3B8; margin-top: 4px; max-width: 320px; line-height: 1.3;">
                            {{ Str::limit($role->description, 60) }}
                        </div>
                        @endif
                    </td>

                    <!-- Assigned Team -->
                    <td data-col="team" style="padding: 16px 20px;">
                        @if($role->team)
                        <span style="background: #F1F5F9; color: #334155; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-people-group" style="color: #6366F1; font-size: 11px;"></i>
                            {{ $role->team->name }}
                        </span>
                        @else
                        <span style="font-size: 12px; color: #94A3B8; font-style: italic;">All Teams / Global</span>
                        @endif
                    </td>

                    <!-- Permission Count -->
                    <td data-col="permissions" style="padding: 16px 20px; text-align: center;">
                        <span style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                            {{ $role->permissions_count }}
                        </span>
                    </td>

                    <!-- Users Count -->
                    <td data-col="users" style="padding: 16px 20px; text-align: center;">
                        <span style="background: #F8FAFC; border: 1px solid #E2E8F0; color: #475569; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 6px;">
                            {{ $role->users_count }}
                        </span>
                    </td>

                    <!-- Role Type / Scope -->
                    <td data-col="type" style="padding: 16px 20px; text-align: center;">
                        @if($role->is_system)
                        <span style="background: #FEF3C7; color: #D97706; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
                            System
                        </span>
                        @else
                        <span style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
                            Custom
                        </span>
                        @endif
                    </td>

                    <!-- Status -->
                    <td data-col="status" style="padding: 16px 20px; text-align: center;">
                        @if($role->is_system_role)
                            <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px;" title="System Role is always Active">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #16A34A;"></span> Active
                            </span>
                        @else
                            <form method="POST" action="{{ route('admin.roles.toggleStatus', $role) }}" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                                    @if($role->status === 'active' || $role->is_active)
                                    <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #16A34A;"></span> Active
                                    </span>
                                    @else
                                    <span style="background: #FEE2E2; color: #DC2626; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #DC2626;"></span> Inactive
                                    </span>
                                    @endif
                                </button>
                            </form>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td data-col="actions" style="padding: 16px 24px; text-align: right;">
                        <div style="display: inline-flex; align-items: center; gap: 8px;">
                            <a href="{{ route('admin.roles.edit', $role) }}" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="Edit Role">
                                <i class="fa-solid fa-pen-to-square" style="font-size: 12px;"></i>
                            </a>

                            <a href="{{ route('admin.roles.users', $role) }}" style="width: 32px; height: 32px; border-radius: 8px; background: #DCFCE7; border: 1px solid #BBF7D0; color: #16A34A; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="Assign Staff Users">
                                <i class="fa-solid fa-user-plus" style="font-size: 12px;"></i>
                            </a>

                            @if(auth()->user()->hasPermission('role.delete'))
                                @if(!$role->is_system_role)
                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete the role \'{{ $role->name }}\'? Assigned staff will be detached.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="width: 32px; height: 32px; border-radius: 8px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Delete Role">
                                        <i class="fa-solid fa-trash" style="font-size: 12px;"></i>
                                    </button>
                                </form>
                                @else
                                <button type="button" disabled style="width: 32px; height: 32px; border-radius: 8px; background: #F1F5F9; border: 1px solid #E2E8F0; color: #CBD5E1; display: inline-flex; align-items: center; justify-content: center; cursor: not-allowed;" title="System Role cannot be deleted">
                                    <i class="fa-solid fa-lock" style="font-size: 12px;"></i>
                                </button>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 48px; text-align: center; color: #64748B;">
                        <i class="fa-solid fa-shield-halved" style="font-size: 36px; color: #CBD5E1; margin-bottom: 12px;"></i>
                        <p style="font-size: 14px; font-weight: 600; margin: 0;">No roles found matching criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside Container -->
@if(isset($roles) && method_exists($roles, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $roles->links() }}
</div>
@endif
@endsection
