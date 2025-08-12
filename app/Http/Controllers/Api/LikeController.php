<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Resources\LikeResource;
use Illuminate\Support\Facades\Gate;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends \Illuminate\Routing\Controller
{
    /**
     * Display a listing of the resource.
     */
     use AuthorizesRequests;
    public function __construct(){
        $this->middleware('auth:sanctum');
        $this->authorizeResource(Like::class, 'like');
    }
    public function index(Post $post)
    {
        //
        $Likes=$post->likes()->with('user')->get();
        return  LikeResource::collection($Likes);
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request, Post $post)
{
    if (Gate::denies('like-once', $post)) {
        abort(403, 'You have already liked this post.');
    }

    $like = Like::create([
        'user_id' => auth()->id(),
        'post_id' => $post->id,
    ]);

    return response()->json($like, 201);
}


    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post,Like $Like)
    {
        //
        $Like->delete();
        return response('',status:204);

    }
}
