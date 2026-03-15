@extends('layouts.public')
@section('title', 'Events')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Events</h1>
        <p class="text-blue-200 mt-2">Stay informed about upcoming events</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($events ?? [] as $event)
            <div class="bg-white rounded-xl border hover:shadow-lg transition overflow-hidden">
                @if($event->image)
                <div class="aspect-video bg-gray-100"><img src="{{ asset('storage/' . $event->image) }}" class="w-full h-full object-cover" alt=""></div>
                @endif
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 rounded-lg bg-blue-600 text-white flex flex-col items-center justify-center shrink-0">
                            <span class="text-sm font-bold leading-none">{{ $event->start_date->format('d') }}</span>
                            <span class="text-xs">{{ $event->start_date->format('M') }}</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $event->title }}</h3>
                            <p class="text-xs text-gray-500">{{ $event->start_date->format('h:i A') }} {{ $event->venue ? '• ' . $event->venue : '' }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500">{{ Str::limit($event->description, 150) }}</p>
                    @if($event->start_date > now())
                    <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">Upcoming</span>
                    @else
                    <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-500">Past Event</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">No events posted yet.</div>
            @endforelse
        </div>
        @if(method_exists($events ?? collect(), 'links'))
        <div class="mt-8">{{ $events->links() }}</div>
        @endif
    </div>
</section>
@endsection
