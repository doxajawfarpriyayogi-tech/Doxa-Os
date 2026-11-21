<?php

namespace App\Services\Staff;

use App\Jobs\SendFirebasePushNotificationJob;
use App\Jobs\SendWhatsAppNotificationJob;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TaskNotificationService
{
    /**
     * Send Instant Push & In-App Notification strictly to the assigned staff member,
     * and schedule their auto-reminder before the due date.
     */
    public function notifyAssignedStaff(Task $task, ?User $assignedBy = null): void
    {
        $task->loadMissing(['project', 'assignedUser']);
        $assignedUser = $task->assignedUser;

        if (!$assignedUser) {
            Log::warning("TaskNotificationService: Task #{$task->id} has no assigned user.");
            return;
        }

        $assignerName = $assignedBy ? $assignedBy->name : 'Team Head';
        $projectName = $task->project ? $task->project->name : 'General Project';
        $dueDateFormatted = $task->due_date ? Carbon::parse($task->due_date)->format('d M Y') : 'No deadline';
        $priorityLabel = strtoupper($task->priority ?? 'MEDIUM');

        // 1. In-App Notification (Database - displayed in Staff Portal)
        Notification::create([
            'user_id'    => $assignedUser->id,
            'type'       => 'TASK_ASSIGNED',
            'title'      => "🎯 New Task Assigned: {$task->title}",
            'message'    => "Assigned by {$assignerName} for [{$projectName}]. Priority: {$priorityLabel} | Due: {$dueDateFormatted}.",
            'action_url' => route('admin.staff.worklog.create'),
        ]);

        // 2. Instant Push Notification (FCM / Mobile App / Web Push)
        if (!empty($assignedUser->fcm_token)) {
            SendFirebasePushNotificationJob::dispatch(
                $assignedUser->fcm_token,
                "🎯 New Task: {$task->title}",
                "Project: {$projectName} | Priority: {$priorityLabel} | Due: {$dueDateFormatted}",
                [
                    'task_id'    => (string)$task->id,
                    'project_id' => (string)$task->project_id,
                    'action'     => 'open_task',
                ]
            );
        }

        // 3. Instant WhatsApp Notification (if staff phone is available)
        if (!empty($assignedUser->phone)) {
            $waMessage = "Hello *{$assignedUser->name}*,\n\n"
                . "🎯 *New Task Assigned to You!*\n\n"
                . "• *Task:* {$task->title}\n"
                . "• *Project:* {$projectName}\n"
                . "• *Priority:* {$priorityLabel}\n"
                . "• *Due Date:* {$dueDateFormatted}\n"
                . "• *Assigned By:* {$assignerName}\n\n"
                . ($task->description ? "📝 *Notes:* " . trim($task->description) . "\n\n" : "")
                . "👉 Please review your task and submit your daily work log before evening checkout!\n\n"
                . "_Doxa Business OS_";

            SendWhatsAppNotificationJob::dispatch($assignedUser->phone, $waMessage);
        }

        // 4. Create an automated reminder in the reminders table before the due date
        $this->createInitialReminderRecord($task, $assignedUser, $projectName, $dueDateFormatted, $assignedBy);

        Log::info("TaskNotificationService: Instant notifications dispatched exclusively to Staff #{$assignedUser->id} ({$assignedUser->name}) for Task #{$task->id}");
    }

    /**
     * Create an auto reminder record for the assigned user in the reminders table.
     */
    protected function createInitialReminderRecord(Task $task, User $assignedUser, string $projectName, string $dueDateFormatted, ?User $assignedBy = null): void
    {
        if (!$task->due_date) {
            return;
        }

        $dueCarbon = Carbon::parse($task->due_date)->startOfDay();
        $today = Carbon::today();

        // If due date is in the future (> 1 day), set reminder 1 day before at 09:30 AM
        if ($dueCarbon->diffInDays($today) >= 2) {
            $remindAt = $dueCarbon->copy()->subDay()->setTime(9, 30);
        } else {
            // Due today or tomorrow, remind at 10:00 AM today
            $remindAt = Carbon::now()->setTime(10, 0);
            if ($remindAt->isPast()) {
                $remindAt = Carbon::now()->addHour();
            }
        }

        Reminder::create([
            'business_id'  => $assignedUser->business_id ?? 1,
            'user_id'      => $assignedUser->id,
            'created_by'   => $assignedBy ? $assignedBy->id : null,
            'lead_id'      => null,
            'title'        => "⏰ Complete Task: {$task->title}",
            'type'         => 'other',
            'priority'     => $task->priority ?? 'medium',
            'remind_at'    => $remindAt,
            'notes'        => "Automated reminder: Task '{$task->title}' for project [{$projectName}] is due on {$dueDateFormatted}.",
            'status'       => 'pending',
        ]);
    }

    /**
     * Daily Cron Job Handler: Scans pending tasks and alerts ONLY the assigned developer
     * based on due date proximity (Today, Tomorrow, Overdue).
     */
    public function sendDailyTaskDueReminders(): array
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $activeTasks = Task::with(['project', 'assignedUser'])
            ->whereNotIn('status', ['DONE', 'COMPLETED'])
            ->whereNotNull('assigned_to')
            ->whereNotNull('due_date')
            ->get();

        $sentCount = 0;
        $overdueCount = 0;

        foreach ($activeTasks as $task) {
            $assignedUser = $task->assignedUser;
            if (!$assignedUser) {
                continue;
            }

            $dueDate = Carbon::parse($task->due_date)->startOfDay();
            $projectName = $task->project ? $task->project->name : 'Project';
            $dueDateFormatted = $dueDate->format('d M Y');

            $title = null;
            $message = null;
            $waMessage = null;

            // Scenario 1: Due Today
            if ($dueDate->isSameDay($today)) {
                $title = "🚨 Urgent: Task Due Today!";
                $message = "Your task '{$task->title}' for [{$projectName}] is due TODAY ({$dueDateFormatted}). Please complete and submit your work report.";
                $waMessage = "🚨 *URGENT TASK REMINDER*\n\nHello *{$assignedUser->name}*, your task *'{$task->title}'* ({$projectName}) is due *TODAY* ({$dueDateFormatted})!\n\nPlease complete your deliverable and submit your daily work log.";
            }
            // Scenario 2: Due Tomorrow (1 Day Warning)
            elseif ($dueDate->isSameDay($tomorrow)) {
                $title = "⏰ Reminder: Task Due Tomorrow";
                $message = "Your task '{$task->title}' for [{$projectName}] is due tomorrow ({$dueDateFormatted}). Keep up the momentum!";
                $waMessage = "⏰ *TASK REMINDER*\n\nHello *{$assignedUser->name}*, reminder that your task *'{$task->title}'* ({$projectName}) is due *tomorrow* ({$dueDateFormatted}).";
            }
            // Scenario 3: Overdue (Missed Deadline)
            elseif ($dueDate->isPast()) {
                $overdueCount++;
                $title = "⚠️ Overdue: Task Deadline Missed";
                $message = "Task '{$task->title}' was due on {$dueDateFormatted} and is currently overdue. Please prioritize or update your lead.";
                $waMessage = "⚠️ *TASK OVERDUE ALERT*\n\nHello *{$assignedUser->name}*, task *'{$task->title}'* ({$projectName}) was due on {$dueDateFormatted} and has exceeded its deadline. Please update your status.";
            }

            // If an alert condition matched, dispatch to the assigned user only
            if ($title && $message) {
                // In-App Notification
                Notification::create([
                    'user_id'    => $assignedUser->id,
                    'type'       => 'TASK_DUE_REMINDER',
                    'title'      => $title,
                    'message'    => $message,
                    'action_url' => route('admin.staff.worklog.create'),
                ]);

                // Push Notification (FCM)
                if (!empty($assignedUser->fcm_token)) {
                    SendFirebasePushNotificationJob::dispatch(
                        $assignedUser->fcm_token,
                        $title,
                        $message,
                        ['task_id' => (string)$task->id, 'action' => 'open_task']
                    );
                }

                // WhatsApp
                if (!empty($assignedUser->phone) && $waMessage) {
                    SendWhatsAppNotificationJob::dispatch($assignedUser->phone, $waMessage);
                }

                $sentCount++;
            }
        }

        return [
            'total_scanned' => $activeTasks->count(),
            'reminders_sent' => $sentCount,
            'overdue_count'  => $overdueCount,
        ];
    }
}
