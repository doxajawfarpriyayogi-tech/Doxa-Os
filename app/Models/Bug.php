<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bug extends Model
{
    use HasFactory, BelongsToBusiness, Auditable;

    protected $fillable = [
        'business_id',
        'project_id',
        'reported_by_id',
        'assigned_to_id',
        'title',
        'description',
        'steps_to_reproduce',
        'severity',
        'priority',
        'status',
        'environment',
        'screenshot_path',
        'fixed_at',
        'closed_at',
    ];

    protected $casts = [
        'fixed_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }
}
