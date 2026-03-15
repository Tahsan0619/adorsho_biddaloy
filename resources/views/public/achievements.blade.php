@extends('layouts.public')
@section('title', 'Achievements')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Our Achievements</h1>
        <p class="text-blue-200 mt-2">Celebrating our students' and institution's success</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($achievements ?? [] as $achievement)
            <div class="bg-white rounded-xl border hover:shadow-lg transition p-6 text-center">
                @if($achievement->image)
                <img src="{{ asset('storage/' . $achievement->image) }}" class="w-20 h-20 mx-auto rounded-full object-cover mb-4" alt="">
                @else
                <div class="w-20 h-20 mx-auto rounded-full bg-yellow-100 flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                @endif
                <h3 class="font-semibold text-gray-900 mb-2">{{ $achievement->title }}</h3>
                <p class="text-sm text-gray-500 mb-3">{{ $achievement->description }}</p>
                @if($achievement->year)<p class="text-xs text-blue-600 font-medium">{{ $achievement->year }}</p>@endif
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">Achievements will be updated soon.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
