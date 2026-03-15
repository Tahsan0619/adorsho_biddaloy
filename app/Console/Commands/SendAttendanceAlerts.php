<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\Student;
use App\Jobs\SendSmsJob;
use Carbon\Carbon;

class SendAttendanceAlerts extends Command
{
    protected $signature = 'attendance:send-daily-alerts';
    protected $description = 'Send SMS alerts to guardians for absent students';

    public function handle(): int
    {
        $today = Carbon::today()->format('Y-m-d');

        $absentRecords = Attendance::where('date', $today)
            ->where('status', 'absent')
            ->with(['student.user', 'student.guardian.user'])
            ->get();

        if ($absentRecords->isEmpty()) {
            $this->info('No absent students today.');
            return self::SUCCESS;
        }

        $sent = 0;
        foreach ($absentRecords as $record) {
            $guardian = $record->student->guardian ?? null;
            if (!$guardian || !$guardian->user->phone) {
                continue;
            }

            $studentName = $record->student->user->name ?? 'Your child';
            $message = "Dear Guardian, {$studentName} was absent from school today ({$today}). Please contact the school if this was unexpected.";

            SendSmsJob::dispatch($guardian->user->phone, $message);
            $sent++;
        }

        $this->info("Sent {$sent} absence alerts.");
        return self::SUCCESS;
    }
}
