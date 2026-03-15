@extends('layouts.admin')
@section('title', 'Create Routine')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Create Class Routine</h1>
        <a href="{{ route('admin.routine.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.routine.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Class *</label>
                <select name="class_id" required class="form-select">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Subject *</label>
                <select name="subject_id" required class="form-select">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $s)
                        <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Teacher *</label>
                <select name="teacher_id" required class="form-select">
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Day *</label>
                <select name="day_of_week" required class="form-select">
                    @foreach(['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday'] as $day)
                        <option value="{{ strtolower($day) }}" {{ old('day_of_week') === strtolower($day) ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Start Time *</label>
                <input type="time" name="start_time" value="{{ old('start_time') }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">End Time *</label>
                <input type="time" name="end_time" value="{{ old('end_time') }}" required class="form-input">
            </div>
        </div>
        <div>
            <label class="form-label">Room Number</label>
            <input type="text" name="room" value="{{ old('room') }}" class="form-input max-w-xs" placeholder="e.g. Room 101">
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.routine.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Create Routine Slot</button>
        </div>
    </form>
</div>
@endsection
