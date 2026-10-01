<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $tasks = Task::with('project.client')
            ->where('assigned_to', $user->id)
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->get();

        return response()->json(['status' => 'success', 'data' => $tasks]);
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:TODO,IN_PROGRESS,REVIEW,DONE',
        ]);

        $task->update(['status' => $validated['status']]);

        return response()->json(['status' => 'success', 'task' => $task]);
    }
}
