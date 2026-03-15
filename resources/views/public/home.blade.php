@extends('layouts.public')
@section('title', 'Home')
@section('content')
{{-- Hero Section --}}
<section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100"><circle cx="80" cy="20" r="30"/><circle cx="20" cy="80" r="20"/></svg>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">{{ $settings->school_name ?? 'School Management System' }}</h1>
                <p class="mt-4 text-lg text-blue-100 max-w-lg">{{ $settings->school_slogan ?? 'Empowering education through technology and innovation.' }}</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('public.admission') }}" class="bg-white text-blue-900 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">Apply Now</a>
                    <a href="{{ route('public.about') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition">Learn More</a>
                </div>
            </div>
            <div class="hidden lg:block">
                @if($settings->hero_image ?? false)
                <img src="{{ asset('storage/' . $settings->hero_image) }}" alt="" class="rounded-2xl shadow-2xl">
                @else
                <div class="bg-blue-700 rounded-2xl p-12 text-center">
                    <svg class="w-48 h-48 mx-auto text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 14l9-5-9-5-9 5 9 5zm0 7l-9-5 9 5 9-5-9 5zm0-7l9-5-9 5-9-5 9 5z"/></svg>
                    <p class="text-blue-300 mt-4">Quality Education Since Establishment</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Notice Ticker --}}
@if(($notices ?? collect())->count())
<div class="bg-yellow-50 border-b border-yellow-200 py-2 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 flex items-center gap-4">
        <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded flex-shrink-0">NOTICE</span>
        <div class="overflow-hidden relative w-full" x-data="{ }" x-init="
            const el = $el.querySelector('.ticker-content');
            const clone = el.innerHTML;
            el.innerHTML += clone;
        ">
            <div class="ticker-content whitespace-nowrap animate-marquee inline-block">
                @foreach($notices as $notice)
                    <a href="{{ route('public.notice.show', $notice) }}" class="inline-block mx-8 text-sm text-gray-700 hover:text-blue-600">
                        <span class="text-red-500 mr-1">●</span> {{ $notice->title }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
<style>
@keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
.animate-marquee { animation: marquee 30s linear infinite; }
.animate-marquee:hover { animation-play-state: paused; }
</style>
@endif

{{-- Stats --}}
<section class="bg-white py-8 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
            <div><p class="text-3xl font-bold text-blue-900">{{ $stats['students'] ?? 500 }}+</p><p class="text-gray-500 text-sm">Students</p></div>
            <div><p class="text-3xl font-bold text-blue-900">{{ $stats['teachers'] ?? 50 }}+</p><p class="text-gray-500 text-sm">Teachers</p></div>
            <div><p class="text-3xl font-bold text-blue-900">{{ $stats['classes'] ?? 12 }}</p><p class="text-gray-500 text-sm">Classes</p></div>
            <div><p class="text-3xl font-bold text-blue-900">{{ $stats['pass_rate'] ?? 95 }}%</p><p class="text-gray-500 text-sm">Pass Rate</p></div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Why Choose Us</h2>
            <p class="text-gray-500 mt-2">We provide the best education experience</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php $features = [
                ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Quality Education', 'desc' => 'Experienced teachers with modern curriculum following national standards.'],
                ['icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Digital Learning', 'desc' => 'Modern computer labs and digital classrooms for interactive learning.'],
                ['icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'title' => 'Science Labs', 'desc' => 'Well-equipped physics, chemistry, and biology laboratories.'],
                ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Extra Activities', 'desc' => 'Sports, cultural programs, debates, and co-curricular activities.'],
            ]; @endphp
            @foreach($features as $feature)
            <div class="bg-white rounded-xl p-6 text-center border hover:shadow-lg transition">
                <div class="w-14 h-14 mx-auto rounded-full bg-blue-100 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"/></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                <p class="text-sm text-gray-500">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Head Teacher Message --}}
