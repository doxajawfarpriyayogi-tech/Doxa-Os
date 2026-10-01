<?php

namespace App\Services\Project;

use App\Models\TaskWorkLog;
use App\Models\WorkLogApproval;
use Illuminate\Support\Facades\DB;

class ApprovalWorkflowService
{
    public function __construct(protected ProjectService $projectService) {}

    public function processDecision(TaskWorkLog $workLog, int $reviewerId, string $decision, ?string $reworkNotes = null): WorkLogApproval
    {
        return DB::transaction(function () use ($workLog, $reviewerId, $decision, $reworkNotes) {
            $approval = WorkLogApproval::create([
                'work_log_id' => $workLog->id,
                'reviewer_id' => $reviewerId,
                'decision' => $decision,
                'rework_notes' => $reworkNotes,
                'decided_at' => now(),
            ]);

            $workLog->update(['status' => $decision]);

            $task = $workLog->task;
            if ($task) {
                if ($decision === 'APPROVED') {
                    if ($workLog->completion_pct === 100) {
                        $task->update(['status' => 'DONE']);
                    }
                } elseif ($decision === 'REWORK_REQUESTED') {
                    $task->update(['status' => 'IN_PROGRESS']);
                }

                $this->projectService->calculateProjectProgress($task->project_id);
            }

            return $approval;
        });
    }
}
