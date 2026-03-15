<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'exam_type_id', 'academic_year_id', 'class_id', 'name',
        'start_date', 'end_date', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function examType() { return $this->belongsTo(ExamType::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id'); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function schedules() { return $this->hasMany(ExamSchedule::class); }
    public function marks() { return $this->hasMany(Mark::class); }
    public function results() { return $this->hasMany(Result::class); }
}
