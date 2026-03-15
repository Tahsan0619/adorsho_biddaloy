@extends('layouts.admin')
@section('title', 'Assignment Submissions')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Submissions: {{ $assignment->title ?? 'Assignment' }}</h1>
        <a href="{{ route('admin.assignments.show', $assignment) }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
            <div><span class="text-gray-500">Subject:</span> <span class="font-medium">{{ $assignment->subject->name ?? 'N/A' }}</span></div>
            <div><span class="text-gray-500">Class:</span> <span class="font-medium">{{ $assignment->class->name ?? 'N/A' }}</span></div>
            <div><span class="text-gray-500">Due Date:</span> <span class="font-medium {{ $assignment->due_date < now() ? 'text-red-600' : '' }}">{{ $assignment->due_date?->format('d/m/Y') }}</span></div>
            <div><span class="text-gray-500">Submissions:</span> <span class="font-medium">{{ $submissions->count() }}</span></div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Student</th>
                    <th class="px-4 py-3 text-left">Submitted At</th>
                    <th class="px-4 py-3 text-left">File</th>
                    <th class="px-4 py-3 text-center">Marks</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($submissions as $i => $sub)
                <tr>
                    <td class="px-4 py-3">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium">{{ $sub->student->full_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $sub->created_at?->format('d/m/Y h:i A') }}</td>
                    <td class="px-4 py-3">
                        @if($sub->file_path)
                            <a href="{{ asset('storage/'.$sub->file_path) }}" class="text-primary-600 hover:underline" target="_blank">Download</a>
                        @else
                            <span class="text-gray-400">No file</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('admin.assignments.submissions.grade', $sub) }}" class="inline-flex items-center gap-1">
                            @csrf
                            <input type="number" name="marks" value="{{ $sub->marks }}" min="0" max="{{ $assignment->total_marks ?? 100 }}" class="w-16 text-center border rounded px-1 py-0.5 text-sm">
                            <button type="submit" class="text-primary-600 hover:text-primary-800 text-xs">Save</button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs {{ $sub->status === 'graded' ? 'bg-green-100 text-green-700' : ($sub->created_at > $assignment->due_date ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ $sub->status === 'graded' ? 'Graded' : ($sub->created_at > $assignment->due_date ? 'Late' : 'Submitted') }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($sub->content)
                            <button type="button" onclick="document.getElementById('content-{{ $sub->id }}').classList.toggle('hidden')" class="text-primary-600 hover:underline text-xs">View</button>
                        @endif
                    </td>
                </tr>
                @if($sub->content)
                <tr id="content-{{ $sub->id }}" class="hidden">
                    <td colspan="7" class="px-4 py-3 bg-gray-50"><div class="prose prose-sm max-w-none">{!! nl2br(e($sub->content)) !!}</div></td>
                </tr>
                @endif
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No submissions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
