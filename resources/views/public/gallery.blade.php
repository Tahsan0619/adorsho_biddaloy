@extends('layouts.public')
@section('title', 'Photo Gallery')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Photo Gallery</h1>
        <p class="text-blue-200 mt-2">Glimpses of our school life</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($galleries ?? [] as $gallery)
            <a href="{{ route('public.gallery.show', $gallery) }}" class="group">
                <div class="bg-white rounded-xl border overflow-hidden hover:shadow-lg transition">
                    <div class="aspect-video bg-gray-100 overflow-hidden">
                        @if($gallery->cover_image)
                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="">
                        @elseif($gallery->images && $gallery->images->count())
                        <img src="{{ asset('storage/' . $gallery->images->first()->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="">
                        @else
                        <div class="w-full h-full flex items-center justify-center"><svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition">{{ $gallery->title }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $gallery->images_count ?? $gallery->images->count() }} photos &bull; {{ $gallery->created_at->format('d M, Y') }}</p>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">Gallery albums will be posted soon.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
