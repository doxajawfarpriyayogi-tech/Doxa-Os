<?php

namespace App\Listeners;

use App\Events\PaymentReceivedEvent;
use App\Models\PartnerCommission;
use App\Models\Partner;
use App\Models\Lead;

class CalculatePartnerCommissionListener
{
    public function handle(PaymentReceivedEvent $event): void
    {
        $payment = $event->payment;
        $invoice = $payment->invoice;

        if (!$invoice || !$invoice->client) {
            return;
        }

        $client = $invoice->client;
        if (!$client->lead_id) {
            return;
        }

        $lead = Lead::find($client->lead_id);
        if (!$lead || !$lead->partner_id) {
            return;
        }

        $partner = Partner::find($lead->partner_id);
        if (!$partner) {
            return;
        }

        $commissionAmount = 0.0;
        if ($partner->commission_type === 'PERCENTAGE') {
            $commissionAmount = ($payment->amount * $partner->commission_rate) / 100;
        } else {
            // Fixed amount only on first payment
            $alreadyCredited = PartnerCommission::where('partner_id', $partner->id)
                ->where('invoice_id', $invoice->id)
                ->exists();
            if (!$alreadyCredited) {
                $commissionAmount = $partner->commission_rate;
            }
        }

        if ($commissionAmount > 0) {
            PartnerCommission::create([
                'partner_id' => $partner->id,
                'invoice_id' => $invoice->id,
                'payment_id' => $payment->id,
                'amount' => $commissionAmount,
                'status' => 'APPROVED',
            ]);

            $partner->increment('total_earned', $commissionAmount);
            $partner->increment('pending_balance', $commissionAmount);
        }
    }
}
