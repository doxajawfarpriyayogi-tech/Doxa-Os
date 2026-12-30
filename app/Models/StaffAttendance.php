<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAttendance extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $table = 'staff_attendance';

    protected $fillable = [
        'business_id',
        'user_id',
        'date',
        'login_time',
        'logout_time',
        'total_active_seconds',
        'total_idle_seconds',
        'status',
        'device_status',
        'is_session_closed',
        'login_ip',
        'login_device',
        'last_source',
        'is_logout_locked',
    ];

    protected $casts = [
        'date' => 'date',
        'login_time' => 'datetime',
        'logout_time' => 'datetime',
        'total_active_seconds' => 'integer',
        'total_idle_seconds' => 'integer',
        'is_session_closed' => 'boolean',
        'is_logout_locked' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
