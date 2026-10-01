<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Services\Lead\LeadAssignmentService;
use Illuminate\Console\Command;

class AutoAssignLeadsCommand extends Command
{
    protected $signature = 'nexus:auto-assign-leads';
    protected $description = 'Scan unassigned leads and distribute via round-robin.';

    public function handle(LeadAssignmentService $assignmentService): int
    {
        $unassigned = Lead::whereNull('assigned_to')->get();
        $this->info("Found {$unassigned->count()} unassigned lead(s).");

        foreach ($unassigned as $lead) {
            $assignmentService->autoAssignRoundRobin($lead);
        }

        $this->info("Completed auto-assignment.");
        return Command::SUCCESS;
    }
}
