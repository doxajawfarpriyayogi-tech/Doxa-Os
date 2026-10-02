<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallLog;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Services\Lead\TelecallingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TelecallingController extends Controller
{
    public function __construct(protected TelecallingService $telecallingService) {}

    public function index()
    {
        $user = Auth::user();
        $assignedLeadsQuery = Lead::where(function ($q) use ($user) {
            if (in_array($user->role, ['telecalling_staff', 'sales_staff', 'telecaller'])) {
                $q->where('assigned_to', $user->id);
            }
        })
        ->whereNotIn('stage', ['CONVERTED_WON', 'LOST'])
        ->orderByRaw("FIELD(temperature, 'HOT', 'WARM', 'COLD')")
        ->latest();

        $activeQueueCount = (clone $assignedLeadsQuery)->count();
        $assignedLeads = $assignedLeadsQuery->paginate(10)->withQueryString();

        $recentCalls = CallLog::with(['lead', 'user'])
            ->latest('start_time')
            ->take(15)
            ->get();

        $followUps = FollowUp::with(['lead', 'user'])
            ->where('status', 'PENDING')
            ->orderBy('scheduled_at', 'asc')
            ->take(10)
            ->get();

        // 5 Telecalling KPIs
        $callsTodayCount = CallLog::whereDate('created_at', today())->count();
        $connectedCount = CallLog::whereDate('created_at', today())->whereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'CONVERTED'])->count();
        $conversationsCount = CallLog::whereDate('created_at', today())->where('duration_seconds', '>', 30)->count();
        $followUpsCount = $followUps->count();

        return view('admin.telecalling.index', compact(
            'assignedLeads',
            'recentCalls',
            'followUps',
            'activeQueueCount',
            'callsTodayCount',
            'connectedCount',
            'conversationsCount',
            'followUpsCount'
        ));
    }

    public function storeCall(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'outcome' => 'required|in:INTERESTED,QUOTATION_REQUESTED,FOLLOW_UP_SCHEDULED,BUSY_CALL_LATER,NOT_REACHABLE,WRONG_NUMBER,NOT_INTERESTED,CONVERTED',
            'duration_seconds' => 'required|integer|min:0',
            'call_notes' => 'nullable|string',
            'recording_file_path' => 'nullable|string',
            'next_follow_up' => 'nullable|date',
        ]);

        $lead = Lead::findOrFail($validated['lead_id']);
        $this->telecallingService->logCall(
            lead: $lead,
            userId: Auth::id(),
            outcome: $validated['outcome'],
            durationSeconds: (int)$validated['duration_seconds'],
            callNotes: $validated['call_notes'] ?? null,
            recordingPath: $validated['recording_file_path'] ?? null,
            nextFollowUp: $validated['next_follow_up'] ?? null
        );

        return back()->with('success', 'Call log and outcome saved successfully.');
    }
}
