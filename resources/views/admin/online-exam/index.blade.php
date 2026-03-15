@extends('layouts.admin')
@section('title', 'Online Exams')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Online Exams</h1>
        <a href="{{ route('admin.online-exams.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Create Exam</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Title</th><th class="text-left px-4 py-3 hidden md:table-cell">Subject</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-center px-4 py-3">Questions</th><th class="text-center px-4 py-3 hidden lg:table-cell">Duration</th><th class="text-left px-4 py-3 hidden lg:table-cell">Start</th><th class="text-center px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($onlineExams as $oe)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $oe->title }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $oe->subject->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $oe->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 text-center">{{ $oe->questions_count ?? $oe->questions->count() }}</td>
                        <td class="px-4 py-3 text-center hidden lg:table-cell">{{ $oe->duration_minutes }} min</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $oe->start_time ? \Carbon\Carbon::parse($oe->start_time)->format('d/m/Y H:i') : '-' }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $oe->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ $oe->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.online-exams.show', $oe) }}" class="text-primary-600 hover:underline text-xs">Manage</a>
                            <a href="{{ route('admin.online-exams.results', $oe) }}" class="text-green-600 hover:underline text-xs">Results</a>
                            <form method="POST" action="{{ route('admin.online-exams.destroy', $oe) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-8 text-gray-500">No online exams yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($onlineExams, 'links'))<div class="px-4 py-3 border-t">{{ $onlineExams->links() }}</div>@endif
    </div>
</div>
@endsection
