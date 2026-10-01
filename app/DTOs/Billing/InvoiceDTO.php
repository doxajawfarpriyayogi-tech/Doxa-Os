<?php

namespace App\DTOs\Billing;

class InvoiceDTO
{
    public function __construct(
        public int $businessId,
        public int $clientId,
        public ?int $quotationId = null,
        public string $invoiceDate = '',
        public string $dueDate = '',
        public array $items = [], // array of ['description', 'hsn_sac_code', 'quantity', 'unit_price', 'discount_percent', 'gst_rate']
        public float $discountAmount = 0.0,
        public ?string $notes = null,
        public ?int $createdBy = null,
        public ?int $projectId = null,
        public ?string $termsConditions = null,
    ) {}
}
