<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Mock SMS sender — logs to storage/logs/sms.log
     * Replace with Twilio/Vonage in production.
     */
    public function send(?string $phone, string $message): void
    {
        if (!$phone) return;

        Log::channel('sms')->info("SMS to {$phone}: {$message}");
    }
}
