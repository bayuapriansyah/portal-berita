<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;


class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id');
        $authors = User::pluck('id');
        $title = fake()->sentence();

        for ($i = 0; $i < 20; $i++) {
            Article::create([
                'category_id' => $categories->random(),
                'user_id' => $authors->random(),
                'title' => $title,
                'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 1000),
                'content' => fake()->paragraphs(3, true),
                'status' => 'published',
                'featured_image' => fake()->imageUrl(800, 600, 'news', true, 'faker')
            ]);
        }
    }
}
