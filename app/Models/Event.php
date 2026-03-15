<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title', 'description', 'event_type', 'start_date', 'end_date',
        'start_time', 'venue', 'image', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date', 'end_date' => 'date', 'is_published' => 'boolean',
        ];
    }
}
