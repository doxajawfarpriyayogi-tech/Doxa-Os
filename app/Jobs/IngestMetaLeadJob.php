<?php

namespace App\Jobs;

use App\DTOs\Lead\CreateLeadDTO;
use App\Services\Lead\LeadIngestionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class IngestMetaLeadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected array $payload, protected int $businessId) {}

    public function handle(LeadIngestionService $ingestionService): void
    {
        $name = $this->payload['full_name'] ?? $this->payload['name'] ?? 'Meta Lead';
        $phone = $this->payload['phone_number'] ?? $this->payload['phone'] ?? '';
        $email = $this->payload['email'] ?? null;
        $city = $this->payload['city'] ?? null;

        if (!empty($phone)) {
            $dto = new CreateLeadDTO(
                businessId: $this->businessId,
                source: 'META_ADS',
                name: $name,
                phone: $phone,
                email: $email,
                city: $city,
                requirementNotes: 'Ingested via Meta Instant Forms webhook.'
            );

            $ingestionService->ingestLead($dto);
        }
    }
}
