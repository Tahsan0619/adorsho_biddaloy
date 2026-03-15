<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\{Guardian, Student, Result, Mark, Attendance, FeeInvoice};
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildController extends Controller
{
    protected PdfService $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function results(Student $student)
    {
        $this->authorizeGuardian($student);

        $results = Result::where('student_id', $student->id)
            ->with('exam.examType', 'exam.academicYear')
            ->orderByDesc('created_at')
            ->get();

        return view('guardian.child.results', compact('student', 'results'));
    }

    public function marksheet(Student $student, Result $result)
    {
        $this->authorizeGuardian($student);
        abort_unless($result->student_id === $student->id, 403);

        $marks = Mark::where('exam_id', $result->exam_id)
            ->where('student_id', $student->id)
            ->with('subject')->get();

        $result->load('exam.examType', 'exam.academicYear');
        return view('guardian.child.marksheet', compact('student', 'result', 'marks'));
    }

    public function downloadMarksheet(Student $student, Result $result)
    {
        $this->authorizeGuardian($student);
        abort_unless($result->student_id === $student->id, 403);

        $marks = Mark::where('exam_id', $result->exam_id)
            ->where('student_id', $student->id)
            ->with('subject')->get();

        $result->load('exam.examType', 'exam.academicYear');
        $pdf = $this->pdfService->generateMarksheet($student, $result, $marks);
        return $pdf->download("marksheet-{$student->student_id}.pdf");
    }

    public function attendance(Request $request, Student $student)
    {
        $this->authorizeGuardian($student);

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $records = Attendance::where('student_id', $student->id)
            ->whereMonth('date', $month)->whereYear('date', $year)
            ->orderBy('date')->get();

        $stats = [
            'present' => $records->where('status', 'present')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'late' => $records->where('status', 'late')->count(),
            'total' => $records->count(),
        ];
        $stats['percentage'] = $stats['total'] > 0 ? round(($stats['present'] / $stats['total']) * 100, 1) : 0;

        return view('guardian.child.attendance', compact('student', 'records', 'stats', 'month', 'year'));
    }

    public function fees(Student $student)
    {
        $this->authorizeGuardian($student);

        $invoices = FeeInvoice::where('student_id', $student->id)
            ->with('feeCategory', 'payments')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('guardian.child.fees', compact('student', 'invoices'));
    }

    protected function authorizeGuardian(Student $student): void
    {
        $guardian = Guardian::where('user_id', Auth::id())->firstOrFail();
        abort_unless($student->guardian_id === $guardian->id, 403);
    }
}
