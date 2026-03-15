@extends('layouts.admin')
@section('title', 'Academic Years')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Academic Years</h1>
        <a href="{{ route('admin.classes.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.academic-years.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div><label class="form-label">Name *</label><input type="text" name="name" value="{{ old('name') }}" required placeholder="2024" class="form-input"></div>
            <div><label class="form-label">Start Date *</label><input type="date" name="start_date" value="{{ old('start_date') }}" required class="form-input"></div>
            <div><label class="form-label">End Date *</label><input type="date" name="end_date" value="{{ old('end_date') }}" required class="form-input"></div>
        </div>
        <div class="flex items-center gap-2 mb-4">
            <input type="checkbox" name="is_current" value="1" class="rounded border-gray-300 text-primary-600" id="isCurrent">
            <label for="isCurrent" class="text-sm">Set as Current Academic Year</label>
        </div>
        <button type="submit" class="btn-primary">Add Academic Year</button>
    </form>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Year</th>
                    <th class="px-4 py-3 text-left">Start Date</th>
                    <th class="px-4 py-3 text-left">End Date</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($years as $y)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $y->year }}</td>
                    <td class="px-4 py-3">{{ $y->start_date?->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $y->end_date?->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        @if($y->is_current)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Current</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">Inactive</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.academic-years.destroy', $y) }}" class="inline" onsubmit="return confirm('Delete this year?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No academic years found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
