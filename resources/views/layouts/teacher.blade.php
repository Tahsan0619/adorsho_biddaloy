<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Teacher Panel') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">
<div class="min-h-full">
    <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-600/75 lg:hidden" @click="sidebarOpen = false"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-emerald-800 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:flex lg:flex-col lg:min-h-screen">
        <div class="flex items-center gap-3 px-6 py-5 border-b border-emerald-700">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3z"/></svg>
            </div>
            <div class="text-white">
                <p class="font-bold text-sm">Teacher Panel</p>
                <p class="text-xs text-emerald-300">{{ auth()->user()->name }}</p>
            </div>
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @php $r = fn($name) => request()->routeIs($name); @endphp
            <a href="{{ route('teacher.dashboard') }}" class="{{ $r('teacher.dashboard') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('teacher.attendance.index') }}" class="{{ $r('teacher.attendance.*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Attendance
            </a>
            <a href="{{ route('teacher.marks.index') }}" class="{{ $r('teacher.marks.*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Marks Entry
            </a>
            <a href="{{ route('teacher.assignments.index') }}" class="{{ $r('teacher.assignments.*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Assignments
            </a>
            <a href="{{ route('teacher.online-exams.index') }}" class="{{ $r('teacher.online-exams.*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Online Exams
            </a>
            <a href="{{ route('teacher.routine.index') }}" class="{{ $r('teacher.routine.*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                My Routine
            </a>
            <a href="{{ route('teacher.notices.index') }}" class="{{ $r('teacher.notices.*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                Notices
            </a>
            <a href="{{ route('teacher.profile') }}" class="{{ $r('teacher.profile*') ? 'bg-emerald-700/50 text-white font-medium' : 'text-emerald-200 hover:bg-emerald-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Profile
            </a>
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 bg-white border-b border-gray-200">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                <button @click="sidebarOpen = true" class="lg:hidden"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                <div class="flex-1"></div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button></form>
                </div>
            </div>
        </header>
        <main class="p-4 sm:p-6 lg:p-8">
            @if(session('success'))<div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4"><p class="text-sm text-green-800">{{ session('success') }}</p></div>@endif
            @if(session('error'))<div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4"><p class="text-sm text-red-800">{{ session('error') }}</p></div>@endif
            @if($errors->any())<div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4"><ul class="list-disc list-inside text-sm text-red-800">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
