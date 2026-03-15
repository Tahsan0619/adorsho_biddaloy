<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Admission, Student, User, Guardian, ClassRoom, AcademicYear, Enrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, DB};

class AdmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Admission::with('desiredClass', 'academicYear');
        if ($request->filled('status')) $query->where('status', $request->status);
        $admissions = $query->latest()->paginate(20);
        return view('admin.admission.index', compact('admissions'));
    }

    public function show(Admission $admission)
    {
        $admission->load('desiredClass', 'academicYear');
        $classes = ClassRoom::with('sections')->orderBy('numeric_level')->get();
        return view('admin.admission.show', compact('admission', 'classes'));
    }

    public function approve(Request $request, Admission $admission)
    {
        $request->validate([
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'roll_number' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($request, $admission) {
            $studentIdNum = 'STU-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);
            $password = $admission->date_of_birth->format('dmY');

            $user = User::create([
                'name' => $admission->full_name,
                'email' => $studentIdNum . '@student.local',
                'phone' => null,
                'password' => Hash::make($password),
                'status' => 'active',
            ]);
            $user->assignRole('student');

            $student = Student::create([
                'user_id' => $user->id,
                'admission_id' => $admission->id,
                'student_id' => $studentIdNum,
                'full_name' => $admission->full_name,
                'date_of_birth' => $admission->date_of_birth,
                'gender' => $admission->gender,
                'father_name' => $admission->father_name,
                'mother_name' => $admission->mother_name,
                'present_address' => $admission->address,
                'permanent_address' => $admission->address,
                'previous_school' => $admission->previous_school,
                'photo' => $admission->student_photo,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'academic_year_id' => $admission->academic_year_id,
                'roll_number' => $request->roll_number,
                'status' => 'active',
                'joined_date' => now(),
            ]);

            Enrollment::create([
                'student_id' => $student->id,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'academic_year_id' => $admission->academic_year_id,
                'roll_number' => $request->roll_number,
                'status' => 'active',
            ]);

            $guardianUser = User::create([
                'name' => $admission->father_name,
                'phone' => $admission->guardian_phone,
                'email' => 'guardian-' . $student->id . '@guardian.local',
                'password' => Hash::make($password),
                'status' => 'active',
            ]);
            $guardianUser->assignRole('guardian');

            $guardian = Guardian::create([
                'user_id' => $guardianUser->id,
                'full_name' => $admission->father_name,
                'relation' => 'father',
                'phone' => $admission->guardian_phone,
                'email' => $admission->guardian_email,
            ]);

            $student->update(['guardian_id' => $guardian->id]);

            $admission->update([
                'status' => 'approved',
                'student_id' => $student->id,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.admissions.index')->with('success', 'Admission approved. Student account created.');
    }

    public function reject(Request $request, Admission $admission)
    {
        $request->validate(['rejection_reason' => 'required|string|min:10']);

        $admission->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.admissions.index')->with('success', 'Admission rejected.');
    }
}
