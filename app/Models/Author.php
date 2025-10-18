<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'bio',
    ];

    // Relasi ke Book (1 author punya banyak book)
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
