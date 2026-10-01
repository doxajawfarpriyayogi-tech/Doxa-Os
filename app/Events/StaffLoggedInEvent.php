<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StaffLoggedInEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(public User $user, public ?string $ip = null, public ?string $userAgent = null) {}
}
