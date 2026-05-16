<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Kita beri nama tabel 'articles' sesuai relasi di User.php
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            // 1. Relasi ke penulis (User)
            // onDelete('cascade') artinya jika user dihapus, artikelnya juga terhapus.
            // Kita tambahkan ->index() untuk mempercepat query "cari artikel berdasarkan user"
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->index();

            // 2. Judul dan Slug (untuk URL)
            $table->string('title');
            // ->unique() secara otomatis sudah membuat index
            $table->string('slug')->unique();

            // 3. Deskripsi/Ringkasan (tipe TEXT agar muat panjang)
            $table->text('description');

            // 4. Konten Utama (tipe LONGTEXT agar tidak terpotong)
            $table->longText('body');

            // 5. Info Gambar
            $table->string('image_path')->nullable(); // Path ke file gambar
            $table->string('image_caption')->nullable(); // Caption/credit gambar

            // 6. Metadata
            $table->string('keywords')->nullable(); // Kata kunci (dipisah koma)
            // Kita tambahkan ->index() untuk mempercepat query "cari artikel yang sudah publish"
            $table->timestamp('published_at')->nullable()->index(); 
            
            // 7. created_at dan updated_at
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};