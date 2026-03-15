<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Certificate, Student};
use App\Services\PdfService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    protected PdfService $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $query = Certificate::with('student');

        if ($request->filled('type')) $query->where('certificate_type', $request->type);
        if ($request->filled('student_id')) $query->where('student_id', $request->student_id);

        $certificates = $query->latest()->paginate(15);
        return view('admin.certificate.index', compact('certificates'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->get();
        return view('admin.certificate.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:transfer,character,bonafide',
            'reason' => 'nullable|string|max:500',
        ]);

        $student = Student::with('classRoom', 'section', 'guardian')->findOrFail($validated['student_id']);

        $certificate = Certificate::create([
            'student_id' => $validated['student_id'],
            'certificate_type' => $validated['type'],
            'title' => ucfirst($validated['type']) . ' Certificate',
            'certificate_number' => strtoupper(substr($validated['type'], 0, 2)) . '-' . date('Y') . '-' . str_pad(Certificate::count() + 1, 4, '0', STR_PAD_LEFT),
            'issued_date' => now(),
            'issued_by' => auth()->id(),
            'academic_year_id' => $student->academic_year_id,
            'description' => $this->generateContent($validated['type'], $student, $validated['reason'] ?? ''),
        ]);

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate generated.');
    }

    public function download(Certificate $certificate)
    {
        $certificate->load('student');
        $pdf = $this->pdfService->generateCertificate($certificate);
        return $pdf->download("certificate-{$certificate->certificate_number}.pdf");
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return redirect()->route('admin.certificates.index')->with('success', 'Certificate deleted.');
    }

    protected function generateContent(string $type, $student, string $reason): string
    {
        $name = $student->full_name;
        $class = $student->classRoom->name ?? '';
        $section = $student->section->name ?? '';

        return match ($type) {
            'transfer' => "This is to certify that {$name}, a student of Class {$class}, Section {$section}, bearing Roll No. {$student->roll_number}, is hereby granted a Transfer Certificate. Reason: {$reason}",
            'character' => "This is to certify that {$name}, a student of Class {$class}, Section {$section}, bears a good moral character and has been regular in attendance during their period of study at this institution.",
            'bonafide' => "This is to certify that {$name} is a bonafide student of Class {$class}, Section {$section} of this institution.",
        };
    }
}
