<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">
<div class="min-h-full">
    {{-- Mobile sidebar backdrop --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-gray-600/75 lg:hidden" @click="sidebarOpen = false"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-primary-800 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:flex lg:flex-col lg:min-h-screen">
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-primary-700">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/></svg>
            </div>
            <div class="text-white">
                <p class="font-bold text-sm leading-tight">{{ $settings->school_name ?? config('app.name') }}</p>
                <p class="text-xs text-primary-300">Admin Panel</p>
            </div>
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <x-admin.nav-link href="{{ route('admin.dashboard') }}" icon="dashboard" :active="request()->routeIs('admin.dashboard')">Dashboard</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Academic</p>
            <x-admin.nav-link href="{{ route('admin.classes.index') }}" icon="class" :active="request()->routeIs('admin.classes.*', 'admin.sections.*', 'admin.subjects.*', 'admin.academic-years.*')">Classes & Sections</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.students.index') }}" icon="students" :active="request()->routeIs('admin.students.*')">Students</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.teachers.index') }}" icon="teachers" :active="request()->routeIs('admin.teachers.*')">Teachers</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.routine.index') }}" icon="routine" :active="request()->routeIs('admin.routine.*')">Class Routine</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Examination</p>
            <x-admin.nav-link href="{{ route('admin.exams.index') }}" icon="exam" :active="request()->routeIs('admin.exams.*', 'admin.exam-types.*')">Exams</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.results.index') }}" icon="result" :active="request()->routeIs('admin.results.*')">Results</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.online-exams.index') }}" icon="online-exam" :active="request()->routeIs('admin.online-exams.*')">Online Exams</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Management</p>
            <x-admin.nav-link href="{{ route('admin.attendance.index') }}" icon="attendance" :active="request()->routeIs('admin.attendance.*')">Attendance</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.assignments.index') }}" icon="assignment" :active="request()->routeIs('admin.assignments.*')">Assignments</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.discipline.index') }}" icon="discipline" :active="request()->routeIs('admin.discipline.*')">Discipline</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Finance</p>
            <x-admin.nav-link href="{{ route('admin.fees.categories') }}" icon="fee" :active="request()->routeIs('admin.fees.*')">Fees</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.payroll.index') }}" icon="payroll" :active="request()->routeIs('admin.payroll.*')">Payroll</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Resources</p>
            <x-admin.nav-link href="{{ route('admin.library.index') }}" icon="library" :active="request()->routeIs('admin.library.*')">Library</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.transport.routes') }}" icon="transport" :active="request()->routeIs('admin.transport.*')">Transport</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Communication</p>
            <x-admin.nav-link href="{{ route('admin.notices.index') }}" icon="notice" :active="request()->routeIs('admin.notices.*')">Notices</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.sms.index') }}" icon="sms" :active="request()->routeIs('admin.sms.*')">SMS</x-admin.nav-link>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-primary-400 uppercase tracking-wider">Others</p>
            <x-admin.nav-link href="{{ route('admin.admissions.index') }}" icon="admission" :active="request()->routeIs('admin.admissions.*')">Admissions</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.certificates.index') }}" icon="certificate" :active="request()->routeIs('admin.certificates.*')">Certificates</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.id-cards.index') }}" icon="id-card" :active="request()->routeIs('admin.id-cards.*')">ID Cards</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.galleries.index') }}" icon="gallery" :active="request()->routeIs('admin.galleries.*')">Gallery</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.reports.index') }}" icon="report" :active="request()->routeIs('admin.reports.*')">Reports</x-admin.nav-link>
            <x-admin.nav-link href="{{ route('admin.settings.index') }}" icon="settings" :active="request()->routeIs('admin.settings.*')">Settings</x-admin.nav-link>
        </nav>
    </aside>

    {{-- Main content --}}
    <div class="lg:pl-64">
        {{-- Top bar --}}
        <header class="sticky top-0 z-30 bg-white border-b border-gray-200">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="flex-1 lg:flex-none"></div>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="p-4 sm:p-6 lg:p-8">
            {{-- Flash messages --}}
            @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4">
                <p class="text-sm text-green-800">{{ session('success') }}</p>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4">
                <p class="text-sm text-red-800">{{ session('error') }}</p>
            </div>
            @endif
            @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4">
                <ul class="list-disc list-inside text-sm text-red-800">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
