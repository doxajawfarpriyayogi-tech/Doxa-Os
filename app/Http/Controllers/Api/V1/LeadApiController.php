<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Lead\CreateLeadDTO;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\Lead\LeadIngestionService;
use App\Services\Lead\TelecallingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadApiController extends Controller
{
    public function __construct(
        protected LeadIngestionService $leadService,
        protected TelecallingService $telecallingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $leads = Lead::where(function ($q) use ($user) {
            if ($user->role === 'telecaller') {
                $q->where('assigned_to', $user->id);
            }
        })
        ->whereNotIn('stage', ['CONVERTED_WON', 'LOST'])
        ->latest()
        ->paginate(20);

        return response()->json(['status' => 'success', 'data' => $leads]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email',
            'company_name' => 'nullable|string',
            'source' => 'nullable|string',
            'requirement_notes' => 'nullable|string',
        ]);

        $dto = new CreateLeadDTO(
            businessId: $user->business_id ?? 1,
            source: $validated['source'] ?? 'FIELD_MANUAL',
            name: $validated['name'],
            phone: $validated['phone'],
            email: $validated['email'] ?? null,
            companyName: $validated['company_name'] ?? null,
            requirementNotes: $validated['requirement_notes'] ?? null,
            assignedTo: $user->id
        );

        $lead = $this->leadService->ingestLead($dto);

        return response()->json(['status' => 'success', 'lead' => $lead], 201);
    }

    public function logCall(Request $request, Lead $lead): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'outcome' => 'required|string',
            'duration_seconds' => 'required|integer|min:0',
            'call_notes' => 'nullable|string',
            'next_follow_up' => 'nullable|date',
        ]);

        $callLog = $this->telecallingService->logCall(
            lead: $lead,
            userId: $user->id,
            outcome: $validated['outcome'],
            durationSeconds: (int)$validated['duration_seconds'],
            callNotes: $validated['call_notes'] ?? null,
            nextFollowUp: $validated['next_follow_up'] ?? null
        );

        return response()->json(['status' => 'success', 'call_log' => $callLog]);
    }
}
