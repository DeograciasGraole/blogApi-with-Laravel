<?php

namespace App\Providers;

use App\Policies\PostPolicy;
// use Illuminate\Support\ServiceProvider1;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

use App\Models\Post;
use Illuminate\Support\Facades\Gate;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
 protected $policies = [
   
    ];
    public function register(): void
    {
        //
        
     
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
           Gate::define('like-once', function ($user, Post $post) {
    // Return true if user has NOT liked the post yet
    return !$post->likes()->where('user_id', $user->id)->exists();
});

    }
}
