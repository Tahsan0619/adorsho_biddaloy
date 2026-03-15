@extends('layouts.admin')
@section('title', 'Classes & Sections')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Classes, Sections & Subjects</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Classes --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Classes</h3>
            <form method="POST" action="{{ route('admin.classes.store') }}" class="flex gap-2 mb-4">
                @csrf
                <input type="text" name="name" required placeholder="Class name" class="flex-1 rounded-lg border-gray-300 text-sm">
                <input type="number" name="numeric_name" placeholder="#" class="w-16 rounded-lg border-gray-300 text-sm">
                <button type="submit" class="bg-primary-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-primary-700">Add</button>
            </form>
            <ul class="space-y-2">
                @foreach($classes as $class)
                <li class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <span class="text-sm font-medium">{{ $class->name }}</span>
                    <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-500 text-xs">Delete</button></form>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- Sections --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Sections</h3>
            <form method="POST" action="{{ route('admin.sections.store') }}" class="space-y-2 mb-4">
                @csrf
                <select name="class_id" required class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">Select Class</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
                <div class="flex gap-2">
                    <input type="text" name="name" required placeholder="Section name (A, B)" class="flex-1 rounded-lg border-gray-300 text-sm">
                    <button type="submit" class="bg-primary-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-primary-700">Add</button>
                </div>
            </form>
            <ul class="space-y-2">
                @foreach($sections as $section)
                <li class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <span class="text-sm"><span class="font-medium">{{ $section->name }}</span> <span class="text-gray-500">({{ $section->classRoom->name ?? '' }})</span></span>
                    <form method="POST" action="{{ route('admin.sections.destroy', $section) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-500 text-xs">Delete</button></form>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- Subjects --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Subjects</h3>
            <form method="POST" action="{{ route('admin.subjects.store') }}" class="space-y-2 mb-4">
                @csrf
                <input type="text" name="name" required placeholder="Subject name" class="w-full rounded-lg border-gray-300 text-sm">
                <div class="flex gap-2">
                    <input type="text" name="code" placeholder="Code" class="flex-1 rounded-lg border-gray-300 text-sm">
                    <select name="type" class="flex-1 rounded-lg border-gray-300 text-sm">
                        <option value="mandatory">Mandatory</option>
                        <option value="optional">Optional</option>
                    </select>
                    <button type="submit" class="bg-primary-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-primary-700">Add</button>
                </div>
            </form>
            <ul class="space-y-2">
                @foreach($subjects as $subject)
                <li class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <span class="text-sm"><span class="font-medium">{{ $subject->name }}</span> <span class="text-gray-400">({{ $subject->code ?? '' }})</span></span>
                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-500 text-xs">Delete</button></form>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
