@extends('layouts.admin')
@section('title', $gallery->title)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">{{ $gallery->title }}</h1><p class="text-sm text-gray-500">{{ $gallery->description }}</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.galleries.images.upload', $gallery) }}" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-end">
            @csrf
            <div class="flex-1 min-w-[200px]"><label class="block text-sm font-medium text-gray-700 mb-1">Upload Images</label><input type="file" name="images[]" multiple accept="image/*" required class="w-full text-sm"></div>
            <input type="text" name="caption" placeholder="Caption (optional)" class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">Upload</button>
        </form>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($gallery->images as $img)
        <div class="relative group rounded-xl overflow-hidden border border-gray-200">
            <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $img->caption }}" class="w-full h-32 object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center">
                <form method="POST" action="{{ route('admin.galleries.images.destroy', $img) }}" onsubmit="return confirm('Delete?')" class="opacity-0 group-hover:opacity-100">@csrf @method('DELETE')<button class="bg-red-600 text-white px-3 py-1 rounded text-xs">Delete</button></form>
            </div>
            @if($img->caption)<p class="text-xs text-gray-500 p-2">{{ $img->caption }}</p>@endif
        </div>
        @endforeach
    </div>
</div>
@endsection
