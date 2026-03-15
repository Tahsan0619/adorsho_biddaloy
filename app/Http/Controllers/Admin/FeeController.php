<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{FeeCategory, FeeStructure, FeeInvoice, FeePayment, Student, ClassRoom, AcademicYear};
use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeeController extends Controller
{
    public function __construct(protected FeeService $feeService) {}

    public function categories()
    {
        $categories = FeeCategory::all();
        return view('admin.fee.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_recurring' => 'nullable|boolean',
            'frequency' => 'required|in:monthly,quarterly,yearly,one_time',
        ]);
        FeeCategory::create($validated);
        return redirect()->route('admin.fees.categories')->with('success', 'Fee category created.');
    }

    public function structures()
    {
        $structures = FeeStructure::with('category', 'classRoom', 'academicYear')->paginate(20);
        $categories = FeeCategory::all();
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.fee.structures', compact('structures', 'categories', 'classes', 'academicYears'));
    }

    public function storeStructure(Request $request)
    {
        $validated = $request->validate([
            'fee_category_id' => 'required|exists:fee_categories,id',
            'class_id' => 'required|exists:class_rooms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'amount' => 'required|numeric|min:0',
            'due_date_day' => 'nullable|integer|min:1|max:28',
            'late_fine_per_day' => 'nullable|numeric|min:0',
        ]);
        FeeStructure::create($validated);
        return redirect()->route('admin.fees.structures')->with('success', 'Fee structure created.');
    }

    public function generateInvoices(Request $request)
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $structures = FeeStructure::with('category', 'classRoom')->get();

        if ($request->isMethod('post')) {
            $request->validate([
                'fee_structure_id' => 'required|exists:fee_structures,id',
                'month_year' => 'required|string',
                'class_id' => 'required|exists:class_rooms,id',
            ]);

            $structure = FeeStructure::find($request->fee_structure_id);
            $students = Student::where('class_id', $request->class_id)->where('status', 'active')->get();

            DB::transaction(function () use ($students, $structure, $request) {
                foreach ($students as $student) {
                    $exists = FeeInvoice::where('student_id', $student->id)
                        ->where('fee_structure_id', $structure->id)
                        ->where('month_year', $request->month_year)
                        ->exists();

                    if (!$exists) {
                        $this->feeService->generateInvoice($student, $structure, $request->month_year);
                    }
                }
            });

            return redirect()->route('admin.fees.invoices')->with('success', 'Invoices generated successfully.');
        }

        return view('admin.fee.generate-invoices', compact('classes', 'structures'));
    }

    public function invoices(Request $request)
    {
        $query = FeeInvoice::with('student', 'feeStructure.category');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('class_id')) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $request->class_id));
        }

        $invoices = $query->latest()->paginate(20);
        $classes = ClassRoom::orderBy('numeric_level')->get();
        return view('admin.fee.invoices', compact('invoices', 'classes'));
    }

    public function collectPayment(FeeInvoice $invoice)
    {
        $invoice->load('student', 'feeStructure.category', 'payments');
        $fine = $this->feeService->calculateFine($invoice);
        return view('admin.fee.collect-payment', compact('invoice', 'fine'));
    }

    public function storePayment(Request $request, FeeInvoice $invoice)
    {
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bkash,nagad,bank_transfer,cheque',
            'transaction_id' => 'nullable|string|max:100',
            'remarks' => 'nullable|string',
        ]);

        $receiptNumber = 'RCP-' . date('Y') . '-' . str_pad(FeePayment::count() + 1, 6, '0', STR_PAD_LEFT);

        FeePayment::create([
            'invoice_id' => $invoice->id,
            'receipt_number' => $receiptNumber,
            'amount_paid' => $validated['amount_paid'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['transaction_id'],
            'paid_date' => now(),
            'collected_by' => auth()->id(),
            'remarks' => $validated['remarks'],
        ]);

        $totalPaid = $invoice->totalPaid();
        if ($totalPaid >= $invoice->total_payable) {
            $invoice->update(['status' => 'paid']);
        } else {
            $invoice->update(['status' => 'partial']);
        }

        return redirect()->route('admin.fees.invoices')->with('success', 'Payment recorded. Receipt: ' . $receiptNumber);
    }

    public function feeReports(Request $request)
    {
        $monthlyCollection = FeePayment::selectRaw("DATE_FORMAT(paid_date, '%Y-%m') as month, SUM(amount_paid) as total")
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(12)
            ->get();

        $unpaidInvoices = FeeInvoice::where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->with('student.classRoom')
            ->orderBy('due_date')
            ->paginate(20);

        return view('admin.fee.reports', compact('monthlyCollection', 'unpaidInvoices'));
    }
}
