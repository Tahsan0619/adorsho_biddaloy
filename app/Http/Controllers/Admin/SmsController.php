<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use App\Models\{Student, Teacher, Guardian, ClassRoom};
use Illuminate\Http\Request;

class SmsController extends Controller
{
    protected SmsService $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function index()
    {
        $classes = ClassRoom::all();
        return view('admin.sms.index', compact('classes'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'recipient_type' => 'required|in:all_students,all_teachers,class,individual',
            'class_id' => 'required_if:recipient_type,class|nullable|exists:class_rooms,id',
            'phone' => 'required_if:recipient_type,individual|nullable|string|max:20',
            'message' => 'required|string|max:500',
        ]);

        $phones = [];
        $message = $request->message;

        switch ($request->recipient_type) {
            case 'all_students':
                $phones = Guardian::whereHas('students', fn($q) => $q->where('status', 'active'))
                    ->pluck('phone')->filter()->toArray();
                break;

            case 'all_teachers':
                $phones = Teacher::pluck('phone')->filter()->toArray();
                break;

            case 'class':
                $phones = Guardian::whereHas('students', fn($q) => $q->where('class_id', $request->class_id)->where('status', 'active'))
                    ->pluck('phone')->filter()->toArray();
                break;

            case 'individual':
                $phones = [trim($request->phone)];
                break;
        }

        $sent = 0;
        $failed = 0;

        foreach ($phones as $phone) {
            if ($this->smsService->send($phone, $message)) {
                $sent++;
            } else {
                $failed++;
            }
        }

        return redirect()->route('admin.sms.index')
            ->with('success', "SMS sent: {$sent}, Failed: {$failed}");
    }
}
