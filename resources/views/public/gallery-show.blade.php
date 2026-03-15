@extends('layouts.public')
@section('title', $gallery->title)
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <a href="{{ route('public.gallery') }}" class="text-blue-200 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
            <div>
                <h1 class="text-4xl font-bold">{{ $gallery->title }}</h1>
                @if($gallery->description)<p class="text-blue-200 mt-2">{{ $gallery->description }}</p>@endif
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($gallery->images ?? [] as $image)
            <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 cursor-pointer" onclick="openLightbox('{{ asset('storage/' . $image->image) }}')">
                <img src="{{ asset('storage/' . $image->image) }}" class="w-full h-full object-cover hover:scale-105 transition duration-300" alt="{{ $image->caption ?? '' }}">
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">No images in this album.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Lightbox --}}
<div id="lightbox" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center" onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white text-3xl">&times;</button>
    <img id="lightbox-img" src="" class="max-w-full max-h-[90vh] rounded-lg" alt="" onclick="event.stopPropagation()">
</div>

@push('scripts')
<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').classList.remove('hidden');
    document.getElementById('lightbox').classList.add('flex');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.getElementById('lightbox').classList.remove('flex');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeLightbox(); });
</script>
@endpush
@endsection
