<?php

namespace App\Services\Billing;

use App\Models\Invoice;
use App\Models\InvoiceSendLog;
use Illuminate\Support\Facades\Log;

class InvoiceDispatchService
{
    public function dispatchWhatsApp(Invoice $invoice, string $phone, int $sentBy): bool
    {
        Log::info("Dispatching invoice #{$invoice->invoice_number} via WhatsApp to {$phone}");

        InvoiceSendLog::create([
            'invoice_id' => $invoice->id,
            'channel' => 'WHATSAPP',
            'recipient' => $phone,
            'sent_by' => $sentBy,
            'status' => 'SUCCESS',
            'response_payload' => 'Dispatched via WhatsApp Cloud API simulator',
            'created_at' => now(),
        ]);

        return true;
    }

    public function dispatchEmail(Invoice $invoice, string $email, int $sentBy): bool
    {
        Log::info("Dispatching invoice #{$invoice->invoice_number} via Email to {$email}");

        InvoiceSendLog::create([
            'invoice_id' => $invoice->id,
            'channel' => 'EMAIL',
            'recipient' => $email,
            'sent_by' => $sentBy,
            'status' => 'SUCCESS',
            'response_payload' => 'Dispatched via Email SMTP simulator',
            'created_at' => now(),
        ]);

        return true;
    }
}
