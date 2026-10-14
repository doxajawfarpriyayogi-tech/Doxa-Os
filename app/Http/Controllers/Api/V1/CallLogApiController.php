<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CallLog;
use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CallLogApiController extends Controller
{
    /**
     * Get paginated call logs with recordings and filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = CallLog::with(['lead', 'user'])
            ->latest('id');

        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('outcome')) {
            $query->where('outcome', $request->outcome);
        }

        if ($request->filled('date')) {
            $query->whereDate('start_time', $request->date);
        }

        if ($request->boolean('has_recording')) {
            $query->whereNotNull('recording_file_path')->where('recording_file_path', '!=', '');
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('call_notes', 'like', "%{$search}%")
                  ->orWhereHas('lead', function ($lq) use ($search) {
                      $lq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('company_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $perPage = min((int)$request->get('per_page', 15), 100);
        $callLogs = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data'   => $callLogs,
        ]);
    }

    /**
     * View specific call log details.
     */
    public function show(int $id): JsonResponse
    {
        $callLog = CallLog::with(['lead', 'user'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data'   => $callLog,
        ]);
    }

    /**
     * Store new call log with optional audio recording file upload.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lead_id'             => 'required|exists:leads,id',
            'outcome'             => 'required|string|max:50',
            'duration_seconds'    => 'required|integer|min:0',
            'call_notes'          => 'nullable|string',
            'start_time'          => 'nullable|date',
            'end_time'            => 'nullable|date',
            'recording_file'      => 'nullable|file|mimes:mp3,wav,m4a,ogg,aac,webm|max:51200',
            'recording_file_path' => 'nullable|string',
        ]);

        $recordingPath = $validated['recording_file_path'] ?? null;

        if ($request->hasFile('recording_file')) {
            $file = $request->file('recording_file');
            $filename = 'rec_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $recordingPath = $file->storeAs('call_recordings', $filename, 'public');
        }

        $user = $request->user();
        $startTime = $validated['start_time'] ?? now()->subSeconds((int)$validated['duration_seconds']);
        $endTime = $validated['end_time'] ?? now();

        $callLog = CallLog::create([
            'business_id'         => $user->business_id ?? 1,
            'lead_id'             => $validated['lead_id'],
            'user_id'             => $user->id,
            'start_time'          => $startTime,
            'end_time'            => $endTime,
            'duration_seconds'    => (int)$validated['duration_seconds'],
            'outcome'             => $validated['outcome'],
            'call_notes'          => $validated['call_notes'] ?? null,
            'recording_file_path' => $recordingPath,
        ]);

        // Touch lead last contacted
        $lead = Lead::find($validated['lead_id']);
        if ($lead) {
            $lead->update([
                'last_contacted_at' => now(),
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Call log and audio recording saved successfully.',
            'data'    => $callLog->fresh(['lead', 'user']),
        ], 201);
    }

    /**
     * Call Analytics & Recording Statistics
     */
    public function stats(Request $request): JsonResponse
    {
        $date = $request->get('date');
        $month = $request->get('month', Carbon::now()->format('Y-m'));

        $query = CallLog::query();

        if ($date) {
            $query->whereDate('start_time', $date);
        } elseif ($month) {
            $carbonMonth = Carbon::createFromFormat('Y-m', $month);
            $query->whereBetween('start_time', [
                $carbonMonth->copy()->startOfMonth()->toDateTimeString(),
                $carbonMonth->copy()->endOfMonth()->toDateTimeString(),
            ]);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $totalCalls = (clone $query)->count();
        $totalDurationSecs = (clone $query)->sum('duration_seconds');
        $callsWithAudio = (clone $query)->whereNotNull('recording_file_path')->where('recording_file_path', '!=', '')->count();

        $hours = floor($totalDurationSecs / 3600);
        $minutes = floor(($totalDurationSecs % 3600) / 60);

        $outcomesBreakdown = (clone $query)
            ->selectRaw('outcome, COUNT(*) as count')
            ->groupBy('outcome')
            ->pluck('count', 'outcome');

        return response()->json([
            'status' => 'success',
            'period' => $date ? ['type' => 'daily', 'date' => $date] : ['type' => 'monthly', 'month' => $month],
            'summary' => [
                'total_calls'              => $totalCalls,
                'total_duration_seconds'   => $totalDurationSecs,
                'total_duration_formatted' => sprintf('%dh %02dm', $hours, $minutes),
                'average_duration_seconds' => $totalCalls > 0 ? round($totalDurationSecs / $totalCalls) : 0,
                'calls_with_recordings'    => $callsWithAudio,
            ],
            'outcomes' => $outcomesBreakdown,
        ]);
    }
}
