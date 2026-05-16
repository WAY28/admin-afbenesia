<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article; // <-- IMPORT MODEL ARTIKEL
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <-- IMPORT HASH

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat 1 User Admin untuk testing
        // Anda bisa login dengan user ini di Postman
        $adminUser = User::factory()->create([
            'name' => 'Hermawan Sutanto',
            'email' => 'wawan@gmail.com',
            'password' => Hash::make('wawan123'), // Password-nya adalah 'password'
        ]);

        // 2. Buat 20 Artikel palsu
        // 'user_id' => $adminUser->id  <-- Menghubungkan 20 artikel ini ke 'Admin User'
        Article::factory()
            ->count(20) // Buat 20 artikel
            ->create([
                'user_id' => $adminUser->id 
            ]);

        // (Opsional) Buat 10 user acak lainnya
        User::factory(10)->create();
    }
}