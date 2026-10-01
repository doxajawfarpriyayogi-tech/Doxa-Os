<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class ProjectCredential extends Model
{
    use HasFactory, BelongsToBusiness, Auditable;

    protected $fillable = [
        'business_id',
        'project_id',
        'title',
        'category',
        'url_or_host',
        'username_or_key',
        'encrypted_password_or_token',
        'notes',
        'is_confidential',
        'created_by_id',
    ];

    protected $casts = [
        'is_confidential' => 'boolean',
    ];

    public function setEncryptedPasswordOrTokenAttribute($value): void
    {
        $this->attributes['encrypted_password_or_token'] = !empty($value) ? Crypt::encryptString($value) : null;
    }

    public function getDecryptedPasswordAttribute(): ?string
    {
        if (empty($this->encrypted_password_or_token)) {
            return null;
        }

        try {
            return Crypt::decryptString($this->encrypted_password_or_token);
        } catch (\Exception $e) {
            return '********';
        }
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
