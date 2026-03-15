@extends('layouts.admin')
@section('title', 'Attendance')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Student Attendance</h1></div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-6">
            <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <select name="section_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Sections</option>@foreach($sections ?? [] as $s)<option value="{{ $s->id }}" {{ request('section_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select>
            <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="rounded-lg border-gray-300 text-sm">
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Load</button>
            <a href="{{ route('admin.reports.attendance') }}" class="text-center border border-gray-300 rounded-lg text-sm py-2 hover:bg-gray-50">Monthly Report</a>
        </form>

        @if(request('class_id'))
        <form method="POST" action="{{ route('admin.attendance.store') }}">
            @csrf
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">
            <input type="hidden" name="section_id" value="{{ request('section_id') }}">
            <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Roll</th><th class="text-left px-3 py-2">Student</th><th class="text-center px-3 py-2">Present</th><th class="text-center px-3 py-2">Absent</th><th class="text-center px-3 py-2">Late</th><th class="text-center px-3 py-2">Leave</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($students ?? [] as $i => $student)
                        @php $existing = $student->todayAttendance ?? null; @endphp
                        <tr>
                            <td class="px-3 py-2">{{ $student->roll_number }}</td>
                            <td class="px-3 py-2">{{ $student->user->name ?? '' }}</td>
                            <input type="hidden" name="attendance[{{ $i }}][student_id]" value="{{ $student->id }}">
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="present" {{ ($existing->status ?? '') === 'present' ? 'checked' : '' }} class="text-green-600"></td>
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="absent" {{ ($existing->status ?? '') === 'absent' ? 'checked' : '' }} class="text-red-600"></td>
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="late" {{ ($existing->status ?? '') === 'late' ? 'checked' : '' }} class="text-yellow-600"></td>
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="leave" {{ ($existing->status ?? '') === 'leave' ? 'checked' : '' }} class="text-blue-600"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="document.querySelectorAll('input[value=present]').forEach(r=>r.checked=true)" class="border border-green-300 text-green-700 px-4 py-2 rounded-lg text-sm hover:bg-green-50">Mark All Present</button>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Save Attendance</button>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection
