<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\StaffAttendance;
use App\Models\Task;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardApiController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $activeSeconds = $attendance ? $attendance->total_active_seconds : 0;
        $pendingTasks = Task::where('assigned_to', $user->id)
            ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
            ->count();

        $leadsCount = Lead::where('assigned_to', $user->id)
            ->whereNotIn('stage', ['CONVERTED_WON', 'LOST'])
            ->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'user_name' => $user->name,
                'role' => $user->role,
                'active_hours_today' => round($activeSeconds / 3600, 2),
                'pending_tasks' => $pendingTasks,
                'assigned_leads' => $leadsCount,
                'attendance_status' => $attendance?->status ?? 'NOT_PUNCHED',
            ],
        ]);
    }
}
