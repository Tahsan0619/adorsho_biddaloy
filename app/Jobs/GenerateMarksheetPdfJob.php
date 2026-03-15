<?php

namespace App\Jobs;

use App\Models\Result;
use App\Services\PdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateMarksheetPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 120;

    public function __construct(
        protected int $resultId,
    ) {}

    public function handle(PdfService $pdfService): void
    {
        $result = Result::with(['student.user', 'student.classRoom', 'student.section', 'exam.examType', 'marks.subject'])
            ->findOrFail($this->resultId);

        $pdfService->marksheet($result);
    }
}
