@extends('layouts.admin')
@section('title', 'Class Routine')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Class Routine</h1>
        <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Add Slot</button>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <select name="section_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Sections</option>@foreach($sections ?? [] as $s)<option value="{{ $s->id }}" {{ request('section_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select>
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Load</button>
        </form>
    </div>

    @if(request('class_id'))
    @php $days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday']; @endphp
    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr><th class="text-left px-4 py-3 whitespace-nowrap">Day / Period</th>@foreach($periods ?? ['08:00-08:45','08:45-09:30','09:30-10:15','10:15-10:30 (Break)','10:30-11:15','11:15-12:00','12:00-12:45'] as $p)<th class="text-center px-3 py-3 whitespace-nowrap text-xs">{{ $p }}</th>@endforeach</tr>
            </thead>
            <tbody class="divide-y">
                @foreach($days as $day)
                <tr>
                    <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ $day }}</td>
                    @foreach($periods ?? ['08:00-08:45','08:45-09:30','09:30-10:15','10:15-10:30','10:30-11:15','11:15-12:00','12:00-12:45'] as $pi => $p)
                    @php $slot = ($routines ?? collect())->first(function($r) use ($day, $p) { return $r->day_of_week === $day && $r->start_time === explode('-', $p)[0]; }); @endphp
                    <td class="text-center px-3 py-3 text-xs">
                        @if(str_contains($p, 'Break'))<span class="text-gray-400">Break</span>
                        @elseif($slot)<div class="bg-primary-50 rounded p-1"><span class="font-semibold text-primary-700">{{ $slot->subject->name ?? '' }}</span><br><span class="text-gray-400">{{ $slot->teacher->user->name ?? '' }}</span><br><span class="text-gray-300">{{ $slot->room ?? '' }}</span></div>
                        @else <span class="text-gray-300">-</span>@endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-6 w-full max-w-lg">
            <h3 class="font-semibold text-gray-900 mb-4">Add Routine Slot</h3>
            <form method="POST" action="{{ route('admin.routine.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Class</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                    <select name="section_id" class="rounded-lg border-gray-300 text-sm"><option value="">Section</option>@foreach($allSections ?? [] as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                    <select name="subject_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Subject</option>@foreach($subjects ?? [] as $sub)<option value="{{ $sub->id }}">{{ $sub->name }}</option>@endforeach</select>
                    <select name="teacher_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Teacher</option>@foreach($teachers ?? [] as $t)<option value="{{ $t->id }}">{{ $t->user->name ?? '' }}</option>@endforeach</select>
                    <select name="day_of_week" required class="rounded-lg border-gray-300 text-sm"><option value="">Day</option>@foreach(['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday'] as $d)<option value="{{ $d }}">{{ $d }}</option>@endforeach</select>
                    <input type="text" name="room" placeholder="Room #" class="rounded-lg border-gray-300 text-sm">
                    <input type="time" name="start_time" required class="rounded-lg border-gray-300 text-sm">
                    <input type="time" name="end_time" required class="rounded-lg border-gray-300 text-sm">
                </div>
                <div class="flex gap-2 justify-end"><button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="border border-gray-300 px-4 py-2 rounded-lg text-sm">Cancel</button><button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">Save</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
