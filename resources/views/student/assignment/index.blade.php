@extends('layouts.student')
@section('title', 'Assignments')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Assignments</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Total</p><p class="text-2xl font-bold text-gray-900">{{ $total ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Submitted</p><p class="text-2xl font-bold text-green-600">{{ $submitted ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Pending</p><p class="text-2xl font-bold text-orange-600">{{ $pending ?? 0 }}</p></div>
    </div>

    <div class="space-y-4">
        @forelse($assignments ?? [] as $assignment)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-semibold text-gray-900">{{ $assignment->title }}</h3>
                        @php $submission = $assignment->submissions->where('student_id', auth()->user()->student->id ?? 0)->first(); @endphp
                        @if($submission)
                            @if($submission->marks !== null)
                            <span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700">Graded: {{ $submission->marks }}/{{ $assignment->total_marks }}</span>
                            @else
                            <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Submitted</span>
                            @endif
                        @elseif($assignment->deadline < now())
                        <span class="px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Overdue</span>
                        @else
                        <span class="px-2 py-0.5 rounded text-xs bg-yellow-100 text-yellow-700">Pending</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500">{{ $assignment->subject->name ?? '' }} &bull; {{ $assignment->teacher->user->name ?? '' }}</p>
                    <p class="text-xs text-gray-400 mt-1">Due: {{ $assignment->deadline->format('d/m/Y h:i A') }} &bull; Marks: {{ $assignment->total_marks }}</p>
                </div>
                <a href="{{ route('student.assignments.show', $assignment) }}" class="shrink-0 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">View</a>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-500">No assignments found.</div>
        @endforelse
    </div>
    @if(method_exists($assignments ?? collect(), 'links'))
    <div>{{ $assignments->links() }}</div>
    @endif
</div>
@endsection
