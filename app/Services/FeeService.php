<?php

namespace App\Services;

use App\Models\FeeInvoice;
use App\Models\FeeStructure;
use App\Models\Student;
use Carbon\Carbon;

class FeeService
{
    public function generateInvoice(Student $student, FeeStructure $structure, ?string $monthYear = null): FeeInvoice
    {
        $monthYear = $monthYear ?? Carbon::now()->format('Y-m');
        $invoiceNumber = 'INV-' . date('Y-m') . '-' . str_pad(FeeInvoice::count() + 1, 6, '0', STR_PAD_LEFT);

        $dueDate = Carbon::createFromFormat('Y-m', $monthYear)->day($structure->due_date_day);

        return FeeInvoice::create([
            'invoice_number' => $invoiceNumber,
            'student_id' => $student->id,
            'fee_structure_id' => $structure->id,
            'month_year' => $monthYear,
            'amount' => $structure->amount,
            'discount' => 0,
            'fine' => 0,
            'total_payable' => $structure->amount,
            'due_date' => $dueDate,
            'status' => 'unpaid',
        ]);
    }

    public function calculateFine(FeeInvoice $invoice): float
    {
        if ($invoice->due_date >= now()) {
            return 0;
        }

        $daysLate = $invoice->due_date->diffInDays(now());
        $finePerDay = $invoice->feeStructure->late_fine_per_day ?? 0;

        return round($daysLate * $finePerDay, 2);
    }
}
