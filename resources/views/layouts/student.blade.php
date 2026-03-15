<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Panel') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">
<div class="min-h-full">
    <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-600/75 lg:hidden" @click="sidebarOpen = false"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-blue-800 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:flex lg:flex-col lg:min-h-screen">
        <div class="flex items-center gap-3 px-6 py-5 border-b border-blue-700">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3z"/></svg>
            </div>
            <div class="text-white">
                <p class="font-bold text-sm">Student Panel</p>
                <p class="text-xs text-blue-300">{{ auth()->user()->name }}</p>
            </div>
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @php $r = fn($name) => request()->routeIs($name); @endphp
            @foreach([
                ['route' => 'student.dashboard', 'label' => 'Dashboard', 'match' => 'student.dashboard'],
                ['route' => 'student.results.index', 'label' => 'Results', 'match' => 'student.results.*'],
                ['route' => 'student.attendance.index', 'label' => 'Attendance', 'match' => 'student.attendance.*'],
                ['route' => 'student.fees.index', 'label' => 'Fees', 'match' => 'student.fees.*'],
                ['route' => 'student.assignments.index', 'label' => 'Assignments', 'match' => 'student.assignments.*'],
                ['route' => 'student.online-exams.index', 'label' => 'Online Exams', 'match' => 'student.online-exams.*'],
                ['route' => 'student.routine.index', 'label' => 'Routine', 'match' => 'student.routine.*'],
                ['route' => 'student.library.index', 'label' => 'Library', 'match' => 'student.library.*'],
                ['route' => 'student.notices.index', 'label' => 'Notices', 'match' => 'student.notices.*'],
                ['route' => 'student.profile', 'label' => 'Profile', 'match' => 'student.profile*'],
            ] as $item)
            <a href="{{ route($item['route']) }}" class="{{ $r($item['match']) ? 'bg-blue-700/50 text-white font-medium' : 'text-blue-200 hover:bg-blue-700/30 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">{{ $item['label'] }}</a>
            @endforeach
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
            @if($errors->any())<div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4"><ul class="list-disc list-inside text-sm text-red-800">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
