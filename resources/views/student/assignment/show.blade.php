@extends('layouts.student')
@section('title', $assignment->title)
@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('student.assignments.index') }}" class="text-gray-500 hover:text-gray-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        <h1 class="text-2xl font-bold text-gray-900">{{ $assignment->title }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border p-6">
                <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-4">
                    <span>Subject: <strong class="text-gray-900">{{ $assignment->subject->name ?? '' }}</strong></span>
                    <span>Teacher: <strong class="text-gray-900">{{ $assignment->teacher->user->name ?? '' }}</strong></span>
                    <span>Marks: <strong class="text-gray-900">{{ $assignment->total_marks }}</strong></span>
                    <span>Due: <strong class="{{ $assignment->deadline < now() ? 'text-red-600' : 'text-gray-900' }}">{{ $assignment->deadline->format('d/m/Y h:i A') }}</strong></span>
                </div>
                <div class="prose max-w-none text-sm text-gray-700">{!! nl2br(e($assignment->description)) !!}</div>
                @if($assignment->file)
                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                    <a href="{{ asset('storage/' . $assignment->file) }}" target="_blank" class="text-blue-600 hover:underline text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download Attachment
                    </a>
                </div>
                @endif
            </div>

            @php $submission = $assignment->submissions->where('student_id', auth()->user()->student->id ?? 0)->first(); @endphp

            @if($submission)
            <div class="bg-white rounded-xl border p-6">
                <h2 class="font-semibold mb-3 text-green-700">Your Submission</h2>
                <div class="text-sm text-gray-700 mb-3">{!! nl2br(e($submission->content ?? '')) !!}</div>
                @if($submission->file)
                <a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="text-blue-600 hover:underline text-sm">View Submitted File</a>
                @endif
                <p class="text-xs text-gray-400 mt-2">Submitted: {{ $submission->created_at->format('d/m/Y h:i A') }}</p>
                @if($submission->marks !== null)
                <div class="mt-3 p-3 bg-blue-50 rounded-lg"><p class="text-sm font-semibold text-blue-700">Grade: {{ $submission->marks }}/{{ $assignment->total_marks }}</p>
                    @if($submission->feedback)<p class="text-sm text-gray-600 mt-1">Feedback: {{ $submission->feedback }}</p>@endif
                </div>
                @endif
            </div>
            @elseif($assignment->deadline >= now())
            <div class="bg-white rounded-xl border p-6">
                <h2 class="font-semibold mb-4">Submit Assignment</h2>
                <form action="{{ route('student.assignments.submit', $assignment) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Your Answer</label>
                            <textarea name="content" rows="6" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Write your answer here...">{{ old('content') }}</textarea>
                            @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Attach File (optional)</label>
                            <input type="file" name="file" class="w-full text-sm border border-gray-300 rounded-lg p-2">
                            @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 text-sm font-medium">Submit Assignment</button>
                    </div>
                </form>
            </div>
            @else
            <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                <p class="text-red-700 font-medium">Deadline has passed. You can no longer submit this assignment.</p>
            </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-xl border p-6">
                <h3 class="font-semibold mb-3 text-sm">Assignment Info</h3>
                <dl class="space-y-2 text-sm">
                    <div><dt class="text-gray-500">Status</dt><dd class="font-medium">
                        @if($submission && $submission->marks !== null) Graded
                        @elseif($submission) Submitted
                        @elseif($assignment->deadline < now()) Overdue
                        @else Pending
                        @endif
                    </dd></div>
                    <div><dt class="text-gray-500">Assigned</dt><dd class="font-medium">{{ $assignment->created_at->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-gray-500">Deadline</dt><dd class="font-medium">{{ $assignment->deadline->format('d/m/Y h:i A') }}</dd></div>
                    <div><dt class="text-gray-500">Total Marks</dt><dd class="font-medium">{{ $assignment->total_marks }}</dd></div>
                    <div><dt class="text-gray-500">Submissions</dt><dd class="font-medium">{{ $assignment->submissions->count() }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
