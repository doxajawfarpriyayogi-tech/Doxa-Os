<?php

namespace App\Repositories;

use App\Models\PettyCashEntry;
use App\Models\ExpenseCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class ExpenseRepository
{
    public function getPaginatedExpenses(int $perPage = 10): LengthAwarePaginator
    {
        return PettyCashEntry::with(['category', 'addedByUser', 'approvedByUser'])
            ->latest('entry_date')
            ->paginate($perPage);
    }

    public function getAllCategories(): array
    {
        return ExpenseCategory::all()->all();
    }
}
