<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\SchoolSetting;

class PdfService
{
    public function generateMarksheet($student, $exam, $marks, $result)
    {
        $settings = SchoolSetting::get();
        $pdf = Pdf::loadView('pdf.marksheet', compact('student', 'exam', 'marks', 'result', 'settings'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf;
    }

    public function generateCertificate($certificate, $student)
    {
        $settings = SchoolSetting::get();
        $pdf = Pdf::loadView('pdf.certificate', compact('certificate', 'student', 'settings'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf;
    }

    public function generateIdCard($person, $type = 'student')
    {
        $settings = SchoolSetting::get();
        $pdf = Pdf::loadView("pdf.id-card-{$type}", compact('person', 'settings'));
        $pdf->setPaper([0, 0, 243, 153], 'landscape');
        return $pdf;
    }

    public function generateFeeReceipt($payment, $invoice)
    {
        $settings = SchoolSetting::get();
        $pdf = Pdf::loadView('pdf.fee-receipt', compact('payment', 'invoice', 'settings'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf;
    }

    public function generatePayslip($payroll, $teacher)
    {
        $settings = SchoolSetting::get();
        $pdf = Pdf::loadView('pdf.payslip', compact('payroll', 'teacher', 'settings'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf;
    }
}
