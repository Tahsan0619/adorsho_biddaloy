<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'teacher_id', 'full_name', 'full_name_bn', 'date_of_birth',
        'gender', 'blood_group', 'religion', 'nid_number', 'phone', 'email',
        'photo', 'designation', 'department', 'qualification', 'experience_years',
        'joining_date', 'salary_grade', 'basic_salary', 'present_address',
        'permanent_address', 'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joining_date' => 'date',
            'basic_salary' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function teacherAttendance()
    {
        return $this->hasMany(TeacherAttendance::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function routines()
    {
        return $this->hasMany(Routine::class);
    }

    public function createdAssignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function bookBorrows()
    {
        return $this->hasMany(BookBorrow::class, 'borrower_id')
            ->where('borrower_type', 'teacher');
    }
}
