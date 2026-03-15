@extends('layouts.admin')
@section('title', 'Student Progress Report')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Student Progress Report</h1>
        <a href="{{ route('admin.reports.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    @if($student)
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center gap-4 mb-6">
            @if($student->photo)
                <img src="{{ asset('storage/'.$student->photo) }}" class="w-16 h-16 rounded-full object-cover">
            @else
                <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center"><svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></div>
            @endif
            <div>
                <h2 class="text-xl font-bold">{{ $student->full_name }}</h2>
                <p class="text-gray-500">{{ $student->class->name ?? 'N/A' }} | Roll: {{ $student->roll_number ?? 'N/A' }}</p>
            </div>
        </div>
        <h3 class="text-lg font-semibold mb-4">Exam Performance History</h3>
        @if($student->results && $student->results->count())
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr><th class="px-4 py-3 text-left">Exam</th><th class="px-4 py-3 text-center">GPA</th><th class="px-4 py-3 text-center">Grade</th><th class="px-4 py-3 text-center">Result</th><th class="px-4 py-3 text-center">Position</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($student->results as $result)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $result->exam->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-center">{{ number_format($result->gpa, 2) }}</td>
                        <td class="px-4 py-3 text-center font-medium">{{ $result->grade }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-1 rounded-full text-xs {{ $result->is_passed ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $result->is_passed ? 'Passed' : 'Failed' }}</span></td>
                        <td class="px-4 py-3 text-center">{{ $result->position ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500 text-center py-8">No exam results found for this student.</p>
        @endif
        <h3 class="text-lg font-semibold mb-4 mt-6">Attendance Summary</h3>
        @if($student->attendances && $student->attendances->count())
            @php
                $present = $student->attendances->where('status', 'present')->count();
                $total = $student->attendances->count();
                $rate = $total > 0 ? ($present / $total * 100) : 0;
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-green-50 rounded-lg p-4 text-center"><p class="text-sm text-gray-500">Present</p><p class="text-xl font-bold text-green-600">{{ $present }}</p></div>
                <div class="bg-red-50 rounded-lg p-4 text-center"><p class="text-sm text-gray-500">Absent</p><p class="text-xl font-bold text-red-600">{{ $total - $present }}</p></div>
                <div class="bg-blue-50 rounded-lg p-4 text-center"><p class="text-sm text-gray-500">Attendance Rate</p><p class="text-xl font-bold text-blue-600">{{ number_format($rate, 1) }}%</p></div>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No attendance records found.</p>
        @endif
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="GET" class="max-w-md">
            <label class="form-label">Search Student (by ID or Roll Number)</label>
            <div class="flex gap-2">
                <input type="text" name="student_id" placeholder="Enter student ID" class="form-input flex-1">
                <button type="submit" class="btn-primary">Search</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
