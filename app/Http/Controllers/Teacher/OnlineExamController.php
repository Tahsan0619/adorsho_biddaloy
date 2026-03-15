<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, OnlineExam, OnlineExamQuestion, OnlineExamAttempt};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnlineExamController extends Controller
{
    public function index()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $exams = OnlineExam::where('created_by', Auth::id())
            ->withCount('questions', 'attempts')
            ->latest()
            ->paginate(15);

        $myClasses = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();

        return view('teacher.online-exam.index', compact('exams', 'myClasses'));
    }

    public function create()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $assignments = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();
        return view('teacher.online-exam.create', compact('assignments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'total_marks' => 'required|integer|min:1',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'instructions' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $exam = OnlineExam::create($validated);

        return redirect()->route('teacher.online-exams.questions', $exam)->with('success', 'Exam created. Add questions.');
    }

    public function questions(OnlineExam $exam)
    {
        abort_unless($exam->created_by === Auth::id(), 403);
        $questions = $exam->questions()->orderBy('id')->get();
        return view('teacher.online-exam.questions', compact('exam', 'questions'));
    }

    public function storeQuestion(Request $request, OnlineExam $exam)
    {
        abort_unless($exam->created_by === Auth::id(), 403);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'option_a' => 'required|string|max:500',
            'option_b' => 'required|string|max:500',
            'option_c' => 'required|string|max:500',
            'option_d' => 'required|string|max:500',
            'correct_option' => 'required|in:a,b,c,d',
            'marks' => 'required|integer|min:1',
        ]);

        $exam->questions()->create($validated);
        return back()->with('success', 'Question added.');
    }

    public function results(OnlineExam $exam)
    {
        abort_unless($exam->created_by === Auth::id(), 403);
        $attempts = $exam->attempts()->with('student')->orderByDesc('obtained_marks')->get();
        return view('teacher.online-exam.results', compact('exam', 'attempts'));
    }
}
