<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $fillable = [
        'invoice_id', 'receipt_number', 'amount_paid', 'payment_method',
        'transaction_id', 'paid_date', 'collected_by', 'remarks',
    ];

    protected function casts(): array
    {
        return ['amount_paid' => 'decimal:2', 'paid_date' => 'date'];
    }

    public function invoice() { return $this->belongsTo(FeeInvoice::class, 'invoice_id'); }
}
