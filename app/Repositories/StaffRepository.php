<?php

namespace App\Repositories;

use App\Models\StaffAttendance;
use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Support\Carbon;

class StaffRepository
{
    public function getTodayAttendanceMatrix(): array
    {
        $today = Carbon::today()->toDateString();
        $staffUsers = User::where('is_active', true)
            ->where('role', '!=', 'super_admin')
            ->where('role', '!=', 'client')
            ->where('role', '!=', 'digital_partner')
            ->whereDoesntHave('roles', fn($r) => $r->where('slug', 'super-admin'))
            ->with(['attendance' => function ($q) use ($today) {
                $q->whereDate('date', $today);
            }, 'staffProfile'])
            ->orderBy('name', 'asc')
            ->get();

        $matrix = [];
        foreach ($staffUsers as $user) {
            $att = $user->attendance->first();
            $hasReport = TaskWorkLog::where('user_id', $user->id)
                ->whereDate('work_date', $today)
                ->exists();

            $activeMinutes = $att ? round($att->total_active_seconds / 60) : 0;
            $idleMinutes = $att ? round($att->total_idle_seconds / 60) : 0;

            $matrix[] = [
                'user' => $user,
                'status' => $att ? $att->status : 'ABSENT',
                'login_time' => $att?->login_time?->format('h:i A') ?? '--:--',
                'active_hours' => round($activeMinutes / 60, 1),
                'idle_hours' => round($idleMinutes / 60, 1),
                'has_report' => $hasReport,
            ];
        }

        return $matrix;
    }
}
