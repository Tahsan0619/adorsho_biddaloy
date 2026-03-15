<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FeeStructure;
use App\Models\Enrollment;
use App\Services\FeeService;

class GenerateMonthlyFeeSlips extends Command
{
    protected $signature = 'fees:generate-monthly-invoices {--month= : Month (1-12)} {--year= : Year}';
    protected $description = 'Generate monthly fee invoices for all active students';

    public function handle(FeeService $feeService): int
    {
        $month = $this->option('month') ?? now()->month;
        $year = $this->option('year') ?? now()->year;

        $monthlyFees = FeeStructure::where('frequency', 'monthly')
            ->where('is_active', true)
            ->with('feeCategory')
            ->get();

        if ($monthlyFees->isEmpty()) {
            $this->info('No monthly fee structures found.');
            return self::SUCCESS;
        }

        $activeEnrollments = Enrollment::where('status', 'active')
            ->with('student')
            ->get();

        $generated = 0;
        foreach ($activeEnrollments as $enrollment) {
            foreach ($monthlyFees as $feeStructure) {
                if ($feeStructure->class_room_id && $feeStructure->class_room_id != $enrollment->class_room_id) {
                    continue;
                }

                $feeService->generateInvoice(
                    $enrollment->student_id,
                    $feeStructure->fee_category_id,
                    $feeStructure->amount,
                    "{$year}-{$month}",
                    now()->endOfMonth()
                );
                $generated++;
            }
        }

        $this->info("Generated {$generated} fee invoices for {$month}/{$year}.");
        return self::SUCCESS;
    }
}
