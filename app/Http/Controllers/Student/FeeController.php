<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, FeeInvoice};
use App\Services\PdfService;
use Illuminate\Support\Facades\Auth;

class FeeController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $invoices = FeeInvoice::where('student_id', $student->id)
            ->with('feeCategory', 'payments')
            ->orderByDesc('created_at')
            ->paginate(15);

        $totalDue = FeeInvoice::where('student_id', $student->id)
            ->whereIn('status', ['unpaid', 'partial'])
            ->sum('total_payable');

        return view('student.fee.index', compact('invoices', 'totalDue'));
    }

    public function show(FeeInvoice $invoice)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        abort_unless($invoice->student_id === $student->id, 403);

        $invoice->load('feeCategory', 'payments');
        return view('student.fee.show', compact('invoice'));
    }

    public function receipt(FeeInvoice $invoice)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        abort_unless($invoice->student_id === $student->id, 403);

        $invoice->load('student.classRoom', 'feeCategory', 'payments');
        $pdf = app(PdfService::class)->generateFeeReceipt($invoice);
        return $pdf->download('fee-receipt-' . $invoice->invoice_number . '.pdf');
    }
}
