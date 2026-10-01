@extends('layouts.admin')

@section('title', 'Organization: Team Heads Management')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Organization Team Heads</h1>
                    <span style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">LEADERSHIP MATRIX</span>
                </div>
                <p style="font-size: 13px; color: #64748B; margin: 3px 0 0 0;">Assign and manage designated Leadership Heads across all DoxaOS operating teams.</p>
            </div>
        </div>

        <div>
            <a href="{{ route('admin.roles.index') }}" style="background: #FFFFFF; color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-shield-halved"></i> Role Management
            </a>
        </div>
    </div>

    @if(session('success'))
    <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; color: #065F46; font-size: 13px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- 8 Teams Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; box-sizing: border-box;">
        @foreach($teams as $team)
        @php
            $activeHead = $team->activeHeadAssignment?->user;
        @endphp
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between; box-sizing: border-box; min-width: 0;">
            <div>
                <!-- Team Header -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15.5px; font-weight: 800; color: #0F172A; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $team->name }}</h3>
                            <span style="font-size: 11px; font-family: monospace; color: #64748B;">{{ $team->slug }}</span>
                        </div>
                    </div>
                    <span style="background: #DCFCE7; color: #15803D; font-size: 10.5px; font-weight: 800; padding: 2px 8px; border-radius: 9999px; flex-shrink: 0;">
                        ACTIVE TEAM
                    </span>
                </div>

                @if($team->description)
                <p style="font-size: 12px; color: #64748B; margin: 0 0 16px 0; line-height: 1.4;">
                    {{ $team->description }}
                </p>
                @endif

                <!-- Active Head Box -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; margin-bottom: 16px; box-sizing: border-box;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                        Current Department Head
                    </div>

                    @if($activeHead)
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 42px; height: 42px; border-radius: 10px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 800; flex-shrink: 0;">
                            {{ strtoupper(substr($activeHead->name, 0, 1)) }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $activeHead->name }}
                            </div>
                            <div style="font-size: 11.5px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $activeHead->email }}
                            </div>
                            <div style="font-size: 11px; color: #94A3B8; margin-top: 2px;">
                                Assigned {{ $team->activeHeadAssignment->assigned_at?->format('M d, Y') ?? 'Recently' }}
                            </div>
                        </div>
                    </div>
                    @else
                    <div style="display: flex; align-items: center; gap: 8px; color: #D97706; font-size: 12.5px; font-weight: 600;">
                        <i class="fa-solid fa-circle-exclamation" style="flex-shrink: 0;"></i>
                        <span>No Team Head assigned currently</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Reassign Head Form -->
            <form method="POST" action="{{ route('admin.team-heads.assign') }}" style="border-top: 1px solid #F1F5F9; padding-top: 14px; width: 100%; box-sizing: border-box;">
                @csrf
                <input type="hidden" name="team_id" value="{{ $team->id }}">

                <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 6px;">
                    {{ $activeHead ? 'Reassign / Change Team Head' : 'Assign Team Head' }}
                </label>

                <div style="display: flex; gap: 8px; align-items: center; width: 100%; box-sizing: border-box;">
                    <select name="user_id" required style="flex: 1; min-width: 0; width: 100%; padding: 8px 10px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FFFFFF; box-sizing: border-box; text-overflow: ellipsis;">
                        <option value="">-- Select Staff --</option>
                        @foreach($allStaff as $staff)
                            <option value="{{ $staff->id }}" {{ ($activeHead && $activeHead->id === $staff->id) ? 'selected' : '' }}>
                                {{ $staff->name }} ({{ $staff->staffProfile->designation ?? 'Staff' }})
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" style="flex-shrink: 0; background: linear-gradient(135deg, #0F172A, #1E293B); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 700; border: none; border-radius: 8px; padding: 8px 14px; cursor: pointer; white-space: nowrap; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); transition: all 0.2s ease;">
                        <i class="fa-solid fa-check"></i> Assign
                    </button>
                </div>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
