@extends('layouts.teacher')
@section('title', 'Online Exam Results')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Results: {{ $exam->title ?? 'Online Exam' }}</h1>
        <a href="{{ route('teacher.online-exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Attempts</p><p class="text-2xl font-bold">{{ $attempts->count() }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Average Score</p><p class="text-2xl font-bold text-emerald-600">{{ $attempts->count() > 0 ? number_format($attempts->avg('score'), 1) : 0 }}%</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Pass Rate</p><p class="text-2xl font-bold text-blue-600">{{ $attempts->count() > 0 ? number_format($attempts->where('score', '>=', 40)->count() / $attempts->count() * 100, 1) : 0 }}%</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Student</th>
                    <th class="px-4 py-3 text-center">Score</th>
                    <th class="px-4 py-3 text-center">Correct</th>
                    <th class="px-4 py-3 text-center">Wrong</th>
                    <th class="px-4 py-3 text-left">Submitted</th>
                    <th class="px-4 py-3 text-center">Result</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($attempts as $i => $a)
                <tr>
                    <td class="px-4 py-3">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium">{{ $a->student->full_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-center font-bold">{{ number_format($a->score ?? 0, 1) }}%</td>
                    <td class="px-4 py-3 text-center text-green-600">{{ $a->correct_answers ?? 0 }}</td>
                    <td class="px-4 py-3 text-center text-red-600">{{ $a->wrong_answers ?? 0 }}</td>
                    <td class="px-4 py-3">{{ $a->created_at?->format('d/m/Y h:i A') }}</td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 rounded-full text-xs {{ ($a->score ?? 0) >= 40 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ($a->score ?? 0) >= 40 ? 'Passed' : 'Failed' }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No attempts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
