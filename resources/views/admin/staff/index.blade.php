@extends('layouts.admin')

@section('title', $type === 'intern' ? 'Interns Directory' : 'Staff Directory')

@section('content')
<style>
/* ========================================================
   STAFF DIRECTORY - RESPONSIVE LIGHT & DARK THEME ENGINE
   ======================================================== */
.staff-table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
}
.table-container-header {
    border-bottom: 1px solid #F1F5F9;
    background: #FFFFFF;
}
.table-title-main {
    color: #0F172A;
}
.table-count-badge {
    background: #EEF2FF;
    color: #4F46E5;
}
.staff-thead-tr {
    background: #F8FAFC;
    border-bottom: 1px solid #F1F5F9;
}
.staff-table-row {
    border-bottom: 1px solid #F8FAFC;
    transition: background 0.15s ease;
}
.staff-table-row:hover {
    background: #F8FAFC;
}
.staff-avatar-orb {
    background: linear-gradient(135deg, #EEF2FF, #E0E7FF);
    border: 1px solid #C7D2FE;
    color: #4F46E5;
}
.staff-name-link {
    color: #2563EB;
}
.staff-name-link:hover {
    color: #1D4ED8;
    text-decoration: underline;
}
.staff-emp-code {
    background: #F1F5F9;
    color: #475569;
}
.staff-dept-title {
    color: #1E293B;
}
.staff-meta-sub {
    color: #64748B;
}
.staff-team-badge {
    background: #F1F5F9;
    color: #334155;
}
.staff-role-badge {
    background: #EEF2FF;
    color: #4F46E5;
}
.staff-role-subtle {
    background: #F8FAFC;
    color: #64748B;
    border: 1px solid #E2E8F0;
}
.staff-mobile-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}

/* ========================================================
   DARK THEME HIGH-CONTRAST OVERRIDES
   ======================================================== */
html[data-theme="dark"] .staff-table-card,
html[data-theme="dark"] .doxa-table-container {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
}
html[data-theme="dark"] .table-container-header {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .table-title-main {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .table-count-badge {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
}
html[data-theme="dark"] .staff-thead-tr,
html[data-theme="dark"] .doxa-table thead tr {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .doxa-table th {
    background: rgba(24, 29, 41, 0.98) !important;
    color: #94A3B8 !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .staff-table-row {
    border-bottom: 1px solid #1E293B !important;
    background: transparent !important;
}
html[data-theme="dark"] .staff-table-row:hover {
    background: rgba(99, 102, 241, 0.08) !important;
}
html[data-theme="dark"] .staff-avatar-orb {
    background: rgba(99, 102, 241, 0.2) !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
    color: #A5B4FC !important;
}
html[data-theme="dark"] .staff-name-link {
    color: #60A5FA !important;
}
html[data-theme="dark"] .staff-name-link:hover {
    color: #93C5FD !important;
}
html[data-theme="dark"] .staff-emp-code {
    background: #1E293B !important;
    color: #CBD5E1 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .staff-dept-title {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .staff-meta-sub {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .staff-team-badge {
    background: #1E293B !important;
    color: #E2E8F0 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .staff-role-badge {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
}
html[data-theme="dark"] .staff-role-subtle {
    background: #1E293B !important;
    color: #94A3B8 !important;
    border: 1px solid #334155 !important;
}
html[data-theme="dark"] .btn-table-action {
    background: #1E293B !important;
    border-color: #334155 !important;
    color: #CBD5E1 !important;
}
html[data-theme="dark"] .btn-table-action:hover {
    background: rgba(99, 102, 241, 0.25) !important;
    border-color: #6366F1 !important;
    color: #A5B4FC !important;
}
html[data-theme="dark"] .staff-mobile-card {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
}
/* Modals in Dark Theme */
html[data-theme="dark"] #addStaffModal > div,
html[data-theme="dark"] #editStaffModal > div,
html[data-theme="dark"] #viewStaffModal > div {
    background: #12161F !important;
    border: 1px solid #232938 !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7) !important;
}
html[data-theme="dark"] #addStaffModal [style*="border-bottom: 1px solid #F1F5F9"],
html[data-theme="dark"] #editStaffModal [style*="border-bottom: 1px solid #F1F5F9"],
html[data-theme="dark"] #viewStaffModal [style*="border-bottom: 1px solid #F1F5F9"] {
    background: #181D29 !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] #addStaffModal h3,
html[data-theme="dark"] #editStaffModal h3,
html[data-theme="dark"] #viewStaffModal h3 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #addStaffModal label,
html[data-theme="dark"] #editStaffModal label {
    color: #CBD5E1 !important;
}
html[data-theme="dark"] #addStaffModal input,
html[data-theme="dark"] #addStaffModal select,
html[data-theme="dark"] #editStaffModal input,
html[data-theme="dark"] #editStaffModal select {
    background: #181D29 !important;
    border: 1px solid #2D3448 !important;
    color: #E8EAED !important;
}
html[data-theme="dark"] #viewStaffModal [style*="background: #F8FAFC"],
html[data-theme="dark"] #viewStaffModal [style*="background:#F8FAFC"] {
    background: #181D29 !important;
    border: 1px solid #232938 !important;
}
html[data-theme="dark"] #viewStaffModal [style*="color: #0F172A"],
html[data-theme="dark"] #viewStaffModal [style*="color:#0F172A"] {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #viewStaffModal [style*="color: #64748B"],
html[data-theme="dark"] #viewStaffModal [style*="color:#64748B"] {
    color: #94A3B8 !important;
}
</style>
<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);">
            <i class="fa-solid {{ $type === 'intern' ? 'fa-graduation-cap' : 'fa-users' }}"></i>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">
                {{ $type === 'intern' ? 'Interns & Trainees' : 'Staff Directory' }}
            </h1>
            <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">
                {{ $users->total() }} MEMBERS
            </span>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 10px;">
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
        <button type="button" onclick="document.getElementById('addStaffModal').style.display='flex'" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 20px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3); transition: all 0.2s ease;">
            <i class="fa-solid fa-plus"></i> {{ $type === 'intern' ? 'Add Intern' : 'Add Staff Member' }}
        </button>
        @endif
    </div>
