@extends('layouts.admin')

@section('title', 'আই ডি কার্ড')

@section('content')
<div class="page-header">
    <h1 class="page-title">আই ডি কার্ড তৈরি</h1>
</div>

<!-- Card Tabs -->
<div class="mb-6" x-data="{ tab: 'student' }">
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-4">
            <button @click="tab = 'student'" :class="tab === 'student' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 px-1 border-b-2 font-medium text-sm transition">
                Student ID Cards
            </button>
            <button @click="tab = 'teacher'" :class="tab === 'teacher' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 px-1 border-b-2 font-medium text-sm transition">
                Teacher ID Cards
            </button>
        </nav>
    </div>

    <!-- Student ID Cards -->
    <div x-show="tab === 'student'">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.id-cards.generate-student') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="form-label">শ্রেণী</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">নির্বাচন করুন</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">সেকশন</label>
                        <select name="section_id" class="form-select">
                            <option value="">সকল</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}">{{ $section->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">অথবা Student ID</label>
                        <input type="text" name="student_id" class="form-input" placeholder="e.g. S00001">
                    </div>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"/></svg>
                        Generate PDF
                    </button>
                </form>
            </div>
        </div>

        @if(isset($students) && $students->count())
        <div class="mt-6 card">
            <div class="card-header flex justify-between items-center">
                <h3 class="font-semibold">Preview ({{ $students->count() }} students)</h3>
                <a href="{{ route('admin.id-cards.download-student', request()->query()) }}" class="btn-success btn-sm">Download All PDF</a>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($students as $student)
                    <div class="border rounded-xl overflow-hidden">
                        <div class="bg-primary-700 text-white p-3 text-center">
                            <p class="font-bold text-sm">{{ $settings->school_name ?? 'School' }}</p>
                            <p class="text-xs text-primary-200">STUDENT IDENTITY CARD</p>
                        </div>
                        <div class="p-4 flex gap-4 items-start">
                            <div class="w-16 h-20 bg-gray-200 rounded flex-shrink-0 overflow-hidden">
                                @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}" class="w-full h-full object-cover" alt="">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                @endif
                            </div>
                            <div class="text-xs space-y-1">
                                <p class="font-bold text-sm">{{ $student->user->name }}</p>
                                <p><span class="text-gray-500">ID:</span> {{ $student->student_id }}</p>
                                <p><span class="text-gray-500">Class:</span> {{ $student->classRoom->name ?? '-' }}</p>
                                <p><span class="text-gray-500">Roll:</span> {{ $student->roll_number }}</p>
                                <p><span class="text-gray-500">Blood:</span> {{ $student->blood_group ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Teacher ID Cards -->
    <div x-show="tab === 'teacher'" x-cloak>
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.id-cards.generate-teacher') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="form-label">বিভাগ</label>
                        <select name="department" class="form-select">
                            <option value="">সকল</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">অথবা Teacher ID</label>
                        <input type="text" name="teacher_id" class="form-input" placeholder="e.g. T0001">
                    </div>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"/></svg>
                        Generate PDF
                    </button>
                </form>
            </div>
        </div>

        @if(isset($teachers) && $teachers->count())
        <div class="mt-6 card">
            <div class="card-header flex justify-between items-center">
                <h3 class="font-semibold">Preview ({{ $teachers->count() }} teachers)</h3>
                <a href="{{ route('admin.id-cards.download-teacher', request()->query()) }}" class="btn-success btn-sm">Download All PDF</a>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($teachers as $teacher)
                    <div class="border rounded-xl overflow-hidden">
                        <div class="bg-emerald-700 text-white p-3 text-center">
                            <p class="font-bold text-sm">{{ $settings->school_name ?? 'School' }}</p>
                            <p class="text-xs text-emerald-200">TEACHER IDENTITY CARD</p>
                        </div>
                        <div class="p-4 flex gap-4 items-start">
                            <div class="w-16 h-20 bg-gray-200 rounded flex-shrink-0 overflow-hidden">
                                @if($teacher->photo)
                                <img src="{{ asset('storage/' . $teacher->photo) }}" class="w-full h-full object-cover" alt="">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                @endif
                            </div>
                            <div class="text-xs space-y-1">
                                <p class="font-bold text-sm">{{ $teacher->user->name }}</p>
                                <p><span class="text-gray-500">ID:</span> {{ $teacher->teacher_id }}</p>
                                <p><span class="text-gray-500">Dept:</span> {{ $teacher->department }}</p>
                                <p><span class="text-gray-500">Designation:</span> {{ $teacher->designation }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
