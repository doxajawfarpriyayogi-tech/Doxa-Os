<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrOfferLetter extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'reference_no',
        'candidate_name',
        'candidate_email',
        'candidate_phone',
        'candidate_type',
        'designation',
        'department',
        'joining_date',
        'salary_or_stipend',
        'salary_period',
        'probation_period_months',
        'work_location',
        'terms_conditions',
        'status',
        'issued_by',
        'user_id',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'salary_or_stipend' => 'decimal:2',
        'probation_period_months' => 'integer',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
