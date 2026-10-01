<?php

namespace App\Contracts;

use App\Models\PettyCashEntry;
use App\DTOs\Expense\PettyCashEntryDTO;

interface ExpenseServiceInterface
{
    public function logExpense(PettyCashEntryDTO $dto): PettyCashEntry;
    public function calculateNetProfit(int $businessId, ?string $startDate = null, ?string $endDate = null): array;
}
