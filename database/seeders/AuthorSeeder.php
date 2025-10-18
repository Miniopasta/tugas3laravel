<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel authors.
     */
    public function run(): void
    {
        Author::create([
            'name'  => 'J.K. Rowling',
            'email' => 'jkrowling@gmail.com',
            'bio'   => 'Author of Harry Potter',
        ]);

        Author::create([
            'name'  => 'George R.R. Martin',
            'email' => 'grrm@gmail.com',
            'bio'   => 'Author of Game of Thrones',
        ]);

        Author::create([
            'name'  => 'J.R.R. Tolkien',
            'email' => 'tolkien@gmail.com',
            'bio'   => 'Author of Lord of the Rings',
        ]);

        Author::create([
            'name'  => 'Haruki Murakami',
            'email' => 'murakami@gmail.com',
            'bio'   => 'Japanese novelist',
        ]);

        Author::create([
            'name'  => 'Stephen King',
            'email' => 'sking@gmail.com',
            'bio'   => 'Master of horror',
        ]);
    }
}
