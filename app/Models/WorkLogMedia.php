<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLogMedia extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'work_log_media';

    protected $fillable = [
        'work_log_id',
        'media_type',
        'file_path_or_url',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function workLog(): BelongsTo
    {
        return $this->belongsTo(TaskWorkLog::class, 'work_log_id');
    }
}
