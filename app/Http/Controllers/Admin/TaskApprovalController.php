<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\User;
use App\Repositories\ProjectRepository;
use App\Services\Project\ApprovalWorkflowService;
use App\Services\Staff\TaskNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskApprovalController extends Controller
{
    public function __construct(
        protected ProjectRepository $projectRepository,
        protected ApprovalWorkflowService $approvalService,
        protected TaskNotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $viewer = Auth::user();
        $pendingApprovals = $this->projectRepository->getPendingApprovals($request->all(), 10, $viewer);

        $recentQuery = TaskWorkLog::with(['task.project', 'user.staffProfile', 'approval.reviewer'])
            ->whereIn('status', ['APPROVED', 'REWORK_REQUESTED']);
        $this->projectRepository->applyViewerScope($recentQuery, $viewer);
        $recentReviews = $recentQuery->latest('updated_at')->take(10)->get();

        $developers = $viewer ? $viewer->getAssignableStaffAndInterns() : collect();
        $projects = Project::where('status', '!=', 'COMPLETED')->get();

        return view('admin.tasks.approvals', compact('pendingApprovals', 'recentReviews', 'developers', 'projects'));
    }

    public function quickAssign(Request $request)
    {
        $viewer = Auth::user();
        if ($viewer->isStaff() || $viewer->isIntern()) {
            abort(403, 'Unauthorized action. Tasks can only be assigned by Team Heads and System Administrators.');
        }

        $validated = $request->validate([
            'project_id'      => 'required|exists:projects,id',
            'assigned_to'     => 'required|exists:users,id',
            'title'           => 'required|string|max:191',
            'description'     => 'nullable|string',
            'priority'        => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'estimated_hours' => 'nullable|numeric|min:0',
            'due_date'        => 'required|date',
        ]);

        if (!$viewer->isSuperAdmin() && !in_array($viewer->role, ['super_admin', 'admin'], true)) {
            $allowedIds = $viewer->getAssignableStaffAndInterns()->pluck('id')->toArray();
            if (!in_array((int)$validated['assigned_to'], $allowedIds, true)) {
                return back()->with('error', 'Unauthorized: You can only assign tasks to staff members and interns in your department/team.');
            }
        }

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
        $this->notificationService->notifyAssignedStaff($task, Auth::user());

        $dev = User::find($validated['assigned_to']);
        return back()->with('success', "Task '{$validated['title']}' assigned to {$dev->name} successfully! Push notification & deadline reminders sent.");
    }

    public function decide(Request $request, TaskWorkLog $workLog)
    {
        $viewer = Auth::user();

        if ($viewer->isIntern()) {
            abort(403, 'Unauthorized action. Interns cannot review or approve work logs.');
        }

        if ($viewer->isStaff()) {
            // Staff can ONLY approve Interns' work logs
            if (!$workLog->user->isIntern()) {
                abort(403, 'Unauthorized action. Staff can only review and approve Intern work deliverables.');
            }
        }

        $validated = $request->validate([
            'decision' => 'required|in:APPROVED,REWORK_REQUESTED',
            'rework_notes' => 'nullable|string',
        ]);

        $this->approvalService->processDecision(
            workLog: $workLog,
            reviewerId: $viewer->id,
            decision: $validated['decision'],
            reworkNotes: $validated['rework_notes'] ?? null
        );

        $msg = $validated['decision'] === 'APPROVED'
            ? 'Work submission approved successfully.'
            : 'Rework request sent back to developer.';

        return back()->with('success', $msg);
    }
}
