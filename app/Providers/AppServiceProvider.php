<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Student;
use App\Models\FeeInvoice;
use App\Models\Admission;
use App\Models\ContactMessage;
use App\Observers\StudentObserver;
use App\Observers\FeeInvoiceObserver;
use App\Observers\AdmissionObserver;
use App\Observers\ContactMessageObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Student::observe(StudentObserver::class);
        FeeInvoice::observe(FeeInvoiceObserver::class);
        Admission::observe(AdmissionObserver::class);
        ContactMessage::observe(ContactMessageObserver::class);
    }
}
