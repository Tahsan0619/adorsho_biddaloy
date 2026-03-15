<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'full_name', 'relation', 'phone', 'email', 'occupation',
        'annual_income', 'nid_number', 'photo', 'address',
    ];

    protected function casts(): array
    {
        return [
            'annual_income' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function children()
    {
        return $this->hasMany(Student::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
