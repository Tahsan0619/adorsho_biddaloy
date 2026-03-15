<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\GpaCalculatorService;
use App\Services\GradeCalculatorService;

class GpaCalculatorServiceTest extends TestCase
{
    private GpaCalculatorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GpaCalculatorService();
    }

    public function test_perfect_gpa(): void
    {
        // All subjects 80+ → GPA 5.0
        $marks = [85, 90, 80, 95, 88];
        $result = $this->service->calculate($marks);
        $this->assertEquals(5.0, $result);
    }

    public function test_mixed_gpa(): void
    {
        // A+(5.0), A(4.0), B(3.0), C(2.0) → avg = 3.5
        $marks = [85, 75, 55, 45];
        $result = $this->service->calculate($marks);
        $this->assertEquals(3.5, $result);
    }

    public function test_has_failed_when_any_subject_f(): void
    {
        $marks = [85, 75, 55, 30]; // 30 = F
        $gradeService = new GradeCalculatorService();

        $hasFailed = false;
        foreach ($marks as $mark) {
            if ($gradeService->getGrade($mark) === 'F') {
                $hasFailed = true;
                break;
            }
        }

        $this->assertTrue($hasFailed);
    }

    public function test_no_fail_when_all_pass(): void
    {
        $marks = [85, 75, 55, 45];
        $gradeService = new GradeCalculatorService();

        $hasFailed = false;
        foreach ($marks as $mark) {
            if ($gradeService->getGrade($mark) === 'F') {
                $hasFailed = true;
                break;
            }
        }

        $this->assertFalse($hasFailed);
    }

    public function test_gpa_with_zero_marks(): void
    {
        $marks = [0, 0, 0];
        $result = $this->service->calculate($marks);
        $this->assertEquals(0.0, $result);
    }
}
