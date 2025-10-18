<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel books.
     */
    public function run(): void
    {
        Book::create([
            'title'     => 'Harry Potter',
            'year'      => 1997,
            'author_id' => 1,
        ]);

        Book::create([
            'title'     => 'Game of Thrones',
            'year'      => 1996,
            'author_id' => 2,
        ]);

        Book::create([
            'title'     => 'The Hobbit',
            'year'      => 1937,
            'author_id' => 3,
        ]);

        Book::create([
            'title'     => 'Kafka on the Shore',
            'year'      => 2002,
            'author_id' => 4,
        ]);

        Book::create([
            'title'     => 'The Shining',
            'year'      => 1977,
            'author_id' => 5,
        ]);
    }
}
