<?php

namespace App\Services\Lead;

use App\Models\CallLog;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadTimeline;
use Illuminate\Support\Carbon;

class TelecallingService
{
    public function logCall(
        Lead $lead,
        int $userId,
        string $outcome,
        int $durationSeconds,
        ?string $callNotes = null,
        ?string $recordingPath = null,
        ?string $nextFollowUp = null
    ): CallLog {
        $callLog = CallLog::create([
            'business_id' => $lead->business_id,
            'lead_id' => $lead->id,
            'user_id' => $userId,
            'start_time' => now()->subSeconds($durationSeconds),
            'end_time' => now(),
            'duration_seconds' => $durationSeconds,
            'outcome' => $outcome,
            'call_notes' => $callNotes,
            'recording_file_path' => $recordingPath,
        ]);

        // Map call outcome to lead stage
        $newStage = match ($outcome) {
            'CONVERTED' => 'CONVERTED_WON',
            'QUOTATION_REQUESTED' => 'REQUIREMENT_COLLECTED',
            'INTERESTED', 'FOLLOW_UP_SCHEDULED' => 'CONTACTED',
            'NOT_INTERESTED', 'WRONG_NUMBER' => 'LOST',
            default => $lead->stage,
        };

        $lead->update([
            'stage' => $newStage,
            'temperature' => in_array($outcome, ['INTERESTED', 'QUOTATION_REQUESTED', 'CONVERTED']) ? 'HOT' : $lead->temperature,
        ]);

        // Schedule follow-up if provided
        if (!empty($nextFollowUp)) {
            FollowUp::create([
                'business_id' => $lead->business_id,
                'lead_id' => $lead->id,
                'user_id' => $userId,
                'scheduled_at' => Carbon::parse($nextFollowUp),
                'note' => $callNotes ?? 'Scheduled after call outcome: ' . $outcome,
                'status' => 'PENDING',
            ]);
        }

        LeadTimeline::create([
            'lead_id' => $lead->id,
            'user_id' => $userId,
            'event_type' => 'CALL_LOGGED',
            'description' => "Telecall logged: Outcome: {$outcome}, Duration: {$durationSeconds}s",
            'metadata' => ['call_log_id' => $callLog->id],
        ]);

        return $callLog;
    }
}
