<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['title', 'description', 'achievement_date', 'image', 'is_published'];

    protected function casts(): array
    {
        return ['achievement_date' => 'date', 'is_published' => 'boolean'];
    }
}
