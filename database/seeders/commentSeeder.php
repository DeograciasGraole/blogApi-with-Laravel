<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;

class commentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
      User::all()->each(function ($user) {
    // Get posts that are NOT written by the current user
        $posts = Post::where('user_id', '!=', $user->id)->inRandomOrder()->take(3)->get();

       $posts->each(function ($post) use ($user) {
        Comment::factory()->create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    });
});


        
    }
}
