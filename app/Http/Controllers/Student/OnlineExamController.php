<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, OnlineExam, OnlineExamAttempt, OnlineExamQuestion};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnlineExamController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $exams = OnlineExam::where('class_id', $student->class_id)
            ->where(function ($q) use ($student) {
                $q->whereNull('section_id')->orWhere('section_id', $student->section_id);
            })
            ->where('status', 'ongoing')
            ->withCount(['attempts as attempted' => fn($q) => $q->where('student_id', $student->id)])
            ->latest()
            ->paginate(15);

        return view('student.online-exam.index', compact('exams'));
    }

    public function take(OnlineExam $exam)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        // Check if already attempted
        $existing = OnlineExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            return redirect()->route('student.online-exams.result', $exam)
                ->with('info', 'You have already taken this exam.');
        }

        // Check time window
        if (now()->lt($exam->start_time) || now()->gt($exam->end_time)) {
            return back()->withErrors(['exam' => 'This exam is not currently available.']);
        }

        $questions = $exam->questions()->inRandomOrder()->get();
        return view('student.online-exam.take', compact('exam', 'questions'));
    }

    public function submit(Request $request, OnlineExam $exam)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $existing = OnlineExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)->first();
        if ($existing) {
            return redirect()->route('student.online-exams.result', $exam);
        }

        $answers = $request->input('answers', []);
        $questions = $exam->questions()->get();

        $obtainedMarks = 0;
        foreach ($questions as $q) {
            if (isset($answers[$q->id]) && $answers[$q->id] === $q->correct_option) {
                $obtainedMarks += $q->marks;
            }
        }

        OnlineExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'answers' => $answers,
            'obtained_marks' => $obtainedMarks,
            'total_marks' => $exam->total_marks,
            'started_at' => $request->input('started_at', now()),
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.online-exams.result', $exam)->with('success', 'Exam submitted.');
    }

    public function result(OnlineExam $exam)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        $attempt = OnlineExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $questions = $exam->questions()->get();
        return view('student.online-exam.result', compact('exam', 'attempt', 'questions'));
    }
}
