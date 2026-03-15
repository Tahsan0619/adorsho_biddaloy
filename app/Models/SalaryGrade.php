<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryGrade extends Model
{
    protected $fillable = ['name', 'basic_salary', 'house_allowance', 'medical_allowance', 'transport_allowance'];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2', 'house_allowance' => 'decimal:2',
            'medical_allowance' => 'decimal:2', 'transport_allowance' => 'decimal:2',
        ];
    }

    public function totalAllowances(): float
    {
        return $this->house_allowance + $this->medical_allowance + $this->transport_allowance;
    }
}
