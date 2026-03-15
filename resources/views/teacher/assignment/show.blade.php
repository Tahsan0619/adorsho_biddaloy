@extends('layouts.teacher')
@section('title', $assignment->title)
@section('content')
<div class="space-y-6">
    <div><h1 class="text-2xl font-bold text-gray-900">{{ $assignment->title }}</h1><p class="text-sm text-gray-500">{{ $assignment->subject->name ?? '' }} &middot; {{ $assignment->classRoom->name ?? '' }} &middot; Due: {{ \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') }}</p></div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <p class="text-sm text-gray-600">{{ $assignment->description }}</p>
        @if($assignment->attachment)<p class="mt-2"><a href="{{ asset('storage/'.$assignment->attachment) }}" target="_blank" class="text-emerald-600 hover:underline text-sm">Download Attachment</a></p>@endif
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-6 py-4 border-b"><h3 class="font-semibold text-gray-900">Submissions ({{ $assignment->submissions->count() }})</h3></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-2">Student</th><th class="text-left px-4 py-2">Submitted</th><th class="text-center px-4 py-2">File</th><th class="text-center px-4 py-2">Marks</th><th class="px-4 py-2">Grade</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($assignment->submissions as $sub)
                    <tr>
                        <td class="px-4 py-2">{{ $sub->student->user->name ?? '' }}</td>
                        <td class="px-4 py-2 text-xs">{{ $sub->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2 text-center">@if($sub->file)<a href="{{ asset('storage/'.$sub->file) }}" target="_blank" class="text-emerald-600 hover:underline text-xs">View</a>@else - @endif</td>
                        <td class="px-4 py-2 text-center">
                            <form method="POST" action="{{ route('teacher.assignments.submissions.grade', $sub) }}" class="flex items-center gap-1 justify-center">
                                @csrf @method('PATCH')
                                <input type="number" name="marks" value="{{ $sub->marks }}" min="0" max="{{ $assignment->total_marks }}" class="w-16 rounded border-gray-300 text-xs text-center">
                                <button class="text-emerald-600 text-xs hover:underline">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-2"><span class="{{ $sub->marks !== null ? 'text-green-600' : 'text-yellow-600' }} text-xs">{{ $sub->marks !== null ? 'Graded' : 'Pending' }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
