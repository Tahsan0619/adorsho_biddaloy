<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{OnlineExam, OnlineExamQuestion, OnlineExamAttempt, Subject, ClassRoom, AcademicYear};
use Illuminate\Http\Request;

class OnlineExamController extends Controller
{
    public function index()
    {
        $exams = OnlineExam::with('subject', 'classRoom')->withCount('questions', 'attempts')->latest()->paginate(20);
        return view('admin.online-exam.index', compact('exams'));
    }

    public function create()
    {
        $classes = ClassRoom::with('sections', 'subjects')->orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.online-exam.create', compact('classes', 'subjects', 'academicYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'total_marks' => 'required|numeric|min:1',
            'pass_marks' => 'required|numeric|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'instructions' => 'nullable|string',
            'shuffle_questions' => 'nullable|boolean',
            'shuffle_options' => 'nullable|boolean',
            'show_result_immediately' => 'nullable|boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'draft';
        $exam = OnlineExam::create($validated);

        return redirect()->route('admin.online-exams.show', $exam)->with('success', 'Online exam created. Add questions now.');
    }

    public function questions(OnlineExam $onlineExam)
    {
        $onlineExam->load('questions');
        return view('admin.online-exam.show', compact('onlineExam'));
    }

    public function storeQuestion(Request $request, OnlineExam $onlineExam)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'option_a' => 'required|string|max:500',
            'option_b' => 'required|string|max:500',
            'option_c' => 'required|string|max:500',
            'option_d' => 'required|string|max:500',
            'correct_option' => 'required|in:a,b,c,d',
            'marks' => 'nullable|numeric|min:0.5',
            'explanation' => 'nullable|string',
        ]);

        $validated['exam_id'] = $onlineExam->id;
        $validated['sort_order'] = $onlineExam->questions()->count() + 1;
        OnlineExamQuestion::create($validated);

        return redirect()->route('admin.online-exams.show', $onlineExam)->with('success', 'Question added.');
    }

    public function publish(OnlineExam $onlineExam)
    {
        $onlineExam->update(['status' => 'published']);
        return redirect()->route('admin.online-exams.index')->with('success', 'Exam published.');
    }

    public function results(OnlineExam $onlineExam)
    {
        $attempts = OnlineExamAttempt::where('exam_id', $onlineExam->id)
            ->with('student')
            ->orderByDesc('obtained_marks')
            ->get();
        return view('admin.online-exam.results', compact('onlineExam', 'attempts'));
    }

    public function destroyQuestion(OnlineExamQuestion $question)
    {
        $examId = $question->exam_id;
        $question->delete();
        return redirect()->route('admin.online-exams.show', $examId)->with('success', 'Question removed.');
    }

    public function edit(OnlineExam $exam)
    {
        $classes = ClassRoom::with('sections', 'subjects')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.online-exam.edit', compact('exam', 'classes', 'academicYears'));
    }

    public function update(Request $request, OnlineExam $exam)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'total_marks' => 'required|numeric|min:1',
            'pass_marks' => 'required|numeric|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'instructions' => 'nullable|string',
        ]);

        $exam->update($validated);
        return redirect()->route('admin.online-exams.show', $exam)->with('success', 'Exam updated.');
    }

    public function destroy(OnlineExam $exam)
    {
        $exam->questions()->delete();
        $exam->delete();
        return redirect()->route('admin.online-exams.index')->with('success', 'Exam deleted.');
    }
}
