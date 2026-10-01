<?php

namespace App\Services\Billing;

use App\Contracts\QuotationPdfInterface;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;

class DynamicPdfService implements QuotationPdfInterface
{
    public function generateQuotationHtml(Quotation $quotation): string
    {
        return view('admin.quotations.view', ['quotation' => $quotation->load(['business', 'client', 'items'])])->render();
    }

    public function generateInvoiceHtml(Invoice $invoice): string
    {
        return view('admin.invoices.view', ['invoice' => $invoice->load(['business', 'client', 'items', 'payments'])])->render();
    }

    public function generateReceiptHtml(Payment $payment): string
    {
        return view('admin.payments.receipt', ['payment' => $payment->load(['business', 'invoice.client', 'receiver'])])->render();
    }
}
