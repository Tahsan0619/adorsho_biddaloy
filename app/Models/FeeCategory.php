<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeCategory extends Model
{
    protected $fillable = ['name', 'description', 'is_recurring', 'frequency'];

    protected function casts(): array
    {
        return ['is_recurring' => 'boolean'];
    }

    public function structures() { return $this->hasMany(FeeStructure::class); }
}
