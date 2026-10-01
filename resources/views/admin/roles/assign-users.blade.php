@extends('layouts.admin')

@section('title', 'Assign Staff to Role: ' . $role->name)

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <a href="{{ route('admin.roles.index') }}" style="width: 40px; height: 40px; border-radius: 10px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #475569; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-arrow-left" style="font-size: 14px;"></i>
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Assign Staff to Role</h1>
                    <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">{{ $role->name }}</span>
                </div>
                <p style="font-size: 13px; color: #64748B; margin: 3px 0 0 0;">Assign company team members and grant them the permissions of this role.</p>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <!-- Role Switcher -->
            <label style="font-size: 12px; font-weight: 700; color: #64748B;">Switch Role:</label>
            <select onchange="window.location.href = this.value;" style="padding: 8px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; background: #FFFFFF; outline: none;">
                @foreach($allRoles as $r)
                    <option value="{{ route('admin.roles.users', $r) }}" {{ $r->id === $role->id ? 'selected' : '' }}>
                        {{ $r->name }} ({{ $r->users()->count() }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if(session('success'))
    <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; color: #065F46; font-size: 13px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <div style="display: grid; grid-template-columns: 380px 1fr; gap: 24px; align-items: start;">
        <!-- Left: Quick Assign Form Card -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-user-plus" style="color: #10B981;"></i> Add Staff Member
            </h3>

            <form method="POST" action="{{ route('admin.roles.users.update', $role) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="action" value="assign">

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Select Staff Member <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="user_id" required style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FFFFFF;">
                        <option value="">-- Choose Employee --</option>
                        @foreach($allStaff as $staff)
                            @php
                                $alreadyAssigned = $role->users->contains('id', $staff->id);
                            @endphp
                            <option value="{{ $staff->id }}" {{ $alreadyAssigned ? 'disabled' : '' }}>
                                {{ $staff->name }} ({{ $staff->email }}) {{ $alreadyAssigned ? '— [Already in role]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 20px; padding: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px; color: #64748B;">
                    <i class="fa-solid fa-circle-info" style="color: #6366F1; margin-right: 4px;"></i>
                    When assigned, the staff member immediately inherits all <strong>{{ $role->permissions->count() }} permissions</strong> granted to this role.
                </div>

                <button type="submit" style="width: 100%; background: linear-gradient(135deg, #10B981, #059669); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 8px; padding: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                    <i class="fa-solid fa-plus"></i> Assign to {{ $role->name }}
                </button>
            </form>
        </div>

        <!-- Right: Assigned Staff Table Card -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); overflow: hidden;">
            <div style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-users" style="color: #6366F1; font-size: 15px;"></i>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                        Currently Assigned Staff Members
                    </h3>
                </div>
                <span style="background: #ECFDF5; color: #059669; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                    {{ $role->users->count() }} Active Users
                </span>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                            <th style="padding: 12px 24px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">STAFF MEMBER</th>
                            <th style="padding: 12px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">EMP CODE</th>
                            <th style="padding: 12px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">DEPARTMENT</th>
                            <th style="padding: 12px 20px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase;">STATUS</th>
                            <th style="padding: 12px 24px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; text-align: right;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($role->users as $user)
                        <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 14px 24px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 700; color: #0F172A;">
                                            {{ $user->name }}
                                        </div>
                                        <div style="font-size: 11.5px; color: #64748B;">
                                            {{ $user->email }} &bull; {{ $user->phone }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td style="padding: 14px 20px;">
                                <span style="font-family: monospace; font-size: 12px; background: #F1F5F9; color: #334155; padding: 3px 8px; border-radius: 6px;">
                                    {{ $user->staffProfile->employee_code ?? 'EMP-' . $user->id }}
                                </span>
                            </td>

                            <td style="padding: 14px 20px;">
                                <div style="font-size: 12.5px; font-weight: 700; color: #334155;">
                                    {{ $user->staffProfile->department ?? 'General' }}
                                </div>
                                <div style="font-size: 11px; color: #94A3B8;">
                                    {{ $user->staffProfile->designation ?? 'Staff' }}
                                </div>
                            </td>

                            <td style="padding: 14px 20px;">
                                @if($user->is_active)
                                <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 3px 9px; border-radius: 9999px;">Active</span>
                                @else
                                <span style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 9999px;">Inactive</span>
                                @endif
                            </td>

                            <td style="padding: 14px 24px; text-align: right;">
                                <form method="POST" action="{{ route('admin.roles.users.update', $role) }}" style="display: inline;" onsubmit="return confirm('Remove {{ $user->name }} from {{ $role->name }}?');">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                    <button type="submit" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; border-radius: 6px; padding: 6px 12px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-user-minus"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 40px; text-align: center; color: #94A3B8;">
                                <i class="fa-solid fa-users" style="font-size: 30px; color: #CBD5E1; margin-bottom: 10px;"></i>
                                <p style="font-size: 13px; font-weight: 600; margin: 0;">No staff members are assigned to this role yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
