@extends('layouts.admin')
@section('title', 'Student Marksheet')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Marksheet</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.results.marksheet.download', [$student, $exam]) }}" class="btn-primary">Download PDF</a>
            <a href="{{ route('admin.results.review', $exam) }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-center mb-6">
            <h2 class="text-xl font-bold">{{ config('app.name', 'School Management System') }}</h2>
            <p class="text-gray-600">{{ $exam->name ?? 'Examination' }} — Academic Year {{ $exam->academicYear->year ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
            <div><span class="text-gray-500">Student Name:</span> <span class="font-medium">{{ $student->full_name }}</span></div>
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
                        <th class="px-4 py-3 text-center">Obtained Marks</th>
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
                        <td class="px-4 py-3 text-center" colspan="2">
                            @if($result)
                                GPA: {{ number_format($result->gpa ?? 0, 2) }} | Grade: {{ $result->grade ?? '-' }}
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @if($result)
        <div class="mt-4 p-4 bg-gray-50 rounded-lg text-sm">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><span class="text-gray-500">GPA:</span> <span class="font-bold text-lg">{{ number_format($result->gpa, 2) }}</span></div>
                <div><span class="text-gray-500">Grade:</span> <span class="font-bold text-lg">{{ $result->grade }}</span></div>
                <div><span class="text-gray-500">Result:</span> <span class="font-bold text-lg {{ $result->is_passed ? 'text-green-600' : 'text-red-600' }}">{{ $result->is_passed ? 'Passed' : 'Failed' }}</span></div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
