@extends('layouts.admin')
@section('title', 'Create Online Exam')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Create Online Exam</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.online-exams.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Title *</label><input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label><select name="subject_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Class *</label><select name="class_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label><input type="number" name="duration_minutes" value="{{ old('duration_minutes', 30) }}" required min="5" max="180" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Academic Year *</label><select name="academic_year_id" required class="w-full rounded-lg border-gray-300 text-sm">@foreach($academicYears as $ay)<option value="{{ $ay->id }}" {{ old('academic_year_id') == $ay->id ? 'selected' : '' }}>{{ $ay->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Total Marks *</label><input type="number" name="total_marks" value="{{ old('total_marks', 100) }}" required min="1" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Pass Marks *</label><input type="number" name="pass_marks" value="{{ old('pass_marks', 40) }}" required min="0" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Time *</label><input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">End Time *</label><input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Instructions</label><textarea name="instructions" rows="3" class="w-full rounded-lg border-gray-300 text-sm">{{ old('instructions') }}</textarea></div>
                <div class="flex items-center gap-2"><input type="checkbox" name="shuffle_questions" value="1" {{ old('shuffle_questions') ? 'checked' : '' }} class="rounded text-primary-600"><label class="text-sm">Shuffle Questions</label></div>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.online-exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Create</button>
            </div>
        </form>
    </div>
</div>
@endsection
