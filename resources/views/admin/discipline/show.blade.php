@extends('layouts.admin')
@section('title', 'Discipline Record')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Discipline Record</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.discipline.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-3">Student Information</h3>
                <div class="space-y-2 text-sm">
                    <div><span class="text-gray-500">Name:</span> <span class="font-medium">{{ $record->student->full_name ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Class:</span> <span class="font-medium">{{ $record->student->class->name ?? 'N/A' }}</span></div>
                    <div><span class="text-gray-500">Roll:</span> <span class="font-medium">{{ $record->student->roll_number ?? 'N/A' }}</span></div>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-3">Record Details</h3>
                <div class="space-y-2 text-sm">
                    <div><span class="text-gray-500">Type:</span> <span class="px-2 py-1 rounded-full text-xs {{ $record->type === 'warning' ? 'bg-yellow-100 text-yellow-700' : ($record->type === 'suspension' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700') }}">{{ ucfirst($record->type ?? 'N/A') }}</span></div>
                    <div><span class="text-gray-500">Date:</span> <span class="font-medium">{{ $record->date?->format('d/m/Y') ?? $record->created_at?->format('d/m/Y') }}</span></div>
                    <div><span class="text-gray-500">Reported By:</span> <span class="font-medium">{{ $record->reporter->name ?? 'N/A' }}</span></div>
                </div>
            </div>
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-3">Title</h3>
            <p class="text-gray-700">{{ $record->title ?? 'N/A' }}</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-3">Description</h3>
            <div class="bg-gray-50 rounded-lg p-4 text-gray-700">{{ $record->description ?? 'No description provided.' }}</div>
        </div>
        @if($record->action_taken)
        <div>
            <h3 class="text-lg font-semibold mb-3">Action Taken</h3>
            <div class="bg-blue-50 rounded-lg p-4 text-blue-700">{{ $record->action_taken }}</div>
        </div>
        @endif
        <div class="flex justify-end gap-2">
            <form method="POST" action="{{ route('admin.discipline.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                @csrf @method('DELETE')
                <button type="submit" class="border border-red-300 text-red-600 px-4 py-2 rounded-lg text-sm hover:bg-red-50">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
