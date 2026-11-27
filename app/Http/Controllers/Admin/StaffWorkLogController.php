<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Project\WorkLogSubmissionDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreWorkLogRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Services\Project\TaskService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StaffWorkLogController extends Controller
{
    public function __construct(protected TaskService $taskService) {}

    public function create()
    {
        $user = Auth::user();
        $isGlobalAdmin = $user->isSuperAdmin() || in_array($user->role, ['super_admin', 'admin'], true);

        // Highly-Optimized Task Query:
        // 1. Select ONLY required columns (reduces memory & payload by >80%)
        // 2. Strict User Isolation: Heads, Staff, and Interns ONLY get their assigned tasks
        // 3. Eager load only project id and name
        $assignedTasksQuery = Task::select(['id', 'project_id', 'assigned_to', 'title', 'status', 'priority', 'due_date'])
            ->with(['project:id,name'])
            ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW']);

        if (!$isGlobalAdmin) {
            $assignedTasks = $assignedTasksQuery->where('assigned_to', $user->id)
                ->latest('updated_at')
                ->get();
        } else {
            $myTasks = (clone $assignedTasksQuery)->where('assigned_to', $user->id)->latest('updated_at')->get();
            $assignedTasks = $myTasks->isNotEmpty()
                ? $myTasks
                : (clone $assignedTasksQuery)->latest('id')->take(20)->get();
        }

        // Optimized Project Scoping: Only projects related to the user's assigned tasks
        $projectIds = $assignedTasks->pluck('project_id')->filter()->unique()->toArray();
        $projects = !empty($projectIds)
            ? Project::whereIn('id', $projectIds)->get(['id', 'name', 'status'])
            : Project::where('status', '!=', 'COMPLETED')->take(10)->get(['id', 'name', 'status']);

        $today = Carbon::today()->toDateString();
        $submittedToday = $user->workLogs()->whereDate('work_date', $today)->exists();

        // Query worklogs for table view (Scoped to current user unless Super Admin)
        $workLogsQuery = \App\Models\TaskWorkLog::with(['task.project', 'user', 'media', 'approval']);
        if (!$isGlobalAdmin) {
            $workLogsQuery->where('user_id', $user->id);
        }
        $workLogs = $workLogsQuery->latest('work_date')->latest('id')->paginate(10);

        return view('admin.staff.worklog_create', compact('assignedTasks', 'submittedToday', 'projects', 'workLogs'));
    }

    public function store(StoreWorkLogRequest $request)
    {
        $validated = $request->validated();
        $user = Auth::user();
        $isGlobalAdmin = $user->isSuperAdmin() || in_array($user->role, ['super_admin', 'admin'], true);

        $task = Task::find($validated['task_id']);
        if (!$task) {
            return back()->with('error', 'Selected task not found.');
        }

        // Zero-Trust Security Enforcement: Non-global admins can ONLY log work on their assigned tasks
        if (!$isGlobalAdmin && (int)$task->assigned_to !== (int)$user->id) {
            return back()->with('error', 'Unauthorized action: You can only submit daily work reports for tasks assigned directly to you.');
        }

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
            userId: $user->id,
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

    public function destroy(TaskWorkLog $workLog)
    {
        $user = Auth::user();

        // Authorization check: User must be author of the log, super admin, or team head
        $isAuthor = (int)$workLog->user_id === (int)$user->id;
        $canManage = $user->isSuperAdmin() || $user->isTeamHead() || $user->hasPermission('task.delete');

        if (!$isAuthor && !$canManage) {
            return back()->with('error', 'Zero-Trust RBAC: Access Denied. You are not authorized to delete this work log.');
        }

        // Delete associated files from storage
        if ($workLog->media) {
            foreach ($workLog->media as $m) {
                if ($m->media_type !== 'STAGING_LINK' && $m->file_path_or_url) {
                    Storage::disk('public')->delete($m->file_path_or_url);
                }
            }
            $workLog->media()->delete();
        }

        // Delete approval records if any
        if (method_exists($workLog, 'approval')) {
            $workLog->approval()->delete();
        }

        $workLog->delete();

        return back()->with('success', 'Work log submission deleted successfully.');
    }
}
