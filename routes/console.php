<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('doxa:seed-clients', function () {
    require_once database_path('seeders/ClientProjectSeeder.php');
    (new \Database\Seeders\ClientProjectSeeder())->run();
    $this->info('Clients & Projects seeded successfully!');
});

Artisan::command('doxa:list-clients', function () {
    foreach (\App\Models\Client::all() as $c) {
        $this->line("Client #{$c->id}: {$c->name} | Company: {$c->company_name}");
    }
    $this->info("--- Projects ---");
    foreach (\App\Models\Project::with('client')->get() as $p) {
        $this->line("Project #{$p->id}: {$p->name} | Client: " . ($p->client->name ?? 'None'));
    }
});

Artisan::command('doxa:list-recordings', function () {
    $this->info("=== DOXA OS — CALL RECORDINGS ARCHIVE ===");
    $calls = \App\Models\CallLog::with(['lead', 'user'])->latest('start_time')->get();
    foreach ($calls as $c) {
        $leadName = $c->lead->name ?? ('Prospect #' . $c->lead_id);
        $recorder = $c->user->name ?? 'Unassigned';
        $time = $c->created_at ? $c->created_at->format('d M Y, h:i A') : 'N/A';
        $duration = sprintf('%02d:%02d mins', floor($c->duration_seconds / 60), $c->duration_seconds % 60);
        $recording = $c->recording_url ?? 'No Audio';
        $this->line("Call #{$c->id} | Lead: {$leadName} | Recorder: {$recorder} | Time: {$time} ({$duration}) | Recording: {$recording}");
    }
});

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

// 6. Daily Task Due Date Reminder & Escalations Scan at 09:00 AM
Schedule::command('doxa:send-task-reminders')->dailyAt('09:00');
