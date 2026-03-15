@extends('layouts.teacher')
@section('title', 'My Routine')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Weekly Schedule</h1>
    @php $days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday']; @endphp
    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Day</th><th class="text-left px-4 py-3">Time</th><th class="text-left px-4 py-3">Subject</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3 hidden md:table-cell">Section</th><th class="text-left px-4 py-3 hidden lg:table-cell">Room</th></tr></thead>
            <tbody class="divide-y">
                @foreach($days as $day)
                @php $dayRoutines = ($routines ?? collect())->where('day', $day)->sortBy('start_time'); @endphp
                @foreach($dayRoutines as $j => $r)
                <tr class="{{ $j === 0 ? 'border-t-2 border-gray-300' : '' }}">
                    @if($j === 0)<td class="px-4 py-2 font-semibold align-top" rowspan="{{ $dayRoutines->count() }}">{{ $day }}</td>@endif
                    <td class="px-4 py-2 text-xs whitespace-nowrap">{{ \Carbon\Carbon::parse($r->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($r->end_time)->format('h:i A') }}</td>
                    <td class="px-4 py-2 font-semibold">{{ $r->subject->name ?? '' }}</td>
                    <td class="px-4 py-2 hidden md:table-cell">{{ $r->classRoom->name ?? '' }}</td>
                    <td class="px-4 py-2 hidden md:table-cell">{{ $r->section->name ?? '' }}</td>
                    <td class="px-4 py-2 hidden lg:table-cell">{{ $r->room ?? '-' }}</td>
                </tr>
                @endforeach
                @if($dayRoutines->isEmpty())
                <tr class="border-t-2 border-gray-300"><td class="px-4 py-2 font-semibold">{{ $day }}</td><td colspan="5" class="px-4 py-2 text-gray-400">No classes</td></tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
