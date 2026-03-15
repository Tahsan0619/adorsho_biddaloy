<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'teacher_id', 'month_year', 'basic_salary', 'allowances', 'deductions',
        'gross_salary', 'net_salary', 'absent_days', 'absent_deduction', 'bonus',
        'payment_status', 'payment_date', 'payment_method', 'remarks', 'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2', 'allowances' => 'decimal:2',
            'deductions' => 'decimal:2', 'gross_salary' => 'decimal:2',
            'net_salary' => 'decimal:2', 'absent_deduction' => 'decimal:2',
            'bonus' => 'decimal:2', 'payment_date' => 'date',
        ];
    }

    public function teacher() { return $this->belongsTo(Teacher::class); }
}
