<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineExam extends Model
{
    protected $fillable = [
        'title', 'subject_id', 'class_id', 'section_id', 'academic_year_id',
        'created_by', 'duration_minutes', 'total_marks', 'pass_marks',
        'start_time', 'end_time', 'instructions', 'shuffle_questions',
        'shuffle_options', 'show_result_immediately', 'status',
    ];

    protected function casts(): array
    {
        return [
            'total_marks' => 'decimal:2', 'pass_marks' => 'decimal:2',
            'start_time' => 'datetime', 'end_time' => 'datetime',
            'shuffle_questions' => 'boolean', 'shuffle_options' => 'boolean',
            'show_result_immediately' => 'boolean',
        ];
    }

    public function subject() { return $this->belongsTo(Subject::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id'); }
    public function questions() { return $this->hasMany(OnlineExamQuestion::class, 'exam_id'); }
    public function attempts() { return $this->hasMany(OnlineExamAttempt::class, 'exam_id'); }
}
