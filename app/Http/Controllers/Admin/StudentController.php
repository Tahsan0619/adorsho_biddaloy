<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Student, User, ClassRoom, Section, AcademicYear, Guardian, Enrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, DB};
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classRoom', 'section', 'academicYear', 'user');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->paginate(20);
        $classes = ClassRoom::orderBy('numeric_level')->get();

        return view('admin.student.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::with('sections')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.student.create', compact('classes', 'academicYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|min:3|max:255',
            'date_of_birth' => 'required|date|before:-3 years',
            'gender' => 'required|in:male,female,other',
            'father_name' => 'required|string|min:3|max:255',
            'mother_name' => 'required|string|min:3|max:255',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'roll_number' => 'nullable|string|max:20',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'religion' => 'nullable|string|max:50',
            'phone' => 'nullable|regex:/^01[3-9]\d{8}$/',
            'email' => 'nullable|email|unique:users,email',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|regex:/^01[3-9]\d{8}$/',
            'guardian_relation' => 'nullable|in:father,mother,uncle,aunt,grandfather,grandmother,other',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $studentIdNum = 'STU-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);
            $password = $validated['date_of_birth']->format('dmY');

            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'] ?? $studentIdNum . '@student.local',
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($password),
                'status' => 'active',
            ]);
            $user->assignRole('student');

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('students', 'public');
            }

            $student = Student::create([
                'user_id' => $user->id,
                'student_id' => $studentIdNum,
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'father_name' => $validated['father_name'],
                'mother_name' => $validated['mother_name'],
                'class_id' => $validated['class_id'],
                'section_id' => $validated['section_id'],
                'academic_year_id' => $validated['academic_year_id'],
                'roll_number' => $validated['roll_number'],
                'blood_group' => $validated['blood_group'] ?? null,
                'religion' => $validated['religion'] ?? null,
                'present_address' => $validated['present_address'] ?? null,
                'permanent_address' => $validated['permanent_address'] ?? null,
                'photo' => $photoPath,
                'status' => 'active',
                'joined_date' => now(),
            ]);

            Enrollment::create([
                'student_id' => $student->id,
                'class_id' => $validated['class_id'],
                'section_id' => $validated['section_id'],
                'academic_year_id' => $validated['academic_year_id'],
                'roll_number' => $validated['roll_number'],
                'status' => 'active',
            ]);

            if (!empty($validated['guardian_name'])) {
                $guardianUser = User::create([
                    'name' => $validated['guardian_name'],
                    'phone' => $validated['guardian_phone'] ?? null,
                    'email' => 'guardian-' . $student->id . '@guardian.local',
                    'password' => Hash::make($password),
                    'status' => 'active',
                ]);
                $guardianUser->assignRole('guardian');

                $guardian = Guardian::create([
                    'user_id' => $guardianUser->id,
                    'full_name' => $validated['guardian_name'],
                    'relation' => $validated['guardian_relation'] ?? 'father',
                    'phone' => $validated['guardian_phone'] ?? null,
                ]);

                $student->update(['guardian_id' => $guardian->id]);
            }
        });

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        $student->load('classRoom', 'section', 'academicYear', 'guardian', 'user', 'results.exam', 'attendance');
        return view('admin.student.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::with('sections')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.student.edit', compact('student', 'classes', 'academicYears'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|min:3|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'father_name' => 'required|string|min:3|max:255',
            'mother_name' => 'required|string|min:3|max:255',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'roll_number' => 'nullable|string|max:20',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'religion' => 'nullable|string|max:50',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended,transferred,graduated',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($validated);
        $student->user->update(['name' => $validated['full_name']]);

        return redirect()->route('admin.students.show', $student)->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->user->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }

    public function promote()
    {
        $classes = ClassRoom::with('sections')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('admin.student.promote', compact('classes', 'academicYears'));
    }

    public function processPromotion(Request $request)
    {
        $request->validate([
            'from_class_id' => 'required|exists:class_rooms,id',
            'to_class_id' => 'required|exists:class_rooms,id',
            'to_section_id' => 'nullable|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->student_ids as $studentId) {
                $student = Student::find($studentId);
                $student->update([
                    'class_id' => $request->to_class_id,
                    'section_id' => $request->to_section_id,
                    'academic_year_id' => $request->academic_year_id,
                ]);

                Enrollment::where('student_id', $studentId)
                    ->where('status', 'active')
                    ->update(['status' => 'promoted']);

                Enrollment::create([
                    'student_id' => $studentId,
                    'class_id' => $request->to_class_id,
                    'section_id' => $request->to_section_id,
                    'academic_year_id' => $request->academic_year_id,
                    'status' => 'active',
                ]);
            }
        });

        return redirect()->route('admin.students.index')->with('success', 'Students promoted successfully.');
    }
}
