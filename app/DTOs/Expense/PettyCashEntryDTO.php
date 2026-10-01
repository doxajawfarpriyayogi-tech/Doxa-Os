<?php

namespace App\DTOs\Expense;

class PettyCashEntryDTO
{
    public function __construct(
        public int $businessId,
        public int $categoryId,
        public float $amount,
        public string $entryDate,
        public string $note,
        public string $paymentMode = 'CASH',
        public ?string $billProofPath = null,
        public ?int $addedBy = null,
    ) {}
}
