<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTransport extends Model
{
    protected $fillable = ['student_id', 'route_id', 'pickup_stop', 'academic_year_id'];

    public function student() { return $this->belongsTo(Student::class); }
    public function route() { return $this->belongsTo(TransportRoute::class, 'route_id'); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
}
