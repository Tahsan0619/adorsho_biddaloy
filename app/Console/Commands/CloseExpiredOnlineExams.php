<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OnlineExam;

class CloseExpiredOnlineExams extends Command
{
    protected $signature = 'online-exams:close-expired';
    protected $description = 'Close online exams that have passed their end time';

    public function handle(): int
    {
        $count = OnlineExam::where('status', 'active')
            ->where('end_time', '<', now())
            ->update(['status' => 'closed']);

        if ($count > 0) {
            $this->info("Closed {$count} expired online exam(s).");
        }

        return self::SUCCESS;
    }
}
