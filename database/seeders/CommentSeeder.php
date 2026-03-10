<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\User;
use App\Models\Article;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::pluck('id');
        $articles = Article::pluck('id');

        for ($i = 0; $i < 20; $i++) {
            Comment::create([
                'user_id' => $users->random(),
                'article_id' => $articles->random(),
                'content' => fake()->paragraph(),
            ]);
        }
    }
}
