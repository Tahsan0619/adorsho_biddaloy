@extends('layouts.admin')
@section('title', 'Class Subjects')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Manage Class Subjects</h1>
        <a href="{{ route('admin.classes.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.class-subjects.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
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
                <label class="form-label">Subject *</label>
                <select name="subject_id" required class="form-select">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->code }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn-primary">Assign Subject to Class</button>
    </form>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold mb-4">Current Assignments</h3>
        @foreach($classes as $cls)
            @if($cls->subjects && $cls->subjects->count())
            <div class="mb-4">
                <h4 class="font-medium text-gray-700 mb-2">{{ $cls->name }}</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($cls->subjects as $subj)
                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm">
                        {{ $subj->name }}
                        <form method="POST" action="{{ route('admin.class-subjects.destroy', [$cls, $subj]) }}" class="inline" onsubmit="return confirm('Remove?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-blue-400 hover:text-red-600">&times;</button>
                        </form>
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
