<?php

namespace App\Contracts;

use App\Models\MaintenanceAsset;

interface RenewalAlertServiceInterface
{
    public function dispatchStageAlert(MaintenanceAsset $asset, string $stage): bool;
    public function scanUpcomingRenewals(): int;
}
