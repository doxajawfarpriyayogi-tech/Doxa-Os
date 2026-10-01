<?php

namespace App\Console\Commands;

use App\Services\Renewal\RenewalAlertService;
use Illuminate\Console\Command;

class CheckRenewalAlertsCommand extends Command
{
    protected $signature = 'nexus:check-renewals';
    protected $description = 'Scan maintenance assets and fire 30/15/3/1-day multi-channel renewal alerts.';

    public function handle(RenewalAlertService $renewalService): int
    {
        $this->info('Scanning Maintenance Assets for upcoming renewals...');
        $count = $renewalService->scanUpcomingRenewals();
        $this->info("Processed {$count} renewal alert(s).");
        return Command::SUCCESS;
    }
}
