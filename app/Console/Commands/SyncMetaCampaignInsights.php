<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Services\Lead\MetaLeadService;
use Illuminate\Console\Command;

class SyncMetaCampaignInsights extends Command
{
    protected $signature = 'meta:sync-insights';
    protected $description = 'Pull latest reach, impressions, and clicks for all Meta (Facebook/Instagram) campaigns';

    public function handle(MetaLeadService $service): int
    {
        $campaigns = Campaign::whereNotNull('meta_campaign_id')->get();

        if ($campaigns->isEmpty()) {
            $this->info('No Meta campaigns found with meta_campaign_id.');
            return self::SUCCESS;
        }

        $this->info("Found {$campaigns->count()} Meta campaign(s) to sync...");

        foreach ($campaigns as $campaign) {
            $service->syncCampaignInsights($campaign);
            $this->line("  ✓ Synced insights for: {$campaign->name} (Meta ID: {$campaign->meta_campaign_id})");
        }

        $this->info('Meta campaign insights synchronization completed.');
        return self::SUCCESS;
    }
}
