<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Student, Attendance, FeeInvoice, FeePayment, Mark, Result, ExamType, ClassRoom, AcademicYear};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.report.index');
    }

    public function attendance(Request $request)
    {
        $classes = ClassRoom::all();
        $data = null;

        if ($request->filled(['class_id', 'month', 'year'])) {
            $month = $request->month;
            $year = $request->year;

            $data = Attendance::with('student')
                ->whereHas('student', fn($q) => $q->where('class_id', $request->class_id))
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->get()
                ->groupBy('student_id')
                ->map(function ($records) {
                    $total = $records->count();
                    $present = $records->where('status', 'present')->count();
                    return [
                        'student' => $records->first()->student,
                        'total' => $total,
                        'present' => $present,
                        'absent' => $records->where('status', 'absent')->count(),
                        'late' => $records->where('status', 'late')->count(),
                        'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                    ];
                });
        }

        return view('admin.report.attendance', compact('classes', 'data'));
    }

    public function feeCollection(Request $request)
    {
        $data = null;

        if ($request->filled(['from_date', 'to_date'])) {
            $data = FeePayment::with('invoice.student', 'invoice.feeCategory')
                ->whereBetween('payment_date', [$request->from_date, $request->to_date])
                ->get();
        }

        return view('admin.report.fee-collection', compact('data'));
    }

    public function feeDue(Request $request)
    {
        $classes = ClassRoom::all();
        $data = null;

        if ($request->filled('class_id')) {
            $data = FeeInvoice::with('student', 'feeCategory')
                ->where('status', '!=', 'paid')
                ->whereHas('student', fn($q) => $q->where('class_id', $request->class_id))
                ->get();
        }

        return view('admin.report.fee-due', compact('classes', 'data'));
    }

    public function examResult(Request $request)
    {
        $examTypes = ExamType::all();
        $classes = ClassRoom::all();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $data = null;

        if ($request->filled(['exam_type_id', 'class_id', 'academic_year_id'])) {
            $data = Result::with('student', 'exam.examType')
                ->whereHas('exam', fn($q) => $q->where('exam_type_id', $request->exam_type_id)
                    ->where('class_id', $request->class_id)
                    ->where('academic_year_id', $request->academic_year_id))
                ->orderBy('position')
                ->get();
        }

        return view('admin.report.exam-result', compact('examTypes', 'classes', 'academicYears', 'data'));
    }

    public function studentProgress(Request $request)
    {
        $student = null;
        if ($request->filled('student_id')) {
            $student = Student::with([
                'results.exam.examType',
                'attendances',
                'feeInvoices',
                'disciplineRecords',
            ])->findOrFail($request->student_id);
        }

        return view('admin.report.student-progress', compact('student'));
    }

    public function classStrength()
    {
        $data = ClassRoom::withCount([
            'students',
            'students as boys_count' => fn($q) => $q->where('gender', 'male'),
            'students as girls_count' => fn($q) => $q->where('gender', 'female'),
        ])->get();

        return view('admin.report.class-strength', compact('data'));
    }
}
