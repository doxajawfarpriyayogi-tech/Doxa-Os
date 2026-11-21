<?php

namespace App\Services\Staff;

use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Support\Carbon;

class AttendanceService
{
    public function punchIn(User $user, ?string $ip = null, ?string $device = null): ?StaffAttendance
    {
        // Super Admin, external clients and partners are exempt from attendance tracking
        if ($user->isSuperAdmin() || in_array($user->role, ['super_admin', 'client', 'digital_partner'], true)) {
            return null;
        }

        $today = Carbon::today()->toDateString();
        $isStaffOrIntern = !str_ends_with((string)$user->role, '_head') && !in_array($user->role, ['admin', 'super_admin'], true);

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
                'is_logout_locked' => $isStaffOrIntern ? 1 : 0,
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
