<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ClassRoom, Section, Student, Teacher, SchoolSetting};
use App\Services\PdfService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class IdCardController extends Controller
{
    protected PdfService $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $sections = Section::orderBy('name')->get();
        $departments = Teacher::distinct()->pluck('department')->filter()->values();
        $settings = SchoolSetting::first();

        return view('admin.id-card.index', compact('classes', 'sections', 'departments', 'settings'));
    }

    public function generateStudent(Request $request)
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $sections = Section::orderBy('name')->get();
        $departments = Teacher::distinct()->pluck('department')->filter()->values();
        $settings = SchoolSetting::first();

        $query = Student::with(['user', 'classRoom', 'section'])->where('status', 'active');

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        } else {
            if ($request->filled('class_id')) {
                $query->where('class_id', $request->class_id);
            }
            if ($request->filled('section_id')) {
                $query->where('section_id', $request->section_id);
            }
        }

        $students = $query->get();

        return view('admin.id-card.index', compact('classes', 'sections', 'departments', 'settings', 'students'));
    }

    public function downloadStudent(Request $request)
    {
        $query = Student::with(['user', 'classRoom', 'section', 'guardian.user'])->where('status', 'active');

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        } else {
            if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
            if ($request->filled('section_id')) $query->where('section_id', $request->section_id);
        }

        $students = $query->get();
        $settings = SchoolSetting::first();

        $pdf = Pdf::loadView('pdf.id-card', [
            'persons' => $students,
            'type' => 'student',
            'settings' => $settings,
        ]);
        $pdf->setPaper([0, 0, 243, 153], 'landscape');

        return $pdf->download('student-id-cards.pdf');
    }

    public function generateTeacher(Request $request)
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        $sections = Section::orderBy('name')->get();
        $departments = Teacher::distinct()->pluck('department')->filter()->values();
        $settings = SchoolSetting::first();

        $query = Teacher::with('user');

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        } elseif ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        $teachers = $query->get();

        return view('admin.id-card.index', compact('classes', 'sections', 'departments', 'settings', 'teachers'));
    }

    public function downloadTeacher(Request $request)
    {
        $query = Teacher::with('user');

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        } elseif ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        $teachers = $query->get();
        $settings = SchoolSetting::first();

        $pdf = Pdf::loadView('pdf.id-card', [
            'persons' => $teachers,
            'type' => 'teacher',
            'settings' => $settings,
        ]);
        $pdf->setPaper([0, 0, 243, 153], 'landscape');

        return $pdf->download('teacher-id-cards.pdf');
    }
}
