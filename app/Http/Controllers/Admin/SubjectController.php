<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with('classRoom');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $subjects = $query->orderBy('class_id')->orderBy('sort_order')->paginate(50);
        $classes = ClassRoom::orderBy('numeric_level')->get();

        return view('admin.subject.index', compact('subjects', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        return view('admin.subject.form', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code',
            'class_id' => 'required|exists:class_rooms,id',
            'full_marks' => 'required|numeric|min:1|max:200',
            'pass_marks' => 'required|numeric|min:0|lte:full_marks',
            'is_optional' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        Subject::create($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'বিষয় সফলভাবে যোগ করা হয়েছে।');
    }

    public function edit(Subject $subject)
    {
        $classes = ClassRoom::orderBy('numeric_level')->get();
        return view('admin.subject.form', compact('subject', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code,' . $subject->id,
            'class_id' => 'required|exists:class_rooms,id',
            'full_marks' => 'required|numeric|min:1|max:200',
            'pass_marks' => 'required|numeric|min:0|lte:full_marks',
            'is_optional' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $subject->update($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'বিষয় সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'বিষয় সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
