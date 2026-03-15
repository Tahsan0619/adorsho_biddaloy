@extends('layouts.admin')
@section('title', isset($notice) ? 'Edit Notice' : 'Create Notice')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">{{ isset($notice) ? 'Edit' : 'Create' }} Notice</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ isset($notice) ? route('admin.notices.update', $notice) : route('admin.notices.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @if(isset($notice)) @method('PUT') @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Title</label><input type="text" name="title" value="{{ $notice->title ?? old('title') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Target Audience</label><select name="target" class="w-full rounded-lg border-gray-300 text-sm"><option value="all" {{ ($notice->target ?? old('target')) === 'all' ? 'selected' : '' }}>Everyone</option><option value="teacher" {{ ($notice->target ?? old('target')) === 'teacher' ? 'selected' : '' }}>Teachers</option><option value="student" {{ ($notice->target ?? old('target')) === 'student' ? 'selected' : '' }}>Students</option><option value="guardian" {{ ($notice->target ?? old('target')) === 'guardian' ? 'selected' : '' }}>Guardians</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Publish Date</label><input type="date" name="published_at" value="{{ isset($notice) && $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('Y-m-d') : old('published_at', date('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Content</label><textarea name="content" rows="8" id="notice-editor" class="w-full rounded-lg border-gray-300 text-sm">{{ $notice->content ?? old('content') }}</textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Attachment</label><input type="file" name="attachment" class="w-full text-sm"></div>
                <div class="flex items-center gap-2 pt-6"><input type="checkbox" name="is_active" value="1" {{ ($notice->is_active ?? true) ? 'checked' : '' }} class="rounded text-primary-600"><label class="text-sm">Active</label></div>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.notices.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700">{{ isset($notice) ? 'Update' : 'Create' }} Notice</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script><script>tinymce.init({selector:'#notice-editor',height:300,menubar:false,plugins:'lists link',toolbar:'undo redo | bold italic | bullist numlist | link'});</script>@endpush
@endsection
