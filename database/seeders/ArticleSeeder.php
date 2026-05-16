<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat User Admin (Jika belum ada)
        // Agar Anda bisa langsung login pakai akun ini
        $user = User::firstOrCreate(
            ['email' => 'wawan@gmail.com'],
            [
                'name' => 'Hermawan Sutanto',
                'password' => bcrypt('wawan123'), // Password: password
                'email_verified_at' => now(),
            ]
        );

        // 2. Buat Daftar Tags (Kategori) yang Relevan
        $tagNames = [
            'Digital Marketing', 'Business Growth', 'Humanized AI', 
            'Startups', 'Leadership', 'Financial Tips', 
            'Social Media', 'Branding', 'Technology'
        ];

        $tags = collect(); // Koleksi untuk menampung objek tag
        foreach ($tagNames as $name) {
            $tags->push(Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            ));
        }

        // 3. Buat 20 Artikel Dummy
        Article::factory(20)->create([
            'user_id' => $user->id, // Semua artikel milik admin
        ])->each(function ($article) use ($tags) {
            
            // --- BAGIAN PENTING (Relasi Many-to-Many) ---
            // Ambil 2 sampai 4 tag secara acak dari daftar tags di atas
            // Lalu tempelkan ke artikel ini via tabel pivot 'article_tag'
            $article->tags()->attach(
                $tags->random(rand(2, 4))->pluck('id')->toArray()
            );

        });
    }
}