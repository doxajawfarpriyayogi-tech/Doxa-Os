<?php

namespace App\Services\Project;

use App\Models\Project;
use App\Models\Task;

class ProjectService
{
    public function calculateProjectProgress(int $projectId): int
    {
        $totalTasks = Task::where('project_id', $projectId)->count();
        if ($totalTasks === 0) {
            return 0;
        }

        $doneTasks = Task::where('project_id', $projectId)->where('status', 'DONE')->count();
        $progress = (int)round(($doneTasks / $totalTasks) * 100);

        Project::where('id', $projectId)->update([
            'progress_percent' => $progress,
            'status' => $progress === 100 ? 'COMPLETED' : 'IN_PROGRESS',
        ]);

        return $progress;
    }
}
