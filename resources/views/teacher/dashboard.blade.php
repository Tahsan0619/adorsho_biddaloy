@extends('layouts.teacher')
@section('title', 'Dashboard')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">My Classes</p><p class="text-2xl font-bold text-emerald-600 mt-1">{{ $classCount ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Total Students</p><p class="text-2xl font-bold text-blue-600 mt-1">{{ $studentCount ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Pending Assignments</p><p class="text-2xl font-bold text-yellow-600 mt-1">{{ $pendingAssignments ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Today's Classes</p><p class="text-2xl font-bold text-purple-600 mt-1">{{ $todayClasses ?? 0 }}</p></div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Today's Schedule</h3>
            @forelse($todayRoutines ?? [] as $routine)
            <div class="flex items-center gap-3 py-2 border-b last:border-0">
                <div class="text-xs text-gray-400 w-24">{{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }}</div>
                <div><p class="font-semibold text-sm">{{ $routine->subject->name ?? '' }}</p><p class="text-xs text-gray-500">{{ $routine->classRoom->name ?? '' }} - {{ $routine->section->name ?? '' }} | Room {{ $routine->room ?? '-' }}</p></div>
            </div>
            @empty
            <p class="text-sm text-gray-400">No classes scheduled today.</p>
            @endforelse
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Recent Notices</h3>
            @forelse($notices ?? [] as $notice)
            <div class="py-2 border-b last:border-0">
                <p class="font-semibold text-sm">{{ $notice->title }}</p>
                <p class="text-xs text-gray-400">{{ $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('d/m/Y') : '' }}</p>
            </div>
            @empty
            <p class="text-sm text-gray-400">No recent notices.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
