<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'admission_id', 'student_id', 'roll_number', 'full_name',
        'full_name_bn', 'date_of_birth', 'gender', 'blood_group', 'religion',
        'nationality', 'nid_number', 'birth_certificate_number', 'father_name',
        'mother_name', 'guardian_id', 'present_address', 'permanent_address',
        'previous_school', 'previous_class', 'photo', 'class_id', 'section_id',
        'academic_year_id', 'status', 'joined_date',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joined_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function feeInvoices()
    {
        return $this->hasMany(FeeInvoice::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function disciplineRecords()
    {
        return $this->hasMany(DisciplineRecord::class);
    }

    public function assignmentSubmissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function onlineExamAttempts()
    {
        return $this->hasMany(OnlineExamAttempt::class);
    }

    public function transport()
    {
        return $this->hasOne(StudentTransport::class);
    }

    public function bookBorrows()
    {
        return $this->hasMany(BookBorrow::class, 'borrower_id')
            ->where('borrower_type', 'student');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }
}
