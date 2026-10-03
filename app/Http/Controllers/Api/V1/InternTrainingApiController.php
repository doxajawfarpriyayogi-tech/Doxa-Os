<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\InternTraining;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InternTrainingApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = InternTraining::with(['intern', 'trainer'])->latest('training_date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $trainings = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $trainings,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'intern_id'      => 'required|exists:users,id',
            'trainer_id'     => 'required|exists:users,id',
            'module_name'    => 'required|string|max:191',
            'training_date'  => 'required|date',
            'duration_hours' => 'nullable|numeric|min:0.5',
            'status'         => 'required|in:Scheduled,In Progress,Completed,Evaluated',
            'feedback_score' => 'nullable|integer|min:1|max:10',
            'notes'          => 'nullable|string',
        ]);

        $training = InternTraining::create($validated);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Training module recorded successfully.',
            'training' => $training->load(['intern', 'trainer']),
        ], 201);
    }

    public function update(Request $request, InternTraining $training): JsonResponse
    {
        $validated = $request->validate([
            'status'         => 'required|in:Scheduled,In Progress,Completed,Evaluated',
            'feedback_score' => 'nullable|integer|min:1|max:10',
            'notes'          => 'nullable|string',
        ]);

        $training->update($validated);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Training session updated.',
            'training' => $training,
        ]);
    }
}
