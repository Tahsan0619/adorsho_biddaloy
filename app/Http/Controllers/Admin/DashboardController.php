<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Student, Teacher, Admission, Attendance, FeeInvoice, Exam, Notice, ContactMessage, AcademicYear, ClassRoom};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = AcademicYear::current();
        $yearId = $currentYear?->id;

        $stats = [
            'totalStudents' => Student::where('status', 'active')->when($yearId, fn($q) => $q->where('academic_year_id', $yearId))->count(),
            'totalTeachers' => Teacher::where('status', 'active')->count(),
            'pendingAdmissions' => Admission::where('status', 'pending')->count(),
            'todayAttendance' => $this->getTodayAttendanceRate(),
            'monthlyFeeCollection' => FeeInvoice::where('status', 'paid')->whereMonth('updated_at', now()->month)->sum('total_payable'),
            'outstandingFees' => FeeInvoice::whereIn('status', ['unpaid', 'partial'])->sum('total_payable'),
        ];

        $upcomingExams = Exam::where('status', 'upcoming')
            ->where('start_date', '>=', now())
            ->where('start_date', '<=', now()->addDays(7))
            ->with('classRoom', 'examType')
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $recentNotices = Notice::published()->latest()->limit(5)->get();
        $contactMessages = ContactMessage::where('is_read', false)->latest()->limit(5)->get();

        $classStudentCounts = ClassRoom::withCount(['students' => function ($q) use ($yearId) {
            $q->where('status', 'active');
            if ($yearId) $q->where('academic_year_id', $yearId);
        }])->orderBy('numeric_level')->get();

        return view('admin.dashboard', compact('stats', 'upcomingExams', 'recentNotices', 'contactMessages', 'classStudentCounts', 'currentYear'));
    }

    protected function getTodayAttendanceRate(): float
    {
        $today = Attendance::where('date', Carbon::today());
        $total = $today->count();
        if ($total === 0) return 0;
        $present = (clone $today)->whereIn('status', ['present', 'late'])->count();
        return round($present / $total * 100, 1);
    }
}
