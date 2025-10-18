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
        Schema::create('authors', function (Blueprint $table) {
            $table->id();                               // primary key
            $table->string('name');                     // nama penulis
            $table->string('email')->unique();          // email unik
            $table->text('bio')->nullable();            // bio bisa kosong
            $table->timestamps();                       // created_at & updated_at
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
