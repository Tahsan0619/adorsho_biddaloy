@extends('layouts.admin')
@section('title', 'Attendance Report')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Attendance Report</h1>
        <a href="{{ route('admin.reports.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="GET" class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="form-label">Month</label><input type="month" name="month" value="{{ request('month', date('Y-m')) }}" class="form-input"></div>
            <div class="flex items-end"><button type="submit" class="btn-primary w-full">Filter</button></div>
        </div>
    </form>
    @if($data)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Students</p><p class="text-2xl font-bold">{{ $data['total_students'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Average Attendance</p><p class="text-2xl font-bold text-green-600">{{ number_format($data['average_attendance'] ?? 0, 1) }}%</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Present</p><p class="text-2xl font-bold text-blue-600">{{ $data['total_present'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Absent</p><p class="text-2xl font-bold text-red-600">{{ $data['total_absent'] ?? 0 }}</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-3 text-left">Student</th><th class="px-4 py-3 text-left">Class</th><th class="px-4 py-3 text-center">Present</th><th class="px-4 py-3 text-center">Absent</th><th class="px-4 py-3 text-center">Late</th><th class="px-4 py-3 text-center">Rate</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($data['records'] ?? [] as $r)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $r['student_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $r['class_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-center text-green-600">{{ $r['present'] ?? 0 }}</td>
                    <td class="px-4 py-3 text-center text-red-600">{{ $r['absent'] ?? 0 }}</td>
                    <td class="px-4 py-3 text-center text-yellow-600">{{ $r['late'] ?? 0 }}</td>
                    <td class="px-4 py-3 text-center font-medium">{{ number_format($r['rate'] ?? 0, 1) }}%</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
