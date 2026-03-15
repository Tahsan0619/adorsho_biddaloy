@extends('layouts.teacher')
@section('title', 'Online Exams')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">My Online Exams</h1>
        <button onclick="document.getElementById('createForm').classList.toggle('hidden')" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">+ Create</button>
    </div>
    <div id="createForm" class="hidden bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('teacher.online-exams.store') }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" name="title" required placeholder="Exam Title" class="rounded-lg border-gray-300 text-sm">
                <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Class</option>@foreach($myClasses as $c)<option value="{{ $c->class_id }}">{{ $c->classRoom->name ?? '' }}</option>@endforeach</select>
                <select name="subject_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Subject</option>@foreach($mySubjects ?? [] as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                <input type="number" name="duration_minutes" required placeholder="Duration (min)" value="30" class="rounded-lg border-gray-300 text-sm">
                <input type="datetime-local" name="start_time" class="rounded-lg border-gray-300 text-sm">
                <input type="datetime-local" name="end_time" class="rounded-lg border-gray-300 text-sm">
            </div>
            <div class="flex justify-end"><button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Create</button></div>
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Title</th><th class="text-left px-4 py-3 hidden md:table-cell">Subject</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-center px-4 py-3">Questions</th><th class="text-center px-4 py-3">Attempts</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($onlineExams as $oe)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $oe->title }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $oe->subject->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $oe->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 text-center">{{ $oe->questions->count() }}</td>
                        <td class="px-4 py-3 text-center">{{ $oe->attempts->count() }}</td>
                        <td class="px-4 py-3"><a href="{{ route('teacher.online-exams.questions', $oe) }}" class="text-emerald-600 hover:underline text-xs">Manage</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-8 text-gray-500">No online exams.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
