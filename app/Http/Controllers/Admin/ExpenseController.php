<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Expense\PettyCashEntryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expense\StorePettyCashRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Repositories\ExpenseRepository;
use App\Services\Expense\PettyCashService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ExpenseController extends Controller
{
    public function __construct(
        protected PettyCashService $expenseService,
        protected ExpenseRepository $expenseRepository
    ) {}

    public function index()
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $expenses = $this->expenseRepository->getPaginatedExpenses();
        $categories = $this->expenseRepository->getAllCategories();
        $profitData = $this->expenseService->calculateNetProfit($businessId);

        return view('admin.expenses.index', compact('expenses', 'categories', 'profitData'));
    }

    public function store(StorePettyCashRequest $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validated();

        $proofPath = null;
        if ($request->hasFile('bill_proof')) {
            $proofPath = $request->file('bill_proof')->store('expenses', 'public');
        }

        $dto = new PettyCashEntryDTO(
            businessId: $businessId,
            categoryId: (int)$validated['category_id'],
            amount: (float)$validated['amount'],
            entryDate: $validated['entry_date'],
            note: $validated['note'],
            paymentMode: $validated['payment_mode'],
            billProofPath: $proofPath,
            addedBy: Auth::id()
        );

        $this->expenseService->logExpense($dto);

        return back()->with('success', 'Petty cash expense recorded successfully.');
    }

    public function storeCategory(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'icon_key' => 'nullable|string|max:50',
        ]);

        ExpenseCategory::create([
            'business_id' => $businessId,
            'name' => $validated['name'],
            'icon_key' => $validated['icon_key'] ?? 'receipt',
        ]);

        return back()->with('success', 'Expense category created.');
    }

    public function destroy(Expense $expense)
    {
        abort_unless(auth()->user()->hasPermission('expense.delete') || auth()->user()->hasPermission('expense.view') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $expense->delete();

        return back()->with('success', 'Petty cash expense entry deleted.');
    }
}

