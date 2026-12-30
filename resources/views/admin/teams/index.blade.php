@extends('layouts.admin')

@section('title', 'Organization Teams')

@section('content')
<!-- Page Header -->
<div class="page-header-wrap" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 12px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);">
            <i class="fa-solid fa-people-group"></i>
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Organization Teams</h1>
                <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">{{ method_exists($teams, 'total') ? $teams->total() : $teams->count() }} DEPARTMENTS</span>
            </div>
        </div>
    </div>

    <div class="page-header-actions" style="display: flex; align-items: center; gap: 10px; margin-left: auto;">
        @if(auth()->user()->hasPermission('team.assign-head') || auth()->user()->isSuperAdmin())
        <a href="{{ route('admin.team-heads.index') }}" class="btn-manage-heads" style="background: #FFFFFF; color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s ease;">
            <i class="fa-solid fa-user-tie" style="color: #6366F1;"></i> Manage Team Heads
        </a>
        @endif

        @if(auth()->user()->hasPermission('team.edit') || auth()->user()->isSuperAdmin())
        <button type="button" onclick="openAddTeamModal()" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 20px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3); transition: all 0.2s ease;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
            <i class="fa-solid fa-plus"></i> Add Team
        </button>
        @endif
    </div>
</div>

<!-- Search Bar -->
<div class="teams-search-card" style="border: 1px solid #E2E8F0; border-radius: 12px; padding: 10px 16px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <form method="GET" action="{{ route('admin.teams.index') }}" id="teamsSearchForm" class="teams-search-form" style="display: flex; align-items: center; gap: 14px;">
        <div style="position: relative; flex: 1; min-width: 0;">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 13px;"></i>
            <input type="text" id="teamsLiveSearch" name="search" value="{{ $search ?? '' }}" placeholder="Live search teams by name, slug, department head or keyword..." autocomplete="off" style="width: 100%; box-sizing: border-box; padding: 9px 36px 9px 36px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; transition: border-color 0.2s, box-shadow 0.2s;">
            <button type="button" id="teamsSearchClearBtn" style="display: {{ empty($search) ? 'none' : 'flex' }}; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94A3B8; cursor: pointer; padding: 4px; font-size: 13px;" title="Clear search">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="teams-search-actions" style="display: flex; align-items: center; gap: 8px; margin-left: auto;">
            <button type="submit" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 8px; padding: 9px 20px; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-magnifying-glass" style="font-size: 11px; margin-right: 5px;"></i> Search
            </button>
            @if($search)
            <a href="{{ route('admin.teams.index') }}" class="btn-table-reset" style="background: #F1F5F9; color: #64748B; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 600; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 14px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Teams Table Card -->
