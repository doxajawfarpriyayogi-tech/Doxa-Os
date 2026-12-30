<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Attendance\HeartbeatPingDTO;
use App\DTOs\Project\WorkLogSubmissionDTO;
use App\Http\Controllers\Controller;
use App\Models\InternTraining;
use App\Models\StaffAttendance;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Services\Project\TaskService;
use App\Services\Staff\IdleTimeTrackerService;
use App\Services\Staff\LogoutGateService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Dedicated Staff & Intern Mobile/Desktop Application API Controller.
 * Provides a unified, employee-centric workspace for attendance, tasks, daily work logs, and training.
 */
class StaffAppApiController extends Controller
{
    public function __construct(
        protected TaskService $taskService,
        protected LogoutGateService $logoutGate,
        protected IdleTimeTrackerService $idleService
    ) {}

    /**
     * Unified Staff App Home Screen Dashboard.
     * Fetches profile, today's shift status, daily report status, and assigned tasks in a single fast call.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user()->load(['staffProfile', 'teams']);
        $today = Carbon::today()->toDateString();

        // 1. Today's Attendance record
        $todayAttendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        // 2. Today's Daily Work Report record
        $todayWorkLog = TaskWorkLog::with(['task.project', 'approval'])
            ->where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        $submittedToday = (bool)$todayWorkLog;
        $canLogout = $this->logoutGate->canLogout($user);

        // 3. Task Counts
        $todoCount = Task::where('assigned_to', $user->id)->where('status', 'TODO')->count();
        $inProgressCount = Task::where('assigned_to', $user->id)->where('status', 'IN_PROGRESS')->count();
        $reviewCount = Task::where('assigned_to', $user->id)->where('status', 'REVIEW')->count();
        $doneCount = Task::where('assigned_to', $user->id)->where('status', 'DONE')->count();

        // 4. Recent Active Tasks
        $activeTasks = Task::with('project')
            ->where('assigned_to', $user->id)
            ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
            ->latest('due_date')
            ->take(5)
            ->get();

        // 5. Fallback sprint tasks if none assigned
        if ($activeTasks->isEmpty()) {
            $activeTasks = Task::with('project')
                ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
                ->latest('id')
                ->take(5)
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'user' => [
                    'id'               => $user->id,
                    'name'             => $user->name,
                    'email'            => $user->email,
                    'phone'            => $user->phone,
                    'role'             => $user->role,
                    'employee_code'    => $user->staffProfile?->employee_code ?? ('EMP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT)),
                    'department'       => $user->staffProfile?->department ?? 'General Operations',
                    'designation'      => $user->staffProfile?->designation ?? ucwords(str_replace('_', ' ', $user->role)),
                    'joining_date'     => $user->staffProfile?->joining_date?->toDateString(),
                    'primary_team'     => $user->teams->first()?->name ?? 'Core Team',
                ],
                'attendance' => [
                    'is_checked_in'        => (bool)$todayAttendance,
                    'login_time'           => $todayAttendance?->login_time?->toDateTimeString(),
                    'logout_time'          => $todayAttendance?->logout_time?->toDateTimeString(),
                    'status'               => $todayAttendance?->status ?? 'NOT_MARKED',
                    'total_active_seconds' => $todayAttendance?->total_active_seconds ?? 0,
                    'total_idle_seconds'   => $todayAttendance?->total_idle_seconds ?? 0,
                    'is_logout_locked'     => $todayAttendance?->is_logout_locked ?? true,
                ],
                'work_report' => [
                    'submitted_today' => $submittedToday,
                    'can_logout'      => $canLogout,
                    'today_log'       => $todayWorkLog,
                    'lock_message'    => $submittedToday
                        ? 'Daily Work Report submitted. Logout is unlocked!'
                        : 'Daily Work Report pending for today. Submit report before checking out.',
                ],
                'tasks_summary' => [
                    'todo'        => $todoCount,
                    'in_progress' => $inProgressCount,
                    'review'      => $reviewCount,
                    'done'        => $doneCount,
                    'total'       => ($todoCount + $inProgressCount + $reviewCount + $doneCount),
                ],
                'active_tasks' => $activeTasks,
            ],
        ]);
    }

    /**
     * Get Detailed Staff Profile.
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user()->load(['staffProfile', 'teams', 'business']);

        return response()->json([
            'status'  => 'success',
            'profile' => [
                'id'                => $user->id,
                'name'              => $user->name,
                'email'             => $user->email,
                'personal_email'    => $user->personal_email,
                'phone'             => $user->phone,
                'role'              => $user->role,
                'employee_code'     => $user->staffProfile?->employee_code,
                'department'        => $user->staffProfile?->department,
                'designation'       => $user->staffProfile?->designation,
                'joining_date'      => $user->staffProfile?->joining_date?->toDateString(),
                'emergency_contact' => $user->staffProfile?->emergency_contact,
                'teams'             => $user->teams,
                'business_name'     => $user->business?->name,
            ],
        ]);
    }

    /**
     * Update Staff Profile Info (e.g. Phone, Emergency Contact).
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'phone'             => 'nullable|string|max:20',
            'personal_email'    => 'nullable|email|max:191',
            'emergency_contact' => 'nullable|string|max:50',
        ]);

        if (isset($validated['phone']) || isset($validated['personal_email'])) {
            $user->update([
                'phone'          => $validated['phone'] ?? $user->phone,
                'personal_email' => $validated['personal_email'] ?? $user->personal_email,
            ]);
        }

        if (isset($validated['emergency_contact'])) {
            $user->staffProfile()->updateOrCreate(
                ['user_id' => $user->id],
                ['emergency_contact' => $validated['emergency_contact']]
            );
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Profile updated successfully.',
            'profile' => $user->fresh(['staffProfile']),
        ]);
    }

    /**
     * Morning Punch-In (Staff App Check-In).
     */
    public function checkIn(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $attendance = StaffAttendance::firstOrCreate(
            [
                'user_id' => $user->id,
                'date'    => $today,
            ],
            [
                'business_id'      => $user->business_id ?? 1,
                'login_time'       => now(),
                'login_ip'         => $request->ip(),
                'login_device'     => $request->input('device_name', $request->header('User-Agent', 'Staff Mobile App')),
                'status'           => 'PRESENT',
                'is_logout_locked' => true,
            ]
        );

        return response()->json([
            'status'     => 'success',
            'message'    => 'Good morning, ' . $user->name . '! Punch-in recorded successfully.',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Evening Punch-Out (Staff App Check-Out).
     * Enforces the Zero-Trust Daily Work Report gate: Blocks punch-out if daily work report is not submitted.
     */
    public function checkOut(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $canLogout = $this->logoutGate->canLogout($user);

        if (!$canLogout) {
            return response()->json([
                'status'     => 'error',
                'code'       => 'LOGOUT_LOCKED',
                'message'    => 'Checkout is locked! Daily Work Report has not been filed for today. Please submit your work report to unlock checkout.',
                'can_logout' => false,
            ], 403);
        }

        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance) {
            $attendance->update([
                'logout_time'      => now(),
                'is_logout_locked' => false,
            ]);
        }

        return response()->json([
            'status'     => 'success',
            'message'    => 'Good evening, ' . $user->name . '! Checked out successfully. Have a great evening!',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Staff Attendance History / Monthly Calendar.
     */
    public function attendanceHistory(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = StaffAttendance::where('user_id', $user->id)->latest('date');

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('date', $request->month)->whereYear('date', $request->year);
        }

        $records = $query->paginate($request->get('per_page', 31));

        return response()->json([
            'status' => 'success',
            'data'   => $records,
        ]);
    }

    /**
     * Mobile / Desktop App Heartbeat Ping.
     */
    public function heartbeat(Request $request): JsonResponse
    {
        $user = $request->user();
        $isActive = $request->boolean('is_active', true);
        $windowTitle = $request->input('window_title') ?? $request->input('window', 'DoxaOS Desktop Agent');
        $source = $request->input('source', 'desktop_agent');

        $dto = new HeartbeatPingDTO(
            userId: $user->id,
            isActive: $isActive,
            windowTitle: $windowTitle,
            ipAddress: $request->ip()
        );

        $attendance = $this->idleService->recordPing($dto, $source, $user->business_id ?? 1);

        return response()->json([
            'status'        => 'acknowledged',
            'ping_time'     => now()->toDateTimeString(),
            'device_status' => $attendance?->device_status ?? ($isActive ? 'ONLINE' : 'IDLE'),
        ]);
    }

    /**
     * Automatic Laptop Power / Sleep / Lock Lifecycle Endpoint.
     * Handles laptop_on, laptop_off, sleep, resume, lock, unlock without blocking on daily work report gate.
     */
    public function deviceEvent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event'       => 'required|in:laptop_on,laptop_off,sleep,resume,lock,unlock',
            'device_name' => 'nullable|string|max:120',
            'occurred_at' => 'nullable|date',
        ]);

        $user = $request->user();
        $now = !empty($validated['occurred_at']) ? Carbon::parse($validated['occurred_at']) : now();
        $today = $now->toDateString();
        $event = $validated['event'];

        $attendance = StaffAttendance::firstOrCreate(
            [
                'user_id' => $user->id,
                'date'    => $today,
            ],
            [
                'business_id'          => $user->business_id ?? 1,
                'login_time'           => $now,
                'logout_time'          => $now,
                'status'               => 'PRESENT',
                'device_status'        => 'ONLINE',
                'is_session_closed'    => false,
                'login_ip'             => $request->ip(),
                'login_device'         => $validated['device_name'] ?? 'DoxaOS Windows Agent',
                'last_source'          => 'desktop_agent',
                'total_active_seconds' => 0,
                'total_idle_seconds'   => 0,
                'is_logout_locked'     => true,
            ]
        );

        if (in_array($event, ['laptop_on', 'resume', 'unlock'], true)) {
            $attendance->update([
                'device_status'     => 'ONLINE',
                'is_session_closed' => false,
                'last_source'       => 'desktop_agent',
            ]);
            $user->update(['last_heartbeat_at' => $now]);
        } elseif ($event === 'lock') {
            $attendance->update([
                'device_status' => 'IDLE',
                'last_source'   => 'desktop_agent',
            ]);
        } else {
            // laptop_off or sleep -> finalize timing and mark offline
            $attendance->update([
                'logout_time'       => $now,
                'device_status'     => 'OFFLINE',
                'is_session_closed' => true,
                'last_source'       => 'desktop_agent',
            ]);
        }

        \App\Models\StaffActivityLog::create([
            'user_id'      => $user->id,
            'ping_time'    => $now,
            'is_active'    => in_array($event, ['laptop_on', 'resume', 'unlock'], true),
            'window_title' => 'Device Event: ' . strtoupper($event),
            'ip_address'   => $request->ip(),
        ]);

        return response()->json([
            'status'        => 'success',
            'event'         => $event,
            'device_status' => $attendance->device_status,
            'logout_time'   => $attendance->logout_time?->toDateTimeString(),
            'active_mins'   => round($attendance->total_active_seconds / 60, 1),
            'idle_mins'     => round($attendance->total_idle_seconds / 60, 1),
        ]);
    }

    /**
     * List Assigned Tasks for Staff / Intern.
     */
    public function tasks(Request $request): JsonResponse
    {
        $user = $request->user();
        $tasksQuery = Task::with('project.client')
            ->where('assigned_to', $user->id);

        if ($request->filled('status')) {
            $tasksQuery->where('status', $request->status);
        }

        $tasks = $tasksQuery->latest('due_date')->get();

        if ($tasks->isEmpty()) {
            $tasks = Task::with('project.client')
                ->whereIn('status', ['TODO', 'IN_PROGRESS', 'REVIEW'])
                ->latest('id')
                ->take(15)
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $tasks,
            'counts' => [
                'todo'        => Task::where('assigned_to', $user->id)->where('status', 'TODO')->count(),
                'in_progress' => Task::where('assigned_to', $user->id)->where('status', 'IN_PROGRESS')->count(),
                'review'      => Task::where('assigned_to', $user->id)->where('status', 'REVIEW')->count(),
                'done'        => Task::where('assigned_to', $user->id)->where('status', 'DONE')->count(),
            ],
        ]);
    }

