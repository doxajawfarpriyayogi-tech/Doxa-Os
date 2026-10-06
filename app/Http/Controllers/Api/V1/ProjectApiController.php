<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Billing\InvoiceDTO;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCredential;
use App\Models\ProjectMilestone;
use App\Models\Task;
use App\Repositories\ProjectRepository;
use App\Services\Billing\InvoiceService;
use App\Services\Project\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectApiController extends Controller
{
    public function __construct(
        protected ProjectRepository $projectRepository,
        protected ProjectService $projectService,
        protected InvoiceService $invoiceService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $projects = $this->projectRepository->getPaginatedProjects($request->all());

        return response()->json([
            'status' => 'success',
            'data'   => $projects,
        ]);
    }

    public function show(Project $project): JsonResponse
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

        return response()->json([
            'status'  => 'success',
            'project' => $project,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $clientId = $request->input('client_id');
        if (!$clientId || !\App\Models\Client::where('id', $clientId)->exists()) {
            $firstClient = \App\Models\Client::first();
            $clientId = $firstClient ? $firstClient->id : 1;
        }

        $startDate = $request->input('start_date') ?? now()->toDateString();
        $deadline = $request->input('deadline') ?? now()->addDays(90)->toDateString();

        $request->merge([
            'client_id'  => $clientId,
            'start_date' => $startDate,
            'deadline'   => $deadline,
        ]);

        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'name'        => 'required|string|max:191',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'deadline'    => 'required|date|after_or_equal:start_date',
        ]);

        $project = Project::create([
            'business_id'      => $businessId,
            'client_id'        => $validated['client_id'],
            'name'             => $validated['name'],
            'description'      => $validated['description'] ?? null,
            'start_date'       => $validated['start_date'],
            'deadline'         => $validated['deadline'],
            'progress_percent' => 0,
            'status'           => 'IN_PROGRESS',
        ]);

        // Standard 5-tier IT Lifecycle Milestones
        $defaultMilestones = [
            ['name' => '1. Wireframes, SRS & Architecture Design', 'phase_order' => 1, 'percentage_share' => 15, 'description' => 'Figma UI/UX prototype, Database Schema, and System Architecture sign-off.'],
            ['name' => '2. Frontend Responsive UI Development', 'phase_order' => 2, 'percentage_share' => 25, 'description' => 'Pixel-perfect Blade/CSS/JS frontend components and cross-device testing.'],
            ['name' => '3. Core Backend APIs, DB & Logic', 'phase_order' => 3, 'percentage_share' => 30, 'description' => 'Laravel RESTful APIs, RBAC authentication, business logic, and database operations.'],
            ['name' => '4. Quality Assurance, Security & Bug Fixing', 'phase_order' => 4, 'percentage_share' => 20, 'description' => 'End-to-end user testing, defect resolution, load testing & penetration check.'],
            ['name' => '5. Cloud Deployment & App Store Launch', 'phase_order' => 5, 'percentage_share' => 10, 'description' => 'Production server launch, SSL, Domain setup, Handover.']
        ];

        foreach ($defaultMilestones as $m) {
            ProjectMilestone::create([
                'project_id'       => $project->id,
                'name'             => $m['name'],
                'phase_order'      => $m['phase_order'],
                'percentage_share' => $m['percentage_share'],
                'description'      => $m['description'],
                'status'           => $m['phase_order'] === 1 ? 'in_progress' : 'pending',
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => "Project '{$project->name}' created with 5 standard milestones!",
            'project' => $project->load(['milestones', 'client']),
        ], 201);
    }

    public function storeTask(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'assigned_to'     => 'required|exists:users,id',
            'title'           => 'required|string|max:191',
            'description'     => 'nullable|string',
            'priority'        => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'estimated_hours' => 'nullable|numeric|min:0',
            'due_date'        => 'required|date',
        ]);

        $task = Task::create([
            'project_id'      => $project->id,
            'assigned_to'     => $validated['assigned_to'],
            'title'           => $validated['title'],
            'description'     => $validated['description'] ?? null,
            'priority'        => $validated['priority'],
            'estimated_hours' => (float)($validated['estimated_hours'] ?? 0),
            'due_date'        => $validated['due_date'],
            'status'          => 'TODO',
        ]);

        $this->projectService->calculateProjectProgress($project->id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Task added to project Kanban.',
            'task'    => $task->load('assignedUser'),
        ], 201);
    }

    public function storeMilestone(Request $request, Project $project): JsonResponse
    {
        $name = $request->input('name') ?? $request->input('title') ?? 'Milestone';
        $phaseOrder = $request->input('phase_order') ?? (($project->milestones()->max('phase_order') ?? 0) + 1);
        $paymentAmount = $request->input('payment_amount') ?? $request->input('amount') ?? 0;

        $request->merge([
            'name'           => $name,
            'phase_order'    => (int)$phaseOrder,
            'payment_amount' => $paymentAmount,
        ]);

        $validated = $request->validate([
            'name'             => 'required|string|max:150',
            'phase_order'      => 'required|integer|min:1',
            'percentage_share' => 'nullable|numeric|min:0|max:100',
            'payment_amount'   => 'nullable|numeric|min:0',
            'due_date'         => 'nullable|date',
            'description'      => 'nullable|string',
        ]);

        $milestone = ProjectMilestone::create([
            'project_id'       => $project->id,
            'name'             => $validated['name'],
            'phase_order'      => $validated['phase_order'],
            'percentage_share' => $validated['percentage_share'] ?? 0,
            'payment_amount'   => $validated['payment_amount'] ?? 0,
            'due_date'         => $validated['due_date'] ?? null,
            'description'      => $validated['description'] ?? null,
            'status'           => 'pending',
        ]);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Project milestone created successfully.',
            'milestone' => $milestone,
        ], 201);
    }

    public function updateMilestoneStatus(Request $request, Project $project, ProjectMilestone $milestone): JsonResponse
    {
        $status = strtolower(trim((string)$request->input('status', 'completed')));
        $request->merge(['status' => $status]);

        $validated = $request->validate([
            'status'         => 'required|in:pending,in_progress,completed,approved',
            'create_invoice' => 'nullable|boolean',
        ]);

        $milestone->status = $validated['status'];
        if ($validated['status'] === 'completed' || $validated['status'] === 'approved') {
            $milestone->completed_at = now();
        }

        $invoiceCreated = null;
        if (!empty($request->create_invoice) && $milestone->payment_amount > 0 && !$milestone->invoice_id && $project->client_id) {
            $businessId = $request->user()->business_id ?? 1;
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
                createdBy: $request->user()->id
            );

            $invoice = $this->invoiceService->createInvoice($dto);
            $milestone->invoice_id = $invoice->id;
            $milestone->is_payment_released = true;
            $invoiceCreated = $invoice;
        }

        $milestone->save();

        // Recalculate progress
        $total = $project->milestones()->count();
        if ($total > 0) {
            $completed = $project->milestones()->whereIn('status', ['completed', 'approved'])->count();
            $project->progress_percent = (int)round(($completed / $total) * 100);
            if ($project->progress_percent >= 100) {
                $project->status = 'COMPLETED';
            }
            $project->save();
        }

        return response()->json([
            'status'    => 'success',
            'message'   => "Milestone '{$milestone->name}' updated successfully.",
            'milestone' => $milestone,
            'invoice'   => $invoiceCreated,
        ]);
    }

    public function storeCredential(Request $request, Project $project): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $title = $request->input('title') ?? $request->input('service_name') ?? 'Vault Credential';
        $category = strtolower(trim((string)($request->input('category') ?? 'production')));
        $validCategories = ['design', 'repository', 'staging', 'production', 'credentials', 'build_files'];
        if (!in_array($category, $validCategories)) {
            $category = 'production';
        }

        $url = $request->input('url_or_host') ?? $request->input('url');
        $userKey = $request->input('username_or_key') ?? $request->input('username');
        $passToken = $request->input('password_or_token') ?? $request->input('password');

        $request->merge([
            'title'             => $title,
            'category'          => $category,
            'url_or_host'       => $url,
            'username_or_key'   => $userKey,
            'password_or_token' => $passToken,
        ]);

        $validated = $request->validate([
            'title'             => 'required|string|max:150',
            'category'          => 'required|in:design,repository,staging,production,credentials,build_files',
            'url_or_host'       => 'nullable|string|max:255',
            'username_or_key'   => 'nullable|string|max:255',
            'password_or_token' => 'nullable|string',
            'notes'             => 'nullable|string',
            'is_confidential'   => 'nullable|boolean',
        ]);

        $cred = new ProjectCredential([
            'business_id'       => $businessId,
            'project_id'        => $project->id,
            'title'             => $validated['title'],
            'category'          => $validated['category'],
            'url_or_host'       => $validated['url_or_host'] ?? null,
            'username_or_key'   => $validated['username_or_key'] ?? null,
            'notes'             => $validated['notes'] ?? null,
            'is_confidential'   => !empty($validated['is_confidential']) ? 1 : 0,
            'created_by_id'     => $user->id,
        ]);

        if (!empty($validated['password_or_token'])) {
            $cred->encrypted_password_or_token = $validated['password_or_token'];
        }

        $cred->save();

        return response()->json([
            'status'     => 'success',
            'message'    => "Credential '{$cred->title}' safely encrypted in Vault.",
            'credential' => $cred,
        ], 201);
    }
}
