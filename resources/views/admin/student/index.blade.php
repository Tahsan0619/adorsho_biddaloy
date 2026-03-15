@extends('layouts.admin')
@section('title', 'Students')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900">Students</h1>
        <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Student
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, ID..." class="rounded-lg border-gray-300 text-sm">
            <select name="class_id" class="rounded-lg border-gray-300 text-sm" onchange="this.form.submit()">
                <option value="">All Classes</option>
                @foreach($classes as $class)
                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border-gray-300 text-sm" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Graduated</option>
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Filter</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Student ID</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Name</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden md:table-cell">Class</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden md:table-cell">Section</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden lg:table-cell">Roll</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600 hidden lg:table-cell">Guardian</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($students as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $student->student_id }}</td>
                        <td class="px-4 py-3">
                            <div>
                                <p class="font-medium text-gray-900">{{ $student->full_name }}</p>
                                @if($student->name_bn)<p class="text-xs text-gray-500">{{ $student->name_bn }}</p>@endif
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $student->classRoom->name ?? '-' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $student->section->name ?? '-' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $student->roll_number }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $student->guardian->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">View</a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="text-amber-600 hover:text-amber-800 text-xs font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
        <div class="border-t border-gray-200 px-4 py-3">{{ $students->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
