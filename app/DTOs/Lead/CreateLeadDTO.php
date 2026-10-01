<?php

namespace App\DTOs\Lead;

class CreateLeadDTO
{
    public function __construct(
        public int $businessId,
        public string $source,
        public string $name,
        public string $phone,
        public ?string $email = null,
        public ?string $companyName = null,
        public ?string $city = null,
        public ?string $state = null,
        public ?string $requirementNotes = null,
        public ?float $budgetEstimate = null,
        public string $temperature = 'WARM',
        public ?int $assignedTo = null,
        public ?int $partnerId = null,
        public ?string $metaLeadgenId = null,
        public ?string $metaAdId = null,
        public ?string $metaFormId = null,
        public ?string $metaPageId = null,
        public ?int $campaignId = null,
        public ?array $rawFieldData = null,
        public mixed $leadCreatedTime = null,
    ) {}

    public static function fromArray(array $data, int $businessId): self
    {
        return new self(
            businessId: $businessId,
            source: $data['source'] ?? 'MANUAL_LEAD',
            name: $data['name'],
            phone: $data['phone'],
            email: $data['email'] ?? null,
            companyName: $data['company_name'] ?? null,
            city: $data['city'] ?? null,
            state: $data['state'] ?? 'Tamil Nadu',
            requirementNotes: $data['requirement_notes'] ?? null,
            budgetEstimate: isset($data['budget_estimate']) ? (float)$data['budget_estimate'] : null,
            temperature: $data['temperature'] ?? 'WARM',
            assignedTo: isset($data['assigned_to']) ? (int)$data['assigned_to'] : null,
            partnerId: isset($data['partner_id']) ? (int)$data['partner_id'] : null,
            metaLeadgenId: $data['meta_leadgen_id'] ?? null,
            metaAdId: $data['meta_ad_id'] ?? null,
            metaFormId: $data['meta_form_id'] ?? null,
            metaPageId: $data['meta_page_id'] ?? null,
            campaignId: isset($data['campaign_id']) ? (int)$data['campaign_id'] : null,
            rawFieldData: $data['raw_field_data'] ?? null,
            leadCreatedTime: $data['lead_created_time'] ?? null,
        );
    }
}
