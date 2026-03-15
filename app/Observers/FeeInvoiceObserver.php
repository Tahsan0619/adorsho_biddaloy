<?php

namespace App\Observers;

use App\Models\FeeInvoice;
use App\Jobs\SendSmsJob;

class FeeInvoiceObserver
{
    public function created(FeeInvoice $invoice): void
    {
        // Send SMS notification to guardian when fee invoice is generated
        $student = $invoice->student;
        if ($student && $student->guardian && $student->guardian->phone) {
            $message = "প্রিয় অভিভাবক, আপনার সন্তান {$student->user->name} এর জন্য ৳{$invoice->amount} টাকার ফি ইনভয়েস তৈরি হয়েছে। সর্বশেষ পরিশোধের তারিখ: " . date('d/m/Y', strtotime($invoice->due_date));
            SendSmsJob::dispatch($student->guardian->phone, $message);
        }
    }
}
