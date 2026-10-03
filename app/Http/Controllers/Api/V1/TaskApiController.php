<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    /**
     * List tasks for Staff and Interns.
     * Automatically returns assigned tasks, or active sprint tasks if none assigned yet.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $isManagerOrAdmin = in_array($user->role, ['super_admin', 'admin', 'manager']) || str_ends_with($user->role, '_head');

        $targetUserId = ($isManagerOrAdmin && $request->filled('user_id'))
            ? $request->user_id
            : $user->id;

        // 1. In-progress tasks assigned directly to the user
        $tasksQuery = Task::with(['project.client', 'assignedUser'])
            ->where('assigned_to', $targetUserId);

        if ($request->filled('status')) {
            $tasksQuery->where('status', $request->status);
        } else {
            $tasksQuery->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW']);
        }

        $tasks = $tasksQuery->latest('due_date')->get();

        // 2. If staff/intern has no active tasks assigned, fallback to all active sprint tasks
        if ($tasks->isEmpty()) {
            $tasks = Task::with(['project.client', 'assignedUser'])
                ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
                ->latest('id')
                ->take(15)
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $tasks,
            'counts' => [
                'todo'        => Task::where('assigned_to', $targetUserId)->where('status', 'TODO')->count(),
                'in_progress' => Task::where('assigned_to', $targetUserId)->where('status', 'IN_PROGRESS')->count(),
                'review'      => Task::where('assigned_to', $targetUserId)->where('status', 'REVIEW')->count(),
                'done'        => Task::where('assigned_to', $targetUserId)->where('status', 'DONE')->count(),
            ],
        ]);
    }

    public function show(Task $task): JsonResponse
    {
        $task->load(['project.client', 'assignedUser', 'workLogs.media', 'workLogs.approval']);

        return response()->json([
            'status' => 'success',
            'task'   => $task,
        ]);
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:TODO,IN_PROGRESS,REVIEW,DONE',
        ]);

        $task->update(['status' => $validated['status']]);

        return response()->json([
            'status'  => 'success',
            'message' => "Task status updated to {$task->status}.",
            'task'    => $task->load('project'),
        ]);
    }
}
