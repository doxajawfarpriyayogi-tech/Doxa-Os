<?php

namespace App\Console\Commands;

use App\Models\FollowUp;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendFollowUpRemindersCommand extends Command
{
    protected $signature = 'nexus:escalate-followups';
    protected $description = 'Scan pending follow-ups and escalate missed or upcoming tasks.';

    public function handle(): int
    {
        $this->info('Scanning scheduled follow-up queue...');
        $now = Carbon::now();
        $in15Min = Carbon::now()->addMinutes(15);

        // Upcoming in next 15 mins
        $upcoming = FollowUp::where('status', 'PENDING')
            ->whereBetween('scheduled_at', [$now, $in15Min])
            ->get();

        foreach ($upcoming as $f) {
            Notification::create([
                'user_id' => $f->user_id,
                'type' => 'FOLLOW_UP_REMINDER',
                'title' => "⏰ Follow-up in 15 mins with {$f->lead->name}",
                'message' => $f->note,
                'action_url' => route('admin.leads.show', $f->lead_id),
            ]);
        }

        // Missed follow-ups
        $missed = FollowUp::where('status', 'PENDING')
            ->where('scheduled_at', '<', $now->subMinutes(30))
            ->get();

        foreach ($missed as $m) {
            $m->update(['status' => 'MISSED_ESCALATED']);
            // Escalate to Admin
            Notification::create([
                'user_id' => 1, // Super Admin
                'type' => 'MISSED_FOLLOWUP_ESCALATION',
                'title' => "⚠️ Missed Follow-up: Staff {$m->user->name} on Lead {$m->lead->name}",
                'message' => "Follow-up was scheduled for {$m->scheduled_at->format('Y-m-d H:i')}",
                'action_url' => route('admin.leads.show', $m->lead_id),
            ]);
        }

        $this->info("Handled " . ($upcoming->count() + $missed->count()) . " follow-up alerts.");
        return Command::SUCCESS;
    }
}
