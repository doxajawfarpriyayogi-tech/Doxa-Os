@extends('layouts.admin')

@section('title', 'Organization Teams')

@section('content')
<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);">
            <i class="fa-solid fa-people-group"></i>
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Organization Teams</h1>
                <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">8 DEPARTMENTS</span>
            </div>
        </div>
    </div>

    @if(auth()->user()->hasPermission('team.assign-head') || auth()->user()->isSuperAdmin())
    <div style="display: flex; align-items: center; gap: 10px;">
        <a href="{{ route('admin.team-heads.index') }}" style="background: #FFFFFF; color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <i class="fa-solid fa-user-tie" style="color: #6366F1;"></i> Manage Team Heads
        </a>
    </div>
    @endif
</div>

<!-- Search Bar -->
<div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 16px 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <form method="GET" action="{{ route('admin.teams.index') }}" style="display: flex; align-items: center; gap: 14px;">
        <div style="position: relative; flex: 1;">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 13px;"></i>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search teams by name, slug or description..." style="width: 100%; padding: 9px 14px 9px 36px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FAFAFA;">
        </div>
        <button type="submit" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 8px; padding: 9px 20px; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); transition: all 0.2s ease;">
            <i class="fa-solid fa-magnifying-glass" style="font-size: 11px; margin-right: 5px;"></i> Search
        </button>
        @if($search)
        <a href="{{ route('admin.teams.index') }}" style="background: #F1F5F9; color: #64748B; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 600; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 14px; text-decoration: none;">
            Reset
        </a>
        @endif
    </form>
</div>

<!-- Teams Table Card -->
<div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); overflow: hidden; margin-bottom: 24px;">
    <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-sitemap" style="color: #6366F1; font-size: 16px;"></i>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                All Operating Teams ({{ $teams->count() }})
            </h3>
        </div>
        <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
            Active Infrastructure
        </span>
    </div>

    <div style="width: 100%; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; table-layout: fixed;">
            <thead>
                <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                    <th style="padding: 12px 12px 12px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 30%;">TEAM / DEPARTMENT</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; width: 25%;">DEPARTMENT HEAD</th>
                    <th style="padding: 12px 6px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; width: 11%;">MEMBERS</th>
                    <th style="padding: 12px 6px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; width: 11%;">ROLES</th>
                    <th style="padding: 12px 6px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; width: 10%;">STATUS</th>
                    <th style="padding: 12px 20px 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; width: 13%;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $team)
                @php
                    $head = $team->activeHeadAssignment?->user;
                @endphp
                <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Team Info -->
                    <td style="padding: 11px 12px 11px 20px; overflow: hidden;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 34px; height: 34px; border-radius: 9px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                                <i class="fa-solid fa-people-group"></i>
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 800; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $team->name }}
                                </div>
                                @if($team->description)
                                <div style="font-size: 11px; color: #94A3B8; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $team->description }}">
                                    {{ $team->description }}
                                </div>
                                @else
                                <div style="font-family: monospace; font-size: 10.5px; color: #94A3B8; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $team->slug }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- Department Head -->
                    <td style="padding: 11px 10px; overflow: hidden;">
                        @if($head)
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; border-radius: 8px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800; flex-shrink: 0;">
                                {{ strtoupper(substr($head->name, 0, 1)) }}
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="font-size: 12px; font-weight: 700; color: #1E293B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $head->name }}">{{ $head->name }}</div>
                                <div style="font-size: 10.5px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $head->email }}">{{ $head->email }}</div>
                            </div>
                        </div>
                        @else
                        <span style="display: inline-flex; align-items: center; gap: 5px; color: #D97706; font-size: 11px; font-weight: 600; white-space: nowrap;">
                            <i class="fa-solid fa-circle-exclamation"></i> Not Assigned
                        </span>
                        @endif
                    </td>

                    <!-- Members Count -->
                    <td style="padding: 11px 6px; text-align: center;">
                        <a href="{{ route('admin.staff.index', ['team_id' => $team->id]) }}" style="background: #ECFDF5; color: #059669; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;" title="View Staff">
                            <i class="fa-solid fa-users" style="font-size: 9.5px;"></i> {{ $team->users_count }} Staff
                        </a>
                    </td>

                    <!-- Roles Count -->
                    <td style="padding: 11px 6px; text-align: center;">
                        <a href="{{ route('admin.roles.index', ['team_id' => $team->id]) }}" style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;" title="View Roles">
                            <i class="fa-solid fa-shield-halved" style="font-size: 9.5px;"></i> {{ $team->roles_count }} Roles
                        </a>
                    </td>

                    <!-- Status -->
                    <td style="padding: 11px 6px; text-align: center;">
                        @if(auth()->user()->isSuperAdmin())
                        <form method="POST" action="{{ route('admin.teams.toggleStatus', $team) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                                @if($team->status === 'active')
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
                            @if($team->status === 'active')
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
                    <td style="padding: 11px 20px 11px 10px; text-align: right;">
                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 5px;">
                            @if(auth()->user()->isSuperAdmin())
                            <button type="button" onclick="openEditTeamModal({{ json_encode([
                                'id' => $team->id,
                                'name' => $team->name,
                                'slug' => $team->slug,
                                'description' => $team->description ?? '',
                                'status' => $team->status,
                                'update_url' => route('admin.teams.update', $team)
                            ]) }})" style="width: 30px; height: 30px; border-radius: 7px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Edit Team" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                                <i class="fa-solid fa-pen-to-square" style="font-size: 11.5px;"></i>
                            </button>
                            <a href="{{ route('admin.team-heads.index') }}" style="width: 30px; height: 30px; border-radius: 7px; background: #F8FAFC; border: 1px solid #E2E8F0; color: #334155; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer; transition: all 0.15s ease;" title="Assign Head" onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='#F8FAFC'">
                                <i class="fa-solid fa-user-tie" style="font-size: 11.5px; color: #6366F1;"></i>
                            </a>
                            <a href="{{ route('admin.roles.index', ['team_id' => $team->id]) }}" style="width: 30px; height: 30px; border-radius: 7px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer; transition: all 0.15s ease;" title="Roles" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                                <i class="fa-solid fa-shield-halved" style="font-size: 11.5px;"></i>
                            </a>
                            @else
                            <a href="{{ route('admin.staff.index', ['team_id' => $team->id]) }}" style="width: 30px; height: 30px; border-radius: 7px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer; transition: all 0.15s ease;" title="Members" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                                <i class="fa-solid fa-users" style="font-size: 11.5px;"></i>
                            </a>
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
</div>

@if(isset($teams) && method_exists($teams, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $teams->links() }}
</div>
@endif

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

<script>
function openEditTeamModal(data) {
    document.getElementById('editTeamForm').action = data.update_url;
    document.getElementById('edit_team_name').value = data.name || '';
    document.getElementById('edit_team_slug').value = data.slug || '';
    document.getElementById('edit_team_desc').value = data.description || '';
    document.getElementById('edit_team_status').value = data.status || 'active';
    document.getElementById('editTeamModal').style.display = 'flex';
}
</script>
@endsection
