@extends('layouts.admin')
@section('title', 'Review Marks')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Enter / Review Marks</h1></div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-6">
            <select name="exam_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Exam</option>@foreach($exams as $e)<option value="{{ $e->id }}" {{ request('exam_id') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>@endforeach</select>
            <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <select name="section_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Sections</option>@foreach($sections ?? [] as $s)<option value="{{ $s->id }}" {{ request('section_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select>
            <select name="subject_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Subject</option>@foreach($subjects ?? [] as $sub)<option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>@endforeach</select>
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Load</button>
        </form>

        @if(request('exam_id') && request('class_id') && request('subject_id'))
        <form method="POST" action="{{ route('admin.results.generate', request('exam_id')) }}">
            @csrf
            <input type="hidden" name="exam_id" value="{{ request('exam_id') }}">
            <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Roll</th><th class="text-left px-3 py-2">Student Name</th><th class="text-center px-3 py-2">Full Marks</th><th class="text-center px-3 py-2">Obtained Marks</th><th class="text-center px-3 py-2">Absent</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($students ?? [] as $i => $student)
                        <tr>
                            <td class="px-3 py-2">{{ $student->roll_number }}</td>
                            <td class="px-3 py-2">{{ $student->user->name ?? '' }}</td>
                            <td class="text-center px-3 py-2">{{ $schedule->full_marks ?? 100 }}</td>
                            <td class="text-center px-3 py-2">
                                <input type="hidden" name="marks[{{ $i }}][student_id]" value="{{ $student->id }}">
                                <input type="number" name="marks[{{ $i }}][obtained_marks]" value="{{ $student->existing_mark->obtained_marks ?? '' }}" min="0" max="{{ $schedule->full_marks ?? 100 }}" step="0.5" class="w-24 rounded-lg border-gray-300 text-sm text-center">
                            </td>
                            <td class="text-center px-3 py-2"><input type="checkbox" name="marks[{{ $i }}][is_absent]" value="1" {{ ($student->existing_mark->is_absent ?? false) ? 'checked' : '' }} class="rounded text-primary-600"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex justify-end"><button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Save Marks</button></div>
        </form>
        @endif
    </div>
</div>
@endsection
