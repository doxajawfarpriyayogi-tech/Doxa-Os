<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 1. Check server/domain renewals daily at 08:00 AM
Schedule::command('nexus:check-renewals')->dailyAt('08:00');

// 2. Scan and escalate overdue follow-ups every 15 minutes
Schedule::command('nexus:escalate-followups')->everyFifteenMinutes();

// 3. Process idle time chunks from heartbeat gaps every 5 minutes
Schedule::command('nexus:calculate-idle-time')->everyFiveMinutes();

// 4. Nightly attendance reconciliation and lock checks at 23:59 PM
Schedule::command('nexus:reconcile-daily-attendance')->dailyAt('23:59');

// 5. Daily Meta Campaign Insights Sync at 06:00 AM
Schedule::command('meta:sync-insights')->dailyAt('06:00');