<div class="doxa-table-container teams-table-card" style="border: 1px solid #E2E8F0; border-radius: 14px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); overflow: hidden; margin-bottom: 8px;">
    <div class="teams-header-card table-container-header" style="padding: 11px 18px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-sitemap" style="color: #6366F1; font-size: 15px;"></i>
            <h3 class="table-title-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; margin: 0;">
                All Operating Teams (<span id="teamsMatchCount">{{ $teams->count() }}</span>)
            </h3>
        </div>
        <span class="teams-badge-infra" style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">
            Active Infrastructure
        </span>
    </div>

    <!-- Desktop Table View (Wide Screens) -->
    <div class="teams-desktop-view table-responsive-wrapper" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
        <table class="doxa-table teams-table" style="width: 100%; border-collapse: collapse; text-align: left; table-layout: fixed;">
            <thead>
                <tr class="teams-thead-tr staff-thead-tr" style="border-bottom: 1px solid #F1F5F9;">
                    <th style="padding: 9px 12px 9px 18px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 28%;">TEAM / DEPARTMENT</th>
                    <th style="padding: 9px 12px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 23%;">DEPARTMENT HEAD</th>
                    <th style="padding: 9px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; width: 12%;">MEMBERS</th>
                    <th style="padding: 9px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; width: 11%;">ROLES</th>
                    <th style="padding: 9px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; width: 11%;">STATUS</th>
                    <th style="padding: 9px 18px 9px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; width: 15%;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $team)
                @php
                    $head = $team->activeHeadAssignment?->user;
                    $viewData = [
                        'id'            => $team->id,
                        'name'          => $team->name,
                        'slug'          => $team->slug,
                        'description'   => $team->description ?? 'No specific department description provided.',
                        'status'        => $team->status,
                        'created_at'    => $team->created_at ? $team->created_at->format('M d, Y') : 'N/A',
                        'head_name'     => $head?->name,
                        'head_email'    => $head?->email,
                        'head_avatar'   => $head ? strtoupper(substr($head->name, 0, 1)) : '',
                        'members_count' => $team->users_count,
                        'roles_count'   => $team->roles_count,
                        'staff_url'     => route('admin.staff.index', ['team_id' => $team->id]),
                        'roles_url'     => route('admin.roles.index', ['team_id' => $team->id]),
                        'delete_url'    => route('admin.teams.destroy', $team),
                        'edit_data'     => [
                            'id'          => $team->id,
                            'name'        => $team->name,
                            'slug'        => $team->slug,
                            'description' => $team->description ?? '',
                            'status'      => $team->status,
                            'update_url'  => route('admin.teams.update', $team)
                        ]
                    ];
                @endphp
                <tr class="teams-table-row" style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Team Info (Clickable Link to View Single Team Data) -->
                    <td style="padding: 7px 12px 7px 18px;">
                        <div style="display: flex; align-items: center; gap: 9px;">
                            <a href="javascript:void(0)" onclick="openViewTeamModal({{ json_encode($viewData) }})" style="width: 30px; height: 30px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; text-decoration: none; transition: transform 0.15s ease;" title="Click to view team details" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fa-solid fa-people-group"></i>
                            </a>
                            <div style="min-width: 0; flex: 1;">
                                <a href="javascript:void(0)" onclick="openViewTeamModal({{ json_encode($viewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 800; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.15s ease; max-width: 100%;" onmouseover="this.style.color='#1D4ED8'; this.style.textDecoration='underline';" onmouseout="this.style.color='#2563EB'; this.style.textDecoration='none';" title="Click to view single data for {{ $team->name }}">
                                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $team->name }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; opacity: 0.65; flex-shrink: 0;"></i>
                                </a>
                                @if($team->description)
                                <div style="font-size: 10.5px; color: #94A3B8; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $team->description }}">
                                    {{ $team->description }}
                                </div>
                                @else
                                <div style="font-family: monospace; font-size: 10px; color: #94A3B8; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $team->slug }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- Department Head -->
                    <td style="padding: 7px 12px;">
                        @if($head)
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 28px; height: 28px; border-radius: 7px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; flex-shrink: 0;">
                                {{ strtoupper(substr($head->name, 0, 1)) }}
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div class="team-head-name" style="font-size: 11.5px; font-weight: 700; color: #1E293B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $head->name }}">{{ $head->name }}</div>
                                <div style="font-size: 10px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $head->email }}">{{ $head->email }}</div>
                            </div>
                        </div>
                        @else
                        <span style="display: inline-flex; align-items: center; gap: 5px; color: #D97706; font-size: 11px; font-weight: 600; white-space: nowrap;">
                            <i class="fa-solid fa-circle-exclamation"></i> Not Assigned
                        </span>
                        @endif
                    </td>

                    <!-- Members Count -->
                    <td style="padding: 7px 10px; text-align: center;">
                        <a href="{{ route('admin.staff.index', ['team_id' => $team->id]) }}" class="team-staff-pill" style="background: #ECFDF5; color: #059669; font-size: 11px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;" title="View Staff">
                            <i class="fa-solid fa-users" style="font-size: 9.5px;"></i> {{ $team->users_count }} Staff
                        </a>
                    </td>

                    <!-- Roles Count -->
                    <td style="padding: 7px 10px; text-align: center;">
                        <a href="{{ route('admin.roles.index', ['team_id' => $team->id]) }}" class="team-roles-pill" style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;" title="View Roles">
                            <i class="fa-solid fa-shield-halved" style="font-size: 9.5px;"></i> {{ $team->roles_count }} Roles
                        </a>
                    </td>

                    <!-- Status -->
                    <td style="padding: 7px 10px; text-align: center;">
                        @if(auth()->user()->isSuperAdmin())
                        <form method="POST" action="{{ route('admin.teams.toggleStatus', $team) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                                @if($team->status === 'active')
                                <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; cursor: pointer; transition: all 0.15s ease; white-space: nowrap;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <span style="width: 5px; height: 5px; border-radius: 50%; background: #16A34A;"></span> Active
                                </span>
                                @else
                                <span style="background: #FEE2E2; color: #DC2626; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; cursor: pointer; transition: all 0.15s ease; white-space: nowrap;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <span style="width: 5px; height: 5px; border-radius: 50%; background: #DC2626;"></span> Inactive
                                </span>
                                @endif
                            </button>
                        </form>
                        @else
                            @if($team->status === 'active')
                            <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                <span style="width: 5px; height: 5px; border-radius: 50%; background: #16A34A;"></span> Active
                            </span>
                            @else
                            <span style="background: #FEE2E2; color: #DC2626; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                <span style="width: 5px; height: 5px; border-radius: 50%; background: #DC2626;"></span> Inactive
                            </span>
                            @endif
                        @endif
                    </td>

                    <!-- Actions -->
                    <td style="padding: 7px 18px 7px 6px; text-align: right;">
                        <div class="table-actions-cell" style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 4px;">

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('team.edit'))
                            <button type="button" onclick="openEditTeamModal({{ json_encode($viewData['edit_data']) }})" class="btn-table-action" title="Edit Team">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <a href="{{ route('admin.team-heads.index') }}" class="btn-table-action" title="Assign Head">
                                <i class="fa-solid fa-user-tie" style="color: #6366F1;"></i>
                            </a>
                            <a href="{{ route('admin.roles.index', ['team_id' => $team->id]) }}" class="btn-table-action" title="Roles">
                                <i class="fa-solid fa-shield-halved" style="color: #6366F1;"></i>
                            </a>
                            @else
                            <a href="{{ route('admin.staff.index', ['team_id' => $team->id]) }}" class="btn-table-action" title="Members">
                                <i class="fa-solid fa-users" style="color: #6366F1;"></i>
                            </a>
                            @endif

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('team.delete') || auth()->user()->hasPermission('team.edit'))
                            <form method="POST" action="{{ route('admin.teams.destroy', $team) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete the team \'{{ addslashes($team->name) }}\'? Assigned staff will be detached from this team.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2;" title="Delete Team" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: #94A3B8;">
                        No teams found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards View (Visible Only On Mobile Screens <= 768px) -->
    <div class="teams-mobile-cards" style="display: none; padding: 14px; flex-direction: column; gap: 14px; background: #F8FAFC;">
        @forelse($teams as $team)
        @php
            $head = $team->activeHeadAssignment?->user;
            $viewData = [
                'id'            => $team->id,
                'name'          => $team->name,
                'slug'          => $team->slug,
                'description'   => $team->description ?? 'No specific department description provided.',
                'status'        => $team->status,
                'created_at'    => $team->created_at ? $team->created_at->format('M d, Y') : 'N/A',
                'head_name'     => $head?->name,
                'head_email'    => $head?->email,
                'head_avatar'   => $head ? strtoupper(substr($head->name, 0, 1)) : '',
                'members_count' => $team->users_count,
                'roles_count'   => $team->roles_count,
                'staff_url'     => route('admin.staff.index', ['team_id' => $team->id]),
                'roles_url'     => route('admin.roles.index', ['team_id' => $team->id]),
                'delete_url'    => route('admin.teams.destroy', $team),
                'edit_data'     => [
                    'id'          => $team->id,
                    'name'        => $team->name,
                    'slug'        => $team->slug,
                    'description' => $team->description ?? '',
                    'status'      => $team->status,
                    'update_url'  => route('admin.teams.update', $team)
                ]
            ];
        @endphp
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 16px; box-shadow: 0 2px 6px rgba(15,23,42,0.04);">
            <!-- Card Top: Team Name & Status -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <a href="javascript:void(0)" onclick="openViewTeamModal({{ json_encode($viewData) }})" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #1E293B; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $team->name }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; color: #4F46E5;"></i>
                        </a>
                        <div style="font-family: monospace; font-size: 11px; color: #94A3B8; margin-top: 1px;">
                            {{ $team->slug }}
                        </div>
                    </div>
                </div>

                <!-- Status Badge -->
                <div>
                    @if(auth()->user()->isSuperAdmin())
                    <form method="POST" action="{{ route('admin.teams.toggleStatus', $team) }}" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
                            @if($team->status === 'active')
                            <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #16A34A;"></span> Active
                            </span>
                            @else
                            <span style="background: #FEE2E2; color: #DC2626; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #DC2626;"></span> Inactive
                            </span>
                            @endif
                        </button>
                    </form>
                    @else
                        @if($team->status === 'active')
                        <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #16A34A;"></span> Active
                        </span>
                        @else
                        <span style="background: #FEE2E2; color: #DC2626; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #DC2626;"></span> Inactive
                        </span>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Department Head Banner -->
            <div style="background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 10px; padding: 10px 12px; margin-bottom: 12px;">
                <div style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 6px;">Department Head</div>
                @if($head)
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; flex-shrink: 0;">
                        {{ strtoupper(substr($head->name, 0, 1)) }}
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <div style="font-size: 13px; font-weight: 700; color: #1E293B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $head->name }}</div>
                        <div style="font-size: 11px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $head->email }}</div>
                    </div>
                </div>
                @else
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="color: #D97706; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-circle-exclamation"></i> Not Assigned
                    </span>
                    <a href="{{ route('admin.team-heads.index') }}" style="font-size: 11.5px; color: #4F46E5; font-weight: 700; text-decoration: underline;">Assign Head &rarr;</a>
                </div>
                @endif
            </div>

            <!-- Members & Roles Row -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px;">
                <a href="{{ route('admin.staff.index', ['team_id' => $team->id]) }}" style="background: #ECFDF5; border: 1px solid #D1FAE5; color: #065F46; padding: 8px 10px; border-radius: 8px; text-decoration: none; font-size: 11.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-users" style="color: #059669;"></i> {{ $team->users_count }} Staff Members
                </a>
                <a href="{{ route('admin.roles.index', ['team_id' => $team->id]) }}" style="background: #EEF2FF; border: 1px solid #E0E7FF; color: #3730A3; padding: 8px 10px; border-radius: 8px; text-decoration: none; font-size: 11.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-shield-halved" style="color: #4F46E5;"></i> {{ $team->roles_count }} Roles
                </a>
            </div>

            <!-- Card Actions Footer -->
            <div style="display: flex; align-items: center; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <button type="button" onclick="openViewTeamModal({{ json_encode($viewData) }})" style="flex: 1; padding: 9px 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px; font-weight: 700; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-eye" style="color: #4F46E5;"></i> View Details
                </button>

                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('team.edit'))
                <button type="button" onclick="openEditTeamModal({{ json_encode($viewData['edit_data']) }})" style="padding: 9px 14px; background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 8px; font-size: 12px; font-weight: 700; color: #4F46E5; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>
                @endif

                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('team.delete'))
                <form method="POST" action="{{ route('admin.teams.destroy', $team) }}" style="display: inline;" onsubmit="return confirm('Delete team \'{{ addslashes($team->name) }}\'?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding: 9px 14px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 8px; font-size: 12px; font-weight: 700; color: #DC2626; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div style="padding: 30px; text-align: center; color: #94A3B8; background: #FFFFFF; border-radius: 12px;">
            No teams found.
        </div>
        @endforelse
    </div>

    <!-- Teams Table Integrated Footer / Pagination Bar -->
    <div class="doxa-table-footer teams-table-bottom-bar">
        <div class="teams-pagination-summary" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 600; color: #64748B;">
            Showing <strong style="color: #0F172A;" id="teamsShowingCount">{{ $teams->firstItem() ?? ($teams->count() > 0 ? 1 : 0) }}</strong> to <strong style="color: #0F172A;" id="teamsShowingLast">{{ $teams->lastItem() ?? $teams->count() }}</strong> of <strong style="color: #0F172A;" id="teamsTotalCount">{{ $teams->total() }}</strong> operating teams
        </div>

        @if(isset($teams) && method_exists($teams, 'links'))
        <div class="teams-pagination-controls" style="display: flex; align-items: center; margin-left: auto;">
            {{ $teams->links() }}
        </div>
        @endif
    </div>
