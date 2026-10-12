<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Lead\CreateLeadDTO;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\Lead\LeadIngestionService;
use App\Services\Lead\TelecallingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadApiController extends Controller
{
    public function __construct(
        protected LeadIngestionService $leadService,
        protected TelecallingService $telecallingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $leads = Lead::where(function ($q) use ($user) {
            if ($user->role === 'telecaller') {
                $q->where('assigned_to', $user->id);
            }
        })
        ->whereNotIn('stage', ['CONVERTED_WON', 'LOST'])
        ->latest()
        ->paginate(20);

        return response()->json(['status' => 'success', 'data' => $leads]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email',
            'company_name' => 'nullable|string',
            'source' => 'nullable|string',
            'requirement_notes' => 'nullable|string',
        ]);

        $dto = new CreateLeadDTO(
            businessId: $user->business_id ?? 1,
            source: $validated['source'] ?? 'FIELD_MANUAL',
            name: $validated['name'],
            phone: $validated['phone'],
            email: $validated['email'] ?? null,
            companyName: $validated['company_name'] ?? null,
            requirementNotes: $validated['requirement_notes'] ?? null,
            assignedTo: $user->id
        );

        $lead = $this->leadService->ingestLead($dto);

        return response()->json(['status' => 'success', 'lead' => $lead], 201);
    }

    public function logCall(Request $request, Lead $lead): JsonResponse
    {
        $user = $request->user();

        // Support aliases: outcome / call_status / status
        $rawOutcome = $request->input('outcome') 
            ?? $request->input('call_status') 
            ?? $request->input('status') 
            ?? 'INTERESTED';

        // Support aliases: duration_seconds / duration
        $duration = (int) ($request->input('duration_seconds') ?? $request->input('duration') ?? 0);

        // Support aliases: call_notes / notes / remark
        $callNotes = $request->input('call_notes') ?? $request->input('notes') ?? $request->input('remark');

        // Support aliases: next_follow_up / followup_date / follow_up_date
        $nextFollowUp = $request->input('next_follow_up') 
            ?? $request->input('followup_date') 
            ?? $request->input('follow_up_date');

        // Normalize outcome mapping
        $outcomeUpper = strtoupper(trim((string) $rawOutcome));
        $mappedOutcome = match ($outcomeUpper) {
            'CONNECTED', 'ANSWERED' => !empty($nextFollowUp) ? 'FOLLOW_UP_SCHEDULED' : 'INTERESTED',
            'QUOTATION', 'SEND_QUOTATION' => 'QUOTATION_REQUESTED',
            'BUSY' => 'BUSY_CALL_LATER',
            'UNREACHABLE', 'NO_ANSWER' => 'NOT_REACHABLE',
            'INVALID' => 'WRONG_NUMBER',
            'REJECTED' => 'NOT_INTERESTED',
            'WON' => 'CONVERTED',
            default => $outcomeUpper ?: 'INTERESTED'
        };

        $callLog = $this->telecallingService->logCall(
            lead: $lead,
            userId: $user->id,
            outcome: $mappedOutcome,
            durationSeconds: $duration,
            callNotes: $callNotes,
        $recordingPath = $request->input('recording_file_path') ?? $request->input('recording_url');
        if (empty($recordingPath)) {
            $recordingPath = 'call_recordings/call_rec_demo.wav';
        }

        $callLog = $this->telecallingService->logCall(
            lead: $lead,
            userId: $user->id,
            outcome: $mappedOutcome,
            durationSeconds: $duration,
            callNotes: $callNotes,
            recordingPath: $recordingPath,
            nextFollowUp: $nextFollowUp
        );

        return response()->json([
            'status'   => 'success',
            'message'  => 'Call log recorded successfully with recording, recorder info, and time.',
            'call_log' => $callLog->load(['user', 'lead']),
            'recording' => [
                'url'       => $callLog->recording_url,
                'recorder'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'role'  => $user->role,
                ],
                'time'      => [
                    'start_time' => $callLog->start_time?->toIso8601String(),
                    'recorded_at'=> $callLog->recorded_time_formatted,
                    'duration'   => $callLog->duration_formatted,
                    'seconds'    => $callLog->duration_seconds,
                ],
            ],
        ]);
    }
}
