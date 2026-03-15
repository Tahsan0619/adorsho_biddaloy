<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Routine};
use Illuminate\Support\Facades\Auth;

class RoutineController extends Controller
{
    public function index()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $routines = Routine::where('teacher_id', $teacher->id)
            ->with('classRoom', 'section', 'subject')
            ->orderByRaw("FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday')")
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return view('teacher.routine.index', compact('routines'));
    }
}
