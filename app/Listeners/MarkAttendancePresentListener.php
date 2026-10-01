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
        $today = Carbon::today()->toDateString();

        $attendance = StaffAttendance::firstOrCreate(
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
                'is_logout_locked' => in_array($user->role, ['developer', 'content_creator', 'telecaller', 'field_connect'], true) ? 1 : 0,
            ]
        );

        $user->update([
            'last_login_at' => now(),
            'last_heartbeat_at' => now(),
        ]);
    }
}
