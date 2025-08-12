<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    //    $users=User::all();
    //    for($i=0;$i<10;$i++){
    //       $user=$users->random();
    //       $count=random_int(2,3);
    //       Post::factory($count)->create([
    //          'user_id'=>$user->id
    //       ]);
    //    }
    // this create for each user a between 2 or 3 post 
       User::all()->each(function($user){
            Post::factory(random_int(2,3))->create([
             'user_id'=>$user->id
          ]);
       });
      
    }
}
