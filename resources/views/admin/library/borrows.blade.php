@extends('layouts.admin')
@section('title', 'Book Borrows')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Book Borrows</h1>
        <button onclick="document.getElementById('issueModal').classList.remove('hidden')" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Issue Book</button>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border-gray-300 text-sm"><option value="">All Status</option><option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option><option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option><option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option></select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Student name..." class="rounded-lg border-gray-300 text-sm">
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Filter</button>
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Book</th><th class="text-left px-4 py-3">Student</th><th class="text-left px-4 py-3 hidden md:table-cell">Issued</th><th class="text-left px-4 py-3 hidden md:table-cell">Due</th><th class="text-left px-4 py-3 hidden lg:table-cell">Returned</th><th class="text-center px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($borrows as $borrow)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $borrow->book->title ?? '' }}</td>
                        <td class="px-4 py-3">{{ $borrow->student->user->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ \Carbon\Carbon::parse($borrow->due_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->format('d/m/Y') : '-' }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $borrow->status === 'returned' ? 'bg-green-100 text-green-700' : ($borrow->status === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">{{ ucfirst($borrow->status) }}</span></td>
                        <td class="px-4 py-3">@if($borrow->status !== 'returned')<form method="POST" action="{{ route('admin.library.borrows.return', $borrow) }}">@csrf <button class="text-green-600 hover:underline text-xs">Return</button></form>@endif</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No borrows found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($borrows, 'links'))<div class="px-4 py-3 border-t">{{ $borrows->withQueryString()->links() }}</div>@endif
    </div>

    <div id="issueModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="font-semibold text-gray-900 mb-4">Issue Book</h3>
            <form method="POST" action="{{ route('admin.library.borrows.store') }}" class="space-y-3">
                @csrf
                <select name="library_book_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select Book</option>@foreach($books ?? [] as $b)<option value="{{ $b->id }}">{{ $b->title }} ({{ $b->available_quantity }} available)</option>@endforeach</select>
                <select name="student_id" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Select Student</option>@foreach($students ?? [] as $s)<option value="{{ $s->id }}">{{ $s->user->name ?? '' }} - {{ $s->roll_number }}</option>@endforeach</select>
                <input type="date" name="due_date" required value="{{ date('Y-m-d', strtotime('+14 days')) }}" class="w-full rounded-lg border-gray-300 text-sm">
                <div class="flex gap-2 justify-end"><button type="button" onclick="document.getElementById('issueModal').classList.add('hidden')" class="border border-gray-300 px-4 py-2 rounded-lg text-sm">Cancel</button><button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">Issue</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
