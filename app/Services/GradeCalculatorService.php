<?php

namespace App\Services;

class GradeCalculatorService
{
    public function getGrade(float $marks): string
    {
        return match (true) {
            $marks >= 80 => 'A+',
            $marks >= 70 => 'A',
            $marks >= 60 => 'A-',
            $marks >= 50 => 'B',
            $marks >= 40 => 'C',
            default      => 'F',
        };
    }

    public function getGradePoint(string $grade): float
    {
        return match ($grade) {
            'A+' => 5.0,
            'A'  => 4.0,
            'A-' => 3.5,
            'B'  => 3.0,
            'C'  => 2.0,
            'F'  => 0.0,
            default => 0.0,
        };
    }
}
