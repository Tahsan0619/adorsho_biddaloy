<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookBorrow extends Model
{
    protected $fillable = [
        'book_id', 'borrower_type', 'borrower_id', 'issued_date',
        'due_date', 'return_date', 'fine_amount', 'status', 'issued_by',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'date', 'due_date' => 'date',
            'return_date' => 'date', 'fine_amount' => 'decimal:2',
        ];
    }

    public function book() { return $this->belongsTo(LibraryBook::class, 'book_id'); }

    public function borrower()
    {
        return $this->borrower_type === 'student'
            ? $this->belongsTo(Student::class, 'borrower_id')
            : $this->belongsTo(Teacher::class, 'borrower_id');
    }
}
