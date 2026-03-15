@extends('layouts.admin')
@section('title', $assignment->title)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">{{ $assignment->title }}</h1><p class="text-sm text-gray-500">{{ $assignment->subject->name ?? '' }} &middot; {{ $assignment->classRoom->name ?? '' }} &middot; Deadline: {{ \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') }}</p></div>
        <a href="{{ route('admin.assignments.edit', $assignment) }}" class="border border-gray-300 px-3 py-2 rounded-lg text-sm hover:bg-gray-50">Edit</a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                <div class="text-sm text-gray-600 leading-relaxed">{{ $assignment->description }}</div>
                @if($assignment->attachment)<p class="mt-3"><a href="{{ asset('storage/'.$assignment->attachment) }}" target="_blank" class="text-primary-600 hover:underline text-sm">Download Attachment</a></p>@endif
            </div>
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="px-6 py-4 border-b"><h3 class="font-semibold text-gray-900">Submissions ({{ $assignment->submissions->count() }})</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50"><tr><th class="text-left px-4 py-2">Student</th><th class="text-left px-4 py-2">Submitted</th><th class="text-center px-4 py-2">Marks</th><th class="text-center px-4 py-2">Status</th><th class="px-4 py-2">Actions</th></tr></thead>
                        <tbody class="divide-y">
                            @foreach($assignment->submissions as $sub)
                            <tr>
                                <td class="px-4 py-2">{{ $sub->student->user->name ?? '' }}</td>
                                <td class="px-4 py-2">{{ $sub->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2 text-center">{{ $sub->marks ?? '-' }} / {{ $assignment->total_marks }}</td>
                                <td class="px-4 py-2 text-center"><span class="px-2 py-0.5 rounded text-xs {{ $sub->marks !== null ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $sub->marks !== null ? 'Graded' : 'Pending' }}</span></td>
                                <td class="px-4 py-2 flex gap-2">
                                    @if($sub->file)<a href="{{ asset('storage/'.$sub->file) }}" target="_blank" class="text-primary-600 hover:underline text-xs">File</a>@endif
                                    <button onclick="document.getElementById('grade-{{ $sub->id }}').classList.toggle('hidden')" class="text-yellow-600 hover:underline text-xs">Grade</button>
                                </td>
                            </tr>
                            <tr id="grade-{{ $sub->id }}" class="hidden"><td colspan="5" class="px-4 py-2 bg-gray-50"><form method="POST" action="{{ route('admin.assignments.submissions.grade', $sub) }}" class="flex gap-2 items-center">@csrf <input type="number" name="marks" value="{{ $sub->marks }}" min="0" max="{{ $assignment->total_marks }}" placeholder="Marks" class="w-24 rounded-lg border-gray-300 text-sm"><input type="text" name="feedback" value="{{ $sub->feedback ?? '' }}" placeholder="Feedback" class="flex-1 rounded-lg border-gray-300 text-sm"><button class="bg-primary-600 text-white px-3 py-1.5 rounded-lg text-sm">Save</button></form></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-3">Details</h3>
            <dl class="space-y-2 text-sm">
                <div><dt class="text-gray-500">Teacher</dt><dd class="font-semibold">{{ $assignment->teacher->user->name ?? '' }}</dd></div>
                <div><dt class="text-gray-500">Total Marks</dt><dd class="font-semibold">{{ $assignment->total_marks }}</dd></div>
                <div><dt class="text-gray-500">Created</dt><dd class="font-semibold">{{ $assignment->created_at->format('d/m/Y') }}</dd></div>
                <div><dt class="text-gray-500">Submissions</dt><dd class="font-semibold">{{ $assignment->submissions->count() }}</dd></div>
            </dl>
        </div>
    </div>
</div>
@endsection
