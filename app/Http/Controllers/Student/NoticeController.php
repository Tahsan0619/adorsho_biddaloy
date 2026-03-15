<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Notice};
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::where('audience', 'all')
            ->orWhere('audience', 'students')
            ->latest()
            ->paginate(15);

        return view('student.notice.index', compact('notices'));
    }

    public function show(Notice $notice)
    {
        return view('student.notice.show', compact('notice'));
    }
}
