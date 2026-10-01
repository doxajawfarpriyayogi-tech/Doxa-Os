<?php

namespace App\Services\Staff;

use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Support\Carbon;

class AttendanceService
{
    public function punchIn(User $user, ?string $ip = null, ?string $device = null): StaffAttendance
    {
        $today = Carbon::today()->toDateString();

        return StaffAttendance::firstOrCreate(
            [
                'business_id' => $user->business_id ?? 1,
                'user_id' => $user->id,
                'date' => $today,
            ],
            [
                'login_time' => now(),
                'status' => 'PRESENT',
                'login_ip' => $ip,
                'login_device' => $device,
                'is_logout_locked' => in_array($user->role, ['developer', 'content_creator', 'telecaller'], true) ? 1 : 0,
            ]
        );
    }

    public function punchOut(User $user): ?StaffAttendance
    {
        $today = Carbon::today()->toDateString();
        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance) {
            $attendance->update([
                'logout_time' => now(),
            ]);
        }

        return $attendance;
    }
}