</div>

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.staff.index') }}" class="doxa-table-toolbar">
    @if($type)
    <input type="hidden" name="type" value="{{ $type }}">
    @endif

    <div class="table-toolbar-left">
        <!-- Search -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ $search ?? '' }}" placeholder="Search by name, email, phone, emp code..." autocomplete="off">
        </div>

        <!-- Department Filter -->
        <select name="department" class="table-filter-select">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept }}" {{ (isset($department) && $department === $dept) ? 'selected' : '' }}>
                    {{ $dept }}
                </option>
            @endforeach
        </select>

        <!-- Team Filter -->
        <select name="team_id" class="table-filter-select">
            <option value="">All Teams</option>
            @foreach($teams as $t)
                <option value="{{ $t->id }}" {{ (isset($teamId) && $teamId == $t->id) ? 'selected' : '' }}>
                    {{ $t->name }}
                </option>
            @endforeach
        </select>

        <div class="table-toolbar-actions" style="display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
            <button type="submit" class="btn-table-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if($search || $department || $teamId)
            <a href="{{ route('admin.staff.index', $type ? ['type' => $type] : []) }}" class="btn-table-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
            @endif
        </div>
    </div>

    <!-- Column Visibility / Adjust Button -->
    <div class="table-toolbar-right">
        <div class="manage-cols-dropdown-wrap" data-table-id="staff-table">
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
                        <input type="checkbox" data-col="member" checked>
                        <span>Staff Member</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="code">
                        <span>Emp Code</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="dept" checked>
                        <span>Department</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="team" checked>
                        <span>Assigned Team</span>
                    </label>
                    <label class="col-checkbox-label">
                        <input type="checkbox" data-col="role">
                        <span>RBAC Role</span>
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

