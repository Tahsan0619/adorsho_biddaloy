@extends('layouts.admin')
@section('title', 'Create Gallery Album')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Create Gallery Album</h1>
        <a href="{{ route('admin.galleries.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Title *</label><input type="text" name="title" value="{{ old('title') }}" required class="form-input @error('title') border-red-500 @enderror">@error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div>
                <label class="form-label">Category *</label>
                <select name="category" required class="form-select">
                    <option value="">Select Category</option>
                    @foreach(['sports','cultural','academic','ceremony','general'] as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div><label class="form-label">Description</label><textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea></div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Event Date</label><input type="date" name="event_date" value="{{ old('event_date') }}" class="form-input"></div>
            <div><label class="form-label">Cover Image</label><input type="file" name="cover_image" accept="image/*" class="form-input"></div>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.galleries.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Create Album</button>
        </div>
    </form>
</div>
@endsection
