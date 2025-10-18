<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                                   // primary key
            $table->string('title');                        // judul buku
            $table->year('year');                           // tahun terbit
            $table->unsignedBigInteger('author_id');        // relasi ke authors
            $table->timestamps();                           // created_at & updated_at

            // foreign key ke tabel authors
            $table->foreign('author_id')
                  ->references('id')
                  ->on('authors')
                  ->onDelete('cascade');
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
