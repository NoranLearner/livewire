<?php

namespace Database\Seeders;

use App\Models\Category;
use Faker\Factory;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Post::truncate();

        $faker = Post::Factory()->create();

        for ($i = 0; $i <= 15; $i++) {

            Post::create([
                'user_id' => User::inRandomOrder()->first()->id,
                'category_id' => Category::inRandomOrder()->first()->id,
                // 'title' => fake()->title(),
                'title' => $faker->sentence(4),
                // 'body' => fake()->text(),
                'body' => $faker->paragraph(),
                'image' => sprintf("%02d", $i) . '.jpg',
            ]);

        }
    }
}
