<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    protected $fillable = [
        'assignment_id', 'student_id', 'submission_file', 'submission_text',
        'submitted_at', 'marks_obtained', 'feedback', 'graded_by', 'graded_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime', 'graded_at' => 'datetime',
            'marks_obtained' => 'decimal:2',
        ];
    }

    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