</div>

<style>
@media (max-width: 768px) {
    .teams-desktop-view {
        display: none !important;
    }
    .teams-mobile-cards {
        display: flex !important;
    }
    .page-header-actions {
        width: 100% !important;
        display: flex !important;
        justify-content: flex-end !important;
    }
    .btn-manage-heads {
        margin-left: auto !important;
    }
    .teams-search-form {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .teams-search-actions {
        display: flex !important;
        justify-content: flex-end !important;
        gap: 8px !important;
        width: 100% !important;
    }
    .teams-search-form button,
    .teams-search-form a {
        width: auto !important;
        align-self: flex-end !important;
        margin-left: auto !important;
    }
    .teams-header-card {
        padding: 14px 16px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }
}
@media (min-width: 769px) {
    .teams-desktop-view {
        display: block !important;
    }
    .teams-mobile-cards {
        display: none !important;
    }
}
</style>

<!-- Modal: Add Team -->
<div id="addTeamModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Add New Team</h3>
            </div>
            <button type="button" onclick="document.getElementById('addTeamModal').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.teams.store') }}" style="padding: 24px;">
            @csrf

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Team Name *</label>
                <input type="text" name="name" id="add_team_name" required placeholder="e.g. Mobile App Development" oninput="autoSlug(this.value)" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Slug Identifier (URL identifier) *</label>
                <input type="text" name="slug" id="add_team_slug" required placeholder="e.g. mobile-app-development" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; font-family: monospace; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Description</label>
                <textarea name="description" rows="3" placeholder="Brief scope and responsibilities of this team..." style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;"></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Status</label>
                <select name="status" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('addTeamModal').style.display='none'" style="background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 20px; font-size: 12.5px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
                    <i class="fa-solid fa-plus"></i> Create Team
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Team -->
<div id="editTeamModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Edit Team</h3>
            </div>
            <button type="button" onclick="document.getElementById('editTeamModal').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" id="editTeamForm" action="" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Team Name *</label>
                <input type="text" name="name" id="edit_team_name" required style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Slug Identifier *</label>
                <input type="text" name="slug" id="edit_team_slug" required style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; font-family: monospace; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Description</label>
                <textarea name="description" id="edit_team_desc" rows="3" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; box-sizing: border-box;"></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Status</label>
                <select name="status" id="edit_team_status" style="width: 100%; padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FFFFFF; box-sizing: border-box;">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('editTeamModal').style.display='none'" style="background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 20px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Single Team View (Details) -->
<div id="viewTeamModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; width: 100%; max-width: 540px; box-shadow: 0 24px 48px rgba(0,0,0,0.18); overflow: hidden; border: 1px solid #E2E8F0;">
        <!-- Modal Header -->
        <div style="padding: 20px 24px; background: linear-gradient(135deg, #F8FAFC, #EEF2FF); border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                    <i class="fa-solid fa-people-group"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="view_team_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0F172A; margin: 0;">Team Details</h3>
                        <span id="view_team_status_badge" style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px;">ACTIVE</span>
                    </div>
                    <span id="view_team_slug" style="font-family: monospace; font-size: 11px; color: #64748B;">slug</span>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('viewTeamModal').style.display='none'" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #64748B; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#F1F5F9'; this.style.color='#0F172A'" onmouseout="this.style.background='#FFFFFF'; this.style.color='#64748B'">&times;</button>
        </div>

        <!-- Modal Body -->
        <div style="padding: 24px; max-height: 70vh; overflow-y: auto;">
            <!-- Description Box -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 20px;">
                <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                    Department Scope &amp; Description
                </div>
                <p id="view_team_desc" style="font-size: 13px; color: #334155; margin: 0; line-height: 1.5;">
                    Team description goes here.
                </p>
            </div>

            <!-- Department Head Card -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                    <span><i class="fa-solid fa-user-tie" style="color: #4F46E5; margin-right: 6px;"></i> Designated Department Head</span>
                    <a href="{{ route('admin.team-heads.index') }}" style="font-size: 11.5px; color: #4F46E5; font-weight: 700; text-decoration: none;">Manage Heads &rarr;</a>
                </div>
                <div id="view_head_assigned" style="display: flex; align-items: center; gap: 12px;">
                    <div id="view_head_avatar" style="width: 44px; height: 44px; border-radius: 10px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 800; flex-shrink: 0;">
                        H
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div id="view_head_name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Head Name</div>
                        <div id="view_head_email" style="font-size: 12px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">head@example.com</div>
                    </div>
                </div>
                <div id="view_head_unassigned" style="display: none; align-items: center; gap: 8px; color: #D97706; font-size: 12.5px; font-weight: 600;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>No Department Head assigned yet to this team.</span>
                </div>
            </div>

            <!-- Stats Grid (Members & Roles) -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <a id="view_staff_link" href="#" style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 12px; padding: 14px; text-decoration: none; display: block; transition: all 0.15s ease;" onmouseover="this.style.borderColor='#86EFAC'; this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='#BBF7D0'; this.style.transform='none'">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <span style="font-size: 11px; font-weight: 800; color: #166534; text-transform: uppercase;">Active Members</span>
                        <i class="fa-solid fa-users" style="color: #16A34A; font-size: 13px;"></i>
                    </div>
                    <div id="view_members_count" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 800; color: #15803D;">0 Staff</div>
                    <div style="font-size: 11px; color: #166534; margin-top: 4px; font-weight: 600;">View Staff Directory &rarr;</div>
                </a>

                <a id="view_roles_link" href="#" style="background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 12px; padding: 14px; text-decoration: none; display: block; transition: all 0.15s ease;" onmouseover="this.style.borderColor='#A5B4FC'; this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='#C7D2FE'; this.style.transform='none'">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <span style="font-size: 11px; font-weight: 800; color: #3730A3; text-transform: uppercase;">Assigned Roles</span>
                        <i class="fa-solid fa-shield-halved" style="color: #4F46E5; font-size: 13px;"></i>
                    </div>
                    <div id="view_roles_count" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 800; color: #4338CA;">0 Roles</div>
                    <div style="font-size: 11px; color: #3730A3; margin-top: 4px; font-weight: 600;">View RBAC Roles &rarr;</div>
                </a>
            </div>

            <!-- Metadata -->
            <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; color: #94A3B8; border-top: 1px solid #F1F5F9; padding-top: 14px;">
                <span>Registered: <strong id="view_created_at" style="color: #64748B;">-</strong></span>
                <span>Team ID: <strong id="view_team_id" style="font-family: monospace; color: #64748B;">#</strong></span>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 16px 24px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <div>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('team.delete') || auth()->user()->hasPermission('team.edit'))
                <form id="view_delete_form" method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this team?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;" onmouseover="this.style.background='#FCA5A5'" onmouseout="this.style.background='#FEE2E2'">
                        <i class="fa-solid fa-trash-can"></i> Delete Team
                    </button>
                </form>
                @endif
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="document.getElementById('viewTeamModal').style.display='none'" style="background: #FFFFFF; color: #475569; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                    Close
                </button>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('team.edit'))
                <button type="button" id="view_edit_btn" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 8px; padding: 8px 18px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Team
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function openAddTeamModal() {
    document.getElementById('add_team_name').value = '';
    document.getElementById('add_team_slug').value = '';
    delete document.getElementById('add_team_slug').dataset.manual;
    document.getElementById('addTeamModal').style.display = 'flex';
}

