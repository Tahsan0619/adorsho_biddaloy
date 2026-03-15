<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Student, Result, Attendance, Routine, FeeInvoice, Notice};
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    public function results(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        $results = Result::where('student_id', $student->id)
            ->where('is_published', true)
            ->with('exam.examType')
            ->orderByDesc('created_at')
            ->get();

        return response()->json($results);
    }

    public function attendance(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $records = Attendance::where('student_id', $student->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        return response()->json($records);
    }

    public function routine(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();

        $routines = Routine::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->with('subject', 'teacher')
            ->orderByRaw("FIELD(day_of_week, 'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday')")
            ->orderBy('start_time')
            ->get();

        return response()->json($routines);
    }

    public function fees(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();

        $invoices = FeeInvoice::where('student_id', $student->id)
            ->with('feeCategory')
            ->orderByDesc('created_at')
            ->get();

        return response()->json($invoices);
    }

    public function notices(Request $request)
    {
        $notices = Notice::whereIn('audience', ['all', 'students'])
            ->latest()
            ->limit(20)
            ->get();

        return response()->json($notices);
    }
}
