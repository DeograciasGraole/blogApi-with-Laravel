<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Like;
class LikesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = User::all();
        $posts = Post::all();

        foreach ($users as $user) {
            // Pick random posts for this user to like
            $randomPosts = $posts->random(rand(1, 5)); // 1 to 5 likes per user

            foreach ($randomPosts as $post) {
                // Create like only if it doesn't already exist
                Like::firstOrCreate([
                    'user_id' => $user->id,
                    'post_id' => $post->id
                ]);
            }
        }



  
    }
}
