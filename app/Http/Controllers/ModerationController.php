<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Resources\PostResource;

class ModerationController extends Controller
{
    public function flagged()
    {
        $user = auth()->user();

        $posts = Post::where('status', 'flagged')
            ->where('church_id', $user->church_id)
            ->with(['user', 'church'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(20);

        return PostResource::collection($posts);
    }

    public function approve($postId)
    {
        $post = Post::findOrFail($postId);
        $user = auth()->user();

        if ($post->church_id !== $user->church_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->update(['status' => 'approved']);

        return response()->json([
            'message' => 'Post approved',
            'post' => new PostResource($post->load(['user', 'church'])),
        ]);
    }

    public function reject($postId)
    {
        $post = Post::findOrFail($postId);
        $user = auth()->user();

        if ($post->church_id !== $user->church_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post rejected and deleted',
        ]);
    }
}