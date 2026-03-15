@extends('layouts.public')
@section('title', 'Check Result')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Result Check</h1>
        <p class="text-blue-200 mt-2">Search your exam result by Student ID</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl border p-8 mb-8">
            <form action="{{ route('public.result-check') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="student_id" value="{{ request('student_id') }}" class="flex-1 rounded-lg border-gray-300 text-sm" placeholder="Enter Student ID" required>
                <select name="exam_id" class="rounded-lg border-gray-300 text-sm">
                    <option value="">Select Exam</option>
                    @foreach($exams ?? [] as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>{{ $exam->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-blue-700 shrink-0">Check Result</button>
            </form>
        </div>

        @if(isset($result))
            @if($result)
            <div class="bg-white rounded-xl border p-8">
                <div class="text-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">{{ $result->student->user->name ?? '' }}</h2>
                    <p class="text-sm text-gray-500">Class: {{ $result->student->classRoom->name ?? '' }} | Section: {{ $result->student->section->name ?? '' }} | Roll: {{ $result->student->roll_number ?? '' }}</p>
                    <p class="text-sm text-gray-500">Exam: {{ $result->exam->name ?? '' }}</p>
                </div>

                <div class="grid grid-cols-3 gap-4 text-center mb-6">
                    <div class="bg-blue-50 rounded-lg p-4"><p class="text-xs text-gray-500">GPA</p><p class="text-2xl font-bold text-blue-600">{{ number_format($result->gpa, 2) }}</p></div>
                    <div class="bg-green-50 rounded-lg p-4"><p class="text-xs text-gray-500">Grade</p><p class="text-2xl font-bold {{ $result->grade === 'F' ? 'text-red-600' : 'text-green-600' }}">{{ $result->grade }}</p></div>
                    <div class="bg-gray-50 rounded-lg p-4"><p class="text-xs text-gray-500">Total Marks</p><p class="text-2xl font-bold text-gray-900">{{ $result->total_marks }}</p></div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-y"><tr><th class="text-left px-4 py-3">Subject</th><th class="text-center px-4 py-3">Full Marks</th><th class="text-center px-4 py-3">Obtained Marks</th><th class="text-center px-4 py-3">Grade</th><th class="text-center px-4 py-3">Point</th></tr></thead>
                        <tbody class="divide-y">
                            @foreach($result->marks ?? [] as $mark)
                            <tr>
                                <td class="px-4 py-3">{{ $mark->subject->name ?? '' }}</td>
                                <td class="text-center px-4 py-3">{{ $mark->full_marks ?? 100 }}</td>
                                <td class="text-center px-4 py-3 font-semibold">{{ $mark->obtained_marks }}</td>
                                <td class="text-center px-4 py-3"><span class="px-2 py-0.5 rounded text-xs {{ $mark->grade === 'F' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">{{ $mark->grade }}</span></td>
                                <td class="text-center px-4 py-3">{{ $mark->point ?? '' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($result->grade !== 'F')
                <p class="text-center mt-4 text-green-600 font-semibold">Status: PASSED</p>
                @else
                <p class="text-center mt-4 text-red-600 font-semibold">Status: FAILED</p>
                @endif
            </div>
            @else
            <div class="bg-white rounded-xl border p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-gray-500 font-medium">No result found for the given Student ID and Exam.</p>
            </div>
            @endif
        @endif
    </div>
</section>
@endsection
