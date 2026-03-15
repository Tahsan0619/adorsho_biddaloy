@extends('layouts.admin')
@section('title', 'Results')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Results</h1></div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
            <select name="exam_id" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm"><option value="">All Exams</option>@foreach($exams as $e)<option value="{{ $e->id }}" {{ request('exam_id') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>@endforeach</select>
            <select name="class_id" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <select name="section_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Sections</option>@foreach($sections ?? [] as $s)<option value="{{ $s->id }}" {{ request('section_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select>
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Filter</button>
        </form>

        @if(request('exam_id') && request('class_id'))
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Roll</th><th class="text-left px-3 py-2">Student</th>@foreach($subjects ?? [] as $sub)<th class="text-center px-3 py-2">{{ $sub->name }}</th>@endforeach<th class="text-center px-3 py-2">Total</th><th class="text-center px-3 py-2">GPA</th><th class="text-center px-3 py-2">Grade</th><th class="px-3 py-2">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($results ?? [] as $result)
                    <tr>
                        <td class="px-3 py-2">{{ $result->student->roll_number ?? '' }}</td>
                        <td class="px-3 py-2">{{ $result->student->user->name ?? '' }}</td>
                        @foreach($subjects ?? [] as $sub)
                        <td class="text-center px-3 py-2">{{ $result->marks->firstWhere('subject_id', $sub->id)?->obtained_marks ?? '-' }}</td>
                        @endforeach
                        <td class="text-center px-3 py-2 font-semibold">{{ $result->total_marks }}</td>
                        <td class="text-center px-3 py-2 font-semibold">{{ number_format($result->gpa, 2) }}</td>
                        <td class="text-center px-3 py-2"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $result->grade === 'F' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">{{ $result->grade }}</span></td>
                        <td class="px-3 py-2"><a href="{{ route('admin.results.marksheet', [$result->student_id, $result->exam_id]) }}" class="text-primary-600 hover:underline text-xs">Marksheet</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="{{ 5 + count($subjects ?? []) }}" class="text-center py-8 text-gray-500">No results found. Select exam and class first.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <p class="text-center text-gray-500 py-8">Select an exam and class to view results.</p>
        @endif
    </div>
</div>
@endsection
