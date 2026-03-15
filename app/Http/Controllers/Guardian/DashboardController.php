<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\{Guardian, Student, Attendance, Result, FeeInvoice, Notice};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guardian = Guardian::where('user_id', Auth::id())->firstOrFail();
        $students = $guardian->students()->where('status', 'active')->with('classRoom', 'section')->get();

        $data = [];
        foreach ($students as $student) {
            $attendance = Attendance::where('student_id', $student->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->get();

            $total = $attendance->count();
            $present = $attendance->where('status', 'present')->count();

            $data[] = [
                'student' => $student,
                'attendance_percent' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                'pending_fees' => FeeInvoice::where('student_id', $student->id)
                    ->whereIn('status', ['unpaid', 'partial'])->sum('total_payable'),
                'latest_result' => Result::where('student_id', $student->id)
                    ->with('exam.examType')->latest()->first(),
            ];
        }

        $notices = Notice::where('audience', 'all')
            ->orWhere('audience', 'guardians')
            ->latest()->limit(5)->get();

        return view('guardian.dashboard', compact('guardian', 'data', 'notices'));
    }
}
