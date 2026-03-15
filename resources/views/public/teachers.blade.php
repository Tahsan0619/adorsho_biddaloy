@extends('layouts.public')
@section('title', 'Our Teachers')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Our Teachers</h1>
        <p class="text-blue-200 mt-2">Meet our dedicated team of educators</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($teachers ?? [] as $teacher)
            <div class="bg-white rounded-xl border hover:shadow-lg transition overflow-hidden">
                <div class="aspect-square bg-gray-100">
                    @if($teacher->user->avatar)
                    <img src="{{ asset('storage/' . $teacher->user->avatar) }}" class="w-full h-full object-cover" alt="">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <span class="text-5xl font-bold text-gray-300">{{ strtoupper(substr($teacher->user->name, 0, 1)) }}</span>
                    </div>
                    @endif
                </div>
                <div class="p-4 text-center">
                    <h3 class="font-semibold text-gray-900">{{ $teacher->user->name }}</h3>
                    @if($teacher->user->name_bn)<p class="text-sm text-gray-500">{{ $teacher->user->name_bn }}</p>@endif
                    <p class="text-sm text-blue-600 mt-1">{{ $teacher->designation ?? 'Teacher' }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $teacher->department ?? '' }}</p>
                    @if($teacher->qualification)
                    <p class="text-xs text-gray-500 mt-1">{{ $teacher->qualification }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">Teacher profiles will be updated soon.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
