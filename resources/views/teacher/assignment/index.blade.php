@extends('layouts.teacher')
@section('title', 'Assignments')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">My Assignments</h1>
        <button onclick="document.getElementById('createForm').classList.toggle('hidden')" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">+ Create</button>
    </div>
    <div id="createForm" class="hidden bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" name="title" required placeholder="Title" class="rounded-lg border-gray-300 text-sm">
                <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Class</option>@foreach($myClasses as $c)<option value="{{ $c->class_id }}">{{ $c->classRoom->name ?? '' }}</option>@endforeach</select>
                <select name="subject_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Subject</option>@foreach($mySubjects ?? [] as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                <input type="date" name="deadline" required class="rounded-lg border-gray-300 text-sm">
                <input type="number" name="total_marks" value="100" class="rounded-lg border-gray-300 text-sm">
                <input type="file" name="attachment" class="text-sm">
            </div>
            <textarea name="description" rows="3" placeholder="Description" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
            <div class="flex justify-end"><button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Create</button></div>
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Title</th><th class="text-left px-4 py-3 hidden md:table-cell">Subject</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3">Deadline</th><th class="text-center px-4 py-3">Submissions</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($assignments as $a)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $a->title }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $a->subject->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $a->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3"><span class="{{ \Carbon\Carbon::parse($a->deadline)->isPast() ? 'text-red-600' : '' }}">{{ \Carbon\Carbon::parse($a->deadline)->format('d/m/Y') }}</span></td>
                        <td class="px-4 py-3 text-center">{{ $a->submissions_count ?? $a->submissions->count() }}</td>
                        <td class="px-4 py-3"><a href="{{ route('teacher.assignments.show', $a) }}" class="text-emerald-600 hover:underline text-xs">View</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-8 text-gray-500">No assignments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
