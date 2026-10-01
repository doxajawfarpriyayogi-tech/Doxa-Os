<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Project\WorkLogSubmissionDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreWorkLogRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\Project\TaskService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StaffWorkLogController extends Controller
{
    public function __construct(protected TaskService $taskService) {}

    public function create()
    {
        $user = Auth::user();
        
        // 1. In-progress tasks assigned directly to the user
        $assignedTasks = Task::with('project')
            ->where('assigned_to', $user->id)
            ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
            ->get();

        // 2. If user has no active tasks assigned, check all active sprint tasks across projects
        if ($assignedTasks->isEmpty()) {
            $assignedTasks = Task::with('project')
                ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
                ->get();
        }

        // 3. Fallback: all recent tasks regardless of status
        if ($assignedTasks->isEmpty()) {
            $assignedTasks = Task::with('project')
                ->latest('id')
                ->take(10)
                ->get();
        }

        $projects = Project::where('status', '!=', 'COMPLETED')->get();
        $today = Carbon::today()->toDateString();
        $submittedToday = $user->workLogs()->whereDate('work_date', $today)->exists();

        // Query worklogs for table view
        $workLogsQuery = \App\Models\TaskWorkLog::with(['task.project', 'user', 'media', 'approval']);
        if (!in_array($user->role, ['super_admin', 'admin', 'manager'])) {
            $workLogsQuery->where('user_id', $user->id);
        }
        $workLogs = $workLogsQuery->latest('work_date')->latest('id')->paginate(10);

        return view('admin.staff.worklog_create', compact('assignedTasks', 'submittedToday', 'projects', 'workLogs'));
    }

    public function store(StoreWorkLogRequest $request)
    {
        $validated = $request->validated();
        $media = [];

        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('build_proofs', 'public');
            $type = $request->input('media_type', 'SCREENSHOT');
            $media[] = [
                'media_type' => $type,
                'file_path_or_url' => $path,
            ];
        } elseif (!empty($validated['staging_url'])) {
            $media[] = [
                'media_type' => 'STAGING_LINK',
                'file_path_or_url' => $validated['staging_url'],
            ];
        }

        $dto = new WorkLogSubmissionDTO(
            taskId: (int)$validated['task_id'],
            userId: Auth::id(),
            workDate: $validated['work_date'],
            completionPct: (int)$validated['completion_pct'],
            completedSummary: $validated['completed_summary'],
            pendingSummary: $validated['pending_summary'],
            tomorrowPlan: $validated['tomorrow_plan'],
            media: $media
        );

        $this->taskService->submitWorkLog($dto);

        return redirect()->route('admin.staff.worklog.create')
            ->with('success', 'Daily Work Report submitted successfully. Logout unlocked!');
    }
}
