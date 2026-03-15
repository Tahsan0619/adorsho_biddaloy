@extends('layouts.admin')
@section('title', 'Assignments')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Assignments</h1>
        <a href="{{ route('admin.assignments.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Create Assignment</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="class_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <select name="subject_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Subjects</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select>
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Filter</button>
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Title</th><th class="text-left px-4 py-3 hidden md:table-cell">Subject</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3 hidden lg:table-cell">Teacher</th><th class="text-left px-4 py-3">Deadline</th><th class="text-center px-4 py-3">Submissions</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($assignments as $a)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $a->title }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $a->subject->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $a->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $a->teacher->user->name ?? '' }}</td>
                        <td class="px-4 py-3"><span class="{{ \Carbon\Carbon::parse($a->deadline)->isPast() ? 'text-red-600' : '' }}">{{ \Carbon\Carbon::parse($a->deadline)->format('d/m/Y') }}</span></td>
                        <td class="px-4 py-3 text-center">{{ $a->submissions_count ?? $a->submissions->count() }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.assignments.show', $a) }}" class="text-primary-600 hover:underline text-xs">View</a>
                            <form method="POST" action="{{ route('admin.assignments.destroy', $a) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No assignments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($assignments, 'links'))<div class="px-4 py-3 border-t">{{ $assignments->withQueryString()->links() }}</div>@endif
    </div>
</div>
@endsection
