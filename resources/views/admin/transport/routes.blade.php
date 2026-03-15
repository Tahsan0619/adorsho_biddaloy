@extends('layouts.admin')
@section('title', 'Transport Routes')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Transport Routes</h1>
        <a href="{{ route('admin.transport.assignments') }}" class="btn-primary">View Assignments</a>
    </div>
    <form method="POST" action="{{ route('admin.transport.routes.store') }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <h3 class="font-semibold mb-4">Add New Route</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            <div><label class="form-label">Route Name *</label><input type="text" name="route_name" value="{{ old('route_name') }}" required class="form-input" placeholder="e.g. Dhanmondi - Mirpur"></div>
            <div><label class="form-label">Vehicle Number</label><input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}" class="form-input" placeholder="e.g. Dhaka Metro 11-1234"></div>
            <div><label class="form-label">Driver Name</label><input type="text" name="driver_name" value="{{ old('driver_name') }}" class="form-input"></div>
            <div><label class="form-label">Driver Phone</label><input type="text" name="driver_phone" value="{{ old('driver_phone') }}" class="form-input" placeholder="01XXXXXXXXX"></div>
            <div><label class="form-label">Monthly Fee (৳)</label><input type="number" name="monthly_fee" value="{{ old('monthly_fee') }}" min="0" step="0.01" class="form-input"></div>
            <div><label class="form-label">Stops (comma separated)</label><input type="text" name="stops" value="{{ old('stops') }}" class="form-input" placeholder="Stop A, Stop B, Stop C"></div>
        </div>
        <button type="submit" class="btn-primary">Add Route</button>
    </form>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Route Name</th>
                    <th class="px-4 py-3 text-left">Vehicle</th>
                    <th class="px-4 py-3 text-left">Driver</th>
                    <th class="px-4 py-3 text-left">Phone</th>
                    <th class="px-4 py-3 text-right">Fee</th>
                    <th class="px-4 py-3 text-center">Students</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($routes as $route)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $route->route_name }}</td>
                    <td class="px-4 py-3">{{ $route->vehicle_number ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $route->driver_name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $route->driver_phone ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format($route->monthly_fee ?? 0) }}</td>
                    <td class="px-4 py-3 text-center">{{ $route->student_transports_count ?? 0 }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.transport.routes.destroy', $route) }}" class="inline" onsubmit="return confirm('Delete this route?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No routes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
