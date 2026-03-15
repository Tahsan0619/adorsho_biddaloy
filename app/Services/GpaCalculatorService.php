<?php

namespace App\Services;

class GpaCalculatorService
{
    public function __construct(protected GradeCalculatorService $gradeCalculator) {}

    public function calculate(array $marks): float
    {
        $gradePoints = collect($marks)->map(function ($mark) {
            $grade = $this->gradeCalculator->getGrade($mark);
            return $this->gradeCalculator->getGradePoint($grade);
        });

        return round($gradePoints->avg(), 2);
    }

    public function hasFailed(array $marks): bool
    {
        foreach ($marks as $mark) {
            if ($this->gradeCalculator->getGrade($mark) === 'F') {
                return true;
            }
        }
        return false;
    }
}
