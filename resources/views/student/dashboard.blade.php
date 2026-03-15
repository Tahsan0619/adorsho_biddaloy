@extends('layouts.student')
@section('title', 'Dashboard')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Class</p><p class="text-xl font-bold text-blue-600 mt-1">{{ $student->classRoom->name ?? '-' }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Roll Number</p><p class="text-xl font-bold text-gray-900 mt-1">{{ $student->roll_number ?? '-' }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Attendance</p><p class="text-xl font-bold text-green-600 mt-1">{{ $attendancePercent ?? '-' }}%</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Pending Fees</p><p class="text-xl font-bold text-red-600 mt-1">৳{{ number_format($pendingFees ?? 0, 2) }}</p></div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Today's Classes</h3>
            @forelse($todayRoutines ?? [] as $r)
            <div class="flex items-center gap-3 py-2 border-b last:border-0">
                <div class="text-xs text-gray-400 w-24">{{ \Carbon\Carbon::parse($r->start_time)->format('h:i A') }}</div>
                <div><p class="font-semibold text-sm">{{ $r->subject->name ?? '' }}</p><p class="text-xs text-gray-500">{{ $r->teacher->user->name ?? '' }} | Room {{ $r->room ?? '-' }}</p></div>
            </div>
            @empty
            <p class="text-sm text-gray-400">No classes today.</p>
            @endforelse
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Recent Results</h3>
                @forelse($recentResults ?? [] as $result)
                <div class="flex justify-between py-2 border-b last:border-0 text-sm">
                    <span>{{ $result->exam->name ?? '' }}</span>
                    <span class="font-semibold {{ $result->grade === 'F' ? 'text-red-600' : 'text-green-600' }}">GPA {{ number_format($result->gpa, 2) }} ({{ $result->grade }})</span>
                </div>
                @empty
                <p class="text-sm text-gray-400">No results yet.</p>
                @endforelse
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Notices</h3>
                @forelse($notices ?? [] as $notice)
                <div class="py-2 border-b last:border-0"><p class="font-semibold text-sm">{{ $notice->title }}</p><p class="text-xs text-gray-400">{{ $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('d/m/Y') : '' }}</p></div>
                @empty
                <p class="text-sm text-gray-400">No notices.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
