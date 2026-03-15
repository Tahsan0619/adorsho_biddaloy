<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = ['fee_category_id', 'class_id', 'academic_year_id', 'amount', 'due_date_day', 'late_fine_per_day'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'late_fine_per_day' => 'decimal:2'];
    }

    public function category() { return $this->belongsTo(FeeCategory::class, 'fee_category_id'); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class, 'class_id'); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function invoices() { return $this->hasMany(FeeInvoice::class); }
}
