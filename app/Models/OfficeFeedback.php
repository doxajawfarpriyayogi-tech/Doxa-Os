<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficeFeedback extends Model
{
    use HasFactory;

    protected $table = 'office_feedbacks';

    protected $fillable = [
        'user_id',
        'business_id',
        'department',
        'category',
        'priority',
        'subject',
        'message',
        'rating',
        'is_anonymous',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'rating' => 'integer',
        'resolved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'facilities'       => 'Facilities & Infrastructure',
            'work_culture'     => 'Work Environment & Culture',
            'equipment_tools'  => 'Equipment & Work Tools',
            'cafeteria'        => 'Cafeteria & Refreshments',
            'suggestions'      => 'General Suggestions',
            'grievances'       => 'Grievance / Issue',
            default            => ucfirst(str_replace('_', ' ', (string) $this->category)),
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match ($this->category) {
            'facilities'       => 'fa-solid fa-building',
            'work_culture'     => 'fa-solid fa-people-roof',
            'equipment_tools'  => 'fa-solid fa-laptop-code',
            'cafeteria'        => 'fa-solid fa-mug-hot',
            'suggestions'      => 'fa-solid fa-lightbulb',
            'grievances'       => 'fa-solid fa-circle-exclamation',
            default            => 'fa-solid fa-comment-dots',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending'      => 'badge-warning',
            'under_review' => 'badge-info',
            'resolved'     => 'badge-success',
            'dismissed'    => 'badge-secondary',
            default        => 'badge-neutral',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'      => 'Pending Review',
            'under_review' => 'In Review',
            'resolved'     => 'Action Taken / Resolved',
            'dismissed'    => 'Dismissed / Closed',
            default        => ucfirst($this->status),
        };
    }

    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'urgent' => 'badge-danger',
            'high'   => 'badge-warning',
            'medium' => 'badge-info',
            'low'    => 'badge-secondary',
            default  => 'badge-neutral',
        };
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'under_review']);
    }
}