@if($settings->head_teacher_message ?? false)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Head Teacher's Message</h2>
        </div>
        <div class="max-w-4xl mx-auto flex flex-col md:flex-row items-center gap-8">
            <div class="flex-shrink-0">
                @if($settings->head_teacher_photo)
                <img src="{{ asset('storage/' . $settings->head_teacher_photo) }}" alt="Head Teacher" class="w-40 h-40 rounded-full object-cover border-4 border-blue-200">
                @else
                <div class="w-40 h-40 rounded-full bg-blue-100 flex items-center justify-center border-4 border-blue-200">
                    <svg class="w-20 h-20 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                @endif
            </div>
            <div>
                <blockquote class="text-gray-600 italic text-lg leading-relaxed">
                    "{{ Str::limit($settings->head_teacher_message, 500) }}"
                </blockquote>
                <p class="mt-4 font-semibold text-gray-900">{{ $settings->head_teacher_name ?? 'Head Teacher' }}</p>
                <p class="text-sm text-blue-600">{{ $settings->head_teacher_designation ?? 'Head Teacher' }}</p>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Latest Notices --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Latest Notices</h2>
            <a href="{{ route('public.notices') }}" class="text-blue-600 hover:underline text-sm">View All</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($notices ?? [] as $notice)
            <div class="bg-white rounded-xl border p-6 hover:shadow-lg transition">
                <p class="text-xs text-blue-600 mb-2">{{ $notice->created_at->format('d M, Y') }}</p>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $notice->title }}</h3>
                <p class="text-sm text-gray-500">{{ Str::limit(strip_tags($notice->content), 120) }}</p>
                <a href="{{ route('public.notice.show', $notice) }}" class="text-blue-600 hover:underline text-sm mt-3 inline-block">Read More &rarr;</a>
            </div>
            @empty
            <p class="text-gray-500 col-span-full text-center">No notices published.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Upcoming Events --}}
@if(($events ?? collect())->count())
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Upcoming Events</h2>
            <a href="{{ route('public.events') }}" class="text-blue-600 hover:underline text-sm">View All</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="bg-white rounded-xl border p-6 hover:shadow-lg transition">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-14 h-14 rounded-lg bg-blue-600 text-white flex flex-col items-center justify-center">
                        <span class="text-lg font-bold leading-none">{{ $event->start_date->format('d') }}</span>
                        <span class="text-xs">{{ $event->start_date->format('M') }}</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $event->title }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $event->start_date->format('h:i A') }} &bull; {{ $event->venue ?? '' }}</p>
                        <p class="text-sm text-gray-500 mt-2">{{ Str::limit($event->description, 80) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Gallery Preview --}}
@if(($galleries ?? collect())->count())
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Photo Gallery</h2>
            <a href="{{ route('public.gallery') }}" class="text-blue-600 hover:underline text-sm">View All</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galleries->take(8) as $image)
            <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                <img src="{{ asset('storage/' . $image->image) }}" class="w-full h-full object-cover hover:scale-105 transition duration-300" alt="">
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Achievements --}}
@if(($achievements ?? collect())->count())
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Our Achievements</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($achievements->take(6) as $achievement)
            <div class="bg-white rounded-xl border p-6 text-center hover:shadow-lg transition">
                @if($achievement->image)
                <img src="{{ asset('storage/' . $achievement->image) }}" class="w-16 h-16 mx-auto rounded-full object-cover mb-4" alt="">
                @else
                <div class="w-16 h-16 mx-auto rounded-full bg-yellow-100 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                @endif
                <h3 class="font-semibold text-gray-900 mb-1">{{ $achievement->title }}</h3>
                <p class="text-sm text-gray-500">{{ Str::limit($achievement->description, 100) }}</p>
                <p class="text-xs text-blue-600 mt-2">{{ $achievement->year ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="py-16 bg-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Join Us?</h2>
        <p class="text-blue-200 mb-8 max-w-2xl mx-auto">Start your child's educational journey with us. Apply for admission today.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('public.admission') }}" class="bg-white text-blue-900 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">Apply for Admission</a>
            <a href="{{ route('public.contact') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition">Contact Us</a>
        </div>
    </div>
</section>

{{-- Result Check --}}
<section class="py-16 bg-white">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Check Your Result</h2>
        <p class="text-gray-500 mb-8">Enter your Student ID and select the exam to view your result.</p>
        <form action="{{ route('public.result-check') }}" method="GET" class="flex flex-col sm:flex-row gap-3 justify-center">
            <input type="text" name="student_id" class="rounded-lg border-gray-300 text-sm px-4 py-3 w-full sm:w-auto" placeholder="Student ID" required>
            <select name="exam_id" class="rounded-lg border-gray-300 text-sm px-4 py-3 w-full sm:w-auto">
                <option value="">Select Exam</option>
                @foreach($exams ?? [] as $exam)
                <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Check Result</button>
        </form>
    </div>
</section>
@endsection
