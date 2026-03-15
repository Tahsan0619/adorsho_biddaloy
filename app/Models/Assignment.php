<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'title', 'description', 'subject_id', 'class_id', 'section_id',
        'academic_year_id', 'teacher_id', 'file_attachment', 'due_date',
        'due_time', 'total_marks', 'status',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'total_marks' => 'decimal:2'];
    }

    public function subject() { return $this->belongsTo(Subject::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id'); }
    public function section() { return $this->belongsTo(Section::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }
}
