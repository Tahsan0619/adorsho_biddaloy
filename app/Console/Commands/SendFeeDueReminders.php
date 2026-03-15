<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FeeInvoice;
use App\Jobs\SendSmsJob;

class SendFeeDueReminders extends Command
{
    protected $signature = 'fees:send-due-reminders';
    protected $description = 'Send SMS reminders for fees due within 3 days';

    public function handle(): int
    {
        $invoices = FeeInvoice::where('status', 'unpaid')
            ->whereBetween('due_date', [now(), now()->addDays(3)])
            ->with(['student.user', 'student.guardian.user'])
            ->get();

        $count = 0;
        foreach ($invoices as $invoice) {
            $guardian = $invoice->student->guardian ?? null;
            if ($guardian && $guardian->phone) {
                $message = "প্রিয় অভিভাবক, {$invoice->student->user->name} এর ৳{$invoice->total_payable} টাকার ফি পরিশোধের সর্বশেষ তারিখ " . date('d/m/Y', strtotime($invoice->due_date)) . "। — আদর্শ মাধ্যমিক বিদ্যালয়";
                SendSmsJob::dispatch($guardian->phone, $message);
                $count++;
            }
        }

        $this->info("Sent {$count} fee due reminders.");
        return self::SUCCESS;
    }
}
