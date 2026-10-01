<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLogApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_log_id',
        'reviewer_id',
        'decision',
        'rework_notes',
        'decided_at',
    ];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public function workLog(): BelongsTo
    {
        return $this->belongsTo(TaskWorkLog::class, 'work_log_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
