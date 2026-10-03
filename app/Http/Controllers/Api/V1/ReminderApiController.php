<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReminderApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Reminder::with('lead')
            ->where('user_id', $user->id)
            ->latest('remind_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reminders = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $reminders,
            'counts' => [
                'pending'   => Reminder::where('user_id', $user->id)->where('status', 'pending')->count(),
                'due_today' => Reminder::where('user_id', $user->id)->where('status', 'pending')->whereDate('remind_at', Carbon::today())->count(),
                'overdue'   => Reminder::where('user_id', $user->id)->where('status', 'pending')->where('remind_at', '<', now())->count(),
                'completed' => Reminder::where('user_id', $user->id)->where('status', 'completed')->count(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'title'     => 'required|string|max:191',
            'note'      => 'nullable|string',
            'remind_at' => 'required|date',
            'priority'  => 'required|in:low,medium,high,urgent',
            'type'      => 'required|string',
            'lead_id'   => 'nullable|exists:leads,id',
        ]);

        $validated['user_id'] = $user->id;
        $validated['business_id'] = $user->business_id ?? 1;
        $validated['status'] = 'pending';

        $reminder = Reminder::create($validated);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Reminder set successfully.',
            'reminder' => $reminder,
        ], 201);
    }

    public function update(Request $request, Reminder $reminder): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $reminder->status = $validated['status'];
        $reminder->save();

        return response()->json([
            'status'   => 'success',
            'message'  => "Reminder status updated to {$reminder->status}.",
            'reminder' => $reminder,
        ]);
    }

    public function destroy(Reminder $reminder): JsonResponse
    {
        $reminder->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Reminder deleted successfully.',
        ]);
    }
}
