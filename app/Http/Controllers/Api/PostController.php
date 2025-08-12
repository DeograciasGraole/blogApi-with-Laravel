<?php

namespace App\Http\Controllers\Api;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;
use App\Models\Post;
class PostController extends \Illuminate\Routing\Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests;

    public function __construct()
{
    $this->middleware('auth:sanctum')->except(['index', 'show']);
       $this->authorizeResource(Post::class, 'post');
}

    public function index()
    {
        //
        $allPost=Post::with('user','likes')->get();
        return PostResource::collection($allPost) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated= $request->validate(
            [
                  'title'=>'required',
                  'description'=>'required',
                  'image_url'=>'required'
            ]
            );

       $validated['user_id']=1;
        $post=Post::create($validated);
       
        return new PostResource($post);
        

     


    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
       return new PostResource($post->load('user'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {

       
         $validated=$request->validate(
            [
                'title'=>'sometimes',
                'description'=>'sometimes',
                'image_url'=>'sometimes'
            ]
         );
         $post->update($validated);

         return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
        $post->delete();

        return response('Post deleted succefully',status:200);

    }
}
