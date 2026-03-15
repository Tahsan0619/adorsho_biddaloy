<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'application_number', 'student_photo', 'full_name', 'date_of_birth', 'gender',
        'father_name', 'mother_name', 'guardian_phone', 'guardian_email', 'address',
        'previous_school', 'desired_class_id', 'academic_year_id', 'supporting_documents',
        'status', 'rejection_reason', 'reviewed_by', 'reviewed_at', 'student_id',
    ];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date', 'reviewed_at' => 'datetime'];
    }

    public function desiredClass() { return $this->belongsTo(ClassRoom::class, 'desired_class_id'); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
