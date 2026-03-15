@extends('layouts.admin')
@section('title', 'Admissions')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Admissions</h1>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Total</p><p class="text-xl font-bold">{{ $stats['total'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Pending</p><p class="text-xl font-bold text-yellow-600">{{ $stats['pending'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Approved</p><p class="text-xl font-bold text-green-600">{{ $stats['approved'] ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Rejected</p><p class="text-xl font-bold text-red-600">{{ $stats['rejected'] ?? 0 }}</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border-gray-300 text-sm"><option value="">All Status</option><option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option><option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option><option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option></select>
            <select name="class_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name / Phone..." class="rounded-lg border-gray-300 text-sm">
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Filter</button>
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">#</th><th class="text-left px-4 py-3">Name</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3 hidden md:table-cell">Phone</th><th class="text-left px-4 py-3 hidden lg:table-cell">Applied</th><th class="text-center px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($admissions as $a)
                    <tr>
                        <td class="px-4 py-3">{{ $a->id }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $a->student_name }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $a->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $a->phone }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $a->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $a->status === 'approved' ? 'bg-green-100 text-green-700' : ($a->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">{{ ucfirst($a->status) }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('admin.admissions.show', $a) }}" class="text-primary-600 hover:underline text-xs">View</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No admissions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($admissions, 'links'))<div class="px-4 py-3 border-t">{{ $admissions->withQueryString()->links() }}</div>@endif
    </div>
</div>
@endsection
