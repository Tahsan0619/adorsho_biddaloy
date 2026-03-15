<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Routine, ClassRoom, Section, Subject, Teacher, AcademicYear};
use Illuminate\Http\Request;

class RoutineController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassRoom::with('sections')->get();
        $selectedClass = $request->input('class_id');
        $selectedSection = $request->input('section_id');

        $routines = collect();
        if ($selectedClass && $selectedSection) {
            $routines = Routine::with('subject', 'teacher')
                ->where('class_id', $selectedClass)
                ->where('section_id', $selectedSection)
                ->orderByRaw("FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday')")
                ->orderBy('start_time')
                ->get()
                ->groupBy('day_of_week');
        }

        return view('admin.routine.index', compact('classes', 'routines', 'selectedClass', 'selectedSection'));
    }

    public function create(Request $request)
    {
        $classes = ClassRoom::with('sections')->get();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('admin.routine.create', compact('classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:20',
        ]);

        // Check for time conflicts
        $conflict = Routine::where('class_id', $validated['class_id'])
            ->where('section_id', $validated['section_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                  ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'Time slot conflicts with existing routine.'])->withInput();
        }

        // Check teacher availability
        $teacherConflict = Routine::where('teacher_id', $validated['teacher_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                  ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($teacherConflict) {
            return back()->withErrors(['teacher_id' => 'Teacher has a schedule conflict at this time.'])->withInput();
        }

        Routine::create($validated);
        return redirect()->route('admin.routine.index', [
            'class_id' => $validated['class_id'],
            'section_id' => $validated['section_id'],
        ])->with('success', 'Period added to routine.');
    }

    public function destroy(Routine $routine)
    {
        $classId = $routine->class_id;
        $sectionId = $routine->section_id;
        $routine->delete();

        return redirect()->route('admin.routine.index', [
            'class_id' => $classId,
            'section_id' => $sectionId,
        ])->with('success', 'Period removed.');
    }
}
