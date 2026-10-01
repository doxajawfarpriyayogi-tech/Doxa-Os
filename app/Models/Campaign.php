<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'name',
        'status',
        'type',
        'platform',
        'meta_campaign_id',
        'budget',
        'cost',
        'start_date',
        'end_date',
        'target_audience',
        'reach',
        'impressions',
        'clicks',
        'conversions',
        'leads_count',
        'assigned_to',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'cost' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'reach' => 'integer',
        'impressions' => 'integer',
        'clicks' => 'integer',
        'conversions' => 'integer',
        'leads_count' => 'integer',
    ];

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function socialPosts(): HasMany
    {
        return $this->hasMany(SocialPost::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
