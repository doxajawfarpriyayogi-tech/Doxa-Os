<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrResignation extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'reference_no',
        'user_id',
        'resignation_date',
        'requested_last_working_date',
        'approved_last_working_date',
        'notice_period_days',
        'reason_category',
        'reason_details',
        'handover_notes',
        'status',
        'reviewed_by',
        'admin_remarks',
        'relieving_letter_issued_at',
    ];

    protected $casts = [
        'resignation_date' => 'date',
        'requested_last_working_date' => 'date',
        'approved_last_working_date' => 'date',
        'relieving_letter_issued_at' => 'datetime',
        'notice_period_days' => 'integer',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
