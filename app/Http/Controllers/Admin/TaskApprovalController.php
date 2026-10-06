<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\User;
use App\Repositories\ProjectRepository;
use App\Services\Project\ApprovalWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskApprovalController extends Controller
{
    public function __construct(
        protected ProjectRepository $projectRepository,
        protected ApprovalWorkflowService $approvalService
    ) {}

    public function index(Request $request)
    {
        $pendingApprovals = $this->projectRepository->getPendingApprovals($request->all(), 10);
        $recentReviews = TaskWorkLog::with(['task.project', 'user', 'approval.reviewer'])
            ->whereIn('status', ['APPROVED', 'REWORK_REQUESTED'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        $devRoles = [
            'backend_head', 'frontend_head', 'testing_head',
            'backend_staff', 'frontend_staff', 'testing_staff',
            'developer', 'admin', 'super_admin'
        ];
        $developers = User::whereIn('role', $devRoles)->where('is_active', true)->get();
        $projects = Project::where('status', '!=', 'COMPLETED')->get();

        return view('admin.tasks.approvals', compact('pendingApprovals', 'recentReviews', 'developers', 'projects'));
    }

    public function quickAssign(Request $request)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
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

        Task::create([
            'project_id'      => $validated['project_id'],
            'assigned_to'     => $validated['assigned_to'],
            'title'           => $validated['title'],
            'description'     => $validated['description'] ?? null,
            'priority'        => $validated['priority'],
            'estimated_hours' => (float)($validated['estimated_hours'] ?? 0),
            'due_date'        => $validated['due_date'],
            'status'          => 'TODO',
        ]);

        $dev = User::find($validated['assigned_to']);
        return back()->with('success', "Task '{$validated['title']}' assigned to {$dev->name} successfully!");
    }

    public function decide(Request $request, TaskWorkLog $workLog)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Unauthorized action. Work logs can only be approved by Team Heads and System Administrators.');
        }

        $validated = $request->validate([
            'decision' => 'required|in:APPROVED,REWORK_REQUESTED',
            'rework_notes' => 'nullable|string',
        ]);

        $this->approvalService->processDecision(
            workLog: $workLog,
            reviewerId: Auth::id(),
            decision: $validated['decision'],
            reworkNotes: $validated['rework_notes'] ?? null
        );

        $msg = $validated['decision'] === 'APPROVED'
            ? 'Work submission approved successfully.'
            : 'Rework request sent back to developer.';

        return back()->with('success', $msg);
    }
}