function autoSlug(val) {
    const slugInput = document.getElementById('add_team_slug');
    if (!slugInput.dataset.manual) {
        slugInput.value = val.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const slugInput = document.getElementById('add_team_slug');
    if (slugInput) {
        slugInput.addEventListener('input', function() {
            this.dataset.manual = 'true';
        });
    }
});

function openViewTeamModal(data) {
    document.getElementById('view_team_name').innerText = data.name || 'Team Details';
    document.getElementById('view_team_slug').innerText = data.slug || '';
    document.getElementById('view_team_desc').innerText = data.description || 'No description provided.';
    document.getElementById('view_team_id').innerText = '#' + data.id;
    document.getElementById('view_created_at').innerText = data.created_at || 'Recently';

    // Status badge
    const badge = document.getElementById('view_team_status_badge');
    if (data.status === 'active') {
        badge.innerText = 'ACTIVE';
        badge.style.background = '#DCFCE7';
        badge.style.color = '#15803D';
    } else {
        badge.innerText = 'INACTIVE';
        badge.style.background = '#FEE2E2';
        badge.style.color = '#DC2626';
    }

    // Head assignment
    const headAssigned = document.getElementById('view_head_assigned');
    const headUnassigned = document.getElementById('view_head_unassigned');
    if (data.head_name) {
        headAssigned.style.display = 'flex';
        headUnassigned.style.display = 'none';
        document.getElementById('view_head_name').innerText = data.head_name;
        document.getElementById('view_head_email').innerText = data.head_email || '';
        document.getElementById('view_head_avatar').innerText = data.head_avatar || 'H';
    } else {
        headAssigned.style.display = 'none';
        headUnassigned.style.display = 'flex';
    }

    // Counts & Links
    document.getElementById('view_members_count').innerText = (data.members_count || 0) + ' Staff';
    document.getElementById('view_staff_link').href = data.staff_url || '#';

    document.getElementById('view_roles_count').innerText = (data.roles_count || 0) + ' Roles';
    document.getElementById('view_roles_link').href = data.roles_url || '#';

    // Delete form
    const delForm = document.getElementById('view_delete_form');
    if (delForm && data.delete_url) {
        delForm.action = data.delete_url;
    }

    // Edit button trigger
    const editBtn = document.getElementById('view_edit_btn');
    if (editBtn && data.edit_data) {
        editBtn.onclick = function() {
            document.getElementById('viewTeamModal').style.display = 'none';
            openEditTeamModal(data.edit_data);
        };
    }

    document.getElementById('viewTeamModal').style.display = 'flex';
}

