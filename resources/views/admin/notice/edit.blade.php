@extends('layouts.admin')
@section('title', 'Edit Notice')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Edit Notice</h1>
        <a href="{{ route('admin.notices.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.notices.update', $notice) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf @method('PUT')
        <div><label class="form-label">Title *</label><input type="text" name="title" value="{{ old('title', $notice->title) }}" required class="form-input"></div>
        <div><label class="form-label">Content *</label><textarea name="content" rows="6" required class="form-input">{{ old('content', $notice->content) }}</textarea></div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Category *</label>
                <select name="category" required class="form-select">
                    @foreach(['general','exam','admission','holiday','event','result','urgent'] as $cat)
                        <option value="{{ $cat }}" {{ $notice->category === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Audience *</label>
                <select name="audience" required class="form-select">
                    @foreach(['all','students','teachers','guardians','public'] as $aud)
                        <option value="{{ $aud }}" {{ $notice->audience === $aud ? 'selected' : '' }}>{{ ucfirst($aud) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @if($notice->attachment)
        <div class="text-sm"><span class="text-gray-500">Current attachment:</span> <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank" class="text-primary-600 hover:underline">View</a></div>
        @endif
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.notices.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
            <button type="submit" class="btn-primary">Update Notice</button>
        </div>
    </form>
</div>
@endsection
