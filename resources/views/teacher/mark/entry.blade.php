@extends('layouts.teacher')
@section('title', 'Mark Entry')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Mark Entry</h1>
        <a href="{{ route('teacher.marks.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><span class="text-gray-500">Exam:</span> <span class="font-medium">{{ $exam->name ?? 'N/A' }}</span></div>
            <div><span class="text-gray-500">Subject:</span> <span class="font-medium">{{ $schedule->subject->name ?? 'N/A' }}</span></div>
            <div><span class="text-gray-500">Full Marks:</span> <span class="font-medium">{{ $schedule->full_marks ?? $exam->examType->full_marks ?? 100 }}</span></div>
        </div>
    </div>
    <form method="POST" action="{{ route('teacher.marks.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <input type="hidden" name="exam_id" value="{{ $exam->id }}">
        <input type="hidden" name="exam_schedule_id" value="{{ $schedule->id }}">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Roll</th>
                        <th class="px-4 py-3 text-left">Student Name</th>
                        <th class="px-4 py-3 text-center">Marks</th>
                        <th class="px-4 py-3 text-center">Absent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($students as $i => $student)
                    @php $existing = $existingMarks[$student->id] ?? null; @endphp
                    <tr>
                        <td class="px-4 py-3">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">{{ $student->roll_number ?? '-' }}</td>
                        <td class="px-4 py-3 font-medium">{{ $student->full_name }}</td>
                        <td class="px-4 py-3 text-center">
                            <input type="hidden" name="students[{{ $i }}][student_id]" value="{{ $student->id }}">
                            <input type="number" name="students[{{ $i }}][marks]" value="{{ $existing->obtained_marks ?? '' }}" min="0" max="{{ $schedule->full_marks ?? 100 }}" class="w-20 text-center border rounded px-2 py-1 text-sm mark-input">
                        </td>
                        <td class="px-4 py-3 text-center">
                            <input type="checkbox" name="students[{{ $i }}][absent]" value="1" {{ $existing && $existing->is_absent ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 absent-check">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="flex justify-end mt-4">
            <button type="submit" class="btn-primary">Save Marks</button>
        </div>
    </form>
</div>
<script>
document.querySelectorAll('.absent-check').forEach(cb => {
    cb.addEventListener('change', function() {
        const row = this.closest('tr');
        const markInput = row.querySelector('.mark-input');
        if (this.checked) { markInput.value = ''; markInput.disabled = true; }
        else { markInput.disabled = false; }
    });
});
</script>
@endsection
