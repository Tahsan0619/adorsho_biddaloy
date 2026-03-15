<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Notice, Gallery, GalleryImage, Event, Achievement, ContactMessage};
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::latest()->paginate(20);
        return view('admin.notice.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notice.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:general,exam,admission,holiday,event,result,urgent',
            'audience' => 'required|in:all,students,teachers,guardians,public',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('notices', 'public');
        }

        $validated['created_by'] = auth()->id();
        $validated['published_at'] = now();

        Notice::create($validated);
        return redirect()->route('admin.notices.index')->with('success', 'Notice published.');
    }

    public function edit(Notice $notice)
    {
        return view('admin.notice.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:general,exam,admission,holiday,event,result,urgent',
            'audience' => 'required|in:all,students,teachers,guardians,public',
            'is_published' => 'nullable|boolean',
        ]);

        $notice->update($validated);
        return redirect()->route('admin.notices.index')->with('success', 'Notice updated.');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted.');
    }
}
