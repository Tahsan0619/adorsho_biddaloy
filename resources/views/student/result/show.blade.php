@extends('layouts.student')
@section('title', 'Result Details')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ $result->exam->name ?? 'Exam' }} — Result</h1>
        <a href="{{ route('student.results.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-center mb-6">
            <h2 class="text-xl font-bold">{{ config('app.name', 'School Management System') }}</h2>
            <p class="text-gray-600">{{ $result->exam->name ?? '' }} — {{ $result->exam->academicYear->year ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
            <div><span class="text-gray-500">Name:</span> <span class="font-medium">{{ $student->full_name }}</span></div>
            <div><span class="text-gray-500">Class:</span> <span class="font-medium">{{ $student->class->name ?? 'N/A' }}</span></div>
            <div><span class="text-gray-500">Roll:</span> <span class="font-medium">{{ $student->roll_number ?? 'N/A' }}</span></div>
            <div><span class="text-gray-500">Section:</span> <span class="font-medium">{{ $student->section->name ?? 'N/A' }}</span></div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Subject</th>
                        <th class="px-4 py-3 text-center">Full Marks</th>
                        <th class="px-4 py-3 text-center">Obtained</th>
                        <th class="px-4 py-3 text-center">Grade</th>
                        <th class="px-4 py-3 text-center">Grade Point</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php $totalFull = 0; $totalObtained = 0; @endphp
                    @foreach($marks as $mark)
                    @php $totalFull += $mark->full_marks ?? 100; $totalObtained += $mark->obtained_marks ?? 0; @endphp
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $mark->subject->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-center">{{ $mark->full_marks ?? 100 }}</td>
                        <td class="px-4 py-3 text-center">{{ $mark->obtained_marks ?? 0 }}</td>
                        <td class="px-4 py-3 text-center">{{ $mark->grade ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">{{ $mark->grade_point ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 font-semibold">
                    <tr>
                        <td class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-center">{{ $totalFull }}</td>
                        <td class="px-4 py-3 text-center">{{ $totalObtained }}</td>
                        <td class="px-4 py-3 text-center" colspan="2">GPA: {{ number_format($result->gpa ?? 0, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="mt-4 p-4 rounded-lg {{ $result->is_passed ? 'bg-green-50' : 'bg-red-50' }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div><span class="text-gray-500 text-sm">GPA</span><p class="text-2xl font-bold">{{ number_format($result->gpa, 2) }}</p></div>
                <div><span class="text-gray-500 text-sm">Grade</span><p class="text-2xl font-bold">{{ $result->grade }}</p></div>
                <div><span class="text-gray-500 text-sm">Result</span><p class="text-2xl font-bold {{ $result->is_passed ? 'text-green-600' : 'text-red-600' }}">{{ $result->is_passed ? 'Passed' : 'Failed' }}</p></div>
            </div>
        </div>
    </div>
</div>
@endsection
