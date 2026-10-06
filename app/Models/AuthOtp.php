<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthOtp extends Model
{
    protected $fillable = [
        'identifier',
        'phone',
        'email',
        'otp',
        'channel',
        'expires_at',
        'used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used'       => 'boolean',
    ];

    public function isExpired(): bool
    {
        return now()->greaterThan($this->expires_at);
    }

    public function isValid(string $otp): bool
    {
        return !$this->used && !$this->isExpired() && $this->otp === $otp;
    }
}
