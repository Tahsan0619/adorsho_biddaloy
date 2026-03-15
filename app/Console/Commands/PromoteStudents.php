<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\AcademicYear;
use App\Models\ClassRoom;

class PromoteStudents extends Command
{
    protected $signature = 'students:promote
        {--from-class= : Source class ID}
        {--to-class= : Destination class ID}
        {--academic-year= : New academic year ID}
        {--dry-run : Preview without actual promotion}';

    protected $description = 'Promote students from one class to the next';

    public function handle(): int
    {
        $fromClassId = $this->option('from-class');
        $toClassId = $this->option('to-class');
        $academicYearId = $this->option('academic-year');
        $dryRun = $this->option('dry-run');

        if (!$fromClassId || !$toClassId || !$academicYearId) {
            $this->error('Please provide --from-class, --to-class, and --academic-year options.');
            return self::FAILURE;
        }

        $fromClass = ClassRoom::findOrFail($fromClassId);
        $toClass = ClassRoom::findOrFail($toClassId);
        $academicYear = AcademicYear::findOrFail($academicYearId);

        $enrollments = Enrollment::where('class_room_id', $fromClassId)
            ->where('status', 'active')
            ->with('student.user')
            ->get();

        if ($enrollments->isEmpty()) {
            $this->warn('No active students found in ' . $fromClass->name);
            return self::SUCCESS;
        }

        $this->info("Promoting {$enrollments->count()} students from {$fromClass->name} to {$toClass->name}");

        if ($dryRun) {
            $this->table(
                ['ID', 'Name', 'Roll'],
                $enrollments->map(fn($e) => [$e->student_id, $e->student->user->name ?? '', $e->student->roll_number ?? ''])->toArray()
            );
            $this->info('Dry run complete. No changes made.');
            return self::SUCCESS;
        }

        $promoted = 0;
        foreach ($enrollments as $enrollment) {
            $enrollment->update(['status' => 'promoted']);

            Enrollment::create([
                'student_id' => $enrollment->student_id,
                'class_room_id' => $toClassId,
                'section_id' => $enrollment->section_id,
                'academic_year_id' => $academicYearId,
                'status' => 'active',
            ]);

            $enrollment->student->update([
                'class_room_id' => $toClassId,
            ]);

            $promoted++;
        }

        $this->info("Successfully promoted {$promoted} students.");
        return self::SUCCESS;
    }
}
