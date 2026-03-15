@extends('layouts.admin')
@section('title', 'Transport Assignments')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Transport Assignments</h1>
        <a href="{{ route('admin.transport.routes') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Manage Routes</a>
    </div>
    <form method="POST" action="{{ route('admin.transport.assignments.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <h3 class="font-semibold mb-4">Assign Transport</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div>
                <label class="form-label">Student *</label>
                <select name="student_id" required class="form-select">
                    <option value="">Select Student</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->class->name ?? '' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Route *</label>
                <select name="route_id" required class="form-select">
                    <option value="">Select Route</option>
                    @foreach($routes as $r)
                        <option value="{{ $r->id }}">{{ $r->route_name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="form-label">Pickup Stop</label><input type="text" name="pickup_stop" value="{{ old('pickup_stop') }}" class="form-input"></div>
            <div>
                <label class="form-label">Academic Year *</label>
                <select name="academic_year_id" required class="form-select">
                    @foreach($academicYears as $y)
                        <option value="{{ $y->id }}" {{ $y->is_current ? 'selected' : '' }}>{{ $y->year }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn-primary">Assign</button>
    </form>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Student</th>
                    <th class="px-4 py-3 text-left">Class</th>
                    <th class="px-4 py-3 text-left">Route</th>
                    <th class="px-4 py-3 text-left">Pickup Stop</th>
                    <th class="px-4 py-3 text-left">Year</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($assignments as $a)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $a->student->full_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $a->student->class->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $a->route->route_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $a->pickup_stop ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $a->academicYear->year ?? 'N/A' }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.transport.assignments.destroy', $a) }}" class="inline" onsubmit="return confirm('Remove?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Remove</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No transport assignments found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($assignments->hasPages())
        <div class="px-4 py-3 border-t">{{ $assignments->links() }}</div>
        @endif
    </div>
</div>
@endsection
