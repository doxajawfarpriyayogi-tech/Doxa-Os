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
        $validated = $request->validate([
            'lead_id'      => 'required|exists:leads,id',
            'scheduled_at' => 'required|date',
            'remarks'      => 'nullable|string',
            'channel'      => 'nullable|string',
        ]);

        $followUp = FollowUp::create([
            'lead_id'      => $validated['lead_id'],
            'user_id'      => $user->id,
            'scheduled_at' => $validated['scheduled_at'],
            'remarks'      => $validated['remarks'] ?? null,
            'channel'      => $validated['channel'] ?? 'CALL',
            'status'       => 'PENDING',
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
            'status'  => 'required|in:PENDING,COMPLETED,CANCELLED',
            'remarks' => 'nullable|string',
        ]);

        $followup->status = $validated['status'];
        if (!empty($validated['remarks'])) {
            $followup->remarks = $validated['remarks'];
        }
        $followup->save();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Follow-up status updated.',
            'follow_up' => $followup,
        ]);
    }
}
