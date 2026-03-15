<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Student, LibraryBook, BookBorrow};
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $borrows = BookBorrow::where('student_id', $student->id)
            ->with('book')
            ->orderByDesc('borrow_date')
            ->paginate(15);

        $availableBooks = LibraryBook::where('available_copies', '>', 0)->paginate(15);

        return view('student.library.index', compact('borrows', 'availableBooks'));
    }
}
