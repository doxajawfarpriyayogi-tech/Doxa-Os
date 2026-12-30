<?php

namespace App\Console\Commands;

use App\Models\StaffAttendance;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CloseIdleActivitySessionsCommand extends Command
{
    protected $signature = 'nexus:calculate-idle-time';
    protected $description = 'Finalize open attendance sessions after heartbeat timeout (power-off / disconnect failsafe).';

    public function handle(): int
    {
        $timeoutMinutes = (int) config('doxa.idle_timeout_minutes', 3);
        $cutoff = Carbon::now()->subMinutes($timeoutMinutes);
        $today = Carbon::today()->toDateString();

        $staleAttendances = StaffAttendance::with('user')
            ->whereDate('date', $today)
            ->where('is_session_closed', false)
            ->whereHas('user', function ($q) use ($cutoff) {
                $q->whereNotNull('last_heartbeat_at')
                  ->where('last_heartbeat_at', '<', $cutoff);
            })
            ->get();

        foreach ($staleAttendances as $attendance) {
            $lastSeen = $attendance->user->last_heartbeat_at ?? now();

            $attendance->update([
                'logout_time'       => $lastSeen,
                'device_status'     => 'OFFLINE',
                'is_session_closed' => true,
            ]);
        }

        $this->info("Finalized {$staleAttendances->count()} offline session(s).");

        return Command::SUCCESS;
    }
}
