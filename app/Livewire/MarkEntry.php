<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Mark;
use App\Models\Subject;
use App\Models\Enrollment;
use App\Models\ExamSchedule;
use App\Services\GradeCalculatorService;

class MarkEntry extends Component
{
    public $examId;
    public $classRoomId;
    public $sectionId;
    public $subjectId;

    public $students = [];
    public $marks = [];
    public $fullMarks = 100;

    public function mount($examId = null, $classRoomId = null, $sectionId = null, $subjectId = null)
    {
        $this->examId = $examId;
        $this->classRoomId = $classRoomId;
        $this->sectionId = $sectionId;
        $this->subjectId = $subjectId;

        if ($this->examId && $this->classRoomId && $this->sectionId && $this->subjectId) {
            $this->loadStudents();
        }
    }

    public function updatedClassRoomId()
    {
        $this->sectionId = null;
        $this->subjectId = null;
        $this->students = [];
        $this->marks = [];
    }

    public function loadStudents()
    {
        if (!$this->examId || !$this->classRoomId || !$this->sectionId || !$this->subjectId) {
            return;
        }

        $schedule = ExamSchedule::where('exam_id', $this->examId)
            ->where('subject_id', $this->subjectId)
            ->first();
        $this->fullMarks = $schedule->full_marks ?? 100;

        $enrollments = Enrollment::with('student.user')
            ->where('class_room_id', $this->classRoomId)
            ->where('section_id', $this->sectionId)
            ->where('status', 'active')
            ->get();

        $existingMarks = Mark::where('exam_id', $this->examId)
            ->where('subject_id', $this->subjectId)
            ->whereIn('student_id', $enrollments->pluck('student_id'))
            ->pluck('obtained_marks', 'student_id');

        $this->students = $enrollments->map(function ($e) use ($existingMarks) {
            return [
                'id' => $e->student_id,
                'name' => $e->student->user->name ?? '',
                'roll' => $e->student->roll_number ?? '',
            ];
        })->sortBy('roll')->values()->toArray();

        $this->marks = [];
        foreach ($this->students as $student) {
            $this->marks[$student['id']] = $existingMarks[$student['id']] ?? '';
        }
    }

    public function saveMarks()
    {
        $gradeService = app(GradeCalculatorService::class);
        $saved = 0;

        foreach ($this->marks as $studentId => $obtainedMarks) {
            if ($obtainedMarks === '' || $obtainedMarks === null) {
                continue;
            }

            $obtained = (float) $obtainedMarks;
            if ($obtained < 0 || $obtained > $this->fullMarks) {
                continue;
            }

            $percentage = ($obtained / $this->fullMarks) * 100;
            $grade = $gradeService->calculate($percentage);

            Mark::updateOrCreate(
                [
                    'exam_id' => $this->examId,
                    'student_id' => $studentId,
                    'subject_id' => $this->subjectId,
                ],
                [
                    'obtained_marks' => $obtained,
                    'full_marks' => $this->fullMarks,
                    'grade' => $grade['grade'],
                    'point' => $grade['point'],
                ]
            );
            $saved++;
        }

        session()->flash('message', "{$saved} marks saved successfully.");
    }

    public function render()
    {
        return view('livewire.mark-entry');
    }
}
