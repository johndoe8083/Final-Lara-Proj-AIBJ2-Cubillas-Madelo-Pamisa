<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'isbn', 'category', 'publisher',
        'publication_year', 'copies_total', 'copies_available',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }
}
