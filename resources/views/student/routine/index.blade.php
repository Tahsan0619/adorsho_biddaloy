@extends('layouts.student')
@section('title', 'Class Routine')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Class Routine</h1>

    @php $days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday']; @endphp

    {{-- Desktop Table --}}
    <div class="hidden lg:block bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-700">Period</th>
                    @foreach($days as $day)
                    <th class="text-center px-4 py-3 font-medium text-gray-700">{{ $day }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($periods ?? [] as $period)
                <tr>
                    <td class="px-4 py-3 font-medium whitespace-nowrap">
                        <span class="block text-gray-900">{{ $period['start'] }} - {{ $period['end'] }}</span>
                    </td>
                    @foreach($days as $day)
                    @php $slot = ($routineSlots[$day][$period['start']] ?? null); @endphp
                    <td class="px-4 py-3 text-center">
                        @if($slot)
                        <div class="bg-blue-50 rounded-lg p-2">
                            <p class="font-medium text-blue-900 text-xs">{{ $slot->subject->name ?? '' }}</p>
                            <p class="text-xs text-blue-600">{{ $slot->teacher->user->name ?? '' }}</p>
                            <p class="text-xs text-gray-500">{{ $slot->room ?? '' }}</p>
                        </div>
                        @else
                        <span class="text-gray-300">—</span>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Card View --}}
    <div class="lg:hidden space-y-4">
        @foreach($days as $day)
        <div class="bg-white rounded-xl border">
            <div class="px-4 py-3 bg-blue-50 border-b rounded-t-xl"><h3 class="font-semibold text-blue-900">{{ $day }}</h3></div>
            <div class="divide-y">
                @php $daySlots = collect($routines ?? [])->where('day', $day)->sortBy('start_time'); @endphp
                @forelse($daySlots as $slot)
                <div class="px-4 py-3 flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-900 text-sm">{{ $slot->subject->name ?? '' }}</p>
                        <p class="text-xs text-gray-500">{{ $slot->teacher->user->name ?? '' }} &bull; {{ $slot->room ?? '' }}</p>
                    </div>
                    <span class="text-xs text-gray-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}</span>
                </div>
                @empty
                <div class="px-4 py-3 text-sm text-gray-400">No classes</div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
