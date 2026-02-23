<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            ['title' => 'Getting Started with Laravel', 'category_id' => 1],
            ['title' => 'tips for Healty Lifestyle', 'category_id' => 2],
            ['title' => 'How to Learn Programming', 'category_id' => 3],
            ['title' => 'Starting Your Own Business', 'category_id' => 4],

        ];
        foreach ($posts as $post) {
            Post::create([
                'user_id'     => 1, // Assuming all posts are created by the first user
                'category_id' => $post['category_id'],
                'title'       => $post['title'],
                'slug'        => Str::slug($post['title']),
                'body'        => 'This is the body content of ' . $post['title'],
                'status'      => 'published',
            ]);
        }
    }
}
