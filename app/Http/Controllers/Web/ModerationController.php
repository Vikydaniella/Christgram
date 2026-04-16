<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;

class ModerationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $flaggedPosts = Post::where('church_id', $user->church_id)
            ->where('status', 'flagged')
            ->with(['user', 'church'])
            ->latest()
            ->paginate(10);

        $churchColor = $user->church->primary_color ?? '#10b981';
        $churchColorDark = $this->darkenColor($churchColor, 20);

        return view('admin.moderation', compact('flaggedPosts', 'churchColor', 'churchColorDark'));
    }

    public function approve(Post $post)
    {
        if ($post->church_id !== auth()->user()->church_id) {
            abort(403);
        }

        $post->update(['status' => 'approved']);

        return back()->with('success', 'Post approved successfully!');
    }

    public function reject(Post $post)
    {
        if ($post->church_id !== auth()->user()->church_id) {
            abort(403);
        }

        $post->delete();

        return back()->with('success', 'Post rejected and deleted.');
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