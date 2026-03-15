<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = [
        'student_id', 'exam_id', 'subject_id', 'teacher_id',
        'marks_obtained', 'is_absent', 'remarks', 'entered_at', 'is_locked',
    ];

    protected function casts(): array
    {
        return [
            'marks_obtained' => 'decimal:2',
            'is_absent' => 'boolean',
            'is_locked' => 'boolean',
            'entered_at' => 'datetime',
        ];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function exam() { return $this->belongsTo(Exam::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
}
