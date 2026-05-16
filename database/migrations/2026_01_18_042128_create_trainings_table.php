<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle');
            $table->text('description'); // Menggunakan text karena deskripsi bisa panjang
            $table->string('image_main'); // Path gambar utama
            $table->string('image_hover'); // Path gambar hover
            $table->string('duration');
            $table->string('path'); // URL path (slug)
            $table->json('features'); // Menyimpan array features dalam format JSON
            $table->enum('color', ['blue', 'purple', 'orange'])->default('blue'); // Sesuai opsi warna di kode
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};