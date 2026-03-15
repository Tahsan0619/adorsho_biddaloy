@extends('layouts.student')
@section('title', 'Online Exams')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Online Exams</h1>

    <div class="space-y-4">
        @forelse($exams ?? [] as $exam)
        @php
            $attempt = $exam->attempts->where('student_id', auth()->user()->student->id ?? 0)->first();
            $isActive = $exam->start_time <= now() && $exam->end_time >= now();
            $isUpcoming = $exam->start_time > now();
        @endphp
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-semibold text-gray-900">{{ $exam->title }}</h3>
                        @if($attempt && $attempt->is_completed)
                        <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Completed</span>
                        @elseif($isActive)
                        <span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700 animate-pulse">Live Now</span>
                        @elseif($isUpcoming)
                        <span class="px-2 py-0.5 rounded text-xs bg-yellow-100 text-yellow-700">Upcoming</span>
                        @else
                        <span class="px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-700">Expired</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500">{{ $exam->subject->name ?? '' }}</p>
                    <div class="flex flex-wrap gap-4 text-xs text-gray-400 mt-1">
                        <span>Start: {{ $exam->start_time->format('d/m/Y h:i A') }}</span>
                        <span>End: {{ $exam->end_time->format('d/m/Y h:i A') }}</span>
                        <span>Duration: {{ $exam->duration }} min</span>
                        <span>Questions: {{ $exam->questions_count ?? $exam->questions->count() }}</span>
                        <span>Total Marks: {{ $exam->total_marks }}</span>
                    </div>
                </div>
                <div class="shrink-0">
                    @if($attempt && $attempt->is_completed)
                    <div class="text-center">
                        <p class="text-2xl font-bold text-blue-600">{{ $attempt->obtained_marks }}/{{ $exam->total_marks }}</p>
                        <p class="text-xs text-gray-500">Score</p>
                    </div>
                    @elseif($isActive && !$attempt)
                    <a href="{{ route('student.online-exams.take', $exam) }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700" onclick="return confirm('Are you sure you want to start this exam? The timer will begin immediately.')">Start Exam</a>
                    @elseif($isActive && $attempt && !$attempt->is_completed)
                    <a href="{{ route('student.online-exams.take', $exam) }}" class="bg-orange-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-orange-700">Continue</a>
                    @elseif($isUpcoming)
                    <p class="text-sm text-gray-500">Starts in {{ $exam->start_time->diffForHumans() }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-500">No online exams available.</div>
        @endforelse
    </div>
</div>
@endsection
