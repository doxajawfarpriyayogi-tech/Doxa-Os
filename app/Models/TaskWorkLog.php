<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TaskWorkLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'work_date',
        'completion_pct',
        'completed_summary',
        'pending_summary',
        'tomorrow_plan',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'work_date' => 'date',
        'submitted_at' => 'datetime',
        'completion_pct' => 'integer',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(WorkLogMedia::class, 'work_log_id');
    }

    public function approval(): HasOne
    {
        return $this->hasOne(WorkLogApproval::class, 'work_log_id');
    }
}
