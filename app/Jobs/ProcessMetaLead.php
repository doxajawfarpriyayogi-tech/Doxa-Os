<?php

namespace App\Jobs;

use App\Services\Lead\MetaLeadService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessMetaLead implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 10; // seconds between retries

    public function __construct(
        public string $leadgenId,
        public ?string $pageId = null,
        public ?string $formId = null,
        public ?string $adId = null,
        public ?int $createdTime = null,
        public ?array $overrideData = null,
    ) {}

    public function handle(MetaLeadService $metaLeadService): void
    {
        Log::info("ProcessMetaLead job executing for Leadgen ID: {$this->leadgenId}");

        $lead = $metaLeadService->fetchAndStoreLead(
            leadgenId: $this->leadgenId,
            pageId: $this->pageId,
            formId: $this->formId,
            adId: $this->adId,
            createdTime: $this->createdTime,
            overrideData: $this->overrideData
        );

        if ($lead) {
            Log::info("ProcessMetaLead completed: Lead #{$lead->id} created and assigned to user #{$lead->assigned_to}");
        } else {
            Log::warning("ProcessMetaLead could not ingest lead for Leadgen ID: {$this->leadgenId}");
        }
    }
}
