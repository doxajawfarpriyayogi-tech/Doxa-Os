<?php

namespace App\Jobs;

use App\Models\Quotation;
use App\Services\Billing\DynamicPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GeneratePdfQuotationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Quotation $quotation) {}

    public function handle(DynamicPdfService $pdfService): void
    {
        $pdfService->generateQuotationHtml($this->quotation);
    }
}
