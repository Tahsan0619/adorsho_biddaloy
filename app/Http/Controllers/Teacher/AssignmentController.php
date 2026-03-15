<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Assignment, AssignmentSubmission};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};

class AssignmentController extends Controller
{
    public function index()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $assignments = Assignment::where('teacher_id', $teacher->id)
            ->withCount('submissions')
            ->latest()
            ->paginate(15);

        $myClasses = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();

        return view('teacher.assignment.index', compact('assignments', 'myClasses'));
    }

    public function create()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $assignments = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();
        return view('teacher.assignment.create', compact('assignments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'due_date' => 'required|date|after:today',
            'total_marks' => 'required|integer|min:1',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_attachment'] = $request->file('file')->store('assignments', 'public');
        }

        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $validated['teacher_id'] = $teacher->id;
        Assignment::create($validated);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created.');
    }

    public function submissions(Assignment $assignment)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        abort_unless($assignment->teacher_id === $teacher->id, 403);
        $submissions = $assignment->submissions()->with('student')->paginate(20);
        return view('teacher.assignment.submissions', compact('assignment', 'submissions'));
    }

    public function grade(Request $request, AssignmentSubmission $submission)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        abort_unless($submission->assignment->teacher_id === $teacher->id, 403);

        $request->validate([
            'marks_obtained' => 'required|numeric|min:0|max:' . $submission->assignment->total_marks,
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'marks_obtained' => $request->marks_obtained,
            'feedback' => $request->feedback,
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Graded.');
    }

    public function destroy(Assignment $assignment)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        abort_unless($assignment->teacher_id === $teacher->id, 403);
        if ($assignment->file_attachment) Storage::disk('public')->delete($assignment->file_attachment);
        $assignment->delete();
        return redirect()->route('teacher.assignments.index')->with('success', 'Deleted.');
    }
}
