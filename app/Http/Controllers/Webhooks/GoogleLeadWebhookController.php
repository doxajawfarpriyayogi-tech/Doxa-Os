<?php

namespace App\Http\Controllers\Webhooks;

use App\DTOs\Lead\CreateLeadDTO;
use App\Http\Controllers\Controller;
use App\Services\Lead\LeadIngestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GoogleLeadWebhookController extends Controller
{
    public function __construct(protected LeadIngestionService $ingestionService) {}

    public function handle(Request $request): JsonResponse
    {
        Log::info('Google Lead Webhook Payload: ' . json_encode($request->all()));

        $name = $request->input('user_column_data.FULL_NAME', 'Google Ads Lead');
        $phone = $request->input('user_column_data.PHONE_NUMBER', '');
        $email = $request->input('user_column_data.EMAIL', null);

        if (!empty($phone)) {
            $dto = new CreateLeadDTO(
                businessId: 1,
                source: 'GOOGLE_ADS',
                name: $name,
                phone: $phone,
                email: $email,
                requirementNotes: 'Captured from Google Ads Campaign Extension'
            );

            $this->ingestionService->ingestLead($dto);
        }

        return response()->json(['status' => 'success']);
    }
}
