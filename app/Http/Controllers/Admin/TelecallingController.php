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
            if (!$user->isSuperAdmin() && !$user->isTeamHead() && !$user->hasPermission('lead.assign')) {
                $q->where('assigned_to', $user->id);
            }
        })
        ->whereNotIn('stage', ['CONVERTED_WON', 'LOST'])
        ->orderByRaw("FIELD(temperature, 'HOT', 'WARM', 'COLD')")
        ->latest();

        $activeQueueCount = (clone $assignedLeadsQuery)->count();
        $assignedLeads = $assignedLeadsQuery->paginate(10)->withQueryString();

        $recentCalls = CallLog::with(['lead', 'user'])
            ->when(!$user->isSuperAdmin() && !$user->isTeamHead() && !$user->hasPermission('lead.assign'), function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest('start_time')
            ->take(15)
            ->get();

        $followUps = FollowUp::with(['lead', 'user'])
            ->where('status', 'PENDING')
            ->when(!$user->isSuperAdmin() && !$user->isTeamHead() && !$user->hasPermission('lead.assign'), function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->orderBy('scheduled_at', 'asc')
            ->take(10)
            ->get();

        $recordings = CallLog::with(['lead', 'user'])
            ->whereNotNull('recording_file_path')
            ->latest('start_time')
            ->take(30)
            ->get();
        $recordingsCount = CallLog::whereNotNull('recording_file_path')->count();

        // 5 Telecalling KPIs
        $callsTodayCount = CallLog::whereDate('created_at', today())->count();
        $connectedCount = CallLog::whereDate('created_at', today())->whereIn('outcome', ['INTERESTED', 'QUOTATION_REQUESTED', 'FOLLOW_UP_SCHEDULED', 'CONVERTED'])->count();
        $conversationsCount = CallLog::whereDate('created_at', today())->where('duration_seconds', '>', 30)->count();
        $followUpsCount = $followUps->count();

        return view('admin.telecalling.index', compact(
            'assignedLeads',
            'recentCalls',
            'recordings',
            'recordingsCount',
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
            'recording_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,webm,aac|max:25600',
            'recording_file_path' => 'nullable|string',
            'recording_blob_data' => 'nullable|string',
            'next_follow_up' => 'nullable|date',
        ]);

        $recordingPath = $validated['recording_file_path'] ?? null;

        // 1. Process uploaded audio file
        if ($request->hasFile('recording_file')) {
            $file = $request->file('recording_file');
            $filename = 'call_rec_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $recordingPath = $file->storeAs('call_recordings', $filename, 'public');
        }
        // 2. Process browser MediaRecorder base64 audio data
        elseif (!empty($validated['recording_blob_data'])) {
            $raw = $validated['recording_blob_data'];
            $ext = 'webm';
            if (preg_match('/^data:audio\/([a-zA-Z0-9]+);base64,/', $raw, $matches)) {
                $ext = $matches[1] === 'ogg' ? 'ogg' : ($matches[1] === 'wav' ? 'wav' : 'webm');
                $raw = substr($raw, strpos($raw, ',') + 1);
            }
            $decoded = base64_decode($raw);
            if ($decoded) {
                $filename = 'call_rec_' . time() . '_' . uniqid() . '.' . $ext;
                \Illuminate\Support\Facades\Storage::disk('public')->put('call_recordings/' . $filename, $decoded);
                $recordingPath = 'call_recordings/' . $filename;
            }
        }

        // Fallback default demo recording if none provided
        if (empty($recordingPath)) {
            $recordingPath = 'call_recordings/call_rec_demo.wav';
        }

        $lead = Lead::findOrFail($validated['lead_id']);
        $this->telecallingService->logCall(
            lead: $lead,
            userId: Auth::id(),
            outcome: $validated['outcome'],
            durationSeconds: (int)$validated['duration_seconds'],
            callNotes: $validated['call_notes'] ?? null,
            recordingPath: $recordingPath,
            nextFollowUp: $validated['next_follow_up'] ?? null
        );

        return back()->with('success', 'Call log with recording, recorder info, and time saved successfully.');
    }
}
