<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class StaffSalary extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $table = 'staff_salaries';

    protected $fillable = [
        'business_id',
        'user_id',
        'salary_month',
        'base_salary',
        'working_days',
        'present_days',
        'half_days',
        'absent_days',
        'allowances',
        'bonus',
        'deductions',
        'net_salary',
        'payment_status',
        'payment_date',
        'payment_method',
        'transaction_reference',
        'notes',
        'processed_by',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'working_days' => 'integer',
        'present_days' => 'decimal:2',
        'half_days' => 'integer',
        'absent_days' => 'decimal:2',
        'allowances' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getFormattedSalaryMonthAttribute(): string
    {
        try {
            return Carbon::createFromFormat('Y-m', $this->salary_month)->format('F Y');
        } catch (\Throwable) {
            return $this->salary_month;
        }
    }

    public function getPerDayRateAttribute(): float
    {
        $days = $this->working_days ?: 30;
        return (float) round((float)$this->base_salary / $days, 2);
    }
}
