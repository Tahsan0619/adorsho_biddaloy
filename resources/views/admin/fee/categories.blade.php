@extends('layouts.admin')
@section('title', 'Fee Categories')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Fee Categories</h1></div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">{{ isset($editCategory) ? 'Edit' : 'Add' }} Category</h3>
            <form method="POST" action="{{ route('admin.fees.categories.store') }}">
                @csrf
                <div class="space-y-3">
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Category Name" required class="w-full rounded-lg border-gray-300 text-sm">
                    <textarea name="description" placeholder="Description" rows="2" class="w-full rounded-lg border-gray-300 text-sm">{{ old('description') }}</textarea>
                    <select name="frequency" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Select Frequency</option>
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                        <option value="one_time">One Time</option>
                    </select>
                    <button class="w-full bg-primary-600 text-white rounded-lg py-2 text-sm hover:bg-primary-700">Add Category</button>
                </div>
            </form>
        </div>
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">All Categories</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">#</th><th class="text-left px-3 py-2">Name</th><th class="text-left px-3 py-2 hidden md:table-cell">Description</th><th class="px-3 py-2">Actions</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($categories as $cat)
                        <tr><td class="px-3 py-2">{{ $loop->iteration }}</td><td class="px-3 py-2">{{ $cat->name }}</td><td class="px-3 py-2 hidden md:table-cell">{{ Str::limit($cat->description, 50) }}</td><td class="px-3 py-2 text-gray-500 text-xs">{{ $cat->frequency ?? '-' }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
