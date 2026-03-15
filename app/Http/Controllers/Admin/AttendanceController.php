<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Attendance, TeacherAttendance, Student, Teacher, ClassRoom, Section, AcademicYear};
use App\Jobs\SendSmsJob;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function studentAttendance(Request $request)
    {
        $classes = ClassRoom::with('sections')->orderBy('numeric_level')->get();
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $students = collect();
        $attendanceRecords = collect();

        if ($request->filled('class_id')) {
            $query = Student::where('class_id', $request->class_id)->where('status', 'active');
            if ($request->filled('section_id')) {
                $query->where('section_id', $request->section_id);
            }
            $students = $query->orderBy('roll_number')->get();

            $attendanceRecords = Attendance::where('class_id', $request->class_id)
                ->where('date', $date)
                ->get()
                ->keyBy('student_id');
        }

        return view('admin.attendance.student', compact('classes', 'students', 'attendanceRecords', 'date'));
    }

    public function storeStudentAttendance(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,late,excused',
        ]);

        $currentYear = AcademicYear::current();
        $teacher = auth()->user()->teacher;

        foreach ($request->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $request->date],
                [
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                    'academic_year_id' => $currentYear?->id ?? 1,
                    'status' => $status,
                    'taken_by' => $teacher?->id ?? 1,
                ]
            );

            if ($status === 'absent') {
                $student = Student::with('guardian')->find($studentId);
                if ($student?->guardian?->phone) {
                    SendSmsJob::dispatch(
                        $student->guardian->phone,
                        "Dear Guardian, {$student->full_name} (Roll: {$student->roll_number}) was marked ABSENT on {$request->date}."
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Attendance saved successfully.');
    }

    public function teacherAttendance(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $teachers = Teacher::where('status', 'active')->orderBy('full_name')->get();
        $attendanceRecords = TeacherAttendance::where('date', $date)->get()->keyBy('teacher_id');

        return view('admin.attendance.teacher', compact('teachers', 'attendanceRecords', 'date'));
    }

    public function storeTeacherAttendance(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,late,on_leave',
        ]);

        foreach ($request->attendance as $teacherId => $status) {
            TeacherAttendance::updateOrCreate(
                ['teacher_id' => $teacherId, 'date' => $request->date],
                [
                    'status' => $status,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return redirect()->back()->with('success', 'Teacher attendance saved successfully.');
    }
}
