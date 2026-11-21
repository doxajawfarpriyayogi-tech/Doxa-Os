<?php

namespace App\Listeners;

use App\Events\StaffLoggedInEvent;
use App\Models\StaffAttendance;
use Illuminate\Support\Carbon;

class MarkAttendancePresentListener
{
    public function handle(StaffLoggedInEvent $event): void
    {
        $user = $event->user;

        // Super Admin, external clients and partners are exempt from attendance tracking
        if ($user->isSuperAdmin() || in_array($user->role, ['super_admin', 'client', 'digital_partner'], true)) {
            return;
        }

        $today = Carbon::today()->toDateString();
        $isStaffOrIntern = !str_ends_with((string)$user->role, '_head') && !in_array($user->role, ['admin', 'super_admin'], true);

        StaffAttendance::firstOrCreate(
            [
                'business_id' => $user->business_id ?? 1,
                'user_id' => $user->id,
                'date' => $today,
            ],
            [
                'login_time' => now(),
                'status' => 'PRESENT',
                'login_ip' => $event->ip,
                'login_device' => $event->userAgent,
                'is_logout_locked' => $isStaffOrIntern ? 1 : 0,
            ]
        );

        $user->update([
            'last_login_at' => now(),
            'last_heartbeat_at' => now(),
        ]);
    }
}
