@extends('layouts.student')
@section('title', 'Attendance')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <h1 class="text-2xl font-bold text-gray-900">My Attendance</h1>
        <form class="flex gap-2">
            <select name="month" class="rounded-lg border-gray-300 text-sm">
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ ($month ?? now()->month) == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m)) }}</option>
                @endfor
            </select>
            <select name="year" class="rounded-lg border-gray-300 text-sm">
                @for($y = now()->year; $y >= now()->year - 2; $y--)
                <option value="{{ $y }}" {{ ($year ?? now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Total Days</p><p class="text-2xl font-bold text-gray-900">{{ $stats['total'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Present</p><p class="text-2xl font-bold text-green-600">{{ $stats['present'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Absent</p><p class="text-2xl font-bold text-red-600">{{ $stats['absent'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Percentage</p><p class="text-2xl font-bold text-blue-600">{{ $stats['percentage'] ?? 0 }}%</p></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="font-semibold mb-4">{{ date('F', mktime(0,0,0,$month ?? now()->month)) }} {{ $year ?? now()->year }}</h2>
        <div class="grid grid-cols-7 gap-1 text-center text-sm">
            @foreach(['Sat','Sun','Mon','Tue','Wed','Thu','Fri'] as $day)
            <div class="font-semibold text-gray-500 py-2">{{ $day }}</div>
            @endforeach
            @for($i = 0; $i < ($startDay ?? 0); $i++)
            <div></div>
            @endfor
            @foreach($days ?? [] as $day)
            <div class="py-2 rounded-lg {{ $day['status'] === 'present' ? 'bg-green-100 text-green-800' : ($day['status'] === 'absent' ? 'bg-red-100 text-red-800' : ($day['status'] === 'late' ? 'bg-yellow-100 text-yellow-800' : ($day['status'] === 'holiday' ? 'bg-gray-100 text-gray-500' : 'bg-white'))) }}">
                <span class="block font-semibold">{{ $day['date'] }}</span>
                <span class="block text-xs">{{ ucfirst($day['status']) }}</span>
            </div>
            @endforeach
        </div>
        <div class="mt-4 flex flex-wrap gap-4 text-xs">
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-green-100"></span> Present</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-red-100"></span> Absent</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-yellow-100"></span> Late</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-gray-100"></span> Holiday</span>
        </div>
    </div>
</div>
@endsection
