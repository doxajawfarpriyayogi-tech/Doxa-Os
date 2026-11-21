<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    use HasFactory;

    protected $table = 'chat_messages';

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message',
        'attachment_path',
        'attachment_name',
        'attachment_type',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function scopeBetweenUsers($query, int $userA, int $userB)
    {
        return $query->where(function ($q) use ($userA, $userB) {
            $q->where(function ($sub) use ($userA, $userB) {
                $sub->where('sender_id', $userA)->where('receiver_id', $userB);
            })->orWhere(function ($sub) use ($userA, $userB) {
                $sub->where('sender_id', $userB)->where('receiver_id', $userA);
            });
        });
    }

    public function scopeUnreadFor($query, int $userId)
    {
        return $query->where('receiver_id', $userId)->where('is_read', false);
    }
}
