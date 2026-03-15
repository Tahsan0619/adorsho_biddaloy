<?php

namespace App\Http\Controllers;

use App\Models\{SchoolSetting, Notice, Gallery, GalleryImage, Achievement, Event, Teacher, ContactMessage, Admission, Result, Student, Mark};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $settings = SchoolSetting::first();
        $notices = Notice::where('audience', 'all')->latest()->limit(5)->get();
        $achievements = Achievement::latest()->limit(6)->get();
        $events = Event::where('start_date', '>=', now())->orderBy('start_date')->limit(4)->get();
        $teacherCount = Teacher::count();
        $studentCount = Student::where('status', 'active')->count();

        return view('public.home', compact('settings', 'notices', 'achievements', 'events', 'teacherCount', 'studentCount'));
    }

    public function about()
    {
        $settings = SchoolSetting::first();
        return view('public.about', compact('settings'));
    }

    public function teachers()
    {
        $teachers = Teacher::paginate(12);
        return view('public.teachers', compact('teachers'));
    }

    public function gallery()
    {
        $galleries = Gallery::with('images')->latest()->paginate(12);
        return view('public.gallery', compact('galleries'));
    }

    public function notices()
    {
        $notices = Notice::where('audience', 'all')->latest()->paginate(10);
        return view('public.notices', compact('notices'));
    }

    public function noticeShow(Notice $notice)
    {
        return view('public.notice-show', compact('notice'));
    }

    public function events()
    {
        $events = Event::orderByDesc('start_date')->paginate(10);
        return view('public.events', compact('events'));
    }

    public function achievements()
    {
        $achievements = Achievement::latest()->paginate(12);
        return view('public.achievements', compact('achievements'));
    }

    public function admissionForm()
    {
        return view('public.admission');
    }

    public function admissionStore(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'father_name' => 'required|string|max:100',
            'mother_name' => 'required|string|max:100',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'guardian_phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/'],
            'guardian_email' => 'nullable|email|max:100',
            'address' => 'required|string|max:500',
            'desired_class_id' => 'required|exists:class_rooms,id',
            'previous_school' => 'nullable|string|max:200',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'birth_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $validated['student_photo'] = $request->file('photo')->store('admissions/photos', 'public');
        }
        unset($validated['photo']);

        if ($request->hasFile('birth_certificate')) {
            $validated['supporting_documents'] = $request->file('birth_certificate')->store('admissions/docs', 'public');
        }
        unset($validated['birth_certificate']);

        $validated['application_number'] = 'APP-' . date('Y') . '-' . str_pad(Admission::count() + 1, 5, '0', STR_PAD_LEFT);
        $validated['academic_year_id'] = \App\Models\AcademicYear::where('is_current', true)->value('id') ?? 1;

        Admission::create($validated);

        return redirect()->route('public.admission')->with('success', 'Application submitted successfully! We will contact you soon.');
    }

    public function resultCheck()
    {
        return view('public.result-check');
    }

    public function resultCheckSubmit(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string',
        ]);

        $student = Student::where('student_id', $request->student_id)->first();

        if (!$student) {
            return back()->withErrors(['student_id' => 'Student ID not found.']);
        }

        $results = Result::where('student_id', $student->id)
            ->where('is_published', true)
            ->with('exam.examType')
            ->orderByDesc('created_at')
            ->get();

        return view('public.result-check', compact('student', 'results'));
    }

    public function contact()
    {
        $settings = SchoolSetting::first();
        return view('public.contact', compact('settings'));
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('public.contact')->with('success', 'Message sent! We will get back to you soon.');
    }

    public function galleryShow(Gallery $gallery)
    {
        $gallery->load('images');
        return view('public.gallery-show', compact('gallery'));
    }

    public function admissionStatus()
    {
        return view('public.admission-status');
    }

    public function admissionStatusCheck(Request $request)
    {
        $request->validate([
            'application_number' => 'required|string|max:30',
        ]);

        $admission = Admission::where('application_number', $request->application_number)->first();

        return view('public.admission-status', compact('admission'));
    }
}
