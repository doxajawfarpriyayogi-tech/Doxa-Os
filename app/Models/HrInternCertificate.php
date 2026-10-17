<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrInternCertificate extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'certificate_no',
        'intern_user_id',
        'intern_name',
        'intern_email',
        'intern_phone',
        'course_or_track',
        'start_date',
        'end_date',
        'duration_weeks',
        'performance_grade',
        'project_title',
        'status',
        'issued_by',
        'issued_at',
        'remarks',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'issued_at' => 'date',
        'duration_weeks' => 'integer',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function internUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'intern_user_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
