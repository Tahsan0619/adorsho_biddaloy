@extends('layouts.admin')
@section('title', 'Exams')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900">Exams</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.exam-types.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300">Exam Types</a>
            <a href="{{ route('admin.exams.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700">+ Create Exam</a>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b"><tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Name</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600 hidden md:table-cell">Type</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600 hidden md:table-cell">Class</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Start</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($exams as $exam)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $exam->name }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $exam->examType->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $exam->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($exam->start_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 text-xs rounded-full font-medium {{ $exam->status === 'completed' ? 'bg-green-100 text-green-700' : ($exam->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">{{ ucfirst($exam->status) }}</span></td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.exams.show', $exam) }}" class="text-blue-600 text-xs font-medium">Manage</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No exams yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($exams->hasPages())<div class="border-t px-4 py-3">{{ $exams->links() }}</div>@endif
    </div>
</div>
@endsection
