<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Exam, ExamType, ExamSchedule, ClassRoom, Subject, AcademicYear};
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function types()
    {
        $examTypes = ExamType::withCount('exams')->orderBy('sort_order')->get();
        return view('admin.exam.types', compact('examTypes'));
    }

    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'short_name' => 'nullable|string|max:20',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        ExamType::create($validated);
        return redirect()->route('admin.exam-types.index')->with('success', 'Exam type created.');
    }

    public function destroyType(ExamType $examType)
    {
        $examType->delete();
        return redirect()->route('admin.exam-types.index')->with('success', 'Exam type deleted.');
    }

    public function create()
    {
        $examTypes = ExamType::orderBy('sort_order')->get();
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.exam.create', compact('examTypes', 'classes', 'academicYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_type_id' => 'required|exists:exam_types,id',
            'class_id' => 'required|exists:class_rooms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'upcoming';

        $exam = Exam::create($validated);
        return redirect()->route('admin.exams.show', $exam)->with('success', 'Exam created. Now add schedules.');
    }

    public function index()
    {
        $exams = Exam::with('examType', 'classRoom', 'academicYear')
            ->latest()
            ->paginate(20);
        return view('admin.exam.index', compact('exams'));
    }

    public function schedules(Exam $exam)
    {
        $exam->load('schedules.subject', 'classRoom');
        $subjects = Subject::where('class_id', $exam->class_id)->orderBy('sort_order')->get();
        return view('admin.exam.show', compact('exam', 'subjects'));
    }

    public function storeSchedule(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        $validated['exam_id'] = $exam->id;
        ExamSchedule::create($validated);

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Schedule added.');
    }

    public function destroySchedule(ExamSchedule $schedule)
    {
        $examId = $schedule->exam_id;
        $schedule->delete();
        return redirect()->route('admin.exams.show', $examId)->with('success', 'Schedule removed.');
    }

    public function updateStatus(Request $request, Exam $exam)
    {
        $request->validate(['status' => 'required|in:upcoming,ongoing,completed,results_published']);
        $exam->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Exam status updated.');
    }
}
