<?php

namespace App\Events;

use App\Models\MaintenanceAsset;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RenewalExpiringEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(public MaintenanceAsset $asset, public string $stage) {}
}
