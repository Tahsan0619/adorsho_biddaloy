@extends('layouts.admin')
@section('title', $exam->name)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">{{ $exam->name }}</h1><p class="text-sm text-gray-500">{{ $exam->examType->name ?? '' }} &middot; {{ $exam->classRoom->name ?? '' }} &middot; Status: {{ ucfirst($exam->status) }}</p></div>
        <div class="flex gap-2">
            @if($exam->status === 'scheduled')<form method="POST" action="{{ route('admin.exams.status', $exam) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="ongoing"><button class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm">Start</button></form>@endif
            @if($exam->status === 'ongoing')<form method="POST" action="{{ route('admin.exams.status', $exam) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="bg-green-600 text-white px-3 py-2 rounded-lg text-sm">Complete</button></form>@endif
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Exam Schedule</h3>
        <form method="POST" action="{{ route('admin.exams.schedules.store', $exam) }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-4">
            @csrf
            <select name="subject_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Subject</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
            <input type="date" name="exam_date" required class="rounded-lg border-gray-300 text-sm">
            <input type="time" name="start_time" required class="rounded-lg border-gray-300 text-sm">
            <input type="number" name="full_marks" required placeholder="Full Marks" class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Add</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Subject</th><th class="text-left px-3 py-2">Date</th><th class="text-left px-3 py-2">Time</th><th class="text-left px-3 py-2">Full Marks</th><th class="text-left px-3 py-2">Pass Marks</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($exam->schedules as $schedule)
                    <tr><td class="px-3 py-2">{{ $schedule->subject->name ?? '' }}</td><td class="px-3 py-2">{{ \Carbon\Carbon::parse($schedule->exam_date)->format('d/m/Y') }}</td><td class="px-3 py-2">{{ $schedule->start_time }}</td><td class="px-3 py-2">{{ $schedule->full_marks }}</td><td class="px-3 py-2">{{ $schedule->pass_marks }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
