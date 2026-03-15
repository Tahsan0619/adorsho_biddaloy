<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'description', 'category', 'cover_image', 'is_published', 'event_date'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'event_date' => 'date'];
    }

    public function images() { return $this->hasMany(GalleryImage::class); }
}
