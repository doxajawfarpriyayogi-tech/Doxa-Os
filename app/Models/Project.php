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
        'project_type',
        'platform_type',
        'live_url',
        'app_store_url',
        'play_store_url',
    ];

    public function scopeProductBased($query)
    {
        return $query->where('project_type', 'product');
    }

    public function scopeServiceBased($query)
    {
        return $query->where('project_type', 'service');
    }

    public function isProduct(): bool
    {
        return $this->project_type === 'product';
    }

    public function isService(): bool
    {
        return $this->project_type === 'service';
    }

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
