<?php

namespace App\Observers;

use App\Models\Admission;
use App\Jobs\SendEmailJob;

class AdmissionObserver
{
    public function created(Admission $admission): void
    {
        // Send confirmation email to guardian
        if ($admission->father_email) {
            $message = "Dear {$admission->father_name},\n\nYour admission application for {$admission->student_name} has been submitted successfully.\n\nApplication ID: ADM-{$admission->id}\nApplied Class: {$admission->classRoom->name}\n\nYou will be notified once the application is reviewed.\n\nThank you.";
            SendEmailJob::dispatch($admission->father_email, 'Admission Application Received', $message);
        }
    }

    public function updated(Admission $admission): void
    {
        // Notify when admission status changes
        if ($admission->isDirty('status') && $admission->father_email) {
            $statusText = match ($admission->status) {
                'approved' => 'অনুমোদিত (Approved)',
                'rejected' => 'প্রত্যাখ্যাত (Rejected)',
                default => $admission->status,
            };
            $message = "Dear {$admission->father_name},\n\nThe admission application for {$admission->student_name} has been {$statusText}.\n\nApplication ID: ADM-{$admission->id}\n\nThank you.";
            SendEmailJob::dispatch($admission->father_email, 'Admission Status Updated', $message);
        }
    }
}
