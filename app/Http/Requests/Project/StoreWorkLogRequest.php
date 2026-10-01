<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'task_id' => 'required|exists:tasks,id',
            'work_date' => 'required|date',
            'completion_pct' => 'required|integer|min:0|max:100',
            'completed_summary' => 'required|string|min:10',
            'pending_summary' => 'required|string',
            'tomorrow_plan' => 'required|string',
            'media_type' => 'nullable|in:SCREENSHOT,VIDEO_WALKTHROUGH,STAGING_LINK',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,pdf|max:20480',
            'staging_url' => 'nullable|url|max:255',
        ];
    }
}