<!-- Staff Table Card -->
<div class="doxa-table-container staff-table-card" style="margin-bottom: 24px; overflow: hidden;">
    <div class="table-container-header" style="padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-id-card" style="color: #6366F1; font-size: 16px;"></i>
            <h3 class="table-title-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; margin: 0;">
                {{ $type === 'intern' ? 'Registered Interns' : 'Staff & Personnel Directory' }}
            </h3>
        </div>
        <span class="table-count-badge" style="font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
            {{ $users->total() }} Records
        </span>
    </div>

    <!-- Table View (With Smooth Horizontal Scroll on any screen) -->
    <div id="staffTableWrapper" class="table-responsive-wrapper staff-desktop-view" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table class="doxa-table" id="staff-table" style="width: 100%; min-width: 860px; border-collapse: collapse; text-align: left;">
            <thead>
                <tr class="staff-thead-tr" style="border-bottom: 1px solid #F1F5F9;">
                    <th data-col="member" style="padding: 12px 14px 12px 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; min-width: 260px;">STAFF MEMBER</th>
                    <th data-col="code" class="col-hidden" style="padding: 12px 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; min-width: 110px;">EMP CODE</th>
                    <th data-col="dept" style="padding: 12px 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; min-width: 220px;">DEPARTMENT &amp; DESIGNATION</th>
                    <th data-col="team" style="padding: 12px 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; min-width: 140px;">ASSIGNED TEAM</th>
                    <th data-col="role" class="col-hidden" style="padding: 12px 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; min-width: 140px;">ASSIGNED RBAC ROLE</th>
                    <th data-col="status" style="padding: 12px 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; min-width: 90px;">STATUS</th>
                    <th data-col="actions" style="padding: 12px 20px 12px 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; min-width: 120px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                @php
                    $staffViewData = [
                        'id'            => $u->id,
                        'name'          => $u->name,
                        'email'         => $u->email,
                        'phone'         => $u->phone,
                        'employee_code' => $u->staffProfile->employee_code ?? ('EMP-' . $u->id),
                        'department'    => $u->staffProfile->department ?? 'General',
                        'designation'   => $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)),
                        'team'          => $u->teams->first()?->name ?? 'None Assigned',
                        'role'          => $u->roles->first()?->name ?? ucwords(str_replace('_', ' ', $u->role)),
                        'is_active'     => (bool)$u->is_active,
                        'created_at'    => $u->created_at ? $u->created_at->format('M d, Y') : 'N/A',
                        'delete_url'    => route('admin.staff.destroy', $u),
                        'edit_data'     => [
                            'id'            => $u->id,
                            'name'          => $u->name,
                            'email'         => $u->email,
                            'phone'         => $u->phone,
                            'department'    => $u->staffProfile->department ?? '',
                            'designation'   => $u->staffProfile->designation ?? '',
                            'employee_code' => $u->staffProfile->employee_code ?? '',
                            'team_id'       => $u->teams->first()?->id ?? '',
                            'role_id'       => $u->roles->first()?->id ?? '',
                            'update_url'    => route('admin.staff.update', $u)
                        ]
                    ];
                @endphp
                <tr class="staff-table-row">
                    <!-- Staff Member Contact -->
                    <td data-col="member" style="padding: 11px 14px 11px 20px; overflow: hidden;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div class="staff-avatar-orb" style="width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; flex-shrink: 0;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="display: flex; align-items: center; gap: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <a href="javascript:void(0)" onclick="openViewStaffModal({{ json_encode($staffViewData) }})" class="staff-name-link" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;" title="Click to view single data for {{ $u->name }}">
                                        <span>{{ $u->name }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.65;"></i>
                                    </a>
                                    <span class="staff-emp-code" style="font-family: monospace; font-size: 10.5px; padding: 1px 6px; border-radius: 4px; flex-shrink: 0;">
                                        {{ $u->staffProfile->employee_code ?? ('EMP-' . $u->id) }}
                                    </span>
                                </div>
                                <div class="staff-meta-sub" style="font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $u->email }} • {{ $u->phone }}">
                                    {{ $u->email }} &bull; {{ $u->phone }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- Emp Code -->
                    <td data-col="code" class="col-hidden" style="padding: 11px 10px;">
                        <span class="staff-emp-code" style="font-family: monospace; font-size: 11px; padding: 2px 7px; border-radius: 5px;">
                            {{ $u->staffProfile->employee_code ?? ('EMP-' . $u->id) }}
                        </span>
                    </td>

                    <!-- Department & Designation -->
                    <td data-col="dept" style="padding: 11px 10px; overflow: hidden;">
                        <div class="staff-dept-title" style="font-size: 12.5px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $u->staffProfile->department ?? 'General' }}">
                            {{ $u->staffProfile->department ?? 'General' }}
                        </div>
                        <div class="staff-meta-sub" style="font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)) }}">
                            {{ $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)) }}
                        </div>
                    </td>

                    <!-- Assigned Team -->
                    <td data-col="team" style="padding: 11px 10px; overflow: hidden;">
                        @php
                            $primaryTeam = $u->teams->first();
                        @endphp
                        @if($primaryTeam)
                        <span class="staff-team-badge" style="font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                            <i class="fa-solid fa-people-group" style="color: #6366F1; font-size: 10px;"></i>
                            {{ $primaryTeam->name }}
                        </span>
                        @else
                        <span style="font-size: 11.5px; color: #94A3B8; font-style: italic;">None</span>
                        @endif
                    </td>

                    <!-- Assigned RBAC Role -->
                    <td data-col="role" class="col-hidden" style="padding: 11px 10px;">
                        @php
                            $primaryRole = $u->roles->first();
                        @endphp
                        @if($primaryRole)
                        <span class="staff-role-badge" style="font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px; white-space: nowrap;">
                            {{ $primaryRole->name }}
                        </span>
                        @else
                        <span class="staff-role-subtle" style="font-size: 10.5px; padding: 2px 7px; border-radius: 5px; white-space: nowrap;">
                            {{ ucwords(str_replace('_', ' ', $u->role)) }}
                        </span>
                        @endif
                    </td>

                    <!-- Status -->
                    <td data-col="status" style="padding: 11px 6px; text-align: center;">
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
                        <form method="POST" action="{{ route('admin.staff.toggleStatus', $u) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                                @if($u->is_active)
                                <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; cursor: pointer; transition: all 0.15s ease; white-space: nowrap;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <span style="width: 5px; height: 5px; border-radius: 50%; background: #16A34A;"></span> Active
                                </span>
                                @else
                                <span style="background: #FEE2E2; color: #DC2626; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; cursor: pointer; transition: all 0.15s ease; white-space: nowrap;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <span style="width: 5px; height: 5px; border-radius: 50%; background: #DC2626;"></span> Inactive
                                </span>
                                @endif
                            </button>
                        </form>
                        @else
                            @if($u->is_active)
                            <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                <span style="width: 5px; height: 5px; border-radius: 50%; background: #16A34A;"></span> Active
                            </span>
                            @else
                            <span style="background: #FEE2E2; color: #DC2626; font-size: 10.5px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                <span style="width: 5px; height: 5px; border-radius: 50%; background: #DC2626;"></span> Inactive
                            </span>
                            @endif
                        @endif
                    </td>

                    <!-- Actions -->
                    <td data-col="actions" style="padding: 11px 20px 11px 10px; text-align: right;">
                        <div class="table-actions-cell" style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px;">
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead())
                                <!-- Edit Button -->
                                <button type="button" onclick="openEditStaffModal({{ json_encode($staffViewData['edit_data']) }})" class="btn-table-action" title="Edit Member">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>

                                <!-- Inactive / Power-off Button -->
                                <form method="POST" action="{{ route('admin.staff.toggleStatus', $u) }}" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-table-action" title="{{ $u->is_active ? 'Deactivate Member (Make Inactive)' : 'Activate Member' }}">
                                        <i class="fa-solid fa-power-off" style="color: {{ $u->is_active ? '#475569' : '#DC2626' }};"></i>
                                    </button>
                                </form>

                                @if((auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead() || auth()->user()->hasPermission('staff.delete')) && $u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.staff.destroy', $u) }}" style="display: inline;" onsubmit="return confirm('Permanently remove member {{ $u->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Member" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                @endif
                            @else
                                <span style="font-size: 11px; color: #94A3B8; font-weight: 600; padding: 4px 8px; background: #F8FAFC; border-radius: 6px; border: 1px solid #E2E8F0; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-eye" style="font-size: 10px;"></i> Directory
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 40px; text-align: center; color: #94A3B8;">
                        No staff members found matching criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Staff Cards Engine (Zero Overlap & 100% Complete Visibility on Mobile Screens) -->
    <div id="staffCardsWrapper" class="staff-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px;">
        @forelse($users as $u)
        @php
            $mStaffData = [
                'id'            => $u->id,
                'name'          => $u->name,
                'email'         => $u->email,
                'phone'         => $u->phone,
                'employee_code' => $u->staffProfile->employee_code ?? ('EMP-' . $u->id),
                'department'    => $u->staffProfile->department ?? 'General',
                'designation'   => $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)),
                'team'          => $u->teams->first()?->name ?? 'None Assigned',
                'role'          => $u->roles->first()?->name ?? ucwords(str_replace('_', ' ', $u->role)),
                'is_active'     => (bool)$u->is_active,
                'created_at'    => $u->created_at ? $u->created_at->format('M d, Y') : 'N/A',
                'delete_url'    => route('admin.staff.destroy', $u),
                'edit_data'     => [
                    'id'            => $u->id,
                    'name'          => $u->name,
                    'email'         => $u->email,
                    'phone'         => $u->phone,
                    'department'    => $u->staffProfile->department ?? '',
                    'designation'   => $u->staffProfile->designation ?? '',
                    'employee_code' => $u->staffProfile->employee_code ?? '',
                    'team_id'       => $u->teams->first()?->id ?? '',
                    'role_id'       => $u->roles->first()?->id ?? '',
                    'update_url'    => route('admin.staff.update', $u)
                ]
            ];
            $mTeam = $u->teams->first();
            $mRole = $u->roles->first();
        @endphp
        <div class="staff-mobile-card" style="border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 10px;">
            <!-- Top: Avatar, Name, Emp Code & Status Badge Toggle -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1;">
                    <div class="staff-avatar-orb" style="width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; flex-shrink: 0;">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <a href="javascript:void(0)" onclick="openViewStaffModal({{ json_encode($mStaffData) }})" class="staff-name-link" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; max-width: 100%;" title="Click to view full single data">
                            <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $u->name }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; opacity: 0.7;"></i>
                        </a>
                        <div style="margin-top: 2px;">
                            <span class="staff-emp-code" style="font-family: monospace; font-size: 10.5px; padding: 1px 6px; border-radius: 4px;">
                                {{ $u->staffProfile->employee_code ?? ('EMP-' . $u->id) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div>
                    <form method="POST" action="{{ route('admin.staff.toggleStatus', $u) }}" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                            @if($u->is_active)
                            <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #16A34A;"></span> Active
                            </span>
                            @else
                            <span style="background: #FEE2E2; color: #DC2626; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #DC2626;"></span> Inactive
                            </span>
                            @endif
                        </button>
                    </form>
                </div>
            </div>

            <!-- Details Block: Department, Designation, Team, Role -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px; display: flex; flex-direction: column; gap: 6px; font-size: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 600;">Department:</span>
                    <strong style="color: #0F172A; font-weight: 700;">{{ $u->staffProfile->department ?? 'General' }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 600;">Designation:</span>
                    <span style="color: #334155; font-weight: 600;">{{ $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 600;">Team:</span>
                    @if($mTeam)
                    <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                        <i class="fa-solid fa-people-group" style="font-size: 9.5px;"></i> {{ $mTeam->name }}
                    </span>
                    @else
                    <span style="color: #94A3B8; font-style: italic;">None Assigned</span>
                    @endif
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                    <span style="color: #64748B; font-size: 11px; font-weight: 600;">RBAC Role:</span>
                    <span style="background: #F1F5F9; color: #475569; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 5px;">
                        {{ $mRole ? $mRole->name : ucwords(str_replace('_', ' ', $u->role)) }}
                    </span>
                </div>
            </div>

            <!-- Contact Row: Email & Phone -->
            <div style="display: flex; flex-direction: column; gap: 4px; font-size: 11.5px; padding: 0 2px;">
                @if($u->email)
                <a href="mailto:{{ $u->email }}" style="color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; word-break: break-all;">
                    <i class="fa-regular fa-envelope" style="color: #94A3B8; font-size: 12px; width: 14px;"></i>
                    <span>{{ $u->email }}</span>
                </a>
                @endif
                @if($u->phone)
                <a href="tel:{{ $u->phone }}" style="color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-phone" style="color: #94A3B8; font-size: 11px; width: 14px;"></i>
                    <span style="font-weight: 600;">{{ $u->phone }}</span>
                </a>
                @endif
            </div>

            <!-- Action Buttons: Right-Aligned -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 10px; margin-top: 2px;">
                <button type="button" onclick="openViewStaffModal({{ json_encode($mStaffData) }})" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #2563EB; font-size: 11.5px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" title="View Details">
                    <i class="fa-solid fa-eye"></i> View
                </button>

                <button type="button" onclick="openEditStaffModal({{ json_encode($mStaffData['edit_data']) }})" style="background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; font-size: 11.5px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" title="Edit Staff">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>

                <form method="POST" action="{{ route('admin.staff.toggleStatus', $u) }}" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" style="width: 32px; height: 32px; border-radius: 8px; background: #F8FAFC; border: 1px solid #E2E8F0; color: {{ $u->is_active ? '#64748B' : '#DC2626' }}; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="{{ $u->is_active ? 'Deactivate' : 'Activate' }}">
                        <i class="fa-solid fa-power-off" style="font-size: 12px;"></i>
                    </button>
                </form>

                @if((auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead() || auth()->user()->hasPermission('staff.delete')) && $u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.staff.destroy', $u) }}" style="display: inline;" onsubmit="return confirm('Permanently remove member {{ $u->name }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="width: 32px; height: 32px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Delete Member">
                        <i class="fa-solid fa-trash" style="font-size: 12px;"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 30px 16px; color: #94A3B8;">
            No staff members found matching criteria.
        </div>
        @endforelse
    </div>
</div>

<!-- Pagination Placed Outside Container & Left-Aligned -->
@if(isset($users) && method_exists($users, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $users->links() }}
</div>
@endif

<!-- Modal: View Single Staff Member -->
<div id="viewStaffModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Member Profile</h3>
                    <span id="view_emp_code" style="font-family: monospace; font-size: 11px; color: #64748B;">EMP-000</span>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('viewStaffModal').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <div style="padding: 24px;">
            <!-- Profile Header Card -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div id="view_avatar" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 800;">
                        M
                    </div>
                    <div>
                        <div id="view_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A;">Member Name</div>
                        <div id="view_designation" style="font-size: 12.5px; color: #475569; font-weight: 600;">Designation</div>
                    </div>
                </div>
                <span id="view_status_badge" style="font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 9999px; background: #DCFCE7; color: #15803D;">
                    ACTIVE
                </span>
            </div>

            <!-- Detail Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div style="background: #FFFFFF; border: 1px solid #F1F5F9; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Email Address</div>
                    <div id="view_email" style="font-size: 12.5px; font-weight: 700; color: #1E293B; word-break: break-all;">-</div>
                </div>
                <div style="background: #FFFFFF; border: 1px solid #F1F5F9; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Phone Number</div>
                    <div id="view_phone" style="font-size: 12.5px; font-weight: 700; color: #1E293B;">-</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div style="background: #FFFFFF; border: 1px solid #F1F5F9; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Department</div>
                    <div id="view_dept" style="font-size: 12.5px; font-weight: 700; color: #1E293B;">-</div>
                </div>
                <div style="background: #FFFFFF; border: 1px solid #F1F5F9; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Assigned Team</div>
                    <div id="view_team" style="font-size: 12.5px; font-weight: 700; color: #1E293B;">-</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 10px;">
                <div style="background: #FFFFFF; border: 1px solid #F1F5F9; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">RBAC Role</div>
                    <div id="view_role" style="font-size: 12.5px; font-weight: 700; color: #4F46E5;">-</div>
                </div>
                <div style="background: #FFFFFF; border: 1px solid #F1F5F9; border-radius: 10px; padding: 12px;">
                    <div style="font-size: 10.5px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Registered Date</div>
                    <div id="view_created" style="font-size: 12.5px; font-weight: 700; color: #1E293B;">-</div>
                </div>
            </div>
        </div>

        <div style="padding: 16px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
            <button type="button" onclick="document.getElementById('viewStaffModal').style.display='none'" style="background: #FFFFFF; color: #475569; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                Close
            </button>
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead() || auth()->user()->hasPermission('staff.delete'))
            <form method="POST" id="view_delete_form" action="" style="display: inline;" onsubmit="return confirm('Permanently remove this member?');">
                @csrf
                @method('DELETE')
                <button type="submit" id="view_delete_btn" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; padding: 8px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-trash-can"></i> Delete Member
                </button>
            </form>
            @endif
            <button type="button" id="view_edit_btn" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 8px; padding: 8px 18px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-pen-to-square"></i> Edit Member
            </button>
        </div>
    </div>
</div>

<!-- Modal: Add Staff Member -->
<div id="addStaffModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 540px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                    {{ $type === 'intern' ? 'Add Intern' : 'Add Staff Member' }}
                </h3>
            </div>
            <button type="button" onclick="document.getElementById('addStaffModal').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.staff.store') }}" novalidate style="padding: 24px;">
            @csrf
            @if($type === 'intern')
            <input type="hidden" name="type" value="intern">
            @endif

            @if(isset($errors) && $errors->any())
            <div style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; color: #DC2626; font-size: 12px;">
                <div style="font-weight: 700; margin-bottom: 4px;">Please fix the following issues:</div>
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@doxaos.local" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Phone Number *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="9840012345" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Initial Password *</label>
                    <input type="password" name="password" required placeholder="Min 6 characters" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            @php
                $isSuper = auth()->user()->isSuperAdmin();
                $assignedTeam = $headTeam ?? auth()->user()->teams->first();
            @endphp

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Operating Team</label>
                    @if($isSuper)
                    <select name="team_id" id="add_staff_team_id" onchange="syncDepartmentWithTeam(this)" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        <option value="">-- Select Team --</option>
                        @foreach($teams as $t)
                            <option value="{{ $t->id }}" data-name="{{ $t->name }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @else
                    <input type="hidden" name="team_id" value="{{ $assignedTeam ? $assignedTeam->id : 5 }}">
                    <input type="text" readonly value="{{ $assignedTeam ? $assignedTeam->name : 'Development' }}" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #F8FAFC; color: #475569; font-weight: 700; box-sizing: border-box;">
                    <span style="font-size: 10.5px; color: #64748B; margin-top: 3px; display: block;">Locked to your department</span>
                    @endif
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">RBAC Role</label>
                    @if($isSuper)
                    <select name="role_id" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        <option value="">-- Select Role --</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                    @else
                    <select name="role_id" required style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        @if($roles->isEmpty())
                            <option value="">-- No Roles Available --</option>
                        @else
                            @php
                                $isIntern = ($type === 'intern');
                                $defaultRoleId = null;
                                foreach ($roles as $cand) {
                                    $candSlug = strtolower($cand->slug);
                                    if ($isIntern && str_contains($candSlug, 'intern')) {
                                        $defaultRoleId = $cand->id;
                                        break;
                                    } elseif (!$isIntern && str_contains($candSlug, 'staff')) {
                                        $defaultRoleId = $cand->id;
                                        break;
                                    }
                                }
                                if (!$defaultRoleId && $roles->isNotEmpty()) {
                                    $defaultRoleId = $roles->first()->id;
                                }
                            @endphp
                            @foreach($roles as $r)
                                <option value="{{ $r->id }}" {{ $r->id == $defaultRoleId ? 'selected' : '' }}>{{ $r->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <span style="font-size: 10.5px; color: #64748B; margin-top: 3px; display: block;">Authorized team role</span>
                    @endif
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Department</label>
                    @if($isSuper || count($departments) > 1)
                    <select name="department" id="add_staff_department" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ (auth()->user()->staffProfile?->department === $dept) ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @else
                    @php
                        $userDept = $departments[0] ?? (auth()->user()->staffProfile?->department ?? ($assignedTeam ? $assignedTeam->name : 'Development'));
                    @endphp
                    <input type="hidden" name="department" value="{{ $userDept }}">
                    <input type="text" readonly value="{{ $userDept }}" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #F8FAFC; color: #475569; font-weight: 700; box-sizing: border-box;">
                    @endif
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Designation</label>
                    <input type="text" name="designation" placeholder="{{ $isSuper ? 'e.g. Telecaller / Developer' : 'e.g. Specialist / Engineer / Intern' }}" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('addStaffModal').style.display='none'" style="background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 20px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Staff Member -->
<div id="editStaffModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 540px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Edit Member Details</h3>
            </div>
            <button type="button" onclick="document.getElementById('editStaffModal').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" id="editStaffForm" action="" novalidate style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Full Name *</label>
                    <input type="text" name="name" id="edit_name" required style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email Address *</label>
                    <input type="email" name="email" id="edit_email" required style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Phone Number *</label>
                    <input type="text" name="phone" id="edit_phone" required style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Change Password (Leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="New password" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Operating Team</label>
                    <select name="team_id" id="edit_team_id" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        <option value="">-- Select Team --</option>
                        @foreach($teams as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">RBAC Role</label>
                    <select name="role_id" id="edit_role_id" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        <option value="">-- Select Role --</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Department</label>
                    <select name="department" id="edit_department" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box; display: block; line-height: 1.4;">
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}">{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Designation</label>
                    <input type="text" name="designation" id="edit_designation" placeholder="Designation" style="width: 100%; height: 38px; min-height: 38px; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('editStaffModal').style.display='none'" style="background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 20px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openViewStaffModal(data) {
    document.getElementById('view_name').innerText = data.name || 'Member Details';
    document.getElementById('view_emp_code').innerText = data.employee_code || '';
    document.getElementById('view_designation').innerText = data.designation || 'Staff Member';
    document.getElementById('view_email').innerText = data.email || '-';
    document.getElementById('view_phone').innerText = data.phone || '-';
    document.getElementById('view_dept').innerText = data.department || 'General';
    document.getElementById('view_team').innerText = data.team || 'None Assigned';
    document.getElementById('view_role').innerText = data.role || 'Member';
    document.getElementById('view_created').innerText = data.created_at || 'Recently';

    if (data.name) {
        document.getElementById('view_avatar').innerText = data.name.charAt(0).toUpperCase();
    }

    const badge = document.getElementById('view_status_badge');
    if (data.is_active) {
        badge.innerText = 'ACTIVE';
        badge.style.background = '#DCFCE7';
        badge.style.color = '#15803D';
    } else {
        badge.innerText = 'INACTIVE';
        badge.style.background = '#FEE2E2';
        badge.style.color = '#DC2626';
    }

    const delForm = document.getElementById('view_delete_form');
    const delBtn = document.getElementById('view_delete_btn');
    if (delForm && data.delete_url) {
        delForm.action = data.delete_url;
        if (delBtn) {
            delBtn.style.display = (data.id === {{ auth()->id() }}) ? 'none' : 'inline-flex';
        }
    }

    const editBtn = document.getElementById('view_edit_btn');
    if (editBtn && data.edit_data) {
        editBtn.onclick = function() {
            document.getElementById('viewStaffModal').style.display = 'none';
            openEditStaffModal(data.edit_data);
        };
    }

    document.getElementById('viewStaffModal').style.display = 'flex';
}

function openEditStaffModal(data) {
    document.getElementById('editStaffForm').action = data.update_url;
    document.getElementById('edit_name').value = data.name || '';
    document.getElementById('edit_email').value = data.email || '';
    document.getElementById('edit_phone').value = data.phone || '';
    document.getElementById('edit_department').value = data.department || '';
    document.getElementById('edit_designation').value = data.designation || '';
    if (document.getElementById('edit_team_id')) {
        document.getElementById('edit_team_id').value = data.team_id || '';
    }
    if (document.getElementById('edit_role_id')) {
        document.getElementById('edit_role_id').value = data.role_id || '';
    }
    document.getElementById('editStaffModal').style.display = 'flex';
}

function syncDepartmentWithTeam(teamSelect) {
    const sel = teamSelect.options[teamSelect.selectedIndex];
    const teamName = sel ? sel.getAttribute('data-name') : '';
    if (!teamName) return;
    const deptSelect = document.getElementById('add_staff_department');
    if (deptSelect) {
        for (let i = 0; i < deptSelect.options.length; i++) {
            if (deptSelect.options[i].value.toLowerCase() === teamName.toLowerCase()) {
                deptSelect.selectedIndex = i;
                return;
            }
        }
        const opt = new Option(teamName, teamName, true, true);
        deptSelect.add(opt);
    }
}

@if(isset($errors) && $errors->any())
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('addStaffModal');
    if (modal) {
        modal.style.display = 'flex';
    }
});
@endif

</script>
@endsection
