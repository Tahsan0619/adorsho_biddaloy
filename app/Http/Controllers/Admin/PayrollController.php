<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Payroll, Teacher, TeacherAttendance, SalaryGrade};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function salaryGrades()
    {
        $grades = SalaryGrade::all();
        return view('admin.payroll.salary-grades', compact('grades'));
    }

    public function storeSalaryGrade(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'basic_salary' => 'required|numeric|min:0',
            'house_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
        ]);
        SalaryGrade::create($validated);
        return redirect()->route('admin.payroll.salary-grades')->with('success', 'Salary grade created.');
    }

    public function index(Request $request)
    {
        $payrolls = Payroll::with('teacher')->latest()->paginate(20);
        return view('admin.payroll.index', compact('payrolls'));
    }

    public function create()
    {
        $teachers = Teacher::where('status', 'active')->get();
        $salaryGrades = SalaryGrade::all();
        return view('admin.payroll.create', compact('teachers', 'salaryGrades'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month_year' => 'required|string',
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->teacher_ids as $teacherId) {
                $teacher = Teacher::find($teacherId);
                $exists = Payroll::where('teacher_id', $teacherId)->where('month_year', $request->month_year)->exists();
                if ($exists) continue;

                $salaryGrade = SalaryGrade::where('name', $teacher->salary_grade)->first();
                $basicSalary = $salaryGrade?->basic_salary ?? $teacher->basic_salary;
                $allowances = $salaryGrade ? $salaryGrade->totalAllowances() : 0;

                [$year, $month] = explode('-', $request->month_year);
                $absentDays = TeacherAttendance::where('teacher_id', $teacherId)
                    ->whereYear('date', $year)
                    ->whereMonth('date', $month)
                    ->where('status', 'absent')
                    ->count();

                $workingDays = 26;
                $absentDeduction = $workingDays > 0 ? round(($basicSalary / $workingDays) * $absentDays, 2) : 0;
                $grossSalary = $basicSalary + $allowances;
                $netSalary = $grossSalary - $absentDeduction;

                Payroll::create([
                    'teacher_id' => $teacherId,
                    'month_year' => $request->month_year,
                    'basic_salary' => $basicSalary,
                    'allowances' => $allowances,
                    'deductions' => $absentDeduction,
                    'gross_salary' => $grossSalary,
                    'net_salary' => max(0, $netSalary),
                    'absent_days' => $absentDays,
                    'absent_deduction' => $absentDeduction,
                    'payment_status' => 'pending',
                    'processed_by' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('admin.payroll.index')->with('success', 'Payroll generated.');
    }

    public function markPaid(Request $request, Payroll $payroll)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer,bkash,nagad',
        ]);

        $payroll->update([
            'payment_status' => 'paid',
            'payment_date' => now(),
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('admin.payroll.index')->with('success', 'Payroll marked as paid.');
    }

    public function downloadPayslip(Payroll $payroll)
    {
        $payroll->load('teacher');
        $pdf = app(\App\Services\PdfService::class)->generatePayslip($payroll, $payroll->teacher);
        return $pdf->download("payslip-{$payroll->teacher->teacher_id}-{$payroll->month_year}.pdf");
    }
}
