<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, Attendance, Result, FeeInvoice, Assignment, Notice, Routine, OnlineExam};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $attendanceThisMonth = Attendance::where('student_id', $student->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get();

        $presentDays = $attendanceThisMonth->where('status', 'present')->count();
        $totalDays = $attendanceThisMonth->count();
        $attendancePercent = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 1) : 0;

        $latestResults = Result::where('student_id', $student->id)
            ->with('exam.examType')
            ->latest()
            ->limit(5)
            ->get();

        $pendingFees = FeeInvoice::where('student_id', $student->id)
            ->whereIn('status', ['unpaid', 'partial'])
            ->sum('total_payable');

        $pendingAssignments = Assignment::where('class_id', $student->class_id)
            ->where(function ($q) use ($student) {
                $q->whereNull('section_id')->orWhere('section_id', $student->section_id);
            })
            ->where('due_date', '>=', now())
            ->whereDoesntHave('submissions', fn($q) => $q->where('student_id', $student->id))
            ->count();

        $notices = Notice::where('audience', 'all')
            ->orWhere('audience', 'students')
            ->latest()
            ->limit(5)
            ->get();

        $todayRoutine = Routine::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->where('day_of_week', now()->format('l'))
            ->orderBy('start_time')
            ->with('subject', 'teacher')
            ->get();

        return view('student.dashboard', compact(
            'student', 'attendancePercent', 'presentDays', 'totalDays',
            'latestResults', 'pendingFees', 'pendingAssignments', 'notices', 'todayRoutine'
        ));
    }
}
