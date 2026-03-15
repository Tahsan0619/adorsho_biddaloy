<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeInvoice extends Model
{
    protected $fillable = [
        'invoice_number', 'student_id', 'fee_structure_id', 'month_year',
        'amount', 'discount', 'fine', 'total_payable', 'due_date', 'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2', 'discount' => 'decimal:2', 'fine' => 'decimal:2',
            'total_payable' => 'decimal:2', 'due_date' => 'date',
        ];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function feeStructure() { return $this->belongsTo(FeeStructure::class); }
    public function payments() { return $this->hasMany(FeePayment::class, 'invoice_id'); }

    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('amount_paid');
    }
}