    /**
     * Update Task Status directly from Staff App.
     */
    public function updateTaskStatus(Request $request, Task $task): JsonResponse
    {
        $user = $request->user();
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

    /**
     * Check Today's Work Report & Checkout Status.
     */
    public function todayWorkStatus(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $todayLog = TaskWorkLog::with(['task.project', 'approval'])
            ->where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        $submittedToday = (bool)$todayLog;
        $canLogout = $this->logoutGate->canLogout($user);

        return response()->json([
            'status'          => 'success',
            'submitted_today' => $submittedToday,
            'can_logout'      => $canLogout,
            'today_worklog'   => $todayLog,
            'message'         => $submittedToday
                ? 'Daily Work Report already submitted for today. Checkout is unlocked!'
                : 'Daily Work Report pending. Submit report to unlock checkout.',
        ]);
    }

    /**
     * Submit Evening Daily Work Report from Staff App.
     */
    public function submitWorkLog(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'task_id'           => 'required|exists:tasks,id',
            'work_date'         => 'required|date',
            'completion_pct'    => 'required|integer|min:0|max:100',
            'completed_summary' => 'required|string|min:5',
            'pending_summary'   => 'required|string',
            'tomorrow_plan'     => 'required|string',
            'media_type'        => 'nullable|in:SCREENSHOT,VIDEO_WALKTHROUGH,STAGING_LINK',
            'media_file'        => 'nullable|file|max:20480',
            'staging_url'       => 'nullable|url',
        ]);

