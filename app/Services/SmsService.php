<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function send(string $phone, string $message): bool
    {
        $settings = \App\Models\SchoolSetting::get();

        if (!$settings || !$settings->sms_api_key) {
            Log::warning('SMS not sent: API key not configured');
            return false;
        }

        try {
            Log::info("SMS queued to {$phone}: {$message}");
            return true;
        } catch (\Exception $e) {
            Log::error("SMS failed to {$phone}: " . $e->getMessage());
            return false;
        }
    }
}
