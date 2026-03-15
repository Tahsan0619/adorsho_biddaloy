@extends('layouts.admin')
@section('title', isset($assignment) ? 'Edit Assignment' : 'Create Assignment')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">{{ isset($assignment) ? 'Edit' : 'Create' }} Assignment</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ isset($assignment) ? route('admin.assignments.update', $assignment) : route('admin.assignments.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @if(isset($assignment)) @method('PUT') @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Title</label><input type="text" name="title" value="{{ $assignment->title ?? old('title') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Class</label><select name="class_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ ($assignment->class_id ?? old('class_id')) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject</label><select name="subject_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ ($assignment->subject_id ?? old('subject_id')) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Teacher</label><select name="teacher_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select</option>@foreach($teachers as $t)<option value="{{ $t->id }}" {{ ($assignment->teacher_id ?? old('teacher_id')) == $t->id ? 'selected' : '' }}>{{ $t->user->name ?? '' }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Deadline</label><input type="date" name="deadline" value="{{ isset($assignment) ? \Carbon\Carbon::parse($assignment->deadline)->format('Y-m-d') : old('deadline') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Total Marks</label><input type="number" name="total_marks" value="{{ $assignment->total_marks ?? old('total_marks', 100) }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Attachment</label><input type="file" name="attachment" class="w-full text-sm"></div>
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="4" class="w-full rounded-lg border-gray-300 text-sm">{{ $assignment->description ?? old('description') }}</textarea></div>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.assignments.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">{{ isset($assignment) ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
