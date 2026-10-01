<?php

namespace App\Console\Commands;

use App\Services\Lead\MetaLeadService;
use Illuminate\Console\Command;

class SimulateMetaLeadWebhook extends Command
{
    protected $signature = 'meta:test-lead
                            {--name= : Lead full name}
                            {--phone= : Lead phone number}
                            {--email= : Lead email address}
                            {--city= : Lead city}
                            {--company= : Lead company name}
                            {--campaign= : Campaign name}
                            {--service= : Service interest}';

    protected $description = 'Simulate an incoming Meta Lead Ad instant form submission for testing auto-import';

    public function handle(MetaLeadService $service): int
    {
        $this->info('Simulating incoming Meta Lead Ads instant form submission...');

        $overrides = array_filter([
            'name'             => $this->option('name'),
            'phone'            => $this->option('phone'),
            'email'            => $this->option('email'),
            'city'             => $this->option('city'),
            'company_name'     => $this->option('company'),
            'campaign_name'    => $this->option('campaign'),
            'service_required' => $this->option('service'),
        ]);

        $lead = $service->simulateTestLead($overrides);

        $this->newLine();
        $this->info('====================================================');
        $this->info('  🎉 META LEAD AUTO-IMPORTED SUCCESSFULLY INTO DOXAOS');
        $this->info('====================================================');
        $this->table(
            ['Field', 'Value'],
            [
                ['Lead ID', "#{$lead->id}"],
                ['Name', $lead->name],
                ['Phone', $lead->phone],
                ['Email', $lead->email ?? 'N/A'],
                ['City', $lead->city ?? 'N/A'],
                ['Company', $lead->company_name ?? 'N/A'],
                ['Source', $lead->source],
                ['Stage', $lead->stage],
                ['Temperature', $lead->temperature],
                ['Meta Leadgen ID', $lead->meta_leadgen_id],
                ['Campaign', $lead->campaign?->name ?? 'N/A'],
                ['Assigned To', $lead->assignedUser ? "{$lead->assignedUser->name} (#{$lead->assignedUser->id})" : 'Unassigned'],
                ['Duplicate Flag', $lead->is_duplicate ? '⚠️ YES' : 'NO'],
                ['Created At', $lead->created_at->toDateTimeString()],
            ]
        );

        $this->comment("You can now view this lead in the Admin panel under: /admin/leads");
        return self::SUCCESS;
    }
}
