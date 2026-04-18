<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    protected $fillable = [
        'title',
        'year',
        'author',
        'category',
        'publisher',
        'cover',
        'city',
        'bookshelf_id'
    ];

    // relasi many to one ke model Bookshelf
    // inverse -> belongsTo
    public function bookshelf() : BelongsTo
    {
        return $this->belongsTo(Bookshelf::class, 'bookshelf_id', 'id');
    }
}
