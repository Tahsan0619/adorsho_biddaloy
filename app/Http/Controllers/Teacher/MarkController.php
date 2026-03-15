<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Mark, Exam, ExamSchedule, Student};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarkController extends Controller
{
    public function index(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $myClasses = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();

        $exams = Exam::where('status', 'ongoing')
            ->orWhere('status', 'scheduled')
            ->orderByDesc('start_date')
            ->get();

        return view('teacher.mark.index', compact('myClasses', 'exams'));
    }

    public function entry(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $exam = Exam::findOrFail($request->exam_id);
        $schedule = ExamSchedule::where('exam_id', $exam->id)
            ->where('subject_id', $request->subject_id)
            ->first();

        $students = Student::where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->where('status', 'active')
            ->orderBy('roll_number')
            ->get();

        // Existing marks
        $existingMarks = Mark::where('exam_id', $exam->id)
            ->where('subject_id', $request->subject_id)
            ->pluck('marks_obtained', 'student_id');

        return view('teacher.mark.entry', compact('exam', 'schedule', 'students', 'existingMarks', 'request'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
            'marks.*.student_id' => 'required|exists:students,id',
            'marks.*.marks_obtained' => 'required|numeric|min:0',
        ]);

        $exam = Exam::findOrFail($request->exam_id);
        $schedule = ExamSchedule::where('exam_id', $exam->id)
            ->where('subject_id', $request->subject_id)
            ->first();

        foreach ($request->marks as $entry) {
            Mark::updateOrCreate(
                [
                    'exam_id' => $request->exam_id,
                    'student_id' => $entry['student_id'],
                    'subject_id' => $request->subject_id,
                ],
                [
                    'marks_obtained' => $entry['marks_obtained'],
                    'full_marks' => $schedule->full_marks ?? 100,
                    'pass_marks' => $schedule->pass_marks ?? 33,
                ]
            );
        }

        return redirect()->route('teacher.marks.index')->with('success', 'Marks saved.');
    }
}
