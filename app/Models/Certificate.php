<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'student_id', 'certificate_type', 'title', 'description', 'issued_date',
        'academic_year_id', 'issued_by', 'certificate_number', 'file_path',
    ];

    protected function casts(): array
    {
        return ['issued_date' => 'date'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
}
