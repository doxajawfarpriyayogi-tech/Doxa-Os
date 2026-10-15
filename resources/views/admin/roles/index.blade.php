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
                @php
                    $rolePermissionsList = $role->permissions->map(function($p) {
                        return ['name' => $p->name, 'module' => $p->module ?? 'General'];
                    })->values();

                    $roleData = [
                        'id'             => $role->id,
                        'name'           => $role->name,
                        'slug'           => $role->slug,
                        'description'    => $role->description ?? 'No specific role description provided.',
                        'team_name'      => $role->team->name ?? 'All Teams / Global',
                        'is_system'      => (bool)$role->is_system_role,
                        'status'         => $role->status ?? ($role->is_active ? 'active' : 'inactive'),
                        'permissions_count' => $role->permissions_count,
                        'users_count'    => $role->users_count,
                        'permissions'    => $rolePermissionsList,
                        'edit_url'       => route('admin.roles.edit', $role),
                        'assign_url'     => route('admin.roles.users', $role),
                        'delete_url'     => route('admin.roles.destroy', $role),
                        'is_root_admin'  => $role->slug === 'super-admin',
                    ];
                @endphp
                <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Role Name & Slug -->
                    <td data-col="role" style="padding: 16px 24px;">
                        <div>
                            <a href="javascript:void(0)" onclick="openViewRoleModal({{ json_encode($roleData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view role details for {{ $role->name }}">
                                <span>{{ $role->name }}</span>
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; opacity: 0.65;"></i>
                            </a>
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
                        @if($role->is_system_role)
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
                        <div style="display: inline-flex; align-items: center; gap: 7px;">
                            <!-- View Role Details -->
                            <button type="button" onclick="openViewRoleModal({{ json_encode($roleData) }})" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="View Role Details" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                                <i class="fa-solid fa-eye" style="font-size: 12px;"></i>
                            </button>

                            <!-- Edit Role -->
                            <a href="{{ route('admin.roles.edit', $role) }}" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.15s ease;" title="Edit Role" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                                <i class="fa-solid fa-pen-to-square" style="font-size: 12px;"></i>
                            </a>

                            <!-- Assign Users -->
                            <a href="{{ route('admin.roles.users', $role) }}" style="width: 32px; height: 32px; border-radius: 8px; background: #DCFCE7; border: 1px solid #BBF7D0; color: #16A34A; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.15s ease;" title="Assign Staff Users" onmouseover="this.style.background='#BBF7D0'" onmouseout="this.style.background='#DCFCE7'">
                                <i class="fa-solid fa-user-plus" style="font-size: 12px;"></i>
                            </a>

                            <!-- Delete Role -->
                            @if($role->slug === 'super-admin')
                                <button type="button" disabled style="width: 32px; height: 32px; border-radius: 8px; background: #F1F5F9; border: 1px solid #E2E8F0; color: #CBD5E1; display: inline-flex; align-items: center; justify-content: center; cursor: not-allowed;" title="Master Super Admin cannot be deleted">
                                    <i class="fa-solid fa-lock" style="font-size: 12px;"></i>
                                </button>
                            @else
                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete the role \'{{ addslashes($role->name) }}\'? Assigned staff will be detached.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="width: 32px; height: 32px; border-radius: 8px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Delete Role" onmouseover="this.style.background='#FCA5A5'; this.style.color='#991B1B'" onmouseout="this.style.background='#FEE2E2'; this.style.color='#DC2626'">
                                        <i class="fa-solid fa-trash-can" style="font-size: 12px;"></i>
                                    </button>
                                </form>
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

