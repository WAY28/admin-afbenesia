<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str; // Import Str

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    // database/factories/ArticleFactory.php

    public function definition(): array
    {
        $title = fake()->sentence(6);
        $slug = Str::slug($title);

        // Membuat body palsu yang seolah-olah Markdown
        $markdownBody = "## " . fake()->sentence(4) . "\n\n" . 
                        fake()->paragraph(3) . "\n\n" .
                        "### Poin Penting:\n" .
                        "- " . fake()->sentence(3) . "\n" .
                        "- " . fake()->sentence(3) . "\n" .
                        "- " . fake()->sentence(3) . "\n\n" .
                        fake()->paragraph(3) . "\n\n" .
                        "> " . fake()->sentence(6); // Blockquote

        return [
            'title' => $title,
            'slug' => $slug,
            'description' => fake()->paragraph(2),
            'body' => $markdownBody, // Gunakan body markdown
            'user_id' => 1, // Default sementara, nanti ditimpa seeder
            'image_path' => null, 
            'image_caption' => fake()->sentence(3),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 year', 'now'), // 80% chance published
        ];
    }
}