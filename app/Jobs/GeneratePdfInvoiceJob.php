<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Services\Billing\DynamicPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GeneratePdfInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Invoice $invoice) {}

    public function handle(DynamicPdfService $pdfService): void
    {
        $pdfService->generateInvoiceHtml($this->invoice);
    }
}
