<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
class CommentController extends \Illuminate\Routing\Controller
{
    /**
     * Display a listing of the resource.
     */
     use AuthorizesRequests;
    public function __construct(){
        $this->middleware('auth:sanctum');
         $this->authorizeResource(Comment::class, 'comment');
    }
    public function index(Post $post)
    {
        return new CommentResource($post->load('comments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,Post $post)
    {
        
        $validate=$request->validate([
                "body"=>'required'
        ]);
          $validate['user_id']=auth()->id();
          $validate['post_id']=$post->id;

       $resultat=Comment::create($validate);

      return $resultat;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Post $post, Comment $comment)
    {
        //
        $validate=$request->validate([
            'body'=>'sometimes',
        ]);

        $resultat=$comment->update($validate);

        return $resultat;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post,Comment $comment)
    {
        //
        $comment->delete();

        return response('',status:204);

    }
}
