<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBook extends Model
{
    protected $fillable = [
        'title', 'author', 'isbn', 'publisher', 'edition', 'category',
        'total_copies', 'available_copies', 'shelf_location', 'cover_image',
    ];

    public function borrows() { return $this->hasMany(BookBorrow::class, 'book_id'); }
}
