<?php

namespace App\Contracts;

use App\Models\Quotation;
use App\Models\Invoice;
use App\Models\Payment;
use App\DTOs\Billing\QuotationDTO;
use App\DTOs\Billing\InvoiceDTO;

interface BillingServiceInterface
{
    public function createQuotation(QuotationDTO $dto): Quotation;
    public function convertQuotationToInvoice(Quotation $quotation): Invoice;
    public function createInvoice(InvoiceDTO $dto): Invoice;
    public function recordPayment(int $invoiceId, float $amount, string $mode, ?string $reference = null, ?string $notes = null): Payment;
}
