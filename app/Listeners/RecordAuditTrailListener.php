<?php

namespace App\Listeners;

use App\Models\AuditTrail;
use Illuminate\Support\Facades\Request;

class RecordAuditTrailListener
{
    public function handle(mixed $event): void
    {
        // General handler for any system-level event that triggers audit trail recording
    }
}
