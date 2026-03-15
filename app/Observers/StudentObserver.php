<?php

namespace App\Observers;

use App\Models\Student;
use App\Models\User;

class StudentObserver
{
    public function created(Student $student): void
    {
        // Generate student ID: YYYY-ClassID-Sequential
        $year = date('Y');
        $classId = str_pad($student->class_id ?? 0, 2, '0', STR_PAD_LEFT);
        $seq = str_pad($student->id, 4, '0', STR_PAD_LEFT);
        $student->student_id = "{$year}{$classId}{$seq}";
        $student->saveQuietly();
    }

    public function deleted(Student $student): void
    {
        // Deactivate user account when student is deleted
        if ($student->user) {
            $student->user->update(['status' => 'inactive']);
        }
    }
}
