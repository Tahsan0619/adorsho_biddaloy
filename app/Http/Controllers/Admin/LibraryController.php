<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{LibraryBook, BookBorrow, Student, Teacher};
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $query = LibraryBook::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('title', 'like', "%{$search}%")->orWhere('author', 'like', "%{$search}%")->orWhere('isbn', 'like', "%{$search}%"));
        }
        $books = $query->latest()->paginate(20);
        return view('admin.library.index', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'publisher' => 'nullable|string|max:150',
            'edition' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'total_copies' => 'required|integer|min:1',
            'shelf_location' => 'nullable|string|max:50',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['available_copies'] = $validated['total_copies'];
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('library', 'public');
        }

        LibraryBook::create($validated);
        return redirect()->route('admin.library.index')->with('success', 'Book added.');
    }

    public function borrows(Request $request)
    {
        $borrows = BookBorrow::with('book')->latest()->paginate(20);
        return view('admin.library.borrows', compact('borrows'));
    }

    public function issueBorrow(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:library_books,id',
            'borrower_type' => 'required|in:student,teacher',
            'borrower_id' => 'required|integer',
            'due_date' => 'required|date|after:today',
        ]);

        $book = LibraryBook::find($validated['book_id']);
        if ($book->available_copies < 1) {
            return redirect()->back()->withErrors(['book_id' => 'No copies available.']);
        }

        BookBorrow::create([
            'book_id' => $validated['book_id'],
            'borrower_type' => $validated['borrower_type'],
            'borrower_id' => $validated['borrower_id'],
            'issued_date' => now(),
            'due_date' => $validated['due_date'],
            'status' => 'borrowed',
            'issued_by' => auth()->id(),
        ]);

        $book->decrement('available_copies');
        return redirect()->route('admin.library.borrows')->with('success', 'Book issued.');
    }

    public function returnBook(BookBorrow $borrow)
    {
        $borrow->update(['return_date' => now(), 'status' => 'returned']);
        $borrow->book->increment('available_copies');

        $fine = 0;
        if ($borrow->due_date < now()) {
            $fine = $borrow->due_date->diffInDays(now()) * 5;
            $borrow->update(['fine_amount' => $fine]);
        }

        return redirect()->route('admin.library.borrows')->with('success', 'Book returned.' . ($fine > 0 ? " Fine: BDT {$fine}" : ''));
    }

    public function update(Request $request, LibraryBook $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'total_copies' => 'required|integer|min:1',
        ]);
        $book->update($validated);
        return redirect()->route('admin.library.index')->with('success', 'Book updated.');
    }

    public function destroy(LibraryBook $book)
    {
        $book->delete();
        return redirect()->route('admin.library.index')->with('success', 'Book deleted.');
    }
}
