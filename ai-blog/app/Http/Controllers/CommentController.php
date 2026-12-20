<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate(['content' => ['required', 'string', 'max:2000']]);
        $comment = new Comment($data);
        $comment->user()->associate($request->user());
        $post->comments()->save($comment);

        return to_route('posts.show', $post)->with('status', 'Comment added.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);
        $post = $comment->post;
        $comment->delete();

        return to_route('posts.show', $post)->with('status', 'Comment deleted.');
    }
}