function openEditTeamModal(data) {
    document.getElementById('editTeamForm').action = data.update_url;
    document.getElementById('edit_team_name').value = data.name || '';
    document.getElementById('edit_team_slug').value = data.slug || '';
    document.getElementById('edit_team_desc').value = data.description || '';
    document.getElementById('edit_team_status').value = data.status || 'active';
    document.getElementById('editTeamModal').style.display = 'flex';
}

// Live Search for Teams
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('teamsLiveSearch');
    const clearBtn = document.getElementById('teamsSearchClearBtn');
    if (!searchInput) return;

    const desktopRows = document.querySelectorAll('.teams-table-row');
    const mobileCards = document.querySelectorAll('.teams-mobile-cards > div');
    const titleCount = document.getElementById('teamsMatchCount');
    const summaryCount = document.getElementById('teamsShowingCount');
    const summaryLast = document.getElementById('teamsShowingLast');
    const summaryTotal = document.getElementById('teamsTotalCount');
    const paginationControls = document.querySelector('.teams-pagination-controls');
    const initialTotal = {{ $teams->total() }};
    const initialCount = {{ $teams->count() }};
    const initialFirst = {{ $teams->firstItem() ?? ($teams->count() > 0 ? 1 : 0) }};
    const initialLast = {{ $teams->lastItem() ?? $teams->count() }};

    function filterTeams() {
        const query = searchInput.value.toLowerCase().trim();
        if (clearBtn) {
            clearBtn.style.display = query.length > 0 ? 'flex' : 'none';
        }

        let matchCount = 0;

        // Desktop Table Rows Filter
        desktopRows.forEach(function(row) {
            const text = row.innerText.toLowerCase();
            const matches = !query || text.includes(query);
            row.style.display = matches ? '' : 'none';
            if (matches) matchCount++;
        });

        // Mobile Cards Filter
        mobileCards.forEach(function(card) {
            const text = card.innerText.toLowerCase();
            const matches = !query || text.includes(query);
            card.style.display = matches ? '' : 'none';
        });

        // Handle empty table state if 0 matches
        let noMatchRow = document.getElementById('teamsNoMatchRow');
        const tbody = document.querySelector('.teams-table tbody');
        if (tbody) {
            if (matchCount === 0 && query) {
                if (!noMatchRow) {
                    noMatchRow = document.createElement('tr');
                    noMatchRow.id = 'teamsNoMatchRow';
                    noMatchRow.innerHTML = `<td colspan="6" style="padding: 36px 20px; text-align: center; color: #64748B; font-size: 13px;">
                        <i class="fa-solid fa-magnifying-glass" style="font-size: 20px; color: #94A3B8; margin-bottom: 8px; display: block;"></i>
                        No operating teams found matching "<strong>${escapeHtml(query)}</strong>"
                    </td>`;
                    tbody.appendChild(noMatchRow);
                }
            } else if (noMatchRow) {
                noMatchRow.remove();
            }
        }

        // Update counts
        if (titleCount) titleCount.innerText = query ? matchCount : initialCount;
        if (summaryCount) summaryCount.innerText = matchCount > 0 ? 1 : 0;
        if (summaryLast) summaryLast.innerText = matchCount;
        if (summaryTotal) summaryTotal.innerText = query ? matchCount : initialTotal;

        // Toggle pagination visibility when filtered
        if (paginationControls) {
            paginationControls.style.display = query ? 'none' : 'flex';
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }

    searchInput.addEventListener('input', filterTeams);

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            filterTeams();
            searchInput.focus();
        });
    }

    // Run on initial load if search has pre-filled value
    if (searchInput.value.trim().length > 0) {
        filterTeams();
    }
});
</script>

