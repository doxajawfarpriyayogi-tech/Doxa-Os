<?php

namespace App\Http\Controllers\Webhooks;

use App\DTOs\Lead\CreateLeadDTO;
use App\Http\Controllers\Controller;
use App\Services\Lead\LeadIngestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function __construct(protected LeadIngestionService $ingestionService) {}

    public function verify(Request $request)
    {
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($token === 'doxaos_whatsapp_secret') {
            return response($challenge, 200);
        }

        return response('Forbidden', 403);
    }

    public function handle(Request $request): JsonResponse
    {
        Log::info('WhatsApp Webhook Payload: ' . json_encode($request->all()));

        $contacts = $request->input('entry.0.changes.0.value.contacts.0');
        $messages = $request->input('entry.0.changes.0.value.messages.0');

        if ($contacts && $messages) {
            $name = $contacts['profile']['name'] ?? 'WhatsApp Contact';
            $phone = $contacts['wa_id'] ?? $messages['from'];
            $text = $messages['text']['body'] ?? 'Inbound WhatsApp Inquiry';

            $dto = new CreateLeadDTO(
                businessId: 1,
                source: 'WHATSAPP_BUSINESS',
                name: $name,
                phone: $phone,
                requirementNotes: "Inbound Message: {$text}"
            );

            $this->ingestionService->ingestLead($dto);
        }

        return response()->json(['status' => 'success']);
    }
}
