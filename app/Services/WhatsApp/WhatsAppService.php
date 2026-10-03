<?php

namespace App\Services\WhatsApp;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\MaintenanceAsset;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $provider;
    protected ?string $metaPhoneId;
    protected ?string $metaAccessToken;
    protected ?string $apiUrl;
    protected ?string $apiToken;
    protected ?string $instanceId;

    public function __construct()
    {
        $this->provider = config('services.whatsapp.provider', env('WHATSAPP_PROVIDER', 'log'));
        $this->metaPhoneId = config('services.whatsapp.meta_phone_id', env('WHATSAPP_META_PHONE_ID'));
        $this->metaAccessToken = config('services.whatsapp.meta_access_token', env('WHATSAPP_META_ACCESS_TOKEN'));
        $this->apiUrl = config('services.whatsapp.api_url', env('WHATSAPP_API_URL'));
        $this->apiToken = config('services.whatsapp.api_token', env('WHATSAPP_API_TOKEN'));
        $this->instanceId = config('services.whatsapp.instance_id', env('WHATSAPP_INSTANCE_ID'));
    }

    /**
     * Send plain text WhatsApp message.
     */
    public function sendMessage(string $phone, string $message): array
    {
        // Sanitize phone number (remove spaces, dashes, parentheses)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        // Default to Indian country code +91 if 10 digits
        if (strlen($cleanPhone) === 10) {
            $cleanPhone = '91' . $cleanPhone;
        }

        Log::info("WhatsAppService: Dispatching message to {$cleanPhone} via [{$this->provider}]");

        if ($this->provider === 'meta_cloud' && !empty($this->metaPhoneId) && !empty($this->metaAccessToken)) {
            return $this->sendViaMetaCloud($cleanPhone, $message);
        }

        if ($this->provider === 'ultramsg' && !empty($this->instanceId) && !empty($this->apiToken)) {
            return $this->sendViaUltraMsg($cleanPhone, $message);
        }

        if ($this->provider === 'generic' && !empty($this->apiUrl)) {
            return $this->sendViaGenericApi($cleanPhone, $message);
        }

        // Default: Log simulation mode
        Log::info("[WhatsApp Simulator] To: {$cleanPhone}\nMessage: {$message}");
        return [
            'success' => true,
            'provider' => 'simulator',
            'message_id' => 'SIM_' . uniqid(),
            'status' => 'logged_in_simulation',
        ];
    }

    /**
     * Dispatch Tax Invoice via WhatsApp with bank & payment instructions.
     */
    public function sendInvoice(Invoice $invoice, ?string $recipientPhone = null): array
    {
        $phone = $recipientPhone ?? $invoice->client?->phone ?? '';
        if (empty($phone)) {
            return ['success' => false, 'message' => 'No phone number available for client.'];
        }

        $businessName = $invoice->business->name ?? 'Doxa Infotech';
        $clientName = $invoice->client->name ?? 'Valued Client';
        $amountFormatted = '₹' . number_format($invoice->total_amount, 2);
        $dueDate = $invoice->due_date ? date('d-M-Y', strtotime($invoice->due_date)) : 'Immediate';
        $invoiceUrl = route('admin.invoices.show', $invoice->id);

        $bankDetails = "";
        if (!empty($invoice->business->bank_account_number)) {
            $bankDetails = "\n🏦 *Bank Transfer Details:*\n" .
                "• Bank: " . ($invoice->business->bank_name ?? 'HDFC Bank') . "\n" .
                "• A/C Name: " . ($invoice->business->bank_account_name ?? $businessName) . "\n" .
                "• A/C No: " . $invoice->business->bank_account_number . "\n" .
                "• IFSC: " . ($invoice->business->bank_ifsc ?? 'HDFC0001234') . "\n";
        }
        if (!empty($invoice->business->upi_id)) {
            $bankDetails .= "• UPI ID: " . $invoice->business->upi_id . "\n";
        }

        $msg = "🧾 *TAX INVOICE FROM {$businessName}*\n\n" .
            "Hello {$clientName},\n\n" .
            "Thank you for partnering with us. Your invoice has been generated:\n\n" .
            "• *Invoice No:* #{$invoice->invoice_number}\n" .
            "• *Total Amount:* {$amountFormatted}\n" .
            "• *Due Date:* {$dueDate}\n\n" .
            "📄 *View & Download PDF:* {$invoiceUrl}\n" .
            $bankDetails . "\n" .
            "Kindly confirm once payment is transferred. Reach out if you have any questions.\n\n" .
            "Warm Regards,\n*Accounts Team, {$businessName}*";

        return $this->sendMessage($phone, $msg);
    }

    /**
     * Meta WhatsApp Business Cloud API (Official Graph API).
     */
    protected function sendViaMetaCloud(string $phone, string $message): array
    {
        try {
            $url = "https://graph.facebook.com/v19.0/{$this->metaPhoneId}/messages";
            $response = Http::withToken($this->metaAccessToken)
                ->timeout(15)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to' => $phone,
                    'type' => 'text',
                    'text' => ['body' => $message],
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $msgId = $data['messages'][0]['id'] ?? 'META_WA_' . uniqid();
                Log::info("Meta WhatsApp sent successfully to {$phone}. ID: {$msgId}");
                return ['success' => true, 'provider' => 'meta_cloud', 'message_id' => $msgId];
            }

            Log::error("Meta WhatsApp Cloud API error: " . $response->body());
            return ['success' => false, 'provider' => 'meta_cloud', 'error' => $response->body()];
        } catch (\Throwable $e) {
            Log::error("Meta WhatsApp Cloud API exception: " . $e->getMessage());
            return ['success' => false, 'provider' => 'meta_cloud', 'error' => $e->getMessage()];
        }
    }

    /**
     * UltraMsg WhatsApp Gateway Integration.
     */
    protected function sendViaUltraMsg(string $phone, string $message): array
    {
        try {
            $url = "https://api.ultramsg.com/{$this->instanceId}/messages/chat";
            $response = Http::asForm()
                ->timeout(15)
                ->post($url, [
                    'token' => $this->apiToken,
                    'to' => $phone,
                    'body' => $message,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return ['success' => true, 'provider' => 'ultramsg', 'response' => $data];
            }

            Log::error("UltraMsg WhatsApp API error: " . $response->body());
            return ['success' => false, 'provider' => 'ultramsg', 'error' => $response->body()];
        } catch (\Throwable $e) {
            Log::error("UltraMsg WhatsApp exception: " . $e->getMessage());
            return ['success' => false, 'provider' => 'ultramsg', 'error' => $e->getMessage()];
        }
    }

    /**
     * Generic HTTP Webhook WhatsApp Gateway.
     */
    protected function sendViaGenericApi(string $phone, string $message): array
    {
        try {
            $headers = [];
            if (!empty($this->apiToken)) {
                $headers['Authorization'] = "Bearer {$this->apiToken}";
            }

            $response = Http::withHeaders($headers)
                ->timeout(15)
                ->post($this->apiUrl, [
                    'phone' => $phone,
                    'message' => $message,
                ]);

            return ['success' => $response->successful(), 'provider' => 'generic', 'response' => $response->json()];
        } catch (\Throwable $e) {
            return ['success' => false, 'provider' => 'generic', 'error' => $e->getMessage()];
        }
    }
}
