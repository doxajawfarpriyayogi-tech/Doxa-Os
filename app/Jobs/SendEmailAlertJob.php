<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendEmailAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $recipientEmail,
        protected string $subject,
        protected string $htmlBody
    ) {}

    public function handle(): void
    {
        Log::info("Email Alert sent to {$this->recipientEmail}: Subject: {$this->subject}");
    }
}
