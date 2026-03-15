@extends('layouts.admin')
@section('title', 'Class Strength Report')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Class Strength Report</h1>
        <a href="{{ route('admin.reports.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    @if($data)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Classes</p><p class="text-2xl font-bold">{{ $data['total_classes'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Students</p><p class="text-2xl font-bold text-blue-600">{{ $data['total_students'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Average per Class</p><p class="text-2xl font-bold text-green-600">{{ number_format($data['average_per_class'] ?? 0, 1) }}</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Class</th>
                    <th class="px-4 py-3 text-center">Total Students</th>
                    <th class="px-4 py-3 text-center">Male</th>
                    <th class="px-4 py-3 text-center">Female</th>
                    <th class="px-4 py-3 text-center">Sections</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($data['classes'] ?? [] as $c)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $c['name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-center font-bold">{{ $c['total'] ?? 0 }}</td>
                    <td class="px-4 py-3 text-center text-blue-600">{{ $c['male'] ?? 0 }}</td>
                    <td class="px-4 py-3 text-center text-pink-600">{{ $c['female'] ?? 0 }}</td>
                    <td class="px-4 py-3 text-center">{{ $c['sections'] ?? 0 }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No class data available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
