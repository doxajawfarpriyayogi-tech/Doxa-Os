<?php

namespace App\Events;

use App\Models\Lead;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeadIngestedEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(public Lead $lead) {}
}
