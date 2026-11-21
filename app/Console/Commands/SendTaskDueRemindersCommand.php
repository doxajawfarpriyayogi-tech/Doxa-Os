<?php

namespace App\Console\Commands;

use App\Services\Staff\TaskNotificationService;
use Illuminate\Console\Command;

class SendTaskDueRemindersCommand extends Command
{
    protected $signature = 'doxa:send-task-reminders';
    protected $description = 'Scan pending tasks and send push notifications and reminders to assigned staff based on due date proximity.';

    public function handle(TaskNotificationService $notificationService): int
    {
        $this->info('Starting automated task due date reminder scan...');

        $results = $notificationService->sendDailyTaskDueReminders();

        $this->info("Scan completed.");
        $this->line("• Total Active Tasks Scanned: {$results['total_scanned']}");
        $this->line("• Reminders Dispatched: {$results['reminders_sent']}");
        $this->line("• Overdue Tasks Flagged: {$results['overdue_count']}");

        return Command::SUCCESS;
    }
}
