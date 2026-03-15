<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id', 'exam_id', 'academic_year_id', 'total_marks',
        'obtained_marks', 'gpa', 'grade', 'position', 'is_passed',
        'is_published', 'is_locked', 'admin_comment', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'total_marks' => 'decimal:2',
            'obtained_marks' => 'decimal:2',
            'gpa' => 'decimal:2',
            'is_passed' => 'boolean',
            'is_published' => 'boolean',
            'is_locked' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function exam() { return $this->belongsTo(Exam::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
}
