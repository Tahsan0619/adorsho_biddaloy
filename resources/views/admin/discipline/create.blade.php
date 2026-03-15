@extends('layouts.admin')
@section('title', 'Add Discipline Record')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Add Discipline Record</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.discipline.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Student</label><select name="student_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select Student</option>@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->user->name ?? '' }} - {{ $s->classRoom->name ?? '' }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Type</label><select name="type" required class="w-full rounded-lg border-gray-300 text-sm"><option value="negative">Negative</option><option value="positive">Positive</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Title</label><input type="text" name="title" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Date</label><input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 text-sm"></textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Action Taken</label><input type="text" name="action_taken" class="w-full rounded-lg border-gray-300 text-sm" placeholder="e.g., Warning, Suspension"></div>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.discipline.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">Save Record</button>
            </div>
        </form>
    </div>
</div>
@endsection
