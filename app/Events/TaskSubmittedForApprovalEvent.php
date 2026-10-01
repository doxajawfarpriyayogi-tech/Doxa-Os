<?php

namespace App\Events;

use App\Models\TaskWorkLog;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskSubmittedForApprovalEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(public TaskWorkLog $workLog) {}
}
