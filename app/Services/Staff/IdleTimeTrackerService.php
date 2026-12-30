<?php

namespace App\Services\Staff;

use App\DTOs\Attendance\HeartbeatPingDTO;
use App\Models\StaffActivityLog;
use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Support\Carbon;

class IdleTimeTrackerService
{
    public function recordPing(HeartbeatPingDTO $dto, string $source = 'desktop_agent', ?int $businessId = null): ?StaffAttendance
    {
        $user = User::find($dto->userId);
        if (!$user) {
            return null;
        }

        $now = now();
        $today = Carbon::today()->toDateString();

        // Deduplicate pings when both Chrome tab & Desktop Agent are open simultaneously
        $elapsed = $user->last_heartbeat_at
            ? (int) $user->last_heartbeat_at->diffInSeconds($now)
            : 30;

        if ($user->last_heartbeat_at && $elapsed < 20) {
            return StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();
        }

        // Cap a single ping's credit at 60s so post-sleep gaps are not counted as active work
        $creditSeconds = min(max($elapsed, 1), 60);

        $attendance = StaffAttendance::firstOrCreate(
            [
                'user_id' => $user->id,
                'date'    => $today,
            ],
            [
                'business_id'          => $businessId ?? ($user->business_id ?? 1),
                'login_time'           => $now,
                'logout_time'          => $now,
                'status'               => 'PRESENT',
                'device_status'        => $dto->isActive ? 'ONLINE' : 'IDLE',
                'is_session_closed'    => false,
                'login_ip'             => $dto->ipAddress,
                'login_device'         => $source === 'desktop_agent' ? 'DoxaOS Windows Agent' : 'DoxaOS Web',
                'last_source'          => $source,
                'total_active_seconds' => 0,
                'total_idle_seconds'   => 0,
                'is_logout_locked'     => true,
            ]
        );

        if ($dto->isActive) {
            $attendance->increment('total_active_seconds', $creditSeconds);
        } else {
            $attendance->increment('total_idle_seconds', $creditSeconds);
        }

        $attendance->update([
            'logout_time'       => $now,
            'device_status'     => $dto->isActive ? 'ONLINE' : 'IDLE',
            'is_session_closed' => false,
            'last_source'       => $source,
        ]);

        $user->update(['last_heartbeat_at' => $now]);

        StaffActivityLog::create([
            'user_id'      => $dto->userId,
            'ping_time'    => $now,
            'is_active'    => $dto->isActive,
            'window_title' => $dto->windowTitle,
            'ip_address'   => $dto->ipAddress,
        ]);

        return $attendance->fresh();
    }
}
