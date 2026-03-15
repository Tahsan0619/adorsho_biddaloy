@extends('layouts.admin')
@section('title', 'Teachers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900">Teachers</h1>
        <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 text-sm font-medium">+ Add Teacher</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Name</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden md:table-cell">Phone</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden md:table-cell">Designation</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden lg:table-cell">Department</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($teachers as $teacher)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $teacher->name }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $teacher->phone }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $teacher->designation ?? '-' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $teacher->department ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ ($teacher->user->status ?? '') === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($teacher->user->status ?? 'N/A') }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.teachers.show', $teacher) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">View</a>
                                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-amber-600 hover:text-amber-800 text-xs font-medium">Edit</a>
                                <a href="{{ route('admin.teachers.assignments', $teacher) }}" class="text-purple-600 hover:text-purple-800 text-xs font-medium">Assign</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No teachers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($teachers->hasPages())<div class="border-t border-gray-200 px-4 py-3">{{ $teachers->links() }}</div>@endif
    </div>
</div>
@endsection
