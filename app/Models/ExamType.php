<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamType extends Model
{
    protected $fillable = ['name', 'short_name', 'sort_order'];

    public function exams() { return $this->hasMany(Exam::class); }
}
