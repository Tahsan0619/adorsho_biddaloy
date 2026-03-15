@extends('layouts.teacher')
@section('title', 'Attendance')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Take Attendance</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Class</option>@foreach($myClasses as $c)<option value="{{ $c->class_id }}" {{ request('class_id') == $c->class_id ? 'selected' : '' }}>{{ $c->classRoom->name ?? '' }}</option>@endforeach</select>
            <select name="section_id" class="rounded-lg border-gray-300 text-sm"><option value="">Section</option>@foreach($sections ?? [] as $s)<option value="{{ $s->id }}" {{ request('section_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select>
            <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="rounded-lg border-gray-300 text-sm">
            <button class="bg-emerald-600 text-white rounded-lg text-sm hover:bg-emerald-700">Load Students</button>
        </form>
    </div>
    @if(request('class_id'))
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('teacher.attendance.store') }}">
            @csrf
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">
            <input type="hidden" name="section_id" value="{{ request('section_id') }}">
            <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Roll</th><th class="text-left px-3 py-2">Name</th><th class="text-center px-3 py-2">Present</th><th class="text-center px-3 py-2">Absent</th><th class="text-center px-3 py-2">Late</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($students ?? [] as $i => $student)
                    @php $existing = $student->todayAttendance ?? null; @endphp
                    <tr>
                        <td class="px-3 py-2">{{ $student->roll_number }}</td>
                        <td class="px-3 py-2">{{ $student->user->name ?? '' }}</td>
                        <input type="hidden" name="attendance[{{ $i }}][student_id]" value="{{ $student->id }}">
                        <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="present" {{ ($existing->status ?? '') === 'present' ? 'checked' : '' }}></td>
                        <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="absent" {{ ($existing->status ?? '') === 'absent' ? 'checked' : '' }}></td>
                        <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="late" {{ ($existing->status ?? '') === 'late' ? 'checked' : '' }}></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="document.querySelectorAll('input[value=present]').forEach(r=>r.checked=true)" class="border border-green-300 text-green-700 px-4 py-2 rounded-lg text-sm">All Present</button>
                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Save</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
