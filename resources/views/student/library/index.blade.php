@extends('layouts.student')
@section('title', 'Library')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Library</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Currently Borrowed</p><p class="text-2xl font-bold text-blue-600">{{ $currentBorrows ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Total Borrowed</p><p class="text-2xl font-bold text-gray-900">{{ $totalBorrows ?? 0 }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Overdue</p><p class="text-2xl font-bold text-red-600">{{ $overdueBorrows ?? 0 }}</p></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3">Book</th>
                    <th class="text-left px-4 py-3 hidden sm:table-cell">Author</th>
                    <th class="text-left px-4 py-3">Borrowed</th>
                    <th class="text-left px-4 py-3">Due Date</th>
                    <th class="text-left px-4 py-3 hidden md:table-cell">Returned</th>
                    <th class="text-center px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($borrows ?? [] as $borrow)
                <tr>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-900">{{ $borrow->book->title ?? '' }}</p>
                        <p class="text-xs text-gray-500 sm:hidden">{{ $borrow->book->author ?? '' }}</p>
                    </td>
                    <td class="px-4 py-3 hidden sm:table-cell text-gray-500">{{ $borrow->book->author ?? '' }}</td>
                    <td class="px-4 py-3">{{ $borrow->borrow_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 {{ $borrow->due_date < now() && !$borrow->return_date ? 'text-red-600 font-semibold' : '' }}">{{ $borrow->due_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 hidden md:table-cell">{{ $borrow->return_date ? $borrow->return_date->format('d/m/Y') : '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($borrow->return_date)
                        <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Returned</span>
                        @elseif($borrow->due_date < now())
                        <span class="px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Overdue</span>
                        @else
                        <span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700">Active</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-500">No borrowed books.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
