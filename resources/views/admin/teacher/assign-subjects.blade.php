@extends('layouts.admin')
@section('title', 'Assign Subjects to Teachers')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Assign Subjects to Teachers</h1>
        <a href="{{ route('admin.teachers.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.teachers.assignments.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Teacher *</label>
                <select name="teacher_id" required class="form-select">
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Class *</label>
                <select name="class_id" required class="form-select">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Academic Year *</label>
                <select name="academic_year_id" required class="form-select">
                    @foreach($academicYears as $y)
                        <option value="{{ $y->id }}" {{ $y->is_current ? 'selected' : '' }}>{{ $y->year }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Assign</button>
        </div>
    </form>
    @if($currentAssignments->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4">Current Assignments</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Teacher</th>
                        <th class="px-4 py-3 text-left">Class</th>
                        <th class="px-4 py-3 text-left">Subject</th>
                        <th class="px-4 py-3 text-left">Year</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($currentAssignments as $a)
                    <tr>
                        <td class="px-4 py-3">{{ $a->teacher->full_name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $a->class->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $a->subject->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $a->academicYear->year ?? 'N/A' }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.teachers.assignments.destroy', $a) }}" class="inline" onsubmit="return confirm('Remove this assignment?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
