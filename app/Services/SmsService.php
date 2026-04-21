<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $authKey;
    protected $senderId;
    protected $apiUrl;

    public function __construct()
    {
        $this->authKey = config('services.msgclub.auth_key');
        $this->senderId = config('services.msgclub.sender_id');
        $this->apiUrl = config('services.msgclub.api_url');
    }

    public function sendSms($message, $mobileNos, $routeId = '1', $smsContentType = 'english')
    {
        try {
            // Convert array to comma-separated string if needed
            if (is_array($mobileNos)) {
                $mobileNos = implode(',', $mobileNos);
            }

            // Ensure credentials are present
            if (empty($this->authKey) || empty($this->apiUrl)) {
                Log::error('MSGCLUB SMS - Missing configuration', [
                    'auth_key' => !empty($this->authKey),
                    'api_url' => !empty($this->apiUrl)
                ]);
                return false;
            }

            $params = [
                'AUTH_KEY' => $this->authKey,
                'message' => $message,
                'senderId' => $this->senderId,
                'routeId' => $routeId,
                'mobileNos' => $mobileNos,
                'smsContentType' => $smsContentType,
            ];

            // Send request
            $response = Http::timeout(10)->get($this->apiUrl, $params);

            if ($response->successful()) {
                return $response->body();
            }

            // Log non-success HTTP cases
            Log::warning('MSGCLUB SMS - Non-successful request', [
                'status' => $response->status(),
                'body' => $response->body(),
                'mobile' => $mobileNos,
            ]);

            return false;
        } catch (\Throwable $e) {
            // Log exceptional errors
            Log::error('MSGCLUB SMS - Exception', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'mobile' => $mobileNos ?? 'N/A',
            ]);

            return false;
        }
    }

    public function sendOtp($mobile, $otp)
    {
        $message = "Dear customer, your OTP for registration with Shipping Xpress is {$otp}. Please do not share this code with anyone. SHYMNT";

        return $this->sendSms($message, $mobile);
    }

    public function sendTemplate($mobile, $template, array $data = [])
    {
        $message = $template;

        // Replace placeholders in template
        foreach ($data as $key => $value) {
            $message = str_replace("{{$key}}", $value, $message);
        }

        return $this->sendSms($message, $mobile);
    }
}