        $media = [];
        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('build_proofs', 'public');
            $media[] = [
                'media_type'       => $validated['media_type'] ?? 'SCREENSHOT',
                'file_path_or_url' => $path,
            ];
        } elseif (!empty($validated['staging_url'])) {
            $media[] = [
                'media_type'       => 'STAGING_LINK',
                'file_path_or_url' => $validated['staging_url'],
            ];
        }

        $dto = new WorkLogSubmissionDTO(
            userId: $user->id,
            taskId: (int)$validated['task_id'],
            workDate: $validated['work_date'],
            completionPct: (int)$validated['completion_pct'],
            completedSummary: $validated['completed_summary'],
            pendingSummary: $validated['pending_summary'],
            tomorrowPlan: $validated['tomorrow_plan'],
            media: $media
        );

        $workLog = $this->taskService->submitWorkLog($dto);

        // Unlock today's attendance logout lock
        StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today()->toDateString())
            ->update(['is_logout_locked' => false]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Daily Work Report submitted successfully. Checkout is now unlocked!',
            'can_logout' => true,
            'work_log'   => $workLog->load(['task.project', 'media']),
        ], 201);
    }

    /**
     * History of Past Daily Work Reports.
     */
    public function workLogHistory(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = TaskWorkLog::with(['task.project', 'media', 'approval.reviewer'])
            ->where('user_id', $user->id)
            ->latest('work_date')
            ->latest('id');

        $logs = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $logs,
        ]);
    }

    /**
     * Intern Training Modules (for Intern Staff).
     */
    public function trainings(Request $request): JsonResponse
    {
        $trainings = InternTraining::with('mentor')
            ->latest()
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $trainings,
        ]);
    }

    /**
     * Submit Intern Training Assignment Solution.
     */
    public function submitTrainingAssignment(Request $request, InternTraining $training): JsonResponse
    {
        $validated = $request->validate([
            'submission_url' => 'required|url',
            'notes'          => 'nullable|string',
        ]);

        $training->update([
            'status'         => 'COMPLETED',
            'submission_url' => $validated['submission_url'],
            'feedback'       => 'Submitted by student via Staff/Intern App. Pending review.',
        ]);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Assignment solution submitted successfully! Your mentor will review it.',
            'training' => $training,
        ]);
    }
}
