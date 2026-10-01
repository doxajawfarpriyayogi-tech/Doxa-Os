<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Project\WorkLogSubmissionDTO;
use App\Http\Controllers\Controller;
use App\Services\Project\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkLogUploadApiController extends Controller
{
    public function __construct(protected TaskService $taskService) {}

    public function submit(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'work_date' => 'required|date',
            'completion_pct' => 'required|integer|min:0|max:100',
            'completed_summary' => 'required|string|min:5',
            'pending_summary' => 'required|string',
            'tomorrow_plan' => 'required|string',
            'media_type' => 'nullable|in:SCREENSHOT,VIDEO_WALKTHROUGH,STAGING_LINK',
            'media_file' => 'nullable|file|max:20480',
            'staging_url' => 'nullable|url',
        ]);

        $media = [];
        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('build_proofs', 'public');
            $media[] = [
                'media_type' => $validated['media_type'] ?? 'SCREENSHOT',
                'file_path_or_url' => $path,
            ];
        } elseif (!empty($validated['staging_url'])) {
            $media[] = [
                'media_type' => 'STAGING_LINK',
                'file_path_or_url' => $validated['staging_url'],
            ];
        }

        $dto = new WorkLogSubmissionDTO(
            taskId: (int)$validated['task_id'],
            userId: $user->id,
            workDate: $validated['work_date'],
            completionPct: (int)$validated['completion_pct'],
            completedSummary: $validated['completed_summary'],
            pendingSummary: $validated['pending_summary'],
            tomorrowPlan: $validated['tomorrow_plan'],
            media: $media
        );

        $workLog = $this->taskService->submitWorkLog($dto);

        return response()->json(['status' => 'success', 'work_log' => $workLog]);
    }
}
