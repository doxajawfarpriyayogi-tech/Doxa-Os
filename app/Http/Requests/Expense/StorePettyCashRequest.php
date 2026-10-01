<?php

namespace App\Http\Requests\Expense;

use Illuminate\Foundation\Http\FormRequest;

class StorePettyCashRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.5',
            'entry_date' => 'required|date',
            'note' => 'required|string|max:255',
            'payment_mode' => 'required|in:CASH,UPI,OFFICE_CARD',
            'bill_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ];
    }
}
