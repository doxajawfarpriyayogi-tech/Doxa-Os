<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory, BelongsToBusiness, Auditable;

    protected $fillable = [
        'business_id',
        'client_id',
        'name',
        'description',
        'start_date',
        'deadline',
        'progress_percent',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'progress_percent' => 'integer',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('phase_order', 'asc');
    }

    public function bugs(): HasMany
    {
        return $this->hasMany(Bug::class)->latest();
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class)->latest();
    }

    public function credentials(): HasMany
    {
        return $this->hasMany(ProjectCredential::class)->latest();
    }
}
