<?php

namespace App\Console\Commands;

use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CloseIdleActivitySessionsCommand extends Command
{
    protected $signature = 'nexus:calculate-idle-time';
    protected $description = 'Process idle time chunks from heartbeat gaps.';

    public function handle(): int
    {
        $cutoff = Carbon::now()->subMinutes(3);
        $idleUsers = User::where('last_heartbeat_at', '<', $cutoff)
            ->whereNotNull('last_heartbeat_at')
            ->get();

        $today = Carbon::today()->toDateString();

        foreach ($idleUsers as $user) {
            $attendance = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', $today)
                ->first();

            if ($attendance) {
                // Add idle chunk
                $attendance->increment('total_idle_seconds', 60);
            }
        }

        return Command::SUCCESS;
    }
}
