<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{DisciplineRecord, Student};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisciplineController extends Controller
{
    public function index(Request $request)
    {
        $query = DisciplineRecord::with('student', 'recordedBy');

        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('student_id')) $query->where('student_id', $request->student_id);

        $records = $query->latest('incident_date')->paginate(15);
        return view('admin.discipline.index', compact('records'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->get();
        return view('admin.discipline.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:warning,suspension,expulsion,reward,appreciation',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'incident_date' => 'required|date',
            'action_taken' => 'nullable|string|max:500',
        ]);

        $validated['recorded_by'] = Auth::id();
        DisciplineRecord::create($validated);

        return redirect()->route('admin.discipline.index')->with('success', 'Record added.');
    }

    public function show(DisciplineRecord $record)
    {
        $record->load('student', 'recordedBy');
        return view('admin.discipline.show', compact('record'));
    }

    public function destroy(DisciplineRecord $record)
    {
        $record->delete();
        return redirect()->route('admin.discipline.index')->with('success', 'Record deleted.');
    }
}
