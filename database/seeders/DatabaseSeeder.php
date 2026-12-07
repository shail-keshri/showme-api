<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 50 random users + 1 known test user
        $users = User::factory(50)->create();

        $me = User::factory()->create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);
        $users->push($me);

        // Posts: 1–5 per user
        foreach ($users as $user) {
            Post::factory(rand(1, 5))->for($user)->create();
        }

        // Follows: each user follows 5–15 random others (never themselves)
        foreach ($users as $user) {
            $others = $users->where('id', '!=', $user->id)->random(rand(5, 15));
            $user->following()->attach($others->pluck('id'));
        }

        // Likes: each user likes 5–20 random posts
        $posts = Post::all();
        foreach ($users as $user) {
            $user->likedPosts()->attach($posts->random(rand(5, 20))->pluck('id'));
        }
    }
}