<?php

namespace App\Contracts;

use App\Models\Quotation;
use App\Models\Invoice;
use App\Models\Payment;

interface QuotationPdfInterface
{
    public function generateQuotationHtml(Quotation $quotation): string;
    public function generateInvoiceHtml(Invoice $invoice): string;
    public function generateReceiptHtml(Payment $payment): string;
}
