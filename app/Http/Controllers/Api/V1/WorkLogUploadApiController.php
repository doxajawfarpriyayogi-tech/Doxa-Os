<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Project\WorkLogSubmissionDTO;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\User;
use App\Repositories\ProjectRepository;
use App\Services\Project\ApprovalWorkflowService;
use App\Services\Project\TaskService;
use App\Services\Staff\LogoutGateService;
use App\Services\Staff\TaskNotificationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkLogUploadApiController extends Controller
{
    public function __construct(
        protected TaskService $taskService,
        protected LogoutGateService $logoutGate,
        protected ProjectRepository $projectRepository,
        protected ApprovalWorkflowService $approvalService,
        protected TaskNotificationService $taskNotificationService
    ) {}

    /**
     * List daily work reports for the logged-in staff or intern.
     * Managers and Super Admins can see all or filter by user_id.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = TaskWorkLog::with(['task.project', 'user', 'media', 'approval.reviewer'])
            ->latest('work_date')
            ->latest('id');

        // Staff and Interns see only their own work logs
        $isManagerOrAdmin = in_array($user->role, ['super_admin', 'admin', 'manager']) || str_ends_with($user->role, '_head');
        if (!$isManagerOrAdmin) {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('work_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $workLogs = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $workLogs,
        ]);
    }

    /**
     * Check if the authenticated staff or intern has submitted today's work report.
     * Tells the app whether logout is unlocked or if a report is required.
     */
    public function todayStatus(Request $request): JsonResponse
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
                ? 'Daily Work Report already submitted for today. Logout is unlocked!'
                : 'Daily Work Report not yet submitted today. Please submit to unlock logout.',
        ]);
    }

    /**
     * Submit Daily Work Report (Staff & Interns).
     */
    public function submit(Request $request): JsonResponse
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
            taskId: (int)$validated['task_id'],
            userId: $user->id,
            workDate: $validated['work_date'],
            completionPct: (int)$validated['completion_pct'],
            completedSummary: $validated['completed_summary'],
            pendingSummary: $validated['pending_summary'],
            tomorrowPlan: $validated['tomorrow_plan'],
            media: $media
        );

        $workLog = $this->taskService->submitWorkLog($dto);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Daily Work Report submitted successfully. Logout is now unlocked!',
            'work_log' => $workLog->load(['task.project', 'media']),
        ], 201);
    }

    /**
     * Team Heads & Managers: List pending daily work reports from staff & interns for review.
     */
    public function pendingApprovals(Request $request): JsonResponse
    {
        $pending = $this->projectRepository->getPendingApprovals($request->all(), $request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $pending,
        ]);
    }

    /**
     * Team Heads & Managers: Approve or request revision on staff/intern daily work report.
     */
    public function decide(Request $request, TaskWorkLog $workLog): JsonResponse
    {
        $validated = $request->validate([
            'decision'     => 'required|in:APPROVED,REWORK_REQUESTED',
            'rework_notes' => 'nullable|string',
        ]);

        $this->approvalService->processDecision(
            workLog: $workLog,
            reviewerId: $request->user()->id,
            decision: $validated['decision'],
            reworkNotes: $validated['rework_notes'] ?? null
        );

        return response()->json([
            'status'   => 'success',
            'message'  => $validated['decision'] === 'APPROVED'
                ? 'Daily work submission approved successfully.'
                : 'Revision requested from staff/intern.',
            'work_log' => $workLog->fresh(['approval.reviewer']),
        ]);
    }

    /**
     * Quick assign task to an intern or staff member directly from the app.
     */
    public function quickAssign(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id'      => 'required|exists:projects,id',
            'assigned_to'     => 'required|exists:users,id',
            'title'           => 'required|string|max:191',
            'description'     => 'nullable|string',
            'priority'        => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'estimated_hours' => 'nullable|numeric|min:0',
            'due_date'        => 'required|date',
        ]);

        $task = Task::create([
            'project_id'      => $validated['project_id'],
            'assigned_to'     => $validated['assigned_to'],
            'title'           => $validated['title'],
            'description'     => $validated['description'] ?? null,
            'priority'        => $validated['priority'],
            'estimated_hours' => (float)($validated['estimated_hours'] ?? 0),
            'due_date'        => $validated['due_date'],
            'status'          => 'TODO',
        ]);

        // Dispatch instant push & scheduled reminders strictly to assigned staff member
        $this->taskNotificationService->notifyAssignedStaff($task, $request->user());

        $dev = User::find($validated['assigned_to']);

        return response()->json([
            'status'  => 'success',
            'message' => "Task '{$task->title}' assigned to {$dev->name} successfully. Notifications dispatched.",
            'task'    => $task->load(['project', 'assignedUser']),
        ], 201);
    }

    /**
     * Daily / Monthly Work Report API (Across Team Heads, Full-Time Staff, and Interns)
     */
    public function report(Request $request): JsonResponse
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        $roleFilter = $request->get('role'); // 'head', 'staff', 'intern'
        $userId = $request->get('user_id');
        $status = $request->get('status');
        $search = $request->get('search');

        $query = TaskWorkLog::with(['task.project', 'user.staffProfile', 'media', 'approval.reviewer'])
            ->whereDate('work_date', $date)
            ->latest('id');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($roleFilter === 'head') {
            $query->whereHas('user', function ($uq) {
                $uq->where('role', 'like', '%_head')->orWhere('role', 'team_lead');
            });
        } elseif ($roleFilter === 'intern') {
            $query->whereHas('user', function ($uq) {
                $uq->where('role', 'intern');
            });
        } elseif ($roleFilter === 'staff') {
            $query->whereHas('user', function ($uq) {
                $uq->where('role', 'not like', '%_head')
                   ->whereNotIn('role', ['intern', 'super_admin']);
            });
        }

        if ($search) {
            $trimmedSearch = trim($search);
            $query->where(function ($q) use ($trimmedSearch) {
                $q->where('completed_summary', 'like', "%{$trimmedSearch}%")
                  ->orWhere('pending_summary', 'like', "%{$trimmedSearch}%")
                  ->orWhereHas('user', function ($uq) use ($trimmedSearch) {
                      $uq->where('name', 'like', "%{$trimmedSearch}%")
                         ->orWhere('email', 'like', "%{$trimmedSearch}%");
                  })
                  ->orWhereHas('task', function ($tq) use ($trimmedSearch) {
                      $tq->where('title', 'like', "%{$trimmedSearch}%");
                  });
            });
        }

        $allReportsForDate = (clone $query)->get();
        $totalSubmissions = $allReportsForDate->count();
        $approvedCount = $allReportsForDate->where('status', 'APPROVED')->count();
        $pendingCount = $allReportsForDate->where('status', 'SUBMITTED')->count();
        $reworkCount = $allReportsForDate->where('status', 'REWORK_REQUESTED')->count();
        $avgCompletion = $totalSubmissions > 0 ? round($allReportsForDate->avg('completion_pct'), 1) : 0;

        $perPage = min((int)$request->get('per_page', 15), 100);
        $paginated = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'date'   => $date,
            'summary' => [
                'total_submissions' => $totalSubmissions,
                'approved_count'    => $approvedCount,
                'pending_count'     => $pendingCount,
                'rework_count'      => $reworkCount,
                'avg_completion_pct'=> $avgCompletion,
            ],
            'data'   => $paginated,
        ]);
    }
}

