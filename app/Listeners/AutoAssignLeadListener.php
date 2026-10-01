<?php

namespace App\Listeners;

use App\Events\LeadIngestedEvent;
use App\Services\Lead\LeadAssignmentService;
use Illuminate\Contracts\Queue\ShouldQueue;

class AutoAssignLeadListener implements ShouldQueue
{
    public function __construct(protected LeadAssignmentService $assignmentService) {}

    public function handle(LeadIngestedEvent $event): void
    {
        if (empty($event->lead->assigned_to)) {
            $this->assignmentService->autoAssignRoundRobin($event->lead);
        }
    }
}
