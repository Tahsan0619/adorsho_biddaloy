<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Attendance, TeacherAttendance, Exam, Assignment, Routine};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $assignedClasses = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();
        $totalStudents = 0;
        foreach ($assignedClasses as $a) {
            $totalStudents += \App\Models\Student::where('class_id', $a->class_id)
                ->where('section_id', $a->section_id)->where('status', 'active')->count();
        }

        $upcomingExams = Exam::whereIn('class_id', $assignedClasses->pluck('class_id'))
            ->where('start_date', '>=', now())->orderBy('start_date')->limit(5)->get();

        $pendingAssignments = Assignment::where('teacher_id', $teacher->id)
            ->where('due_date', '>=', now())->count();

        $todayRoutine = Routine::where('teacher_id', $teacher->id)
            ->where('day_of_week', now()->format('l'))
            ->orderBy('start_time')
            ->with('classRoom', 'section', 'subject')
            ->get();

        $myAttendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get();

        return view('teacher.dashboard', compact(
            'teacher', 'assignedClasses', 'totalStudents', 'upcomingExams',
            'pendingAssignments', 'todayRoutine', 'myAttendance'
        ));
    }
}
