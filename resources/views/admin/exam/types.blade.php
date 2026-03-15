@extends('layouts.admin')
@section('title', 'Exam Types')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Exam Types</h1>
        <a href="{{ route('admin.exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.exam-types.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div><label class="form-label">Name *</label><input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="e.g. Half Yearly"></div>
            <div><label class="form-label">Short Name</label><input type="text" name="short_name" value="{{ old('short_name') }}" class="form-input" placeholder="e.g. HY"></div>
            <div><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-input"></div>
        </div>
        <button type="submit" class="btn-primary">Add Exam Type</button>
    </form>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Short Name</th>
                    <th class="px-4 py-3 text-left">Sort Order</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($examTypes as $i => $type)
                <tr>
                    <td class="px-4 py-3">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium">{{ $type->name }}</td>
                    <td class="px-4 py-3">{{ $type->short_name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $type->sort_order }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.exam-types.destroy', $type) }}" class="inline" onsubmit="return confirm('Delete this exam type?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No exam types found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
