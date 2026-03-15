<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\GradeCalculatorService;

class GradeCalculatorServiceTest extends TestCase
{
    private GradeCalculatorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GradeCalculatorService();
    }

    public function test_grade_a_plus_for_80_and_above(): void
    {
        $this->assertEquals('A+', $this->service->getGrade(80));
        $this->assertEquals('A+', $this->service->getGrade(95));
        $this->assertEquals('A+', $this->service->getGrade(100));
    }

    public function test_grade_a_for_70_to_79(): void
    {
        $this->assertEquals('A', $this->service->getGrade(70));
        $this->assertEquals('A', $this->service->getGrade(79));
    }

    public function test_grade_a_minus_for_60_to_69(): void
    {
        $this->assertEquals('A-', $this->service->getGrade(60));
        $this->assertEquals('A-', $this->service->getGrade(69));
    }

    public function test_grade_b_for_50_to_59(): void
    {
        $this->assertEquals('B', $this->service->getGrade(50));
        $this->assertEquals('B', $this->service->getGrade(59));
    }

    public function test_grade_c_for_40_to_49(): void
    {
        $this->assertEquals('C', $this->service->getGrade(40));
        $this->assertEquals('C', $this->service->getGrade(49));
    }

    public function test_grade_f_for_below_40(): void
    {
        $this->assertEquals('F', $this->service->getGrade(39));
        $this->assertEquals('F', $this->service->getGrade(0));
    }

    public function test_grade_point_mapping(): void
    {
        $this->assertEquals(5.0, $this->service->getGradePoint('A+'));
        $this->assertEquals(4.0, $this->service->getGradePoint('A'));
        $this->assertEquals(3.5, $this->service->getGradePoint('A-'));
        $this->assertEquals(3.0, $this->service->getGradePoint('B'));
        $this->assertEquals(2.0, $this->service->getGradePoint('C'));
        $this->assertEquals(0.0, $this->service->getGradePoint('F'));
    }
}
