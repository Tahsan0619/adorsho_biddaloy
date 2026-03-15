<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Teacher, Notice};
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::where('audience', 'all')
            ->orWhere('audience', 'teachers')
            ->latest()
            ->paginate(15);

        return view('teacher.notice.index', compact('notices'));
    }

    public function show(Notice $notice)
    {
        return view('teacher.notice.show', compact('notice'));
    }
}
