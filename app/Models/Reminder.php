<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'user_id',
        'created_by',
        'lead_id',
        'title',
        'type',
        'priority',
        'remind_at',
        'notes',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * Check if this reminder is an automated/system/head-assigned task deadline reminder.
     */
    public function isAutomatedTaskReminder(): bool
    {
        return str_starts_with($this->title, '⏰ Complete Task:')
            || str_contains($this->notes ?? '', 'Automated reminder:')
            || (!empty($this->created_by) && (int)$this->created_by !== (int)$this->user_id);
    }

    /**
     * Determines whether the given user has permission to edit or delete this reminder.
     * 1. Super Admin: Always can edit/delete.
     * 2. Creator of the reminder: If the user created this reminder, they can edit and delete it.
     * 3. Head-assigned Task Reminder:
     *    - The assigned staff/intern CANNOT edit or delete it (only view & complete).
     *    - The Head who assigned it or department Head CAN edit/delete it.
     */
    public function canUserManage(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        // Creator has full rights
        if (!empty($this->created_by) && (int)$this->created_by === (int)$user->id) {
            return true;
        }

        // Assignee has full rights to edit and delete their reminders
        if (!empty($this->user_id) && (int)$this->user_id === (int)$user->id) {
            return true;
        }

        // Team Head can manage reminders for staff and interns
        if ($user->isTeamHead()) {
            return true;
        }

        if ($user->hasPermission('reminder.edit') || $user->hasPermission('reminder.delete')) {
            return true;
        }

        return false;
    }
}
