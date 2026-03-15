<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineExamAttempt extends Model
{
    protected $fillable = [
        'exam_id', 'student_id', 'started_at', 'submitted_at', 'answers',
        'total_marks', 'obtained_marks', 'correct_answers', 'wrong_answers', 'status',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime', 'submitted_at' => 'datetime',
            'answers' => 'array', 'total_marks' => 'decimal:2',
            'obtained_marks' => 'decimal:2',
        ];
    }

    public function exam() { return $this->belongsTo(OnlineExam::class, 'exam_id'); }
    public function student() { return $this->belongsTo(Student::class); }
}
