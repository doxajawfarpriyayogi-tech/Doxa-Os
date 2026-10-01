<?php

namespace App\DTOs\Billing;

class QuotationDTO
{
    public function __construct(
        public int $businessId,
        public ?int $clientId,
        public ?int $leadId,
        public string $quotationDate,
        public string $validUntil,
        public array $items, // array of ['description', 'hsn_sac_code', 'quantity', 'unit_price', 'discount_percent', 'gst_rate']
        public float $discountAmount = 0.0,
        public ?string $termsConditions = null,
        public ?array $scopeOfWork = null,
        public ?array $techStack = null,
        public ?int $timelineWeeks = null,
        public ?string $paymentTerms = null,
        public ?string $deliverables = null,
        public ?int $createdBy = null,
    ) {}
}
