<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMetaLead;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class MetaWebhookController extends Controller
{
    /**
     * STEP 1: Facebook App Dashboard -> Webhooks -> Verify & Save.
     * Facebook sends a GET request to verify ownership of the endpoint.
     * URL: https://yourdomain.com/api/webhook/meta-leads
     */
    public function verify(Request $request): Response
    {
        $verifyToken = config('services.meta.verify_token', 'doxa_meta_verify_token_2026');

        // Facebook sends hub.mode, hub.verify_token, hub.challenge.
        // PHP / Laravel converts dots to underscores in query parameters.
        $mode      = $request->query('hub_mode') ?? $request->query('hub.mode');
        $token     = $request->query('hub_verify_token') ?? $request->query('hub.verify_token');
        $challenge = $request->query('hub_challenge') ?? $request->query('hub.challenge');

        Log::info('Meta Webhook verification check requested', [
            'mode' => $mode,
            'token_match' => ($token === $verifyToken),
            'ip' => $request->ip(),
        ]);

        if ($mode === 'subscribe' && $token === $verifyToken) {
            // Must return the exact challenge string as plain text with status 200
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        Log::warning('Meta Webhook verification failed. Token mismatch or invalid mode.', [
            'received_token' => $token,
            'expected_token' => $verifyToken,
        ]);

        return response('Forbidden: Verification failed', 403);
    }

    /**
     * STEP 2: Facebook sends POST requests here in real-time
     * whenever a user submits an instant form on Facebook or Instagram.
     */
    public function handle(Request $request)
    {
        // Optional: verify X-Hub-Signature-256 if META_APP_SECRET is set
        $appSecret = config('services.meta.app_secret');
        if (!empty($appSecret) && $request->hasHeader('X-Hub-Signature-256')) {
            $expectedSignature = 'sha256=' . hash_hmac('sha256', $request->getContent(), $appSecret);
            $actualSignature = $request->header('X-Hub-Signature-256');

            if (!hash_equals($expectedSignature, $actualSignature)) {
                Log::warning('Meta Webhook signature validation failed.');
                return response()->json(['error' => 'Invalid signature'], 401);
            }
        }

        $payload = $request->all();
        Log::info('Meta Webhook POST payload received', [
            'entries_count' => count($payload['entry'] ?? []),
            'payload' => $payload,
        ]);

        $dispatchedCount = 0;

        foreach ($payload['entry'] ?? [] as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? null) === 'leadgen') {
                    $value = $change['value'] ?? [];
                    $leadgenId   = $value['leadgen_id'] ?? null;
                    $pageId      = $value['page_id'] ?? null;
                    $formId      = $value['form_id'] ?? null;
                    $adId        = $value['adgroup_id'] ?? ($value['ad_id'] ?? null);
                    $createdTime = $value['created_time'] ?? null;

                    if ($leadgenId) {
                        // Dispatch background job for Graph API retrieval & pipeline ingestion
                        ProcessMetaLead::dispatch($leadgenId, $pageId, $formId, $adId, $createdTime);
                        $dispatchedCount++;
                    }
                }
            }
        }

        // Return fast 200 OK — Facebook requires a response within 5 seconds
        return response()->json([
            'status' => 'success',
            'dispatched_leads' => $dispatchedCount,
        ], 200);
    }
}
