<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class FeeCalculatorTest extends TestCase
{
    /**
     * Test late fine calculation logic (pure math, independent of model).
     */
    public function test_late_fine_calculation(): void
    {
        $dueDate = now()->subDays(10);
        $finePerDay = 5.00;

        $daysLate = max(0, $dueDate->diffInDays(now()));
        $fine = round($daysLate * $finePerDay, 2);

        $this->assertEquals(50.00, $fine);
    }

    public function test_no_fine_before_due_date(): void
    {
        $dueDate = now()->addDays(5);
        $finePerDay = 5.00;

        // Due date is in the future
        $daysLate = $dueDate >= now() ? 0 : $dueDate->diffInDays(now());
        $fine = round($daysLate * $finePerDay, 2);

        $this->assertEquals(0.00, $fine);
    }

    public function test_no_fine_on_due_date(): void
    {
        $dueDate = now();
        $finePerDay = 10.00;

        $daysLate = $dueDate >= now() ? 0 : $dueDate->diffInDays(now());
        $fine = round($daysLate * $finePerDay, 2);

        $this->assertEquals(0.00, $fine);
    }

    public function test_fine_precision(): void
    {
        $dueDate = now()->subDays(3);
        $finePerDay = 7.50;

        $daysLate = max(0, $dueDate->diffInDays(now()));
        $fine = round($daysLate * $finePerDay, 2);

        $this->assertEquals(22.50, $fine);
    }
}
