<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';

    protected $fillable = [
        'student_id', 'class_id', 'section_id', 'academic_year_id',
        'date', 'status', 'taken_by', 'remarks',
    ];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id'); }
    public function section() { return $this->belongsTo(Section::class); }
    public function teacher() { return $this->belongsTo(Teacher::class, 'taken_by'); }
}
