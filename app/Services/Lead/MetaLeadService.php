<?php

namespace App\Services\Lead;

use App\DTOs\Lead\CreateLeadDTO;
use App\Models\Campaign;
use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaLeadService
{
    protected string $graphUrl;
    protected ?string $pageAccessToken;
    protected int $defaultBusinessId;

    public function __construct(
        protected LeadIngestionService $leadIngestionService
    ) {
        $version = config('services.meta.graph_version', 'v19.0');
        $this->graphUrl           = "https://graph.facebook.com/{$version}";
        $this->pageAccessToken    = config('services.meta.page_access_token');
        $this->defaultBusinessId  = (int) config('services.meta.default_business_id', 1);
    }

    /**
     * Fetch full lead field data from Graph API using leadgen_id,
     * map into CreateLeadDTO, and ingest into DoxaOS Lead Pipeline.
     */
    public function fetchAndStoreLead(
        string $leadgenId,
        ?string $pageId = null,
        ?string $formId = null,
        ?string $adId = null,
        ?int $createdTime = null,
        ?array $overrideData = null
    ): ?Lead {
        // 1. Check if this Meta lead was already imported (Idempotency)
        $existing = Lead::where('meta_leadgen_id', $leadgenId)->first();
        if ($existing) {
            Log::info("Meta lead already imported: #{$existing->id} (Leadgen ID: {$leadgenId})");
            return $existing;
        }

        // 2. Obtain lead data (either from Graph API or overrideData in test mode)
        $data = $overrideData;

        if ($data === null) {
            if (empty($this->pageAccessToken)) {
                Log::warning("Meta page access token is not configured in services.meta. Cannot fetch lead {$leadgenId} from Graph API.");
                return null;
            }

            $response = Http::timeout(15)->get("{$this->graphUrl}/{$leadgenId}", [
                'access_token' => $this->pageAccessToken,
            ]);

            if (! $response->successful()) {
                Log::error('Meta Graph API lead fetch failed', [
                    'leadgen_id' => $leadgenId,
                    'status'     => $response->status(),
                    'response'   => $response->body(),
                ]);
                return null;
            }

            $data = $response->json();
        }

        // 3. Parse field_data array
        // Meta field_data format: [ {"name": "full_name", "values": ["John"]}, ... ]
        $fieldData = $data['field_data'] ?? [];
        $mapped = [];
        $customQuestions = [];

        foreach ($fieldData as $field) {
            $fieldName  = $field['name'] ?? '';
            $fieldValue = $field['values'][0] ?? null;

            if (empty($fieldName) || $fieldValue === null) {
                continue;
            }

            $lower = strtolower($fieldName);
            if (in_array($lower, ['full_name', 'name'])) {
                $mapped['name'] = $fieldValue;
            } elseif (in_array($lower, ['first_name'])) {
                $mapped['first_name'] = $fieldValue;
            } elseif (in_array($lower, ['last_name'])) {
                $mapped['last_name'] = $fieldValue;
            } elseif (in_array($lower, ['phone_number', 'phone', 'phone_num'])) {
                $mapped['phone'] = $fieldValue;
            } elseif (in_array($lower, ['email', 'email_address'])) {
                $mapped['email'] = $fieldValue;
            } elseif (in_array($lower, ['city'])) {
                $mapped['city'] = $fieldValue;
            } elseif (in_array($lower, ['state'])) {
                $mapped['state'] = $fieldValue;
            } elseif (in_array($lower, ['company_name', 'company'])) {
                $mapped['company_name'] = $fieldValue;
            } else {
                $formattedQuestion = ucwords(str_replace(['_', '-'], ' ', $fieldName));
                $customQuestions[] = "{$formattedQuestion}: {$fieldValue}";
            }
        }

        $name = $mapped['name'] ?? null;
        if (!$name && (!empty($mapped['first_name']) || !empty($mapped['last_name']))) {
            $name = trim(($mapped['first_name'] ?? '') . ' ' . ($mapped['last_name'] ?? ''));
        }
        if (!$name) {
            $name = 'Meta Lead ' . substr($leadgenId, -6);
        }

        $phone = $mapped['phone'] ?? '';
        if (empty($phone)) {
            $phone = '99999' . substr($leadgenId, -5);
        }

        $notes = "Auto-imported from Meta Lead Ads (Instant Form).\n";
        if (!empty($formId)) {
            $notes .= "Form ID: {$formId}\n";
        }
        if (!empty($adId)) {
            $notes .= "Ad ID: {$adId}\n";
        }
        if (!empty($customQuestions)) {
            $notes .= "\n--- Custom Form Responses ---\n" . implode("\n", $customQuestions);
        }

        // 4. Resolve Campaign
        $campaignId = $adId ? $this->resolveCampaignFromAd($adId) : null;

        // 5. Convert lead created time
        $leadTimestamp = $createdTime ? Carbon::createFromTimestamp($createdTime) : now();

        // 6. Construct DTO & Ingest through DoxaOS Lead Pipeline
        $dto = new CreateLeadDTO(
            businessId: $this->defaultBusinessId,
            source: 'META_ADS',
            name: $name,
            phone: $phone,
            email: $mapped['email'] ?? null,
            companyName: $mapped['company_name'] ?? null,
            city: $mapped['city'] ?? null,
            state: $mapped['state'] ?? 'Tamil Nadu',
            requirementNotes: $notes,
            temperature: 'HOT',
            metaLeadgenId: $leadgenId,
            metaAdId: $adId,
            metaFormId: $formId,
            metaPageId: $pageId,
            campaignId: $campaignId,
            rawFieldData: $fieldData,
            leadCreatedTime: $leadTimestamp,
        );

        $lead = $this->leadIngestionService->ingestLead($dto);

        Log::info("Meta Lead successfully imported: Lead #{$lead->id} ({$lead->name}), Assigned To: {$lead->assigned_to}");

        return $lead;
    }

    /**
     * Resolve or create Campaign from Meta Ad ID.
     */
    public function resolveCampaignFromAd(string $adId): ?int
    {
        $cacheKey = "meta_ad_campaign_{$adId}";

        return Cache::remember($cacheKey, 86400, function () use ($adId) {
            if (empty($this->pageAccessToken)) {
                return null;
            }

            try {
                $response = Http::timeout(10)->get("{$this->graphUrl}/{$adId}", [
                    'fields'       => 'campaign{id,name}',
                    'access_token' => $this->pageAccessToken,
                ]);

                if (! $response->successful()) {
                    return null;
                }

                $campaignData = $response->json()['campaign'] ?? null;
                if (! $campaignData) {
                    return null;
                }

                $campaign = Campaign::firstOrCreate(
                    [
                        'business_id'      => $this->defaultBusinessId,
                        'meta_campaign_id' => $campaignData['id'],
                    ],
                    [
                        'name'     => $campaignData['name'] ?? "Meta Campaign {$campaignData['id']}",
                        'platform' => 'facebook',
                    ]
                );

                return $campaign->id;
            } catch (\Exception $e) {
                Log::warning("Failed to resolve Meta campaign from Ad ID {$adId}: " . $e->getMessage());
                return null;
            }
        });
    }

    /**
     * Pull campaign-level insights (reach, impressions, clicks) from Meta Graph API.
     */
    public function syncCampaignInsights(Campaign $campaign): void
    {
        if (! $campaign->meta_campaign_id || empty($this->pageAccessToken)) {
            return;
        }

        try {
            $response = Http::timeout(15)->get("{$this->graphUrl}/{$campaign->meta_campaign_id}/insights", [
                'fields'       => 'reach,impressions,clicks',
                'access_token' => $this->pageAccessToken,
            ]);

            if (! $response->successful()) {
                Log::error('Meta Campaign insights fetch failed', [
                    'campaign_id' => $campaign->id,
                    'meta_id'     => $campaign->meta_campaign_id,
                    'response'    => $response->body(),
                ]);
                return;
            }

            $insight = $response->json()['data'][0] ?? null;
            if ($insight) {
                $campaign->update([
                    'reach'       => (int) ($insight['reach'] ?? $campaign->reach),
                    'impressions' => (int) ($insight['impressions'] ?? $campaign->impressions),
                    'clicks'      => (int) ($insight['clicks'] ?? $campaign->clicks),
                ]);
                Log::info("Campaign #{$campaign->id} insights updated from Meta.");
            }
        } catch (\Exception $e) {
            Log::error("Error syncing Meta campaign insights: " . $e->getMessage());
        }
    }

    /**
     * Simulate a Meta lead import for testing and demonstration.
     */
    public function simulateTestLead(array $overrides = []): Lead
    {
        $randomId = (string) rand(100000000000, 999999999999);
        $leadgenId = $overrides['leadgen_id'] ?? "test_meta_{$randomId}";
        $pageId = $overrides['page_id'] ?? '109823485723';
        $formId = $overrides['form_id'] ?? '982734112344';
        $adId   = $overrides['ad_id'] ?? '238510928374';

        $campaignName = $overrides['campaign_name'] ?? 'Summer Lead Generation Ad';
        $campaign = Campaign::firstOrCreate(
            ['meta_campaign_id' => 'camp_' . substr($randomId, 0, 6)],
            ['name' => $campaignName, 'platform' => 'facebook', 'business_id' => $this->defaultBusinessId]
        );

        $mockFieldData = [
            ['name' => 'full_name', 'values' => [$overrides['name'] ?? 'Karthik Raja']],
            ['name' => 'phone_number', 'values' => [$overrides['phone'] ?? '+9198401' . rand(10000, 99999)]],
            ['name' => 'email', 'values' => [$overrides['email'] ?? 'karthik.' . rand(10, 99) . '@example.com']],
            ['name' => 'city', 'values' => [$overrides['city'] ?? 'Chennai']],
            ['name' => 'company_name', 'values' => [$overrides['company_name'] ?? 'Raja Tech Solutions']],
            ['name' => 'service_required', 'values' => [$overrides['service_required'] ?? 'Custom Web & Mobile App Development']],
            ['name' => 'estimated_budget', 'values' => [$overrides['budget'] ?? '₹1,50,000 - ₹3,00,000']],
        ];

        return $this->fetchAndStoreLead(
            leadgenId: $leadgenId,
            pageId: $pageId,
            formId: $formId,
            adId: $adId,
            createdTime: time(),
            overrideData: ['field_data' => $mockFieldData]
        );
    }
}
