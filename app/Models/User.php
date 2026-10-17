<?php

namespace App\Models;

use App\Traits\HasPermissions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasPermissions;

    protected $fillable = [
        'business_id',
        'name',
        'email',
        'personal_email',
        'phone',
        'password',
        'role',
        'fcm_token',
        'is_active',
        'last_login_at',
        'last_heartbeat_at',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'last_heartbeat_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(StaffAttendance::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(StaffActivityLog::class);
    }

    public function assignedLeads(): HasMany
    {
        return $this->hasMany(Lead::class, 'assigned_to');
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(CallLog::class);
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(TaskWorkLog::class);
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withTimestamps();
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'user_teams')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function teamHeadAssignments(): HasMany
    {
        return $this->hasMany(TeamHeadAssignment::class);
    }

    public function salaries(): HasMany
    {
        return $this->hasMany(StaffSalary::class);
    }

    public function resignations(): HasMany
    {
        return $this->hasMany(HrResignation::class);
    }

    public function offerLetters(): HasMany
    {
        return $this->hasMany(HrOfferLetter::class);
    }

    public function internCertificates(): HasMany
    {
        return $this->hasMany(HrInternCertificate::class, 'intern_user_id');
    }

    public function isStaff(): bool
    {
        if ($this->isSuperAdmin() || $this->isTeamHead()) {
            return false;
        }

        return str_ends_with((string)$this->role, '_staff')
            || $this->role === 'staff'
            || $this->hasRole('staff')
            || $this->hasRole('Staff');
    }

    public function isIntern(): bool
    {
        return $this->role === 'intern' || $this->hasRole('intern') || $this->hasRole('Intern');
    }
}
