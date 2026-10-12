<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallLog extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'lead_id',
        'user_id',
        'start_time',
        'end_time',
        'duration_seconds',
        'outcome',
        'call_notes',
        'recording_file_path',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'duration_seconds' => 'integer',
    ];

    protected $appends = [
        'recording_url',
        'recorder_name',
        'recorded_time_formatted',
        'duration_formatted',
    ];

    public function getRecordingUrlAttribute(): ?string
    {
        if (empty($this->recording_file_path)) {
            return null;
        }
        if (str_starts_with($this->recording_file_path, 'http://') || str_starts_with($this->recording_file_path, 'https://')) {
            return $this->recording_file_path;
        }
        return asset('storage/' . ltrim($this->recording_file_path, '/'));
    }

    public function getRecorderNameAttribute(): string
    {
        return $this->user?->name ?? 'Telecalling Agent';
    }

    public function getRecordedTimeFormattedAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('d M Y, h:i A') : 'N/A';
    }

    public function getDurationFormattedAttribute(): string
    {
        $mins = floor(($this->duration_seconds ?? 0) / 60);
        $secs = ($this->duration_seconds ?? 0) % 60;
        return sprintf('%02d:%02d', $mins, $secs);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
