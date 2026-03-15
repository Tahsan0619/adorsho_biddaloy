@extends('layouts.admin')
@section('title', 'Teacher Attendance')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Teacher Attendance</h1></div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="GET" class="flex flex-wrap gap-3 mb-6">
            <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="rounded-lg border-gray-300 text-sm">
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Load</button>
        </form>
        <form method="POST" action="{{ route('admin.attendance.teacher.store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">ID</th><th class="text-left px-3 py-2">Teacher</th><th class="text-left px-3 py-2 hidden md:table-cell">Designation</th><th class="text-center px-3 py-2">Present</th><th class="text-center px-3 py-2">Absent</th><th class="text-center px-3 py-2">Late</th><th class="text-center px-3 py-2">Leave</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($teachers ?? [] as $i => $teacher)
                        @php $existing = $teacher->todayAttendance ?? null; @endphp
                        <tr>
                            <td class="px-3 py-2">{{ $teacher->employee_id }}</td>
                            <td class="px-3 py-2">{{ $teacher->user->name ?? '' }}</td>
                            <td class="px-3 py-2 hidden md:table-cell">{{ $teacher->designation }}</td>
                            <input type="hidden" name="attendance[{{ $i }}][teacher_id]" value="{{ $teacher->id }}">
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="present" {{ ($existing->status ?? '') === 'present' ? 'checked' : '' }}></td>
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="absent" {{ ($existing->status ?? '') === 'absent' ? 'checked' : '' }}></td>
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="late" {{ ($existing->status ?? '') === 'late' ? 'checked' : '' }}></td>
                            <td class="text-center px-3 py-2"><input type="radio" name="attendance[{{ $i }}][status]" value="leave" {{ ($existing->status ?? '') === 'leave' ? 'checked' : '' }}></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex justify-end"><button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Save Attendance</button></div>
        </form>
    </div>
</div>
@endsection
