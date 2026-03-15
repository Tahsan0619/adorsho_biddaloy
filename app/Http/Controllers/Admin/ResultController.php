<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Result, Exam, Mark, Student, AcademicYear};
use App\Services\{GradeCalculatorService, GpaCalculatorService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function __construct(
        protected GradeCalculatorService $gradeCalculator,
        protected GpaCalculatorService $gpaCalculator
    ) {}

    public function index()
    {
        $exams = Exam::with('examType', 'classRoom', 'academicYear')
            ->whereIn('status', ['completed', 'results_published'])
            ->latest()
            ->paginate(20);
        return view('admin.result.index', compact('exams'));
    }

    public function review(Exam $exam)
    {
        $marks = Mark::where('exam_id', $exam->id)
            ->with('student', 'subject', 'teacher')
            ->orderBy('student_id')
            ->get()
            ->groupBy('student_id');

        $results = Result::where('exam_id', $exam->id)->get()->keyBy('student_id');

        return view('admin.result.review', compact('exam', 'marks', 'results'));
    }

    public function generate(Exam $exam)
    {
        $studentIds = Mark::where('exam_id', $exam->id)->distinct()->pluck('student_id');
        $subjects = $exam->classRoom->subjects;

        DB::transaction(function () use ($exam, $studentIds, $subjects) {
            $allResults = [];

            foreach ($studentIds as $studentId) {
                $studentMarks = Mark::where('exam_id', $exam->id)
                    ->where('student_id', $studentId)
                    ->get();

                $totalMarks = $subjects->sum('full_marks');
                $obtainedMarks = $studentMarks->sum('marks_obtained');
                $percentages = [];

                foreach ($studentMarks as $mark) {
                    $subject = $subjects->find($mark->subject_id);
                    if ($subject && $subject->full_marks > 0) {
                        $percentages[] = ($mark->marks_obtained / $subject->full_marks) * 100;
                    }
                }

                $gpa = count($percentages) > 0 ? $this->gpaCalculator->calculate($percentages) : 0;
                $hasFailed = count($percentages) > 0 ? $this->gpaCalculator->hasFailed($percentages) : true;
                $grade = count($percentages) > 0 ? $this->gradeCalculator->getGrade(($obtainedMarks / $totalMarks) * 100) : 'F';

                $allResults[] = [
                    'student_id' => $studentId,
                    'exam_id' => $exam->id,
                    'academic_year_id' => $exam->academic_year_id,
                    'total_marks' => $totalMarks,
                    'obtained_marks' => $obtainedMarks,
                    'gpa' => $gpa,
                    'grade' => $grade,
                    'is_passed' => !$hasFailed,
                ];
            }

            usort($allResults, fn($a, $b) => $b['obtained_marks'] <=> $a['obtained_marks']);

            foreach ($allResults as $i => &$result) {
                $result['position'] = $i + 1;
            }

            foreach ($allResults as $result) {
                Result::updateOrCreate(
                    ['student_id' => $result['student_id'], 'exam_id' => $result['exam_id']],
                    $result
                );
            }

            $exam->update(['status' => 'completed']);
        });

        return redirect()->route('admin.results.review', $exam)->with('success', 'Results generated successfully.');
    }

    public function publish(Exam $exam)
    {
        Result::where('exam_id', $exam->id)->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        $exam->update(['status' => 'results_published']);

        return redirect()->route('admin.results.review', $exam)->with('success', 'Results published successfully.');
    }

    public function marksheet(Student $student, Exam $exam)
    {
        $marks = Mark::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->with('subject')
            ->get();

        $result = Result::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        $student->load('classRoom', 'section');

        return view('admin.result.marksheet', compact('student', 'exam', 'marks', 'result'));
    }

    public function downloadMarksheet(Student $student, Exam $exam)
    {
        $marks = Mark::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->with('subject')
            ->get();

        $result = Result::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        $student->load('classRoom', 'section');

        $pdf = app(\App\Services\PdfService::class)->generateMarksheet($student, $exam, $marks, $result);
        return $pdf->download("marksheet-{$student->student_id}-{$exam->id}.pdf");
    }
}
