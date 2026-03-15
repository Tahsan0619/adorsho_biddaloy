<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, AssignmentSubmission, ClassRoom, Section, Subject, AcademicYear};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with('classRoom', 'section', 'subject', 'teacher');

        if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
        if ($request->filled('subject_id')) $query->where('subject_id', $request->subject_id);

        $assignments = $query->latest()->paginate(15);
        $classes = ClassRoom::all();
        $subjects = Subject::all();

        return view('admin.assignment.index', compact('assignments', 'classes', 'subjects'));
    }

    public function create()
    {
        $classes = ClassRoom::with('sections')->get();
        $subjects = Subject::all();
        return view('admin.assignment.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'due_date' => 'required|date|after:today',
            'total_marks' => 'required|integer|min:1',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_attachment'] = $request->file('file')->store('assignments', 'public');
        }

        Assignment::create($validated);

        return redirect()->route('admin.assignments.index')->with('success', 'Assignment created.');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load('submissions.student');
        return view('admin.assignment.show', compact('assignment'));
    }

    public function submissions(Assignment $assignment)
    {
        $submissions = $assignment->submissions()->with('student')->paginate(20);
        return view('admin.assignment.submissions', compact('assignment', 'submissions'));
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        $request->validate([
            'marks_obtained' => 'required|numeric|min:0|max:' . $submission->assignment->total_marks,
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'marks_obtained' => $request->marks_obtained,
            'feedback' => $request->feedback,
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Submission graded.');
    }

    public function destroy(Assignment $assignment)
    {
        if ($assignment->file_attachment) {
            Storage::disk('public')->delete($assignment->file_attachment);
        }
        $assignment->delete();
        return redirect()->route('admin.assignments.index')->with('success', 'Assignment deleted.');
    }
}
