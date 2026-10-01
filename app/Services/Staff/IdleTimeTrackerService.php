<?php

namespace App\Services\Staff;

use App\DTOs\Attendance\HeartbeatPingDTO;
use App\Models\StaffActivityLog;
use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Support\Carbon;

class IdleTimeTrackerService
{
    public function recordPing(HeartbeatPingDTO $dto): void
    {
        $user = User::find($dto->userId);
        if (!$user) {
            return;
        }

        StaffActivityLog::create([
            'user_id' => $dto->userId,
            'ping_time' => now(),
            'is_active' => $dto->isActive,
            'window_title' => $dto->windowTitle,
            'ip_address' => $dto->ipAddress,
        ]);

        $user->update(['last_heartbeat_at' => now()]);

        // Increment active or idle seconds on today's attendance record
        $today = Carbon::today()->toDateString();
        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance) {
            if ($dto->isActive) {
                $attendance->increment('total_active_seconds', 30);
            } else {
                $attendance->increment('total_idle_seconds', 30);
            }
        }
    }
}
