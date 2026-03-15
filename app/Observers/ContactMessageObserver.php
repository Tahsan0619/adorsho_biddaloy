<?php

namespace App\Observers;

use App\Models\ContactMessage;
use App\Jobs\SendEmailJob;
use App\Models\SchoolSetting;

class ContactMessageObserver
{
    public function created(ContactMessage $message): void
    {
        // Send notification to school admin email
        $settings = SchoolSetting::first();
        if ($settings && $settings->email) {
            $body = "New Contact Message Received\n\nFrom: {$message->name}\nEmail: {$message->email}\nPhone: {$message->phone}\nSubject: {$message->subject}\n\nMessage:\n{$message->message}";
            SendEmailJob::dispatch($settings->email, "Contact Form: {$message->subject}", $body);
        }
    }
}
