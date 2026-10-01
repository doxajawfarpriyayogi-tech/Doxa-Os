<?php

namespace App\Listeners;

use App\Events\QuotationAcceptedEvent;
use App\Services\Billing\InvoiceService;

class GenerateInvoiceFromQuotationListener
{
    public function __construct(protected InvoiceService $invoiceService) {}

    public function handle(QuotationAcceptedEvent $event): void
    {
        $this->invoiceService->convertQuotationToInvoice($event->quotation);
    }
}
