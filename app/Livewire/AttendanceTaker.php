<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Attendance;
use App\Models\Enrollment;
use Carbon\Carbon;

class AttendanceTaker extends Component
{
    public $classRoomId;
    public $sectionId;
    public $date;

    public $students = [];
    public $attendance = [];

    public function mount($classRoomId = null, $sectionId = null)
    {
        $this->classRoomId = $classRoomId;
        $this->sectionId = $sectionId;
        $this->date = now()->format('Y-m-d');
    }

    public function loadStudents()
    {
        if (!$this->classRoomId || !$this->sectionId || !$this->date) {
            return;
        }

        $enrollments = Enrollment::with('student.user')
            ->where('class_room_id', $this->classRoomId)
            ->where('section_id', $this->sectionId)
            ->where('status', 'active')
            ->get();

        $existingAttendance = Attendance::where('class_room_id', $this->classRoomId)
            ->where('section_id', $this->sectionId)
            ->where('date', $this->date)
            ->pluck('status', 'student_id');

        $this->students = $enrollments->map(function ($e) {
            return [
                'id' => $e->student_id,
                'name' => $e->student->user->name ?? '',
                'roll' => $e->student->roll_number ?? '',
            ];
        })->sortBy('roll')->values()->toArray();

        $this->attendance = [];
        foreach ($this->students as $student) {
            $this->attendance[$student['id']] = $existingAttendance[$student['id']] ?? 'present';
        }
    }

    public function markAll($status)
    {
        foreach ($this->students as $student) {
            $this->attendance[$student['id']] = $status;
        }
    }

    public function saveAttendance()
    {
        $saved = 0;
        foreach ($this->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'class_room_id' => $this->classRoomId,
                    'section_id' => $this->sectionId,
                    'date' => $this->date,
                ],
                [
                    'status' => $status,
                    'taken_by' => auth()->id(),
                ]
            );
            $saved++;
        }

        session()->flash('message', "Attendance saved for {$saved} students.");
    }

    public function render()
    {
        return view('livewire.attendance-taker');
    }
}
