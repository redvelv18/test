<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{

    public static function middleware() {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show'])
        ];
    }

// ---------------------------------------- //

    public function index(Post $post)
    {
        return $post->comments;
    }
  
// ------------------???---------------------- //

    public function store(Request $request, Comment $comment, Post $post)
    {

        $fields = $request->validate([
            'com_body' => 'required|string'
        ]);

        $comment = $post->comments()->create([
            'com_body'=>$fields['com_body'],
            'user_id'=>$request->user()->id
        ]);


        return $comment;
    }
// ---------------------------------------- //

    public function show(Comment $comment, Post $post)
    {
        return $comment;
    }

    // ---------------------------------------- //

    public function update(Request $request, Comment $comment, Post $post)
    {
        Gate::authorize('modify', $comment);
        $fields = $request->validate([
            'content' => 'required|max:255',
        ]);

        $comment->update($fields);

        return $comment;
    }
    
// -----------------i dont even know bruh ----------------------- //

    public function destroy(Comment $comment, Post $post){
        Gate::authorize('delete', $comment);
        $comment->delete();
        return ['message' => "The comment has been deleted"];
    }

}