<!-- Modal: Single Role View (Details) -->
<div id="viewRoleModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; width: 100%; max-width: 580px; box-shadow: 0 24px 48px rgba(0,0,0,0.18); overflow: hidden; border: 1px solid #E2E8F0;">
        <!-- Modal Header -->
        <div style="padding: 20px 24px; background: linear-gradient(135deg, #F8FAFC, #EEF2FF); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="role_modal_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0F172A; margin: 0;">Role Details</h3>
                        <span id="role_modal_status_badge" style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px;">ACTIVE</span>
                        <span id="role_modal_type_badge" style="background: #FEF3C7; color: #D97706; font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px;">SYSTEM</span>
                    </div>
                    <span id="role_modal_slug" style="font-family: monospace; font-size: 11.5px; color: #64748B;">role-slug</span>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('viewRoleModal').style.display='none'" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #64748B; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#F1F5F9'; this.style.color='#0F172A'" onmouseout="this.style.background='#FFFFFF'; this.style.color='#64748B'">&times;</button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 24px; max-height: 70vh; overflow-y: auto;">
            <!-- Description Box -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 20px;">
                <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                    Role Scope &amp; Responsibilities
                </div>
                <p id="role_modal_desc" style="font-size: 13px; color: #334155; margin: 0; line-height: 1.5;">
                    Description...
                </p>
            </div>

            <!-- Team & User Stats -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; margin-bottom: 4px;">Assigned Department / Team</div>
                    <div id="role_modal_team" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-people-group" style="color: #6366F1;"></i> All Teams / Global
                    </div>
                </div>

                <a id="role_modal_assign_link" href="#" style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 12px; padding: 14px; text-decoration: none; display: block; transition: all 0.15s ease;">
                    <div style="font-size: 11px; font-weight: 800; color: #166534; text-transform: uppercase; margin-bottom: 4px;">Assigned Staff Members</div>
                    <div id="role_modal_users_count" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #15803D;">0 Users</div>
                    <div style="font-size: 11px; color: #166534; font-weight: 600; margin-top: 2px;">Manage / Assign Users &rarr;</div>
                </a>
            </div>

            <!-- Permissions Preview -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 10px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span style="font-size: 11.5px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.05em;">
                        Granted Permissions (<span id="role_modal_perm_count">0</span>)
                    </span>
                    <a id="role_modal_edit_link" href="#" style="font-size: 11.5px; color: #4F46E5; font-weight: 700; text-decoration: none;">Edit Permissions &rarr;</a>
                </div>
                <div id="role_modal_perm_pills" style="display: flex; flex-wrap: wrap; gap: 6px; max-height: 160px; overflow-y: auto; padding-right: 4px;">
                    <!-- Permissions dynamically inserted here -->
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <form id="role_modal_delete_form" method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this role? Assigned staff will be detached.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="role_modal_delete_btn" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;" onmouseover="this.style.background='#FCA5A5'" onmouseout="this.style.background='#FEE2E2'">
                        <i class="fa-solid fa-trash-can"></i> Delete Role
                    </button>
                </form>
                <span id="role_modal_locked_msg" style="display: none; font-size: 11px; color: #94A3B8; font-weight: 600;">
                    <i class="fa-solid fa-lock"></i> Master Super Admin is protected
                </span>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="document.getElementById('viewRoleModal').style.display='none'" style="background: #FFFFFF; color: #475569; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Close
                </button>
                <a id="role_modal_footer_edit_btn" href="#" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 8px; padding: 8px 18px; font-size: 12.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Role
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openViewRoleModal(data) {
    document.getElementById('role_modal_name').innerText = data.name || 'Role Details';
    document.getElementById('role_modal_slug').innerText = data.slug || '';
    document.getElementById('role_modal_desc').innerText = data.description || 'No description provided.';
    document.getElementById('role_modal_team').innerText = data.team_name || 'All Teams / Global';
    document.getElementById('role_modal_users_count').innerText = (data.users_count || 0) + ' Users Assigned';
    document.getElementById('role_modal_perm_count').innerText = data.permissions_count || 0;

    // Badges
    const statusBadge = document.getElementById('role_modal_status_badge');
    if (data.status === 'active') {
        statusBadge.innerText = 'ACTIVE';
        statusBadge.style.background = '#DCFCE7';
        statusBadge.style.color = '#15803D';
    } else {
        statusBadge.innerText = 'INACTIVE';
        statusBadge.style.background = '#FEE2E2';
        statusBadge.style.color = '#DC2626';
    }

    const typeBadge = document.getElementById('role_modal_type_badge');
    if (data.is_system) {
        typeBadge.innerText = 'SYSTEM';
        typeBadge.style.background = '#FEF3C7';
        typeBadge.style.color = '#D97706';
    } else {
        typeBadge.innerText = 'CUSTOM';
        typeBadge.style.background = '#F1F5F9';
        typeBadge.style.color = '#64748B';
    }

    // Links
    document.getElementById('role_modal_assign_link').href = data.assign_url || '#';
    document.getElementById('role_modal_edit_link').href = data.edit_url || '#';
    document.getElementById('role_modal_footer_edit_btn').href = data.edit_url || '#';

    // Permissions List
    const permContainer = document.getElementById('role_modal_perm_pills');
    permContainer.innerHTML = '';
    if (data.permissions && data.permissions.length > 0) {
        data.permissions.forEach(function(perm) {
            const pill = document.createElement('span');
            pill.style.cssText = 'background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;';
            pill.innerHTML = '<i class="fa-solid fa-check" style="font-size: 9px; color: #4F46E5;"></i> ' + (perm.name || perm);
            permContainer.appendChild(pill);
        });
    } else {
        permContainer.innerHTML = '<span style="font-size: 12px; color: #94A3B8; font-style: italic;">No specific permissions assigned to this role yet.</span>';
    }

    // Delete Button / Form
    const delForm = document.getElementById('role_modal_delete_form');
    const lockedMsg = document.getElementById('role_modal_locked_msg');
    if (data.is_root_admin) {
        delForm.style.display = 'none';
        lockedMsg.style.display = 'inline-flex';
    } else {
        delForm.style.display = 'inline';
        delForm.action = data.delete_url || '';
        lockedMsg.style.display = 'none';
    }

    document.getElementById('viewRoleModal').style.display = 'flex';
}
</script>
@endsection
