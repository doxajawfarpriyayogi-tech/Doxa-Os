<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceAsset extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'client_id',
        'asset_type',
        'name',
        'provider',
        'purchase_date',
        'expiry_date',
        'cost_price',
        'renewal_billing_amount',
        'auto_renew',
        'status',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'expiry_date' => 'date',
        'cost_price' => 'decimal:2',
        'renewal_billing_amount' => 'decimal:2',
        'auto_renew' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(RenewalAlert::class, 'asset_id');
    }
}
