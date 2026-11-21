<?php

namespace App\Services\Staff;

use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Support\Carbon;

class LogoutGateService
{
    public function canLogout(User $user): bool
    {
        // Super Admin, Department Heads, and Admins can log out freely
        if ($user->isSuperAdmin() 
            || str_ends_with((string)$user->role, '_head') 
            || $user->isTeamHead() 
            || in_array($user->role, ['super_admin', 'client', 'digital_partner', 'admin'], true)) {
            return true;
        }

        $today = Carbon::today()->toDateString();
        return TaskWorkLog::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->exists();
    }
}
