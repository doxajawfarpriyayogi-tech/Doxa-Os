<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Billing\InvoiceDTO;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectCredential;
use App\Models\ProjectMilestone;
use App\Models\Task;
use App\Models\User;
use App\Repositories\ProjectRepository;
use App\Services\Billing\InvoiceService;
use App\Services\Project\ProjectService;
use App\Services\Staff\TaskNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectRepository $projectRepository,
        protected ProjectService $projectService,
        protected InvoiceService $invoiceService,
        protected TaskNotificationService $taskNotificationService
    ) {}

    public function index(Request $request)
    {
        $projects = $this->projectRepository->getPaginatedProjects($request->all(), 15);
        $clients = Client::where('is_active', true)->orderBy('name')->get();
        $devRoles = ['backend_head', 'frontend_head', 'testing_head', 'backend_staff', 'frontend_staff', 'testing_staff', 'developer', 'admin', 'super_admin'];
        $developers = User::whereIn('role', $devRoles)->where('is_active', true)->get();

        $stats = [
            'total'       => Project::count(),
            'product'     => Project::productBased()->count(),
            'service'     => Project::serviceBased()->count(),
            'in_progress' => Project::where('status', 'IN_PROGRESS')->count(),
            'completed'   => Project::where('status', 'COMPLETED')->count(),
        ];

        return view('admin.projects.index', compact('projects', 'clients', 'developers', 'stats'));
    }

    public function create()
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Unauthorized action. Projects can only be created by Department Heads and System Administrators.');
        }

        $clients = Client::where('is_active', true)->orderBy('name')->get();
        return view('admin.projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Unauthorized action. Projects can only be created by Department Heads and System Administrators.');
        }

        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validate([
            'client_id'      => 'nullable|exists:clients,id',
            'name'           => 'required|string|max:191',
            'project_type'   => 'required|in:product,service',
            'platform_type'  => 'nullable|in:web,mobile_app,ecosystem,saas',
            'live_url'       => 'nullable|url|max:255',
            'app_store_url'  => 'nullable|url|max:255',
            'play_store_url' => 'nullable|url|max:255',
            'description'    => 'nullable|string',
            'start_date'     => 'required|date',
            'deadline'       => 'required|date|after_or_equal:start_date',
        ]);

        $project = Project::create([
            'business_id'      => $businessId,
            'client_id'        => $validated['client_id'] ?? null,
            'name'             => $validated['name'],
            'project_type'     => $validated['project_type'] ?? 'service',
            'platform_type'    => $validated['platform_type'] ?? 'web',
            'live_url'         => $validated['live_url'] ?? null,
            'app_store_url'    => $validated['app_store_url'] ?? null,
            'play_store_url'   => $validated['play_store_url'] ?? null,
            'description'      => $validated['description'] ?? null,
            'start_date'       => $validated['start_date'],
            'deadline'         => $validated['deadline'],
            'progress_percent' => 0,
            'status'           => 'IN_PROGRESS',
        ]);

        // Auto-create default IT project lifecycle milestones
        $defaultMilestones = [
            ['name' => '1. UI/UX Wireframe & Figma Prototype', 'phase_order' => 1, 'percentage_share' => 20, 'description' => 'User experience flows, wireframes, visual design & interactive client prototype.'],
            ['name' => '2. Backend Architecture & REST API', 'phase_order' => 2, 'percentage_share' => 30, 'description' => 'Database schema, authentication, core API logic, payment gateway & 3rd party webhooks.'],
            ['name' => '3. Frontend / Mobile App Integration', 'phase_order' => 3, 'percentage_share' => 30, 'description' => 'Mobile screen layouts, state management, API data binding & push notifications.'],
            ['name' => '4. QA Testing, Bug Fixing & UAT', 'phase_order' => 4, 'percentage_share' => 10, 'description' => 'Functional QA, regression tests, edge cases fix & Client User Acceptance Testing.'],
            ['name' => '5. Cloud Deployment & App Store Launch', 'phase_order' => 5, 'percentage_share' => 10, 'description' => 'Production server launch, SSL, Domain setup, Google Play / App Store submission & Handover.']
        ];

        foreach ($defaultMilestones as $m) {
            ProjectMilestone::create([
                'project_id' => $project->id,
                'name' => $m['name'],
                'phase_order' => $m['phase_order'],
                'percentage_share' => $m['percentage_share'],
                'description' => $m['description'],
                'status' => $m['phase_order'] === 1 ? 'in_progress' : 'pending',
            ]);
        }

        return redirect()->route('admin.projects.show', $project)
            ->with('success', "Project '{$project->name}' created with 5 standard IT Lifecycle Milestones!");
    }

    public function show(Project $project)
    {
        $project->load([
            'client',
            'tasks.assignedUser',
            'tasks.workLogs.media',
            'milestones',
            'bugs.reporter',
            'bugs.assignee',
            'credentials.creator'
        ]);

        $viewer = Auth::user();
        if (!$viewer || $viewer->isSuperAdmin() || in_array($viewer->role, ['super_admin', 'admin'], true)) {
            $staffUsers = User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'role']);
            $developers = $staffUsers;
            $heads = $staffUsers->filter(fn($u) => str_ends_with((string)$u->role, '_head'));
            $staffList = $staffUsers->filter(fn($u) => str_ends_with((string)$u->role, '_staff') || in_array($u->role, ['staff', 'developer']));
            $internList = $staffUsers->filter(fn($u) => $u->role === 'intern');
            $adminList = $staffUsers->filter(fn($u) => in_array($u->role, ['super_admin', 'admin']) || (!str_ends_with((string)$u->role, '_head') && !str_ends_with((string)$u->role, '_staff') && $u->role !== 'intern'));
        } else {
            $assignable = $viewer->getAssignableStaffAndInterns();
            $developers = $assignable;
            $heads = collect();
            $staffList = $assignable->filter(fn($u) => str_ends_with((string)$u->role, '_staff') || in_array($u->role, ['staff', 'developer']));
            $internList = $assignable->filter(fn($u) => $u->role === 'intern');
            $adminList = collect();
        }

        $clients = Client::where('is_active', true)->orderBy('name')->get();

        return view('admin.projects.show', compact('project', 'clients', 'developers', 'heads', 'staffList', 'internList', 'adminList'));
    }

    public function storeTask(Request $request, Project $project)
    {
        $viewer = Auth::user();
        if ($viewer->isStaff() || $viewer->isIntern()) {
            abort(403, 'Unauthorized action. Tasks can only be created by Team Heads and System Administrators.');
        }

        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'priority' => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'estimated_hours' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
        ]);

        if (!$viewer->isSuperAdmin() && !in_array($viewer->role, ['super_admin', 'admin'], true)) {
            $allowedIds = $viewer->getAssignableStaffAndInterns()->pluck('id')->toArray();
            if (!in_array((int)$validated['assigned_to'], $allowedIds, true)) {
                return back()->with('error', 'Unauthorized: You can only assign tasks to staff members and interns in your department/team.');
            }
        }

        $task = Task::create([
            'project_id' => $project->id,
            'assigned_to' => $validated['assigned_to'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
            'estimated_hours' => (float)($validated['estimated_hours'] ?? 0),
            'due_date' => $validated['due_date'],
            'status' => 'TODO',
        ]);

        $this->projectService->calculateProjectProgress($project->id);

        // Dispatch instant push & scheduled reminders strictly to assigned staff member
        $this->taskNotificationService->notifyAssignedStaff($task, Auth::user());

        $dev = User::find($validated['assigned_to']);
        return back()->with('success', "Task added to project Kanban and notifications sent to {$dev->name}!");
    }

    /**
     * Store custom milestone.
     */
    public function storeMilestone(Request $request, Project $project)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Unauthorized action. Milestones can only be created by Team Heads and System Administrators.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phase_order' => 'required|integer|min:1',
            'percentage_share' => 'nullable|numeric|min:0|max:100',
            'payment_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        ProjectMilestone::create([
            'project_id' => $project->id,
            'name' => $validated['name'],
            'phase_order' => $validated['phase_order'],
            'percentage_share' => $validated['percentage_share'] ?? 0,
            'payment_amount' => $validated['payment_amount'] ?? 0,
            'due_date' => $validated['due_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Project Milestone created successfully.');
    }

    /**
     * Update Milestone Status & Trigger Invoice.
     */
    public function updateMilestoneStatus(Request $request, Project $project, ProjectMilestone $milestone)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Unauthorized action. Milestones can only be updated by Department Heads and System Administrators.');
        }

        $validated = $request->validate([
            'name'             => 'nullable|string|max:150',
            'phase_order'      => 'nullable|integer|min:1',
            'percentage_share' => 'nullable|numeric|min:0|max:100',
            'payment_amount'   => 'nullable|numeric|min:0',
            'due_date'         => 'nullable|date',
            'description'      => 'nullable|string',
            'status'           => 'required|in:pending,in_progress,completed,approved',
            'create_invoice'   => 'nullable|boolean',
        ]);

        if (!empty($validated['name'])) {
            $milestone->name = $validated['name'];
        }
        if (isset($validated['phase_order'])) {
            $milestone->phase_order = $validated['phase_order'];
        }
        if (isset($validated['percentage_share'])) {
            $milestone->percentage_share = $validated['percentage_share'];
        }
        if (isset($validated['payment_amount'])) {
            $milestone->payment_amount = $validated['payment_amount'];
        }
        if (array_key_exists('due_date', $validated)) {
            $milestone->due_date = $validated['due_date'];
        }
        if (array_key_exists('description', $validated)) {
            $milestone->description = $validated['description'];
        }

        $milestone->status = $validated['status'];
        if ($validated['status'] === 'completed' || $validated['status'] === 'approved') {
            $milestone->completed_at = $milestone->completed_at ?? now();
        } else {
            $milestone->completed_at = null;
        }

        // Auto trigger tax invoice if requested and payment amount exists
        if (!empty($request->create_invoice) && $milestone->payment_amount > 0 && !$milestone->invoice_id && $project->client_id) {
            $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
            $dto = new InvoiceDTO(
                businessId: $businessId,
                clientId: $project->client_id,
                projectId: $project->id,
                invoiceDate: date('Y-m-d'),
                dueDate: date('Y-m-d', strtotime('+7 days')),
                items: [
                    [
                        'description' => "Milestone Delivery: {$milestone->name} ({$project->name})",
                        'hsn_sac_code' => '998311',
                        'quantity' => 1,
                        'unit_price' => $milestone->payment_amount,
                        'discount_percent' => 0,
                        'gst_rate' => 18,
                    ]
                ],
                notes: "Invoice triggered automatically on milestone completion: {$milestone->name}",
                termsConditions: "Payment due within 7 days of milestone completion.",
                createdBy: Auth::id()
            );

            $invoice = $this->invoiceService->createInvoice($dto);
            $milestone->invoice_id = $invoice->id;
            $milestone->is_payment_released = true;
        }

        $milestone->save();

        // Recalculate project progress based on completed milestones
        $totalMilestones = $project->milestones()->count();
        if ($totalMilestones > 0) {
            $completedCount = $project->milestones()->whereIn('status', ['completed', 'approved'])->count();
            $project->progress_percent = (int)round(($completedCount / $totalMilestones) * 100);
            if ($project->progress_percent >= 100) {
                $project->status = 'COMPLETED';
            }
            $project->save();
        }

        return back()->with('success', "Milestone '{$milestone->name}' updated successfully.");
    }

    /**
     * Delete Project Milestone.
     */
    public function destroyMilestone(Project $project, ProjectMilestone $milestone)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Zero-Trust RBAC: Access Denied to Delete Milestone.');
        }

        $name = $milestone->name;
        $milestone->delete();

        // Recalculate project progress based on remaining milestones
        $totalMilestones = $project->milestones()->count();
        if ($totalMilestones > 0) {
            $completedCount = $project->milestones()->whereIn('status', ['completed', 'approved'])->count();
            $project->progress_percent = (int)round(($completedCount / $totalMilestones) * 100);
            if ($project->progress_percent >= 100) {
                $project->status = 'COMPLETED';
            }
        } else {
            $project->progress_percent = 0;
        }
        $project->save();

        return back()->with('success', "Milestone '{$name}' deleted successfully.");
    }

    /**
     * Store credentials or link to project vault.
     */
    public function storeCredential(Request $request, Project $project)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|in:design,repository,staging,production,credentials,build_files',
            'url_or_host' => 'nullable|string|max:255',
            'username_or_key' => 'nullable|string|max:255',
            'password_or_token' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_confidential' => 'nullable',
        ]);

        $cred = new ProjectCredential([
            'business_id' => $businessId,
            'project_id' => $project->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'url_or_host' => $validated['url_or_host'] ?? null,
            'username_or_key' => $validated['username_or_key'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_confidential' => $request->has('is_confidential') ? 1 : 0,
            'created_by_id' => Auth::id(),
        ]);

        if (!empty($validated['password_or_token'])) {
            $cred->encrypted_password_or_token = $validated['password_or_token'];
        }

        $cred->save();

        return back()->with('success', "Credential '{$cred->title}' safely encrypted in Vault.");
    }

    /**
     * Delete credential.
     */
    public function deleteCredential(Project $project, ProjectCredential $credential)
    {
        $credential->delete();
        return back()->with('success', 'Credential entry deleted.');
    }

    public function edit(Project $project)
    {
        return redirect()->route('admin.projects.show', $project);
    }

    public function update(Request $request, Project $project)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Unauthorized action. Projects can only be edited by Department Heads and System Administrators.');
        }

        $validated = $request->validate([
            'client_id'        => 'nullable|exists:clients,id',
            'name'             => 'sometimes|required|string|max:191',
            'project_type'     => 'nullable|in:product,service',
            'platform_type'    => 'nullable|in:web,mobile_app,ecosystem,saas',
            'live_url'         => 'nullable|url|max:255',
            'app_store_url'    => 'nullable|url|max:255',
            'play_store_url'   => 'nullable|url|max:255',
            'description'      => 'nullable|string',
            'start_date'       => 'sometimes|required|date',
            'deadline'         => 'sometimes|required|date',
            'status'           => 'nullable|in:IN_PROGRESS,COMPLETED,ON_HOLD,CANCELLED',
            'progress_percent' => 'nullable|integer|min:0|max:100',
        ]);

        $project->update($validated);

        return back()->with('success', "Project '{$project->name}' updated successfully.");
    }

    public function destroy(Project $project)
    {
        if (Auth::user()->isStaff() || Auth::user()->isIntern()) {
            abort(403, 'Zero-Trust RBAC: Access Denied to Delete Project.');
        }

        $name = $project->name;
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', "Project '{$name}' deleted successfully.");
    }
}

