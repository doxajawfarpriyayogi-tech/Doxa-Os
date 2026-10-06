<?php

namespace App\Http\Controllers\Webhooks;

use App\DTOs\Lead\CreateLeadDTO;
use App\Http\Controllers\Controller;
use App\Services\Lead\LeadIngestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LandingPageLeadApiController extends Controller
{
    public function __construct(protected LeadIngestionService $ingestionService) {}

    public function submit(Request $request): JsonResponse
    {
        $requirement = $request->input('requirement') ?? $request->input('message') ?? 'General Website Inquiry';
        $request->merge(['requirement' => $requirement]);

        $validated = $request->validate([
            'business_id' => 'nullable|integer',
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email',
            'city' => 'nullable|string',
            'requirement' => 'nullable|string',
            'landing_page_url' => 'nullable|url',
        ]);

        $dto = new CreateLeadDTO(
            businessId: (int)($validated['business_id'] ?? 1),
            source: 'WEBSITE_LANDING_PAGE',
            name: $validated['name'],
            phone: $validated['phone'],
            email: $validated['email'] ?? null,
            city: $validated['city'] ?? null,
            requirementNotes: ($validated['requirement'] ?? '') . " [From: " . ($validated['landing_page_url'] ?? 'Website Form') . "]"
        );

        $lead = $this->ingestionService->ingestLead($dto);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! We received your enquiry and our team will get in touch shortly.',
            'lead_id' => $lead->id,
        ], 201);
    }
}
