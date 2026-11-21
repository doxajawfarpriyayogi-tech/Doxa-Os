<?php

namespace App\Services\Billing;

use App\Events\PaymentReceivedEvent;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PartialPaymentService
{
    public function recordPayment(
        int $invoiceId,
        float $amount,
        string $paymentMode,
        ?string $transactionReference = null,
        ?string $notes = null,
        int $receivedBy = 1
    ): Payment {
        return DB::transaction(function () use ($invoiceId, $amount, $paymentMode, $transactionReference, $notes, $receivedBy) {
            $invoice = Invoice::findOrFail($invoiceId);

            if ($amount > (float)$invoice->pending_balance) {
                throw ValidationException::withMessages([
                    'amount' => "Payment amount ({$amount}) exceeds pending balance ({$invoice->pending_balance})."
                ]);
            }

            $receiptNumber = 'REC/' . date('Ymd') . '/' . strtoupper(substr(md5(uniqid()), 0, 4));

            $payment = Payment::create([
                'business_id' => $invoice->business_id,
                'invoice_id' => $invoice->id,
                'receipt_number' => $receiptNumber,
                'payment_date' => now()->toDateString(),
                'amount' => $amount,
                'payment_mode' => $paymentMode,
                'transaction_reference' => $transactionReference,
                'received_by' => $receivedBy,
                'notes' => $notes,
            ]);

            $newPaid = $invoice->paid_amount + $amount;
            $newBalance = max(0, $invoice->total_amount - $newPaid);
            $newStatus = $newBalance <= 0 ? 'PAID' : 'PARTIALLY_PAID';

            $invoice->update([
                'paid_amount' => $newPaid,
                'pending_balance' => $newBalance,
                'status' => $newStatus,
            ]);

            event(new PaymentReceivedEvent($payment));

            return $payment;
        });
    }
}
