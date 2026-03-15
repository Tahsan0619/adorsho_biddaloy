@extends('layouts.admin')
@section('title', 'Transport')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Transport Routes</h1></div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">{{ isset($editRoute) ? 'Edit' : 'Add' }} Route</h3>
            <form method="POST" action="{{ route('admin.transport.routes.store') }}">
                @csrf
                <div class="space-y-3">
                    <input type="text" name="route_name" value="{{ old('route_name') }}" placeholder="Route Name" required class="w-full rounded-lg border-gray-300 text-sm">
                    <textarea name="stops" placeholder="Stops (comma separated)" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('stops') }}</textarea>
                    <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}" placeholder="Vehicle Number" class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="text" name="driver_name" value="{{ old('driver_name') }}" placeholder="Driver Name" class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="text" name="driver_phone" value="{{ old('driver_phone') }}" placeholder="Driver Phone" class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="number" name="monthly_fee" value="{{ old('monthly_fee') }}" placeholder="Monthly Fee (৳)" step="0.01" class="w-full rounded-lg border-gray-300 text-sm">
                    <button class="w-full bg-primary-600 text-white rounded-lg py-2 text-sm hover:bg-primary-700">Add Route</button>
                </div>
            </form>
        </div>
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Route</th><th class="text-left px-3 py-2 hidden md:table-cell">Vehicle</th><th class="text-left px-3 py-2 hidden md:table-cell">Driver</th><th class="text-right px-3 py-2">Fee (৳)</th><th class="text-center px-3 py-2">Students</th><th class="px-3 py-2">Actions</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($routes as $r)
                        <tr>
                            <td class="px-3 py-2 font-semibold">{{ $r->route_name }}</td>
                            <td class="px-3 py-2 hidden md:table-cell">{{ $r->vehicle_number }}</td>
                            <td class="px-3 py-2 hidden md:table-cell">{{ $r->driver_name }}</td>
                            <td class="px-3 py-2 text-right">৳{{ number_format($r->monthly_fee, 2) }}</td>
                            <td class="px-3 py-2 text-center">{{ $r->student_transports_count ?? 0 }}</td>
                            <td class="px-3 py-2"><form method="POST" action="{{ route('admin.transport.routes.destroy', $r) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Assign Student to Route</h3>
        <form method="POST" action="{{ route('admin.transport.assignments.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @csrf
            <select name="student_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Student</option>@foreach($students ?? [] as $s)<option value="{{ $s->id }}">{{ $s->user->name ?? '' }}</option>@endforeach</select>
            <select name="transport_route_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Select Route</option>@foreach($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select>
            <input type="text" name="pickup_point" placeholder="Pickup Point" class="rounded-lg border-gray-300 text-sm">
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Assign</button>
        </form>
    </div>
</div>
@endsection
