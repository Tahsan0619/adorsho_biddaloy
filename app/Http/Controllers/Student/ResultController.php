<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, Result, Mark};
use App\Services\PdfService;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    protected PdfService $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        $results = Result::where('student_id', $student->id)
            ->with('exam.examType', 'exam.academicYear')
            ->orderByDesc('created_at')
            ->get();

        return view('student.result.index', compact('results', 'student'));
    }

    public function show(Result $result)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        abort_unless($result->student_id === $student->id, 403);

        $marks = Mark::where('exam_id', $result->exam_id)
            ->where('student_id', $student->id)
            ->with('subject')
            ->get();

        $result->load('exam.examType');
        return view('student.result.show', compact('result', 'marks', 'student'));
    }

    public function downloadMarksheet(Result $result)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        abort_unless($result->student_id === $student->id, 403);

        $marks = Mark::where('exam_id', $result->exam_id)
            ->where('student_id', $student->id)
            ->with('subject')
            ->get();

        $result->load('exam.examType', 'exam.academicYear');

        $pdf = $this->pdfService->generateMarksheet($student, $result, $marks);
        return $pdf->download("marksheet-{$student->student_id}.pdf");
    }
}
