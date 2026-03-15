@extends('layouts.admin')
@section('title', 'Student Attendance')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Student Attendance</h1>
        <a href="{{ route('admin.attendance.teacher') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Teacher Attendance</a>
    </div>
    <form method="GET" class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Class *</label>
                <select name="class_id" required class="form-select">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Section</label>
                <select name="section_id" class="form-select">
                    <option value="">All Sections</option>
                </select>
            </div>
            <div><label class="form-label">Date</label><input type="date" name="date" value="{{ $date }}" class="form-input"></div>
            <div class="flex items-end"><button type="submit" class="btn-primary w-full">Load Students</button></div>
        </div>
    </form>
    @if($students->count())
    <form method="POST" action="{{ route('admin.attendance.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
        <input type="hidden" name="section_id" value="{{ request('section_id') }}">
        <input type="hidden" name="date" value="{{ $date }}">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Roll</th>
                        <th class="px-4 py-3 text-left">Student Name</th>
                        <th class="px-4 py-3 text-center">Present</th>
                        <th class="px-4 py-3 text-center">Absent</th>
                        <th class="px-4 py-3 text-center">Late</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($students as $i => $s)
                    @php $record = $attendanceRecords[$s->id] ?? null; @endphp
                    <tr>
                        <td class="px-4 py-3">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">{{ $s->roll_number ?? '-' }}</td>
                        <td class="px-4 py-3 font-medium">{{ $s->full_name }}</td>
                        <td class="px-4 py-3 text-center">
                            <input type="hidden" name="students[{{ $s->id }}][student_id]" value="{{ $s->id }}">
                            <input type="radio" name="students[{{ $s->id }}][status]" value="present" {{ !$record || $record->status === 'present' ? 'checked' : '' }} class="text-green-600">
                        </td>
                        <td class="px-4 py-3 text-center"><input type="radio" name="students[{{ $s->id }}][status]" value="absent" {{ $record && $record->status === 'absent' ? 'checked' : '' }} class="text-red-600"></td>
                        <td class="px-4 py-3 text-center"><input type="radio" name="students[{{ $s->id }}][status]" value="late" {{ $record && $record->status === 'late' ? 'checked' : '' }} class="text-yellow-600"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="flex justify-end mt-4">
            <button type="submit" class="btn-primary">Save Attendance</button>
        </div>
    </form>
    @elseif(request('class_id'))
    <div class="bg-white rounded-xl border border-gray-200 p-8 text-center text-gray-500">No active students found in this class.</div>
    @endif
</div>
@endsection
