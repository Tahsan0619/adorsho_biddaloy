<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ClassRoom, Section, Subject, AcademicYear};
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::with('sections')->withCount('students', 'subjects')->orderBy('numeric_level')->get();
        return view('admin.class.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'numeric_level' => 'required|integer|min:1|max:14',
            'description' => 'nullable|string',
        ]);

        ClassRoom::create($validated);
        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function update(Request $request, ClassRoom $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'numeric_level' => 'required|integer|min:1|max:14',
        ]);

        $class->update($validated);
        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }

    public function storeSection(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'name' => 'required|string|max:20',
            'capacity' => 'nullable|integer|min:1|max:100',
        ]);

        Section::create($validated);
        return redirect()->route('admin.classes.index')->with('success', 'Section added successfully.');
    }

    public function destroySection(Section $section)
    {
        $section->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Section deleted.');
    }

    public function subjects()
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $subjects = Subject::with('classRoom')->orderBy('class_id')->orderBy('sort_order')->get();
        return view('admin.class.subjects', compact('classes', 'subjects'));
    }

    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:20|unique:subjects,code',
            'class_id' => 'required|exists:class_rooms,id',
            'full_marks' => 'nullable|numeric|min:1',
            'pass_marks' => 'nullable|numeric|min:0',
            'is_optional' => 'nullable|boolean',
        ]);

        Subject::create($validated);
        return redirect()->route('admin.subjects.index')->with('success', 'Subject added successfully.');
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'full_marks' => 'nullable|numeric|min:1',
            'pass_marks' => 'nullable|numeric|min:0',
            'is_optional' => 'nullable|boolean',
        ]);

        $subject->update($validated);
        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroySubject(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted.');
    }

    public function academicYears()
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.class.years', compact('years'));
    }

    public function storeAcademicYear(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_current'])) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }

        AcademicYear::create($validated);
        return redirect()->route('admin.academic-years.index')->with('success', 'Academic year created.');
    }

    public function setCurrentYear(AcademicYear $year)
    {
        AcademicYear::where('is_current', true)->update(['is_current' => false]);
        $year->update(['is_current' => true]);
        return redirect()->route('admin.academic-years.index')->with('success', 'Current year updated.');
    }

    public function destroyAcademicYear(AcademicYear $academicYear)
    {
        $academicYear->delete();
        return redirect()->route('admin.academic-years.index')->with('success', 'Academic year deleted.');
    }

    public function storeClassSubject(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $class = ClassRoom::findOrFail($request->class_id);
        $class->subjects()->syncWithoutDetaching([$request->subject_id]);
        return back()->with('success', 'Subject assigned to class.');
    }

    public function destroyClassSubject(ClassRoom $classRoom, Subject $subject)
    {
        $classRoom->subjects()->detach($subject->id);
        return back()->with('success', 'Subject removed from class.');
    }

    public function getSections(ClassRoom $classRoom)
    {
        return response()->json($classRoom->sections);
    }

    public function getSubjects(ClassRoom $classRoom)
    {
        return response()->json($classRoom->subjects);
    }
}
