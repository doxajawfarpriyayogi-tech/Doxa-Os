<?php

return [
    'owner_email' => env('DOXA_OWNER_EMAIL', 'owner@doxaos.local'),
    'default_business_id' => env('DOXA_DEFAULT_BUSINESS_ID', 1),
    'idle_timeout_minutes' => env('DOXA_IDLE_TIMEOUT_MINUTES', 3),
    'heartbeat_interval_seconds' => env('DOXA_HEARTBEAT_INTERVAL_SECONDS', 30),
    'renewal_alert_days' => explode(',', env('DOXA_RENEWAL_ALERT_DAYS', '30,15,3,1')),
];
