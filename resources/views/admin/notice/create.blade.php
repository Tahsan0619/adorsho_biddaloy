@extends('layouts.admin')
@section('title', 'Create Notice')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Create Notice</h1>
        <a href="{{ route('admin.notices.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.notices.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf
        <div><label class="form-label">Title *</label><input type="text" name="title" value="{{ old('title') }}" required class="form-input @error('title') border-red-500 @enderror">@error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
        <div><label class="form-label">Content *</label><textarea name="content" rows="6" required class="form-input @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>@error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Category *</label>
                <select name="category" required class="form-select">
                    @foreach(['general','exam','admission','holiday','event','result','urgent'] as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Audience *</label>
                <select name="audience" required class="form-select">
                    @foreach(['all','students','teachers','guardians','public'] as $aud)
                        <option value="{{ $aud }}" {{ old('audience') === $aud ? 'selected' : '' }}>{{ ucfirst($aud) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div><label class="form-label">Attachment</label><input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="form-input"></div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.notices.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Publish Notice</button>
        </div>
    </form>
</div>
@endsection
