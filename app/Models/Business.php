<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'legal_name',
        'logo_path',
        'email',
        'phone',
        'website',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'state_code',
        'pincode',
        'gst_mode',
        'gstin',
        'pan_number',
        'bank_name',
        'bank_account_no',
        'bank_ifsc',
        'bank_branch',
        'upi_id',
        'upi_qr_path',
        'invoice_prefix',
        'quotation_prefix',
        'next_invoice_number',
        'next_quotation_number',
        'seal_signature_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'next_invoice_number' => 'integer',
        'next_quotation_number' => 'integer',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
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

    public function pettyCashEntries(): HasMany
    {
        return $this->hasMany(PettyCashEntry::class);
    }

    public function maintenanceAssets(): HasMany
    {
        return $this->hasMany(MaintenanceAsset::class);
    }
}
