<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bookshelf extends Model
{
    // tentukan kolom mana yang bisa diinput oleh user
    protected $fillable = [
        'code',
        'name'
    ];

    // relasi one to many ke model Book
    public function books() : HasMany 
    {
        return $this->hasMany(Book::class, 'bookshelf_id', 'id');
    }

}
