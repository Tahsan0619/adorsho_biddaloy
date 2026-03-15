@extends('layouts.teacher')
@section('title', 'Create Assignment')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Create Assignment</h1>
        <a href="{{ route('teacher.assignments.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Title *</label><input type="text" name="title" value="{{ old('title') }}" required class="form-input @error('title') border-red-500 @enderror">@error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Due Date *</label><input type="date" name="due_date" value="{{ old('due_date') }}" required class="form-input"></div>
        </div>
        <div>
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-input">{{ old('description') }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Total Marks</label><input type="number" name="total_marks" value="{{ old('total_marks', 100) }}" min="1" class="form-input"></div>
            <div><label class="form-label">Attachment</label><input type="file" name="file" class="form-input"></div>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('teacher.assignments.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Create Assignment</button>
        </div>
    </form>
</div>
@endsection
