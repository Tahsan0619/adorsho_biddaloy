<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Student, Attendance, Enrollment};
use App\Services\{AttendanceService, SmsService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $myClasses = $teacher->assignments()->with('classRoom', 'section')->get();

        $students = collect();
        $selectedClass = $request->input('class_id');
        $selectedSection = $request->input('section_id');
        $date = $request->input('date', now()->format('Y-m-d'));

        if ($selectedClass && $selectedSection) {
            $students = Student::where('class_id', $selectedClass)
                ->where('section_id', $selectedSection)
                ->where('status', 'active')
                ->orderBy('roll_number')
                ->get();

            // Load existing attendance for this date
            $existing = Attendance::where('class_id', $selectedClass)
                ->where('section_id', $selectedSection)
                ->where('date', $date)
                ->pluck('status', 'student_id');

            foreach ($students as $student) {
                $student->attendance_status = $existing[$student->id] ?? null;
            }
        }

        return view('teacher.attendance.index', compact('myClasses', 'students', 'selectedClass', 'selectedSection', 'date'));
    }

    public function store(Request $request, SmsService $smsService)
    {
        $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'required|exists:sections,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'in:present,absent,late,leave',
        ]);

        $date = $request->date;

        foreach ($request->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                    'date' => $date,
                ],
                ['status' => $status]
            );

            // Send SMS for absent students
            if ($status === 'absent') {
                $student = Student::with('guardian')->find($studentId);
                if ($student?->guardian?->phone) {
                    $smsService->send(
                        $student->guardian->phone,
                        "Dear Guardian, your ward {$student->full_name} was absent on {$date}."
                    );
                }
            }
        }

        return redirect()->route('teacher.attendance.index', [
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'date' => $date,
        ])->with('success', 'Attendance saved.');
    }
}
