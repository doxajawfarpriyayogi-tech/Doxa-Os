<?php

namespace App\Services\Billing;

use App\DTOs\Billing\InvoiceDTO;
use App\Models\Business;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lead;
use App\Models\Quotation;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function createInvoice(InvoiceDTO $dto): Invoice
    {
        return DB::transaction(function () use ($dto) {
            $business = Business::findOrFail($dto->businessId);
            $client = Client::findOrFail($dto->clientId);

            $invoiceNumber = ($business->invoice_prefix ?? 'INV/') . str_pad($business->next_invoice_number, 5, '0', STR_PAD_LEFT);
            $business->increment('next_invoice_number');

            $subtotal = 0.0;
            $cgstTotal = 0.0;
            $sgstTotal = 0.0;
            $igstTotal = 0.0;
            $taxableTotal = 0.0;

            $isInterState = $client->state_code && $client->state_code !== $business->state_code;
            $isGst = $business->gst_mode === 'GST_REGISTERED';

            $preliminaryTaxableTotal = 0.0;
            $preparedItems = [];
            foreach ($dto->items as $item) {
                $qty = (float)$item['quantity'];
                $rate = (float)$item['unit_price'];
                $disc = (float)($item['discount_percent'] ?? 0);
                $gstRate = $isGst ? (float)($item['gst_rate'] ?? 18) : 0;

                $gross = $qty * $rate;
                $itemTaxable = $gross - ($gross * ($disc / 100));
                $subtotal += $gross;
                $preliminaryTaxableTotal += $itemTaxable;

                $preparedItems[] = [
                    'description' => $item['description'],
                    'hsn_sac_code' => $item['hsn_sac_code'] ?? null,
                    'quantity' => $qty,
                    'unit_price' => $rate,
                    'discount_percent' => $disc,
                    'gst_rate' => $gstRate,
                    'item_taxable' => $itemTaxable,
                ];
            }

            $discountAmount = (float)$dto->discountAmount;
            $taxableTotal = 0.0;
            $cgstTotal = 0.0;
            $sgstTotal = 0.0;
            $igstTotal = 0.0;

            foreach ($preparedItems as &$pItem) {
                $itemDiscount = ($preliminaryTaxableTotal > 0 && $discountAmount > 0)
                    ? ($pItem['item_taxable'] / $preliminaryTaxableTotal) * $discountAmount
                    : 0.0;
                $taxable = max(0, $pItem['item_taxable'] - $itemDiscount);
                $pItem['taxable_value'] = $taxable;
                $taxableTotal += $taxable;

                $tax = 0.0;
                if ($isGst) {
                    $gstRate = $pItem['gst_rate'];
                    if ($isInterState) {
                        $itemIgst = ($taxable * ($gstRate / 100));
                        $igstTotal += $itemIgst;
                        $tax = $itemIgst;
                    } else {
                        $half = $gstRate / 2;
                        $itemCgst = ($taxable * ($half / 100));
                        $itemSgst = ($taxable * ($half / 100));
                        $cgstTotal += $itemCgst;
                        $sgstTotal += $itemSgst;
                        $tax = $itemCgst + $itemSgst;
                    }
                }
                $pItem['tax'] = $tax;
                $pItem['total'] = $taxable + $tax;
            }
            unset($pItem);

            $totalAmount = $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal;

            $invoice = Invoice::create([
                'business_id' => $dto->businessId,
                'client_id' => $dto->clientId,
                'quotation_id' => $dto->quotationId,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => $dto->invoiceDate,
                'due_date' => $dto->dueDate,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,
                'total_amount' => $totalAmount,
                'paid_amount' => 0.0,
                'pending_balance' => $totalAmount,
                'status' => 'UNPAID',
                'notes' => $dto->termsConditions ? (($dto->notes ? $dto->notes . "\n\n" : '') . "Terms & Conditions:\n" . $dto->termsConditions) : $dto->notes,
                'created_by' => $dto->createdBy ?? 1,
            ]);

            foreach ($preparedItems as $pItem) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $pItem['description'],
                    'hsn_sac_code' => $pItem['hsn_sac_code'],
                    'quantity' => $pItem['quantity'],
                    'unit_price' => $pItem['unit_price'],
                    'discount_percent' => $pItem['discount_percent'],
                    'taxable_value' => $pItem['taxable_value'],
                    'gst_rate' => $pItem['gst_rate'],
                    'total' => $pItem['total'],
                ]);
            }

            return $invoice;
        });
    }

    public function updateInvoice(Invoice $invoice, array $data): Invoice
    {
        return DB::transaction(function () use ($invoice, $data) {
            $business = Business::findOrFail($invoice->business_id);
            $client = Client::findOrFail($invoice->client_id);

            $isInterState = $client->state_code && $client->state_code !== $business->state_code;
            $isGst = $business->gst_mode === 'GST_REGISTERED';

            $subtotal = 0.0;
            $cgstTotal = 0.0;
            $sgstTotal = 0.0;
            $igstTotal = 0.0;
            $taxableTotal = 0.0;

            $invoice->items()->delete();

            $preliminaryTaxableTotal = 0.0;
            $preparedItems = [];
            foreach ($data['items'] as $item) {
                $qty = (float)$item['quantity'];
                $rate = (float)$item['unit_price'];
                $disc = (float)($item['discount_percent'] ?? 0);
                $gstRate = $isGst ? (float)($item['gst_rate'] ?? 18) : 0;

                $gross = $qty * $rate;
                $itemTaxable = $gross - ($gross * ($disc / 100));
                $subtotal += $gross;
                $preliminaryTaxableTotal += $itemTaxable;

                $preparedItems[] = [
                    'description' => $item['description'],
                    'hsn_sac_code' => $item['hsn_sac_code'] ?? '998314',
                    'quantity' => $qty,
                    'unit_price' => $rate,
                    'discount_percent' => $disc,
                    'gst_rate' => $gstRate,
                    'item_taxable' => $itemTaxable,
                ];
            }

            $discountAmount = (float)($data['discount_amount'] ?? 0);

            foreach ($preparedItems as &$pItem) {
                $itemDiscount = ($preliminaryTaxableTotal > 0 && $discountAmount > 0)
                    ? ($pItem['item_taxable'] / $preliminaryTaxableTotal) * $discountAmount
                    : 0.0;
                $taxable = max(0, $pItem['item_taxable'] - $itemDiscount);
                $pItem['taxable_value'] = $taxable;
                $taxableTotal += $taxable;

                $tax = 0.0;
                if ($isGst) {
                    $gstRate = $pItem['gst_rate'];
                    if ($isInterState) {
                        $itemIgst = ($taxable * ($gstRate / 100));
                        $igstTotal += $itemIgst;
                        $tax = $itemIgst;
                    } else {
                        $half = $gstRate / 2;
                        $itemCgst = ($taxable * ($half / 100));
                        $itemSgst = ($taxable * ($half / 100));
                        $cgstTotal += $itemCgst;
                        $sgstTotal += $itemSgst;
                        $tax = $itemCgst + $itemSgst;
                    }
                }
                $pItem['tax'] = $tax;
                $pItem['total'] = $taxable + $tax;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $pItem['description'],
                    'hsn_sac_code' => $pItem['hsn_sac_code'],
                    'quantity' => $pItem['quantity'],
                    'unit_price' => $pItem['unit_price'],
                    'discount_percent' => $pItem['discount_percent'],
                    'taxable_value' => $pItem['taxable_value'],
                    'gst_rate' => $pItem['gst_rate'],
                    'total' => $pItem['total'],
                ]);
            }
            unset($pItem);

            $totalAmount = $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal;
            $pendingBalance = max(0, $totalAmount - (float)$invoice->paid_amount);

            $status = $invoice->status;
            if ($pendingBalance <= 0) {
                $status = 'PAID';
            } elseif ($invoice->paid_amount > 0 && $pendingBalance > 0) {
                $status = 'PARTIALLY_PAID';
            } else {
                $status = 'UNPAID';
            }

            $updateFields = [
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,
                'total_amount' => $totalAmount,
                'pending_balance' => $pendingBalance,
                'status' => $status,
            ];

            if (!empty($data['invoice_date'])) {
                $updateFields['invoice_date'] = $data['invoice_date'];
            }
            if (!empty($data['due_date'])) {
                $updateFields['due_date'] = $data['due_date'];
            }
            if (isset($data['notes'])) {
                $updateFields['notes'] = $data['notes'];
            }

            $invoice->update($updateFields);

            return $invoice->fresh(['items', 'client', 'business']);
        });
    }

    public function convertQuotationToInvoice(Quotation $quotation): Invoice
    {
        // 1. Ensure Client exists from Lead if needed
        $clientId = $quotation->client_id;
        if (!$clientId && $quotation->lead_id) {
            $lead = Lead::find($quotation->lead_id);
            if ($lead) {
                $client = Client::create([
                    'business_id' => $quotation->business_id,
                    'lead_id' => $lead->id,
                    'client_code' => 'CLI-' . strtoupper(substr(md5(uniqid()), 0, 6)),
                    'name' => $lead->name,
                    'company_name' => $lead->company_name,
                    'phone' => $lead->phone,
                    'email' => $lead->email,
                    'city' => $lead->city,
                    'state' => $lead->state ?? 'Tamil Nadu',
                    'state_code' => '33',
                ]);
                $clientId = $client->id;
                $lead->update(['stage' => 'CONVERTED_WON', 'converted_client_id' => $client->id]);
            }
        }

        $items = [];
        foreach ($quotation->items as $item) {
            $items[] = [
                'description' => $item->description,
                'hsn_sac_code' => $item->hsn_sac_code,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'discount_percent' => $item->discount_percent,
                'gst_rate' => $item->gst_rate,
            ];
        }

        $dto = new InvoiceDTO(
            businessId: $quotation->business_id,
            clientId: $clientId,
            quotationId: $quotation->id,
            invoiceDate: now()->toDateString(),
            dueDate: now()->addDays(15)->toDateString(),
            items: $items,
            discountAmount: $quotation->discount_amount,
            notes: "Generated from Quotation #{$quotation->quotation_number}",
            createdBy: $quotation->created_by,
        );

        $invoice = $this->createInvoice($dto);
        $quotation->update(['status' => 'CONVERTED_TO_INVOICE']);

        return $invoice;
    }
}
