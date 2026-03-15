@extends('layouts.guardian')
@section('title', 'Dashboard')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Guardian Dashboard</h1>
    <p class="text-gray-500">Welcome back, {{ auth()->user()->name }}!</p>

    {{-- Children Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($children ?? [] as $child)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-full bg-purple-100 flex items-center justify-center">
                    @if($child->user->avatar)
                    <img src="{{ asset('storage/' . $child->user->avatar) }}" class="w-full h-full object-cover rounded-full" alt="">
                    @else
                    <span class="text-xl font-bold text-purple-600">{{ strtoupper(substr($child->user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $child->user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $child->classRoom->name ?? '' }} | {{ $child->section->name ?? '' }}</p>
                    <p class="text-xs text-gray-400">Roll: {{ $child->roll_number }}</p>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center text-sm mb-4">
                <div class="bg-green-50 rounded-lg p-2"><p class="text-xs text-gray-500">Attendance</p><p class="font-bold text-green-600">{{ $child->attendance_percentage ?? 0 }}%</p></div>
                <div class="bg-blue-50 rounded-lg p-2"><p class="text-xs text-gray-500">GPA</p><p class="font-bold text-blue-600">{{ number_format($child->latest_gpa ?? 0, 2) }}</p></div>
                <div class="bg-red-50 rounded-lg p-2"><p class="text-xs text-gray-500">Due Fees</p><p class="font-bold text-red-600">৳{{ number_format($child->pending_fees ?? 0) }}</p></div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('guardian.children.results', $child) }}" class="flex-1 text-center bg-blue-50 text-blue-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-blue-100">Results</a>
                <a href="{{ route('guardian.children.attendance', $child) }}" class="flex-1 text-center bg-green-50 text-green-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-green-100">Attendance</a>
                <a href="{{ route('guardian.children.fees', $child) }}" class="flex-1 text-center bg-red-50 text-red-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-red-100">Fees</a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-500">No children linked to your account.</div>
        @endforelse
    </div>

    {{-- Recent Notices --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="font-semibold mb-4">Recent Notices</h2>
        <div class="space-y-3">
            @forelse($notices ?? [] as $notice)
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                <div class="shrink-0 w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6m-6-4h10M4 7h16M4 11h16"/></svg>
                </div>
                <div>
                    <h4 class="font-medium text-sm text-gray-900">{{ $notice->title }}</h4>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $notice->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500">No recent notices.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
