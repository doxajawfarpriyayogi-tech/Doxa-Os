<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Lead\CreateLeadDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Lead\StoreLeadRequest;
use App\Models\Lead;
use App\Models\Partner;
use App\Models\User;
use App\Repositories\LeadRepository;
use App\Services\Lead\LeadIngestionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LeadController extends Controller
{
    public function __construct(
        protected LeadRepository $leadRepository,
        protected LeadIngestionService $leadService
    ) {}

    /**
     * Retrieve all active staff and interns eligible for lead assignment.
     */
    protected function getAssignableLeadUsers()
    {
        return User::with('staffProfile')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereIn('role', [
                    'telecalling_staff',
                    'telecalling_head',
                    'sales_staff',
                    'sales_head',
                    'telecaller',
                    'digital_marketing_head',
                    'digital_marketing_staff',
                    'admin',
                    'super_admin'
                ])
                ->orWhere(function ($sub) {
                    $sub->where('role', 'intern')
                        ->whereHas('staffProfile', function ($sp) {
                            $sp->where('department', 'like', '%telecall%')
                               ->orWhere('department', 'like', '%sales%')
                               ->orWhere('department', 'like', '%market%');
                        });
                });
            })
            ->orderBy('name')
            ->get();
    }

    public function index(Request $request)
    {
        abort_unless(auth()->user()->hasPermission('lead.view'), 403, 'Zero-Trust RBAC: Access Denied to Leads.');

        $viewMode = $request->get('view', 'table');
        $telecallers = $this->getAssignableLeadUsers();

        // 5 Top KPI Metrics
        $totalLeads = Lead::count();
        $newLeads = Lead::where('stage', 'NEW')->count();
        $inProgressLeads = Lead::whereIn('stage', ['CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT', 'NEGOTIATION', 'IN_PROGRESS'])->count();
        $hotLeads = Lead::where('temperature', 'HOT')->count();
        $wonLeads = Lead::where('stage', 'CONVERTED_WON')->count();
        $sources = Lead::select('source')->distinct()->pluck('source')->filter()->values();

        $leads = $this->leadRepository->getPaginatedLeads($request->all());
        return view('admin.leads.index', compact('leads', 'viewMode', 'telecallers', 'totalLeads', 'newLeads', 'inProgressLeads', 'hotLeads', 'wonLeads', 'sources'));
    }

    public function create()
    {
        abort_unless(auth()->user()->hasPermission('lead.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Lead.');

        $telecallers = $this->getAssignableLeadUsers();
        $partners = Partner::with('user')->get();
        return view('admin.leads.create', compact('telecallers', 'partners'));
    }

    public function store(StoreLeadRequest $request)
    {
        abort_unless(auth()->user()->hasPermission('lead.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Lead.');

        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $dto = CreateLeadDTO::fromArray($request->validated(), $businessId);

        $lead = $this->leadService->ingestLead($dto);

        return redirect()->route('admin.leads.index')->with('success', "Lead #{$lead->id} ({$lead->name}) created successfully.");
    }

    public function show(Lead $lead)
    {
        abort_unless(auth()->user()->hasPermission('lead.view'), 403, 'Zero-Trust RBAC: Access Denied.');
        return redirect()->route('admin.leads.edit', $lead);
    }

    public function edit(Lead $lead)
    {
        abort_unless(auth()->user()->hasPermission('lead.edit') || auth()->user()->hasPermission('lead.view'), 403, 'Zero-Trust RBAC: Access Denied.');

        $telecallers = $this->getAssignableLeadUsers();
        $partners = Partner::with('user')->get();
        return view('admin.leads.edit', compact('lead', 'telecallers', 'partners'));
    }

    public function update(Request $request, Lead $lead)
    {
        abort_unless(auth()->user()->hasPermission('lead.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Lead.');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'source' => 'required|string|max:100',
            'temperature' => 'required|in:HOT,WARM,COLD',
            'inquiry_type' => 'nullable|string|max:100',
            'requirement_notes' => 'nullable|string|max:2000',
            'assigned_to' => 'nullable|exists:users,id',
            'budget_estimate' => 'nullable|numeric|min:0',
        ]);

        $lead->update($validated);

        return redirect()->route('admin.leads.index')->with('success', "Lead #{$lead->id} ({$lead->name}) updated successfully.");
    }

    public function destroy(Lead $lead)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('lead.delete'), 403, 'Zero-Trust RBAC: Access Denied to Delete Lead.');

        $leadName = $lead->name;
        $leadId = $lead->id;
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', "Lead #{$leadId} ({$leadName}) deleted successfully.");
    }

    public function updateStage(Request $request, Lead $lead)
    {
        abort_unless(auth()->user()->hasPermission('lead.edit'), 403, 'Zero-Trust RBAC: Access Denied to Update Stage.');

        $validated = $request->validate([
            'stage' => 'required|in:NEW,CONTACTED,REQUIREMENT_COLLECTED,QUOTATION_SENT,NEGOTIATION,CONVERTED_WON,LOST',
        ]);

        $lead->update(['stage' => $validated['stage']]);

        return response()->json(['status' => 'success', 'message' => 'Stage updated.']);
    }

    public function reassign(Request $request, Lead $lead)
    {
        abort_unless(auth()->user()->hasPermission('lead.assign'), 403, 'Zero-Trust RBAC: Access Denied to Assign Leads.');

        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $oldUser = $lead->assignedUser;
        $targetUser = User::findOrFail($validated['assigned_to']);
        $lead->update(['assigned_to' => $targetUser->id]);

        \App\Models\LeadTimeline::create([
            'lead_id'     => $lead->id,
            'user_id'     => Auth::id(),
            'event_type'  => 'TRANSFERRED',
            'description' => "Lead reassigned from " . ($oldUser ? $oldUser->name : 'Unassigned') . " to {$targetUser->name} by " . Auth::user()->name,
            'metadata'    => [
                'transferred_by'  => Auth::id(),
                'transferred_at'  => now()->toIso8601String(),
                'from_user'       => $oldUser?->name,
                'to_user'         => $targetUser->name,
                'transfer_status' => 'COMPLETED',
            ],
        ]);

        return back()->with('success', "Lead reassigned to {$targetUser->name} successfully.");
    }
}
