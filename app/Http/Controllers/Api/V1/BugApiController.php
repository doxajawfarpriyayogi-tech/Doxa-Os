<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BugApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $query = Bug::where('business_id', $businessId)->with(['project', 'reporter', 'assignee'])->latest();

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $bugs = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $bugs,
        ]);
    }

    public function show(Bug $bug): JsonResponse
    {
        $bug->load(['project', 'reporter', 'assignee']);

        return response()->json([
            'status' => 'success',
            'bug'    => $bug,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $validated = $request->validate([
            'project_id'       => 'required|exists:projects,id',
            'assigned_to'      => 'nullable|exists:users,id',
            'title'            => 'required|string|max:191',
            'description'      => 'required|string',
            'steps_to_reproduce' => 'nullable|string',
            'severity'         => 'required|in:low,medium,high,critical',
            'environment'      => 'nullable|string|max:100',
            'screenshot_url'   => 'nullable|string',
        ]);

        $bug = Bug::create([
            'business_id'        => $businessId,
            'project_id'         => $validated['project_id'],
            'reported_by'        => $user->id,
            'assigned_to'        => $validated['assigned_to'] ?? null,
            'title'              => $validated['title'],
            'description'        => $validated['description'],
            'steps_to_reproduce' => $validated['steps_to_reproduce'] ?? null,
            'severity'           => $validated['severity'],
            'environment'        => $validated['environment'] ?? 'production',
            'screenshot_url'     => $validated['screenshot_url'] ?? null,
            'status'             => 'reported',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Bug report logged successfully.',
            'bug'     => $bug->load(['project', 'reporter', 'assignee']),
        ], 201);
    }

    public function updateStatus(Request $request, Bug $bug): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:reported,confirmed,in_progress,resolved,qa_verified,closed',
        ]);

        $bug->status = $validated['status'];
        if (in_array($validated['status'], ['resolved', 'qa_verified', 'closed'])) {
            $bug->resolved_at = now();
        }
        $bug->save();

        return response()->json([
            'status'  => 'success',
            'message' => "Bug status updated to {$bug->status}.",
            'bug'     => $bug,
        ]);
    }
}
