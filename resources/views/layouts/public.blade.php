<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') - {{ $settings->school_name ?? config('app.name') }}</title>
    @if(!empty($settings->favicon))
    <link rel="icon" href="{{ Storage::url($settings->favicon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white text-gray-800">
    {{-- Navbar --}}
    <header class="sticky top-0 z-50 bg-white shadow-sm" x-data="{ mobileMenu: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('public.home') }}" class="flex items-center gap-3">
                    @if(!empty($settings->logo))
                    <img src="{{ Storage::url($settings->logo) }}" alt="Logo" class="h-10 w-10 object-contain">
                    @else
                    <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3z"/></svg>
                    </div>
                    @endif
                    <span class="font-bold text-lg text-gray-900 hidden sm:block">{{ $settings->school_name ?? config('app.name') }}</span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('public.home') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Home</a>
                    <a href="{{ route('public.about') }}" class="text-gray-700 hover:text-primary-600 transition-colors">About</a>
                    <a href="{{ route('public.teachers') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Teachers</a>
                    <a href="{{ route('public.notices') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Notices</a>
                    <a href="{{ route('public.events') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Events</a>
                    <a href="{{ route('public.gallery') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Gallery</a>
                    <a href="{{ route('public.achievements') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Achievements</a>
                    <a href="{{ route('public.result-check') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Result</a>
                    <a href="{{ route('public.admission') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Admission</a>
                    <a href="{{ route('public.contact') }}" class="text-gray-700 hover:text-primary-600 transition-colors">Contact</a>
                    <a href="{{ route('login') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors">Login</a>
                </nav>

                <button @click="mobileMenu = !mobileMenu" class="md:hidden text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            {{-- Mobile menu --}}
            <div x-show="mobileMenu" x-transition class="md:hidden pb-4 space-y-2">
                @foreach(['Home' => 'public.home', 'About' => 'public.about', 'Teachers' => 'public.teachers', 'Notices' => 'public.notices', 'Events' => 'public.events', 'Gallery' => 'public.gallery', 'Achievements' => 'public.achievements', 'Result' => 'public.result-check', 'Admission' => 'public.admission', 'Contact' => 'public.contact'] as $label => $routeName)
                <a href="{{ route($routeName) }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100 text-sm">{{ $label }}</a>
                @endforeach
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg bg-primary-600 text-white text-sm text-center">Login</a>
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main>
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-lg bg-green-50 border border-green-200 p-4">
                <p class="text-sm text-green-800">{{ session('success') }}</p>
            </div>
        </div>
        @endif
        @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-lg bg-red-50 border border-red-200 p-4">
                <ul class="list-disc list-inside text-sm text-red-800">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
        @endif
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">{{ $settings->school_name ?? config('app.name') }}</h3>
                    <p class="text-sm leading-relaxed">{{ $settings->address ?? '' }}</p>
                    @if(!empty($settings->email))<p class="text-sm mt-2">Email: {{ $settings->email }}</p>@endif
                    @if(!empty($settings->phone))<p class="text-sm">Phone: {{ $settings->phone }}</p>@endif
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.about') }}" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('public.teachers') }}" class="hover:text-white transition-colors">Our Teachers</a></li>
                        <li><a href="{{ route('public.admission') }}" class="hover:text-white transition-colors">Admission</a></li>
                        <li><a href="{{ route('public.result-check') }}" class="hover:text-white transition-colors">Check Result</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Important</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.notices') }}" class="hover:text-white transition-colors">Notices</a></li>
                        <li><a href="{{ route('public.events') }}" class="hover:text-white transition-colors">Events</a></li>
                        <li><a href="{{ route('public.gallery') }}" class="hover:text-white transition-colors">Gallery</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Login Portal</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
                &copy; {{ date('Y') }} {{ $settings->school_name ?? config('app.name') }}. All rights reserved.
            </div>
        </div>
    </footer>

@stack('scripts')
</body>
</html>
