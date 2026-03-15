<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, Attendance};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $records = Attendance::where('student_id', $student->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        $stats = [
            'present' => $records->where('status', 'present')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'late' => $records->where('status', 'late')->count(),
            'leave' => $records->where('status', 'leave')->count(),
            'total' => $records->count(),
        ];
        $stats['percentage'] = $stats['total'] > 0
            ? round(($stats['present'] / $stats['total']) * 100, 1) : 0;

        return view('student.attendance.index', compact('records', 'stats', 'month', 'year'));
    }
}
