<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Attendance, Student, Routine};
use Illuminate\Http\Request;

class TeacherApiController extends Controller
{
    public function classes(Request $request)
    {
        $teacher = Teacher::where('user_id', $request->user()->id)->firstOrFail();
        $assignments = $teacher->assignments()->with('classRoom', 'section', 'subject')->get();
        return response()->json($assignments);
    }

    public function storeAttendance(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'required|exists:sections,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,leave',
        ]);

        foreach ($request->attendance as $entry) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $entry['student_id'],
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                    'date' => $request->date,
                ],
                ['status' => $entry['status']]
            );
        }

        return response()->json(['message' => 'Attendance saved.']);
    }

    public function routine(Request $request)
    {
        $teacher = Teacher::where('user_id', $request->user()->id)->firstOrFail();

        $routines = Routine::where('teacher_id', $teacher->id)
            ->with('classRoom', 'section', 'subject')
            ->orderByRaw("FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday')")
            ->orderBy('start_time')
            ->get();

        return response()->json($routines);
    }
}
