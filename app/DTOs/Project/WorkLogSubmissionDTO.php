<?php

namespace App\DTOs\Project;

class WorkLogSubmissionDTO
{
    public function __construct(
        public int $taskId,
        public int $userId,
        public string $workDate,
        public int $completionPct,
        public string $completedSummary,
        public string $pendingSummary,
        public string $tomorrowPlan,
        public array $media = [], // array of ['media_type' => 'SCREENSHOT|VIDEO_WALKTHROUGH|STAGING_LINK', 'file_path_or_url' => '...']
    ) {}
}
