@extends('layouts.admin')
@section('title', 'Gallery')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Gallery</h1>
        <button onclick="document.getElementById('createModal').classList.remove('hidden')" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Create Album</button>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleries as $g)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="h-40 bg-gray-100 flex items-center justify-center">
                @if($g->images->first())<img src="{{ asset('storage/'.$g->images->first()->image_path) }}" class="w-full h-full object-cover" alt="">@else<span class="text-gray-400 text-sm">No images</span>@endif
            </div>
            <div class="p-4">
                <h3 class="font-semibold text-gray-900">{{ $g->title }}</h3>
                <p class="text-xs text-gray-500">{{ $g->images_count ?? $g->images->count() }} photos &middot; {{ $g->created_at->format('d/m/Y') }}</p>
                <div class="flex gap-2 mt-2">
                    <a href="{{ route('admin.galleries.show', $g) }}" class="text-primary-600 hover:underline text-xs">Manage</a>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $g) }}" onsubmit="return confirm('Delete album and all images?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">No albums yet. Create one to get started.</div>
        @endforelse
    </div>

    <div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="font-semibold text-gray-900 mb-4">Create Album</h3>
            <form method="POST" action="{{ route('admin.galleries.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="title" required placeholder="Album Title" class="w-full rounded-lg border-gray-300 text-sm">
                <textarea name="description" placeholder="Description" rows="2" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                <div class="flex gap-2 justify-end"><button type="button" onclick="document.getElementById('createModal').classList.add('hidden')" class="border border-gray-300 px-4 py-2 rounded-lg text-sm">Cancel</button><button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">Create</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
