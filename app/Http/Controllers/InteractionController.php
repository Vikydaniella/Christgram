<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Http\Requests\CreateCommentRequest;
use App\Http\Resources\CommentResource;

class InteractionController extends Controller
{
    public function like($postId)
    {
        $post = Post::findOrFail($postId);
        $user = auth()->user();

        $like = Like::where('post_id', $postId)
            ->where('user_id', $user->id)
            ->first();

        if ($like) {
            $like->delete();
            return response()->json([
                'message' => 'Post unliked',
                'is_liked' => false,
            ]);
        }

        Like::create([
            'post_id' => $postId,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Post liked',
            'is_liked' => true,
        ]);
    }

    public function comment(CreateCommentRequest $request, $postId)
    {
        $post = Post::findOrFail($postId);

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment added',
            'comment' => new CommentResource($comment),
        ], 201);
    }

    public function comments($postId)
    {
        $post = Post::findOrFail($postId);

        $comments = $post->comments()
            ->with('user')
            ->latest()
            ->paginate(20);

        return CommentResource::collection($comments);
    }
}