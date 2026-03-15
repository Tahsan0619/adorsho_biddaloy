@extends('layouts.admin')
@section('title', 'Exam Result Report')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Exam Result Report</h1>
        <a href="{{ route('admin.reports.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="GET" class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Exam Type</label>
                <select name="exam_type_id" class="form-select">
                    <option value="">All Types</option>
                    @foreach($examTypes as $t)
                        <option value="{{ $t->id }}" {{ request('exam_type_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-select">
                    @foreach($academicYears as $y)
                        <option value="{{ $y->id }}" {{ request('academic_year_id') == $y->id ? 'selected' : '' }}>{{ $y->year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end"><button type="submit" class="btn-primary w-full">Filter</button></div>
        </div>
    </form>
    @if($data)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Students</p><p class="text-2xl font-bold">{{ $data['total'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Passed</p><p class="text-2xl font-bold text-green-600">{{ $data['passed'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Failed</p><p class="text-2xl font-bold text-red-600">{{ $data['failed'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Pass Rate</p><p class="text-2xl font-bold text-blue-600">{{ number_format($data['pass_rate'] ?? 0, 1) }}%</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-3 text-left">Student</th><th class="px-4 py-3 text-left">Class</th><th class="px-4 py-3 text-center">GPA</th><th class="px-4 py-3 text-center">Grade</th><th class="px-4 py-3 text-center">Result</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($data['results'] ?? [] as $r)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $r['student_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $r['class_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-center">{{ number_format($r['gpa'] ?? 0, 2) }}</td>
                    <td class="px-4 py-3 text-center font-medium">{{ $r['grade'] ?? '-' }}</td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 rounded-full text-xs {{ ($r['is_passed'] ?? false) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ($r['is_passed'] ?? false) ? 'Passed' : 'Failed' }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
