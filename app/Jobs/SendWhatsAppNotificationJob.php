<?php

namespace App\Jobs;

use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $phone,
        protected string $message,
        protected array $params = []
    ) {}

    public function handle(WhatsAppService $whatsAppService): void
    {
        Log::info("Handling SendWhatsAppNotificationJob for {$this->phone}");
        $whatsAppService->sendMessage($this->phone, $this->message);
    }
}
