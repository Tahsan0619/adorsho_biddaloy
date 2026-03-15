<?php

namespace App\Jobs;

use App\Models\Certificate;
use App\Services\PdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateBulkCertificatesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 300;

    public function __construct(
        protected array $certificateIds,
    ) {}

    public function handle(PdfService $pdfService): void
    {
        $certificates = Certificate::with('student.user')
            ->whereIn('id', $this->certificateIds)
            ->get();

        foreach ($certificates as $certificate) {
            $pdfService->certificate($certificate);
        }
    }
}
