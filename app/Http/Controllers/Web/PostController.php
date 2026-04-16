<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use App\Services\ContentModerationService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    private ContentModerationService $moderationService;

    public function __construct(ContentModerationService $moderationService)
    {
        $this->moderationService = $moderationService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
            'posted_as_church' => 'sometimes|boolean',
        ]);

        $user = auth()->user();
        
        // Moderate content
        $status = $this->moderationService->moderateContent($request->content);

        Post::create([
            'church_id' => $user->church_id,
            'user_id' => $user->id,
            'content' => $request->content,
            'status' => $status,
            'posted_as_church' => $request->has('posted_as_church') && $user->isAdmin(),
        ]);

        if ($status === 'flagged') {
            return back()->with('error', 'Your post has been submitted for review.');
        }

        return back()->with('success', 'Post created successfully!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'church', 'comments.user'])
            ->loadCount(['likes', 'comments']);

        $churchColor = auth()->user()->church->primary_color ?? '#10b981';
        $churchColorDark = $this->darkenColor($churchColor, 20);

        return view('posts.show', compact('post', 'churchColor', 'churchColorDark'));
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }

    public function like(Post $post)
    {
        $user = auth()->user();

        $like = Like::where('post_id', $post->id)
            ->where('user_id', $user->id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            Like::create([
                'post_id' => $post->id,
                'user_id' => $user->id,
            ]);
        }

        return back();
    }

    public function comment(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment added!');
    }

    private function darkenColor($hex, $percent)
    {
        $hex = str_replace('#', '', $hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = max(0, $r - ($r * $percent / 100));
        $g = max(0, $g - ($g * $percent / 100));
        $b = max(0, $b - ($b * $percent / 100));

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }
}