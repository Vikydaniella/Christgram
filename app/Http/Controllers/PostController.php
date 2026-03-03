<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Church;
use App\Http\Requests\CreatePostRequest;
use App\Http\Resources\PostResource;
use App\Services\ContentModerationService;

class PostController extends Controller
{
    private ContentModerationService $moderationService;

    public function __construct(ContentModerationService $moderationService)
    {
        $this->moderationService = $moderationService;
    }

    public function feed($churchId)
    {
        $church = Church::findOrFail($churchId);

        $posts = Post::where('church_id', $churchId)
            ->where('status', 'approved')
            ->with(['user', 'church'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(20);

        return PostResource::collection($posts);
    }

    public function store(CreatePostRequest $request, $churchId)
    {
        $church = Church::findOrFail($churchId);
        $user = auth()->user();

        if ($user->church_id !== $church->id) {
            return response()->json(['message' => 'You can only post to your own church'], 403);
        }

        // Moderate content
        $status = $this->moderationService->moderateContent($request->content);

        $post = Post::create([
            'church_id' => $churchId,
            'user_id' => $user->id,
            'content' => $request->content,
            'status' => $status,
            'posted_as_church' => $request->posted_as_church ?? false,
        ]);

        $post->load(['user', 'church'])->loadCount(['likes', 'comments']);

        return response()->json([
            'message' => $status === 'flagged' 
                ? 'Post submitted for review due to content policy' 
                : 'Post created successfully',
            'post' => new PostResource($post),
        ], 201);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $user = auth()->user();

        if ($post->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}