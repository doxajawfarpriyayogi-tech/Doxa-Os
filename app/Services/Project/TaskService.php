<?php

namespace App\Services\Project;

use App\DTOs\Project\WorkLogSubmissionDTO;
use App\Events\TaskSubmittedForApprovalEvent;
use App\Models\StaffAttendance;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\WorkLogMedia;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function submitWorkLog(WorkLogSubmissionDTO $dto): TaskWorkLog
    {
        return DB::transaction(function () use ($dto) {
            $workLog = TaskWorkLog::create([
                'task_id' => $dto->taskId,
                'user_id' => $dto->userId,
                'work_date' => $dto->workDate,
                'completion_pct' => $dto->completionPct,
                'completed_summary' => $dto->completedSummary,
                'pending_summary' => $dto->pendingSummary,
                'tomorrow_plan' => $dto->tomorrowPlan,
                'status' => 'SUBMITTED',
                'submitted_at' => now(),
            ]);

            foreach ($dto->media as $m) {
                WorkLogMedia::create([
                    'work_log_id' => $workLog->id,
                    'media_type' => $m['media_type'],
                    'file_path_or_url' => $m['file_path_or_url'],
                    'created_at' => now(),
                ]);
            }

            // Update task status and hours
            $task = Task::find($dto->taskId);
            if ($task) {
                $task->update([
                    'status' => $dto->completionPct === 100 ? 'REVIEW' : 'IN_PROGRESS',
                ]);
            }

            // Unlock logout gate for today's attendance
            StaffAttendance::where('user_id', $dto->userId)
                ->whereDate('date', $dto->workDate)
                ->update(['is_logout_locked' => 0]);

            event(new TaskSubmittedForApprovalEvent($workLog));

            return $workLog;
        });
    }
}
