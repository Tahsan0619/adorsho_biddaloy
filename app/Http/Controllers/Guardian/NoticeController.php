<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\Notice;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::where('audience', 'all')
            ->orWhere('audience', 'guardians')
            ->latest()
            ->paginate(15);

        return view('guardian.notice.index', compact('notices'));
    }

    public function show(Notice $notice)
    {
        return view('guardian.notice.show', compact('notice'));
    }
}
