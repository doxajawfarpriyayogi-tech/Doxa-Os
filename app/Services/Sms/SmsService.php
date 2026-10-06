<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected string $provider;
    protected ?string $apiKey;
    protected string $senderId;
    protected ?string $entityId;
    protected ?string $templateId;
    protected ?string $apiUrl;

    public function __construct()
    {
        $this->provider = config('services.sms.provider', env('SMS_PROVIDER', 'log'));
        $this->apiKey = config('services.sms.api_key', env('SMS_API_KEY'));
        $this->senderId = config('services.sms.sender_id', env('SMS_SENDER_ID', 'DOXAOS'));
        $this->entityId = config('services.sms.entity_id', env('SMS_ENTITY_ID'));
        $this->templateId = config('services.sms.template_id', env('SMS_TEMPLATE_ID'));
        $this->apiUrl = config('services.sms.api_url', env('SMS_API_URL'));
    }

    /**
     * Check if currently running in local simulator/test mode.
     */
    public function isSimulator(): bool
    {
        return $this->provider === 'log' || empty($this->apiKey);
    }

    /**
     * Get current SMS gateway provider.
     */
    public function getProvider(): string
    {
        return $this->provider;
    }

    /**
     * Send OTP code via SMS.
     */
    public function sendOtp(string $phone, string $otp): bool
    {
        $message = "Your Doxa Business OS login OTP is: {$otp}. Valid for 10 minutes. Do not share this OTP with anyone.";
        return $this->sendMessage($phone, $message, $otp);
    }

    /**
     * Send general SMS message.
     */
    public function sendMessage(string $phone, string $message, ?string $otp = null): bool
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        // Normalize 10-digit Indian phone numbers
        if (strlen($cleanPhone) === 12 && str_starts_with($cleanPhone, '91')) {
            $mobile10 = substr($cleanPhone, 2);
        } else {
            $mobile10 = $cleanPhone;
        }

        Log::info("SmsService: Dispatching SMS to {$cleanPhone} via [{$this->provider}]");

        return match ($this->provider) {
            'fast2sms' => $this->sendFast2Sms($mobile10, $message, $otp),
            'msg91'    => $this->sendMsg91($cleanPhone, $otp ?? $message),
            'twilio'   => $this->sendTwilio($cleanPhone, $message),
            'generic'  => $this->sendGenericHttp($cleanPhone, $message),
            default    => $this->simulateSms($cleanPhone, $message, $otp),
        };
    }

    /**
     * Simulator mode (Logs OTP to Laravel log file).
     */
    protected function simulateSms(string $phone, string $message, ?string $otp): bool
    {
        Log::info("=================================================");
        Log::info("[SMS SIMULATOR / GATEWAY]");
        Log::info("To: +91 {$phone}");
        Log::info("OTP Code: {$otp}");
        Log::info("Content: {$message}");
        Log::info("=================================================");
        return true;
    }

    /**
     * Fast2SMS Gateway Integration.
     */
    protected function sendFast2Sms(string $phone, string $message, ?string $otp): bool
    {
        if (empty($this->apiKey)) {
            Log::warning("Fast2SMS API Key missing. Falling back to simulator mode.");
            return $this->simulateSms($phone, $message, $otp);
        }

        try {
            $response = Http::withHeaders([
                'authorization' => $this->apiKey,
                'Content-Type'  => 'application/json',
            ])->post('https://www.fast2sms.com/dev/bulkV2', [
                'route'     => 'otp',
                'variables_values' => $otp,
                'numbers'   => $phone,
            ]);

            if ($response->successful()) {
                Log::info("Fast2SMS delivered successfully to {$phone}.");
                return true;
            }

            Log::error("Fast2SMS API error: " . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error("Fast2SMS exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * MSG91 Gateway Integration.
     */
    protected function sendMsg91(string $phone, string $otp): bool
    {
        if (empty($this->apiKey) || empty($this->templateId)) {
            Log::warning("MSG91 AuthKey or TemplateID missing. Falling back to simulator mode.");
            return $this->simulateSms($phone, "OTP: {$otp}", $otp);
        }

        try {
            $response = Http::withHeaders([
                'authkey'      => $this->apiKey,
                'content-type' => 'application/json',
            ])->post('https://control.msg91.com/api/v5/otp', [
                'template_id' => $this->templateId,
                'mobile'      => $phone,
                'otp'         => $otp,
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error("MSG91 exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Twilio SMS Gateway Integration.
     */
    protected function sendTwilio(string $phone, string $message): bool
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $from = env('TWILIO_FROM');

        if (empty($sid) || empty($token) || empty($from)) {
            Log::warning("Twilio credentials missing. Falling back to simulator mode.");
            return $this->simulateSms($phone, $message, null);
        }

        try {
            $formattedPhone = str_starts_with($phone, '+') ? $phone : "+{$phone}";
            $response = Http::withBasicAuth($sid, $token)
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                    'To'   => $formattedPhone,
                    'From' => $from,
                    'Body' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error("Twilio exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generic HTTP Gateway Integration.
     */
    protected function sendGenericHttp(string $phone, string $message): bool
    {
        if (empty($this->apiUrl)) {
            return $this->simulateSms($phone, $message, null);
        }

        try {
            $url = str_replace(
                ['{phone}', '{message}', '{apikey}'],
                [urlencode($phone), urlencode($message), urlencode($this->apiKey ?? '')],
                $this->apiUrl
            );

            $response = Http::get($url);
            return $response->successful();
        } catch (\Throwable $e) {
            Log::error("Generic SMS Gateway exception: " . $e->getMessage());
            return false;
        }
    }
}
