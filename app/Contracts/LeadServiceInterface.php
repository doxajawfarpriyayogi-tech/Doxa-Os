<?php

namespace App\Contracts;

use App\Models\Lead;
use App\DTOs\Lead\CreateLeadDTO;

interface LeadServiceInterface
{
    public function ingestLead(CreateLeadDTO $dto): Lead;
    public function checkForDuplicates(string $phone, ?string $email = null, ?string $company = null): ?Lead;
    public function assignLead(Lead $lead, ?int $userId = null): Lead;
}
