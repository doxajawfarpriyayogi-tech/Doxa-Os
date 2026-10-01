<?php

namespace App\Listeners;

use App\Events\RenewalExpiringEvent;
use App\Services\Renewal\RenewalAlertService;

class SendRenewalAlertMailListener
{
    public function __construct(protected RenewalAlertService $renewalAlertService) {}

    public function handle(RenewalExpiringEvent $event): void
    {
        $this->renewalAlertService->dispatchStageAlert($event->asset, $event->stage);
    }
}
