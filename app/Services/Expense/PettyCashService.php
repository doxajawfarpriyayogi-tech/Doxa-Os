<?php

namespace App\Services\Expense;

use App\Contracts\ExpenseServiceInterface;
use App\DTOs\Expense\PettyCashEntryDTO;
use App\Models\Payment;
use App\Models\PettyCashEntry;
use Illuminate\Support\Carbon;

class PettyCashService implements ExpenseServiceInterface
{
    public function logExpense(PettyCashEntryDTO $dto): PettyCashEntry
    {
        return PettyCashEntry::create([
            'business_id' => $dto->businessId,
            'category_id' => $dto->categoryId,
            'amount' => $dto->amount,
            'entry_date' => $dto->entryDate,
            'payment_mode' => $dto->paymentMode,
            'bill_proof_path' => $dto->billProofPath,
            'note' => $dto->note,
            'added_by' => $dto->addedBy ?? 1,
        ]);
    }

    public function calculateNetProfit(int $businessId, ?string $startDate = null, ?string $endDate = null): array
    {
        $paymentQuery = Payment::withoutGlobalScopes()->where('business_id', $businessId);
        $expenseQuery = PettyCashEntry::withoutGlobalScopes()->where('business_id', $businessId);

        if ($startDate && $endDate) {
            $paymentQuery->whereBetween('payment_date', [$startDate, $endDate]);
            $expenseQuery->whereBetween('entry_date', [$startDate, $endDate]);
        }

        $totalRevenue = (float)$paymentQuery->sum('amount');
        $totalExpenses = (float)$expenseQuery->sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;
        $profitMargin = $totalRevenue > 0 ? round(($netProfit / $totalRevenue) * 100, 1) : 0;

        return [
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_profit' => $netProfit,
            'profit_margin_pct' => $profitMargin,
        ];
    }
}
