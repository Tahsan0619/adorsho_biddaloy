<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;

class AttendanceService
{
    public function getMonthlyStats(int $studentId, int $month, int $year): array
    {
        $records = Attendance::where('student_id', $studentId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $total = $records->count();
        $present = $records->where('status', 'present')->count();
        $absent = $records->where('status', 'absent')->count();
        $late = $records->where('status', 'late')->count();
        $excused = $records->where('status', 'excused')->count();
        $percentage = $total > 0 ? round(($present + $late) / $total * 100, 1) : 0;

        return compact('total', 'present', 'absent', 'late', 'excused', 'percentage');
    }
}
