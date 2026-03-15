@extends('layouts.admin')
@section('title', 'Library')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Library Books</h1>
        <div class="flex gap-2">
            <button onclick="document.getElementById('addBookModal').classList.remove('hidden')" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Add Book</button>
            <a href="{{ route('admin.library.borrows') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Borrows</a>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, author, ISBN..." class="rounded-lg border-gray-300 text-sm flex-1 min-w-[200px]">
            <select name="category" class="rounded-lg border-gray-300 text-sm"><option value="">All Categories</option>@foreach($categories ?? [] as $cat)<option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>@endforeach</select>
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700 px-4 py-2">Search</button>
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Title</th><th class="text-left px-4 py-3 hidden md:table-cell">Author</th><th class="text-left px-4 py-3 hidden lg:table-cell">ISBN</th><th class="text-left px-4 py-3 hidden md:table-cell">Category</th><th class="text-center px-4 py-3">Qty</th><th class="text-center px-4 py-3">Available</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($books as $b)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $b->title }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $b->author }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell font-mono text-xs">{{ $b->isbn }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $b->category }}</td>
                        <td class="px-4 py-3 text-center">{{ $b->quantity }}</td>
                        <td class="px-4 py-3 text-center"><span class="{{ $b->available_quantity > 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">{{ $b->available_quantity }}</span></td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.library.edit', $b) }}" class="text-yellow-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.library.destroy', $b) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No books found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($books, 'links'))<div class="px-4 py-3 border-t">{{ $books->withQueryString()->links() }}</div>@endif
    </div>

    <div id="addBookModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <h3 class="font-semibold text-gray-900 mb-4">Add Book</h3>
            <form method="POST" action="{{ route('admin.library.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="title" required placeholder="Book Title" class="w-full rounded-lg border-gray-300 text-sm">
                <input type="text" name="author" required placeholder="Author" class="w-full rounded-lg border-gray-300 text-sm">
                <input type="text" name="isbn" placeholder="ISBN" class="w-full rounded-lg border-gray-300 text-sm">
                <input type="text" name="category" placeholder="Category" class="w-full rounded-lg border-gray-300 text-sm">
                <input type="text" name="publisher" placeholder="Publisher" class="w-full rounded-lg border-gray-300 text-sm">
                <div class="grid grid-cols-2 gap-3"><input type="number" name="quantity" required placeholder="Quantity" min="1" class="rounded-lg border-gray-300 text-sm"><input type="text" name="shelf_number" placeholder="Shelf #" class="rounded-lg border-gray-300 text-sm"></div>
                <textarea name="description" placeholder="Description" rows="2" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                <div class="flex gap-2 justify-end"><button type="button" onclick="document.getElementById('addBookModal').classList.add('hidden')" class="border border-gray-300 px-4 py-2 rounded-lg text-sm">Cancel</button><button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">Add Book</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
