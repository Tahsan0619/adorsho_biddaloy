@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['totalStudents'] }}</p>
                    <p class="text-sm text-gray-500">Total Students</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['totalTeachers'] }}</p>
                    <p class="text-sm text-gray-500">Total Teachers</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">৳{{ number_format($stats['outstandingFees']) }}</p>
                    <p class="text-sm text-gray-500">Pending Fees</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pendingAdmissions'] }}</p>
                    <p class="text-sm text-gray-500">Pending Admissions</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Class-wise Students Chart --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Students by Class</h3>
            <canvas id="classChart" height="200"></canvas>
        </div>

        {{-- Upcoming Exams --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Upcoming Exams</h3>
            @if($upcomingExams->isEmpty())
                <p class="text-sm text-gray-500">No upcoming exams.</p>
            @else
            <div class="space-y-3">
                @foreach($upcomingExams as $exam)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="font-medium text-sm text-gray-900">{{ $exam->name }}</p>
                        <p class="text-xs text-gray-500">{{ $exam->classRoom->name ?? '' }}</p>
                    </div>
                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">{{ \Carbon\Carbon::parse($exam->start_date)->format('d/m/Y') }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Recent Notices --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Recent Notices</h3>
            @if($recentNotices->isEmpty())
                <p class="text-sm text-gray-500">No notices.</p>
            @else
            <div class="space-y-3">
                @foreach($recentNotices as $notice)
                <div class="py-2 border-b border-gray-100 last:border-0">
                    <p class="font-medium text-sm text-gray-900">{{ $notice->title }}</p>
                    <p class="text-xs text-gray-500">{{ $notice->created_at->format('d/m/Y') }} &middot; {{ ucfirst($notice->audience) }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Today's Attendance Summary --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Today's Attendance</h3>
            <div class="text-center bg-blue-50 rounded-lg p-4">
                <p class="text-2xl font-bold text-blue-700">{{ $stats['todayAttendance'] }}%</p>
                <p class="text-xs text-blue-600">Attendance Rate</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('classChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($classStudentCounts->pluck('name')),
                datasets: [{
                    label: 'Students',
                    data: @json($classStudentCounts->pluck('students_count')),
                    backgroundColor: 'rgba(37, 99, 235, 0.7)',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 5 } } }
            }
        });
    }
});
</script>
@endpush
