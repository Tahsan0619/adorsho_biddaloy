<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, Routine};
use Illuminate\Support\Facades\Auth;

class RoutineController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $routines = Routine::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->with('subject', 'teacher')
            ->orderByRaw("FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday')")
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return view('student.routine.index', compact('routines'));
    }
}
