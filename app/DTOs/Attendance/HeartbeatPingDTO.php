<?php

namespace App\DTOs\Attendance;

class HeartbeatPingDTO
{
    public function __construct(
        public int $userId,
        public bool $isActive = true,
        public ?string $windowTitle = null,
        public ?string $ipAddress = null,
        public ?string $timestamp = null,
    ) {}
}