@push('styles')
<style>
/* Teams Page Compact Height & Minimal Spacing */
.content-body {
    padding: 16px 28px 8px 28px !important;
}
.teams-table-card {
    margin-bottom: 6px !important;
}
.doxa-table-footer.teams-table-bottom-bar {
    padding: 10px 18px !important;
    border-top: 1px solid rgba(226, 232, 240, 0.85) !important;
    background: rgba(248, 250, 252, 0.75) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: wrap !important;
    gap: 10px !important;
    border-radius: 0 0 14px 14px !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}
.doxa-table-footer .doxa-pagination-wrapper {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}
.doxa-table-footer > div {
    width: auto !important;
    display: inline-flex !important;
    align-items: center !important;
}

/* Eliminate large gap below pagination to footer */
.main-wrapper {
    min-height: auto !important;
}
.app-footer {
    margin-top: 8px !important;
    padding: 10px 28px !important;
}

/* Teams Dark Theme Overrides */
html[data-theme="dark"] .doxa-table-footer.teams-table-bottom-bar {
    background: rgba(24, 29, 41, 0.95) !important;
    border-top-color: #232938 !important;
}
html[data-theme="dark"] .teams-pagination-summary {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .teams-pagination-summary strong {
    color: #F1F5F9 !important;
}
html[data-theme="dark"] .teams-search-card {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
}
html[data-theme="dark"] .teams-search-form input {
    background: #181D29 !important;
    border: 1px solid #2D3448 !important;
    color: #F1F5F9 !important;
}
html[data-theme="dark"] .teams-table-card {
    background: rgba(18, 22, 31, 0.98) !important;
    border: 1px solid #232938 !important;
}
html[data-theme="dark"] .teams-header-card {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .teams-thead-tr,
html[data-theme="dark"] .teams-table th {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
    color: #94A3B8 !important;
}
html[data-theme="dark"] .teams-table tbody tr {
    background: transparent !important;
    border-bottom: 1px solid #1E293B !important;
}
html[data-theme="dark"] .teams-table tbody tr:hover td {
    background: rgba(99, 102, 241, 0.08) !important;
}
html[data-theme="dark"] .team-head-name {
    color: #F1F5F9 !important;
}
html[data-theme="dark"] .team-staff-pill {
    background: rgba(16, 185, 129, 0.18) !important;
    color: #6EE7B7 !important;
    border: 1px solid rgba(16, 185, 129, 0.35) !important;
}
html[data-theme="dark"] .team-roles-pill {
    background: rgba(99, 102, 241, 0.2) !important;
    color: #A5B4FC !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
}
html[data-theme="dark"] .btn-manage-heads {
    background: #1E293B !important;
    color: #CBD5E1 !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .teams-badge-infra {
    background: rgba(16, 185, 129, 0.2) !important;
    color: #6EE7B7 !important;
    border: 1px solid rgba(16, 185, 129, 0.35) !important;
}
</style>
@endpush
@endsection
