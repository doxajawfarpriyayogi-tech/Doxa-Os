<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowUpApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status', 'PENDING');
        $now = Carbon::now();

        $query = FollowUp::with(['lead.assignedUser', 'user'])->latest('scheduled_at');

        if ($status === 'OVERDUE') {
            $query->where('status', 'PENDING')->where('scheduled_at', '<', $now);
        } elseif ($status === 'TODAY') {
            $query->where('status', 'PENDING')->whereDate('scheduled_at', Carbon::today());
        } elseif ($status === 'COMPLETED') {
            $query->where('status', 'COMPLETED');
        } elseif ($status === 'PENDING') {
            $query->where('status', 'PENDING')->where('scheduled_at', '>=', $now);
        }

        $followUps = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $followUps,
            'counts' => [
                'pending'   => FollowUp::where('status', 'PENDING')->count(),
                'today'     => FollowUp::where('status', 'PENDING')->whereDate('scheduled_at', Carbon::today())->count(),
                'overdue'   => FollowUp::where('status', 'PENDING')->where('scheduled_at', '<', $now)->count(),
                'completed' => FollowUp::where('status', 'COMPLETED')->count(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Support field aliases for scheduled_at
        $scheduledAt = $request->input('scheduled_at') 
            ?? $request->input('followup_date') 
            ?? $request->input('scheduled_date') 
            ?? $request->input('date');

        // Support field aliases for note / remarks / notes
        $note = $request->input('note') 
            ?? $request->input('notes') 
            ?? $request->input('remarks') 
            ?? $request->input('comment') 
            ?? 'Follow-up scheduled';

        $mergeData = [];
        if ($scheduledAt && !$request->has('scheduled_at')) {
            $mergeData['scheduled_at'] = $scheduledAt;
        }
        if (!$request->has('note')) {
            $mergeData['note'] = $note;
        }
        if (!$request->has('remarks')) {
            $mergeData['remarks'] = $note;
        }
        if (!empty($mergeData)) {
            $request->merge($mergeData);
        }

        $validated = $request->validate([
            'lead_id'                => 'required|exists:leads,id',
            'scheduled_at'           => 'required|date',
            'note'                   => 'nullable|string',
            'remarks'                => 'nullable|string',
            'channel'                => 'nullable|string|max:50',
            'remind_before_minutes'  => 'nullable|integer|min:0|max:1440',
        ]);

        $lead = Lead::findOrFail($validated['lead_id']);

        $followUp = FollowUp::create([
            'business_id'           => $user->business_id ?? $lead->business_id ?? 1,
            'lead_id'               => $lead->id,
            'user_id'               => $user->id,
            'scheduled_at'          => $validated['scheduled_at'],
            'channel'               => strtoupper($validated['channel'] ?? 'CALL'),
            'remind_before_minutes' => $validated['remind_before_minutes'] ?? 15,
            'note'                  => $validated['note'] ?? $note,
            'remarks'               => $validated['remarks'] ?? $note,
            'status'                => 'PENDING',
        ]);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Follow-up scheduled successfully.',
            'follow_up' => $followUp->load('lead'),
        ], 201);
    }

    public function update(Request $request, FollowUp $followup): JsonResponse
    {
        $validated = $request->validate([
            'status'                => 'nullable|in:PENDING,COMPLETED,CANCELLED,MISSED_ESCALATED',
            'remarks'               => 'nullable|string',
            'note'                  => 'nullable|string',
            'notes'                 => 'nullable|string',
            'scheduled_at'          => 'nullable|date',
            'followup_date'         => 'nullable|date',
            'remind_before_minutes' => 'nullable|integer|min:0|max:1440',
            'channel'               => 'nullable|string|max:50',
        ]);

        if (!empty($validated['status'])) {
            $followup->status = $validated['status'];
            if ($validated['status'] === 'COMPLETED' && empty($followup->completed_at)) {
                $followup->completed_at = now();
            }
        }

        $note = $request->input('note') ?? $request->input('notes') ?? $request->input('remarks');
        if ($note !== null) {
            $followup->note = $note;
            $followup->remarks = $note;
        }

        $scheduledAt = $request->input('scheduled_at') ?? $request->input('followup_date');
        if ($scheduledAt !== null) {
            $followup->scheduled_at = $scheduledAt;
        }

        if ($request->has('remind_before_minutes')) {
            $followup->remind_before_minutes = (int)$request->input('remind_before_minutes');
        }

        if ($request->has('channel')) {
            $followup->channel = strtoupper($request->input('channel'));
        }

        $followup->save();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Follow-up status updated.',
            'follow_up' => $followup->load('lead'),
        ]);
    }
}
