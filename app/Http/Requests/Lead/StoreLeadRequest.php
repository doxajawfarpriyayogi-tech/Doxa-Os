<?php

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:191',
            'company_name' => 'nullable|string|max:191',
            'source' => 'required|string|in:META_ADS,GOOGLE_ADS,WHATSAPP_BUSINESS,WEBSITE_LANDING_PAGE,FIELD_MANUAL,REFERRAL,DIGITAL_PARTNER,EXCEL_CSV,MANUAL_LEAD',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'requirement_notes' => 'nullable|string',
            'budget_estimate' => 'nullable|numeric|min:0',
            'temperature' => 'nullable|in:COLD,WARM,HOT',
            'assigned_to' => 'nullable|exists:users,id',
            'partner_id' => 'nullable|exists:partners,id',
        ];
    }
}
