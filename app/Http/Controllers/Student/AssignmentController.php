<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, Assignment, AssignmentSubmission};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $assignments = Assignment::where('class_id', $student->class_id)
            ->where(function ($q) use ($student) {
                $q->whereNull('section_id')->orWhere('section_id', $student->section_id);
            })
            ->with('subject')
            ->withCount(['submissions as submitted' => fn($q) => $q->where('student_id', $student->id)])
            ->latest()
            ->paginate(15);

        return view('student.assignment.index', compact('assignments'));
    }

    public function show(Assignment $assignment)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();
        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        return view('student.assignment.show', compact('assignment', 'submission'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'note' => 'nullable|string|max:500',
        ]);

        $existing = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            return back()->withErrors(['file' => 'Already submitted.']);
        }

        if (now()->gt($assignment->due_date)) {
            return back()->withErrors(['file' => 'Submission deadline has passed.']);
        }

        $filePath = $request->file('file')->store('submissions', 'public');

        AssignmentSubmission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'submission_file' => $filePath,
            'submission_text' => $request->note,
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.assignments.index')->with('success', 'Assignment submitted.');
    }
}
