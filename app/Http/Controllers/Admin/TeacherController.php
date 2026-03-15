<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, User, TeacherAssignment, Subject, ClassRoom, Section, AcademicYear};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, DB};

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with('user');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('full_name', 'like', "%{$search}%")->orWhere('teacher_id', 'like', "%{$search}%"));
        }

        $teachers = $query->latest()->paginate(20);
        return view('admin.teacher.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teacher.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|regex:/^01[3-9]\d{8}$/',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'designation' => 'required|string|max:100',
            'department' => 'nullable|string|max:100',
            'qualification' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'basic_salary' => 'nullable|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'blood_group' => 'nullable|string|max:5',
            'religion' => 'nullable|string|max:50',
            'nid_number' => 'nullable|string|max:30',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $teacherId = 'TCH-' . str_pad(Teacher::count() + 1, 4, '0', STR_PAD_LEFT);

            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make('Teacher@123'),
                'status' => 'active',
            ]);
            $user->assignRole('teacher');

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('teachers', 'public');
            }

            Teacher::create([
                'user_id' => $user->id,
                'teacher_id' => $teacherId,
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'designation' => $validated['designation'],
                'department' => $validated['department'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'joining_date' => $validated['joining_date'] ?? now(),
                'basic_salary' => $validated['basic_salary'] ?? 0,
                'photo' => $photoPath,
                'present_address' => $validated['present_address'] ?? null,
                'permanent_address' => $validated['permanent_address'] ?? null,
                'blood_group' => $validated['blood_group'] ?? null,
                'religion' => $validated['religion'] ?? null,
                'nid_number' => $validated['nid_number'] ?? null,
                'status' => 'active',
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added successfully.');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load('user', 'assignments.subject', 'assignments.classRoom');
        return view('admin.teacher.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teacher.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|min:3|max:255',
            'phone' => 'required|regex:/^01[3-9]\d{8}$/',
            'gender' => 'required|in:male,female,other',
            'designation' => 'required|string|max:100',
            'department' => 'nullable|string|max:100',
            'qualification' => 'nullable|string|max:255',
            'basic_salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        $teacher->update($validated);
        $teacher->user->update(['name' => $validated['full_name'], 'status' => $validated['status'] === 'active' ? 'active' : 'inactive']);

        return redirect()->route('admin.teachers.show', $teacher)->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->user->delete();
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully.');
    }

    public function assignSubjects()
    {
        $teachers = Teacher::where('status', 'active')->get();
        $classes = ClassRoom::with('sections', 'subjects')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $currentAssignments = TeacherAssignment::with('teacher', 'subject', 'classRoom', 'section')->get();

        return view('admin.teacher.assign-subjects', compact('teachers', 'classes', 'academicYears', 'currentAssignments'));
    }

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        TeacherAssignment::firstOrCreate($validated);

        return redirect()->route('admin.teachers.assignments')->with('success', 'Subject assigned successfully.');
    }

    public function destroyAssignment(TeacherAssignment $assignment)
    {
        $assignment->delete();
        return redirect()->route('admin.teachers.assignments')->with('success', 'Assignment removed.');
    }
}
