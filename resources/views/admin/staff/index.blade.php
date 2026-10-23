@extends('layouts.admin')

@section('title', $type === 'intern' ? 'Interns Directory' : 'Staff Directory')

@section('content')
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
        @if(auth()->user()->hasPermission('staff.create') || auth()->user()->hasPermission('staff.assign') || auth()->user()->isSuperAdmin())
        <button type="button" onclick="document.getElementById('addStaffModal').style.display='flex'" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 20px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3); transition: all 0.2s ease;">
            <i class="fa-solid fa-plus"></i> {{ $type === 'intern' ? 'Add Intern' : 'Add Staff Member' }}
        </button>
        @endif
    </div>
</div>

@if(session('success'))
<div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; color: #065F46; font-size: 13px; display: flex; align-items: center; gap: 10px;">
    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<!-- Table Search, Filter & Column Adjust Toolbar -->
<form method="GET" action="{{ route('admin.staff.index') }}" class="doxa-table-toolbar">
    @if($type)
    <input type="hidden" name="type" value="{{ $type }}">
    @endif

    <div class="table-toolbar-left">
        <!-- Search -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="table-search-input" value="{{ $search ?? '' }}" placeholder="Search by name, email, phone, emp code...">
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

        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if($search || $department || $teamId)
        <a href="{{ route('admin.staff.index', $type ? ['type' => $type] : []) }}" class="btn-table-reset">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        @endif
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
<div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); overflow: hidden; margin-bottom: 24px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-id-card" style="color: #6366F1; font-size: 16px;"></i>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                {{ $type === 'intern' ? 'Registered Interns' : 'Staff & Personnel Directory' }}
            </h3>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <!-- Mobile View Switcher (Cards vs Table) -->
            <div class="staff-view-switcher" style="display: none;">
                <button type="button" id="btnShowCards" class="view-switch-btn active" onclick="switchStaffView('cards')">
                    <i class="fa-solid fa-id-card"></i> Cards
                </button>
                <button type="button" id="btnShowTable" class="view-switch-btn" onclick="switchStaffView('table')">
                    <i class="fa-solid fa-table-list"></i> Table
                </button>
            </div>
            <span style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                {{ $users->total() }} Records
            </span>
        </div>
    </div>

    <!-- Table View (With Smooth Horizontal Scroll on any screen) -->
    <div id="staffTableWrapper" class="table-responsive-wrapper staff-desktop-view" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table class="doxa-table" id="staff-table" style="width: 100%; min-width: 860px; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                    <th data-col="member" style="padding: 12px 14px 12px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 260px;">STAFF MEMBER</th>
                    <th data-col="code" class="col-hidden" style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 110px;">EMP CODE</th>
                    <th data-col="dept" style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 220px;">DEPARTMENT &amp; DESIGNATION</th>
                    <th data-col="team" style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 140px;">ASSIGNED TEAM</th>
                    <th data-col="role" class="col-hidden" style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 140px;">ASSIGNED RBAC ROLE</th>
                    <th data-col="status" style="padding: 12px 6px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; min-width: 90px;">STATUS</th>
                    <th data-col="actions" style="padding: 12px 20px 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; min-width: 120px;">ACTION</th>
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
                <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Staff Member Contact -->
                    <td data-col="member" style="padding: 11px 14px 11px 20px; overflow: hidden;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; flex-shrink: 0;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="display: flex; align-items: center; gap: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <a href="javascript:void(0)" onclick="openViewStaffModal({{ json_encode($staffViewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view single data for {{ $u->name }}">
                                        <span>{{ $u->name }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.65;"></i>
                                    </a>
                                    <span style="font-family: monospace; font-size: 10.5px; background: #F1F5F9; color: #475569; padding: 1px 6px; border-radius: 4px; flex-shrink: 0;">
                                        {{ $u->staffProfile->employee_code ?? ('EMP-' . $u->id) }}
                                    </span>
                                </div>
                                <div style="font-size: 11px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $u->email }} • {{ $u->phone }}">
                                    {{ $u->email }} &bull; {{ $u->phone }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- Emp Code -->
                    <td data-col="code" class="col-hidden" style="padding: 11px 10px;">
                        <span style="font-family: monospace; font-size: 11px; background: #F1F5F9; color: #334155; padding: 2px 7px; border-radius: 5px;">
                            {{ $u->staffProfile->employee_code ?? ('EMP-' . $u->id) }}
                        </span>
                    </td>

                    <!-- Department & Designation -->
                    <td data-col="dept" style="padding: 11px 10px; overflow: hidden;">
                        <div style="font-size: 12.5px; font-weight: 700; color: #1E293B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $u->staffProfile->department ?? 'General' }}">
                            {{ $u->staffProfile->department ?? 'General' }}
                        </div>
                        <div style="font-size: 11px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)) }}">
                            {{ $u->staffProfile->designation ?? ucwords(str_replace('_', ' ', $u->role)) }}
                        </div>
                    </td>

                    <!-- Assigned Team -->
                    <td data-col="team" style="padding: 11px 10px; overflow: hidden;">
                        @php
                            $primaryTeam = $u->teams->first();
                        @endphp
                        @if($primaryTeam)
                        <span style="background: #F1F5F9; color: #334155; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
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
                        <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px; white-space: nowrap;">
                            {{ $primaryRole->name }}
                        </span>
                        @else
                        <span style="background: #F8FAFC; color: #64748B; font-size: 10.5px; padding: 2px 7px; border-radius: 5px; border: 1px solid #E2E8F0; white-space: nowrap;">
                            {{ ucwords(str_replace('_', ' ', $u->role)) }}
                        </span>
                        @endif
                    </td>

                    <!-- Status -->
                    <td data-col="status" style="padding: 11px 6px; text-align: center;">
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
                    </td>

                    <!-- Actions -->
                    <td data-col="actions" style="padding: 11px 20px 11px 10px; text-align: right;">
                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 5px;">

                            <!-- Edit Button -->
                            <button type="button" onclick="openEditStaffModal({{ json_encode($staffViewData['edit_data']) }})" style="width: 30px; height: 30px; border-radius: 7px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Edit Member" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                                <i class="fa-solid fa-pen-to-square" style="font-size: 11.5px;"></i>
                            </button>

                            <!-- Inactive / Power-off Button -->
                            <form method="POST" action="{{ route('admin.staff.toggleStatus', $u) }}" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="width: 30px; height: 30px; border-radius: 7px; background: #F8FAFC; border: 1px solid #E2E8F0; color: {{ $u->is_active ? '#475569' : '#DC2626' }}; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="{{ $u->is_active ? 'Deactivate Member (Make Inactive)' : 'Activate Member' }}" onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                                    <i class="fa-solid fa-power-off" style="font-size: 11.5px;"></i>
                                </button>
                            </form>

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('staff.delete'))
                            <form method="POST" action="{{ route('admin.staff.destroy', $u) }}" style="display: inline;" onsubmit="return confirm('Permanently remove member {{ $u->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="width: 30px; height: 30px; border-radius: 7px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Delete Member" onmouseover="this.style.background='#FCA5A5'" onmouseout="this.style.background='#FEE2E2'">
                                    <i class="fa-solid fa-trash" style="font-size: 11.5px;"></i>
                                </button>
                            </form>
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
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); display: flex; flex-direction: column; gap: 10px;">
            <!-- Top: Avatar, Name, Emp Code & Status Badge Toggle -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; flex-shrink: 0;">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <a href="javascript:void(0)" onclick="openViewStaffModal({{ json_encode($mStaffData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; max-width: 100%;" title="Click to view full single data">
                            <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $u->name }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; opacity: 0.7;"></i>
                        </a>
                        <div style="margin-top: 2px;">
                            <span style="font-family: monospace; font-size: 10.5px; background: #F1F5F9; color: #475569; padding: 1px 6px; border-radius: 4px;">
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

                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('staff.delete'))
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

        <form method="POST" action="{{ route('admin.staff.store') }}" style="padding: 24px;">
            @csrf
            @if($type === 'intern')
            <input type="hidden" name="type" value="intern">
            @endif

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Full Name *</label>
                    <input type="text" name="name" required placeholder="John Doe" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email Address *</label>
                    <input type="email" name="email" required placeholder="john@doxaos.local" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Phone Number *</label>
                    <input type="text" name="phone" required placeholder="9840012345" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Initial Password *</label>
                    <input type="password" name="password" required placeholder="Min 6 characters" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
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
                    <select name="team_id" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                        <option value="">-- Select Team --</option>
                        @foreach($teams as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @else
                    <input type="hidden" name="team_id" value="{{ $assignedTeam ? $assignedTeam->id : 5 }}">
                    <input type="text" readonly value="{{ $assignedTeam ? $assignedTeam->name : 'Development' }}" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #F8FAFC; color: #475569; font-weight: 700; box-sizing: border-box;">
                    <span style="font-size: 10.5px; color: #64748B; margin-top: 3px; display: block;">Locked to your department</span>
                    @endif
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">RBAC Role</label>
                    @if($isSuper)
                    <select name="role_id" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                        <option value="">-- Select Role --</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                    @else
                    <select name="role_id" required style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                    <span style="font-size: 10.5px; color: #64748B; margin-top: 3px; display: block;">Authorized team role</span>
                    @endif
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Department</label>
                    @if($isSuper)
                    <select name="department" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}">{{ $dept }}</option>
                        @endforeach
                    </select>
                    @else
                    @php
                        $userDept = $departments[0] ?? (auth()->user()->staffProfile?->department ?? ($assignedTeam ? $assignedTeam->name : 'Development'));
                    @endphp
                    <input type="hidden" name="department" value="{{ $userDept }}">
                    <input type="text" readonly value="{{ $userDept }}" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #F8FAFC; color: #475569; font-weight: 700; box-sizing: border-box;">
                    @endif
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Designation</label>
                    <input type="text" name="designation" placeholder="{{ $isSuper ? 'e.g. Telecaller / Developer' : 'e.g. Specialist / Engineer / Intern' }}" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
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

        <form method="POST" id="editStaffForm" action="" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Full Name *</label>
                    <input type="text" name="name" id="edit_name" required style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email Address *</label>
                    <input type="email" name="email" id="edit_email" required style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Phone Number *</label>
                    <input type="text" name="phone" id="edit_phone" required style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Change Password (Leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="New password" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Operating Team</label>
                    <select name="team_id" id="edit_team_id" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                        <option value="">-- Select Team --</option>
                        @foreach($teams as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">RBAC Role</label>
                    <select name="role_id" id="edit_role_id" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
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
                    <select name="department" id="edit_department" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}">{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Designation</label>
                    <input type="text" name="designation" id="edit_designation" placeholder="Designation" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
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

function switchStaffView(mode) {
    const tableWrap = document.getElementById('staffTableWrapper');
    const cardsWrap = document.getElementById('staffCardsWrapper');
    const btnCards = document.getElementById('btnShowCards');
    const btnTable = document.getElementById('btnShowTable');

    if (mode === 'table') {
        if (tableWrap) tableWrap.classList.add('force-show-table');
        if (cardsWrap) cardsWrap.classList.add('hide-cards');
        if (btnTable) btnTable.classList.add('active');
        if (btnCards) btnCards.classList.remove('active');
    } else {
        if (tableWrap) tableWrap.classList.remove('force-show-table');
        if (cardsWrap) cardsWrap.classList.remove('hide-cards');
        if (btnCards) btnCards.classList.add('active');
        if (btnTable) btnTable.classList.remove('active');
    }
}
</script>
@endsection
