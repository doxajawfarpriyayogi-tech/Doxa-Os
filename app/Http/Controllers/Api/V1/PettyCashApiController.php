<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Expense\PettyCashEntryDTO;
use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use App\Services\Expense\PettyCashService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PettyCashApiController extends Controller
{
    public function __construct(protected PettyCashService $expenseService) {}

    public function categories(): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => ExpenseCategory::all()]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:1',
            'entry_date' => 'required|date',
            'note' => 'required|string|max:255',
            'payment_mode' => 'nullable|in:CASH,UPI,OFFICE_CARD',
            'bill_proof' => 'nullable|file|max:10240',
        ]);

        $proofPath = null;
        if ($request->hasFile('bill_proof')) {
            $proofPath = $request->file('bill_proof')->store('expenses', 'public');
        }

        $dto = new PettyCashEntryDTO(
            businessId: $user->business_id ?? 1,
            categoryId: (int)$validated['category_id'],
            amount: (float)$validated['amount'],
            entryDate: $validated['entry_date'],
            note: $validated['note'],
            paymentMode: $validated['payment_mode'] ?? 'CASH',
            billProofPath: $proofPath,
            addedBy: $user->id
        );

        $entry = $this->expenseService->logExpense($dto);

        return response()->json(['status' => 'success', 'entry' => $entry], 201);
    }
}
