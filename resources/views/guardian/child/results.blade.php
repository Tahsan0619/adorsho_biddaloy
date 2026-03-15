@extends('layouts.guardian')
@section('title', $child->user->name . ' - Results')
@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('guardian.dashboard') }}" class="text-gray-500 hover:text-gray-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $child->user->name }}'s Results</h1>
            <p class="text-sm text-gray-500">{{ $child->classRoom->name ?? '' }} | {{ $child->section->name ?? '' }} | Roll: {{ $child->roll_number }}</p>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($results ?? [] as $result)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4">
                <div><h3 class="font-semibold text-gray-900">{{ $result->exam->name ?? '' }}</h3><p class="text-xs text-gray-500">{{ $result->exam->examType->name ?? '' }}</p></div>
                <div class="flex gap-4 mt-2 sm:mt-0 text-center">
                    <div><p class="text-xs text-gray-500">Total</p><p class="font-bold text-lg">{{ $result->total_marks }}</p></div>
                    <div><p class="text-xs text-gray-500">GPA</p><p class="font-bold text-lg text-blue-600">{{ number_format($result->gpa, 2) }}</p></div>
                    <div><p class="text-xs text-gray-500">Grade</p><p class="font-bold text-lg {{ $result->grade === 'F' ? 'text-red-600' : 'text-green-600' }}">{{ $result->grade }}</p></div>
                    <div><p class="text-xs text-gray-500">Position</p><p class="font-bold text-lg">{{ $result->position ?? '-' }}</p></div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Subject</th><th class="text-center px-3 py-2">Full Marks</th><th class="text-center px-3 py-2">Obtained</th><th class="text-center px-3 py-2">Grade</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($result->marks ?? [] as $mark)
                        <tr><td class="px-3 py-2">{{ $mark->subject->name ?? '' }}</td><td class="text-center px-3 py-2">{{ $mark->full_marks ?? 100 }}</td><td class="text-center px-3 py-2 font-semibold">{{ $mark->obtained_marks }}</td><td class="text-center px-3 py-2"><span class="px-2 py-0.5 rounded text-xs {{ $mark->grade === 'F' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">{{ $mark->grade }}</span></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-500">No results published yet.</div>
        @endforelse
    </div>
</div>
@endsection
