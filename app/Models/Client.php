<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory, BelongsToBusiness, Auditable;

    protected $fillable = [
        'business_id',
        'lead_id',
        'client_code',
        'name',
        'contact_person',
        'company_name',
        'phone',
        'email',
        'address',
        'website',
        'city',
        'state',
        'state_code',
        'gstin',
        'pan_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Client $client) {
            if (empty($client->client_code)) {
                $count = static::withoutGlobalScopes()->count() + 1;
                $code = 'CLI-' . str_pad($count, 4, '0', STR_PAD_LEFT);
                while (static::withoutGlobalScopes()->where('client_code', $code)->exists()) {
                    $code = 'CLI-' . strtoupper(substr(uniqid(), -6));
                }
                $client->client_code = $code;
            }
            if (empty($client->state)) {
                $client->state = 'Tamil Nadu';
            }
            if (empty($client->state_code)) {
                $client->state_code = '33';
            }
        });
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function maintenanceAssets(): HasMany
    {
        return $this->hasMany(MaintenanceAsset::class);
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return (float) $this->invoices()
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])
            ->sum('pending_balance');
    }

    public function getUnpaidInvoicesCountAttribute(): int
    {
        return (int) $this->invoices()
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])
            ->count();
    }
}

