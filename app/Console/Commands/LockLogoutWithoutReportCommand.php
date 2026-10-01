<?php

namespace App\Console\Commands;

use App\Models\StaffAttendance;
use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class LockLogoutWithoutReportCommand extends Command
{
    protected $signature = 'nexus:reconcile-daily-attendance';
    protected $description = 'Nightly attendance reconciliation and lock checks at 23:59.';

    public function handle(): int
    {
        $today = Carbon::today()->toDateString();
        $attendances = StaffAttendance::whereDate('date', $today)->get();

        foreach ($attendances as $att) {
            $hasReport = TaskWorkLog::where('user_id', $att->user_id)
                ->whereDate('work_date', $today)
                ->exists();

            if (!$hasReport && in_array($att->user->role, ['developer', 'content_creator', 'telecaller'], true)) {
                $att->update(['is_logout_locked' => 1]);
            }
        }

        $this->info('Nightly attendance reconciliation completed.');
        return Command::SUCCESS;
    }
}
