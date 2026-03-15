@extends('layouts.teacher')
@section('title', 'Assignment Submissions')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Submissions: {{ $assignment->title ?? 'Assignment' }}</h1>
        <a href="{{ route('teacher.assignments.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><span class="text-gray-500">Due Date:</span> <span class="font-medium">{{ $assignment->due_date?->format('d/m/Y') }}</span></div>
            <div><span class="text-gray-500">Total Marks:</span> <span class="font-medium">{{ $assignment->total_marks ?? 100 }}</span></div>
            <div><span class="text-gray-500">Submissions:</span> <span class="font-medium">{{ $submissions->count() }}</span></div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Student</th>
                    <th class="px-4 py-3 text-left">Submitted</th>
                    <th class="px-4 py-3 text-left">File</th>
                    <th class="px-4 py-3 text-center">Marks</th>
                    <th class="px-4 py-3 text-left">Remarks</th>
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
                            <a href="{{ asset('storage/'.$sub->file_path) }}" target="_blank" class="text-emerald-600 hover:underline">Download</a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('teacher.assignments.submissions.grade', $sub) }}" class="flex items-center gap-1 justify-center">
                            @csrf
                            <input type="number" name="marks" value="{{ $sub->marks }}" min="0" max="{{ $assignment->total_marks ?? 100 }}" class="w-16 text-center border rounded px-1 py-0.5 text-sm">
                            <button type="submit" class="text-emerald-600 hover:text-emerald-800 text-xs">✓</button>
                        </form>
                    </td>
                    <td class="px-4 py-3 max-w-xs truncate">{{ $sub->remarks ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No submissions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
