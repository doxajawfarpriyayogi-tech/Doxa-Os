@extends('layouts.admin')

@section('title', 'Role Details: ' . $role->name)

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Top Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <a href="{{ route('admin.roles.index') }}" style="width: 40px; height: 40px; border-radius: 10px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #475569; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-arrow-left" style="font-size: 14px;"></i>
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">{{ $role->name }}</h1>
                    @if($role->is_system_role)
                    <span style="background: linear-gradient(135deg, #4338CA, #6366F1); color: #FFFFFF; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 6px; letter-spacing: 0.4px;">
                        SYSTEM ROLE
                    </span>
                    @endif
                </div>
                <p style="font-size: 12.5px; font-family: monospace; color: #64748B; margin: 2px 0 0 0;">{{ $role->slug }}</p>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            @if(auth()->user()->hasPermission('staff.assign') || auth()->user()->hasPermission('role.edit'))
            <a href="{{ route('admin.roles.users', $role) }}" style="background: #FFFFFF; color: #16A34A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #BBF7D0; border-radius: 10px; padding: 10px 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-user-plus"></i> Assign Users ({{ $role->users->count() }})
            </a>
            @endif

            @if(auth()->user()->hasPermission('role.edit'))
            <a href="{{ route('admin.roles.edit', $role) }}" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);">
                <i class="fa-solid fa-pen-to-square"></i> Edit Role
            </a>
            @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start;">
        <!-- Left Column: Role Details Summary (Sticky) -->
        <div style="display: flex; flex-direction: column; gap: 20px; position: sticky; top: 80px;">
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 16px 0;">
                    Role Overview
                </h3>

                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase;">Team Scope</div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #1E293B; margin-top: 2px;">
                            {{ $role->team ? $role->team->name : 'Global / Organization-Wide' }}
                        </div>
                    </div>

                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase;">Status</div>
                        <div style="margin-top: 4px;">
                            @if($role->status === 'active')
                            <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">Active</span>
                            @else
                            <span style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px;">Inactive</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase;">Description</div>
                        <div style="font-size: 13px; color: #475569; margin-top: 2px; line-height: 1.4;">
                            {{ $role->description ?: 'No description provided.' }}
                        </div>
                    </div>

                    <div style="padding-top: 12px; border-top: 1px solid #F1F5F9;">
                        <div style="display: flex; justify-content: space-between; font-size: 12px; color: #64748B; margin-bottom: 6px;">
                            <span>Permissions Granted:</span>
                            <strong style="color: #4F46E5;">{{ $role->permissions->count() }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 12px; color: #64748B; margin-bottom: 6px;">
                            <span>Assigned Staff:</span>
                            <strong style="color: #16A34A;">{{ $role->users->count() }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 12px; color: #64748B;">
                            <span>Created:</span>
                            <span>{{ $role->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Staff Summary List -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                        Assigned Staff
                    </h3>
                    <span style="background: #F1F5F9; color: #475569; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 9999px;">
                        {{ $role->users->count() }}
                    </span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px; max-height: 380px; overflow-y: auto;">
                    @forelse($role->users as $u)
                    <div style="display: flex; align-items: center; gap: 10px; padding: 8px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">
                            {{ substr($u->name, 0, 1) }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 12.5px; font-weight: 700; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $u->name }}</div>
                            <div style="font-size: 11px; color: #64748B;">{{ $u->email }}</div>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 20px 0; color: #94A3B8; font-size: 12.5px;">
                        No staff members assigned to this role yet.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Permission Matrix -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-key" style="color: #6366F1;"></i> Granted Permissions ({{ $role->permissions->count() }})
                    </h3>
                    <p style="font-size: 12.5px; color: #64748B; margin: 3px 0 0 0;">Granular module actions accessible to users in this role.</p>
                </div>

                @if(auth()->user()->hasPermission('role.assign-permission'))
                <a href="{{ route('admin.roles.permissions', $role) }}" style="background: #FEF3C7; color: #B45309; font-size: 12px; font-weight: 700; border: 1px solid #FDE68A; border-radius: 8px; padding: 7px 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-key"></i> Modify Permissions
                </a>
                @endif
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
                @forelse($permissionsByModule as $moduleName => $permissions)
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px;">
                        <span style="background: #EEF2FF; color: #4F46E5; width: 24px; height: 24px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 10.5px; font-weight: 800;">
                            {{ substr(strtoupper($moduleName), 0, 2) }}
                        </span>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 800; color: #0F172A; margin: 0; text-transform: uppercase; letter-spacing: 0.04em;">
                            {{ $moduleName }}
                        </h4>
                        <span style="background: #E2E8F0; color: #475569; font-size: 10.5px; font-weight: 700; padding: 1px 6px; border-radius: 9999px;">
                            {{ $permissions->count() }}
                        </span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px;">
                        @foreach($permissions as $perm)
                        <div style="display: flex; align-items: center; gap: 8px; padding: 6px 10px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 6px;">
                            <i class="fa-solid fa-check" style="color: #16A34A; font-size: 11px;"></i>
                            <div>
                                <div style="font-size: 12px; font-weight: 700; color: #1E293B;">{{ $perm->name }}</div>
                                <div style="font-size: 10px; font-family: monospace; color: #94A3B8;">{{ $perm->slug }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 48px; color: #94A3B8;">
                    <i class="fa-solid fa-shield-halved" style="font-size: 32px; color: #CBD5E1; margin-bottom: 10px;"></i>
                    <p style="font-size: 13px; font-weight: 600; margin: 0;">No permissions currently assigned to this role.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
