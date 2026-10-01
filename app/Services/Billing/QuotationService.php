<?php

namespace App\Services\Billing;

use App\DTOs\Billing\QuotationDTO;
use App\Events\QuotationAcceptedEvent;
use App\Models\Business;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Client;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class QuotationService
{
    public function createQuotation(QuotationDTO $dto): Quotation
    {
        return DB::transaction(function () use ($dto) {
            $business = Business::findOrFail($dto->businessId);

            $quotationNumber = ($business->quotation_prefix ?? 'QT/') . str_pad($business->next_quotation_number, 5, '0', STR_PAD_LEFT);
            $business->increment('next_quotation_number');

            $subtotal = 0.0;
            $cgstTotal = 0.0;
            $sgstTotal = 0.0;
            $igstTotal = 0.0;
            $taxableTotal = 0.0;

            $client = $dto->clientId ? Client::find($dto->clientId) : null;
            $isInterState = $client && $client->state_code && $client->state_code !== $business->state_code;
            $isGst = $business->gst_mode === 'GST_REGISTERED';

            foreach ($dto->items as $item) {
                $qty = (float)$item['quantity'];
                $rate = (float)$item['unit_price'];
                $disc = (float)($item['discount_percent'] ?? 0);
                $gstRate = $isGst ? (float)($item['gst_rate'] ?? 18) : 0;

                $gross = $qty * $rate;
                $taxable = $gross - ($gross * ($disc / 100));
                $taxableTotal += $taxable;
                $subtotal += $gross;

                if ($isGst) {
                    if ($isInterState) {
                        $igstTotal += ($taxable * ($gstRate / 100));
                    } else {
                        $half = $gstRate / 2;
                        $cgstTotal += ($taxable * ($half / 100));
                        $sgstTotal += ($taxable * ($half / 100));
                    }
                }
            }

            $taxableTotal -= $dto->discountAmount;
            $totalAmount = $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal;

            $quotation = Quotation::create([
                'business_id' => $dto->businessId,
                'client_id' => $dto->clientId,
                'lead_id' => $dto->leadId,
                'quotation_number' => $quotationNumber,
                'quotation_date' => $dto->quotationDate,
                'valid_until' => $dto->validUntil,
                'subtotal' => $subtotal,
                'discount_amount' => $dto->discountAmount,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,
                'total_amount' => $totalAmount,
                'terms_conditions' => $dto->termsConditions,
                'scope_of_work' => $dto->scopeOfWork,
                'tech_stack' => $dto->techStack,
                'timeline_weeks' => $dto->timelineWeeks,
                'payment_terms' => $dto->paymentTerms,
                'deliverables' => $dto->deliverables,
                'status' => 'DRAFT',
                'created_by' => $dto->createdBy ?? 1,
            ]);

            foreach ($dto->items as $item) {
                $qty = (float)$item['quantity'];
                $rate = (float)$item['unit_price'];
                $disc = (float)($item['discount_percent'] ?? 0);
                $gstRate = $isGst ? (float)($item['gst_rate'] ?? 18) : 0;
                $gross = $qty * $rate;
                $taxable = $gross - ($gross * ($disc / 100));
                $tax = $isGst ? ($taxable * ($gstRate / 100)) : 0;

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'description' => $item['description'],
                    'hsn_sac_code' => $item['hsn_sac_code'] ?? '998311',
                    'quantity' => $qty,
                    'unit_price' => $rate,
                    'discount_percent' => $disc,
                    'taxable_value' => $taxable,
                    'gst_rate' => $gstRate,
                    'total' => $taxable + $tax,
                ]);
            }

            if ($dto->leadId) {
                Lead::where('id', $dto->leadId)->update(['stage' => 'QUOTATION_SENT']);
            }

            return $quotation;
        });
    }

    public function acceptQuotation(Quotation $quotation): void
    {
        $quotation->update(['status' => 'ACCEPTED']);
        event(new QuotationAcceptedEvent($quotation));
    }
}
