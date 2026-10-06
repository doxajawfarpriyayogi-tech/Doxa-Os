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

        // 1. Normalize priority (handle case-insensitive like 'HIGH' -> 'high')
        $rawPriority = $request->input('priority', 'medium');
        $priority = strtolower(trim((string)$rawPriority));
        if (!in_array($priority, ['low', 'medium', 'high', 'urgent'])) {
            $priority = 'medium';
        }

        // 2. Normalize type (default to marketing_task if missing)
        $rawType = $request->input('type', 'marketing_task');
        $validTypes = [
            'daily_report',
            'pending_lead',
            'followup',
            'campaign_deadline',
            'scheduled_post',
            'marketing_task',
            'intern_training',
            'pending_approval',
            'other'
        ];
        $type = strtolower(trim((string)$rawType));
        if (!in_array($type, $validTypes)) {
            $type = 'other';
        }

        // 3. Normalize notes / note
        $notes = $request->input('notes') ?? $request->input('note');

        $request->merge([
            'priority' => $priority,
            'type'     => $type,
            'notes'    => $notes,
        ]);

        $validated = $request->validate([
            'title'     => 'required|string|max:191',
            'remind_at' => 'required|date',
            'priority'  => 'nullable|string',
            'type'      => 'nullable|string',
            'lead_id'   => 'nullable|exists:leads,id',
            'notes'     => 'nullable|string',
            'note'      => 'nullable|string',
        ]);

        $reminder = Reminder::create([
            'business_id' => $user->business_id ?? 1,
            'user_id'     => $user->id,
            'lead_id'     => $validated['lead_id'] ?? null,
            'title'       => $validated['title'],
            'type'        => $type,
            'priority'    => $priority,
            'remind_at'   => $validated['remind_at'],
            'notes'       => $notes,
            'status'      => 'pending',
        ]);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Reminder set successfully.',
            'reminder' => $reminder->load('lead'),
        ], 201);
    }

    public function update(Request $request, Reminder $reminder): JsonResponse
    {
        // Support is_completed boolean alias
        $status = $request->input('status');
        if ($request->has('is_completed') && empty($status)) {
            $status = filter_var($request->input('is_completed'), FILTER_VALIDATE_BOOLEAN) ? 'completed' : 'pending';
            $request->merge(['status' => $status]);
        } elseif (!empty($status)) {
            $status = strtolower($status);
            $request->merge(['status' => $status]);
        }

        $validated = $request->validate([
            'status'       => 'nullable|in:pending,completed,cancelled',
            'is_completed' => 'nullable|boolean',
            'title'        => 'nullable|string|max:191',
            'remind_at'    => 'nullable|date',
            'notes'        => 'nullable|string',
            'note'         => 'nullable|string',
            'priority'     => 'nullable|string',
        ]);

        if (!empty($status)) {
            $reminder->status = $status;
            if ($status === 'completed' && empty($reminder->completed_at)) {
                $reminder->completed_at = now();
            }
        }

        if ($request->filled('title')) {
            $reminder->title = $request->title;
        }

        if ($request->filled('remind_at')) {
            $reminder->remind_at = $request->remind_at;
        }

        $notes = $request->input('notes') ?? $request->input('note');
        if ($notes !== null) {
            $reminder->notes = $notes;
        }

        if ($request->filled('priority')) {
            $p = strtolower($request->priority);
            if (in_array($p, ['low', 'medium', 'high', 'urgent'])) {
                $reminder->priority = $p;
            }
        }

        $reminder->save();

        return response()->json([
            'status'   => 'success',
            'message'  => "Reminder status updated to {$reminder->status}.",
            'reminder' => $reminder->load('lead'),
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
