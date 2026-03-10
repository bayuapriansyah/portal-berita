<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;
use Illuminate\Support\Str;


class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $name = fake()->word();
            Tag::create([
                'name' => $name,
                'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 1000)
            ]);
        }
    }
}
