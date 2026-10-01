<?php

namespace App\Services\Staff;

use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Support\Carbon;

class LogoutGateService
{
    public function canLogout(User $user): bool
    {
        if (in_array($user->role, ['super_admin', 'client', 'digital_partner', 'sub_admin_accounts', 'accountant'], true)) {
            return true;
        }

        $today = Carbon::today()->toDateString();
        return TaskWorkLog::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->exists();
    }
}
