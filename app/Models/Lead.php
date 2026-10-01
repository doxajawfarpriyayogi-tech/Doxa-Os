<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lead extends Model
{
    use HasFactory, BelongsToBusiness, Auditable;

    protected $fillable = [
        'business_id',
        'meta_leadgen_id',
        'meta_ad_id',
        'meta_form_id',
        'meta_page_id',
        'campaign_id',
        'source',
        'assigned_to',
        'partner_id',
        'name',
        'company_name',
        'phone',
        'email',
        'city',
        'state',
        'requirement_notes',
        'raw_field_data',
        'budget_estimate',
        'stage',
        'temperature',
        'is_duplicate',
        'converted_client_id',
        'lead_created_time',
    ];

    protected $casts = [
        'budget_estimate' => 'decimal:2',
        'is_duplicate' => 'boolean',
        'raw_field_data' => 'array',
        'lead_created_time' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(CallLog::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(LeadTimeline::class);
    }

    public function convertedClient(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'converted_client_id');
    }
}
