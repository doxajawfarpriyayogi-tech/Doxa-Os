<?php

namespace App\Services\Lead;

use App\Contracts\LeadServiceInterface;
use App\DTOs\Lead\CreateLeadDTO;
use App\Events\LeadIngestedEvent;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadTimeline;

class LeadIngestionService implements LeadServiceInterface
{
    public function __construct(
        protected DuplicateCheckService $duplicateChecker,
        protected LeadAssignmentService $assigner
    ) {}

    public function ingestLead(CreateLeadDTO $dto): Lead
    {
        $dup = $this->duplicateChecker->findDuplicate($dto->businessId, $dto->phone, $dto->email, $dto->companyName);
        $isDuplicate = $dup !== null;

        $lead = Lead::create([
            'business_id' => $dto->businessId,
            'meta_leadgen_id' => $dto->metaLeadgenId,
            'meta_ad_id' => $dto->metaAdId,
            'meta_form_id' => $dto->metaFormId,
            'meta_page_id' => $dto->metaPageId,
            'campaign_id' => $dto->campaignId,
            'source' => $dto->source,
            'name' => $dto->name,
            'company_name' => $dto->companyName,
            'phone' => $dto->phone,
            'email' => $dto->email,
            'city' => $dto->city,
            'state' => $dto->state,
            'requirement_notes' => $dto->requirementNotes,
            'raw_field_data' => $dto->rawFieldData,
            'budget_estimate' => $dto->budgetEstimate,
            'stage' => 'NEW',
            'temperature' => $dto->temperature,
            'is_duplicate' => $isDuplicate,
            'assigned_to' => $dto->assignedTo,
            'partner_id' => $dto->partnerId,
            'lead_created_time' => $dto->leadCreatedTime,
        ]);

        if ($dto->campaignId) {
            Campaign::where('id', $dto->campaignId)->increment('leads_count');
        }

        $sourceLabel = $dto->source;
        if (!empty($dto->metaLeadgenId)) {
            $sourceLabel .= " [Meta Lead ID: {$dto->metaLeadgenId}]";
        }

        LeadTimeline::create([
            'lead_id' => $lead->id,
            'user_id' => $dto->assignedTo,
            'event_type' => 'INGESTED',
            'description' => "Lead captured via {$sourceLabel}" . ($isDuplicate ? " (⚠️ Duplicate warning)" : ""),
            'metadata' => [
                'duplicate_check' => $dup,
                'meta_leadgen_id' => $dto->metaLeadgenId,
                'meta_ad_id' => $dto->metaAdId,
                'meta_form_id' => $dto->metaFormId,
            ],
        ]);

        if (empty($lead->assigned_to)) {
            $this->assigner->autoAssignRoundRobin($lead);
        }

        event(new LeadIngestedEvent($lead));

        return $lead;
    }

    public function checkForDuplicates(string $phone, ?string $email = null, ?string $company = null): ?Lead
    {
        return Lead::where('phone', $phone)->first();
    }

    public function assignLead(Lead $lead, ?int $userId = null): Lead
    {
        if ($userId) {
            $lead->update(['assigned_to' => $userId]);
            LeadTimeline::create([
                'lead_id' => $lead->id,
                'user_id' => $userId,
                'event_type' => 'ASSIGNED',
                'description' => "Lead manually assigned to user ID {$userId}",
            ]);
        } else {
            $this->assigner->autoAssignRoundRobin($lead);
        }

        return $lead;
    }
}
