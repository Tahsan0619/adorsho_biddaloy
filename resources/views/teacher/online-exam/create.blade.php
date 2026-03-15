@extends('layouts.teacher')
@section('title', 'Create Online Exam')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Create Online Exam</h1>
        <a href="{{ route('teacher.online-exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('teacher.online-exams.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Title *</label><input type="text" name="title" value="{{ old('title') }}" required class="form-input"></div>
            <div><label class="form-label">Duration (minutes) *</label><input type="number" name="duration" value="{{ old('duration', 30) }}" required min="5" class="form-input"></div>
        </div>
        <div>
            <label class="form-label">Description</label>
            <textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Start Time *</label><input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required class="form-input"></div>
            <div><label class="form-label">End Time *</label><input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required class="form-input"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Total Marks</label><input type="number" name="total_marks" value="{{ old('total_marks', 100) }}" min="1" class="form-input"></div>
            <div><label class="form-label">Pass Marks</label><input type="number" name="pass_marks" value="{{ old('pass_marks', 40) }}" min="0" class="form-input"></div>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('teacher.online-exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Create Exam</button>
        </div>
    </form>
</div>
@endsection
